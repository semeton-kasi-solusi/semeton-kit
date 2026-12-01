// Ikon garis (gaya Lucide), 24x24, stroke currentColor.
const svg = (d) => `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${d}</svg>`;

export const icons = {
  success: svg('<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>'),
  danger: svg('<circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>'),
  warning: svg('<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>'),
  info: svg('<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>'),
  question: svg('<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>'),
  trash: svg('<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>'),
  x: svg('<path d="M18 6 6 18"/><path d="m6 6 12 12"/>'),
  chevronLeft: svg('<path d="m15 18-6-6 6-6"/>'),
  chevronRight: svg('<path d="m9 18 6-6-6-6"/>'),
  zoomIn: svg('<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/>'),
  zoomOut: svg('<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M8 11h6"/>'),
  download: svg('<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>'),
  file: svg('<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/>'),
  rotate: svg('<path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/>'),
};

export const escapeHtml = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

export const formatBytes = (n) => {
  if (!n && n !== 0) return '';
  const u = ['B', 'KB', 'MB', 'GB'];
  let i = 0;
  while (n >= 1024 && i < u.length - 1) { n /= 1024; i++; }
  return `${n.toFixed(i ? 1 : 0)} ${u[i]}`;
};

export const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content;

export const fileKind = (nameOrMime = '') => {
  const s = String(nameOrMime).toLowerCase().split('?')[0];
  if (/^image\/|\.(png|jpe?g|gif|webp|avif|bmp|svg)$/.test(s)) return 'image';
  if (/pdf$/.test(s)) return 'pdf';
  if (/^video\/|\.(mp4|webm|ogg|mov)$/.test(s)) return 'video';
  if (/(msword|wordprocessingml|\.docx?$|\.odt$|\.rtf$)/.test(s)) return 'doc';
  if (/(ms-excel|spreadsheetml|\.xlsx?$|\.ods$|\.csv$)/.test(s)) return 'xls';
  if (/(ms-powerpoint|presentationml|\.pptx?$|\.odp$)/.test(s)) return 'ppt';
  if (/^text\/|\.(txt|log|md|json)$/.test(s)) return 'text';
  return 'other';
};

export const extOf = (name = '') => (String(name).split('?')[0].split('.').pop() || '').slice(0, 4);

/** Nama properti wire:model pada elemen (bila ada). */
export const wireModel = (el) => [...(el?.attributes || [])].find((a) => a.name.startsWith('wire:model'))?.value;

/** Pantau properti Livewire 3/4 dari dalam wire:ignore. Livewire 2 / tanpa Livewire: diam saja. */
export const watchWire = (ctx, el, cb) => {
  const prop = wireModel(el);
  if (!prop) return;
  try { ctx.$wire?.$watch?.(prop, cb); } catch { /* bukan di dalam komponen Livewire */ }
};
