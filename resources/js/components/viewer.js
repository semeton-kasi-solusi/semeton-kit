import { BASE } from '../core/base.js';
import { icons, escapeHtml, fileKind, extOf } from '../core/icons.js';

/* ---------- Image viewer (Viewer.js) ---------- */

/** Buka daftar gambar di viewer layar penuh. images: [{ src, full?, alt? }] atau ['url', ...] */
export async function viewImages(images, index = 0) {
  const { default: Viewer } = await import('viewerjs');
  const list = images.map((i) => (typeof i === 'string' ? { src: i } : i));
  const ul = document.createElement('ul');
  ul.hidden = true;
  ul.innerHTML = list.map((i) => `<li><img src="${escapeHtml(i.thumb || i.src)}" data-full="${escapeHtml(i.full || i.src)}" alt="${escapeHtml(i.alt || '')}"></li>`).join('');
  document.body.appendChild(ul);
  const v = new Viewer(ul, {
    url: (img) => img.dataset.full,
    navbar: list.length > 1,
    title: [1, (img, data) => img.alt || `${data.naturalWidth} × ${data.naturalHeight}`],
    toolbar: { zoomIn: 1, zoomOut: 1, oneToOne: 1, reset: 1, prev: list.length > 1, next: list.length > 1, rotateLeft: 1, rotateRight: 1, play: 0, flipHorizontal: 0, flipVertical: 0 },
    transition: true,
    zIndex: 1095,
    hidden() { v.destroy(); ul.remove(); },
  });
  v.view(index);
  return v;
}

/** Alpine: galeri thumbnail. cfg.images = [{ src, full?, alt? }] */
export const gallery = (cfg = {}) => ({
  images: cfg.images || [],
  open(i = 0) {
    const imgs = this.images.length ? this.images
      : [...this.$el.querySelectorAll('img')].map((img) => ({ src: img.currentSrc || img.src, full: img.dataset.full, alt: img.alt }));
    viewImages(imgs, i);
  },
});

/* ---------- Document viewer (PDF.js) ---------- */

let pdfjsPromise;
const loadPdfjs = () => (pdfjsPromise ||= import('pdfjs-dist').then((m) => {
  m.GlobalWorkerOptions.workerSrc = new URL('pdf.worker.min.mjs', BASE).href;
  return m;
}));

const openDialog = (title, size = 'xl') => {
  const dlg = document.createElement('dialog');
  dlg.className = `sk-modal sk-modal-${size}`;
  dlg.innerHTML = `<div class="sk-docviewer">
      <div class="sk-docviewer-bar" data-bar><span class="sk-docviewer-title">${escapeHtml(title)}</span>
        <span data-tools style="display:contents"></span>
        <a class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" data-download title="Unduh" aria-label="Unduh" download>${icons.download}</a>
        <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" data-close title="Tutup" aria-label="Tutup">${icons.x}</button>
      </div>
      <div class="sk-docviewer-pages" data-body><div class="sk-docviewer-msg"><span class="sk-spinner sk-spinner-lg"></span><span>Memuat dokumen…</span></div></div>
    </div>`;
  document.body.appendChild(dlg);
  dlg.querySelector('[data-close]').addEventListener('click', () => dlg.close());
  dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
  dlg.showModal();
  return dlg;
};

async function renderPdf(dlg, url) {
  const body = dlg.querySelector('[data-body]');
  const tools = dlg.querySelector('[data-tools]');
  const pdfjs = await loadPdfjs();
  const task = pdfjs.getDocument({ url, withCredentials: true });
  const doc = await task.promise;
  let scale = 1;
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  const fit = async () => {
    const p = await doc.getPage(1);
    const w = p.getViewport({ scale: 1 }).width;
    scale = Math.min(1.5, Math.max(0.5, (body.clientWidth - 32) / w));
  };
  await fit();

  tools.innerHTML = `
    <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" data-act="out" title="Perkecil" aria-label="Perkecil">${icons.zoomOut}</button>
    <span data-zoom style="min-width:3rem;text-align:center;font-variant-numeric:tabular-nums">100%</span>
    <button type="button" class="sk-btn sk-btn-ghost sk-btn-sm sk-btn-icon" data-act="in" title="Perbesar" aria-label="Perbesar">${icons.zoomIn}</button>
    <span style="width:1px;height:1.25rem;background:var(--sk-border);margin-inline:0.25rem"></span>
    <input class="sk-input sk-input-sm" data-page type="number" min="1" max="${doc.numPages}" value="1" aria-label="Halaman">
    <span style="color:var(--sk-muted)">/ ${doc.numPages}</span>`;

  const pages = [];
  const observer = new IntersectionObserver((entries) => entries.forEach((en) => {
    if (en.isIntersecting) draw(pages[Number(en.target.dataset.n) - 1]);
  }), { root: body, rootMargin: '400px 0px' });

  const draw = async (pg) => {
    if (!pg || pg.renderedScale === scale) return;
    pg.renderedScale = scale;
    pg.task?.cancel();
    const page = await doc.getPage(pg.n);
    const vp = page.getViewport({ scale });
    const c = pg.canvas;
    c.width = Math.floor(vp.width * dpr); c.height = Math.floor(vp.height * dpr);
    c.style.width = `${Math.floor(vp.width)}px`; c.style.height = `${Math.floor(vp.height)}px`;
    pg.task = page.render({ canvas: c, canvasContext: c.getContext('2d'), viewport: vp, transform: dpr !== 1 ? [dpr, 0, 0, dpr, 0, 0] : undefined });
    pg.task.promise.catch(() => {});
  };

  const layout = async () => {
    const first = await doc.getPage(1);
    const vp = first.getViewport({ scale });
    pages.forEach((pg) => { pg.renderedScale = null; pg.canvas.style.width = `${Math.floor(vp.width)}px`; pg.canvas.style.height = `${Math.floor(vp.height)}px`; });
    dlg.querySelector('[data-zoom]').textContent = `${Math.round(scale * 100)}%`;
    pages.forEach((pg) => { observer.unobserve(pg.canvas); observer.observe(pg.canvas); });
  };

  body.innerHTML = '';
  for (let n = 1; n <= doc.numPages; n++) {
    const canvas = document.createElement('canvas');
    canvas.dataset.n = n;
    canvas.setAttribute('role', 'img');
    canvas.setAttribute('aria-label', `Halaman ${n}`);
    body.appendChild(canvas);
    pages.push({ n, canvas });
  }
  await layout();

  const pageInput = dlg.querySelector('[data-page]');
  body.addEventListener('scroll', () => {
    const mid = body.scrollTop + body.clientHeight / 3;
    const cur = pages.find((p) => p.canvas.offsetTop + p.canvas.offsetHeight > mid);
    if (cur && document.activeElement !== pageInput) pageInput.value = cur.n;
  }, { passive: true });
  pageInput.addEventListener('change', () => pages[Math.min(doc.numPages, Math.max(1, +pageInput.value)) - 1]?.canvas.scrollIntoView({ block: 'start' }));
  tools.addEventListener('click', (e) => {
    const act = e.target.closest('[data-act]')?.dataset.act;
    if (!act) return;
    scale = Math.min(3, Math.max(0.4, scale + (act === 'in' ? 0.2 : -0.2)));
    layout();
  });
  dlg.addEventListener('close', () => { observer.disconnect(); task.destroy?.(); dlg.remove(); });
}

/**
 * Preview file apa pun: gambar -> image viewer, PDF -> PDF.js, video/teks -> pemutar bawaan,
 * Office -> PDF hasil konversi server (opsi `pdf`) atau kartu unduh.
 * opts: { url, name, mime, pdf?, download? }
 */
export async function preview(opts) {
  const o = typeof opts === 'string' ? { url: opts } : opts;
  const name = o.name || decodeURIComponent(o.url.split('?')[0].split('/').pop() || 'Dokumen');
  const kind = fileKind(o.mime || name);
  if (kind === 'image') return viewImages([{ src: o.url, alt: name }]);

  const dlg = openDialog(name, kind === 'pdf' || o.pdf ? 'xl' : 'lg');
  const dl = dlg.querySelector('[data-download]');
  dl.href = o.download || o.url;
  dl.setAttribute('download', name);
  const body = dlg.querySelector('[data-body]');

  try {
    if (kind === 'pdf' || o.pdf) return await renderPdf(dlg, o.pdf || o.url);
    if (kind === 'video') { body.outerHTML = `<video class="sk-docviewer-media" src="${escapeHtml(o.url)}" controls autoplay></video>`; return; }
    if (kind === 'text') { body.outerHTML = `<iframe src="${escapeHtml(o.url)}" title="${escapeHtml(name)}" sandbox></iframe>`; return; }
    body.innerHTML = `<div class="sk-docviewer-msg">
        <span class="sk-file-icon is-${kind}" style="width:3rem;height:3rem">${escapeHtml(extOf(name))}</span>
        <strong style="color:var(--sk-fg)">Pratinjau tidak tersedia</strong>
        <span style="font-size:var(--sk-text-sm)">File ini tidak dapat ditampilkan di browser. Silakan unduh untuk membukanya.</span>
        <a class="sk-btn sk-btn-primary sk-btn-sm" href="${escapeHtml(o.download || o.url)}" download>${icons.download} Unduh file</a>
      </div>`;
  } catch (e) {
    console.error('[semeton-kit] preview gagal', e);
    body.innerHTML = `<div class="sk-docviewer-msg"><strong style="color:var(--sk-fg)">Dokumen gagal dimuat</strong><span style="font-size:var(--sk-text-sm)">${escapeHtml(e?.message || '')}</span></div>`;
  }
}
