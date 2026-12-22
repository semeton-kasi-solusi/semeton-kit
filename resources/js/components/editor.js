import { watchWire } from '../core/icons.js';
import { cleanHtml, safeUrl, textToHtml } from '../core/html.js';

/**
 * Editor teks ringan tanpa dependency: contenteditable + document.execCommand (undo/redo bawaan browser).
 * Nilai HTML yang sudah dirapikan disimpan di <textarea x-ref="input">, jadi form biasa dan wire:model tetap jalan.
 */
const STATES = { bold: 'bold', italic: 'italic', underline: 'underline', strike: 'strikeThrough', ul: 'insertUnorderedList', ol: 'insertOrderedList' };

/** Posisi kursor sebagai jumlah karakter dari awal editor, dan sebaliknya (node teks bisa diganti browser). */
const textOffset = (root, node, offset) => {
  const range = document.createRange();
  range.setStart(root, 0);
  range.setEnd(node, offset);
  return range.toString().length;
};
const pointAt = (root, offset, atStart) => {
  const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
  let node = null;
  while (walker.nextNode()) {
    node = walker.currentNode;
    // Di batas dua baris, awal baris berikutnya dan akhir baris ini bernilai sama; atStart memilih yang berikutnya.
    if (atStart ? offset < node.length : offset <= node.length) return [node, offset];
    offset -= node.length;
  }
  return node ? [node, node.length] : [root, 0];
};

export default () => {
  let saved = null; // Range disimpan di luar state Alpine agar tidak dibungkus Proxy.
  let onSelect = null;
  let last = '';

  return {
    active: {},
    empty: true,
    linkOpen: false,
    linkUrl: '',
    linkError: false,

    init() {
      const { input, body } = this.$refs;
      this.load(input.value);
      onSelect = () => this.refresh();
      document.addEventListener('selectionchange', onSelect);
      input.form?.addEventListener('reset', () => setTimeout(() => this.load(input.value)));
      watchWire(this, input, (v) => { if ((v || '') !== last) this.load(v || ''); });
      body.addEventListener('focus', () => {
        document.execCommand('defaultParagraphSeparator', false, 'p');
        document.execCommand('styleWithCSS', false, false);
      });
    },
    destroy() { document.removeEventListener('selectionchange', onSelect); },

    load(html) {
      last = html;
      this.$refs.body.innerHTML = cleanHtml(html) || '<p><br></p>';
      this.checkEmpty();
    },
    checkEmpty() {
      const { body } = this.$refs;
      this.empty = !body.textContent.trim() && !body.querySelector('li, blockquote, h2, h3, h4, hr');
    },
    update() {
      const { input, body } = this.$refs;
      this.checkEmpty();
      const html = cleanHtml(body);
      if (html === last) return;
      last = html;
      input.value = html;
      input.dispatchEvent(new Event('input', { bubbles: true }));
    },

    /** Elemen terdekat di posisi kursor, hanya di dalam editor ini. */
    at(selector) {
      const { body } = this.$refs;
      const node = getSelection().anchorNode;
      if (!node || !body.contains(node)) return null;
      const el = (node.nodeType === 1 ? node : node.parentElement).closest(selector);
      return el && el !== body && body.contains(el) ? el : null;
    },
    /** Seleksi berada di dalam, atau memuat, elemen ini? */
    touches(selector) {
      const sel = getSelection();
      return !!this.at(selector) || (sel.rangeCount > 0 && !!sel.getRangeAt(0).cloneContents().querySelector(selector));
    },
    refresh() {
      const { body } = this.$refs;
      if (!body || !body.contains(getSelection().anchorNode)) return;
      const active = Object.fromEntries(Object.entries(STATES).map(([k, cmd]) => [k, document.queryCommandState(cmd)]));
      const heading = this.at('h2, h3');
      if (heading) active.bold = false;
      this.active = { ...active, h2: heading?.tagName === 'H2', h3: heading?.tagName === 'H3', quote: !!this.at('blockquote'), link: !!this.at('a') };
    },

    run(name) {
      const { body } = this.$refs;
      if (body.contentEditable !== 'true') return;
      if (name === 'link') { this.openLink(); return; }
      body.focus();
      const exec = (cmd, value = null) => document.execCommand(cmd, false, value);
      if (name === 'ul' || name === 'ol') {
        // Chrome memindahkan kursor ke awal baris setelah membuat daftar; kembalikan ke posisi semula.
        const sel = getSelection();
        const { anchorNode, anchorOffset, focusNode, focusOffset } = sel;
        const inText = anchorNode?.nodeType === 3 && focusNode?.nodeType === 3;
        const from = inText && textOffset(body, anchorNode, anchorOffset);
        const to = inText && textOffset(body, focusNode, focusOffset);
        exec(STATES[name]);
        if (inText) sel.setBaseAndExtent(...pointAt(body, from, anchorOffset === 0), ...pointAt(body, to, focusOffset === 0));
      } else if (STATES[name]) exec(STATES[name]);
      else if (name === 'h2' || name === 'h3') exec('formatBlock', this.at(name) ? 'p' : name);
      else if (name === 'quote') {
        if (this.at('blockquote')) {
          exec('formatBlock', 'p');
          if (this.at('blockquote')) exec('outdent');
        } else exec('formatBlock', 'blockquote');
      } else if (name === 'clear') { exec('removeFormat'); if (this.touches('a')) exec('unlink'); if (this.touches('h2, h3')) exec('formatBlock', 'p'); }
      else exec(name); // undo, redo
      this.update();
      this.refresh();
    },

    openLink() {
      const { body } = this.$refs;
      const sel = getSelection();
      if (!sel.rangeCount || !body.contains(sel.anchorNode)) {
        body.focus();
        sel.selectAllChildren(body);
        sel.collapseToEnd();
      }
      const a = this.at('a');
      if (a) sel.selectAllChildren(a);
      saved = sel.getRangeAt(0).cloneRange();
      this.linkUrl = a?.getAttribute('href') || '';
      this.linkError = false;
      this.linkOpen = true;
      this.$nextTick(() => this.$refs.url.select());
    },
    restore() {
      this.linkOpen = false;
      this.$refs.body.focus();
      if (!saved) return;
      const sel = getSelection();
      sel.removeAllRanges();
      sel.addRange(saved);
      saved = null;
    },
    applyLink() {
      const typed = this.linkUrl.trim();
      const url = safeUrl(typed);
      if (typed && !url) { this.linkError = true; return; }
      this.restore();
      if (!url) document.execCommand('unlink');
      else if (getSelection().isCollapsed) {
        const a = document.createElement('a');
        a.href = url;
        a.textContent = typed;
        document.execCommand('insertHTML', false, a.outerHTML);
      } else document.execCommand('createLink', false, url);
      this.update();
      this.refresh();
    },
    removeLink() { this.linkUrl = ''; this.applyLink(); },

    paste(e) {
      const data = e.clipboardData || e.dataTransfer;
      e.preventDefault();
      const raw = data.getData('text/html');
      let html = raw ? cleanHtml(raw, { paste: true }) : textToHtml(data.getData('text/plain'));
      // Satu paragraf ditempel sebagai teks sebaris agar tidak memecah paragraf yang sedang ditulis.
      const one = html.match(/^<p>((?:(?!<p>|<\/p>).)*)<\/p>$/s);
      if (one) html = one[1];
      if (html) document.execCommand('insertHTML', false, html);
      this.update();
    },
    keydown(e) {
      if ((e.metaKey || e.ctrlKey) && !e.shiftKey && e.key.toLowerCase() === 'k') { e.preventDefault(); this.openLink(); }
      // Tab hanya dipakai di dalam daftar; di tempat lain tetap memindahkan fokus.
      if (e.key === 'Tab' && this.at('li') && (!e.shiftKey || this.at(':is(ul, ol) :is(ul, ol) li'))) {
        e.preventDefault();
        document.execCommand(e.shiftKey ? 'outdent' : 'indent');
        this.update();
      }
    },
    /** Panah kiri/kanan berpindah antar tombol toolbar. */
    toolbarKey(e) {
      const dir = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
      if (!dir) return;
      const items = [...e.currentTarget.querySelectorAll('button')];
      const next = items[(items.indexOf(document.activeElement) + dir + items.length) % items.length];
      e.preventDefault();
      items.forEach((b) => { b.tabIndex = b === next ? 0 : -1; });
      next.focus();
    },
  };
};
