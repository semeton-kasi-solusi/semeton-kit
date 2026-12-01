import { watchWire } from '../core/icons.js';

const buildUrl = (base, params) => {
  const u = new URL(base, window.location.href);
  Object.entries(params).forEach(([k, v]) => { if (v !== undefined && v !== null && v !== '') u.searchParams.set(k, v); });
  return u.toString();
};

/**
 * Select seperti select2 berbasis Tom Select.
 * cfg: { url, perPage, minChars, tags, clearable, placeholder, size, dependsOn, dependsParam, params, create }
 * Respons server (url): { data: [{ id, text, description? }], meta: { page, has_more | last_page } }
 */
export default (cfg = {}) => ({
  ts: null,
  async init() {
    const el = this.$refs.select;
    const { default: TomSelect } = await import('tom-select');
    const plugins = {};
    if (el.multiple) plugins.remove_button = { title: 'Hapus' };
    if (cfg.clearable && !el.multiple) plugins.clear_button = { title: 'Kosongkan', html: (d) => `<div class="${d.className}" title="${d.title}">&times;</div>` };
    if (cfg.url) plugins.virtual_scroll = {};

    const depValue = () => {
      if (!cfg.dependsOn) return undefined;
      const scope = el.closest('form') || document;
      return scope.querySelector(`[name="${cfg.dependsOn}"]`)?.value;
    };

    const settings = {
      plugins,
      wrapperClass: `ts-wrapper sk-ts${cfg.size === 'sm' ? ' sk-ts-sm' : ''}`,
      dropdownClass: 'ts-dropdown sk-ts-dropdown',
      dropdownParent: 'body',
      create: !!(cfg.tags || cfg.create),
      persist: false,
      allowEmptyOption: false,
      maxOptions: 500,
      placeholder: cfg.placeholder || el.getAttribute('placeholder') || undefined,
      valueField: 'value',
      labelField: 'text',
      searchField: ['text'],
      render: {
        no_results: () => '<div class="no-results">Tidak ada hasil</div>',
        loading_more: () => '<div class="loading-more-results">Memuat…</div>',
        no_more_results: () => '<div class="no-more-results">Semua data sudah ditampilkan</div>',
        option_create: (d, e) => `<div class="create">Tambah <strong>${e(d.input)}</strong>…</div>`,
        option: (d, e) => `<div>${e(d.text)}${d.description ? `<span class="sk-ts-option-desc">${e(d.description)}</span>` : ''}</div>`,
      },
    };

    if (cfg.url) {
      Object.assign(settings, {
        valueField: cfg.valueField || 'id',
        preload: 'focus',
        score: () => () => 1, // urutan & penyaringan diserahkan ke server
        shouldLoad: (q) => q.length >= (cfg.minChars ?? 0),
        firstUrl: (q) => buildUrl(cfg.url, { ...(cfg.params || {}), q, page: 1, per_page: cfg.perPage || 20, [cfg.dependsParam || cfg.dependsOn]: depValue() }),
        load(q, callback) {
          const url = this.getUrl(q);
          fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then((r) => (r.ok ? r.json() : Promise.reject(r)))
            .then((json) => {
              const m = json.meta || {};
              const more = m.has_more ?? (m.last_page ? m.page < m.last_page : false);
              if (more) {
                const next = new URL(url); next.searchParams.set('page', (m.page || 1) + 1);
                this.setNextUrl(q, next.toString());
              }
              callback(json.data || []);
            })
            .catch(() => callback());
        },
      });
    }

    this.ts = new TomSelect(el, { ...settings, ...(cfg.options || {}) });
    if (el.getAttribute('aria-invalid') === 'true') this.ts.wrapper.classList.add('is-invalid');

    // Livewire 3/4: nilai yang diubah dari server (reset form, isi awal) ikut tampil di kontrol.
    watchWire(this, el, (v) => {
      const next = Array.isArray(v) ? v.map(String) : v == null ? '' : String(v);
      if (JSON.stringify(this.ts.getValue()) !== JSON.stringify(next)) this.ts.setValue(next, true);
    });

    // Select bertingkat: kosongkan & muat ulang ketika field induk berubah.
    if (cfg.dependsOn) {
      const scope = el.closest('form') || document;
      scope.addEventListener('change', (e) => {
        if (e.target.name !== cfg.dependsOn) return;
        this.ts.clear(); this.ts.clearOptions();
        this.ts.clearPagination?.();
        this.ts.loadedSearches = {};
        this.ts.wrapper.classList.remove('preloaded'); // muat ulang saat fokus berikutnya
        if (depValue()) this.ts.enable(); else this.ts.disable();
      });
      if (!depValue()) this.ts.disable();
    }
  },
  destroy() { this.ts?.destroy(); },
});
