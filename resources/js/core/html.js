/**
 * Merapikan HTML dari contenteditable atau hasil tempel (Word, Google Docs, web) menjadi tag yang diizinkan saja.
 * Ini untuk kerapian; pertahanan XSS tetap di server lewat Semeton\Kit\Support\Html::clean().
 */
const INLINE = { B: 'strong', STRONG: 'strong', I: 'em', EM: 'em', U: 'u', INS: 'u', S: 's', STRIKE: 's', DEL: 's', CODE: 'code' };
const BLOCK = { P: 'p', DIV: 'p', H1: 'h2', H2: 'h2', H3: 'h3', H4: 'h4', H5: 'h4', H6: 'h4' };
const DROP = new Set(['SCRIPT', 'STYLE', 'TITLE', 'META', 'LINK', 'IFRAME', 'OBJECT', 'EMBED', 'NOSCRIPT', 'TEMPLATE', 'TEXTAREA', 'SELECT', 'BUTTON', 'SVG', 'MATH', 'HEAD']);
const BLOCKS = new Set(['P', 'H2', 'H3', 'H4', 'UL', 'OL', 'LI', 'BLOCKQUOTE', 'PRE', 'HR']);

const isBlock = (n) => n.nodeType === 1 && BLOCKS.has(n.tagName);
const isBlank = (n) => (n.nodeType === 3 ? !n.data.trim() : n.tagName !== 'HR' && !n.textContent.trim());

/** URL yang aman untuk tautan, atau null. "contoh.com" dilengkapi menjadi https://contoh.com. */
export const safeUrl = (raw) => {
  // eslint-disable-next-line no-control-regex
  const url = String(raw ?? '').replace(/[\u0000-\u0020]+/g, '');
  if (!url) return null;
  if (/^(https?:|mailto:|tel:|[/#?])/i.test(url)) return url;
  if (/^[^@/:]+@[^@/:]+\.[^@/:]+$/.test(url)) return `mailto:${url}`;
  if (/^[a-z][a-z0-9+.-]*:(?!\d)/i.test(url)) return null;
  return `https://${url}`;
};

/** Kumpulkan node inline yang berurutan ke dalam <tag>; node blok dibiarkan. */
const wrapRuns = (doc, nodes, tag) => {
  const out = [];
  let run = [];
  const flush = () => {
    const hasBr = run.some((n) => n.tagName === 'BR');
    if (run.length && (hasBr || !run.every(isBlank))) {
      const el = doc.createElement(tag);
      el.append(...run);
      out.push(el);
    }
    run = [];
  };
  nodes.forEach((n) => { if (isBlock(n)) { flush(); out.push(n); } else run.push(n); });
  flush();
  return out;
};

/** Bungkus node inline yang berurutan dengan <name>; node blok dan spasi/baris kosong dibiarkan. */
const wrapInline = (doc, nodes, name, href) => {
  const out = [];
  let el = null;
  nodes.forEach((n) => {
    if (isBlock(n) || (!el && isBlank(n))) { el = null; out.push(n); return; }
    if (!el) {
      el = doc.createElement(name);
      if (href) el.setAttribute('href', href);
      out.push(el);
    }
    el.append(n);
  });
  return out;
};

const convert = (doc, parent, paste) => [...parent.childNodes].flatMap((n) => {
  if (n.nodeType === 3) {
    // Browser menyisipkan &nbsp; saat mengetik spasi di tepi elemen; kembalikan ke spasi biasa bila ada teks di sebelahnya.
    let text = n.data.replace(/[\t\n\r ]+/g, ' ').replace(/(\S)\u00a0(?=\S)/g, '$1 ');
    if (n.nextSibling?.textContent) text = text.replace(/(\S)\u00a0$/, '$1 ');
    if (n.previousSibling?.textContent) text = text.replace(/^\u00a0(?=\S)/, ' ');
    return text ? [doc.createTextNode(text)] : [];
  }
  if (n.nodeType !== 1) return [];
  const tag = n.tagName.toUpperCase();
  if (DROP.has(tag)) return [];
  if (tag === 'BR' || tag === 'HR') return [doc.createElement(tag)];
  if (tag === 'PRE') {
    const pre = doc.createElement('pre');
    pre.textContent = n.textContent;
    return [pre];
  }

  const kids = convert(doc, n, paste);
  if (BLOCK[tag]) return wrapRuns(doc, kids, BLOCK[tag]);
  if (tag === 'LI') {
    const li = doc.createElement('li');
    const only = kids.filter((k) => !isBlank(k) || k.tagName === 'BR');
    li.append(...(only[0]?.tagName === 'P' && only.slice(1).every((k) => /^[UO]L$/.test(k.tagName)) ? [...only[0].childNodes, ...only.slice(1)] : kids));
    return [li];
  }
  if (tag === 'UL' || tag === 'OL') {
    const list = doc.createElement(tag);
    kids.forEach((k) => {
      if (k.tagName === 'LI') list.append(k);
      else if (/^[UO]L$/.test(k.tagName || '') && list.lastElementChild) list.lastElementChild.append(k);
      else if (!isBlank(k)) { const li = doc.createElement('li'); li.append(k); list.append(li); }
    });
    return list.childNodes.length ? [list] : [];
  }
  if (tag === 'BLOCKQUOTE') {
    const quote = doc.createElement('blockquote');
    quote.append(...wrapRuns(doc, kids, 'p'));
    return quote.childNodes.length ? [quote] : [];
  }

  // Inline. Google Docs membungkus semuanya dengan <b style="font-weight:normal">, jadi periksa style saat menempel.
  const weight = n.style?.fontWeight || '';
  const names = [];
  if (tag === 'A') {
    const href = safeUrl(n.getAttribute('href'));
    if (href) names.push(['a', href]);
  } else if (INLINE[tag] && !(paste && INLINE[tag] === 'strong' && /^(normal|[1-4]00)$/.test(weight))) names.push([INLINE[tag]]);
  if (paste && tag === 'SPAN') {
    if (/^(bold|bolder|[6-9]00)$/.test(weight)) names.push(['strong']);
    if (n.style.fontStyle === 'italic') names.push(['em']);
  }
  return names.reduceRight((nodes, [name, href]) => wrapInline(doc, nodes, name, href), kids);
});

export const cleanHtml = (source, { paste = false } = {}) => {
  const root = typeof source === 'string' ? new DOMParser().parseFromString(source, 'text/html').body : source;
  const doc = document.implementation.createHTMLDocument('');
  const nodes = wrapRuns(doc, convert(doc, root, paste).flatMap((n) => (n.tagName === 'LI' ? [...n.childNodes] : [n])), 'p');
  while (nodes.length && isBlank(nodes[0])) nodes.shift();
  while (nodes.length && isBlank(nodes[nodes.length - 1])) nodes.pop();
  doc.body.append(...nodes);
  return doc.body.innerHTML;
};

export const textToHtml = (text) => {
  const div = document.createElement('div');
  return text.replace(/\r\n?/g, '\n').trim().split(/\n{2,}/).map((p) => {
    div.textContent = p;
    return `<p>${div.innerHTML.replace(/\n/g, '<br>')}</p>`;
  }).join('');
};
