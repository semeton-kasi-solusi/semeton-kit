/** Input angka: tombol tambah/kurang mengikuti min, max, dan step dari <input type="number">. */
export default () => ({
  atMin: false,
  atMax: false,
  init() {
    this.refresh();
    this.$refs.input.form?.addEventListener('reset', () => setTimeout(() => this.refresh()));
  },
  refresh() {
    const el = this.$refs.input;
    const off = el.disabled || el.readOnly;
    const v = el.value === '' ? null : Number(el.value);
    this.atMin = off || (v !== null && el.min !== '' && v <= Number(el.min));
    this.atMax = off || (v !== null && el.max !== '' && v >= Number(el.max));
  },
  step(dir) {
    const el = this.$refs.input;
    if (el.disabled || el.readOnly) return;
    const before = el.value;
    if (el.step === 'any') el.value = Number(el.value || 0) + dir;
    else if (dir > 0) el.stepUp();
    else el.stepDown();
    if (el.value !== before) {
      // Agar x-model, wire:model, dan pendengar lain ikut diperbarui.
      el.dispatchEvent(new Event('input', { bubbles: true }));
      el.dispatchEvent(new Event('change', { bubbles: true }));
    }
    this.refresh();
  },
});
