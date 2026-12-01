let overlay, count = 0;

/** Overlay loading satu halaman. Panggilan bertingkat aman (dihitung). */
export const loading = {
  show(text = 'Memuat…') {
    count++;
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.className = 'sk-loading-overlay';
      overlay.setAttribute('role', 'status');
      overlay.setAttribute('aria-live', 'polite');
      overlay.innerHTML = '<div class="sk-loading-box"><span class="sk-spinner"></span><span data-text></span></div>';
      document.body.appendChild(overlay);
    }
    overlay.querySelector('[data-text]').textContent = text;
  },
  hide(force = false) {
    count = force ? 0 : Math.max(0, count - 1);
    if (!count && overlay) { overlay.remove(); overlay = null; }
  },
  /** Jalankan promise sambil menampilkan overlay. */
  async wrap(promise, text) {
    loading.show(text);
    try { return await (typeof promise === 'function' ? promise() : promise); } finally { loading.hide(); }
  },
  /** Tandai tombol sedang memproses. */
  button(btn, on = true) {
    if (!btn) return;
    btn.classList.toggle('is-loading', on);
    btn.toggleAttribute('disabled', on);
    btn.setAttribute('aria-busy', on ? 'true' : 'false');
  },
};
