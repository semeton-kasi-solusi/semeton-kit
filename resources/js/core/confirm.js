import { icons, escapeHtml } from './icons.js';

/**
 * await confirm('Hapus data ini?') -> true/false
 * await confirm({ title, message, confirmText, cancelText, variant: 'danger'|'warning'|'primary' })
 */
export function confirm(input = {}) {
  const o = typeof input === 'string' ? { title: input } : { ...input };
  const variant = o.variant || 'primary';
  const icon = variant === 'danger' ? icons.trash : variant === 'warning' ? icons.warning : icons.question;
  const btnClass = variant === 'danger' ? 'sk-btn-danger' : variant === 'warning' ? 'sk-btn-warning' : 'sk-btn-primary';

  return new Promise((resolve) => {
    const dlg = document.createElement('dialog');
    dlg.className = `sk-modal sk-modal-sm sk-confirm is-${variant}`;
    dlg.setAttribute('aria-labelledby', 'sk-confirm-title');
    dlg.innerHTML = `
      <div class="sk-modal-body">
        <span class="sk-confirm-icon">${icon}</span>
        <div>
          <div class="sk-modal-title" id="sk-confirm-title">${escapeHtml(o.title || 'Apakah Anda yakin?')}</div>
          ${o.message ? `<div class="sk-modal-desc">${escapeHtml(o.message)}</div>` : ''}
        </div>
      </div>
      <div class="sk-modal-footer">
        <button type="button" class="sk-btn" data-act="cancel">${escapeHtml(o.cancelText || 'Batal')}</button>
        <button type="button" class="sk-btn ${btnClass}" data-act="ok">${escapeHtml(o.confirmText || (variant === 'danger' ? 'Hapus' : 'Ya, lanjutkan'))}</button>
      </div>`;
    let result = false;
    dlg.addEventListener('click', (e) => {
      const act = e.target.closest('[data-act]')?.dataset.act;
      if (act) { result = act === 'ok'; dlg.close(); }
      else if (e.target === dlg) dlg.close(); // klik backdrop
    });
    dlg.addEventListener('close', () => { dlg.remove(); resolve(result); });
    document.body.appendChild(dlg);
    dlg.showModal();
    // Fokus default ke "Batal" untuk aksi berbahaya agar Enter tidak langsung menghapus.
    dlg.querySelector(variant === 'danger' ? '[data-act="cancel"]' : '[data-act="ok"]').focus();
  });
}

/** Opsi dari atribut data-sk-confirm-* pada elemen. */
export const confirmOptionsFrom = (el) => ({
  title: el.dataset.skConfirm || undefined,
  message: el.dataset.skConfirmMessage,
  confirmText: el.dataset.skConfirmOk,
  cancelText: el.dataset.skConfirmCancel,
  variant: el.dataset.skConfirmVariant || (/(hapus|delete|destroy)/i.test(el.dataset.skConfirm || '') ? 'danger' : 'primary'),
});
