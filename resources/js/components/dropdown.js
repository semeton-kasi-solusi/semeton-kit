/**
 * Dropdown/menu dengan posisi fixed (tidak terpotong oleh overflow tabel).
 * Markup: x-data="skDropdown({ align: 'end' })" berisi x-ref="trigger" dan x-ref="menu".
 */
const dropdownBase = (cfg = {}) => ({
  open: false,
  toggle() { this.open ? this.close() : this.show(); },
  show() {
    this.open = true;
    // Ukur ulang setelah menu benar-benar tampil (x-show + teleport), supaya bisa membuka ke atas bila mentok bawah.
    this.$nextTick(() => {
      this.position();
      requestAnimationFrame(() => this.position());
      this.$refs.menu?.querySelector('.sk-menu-item')?.focus({ preventScroll: true });
    });
  },
  close(focus = false) { if (!this.open) return; this.open = false; if (focus) this.$refs.trigger?.focus(); },
  position() {
    const t = this.$refs.trigger?.getBoundingClientRect();
    const m = this.$refs.menu;
    if (!t || !m) return;
    const mw = m.offsetWidth, mh = m.offsetHeight, gap = 4, pad = 8;
    let left = cfg.align === 'end' ? t.right - mw : t.left;
    left = Math.min(Math.max(pad, left), window.innerWidth - mw - pad);
    let top = t.bottom + gap;
    if (top + mh > window.innerHeight - pad && t.top - mh - gap > pad) top = t.top - mh - gap;
    m.style.left = `${left}px`;
    m.style.top = `${top}px`;
    if (cfg.matchWidth) m.style.minWidth = `${t.width}px`;
  },
  onKey(e) {
    const items = [...this.$refs.menu.querySelectorAll('.sk-menu-item:not([disabled])')];
    const i = items.indexOf(document.activeElement);
    if (e.key === 'ArrowDown') { e.preventDefault(); items[(i + 1) % items.length]?.focus(); }
    if (e.key === 'ArrowUp') { e.preventDefault(); items[(i - 1 + items.length) % items.length]?.focus(); }
    if (e.key === 'Escape') { e.preventDefault(); this.close(true); }
    if (e.key === 'Tab') this.close();
  },
  init() {
    const repos = () => this.open && this.position();
    window.addEventListener('resize', repos);
    window.addEventListener('scroll', repos, true);
  },
});

export default dropdownBase;

/**
 * Filter "Label: Nilai ▾" untuk Blade/Livewire. Menulis ke <input type="hidden"> sehingga
 * bisa dipakai dengan name="" (form GET) atau wire:model.live="".
 */
export const filter = (cfg = {}) => ({
  ...dropdownBase(cfg),
  value: cfg.value ?? '',
  options: cfg.options || [],
  get label() {
    const o = this.options.find((x) => String(x.value) === String(this.value));
    return o ? o.label : (cfg.allLabel || 'Semua');
  },
  pick(v) {
    this.value = v;
    const input = this.$refs.input;
    input.value = v;
    input.dispatchEvent(new Event('input', { bubbles: true }));
    if (cfg.submit) input.form?.requestSubmit();
  },
});
