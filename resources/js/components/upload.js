import { formatBytes, fileKind, extOf, watchWire } from '../core/icons.js';

/**
 * File upload: drag & drop, preview, validasi, progress (Livewire), hapus per file.
 * cfg: { multiple, accept, maxSize (KB), maxFiles }
 * Tetap memakai <input type="file"> asli, jadi bekerja untuk form POST biasa maupun wire:model.
 */
export default (cfg = {}) => ({
  files: [],
  rejected: [],
  dragover: false,
  uploading: false,
  progress: 0,
  _keepRejected: false,
  init() {
    const input = this.$refs.input;
    input.addEventListener('change', () => this.sync());
    input.addEventListener('livewire-upload-start', () => { this.uploading = true; this.progress = 0; });
    input.addEventListener('livewire-upload-progress', (e) => { this.progress = e.detail.progress; });
    ['livewire-upload-finish', 'livewire-upload-error', 'livewire-upload-cancel'].forEach((ev) =>
      input.addEventListener(ev, () => { this.uploading = false; this.progress = ev.endsWith('finish') ? 100 : 0; }));
    // Livewire 3/4: properti di-reset di server -> kosongkan daftar file.
    watchWire(this, input, (v) => {
      if (v == null || v === '' || (Array.isArray(v) && !v.length)) { input.value = ''; this.files = []; this.rejected = []; }
    });
  },
  current() { return [...this.$refs.input.files]; },
  setFiles(list) {
    const dt = new DataTransfer();
    list.forEach((f) => dt.items.add(f));
    this.$refs.input.files = dt.files;
    this.$refs.input.dispatchEvent(new Event('change', { bubbles: true }));
  },
  onDrop(e) {
    this.dragover = false;
    const dropped = [...(e.dataTransfer?.files || [])];
    if (!dropped.length) return;
    this.setFiles(cfg.multiple ? [...this.current(), ...dropped] : [dropped[0]]);
  },
  remove(i) { const l = this.current(); l.splice(i, 1); this.setFiles(l); },
  dismissRejected(i) { this.rejected.splice(i, 1); },
  validate(f, index) {
    if (cfg.maxFiles && index >= cfg.maxFiles) return `Maksimal ${cfg.maxFiles} file`;
    if (cfg.maxSize && f.size > cfg.maxSize * 1024) return `Melebihi ${formatBytes(cfg.maxSize * 1024)}`;
    if (cfg.accept) {
      const ok = cfg.accept.split(',').map((s) => s.trim().toLowerCase()).some((rule) =>
        rule.startsWith('.') ? f.name.toLowerCase().endsWith(rule)
          : rule.endsWith('/*') ? f.type.startsWith(rule.slice(0, -1))
            : f.type === rule);
      if (!ok) return 'Tipe file tidak diizinkan';
    }
    return null;
  },
  sync() {
    this.files.forEach((f) => f.url && URL.revokeObjectURL(f.url));
    const list = this.current();
    const valid = [], bad = [];
    list.forEach((f, i) => { const err = this.validate(f, i); (err ? bad : valid).push(err ? { name: f.name, size: formatBytes(f.size), error: err } : f); });
    if (!this._keepRejected) this.rejected = [];
    if (bad.length) {
      this.rejected.push(...bad);
      this._keepRejected = true;
      this.setFiles(valid); // memicu change lagi dengan file yang valid saja
      this._keepRejected = false;
      return;
    }
    this.files = valid.map((f) => ({
      name: f.name,
      size: formatBytes(f.size),
      ext: extOf(f.name),
      kind: fileKind(f.type || f.name),
      url: fileKind(f.type || f.name) === 'image' ? URL.createObjectURL(f) : null,
    }));
  },
  destroy() { this.files.forEach((f) => f.url && URL.revokeObjectURL(f.url)); },
});
