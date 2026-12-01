import { icons, escapeHtml } from './icons.js';

let region;
const ensureRegion = () => {
  if (region && document.body.contains(region)) return region;
  region = document.querySelector('.sk-toast-region');
  if (!region) {
    region = document.createElement('div');
    region.className = 'sk-toast-region';
    document.body.appendChild(region);
  }
  region.setAttribute('role', 'region');
  region.setAttribute('aria-label', 'Notifikasi');
  return region;
};

const TYPES = { success: 'success', error: 'danger', danger: 'danger', warning: 'warning', info: 'info' };

/**
 * toast('Pesan') | toast({ type, title, message, duration })
 * duration: ms, 0 = tidak hilang otomatis. Default 4000 (error 6000).
 */
export function toast(input, opts = {}) {
  const o = typeof input === 'string' ? { message: input, ...opts } : { ...input };
  const type = TYPES[o.type] || 'info';
  const duration = o.duration ?? (type === 'danger' ? 6000 : 4000);
  const el = document.createElement('div');
  el.className = `sk-toast sk-toast-${type}`;
  el.setAttribute('role', type === 'danger' ? 'alert' : 'status');
  el.innerHTML = `
    <span class="sk-toast-icon">${icons[type]}</span>
    <div class="sk-toast-content">
      ${o.title ? `<div class="sk-toast-title">${escapeHtml(o.title)}</div>` : ''}
      ${o.message ? `<div class="${o.title ? 'sk-toast-body' : ''}">${escapeHtml(o.message)}</div>` : ''}
    </div>
    <button type="button" class="sk-toast-close" aria-label="Tutup">${icons.x}</button>
    ${duration ? `<span class="sk-toast-bar" style="animation-duration:${duration}ms"></span>` : ''}`;

  let timer, remaining = duration, started = Date.now();
  const close = () => {
    clearTimeout(timer);
    el.classList.add('is-leaving');
    el.addEventListener('animationend', () => el.remove(), { once: true });
  };
  const start = () => { if (!remaining) return; started = Date.now(); timer = setTimeout(close, remaining); };
  el.querySelector('.sk-toast-close').addEventListener('click', close);
  el.addEventListener('mouseenter', () => { clearTimeout(timer); remaining -= Date.now() - started; });
  el.addEventListener('mouseleave', start);

  ensureRegion().appendChild(el);
  // Batasi jumlah toast agar tidak menumpuk
  const all = region.querySelectorAll('.sk-toast:not(.is-leaving)');
  if (all.length > 5) all[0].remove();
  start();
  return { close };
}

for (const t of ['success', 'error', 'warning', 'info']) {
  toast[t] = (message, opts = {}) => toast(typeof message === 'object' ? { ...message, type: t } : { message, ...opts, type: t });
}

export function setToastPosition(pos) { ensureRegion().dataset.position = pos; }
