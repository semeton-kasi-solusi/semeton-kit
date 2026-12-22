/**
 * Semeton Kit — entry JS.
 * - Mendaftarkan komponen Alpine (Alpine TIDAK dibundel; pakai Alpine dari Livewire 3/4 atau dist/alpine.js).
 * - window.SK: toast, confirm, loading, modal, preview, viewImages.
 * - Perilaku global lewat atribut data-sk-* (konfirmasi, modal, preview, loading).
 */
import { BASE } from './core/base.js';
import { toast, setToastPosition } from './core/toast.js';
import { confirm, confirmOptionsFrom } from './core/confirm.js';
import { loading } from './core/loading.js';
import { modal } from './core/modal.js';
import { sidebar, initSidebar } from './core/sidebar.js';
import select from './components/select.js';
import datepicker from './components/datepicker.js';
import textarea from './components/textarea.js';
import editor from './components/editor.js';
import number from './components/number.js';
import upload from './components/upload.js';
import dropdown, { filter } from './components/dropdown.js';
import datatable from './components/datatable.js';
import tabs from './components/tabs.js';
import { viewImages, gallery, preview } from './components/viewer.js';

const SK = (window.SK = { version: '0.2.0', base: BASE.href, toast, confirm, loading, modal, sidebar, preview, viewImages, setToastPosition });

/* ---------- Alpine ---------- */
let registered = false;
const register = (Alpine) => {
  if (registered || !Alpine) return;
  registered = true;
  Alpine.data('skSelect', select);
  Alpine.data('skDatepicker', datepicker);
  Alpine.data('skTextarea', textarea);
  Alpine.data('skEditor', editor);
  Alpine.data('skNumber', number);
  Alpine.data('skUpload', upload);
  Alpine.data('skDropdown', dropdown);
  Alpine.data('skFilter', filter);
  Alpine.data('skDatatable', datatable);
  Alpine.data('skGallery', gallery);
  Alpine.data('skTabs', tabs);
  Alpine.magic('skConfirm', () => confirm);
  Alpine.magic('skToast', () => toast);
};
if (window.Alpine) register(window.Alpine);
document.addEventListener('alpine:init', () => register(window.Alpine));

/* ---------- Konfirmasi lewat atribut ----------
 * <a href="..." data-sk-confirm="Hapus data?" data-sk-method="DELETE">
 * <form data-sk-confirm="Simpan perubahan?">            (termasuk wire:submit)
 * <button wire:click="delete(1)" data-sk-confirm="Hapus?">
 * Opsional: data-sk-confirm-message, -ok, -cancel, -variant (danger|warning|primary)
 */
const passed = new WeakSet();

document.addEventListener('click', async (e) => {
  const el = e.target.closest('[data-sk-confirm]:not(form)');
  if (!el || passed.has(el)) return;
  e.preventDefault();
  e.stopImmediatePropagation();
  if (!(await confirm(confirmOptionsFrom(el)))) return;
  const method = (el.dataset.skMethod || '').toUpperCase();
  if (el.tagName === 'A' && method && method !== 'GET') {
    const f = document.createElement('form');
    f.method = 'POST';
    f.action = el.href;
    f.innerHTML = `<input type="hidden" name="_method" value="${method}"><input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.content || ''}">`;
    document.body.appendChild(f);
    f.submit();
    return;
  }
  passed.add(el);
  el.click();
  setTimeout(() => passed.delete(el));
}, true);

document.addEventListener('submit', async (e) => {
  const form = e.target;
  if (!form.matches?.('form[data-sk-confirm]') || passed.has(form)) return;
  e.preventDefault();
  e.stopImmediatePropagation();
  if (!(await confirm(confirmOptionsFrom(form)))) return;
  passed.add(form);
  form.requestSubmit(e.submitter || undefined);
  setTimeout(() => passed.delete(form));
}, true);

/* ---------- Atribut lain ---------- */
document.addEventListener('click', (e) => {
  const open = e.target.closest('[data-sk-modal-open]');
  if (open) { e.preventDefault(); modal.open(open.dataset.skModalOpen); return; }
  const close = e.target.closest('[data-sk-modal-close]');
  if (close) { e.preventDefault(); close.closest('dialog')?.close(); return; }
  const pv = e.target.closest('[data-sk-preview]');
  if (pv) {
    e.preventDefault();
    preview({ url: pv.dataset.skPreview || pv.getAttribute('href'), name: pv.dataset.skName, mime: pv.dataset.skMime, pdf: pv.dataset.skPdf, download: pv.dataset.skDownload });
    return;
  }
  // Klik backdrop menutup modal (kecuali data-sk-static)
  if (e.target.matches?.('dialog.sk-modal[open]:not([data-sk-static])')) {
    const r = e.target.getBoundingClientRect();
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) e.target.close();
  }
});

// <form data-sk-loading> : tombol submit menampilkan spinner (form POST biasa)
document.addEventListener('submit', (e) => {
  if (e.defaultPrevented || !e.target.matches?.('form[data-sk-loading]')) return;
  loading.button(e.submitter || e.target.querySelector('[type="submit"]'));
});

/* ---------- Event dari server / Livewire ----------
 * Livewire 3/4 : $this->dispatch('sk-toast', type: 'success', message: 'Tersimpan');
 * Livewire 2   : $this->dispatchBrowserEvent('sk-toast', ['type' => 'success', 'message' => 'Tersimpan']);
 */
const detailOf = (e) => (Array.isArray(e.detail) ? e.detail[0] : e.detail) || {};
window.addEventListener('sk-toast', (e) => toast(detailOf(e)));
window.addEventListener('sk-modal-open', (e) => modal.open(detailOf(e).id ?? detailOf(e)));
window.addEventListener('sk-modal-close', (e) => modal.close(detailOf(e).id));
window.addEventListener('sk-loading', (e) => (detailOf(e).show === false ? loading.hide() : loading.show(detailOf(e).text)));

initSidebar();

/* ---------- Flash dari session (<x-sk::toaster />) ---------- */
const flushFlash = () => {
  document.querySelectorAll('script[data-sk-flash]').forEach((s) => {
    try { JSON.parse(s.textContent).forEach((t) => toast(t)); } catch { /* abaikan */ }
    s.remove();
  });
};
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', flushFlash);
else flushFlash();
document.addEventListener('livewire:navigated', flushFlash);

export default SK;
