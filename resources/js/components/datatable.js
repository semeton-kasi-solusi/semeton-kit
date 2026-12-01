import { escapeHtml } from '../core/icons.js';

const nf = new Intl.NumberFormat('id-ID');
const cf = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
const df = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
const dtf = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
const get = (o, path) => String(path).split('.').reduce((v, k) => (v == null ? v : v[k]), o);
const initials = (s) => String(s || '?').trim().split(/\s+/).slice(0, 2).map((w) => w[0]).join('').toUpperCase();

const SORT_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg>';
const SORT_ASC = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 9 5-5 5 5"/></svg>';
const SORT_DESC = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5"/></svg>';

/**
 * Tabel serverside (Blade / API).
 * cfg: { url, columns, filters, perPage, perPageOptions, sort, dir, key, syncUrl, id }
 * Request : ?q=&page=&per_page=&sort=&dir=&filter[x]=
 * Respons : { data: [...], meta: { page, per_page, total, last_page } }
 */
export default (cfg = {}) => ({
  columns: cfg.columns || [],
  filterDefs: cfg.filters || [],
  rows: [],
  meta: { page: 1, per_page: cfg.perPage || 10, total: 0, last_page: 1 },
  q: '',
  sort: cfg.sort || null,
  dir: cfg.dir || 'asc',
  filters: Object.fromEntries((cfg.filters || []).map((f) => [f.key, f.value ?? ''])),
  loading: true,
  loaded: false,
  error: null,
  _ctrl: null,
  _t: null,

  init() {
    if (cfg.syncUrl) this.readUrl();
    this.fetch();
    this.$watch('q', () => { clearTimeout(this._t); this._t = setTimeout(() => this.reload(), 300); });
    this.$watch('filters', () => this.reload());
    window.addEventListener('sk-table-reload', (e) => { if (!e.detail?.id || e.detail.id === cfg.id) this.fetch(); });
  },
  reload() { this.meta.page = 1; this.fetch(); },

  params() {
    const p = new URLSearchParams();
    if (this.q) p.set('q', this.q);
    p.set('page', this.meta.page);
    p.set('per_page', this.meta.per_page);
    if (this.sort) { p.set('sort', this.sort); p.set('dir', this.dir); }
    Object.entries(this.filters).forEach(([k, v]) => { if (v !== '' && v != null) p.set(`filter[${k}]`, v); });
    return p;
  },
  readUrl() {
    const s = new URLSearchParams(window.location.search);
    this.q = s.get('q') || '';
    this.meta.page = +s.get('page') || 1;
    this.meta.per_page = +s.get('per_page') || this.meta.per_page;
    this.sort = s.get('sort') || this.sort;
    this.dir = s.get('dir') || this.dir;
    Object.keys(this.filters).forEach((k) => { this.filters[k] = s.get(`filter[${k}]`) ?? this.filters[k]; });
  },

  async fetch() {
    this._ctrl?.abort();
    this._ctrl = new AbortController();
    this.loading = true;
    this.error = null;
    const p = this.params();
    if (cfg.syncUrl) history.replaceState(null, '', `${location.pathname}?${p}`);
    try {
      const u = new URL(cfg.url, location.href);
      p.forEach((v, k) => u.searchParams.set(k, v));
      const r = await fetch(u, { signal: this._ctrl.signal, headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      if (!r.ok) throw new Error(`HTTP ${r.status}`);
      const j = await r.json();
      this.rows = j.data || [];
      this.meta = { ...this.meta, ...(j.meta || {}) };
      this.loaded = true;
      this.loading = false;
    } catch (e) {
      if (e.name === 'AbortError') return;
      this.error = 'Data gagal dimuat.';
      this.loading = false;
    }
  },

  sortBy(key) {
    if (this.sort === key) this.dir = this.dir === 'asc' ? 'desc' : 'asc';
    else { this.sort = key; this.dir = 'asc'; }
    this.fetch();
  },
  sortIcon(key) { return this.sort !== key ? SORT_ICON : this.dir === 'asc' ? SORT_ASC : SORT_DESC; },
  ariaSort(key) { return this.sort !== key ? 'none' : this.dir === 'asc' ? 'ascending' : 'descending'; },
  go(p) { if (p < 1 || p > this.meta.last_page || p === this.meta.page) return; this.meta.page = p; this.fetch(); },
  setPerPage(n) { this.meta.per_page = +n; this.reload(); },
  get from() { return this.meta.total ? (this.meta.page - 1) * this.meta.per_page + 1 : 0; },
  get to() { return Math.min(this.meta.page * this.meta.per_page, this.meta.total); },
  get pages() {
    const last = this.meta.last_page, cur = this.meta.page, out = [];
    if (last <= 7) { for (let i = 1; i <= last; i++) out.push(i); return out; }
    out.push(1);
    if (cur > 3) out.push('…');
    for (let i = Math.max(2, cur - 1); i <= Math.min(last - 1, cur + 1); i++) out.push(i);
    if (cur < last - 2) out.push('…');
    out.push(last);
    return out;
  },
  filterLabel(f) {
    const v = this.filters[f.key];
    if (v === '' || v == null) return f.allLabel || 'Semua';
    return (f.options.find((o) => String(o.value) === String(v)) || {}).label ?? v;
  },
  row(key) { return get(this, key); },

  /** HTML sel sesuai format kolom. Semua nilai di-escape. */
  cell(row, c) {
    const v = get(row, c.key);
    const e = escapeHtml;
    switch (c.format) {
      case 'user': {
        const img = c.avatar && get(row, c.avatar);
        const sub = c.sub && get(row, c.sub);
        return `<div class="sk-cell-user"><span class="sk-avatar">${img ? `<img src="${e(img)}" alt="" loading="lazy">` : e(initials(v))}</span>
          <span><span class="sk-cell-title">${e(v)}</span>${sub ? `<span class="sk-cell-sub">${e(sub)}</span>` : ''}</span></div>`;
      }
      case 'stack': {
        const sub = c.sub && get(row, c.sub);
        return `<span class="sk-cell-title">${e(v)}</span>${sub ? `<span class="sk-cell-sub">${e(sub)}</span>` : ''}`;
      }
      case 'badge': {
        const variant = (c.badges || {})[v] || '';
        const label = (c.labels || {})[v] ?? v;
        return v == null || v === '' ? '' : `<span class="sk-badge ${variant ? `sk-badge-${e(variant)}` : ''}">${e(label)}</span>`;
      }
      case 'boolean': return v ? `<span class="sk-badge sk-badge-success">${e(c.true || 'Ya')}</span>` : `<span class="sk-badge">${e(c.false || 'Tidak')}</span>`;
      case 'number': return v == null ? '' : e(nf.format(v));
      case 'currency': return v == null ? '' : e(cf.format(v));
      case 'date': return v ? e(df.format(new Date(v))) : '';
      case 'datetime': return v ? e(dtf.format(new Date(v))) : '';
      case 'link': return v ? `<a href="${e(get(row, c.href) || v)}" style="text-decoration:underline;text-underline-offset:3px">${e(v)}</a>` : '';
      default: return e(v ?? '');
    }
  },
});
