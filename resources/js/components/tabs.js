/**
 * Tabs sisi klien. cfg: { active, hash (sinkron ke #hash URL) }
 * Markup: tombol [role=tab][data-tab=name] & panel [data-tab-panel=name].
 */
export default (cfg = {}) => ({
  active: cfg.active,
  init() {
    if (cfg.hash) {
      const h = decodeURIComponent(location.hash.slice(1));
      if (h && this.$el.querySelector(`[data-tab="${CSS.escape(h)}"]`)) this.active = h;
    }
    if (!this.active) this.active = this.$el.querySelector('[data-tab]')?.dataset.tab;
  },
  select(name, focus = false) {
    this.active = name;
    if (cfg.hash) history.replaceState(null, '', `#${encodeURIComponent(name)}`);
    if (focus) this.$el.querySelector(`[data-tab="${CSS.escape(name)}"]`)?.focus();
  },
  onKey(e) {
    const tabs = [...this.$el.querySelectorAll('[role="tab"]:not([disabled])')];
    const i = tabs.findIndex((t) => t.dataset.tab === this.active);
    let n = null;
    if (e.key === 'ArrowRight') n = (i + 1) % tabs.length;
    if (e.key === 'ArrowLeft') n = (i - 1 + tabs.length) % tabs.length;
    if (e.key === 'Home') n = 0;
    if (e.key === 'End') n = tabs.length - 1;
    if (n !== null) { e.preventDefault(); this.select(tabs[n].dataset.tab, true); }
  },
});
