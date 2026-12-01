/** Modal berbasis <dialog>. Buka: SK.modal.open('id') atau dispatch event 'sk-modal-open' { id }. */
export const modal = {
  open(id) {
    const d = document.getElementById(id);
    if (d && !d.open) d.showModal();
    return d;
  },
  close(id) {
    const d = id ? document.getElementById(id) : document.querySelector('dialog.sk-modal[open]:last-of-type');
    if (d?.open) d.close();
  },
};
