/**
 * Sidebar & drawer. Status disimpan sebagai atribut di <html>:
 *  - data-sk-sidebar="collapsed"  (desktop, diingat di localStorage)
 *  - data-sk-drawer="open"        (mobile)
 */
const html = document.documentElement;
const KEY = 'sk-sidebar';
const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

export const sidebar = {
  collapsed: () => html.dataset.skSidebar === 'collapsed',
  collapse(on = !sidebar.collapsed()) {
    if (on) html.dataset.skSidebar = 'collapsed'; else delete html.dataset.skSidebar;
    try { localStorage.setItem(KEY, on ? 'collapsed' : 'expanded'); } catch { /* abaikan */ }
    syncToggles();
  },
  drawer(open = html.dataset.skDrawer !== 'open') {
    if (open) html.dataset.skDrawer = 'open'; else delete html.dataset.skDrawer;
    syncToggles();
    if (open) document.querySelector('.sk-sidebar .sk-nav-item')?.focus({ preventScroll: true });
  },
  toggle() { isDesktop() ? sidebar.collapse() : sidebar.drawer(); },
};

const syncToggles = () => {
  const expanded = isDesktop() ? !sidebar.collapsed() : html.dataset.skDrawer === 'open';
  document.querySelectorAll('[data-sk-sidebar-toggle]').forEach((b) => b.setAttribute('aria-expanded', String(expanded)));
};

/* Tooltip label menu saat sidebar diciutkan */
let tip;
const hideTip = () => { tip?.remove(); tip = null; };
const showTip = (item) => {
  if (!isDesktop() || !sidebar.collapsed()) return;
  const label = item.querySelector('.sk-nav-text')?.textContent.trim();
  if (!label || !item.offsetWidth) return;
  hideTip();
  tip = document.createElement('div');
  tip.className = 'sk-tooltip';
  tip.textContent = label;
  document.body.appendChild(tip);
  const r = item.getBoundingClientRect();
  tip.style.left = `${r.right + 8}px`;
  tip.style.top = `${r.top + r.height / 2 - tip.offsetHeight / 2}px`;
};

export function initSidebar() {
  document.addEventListener('click', (e) => {
    const t = e.target;
    if (t.closest('[data-sk-sidebar-toggle]')) { e.preventDefault(); sidebar.toggle(); return; }
    if (t.closest('[data-sk-drawer-close]')) { sidebar.drawer(false); return; }
    // Grup menu diklik saat sidebar diciutkan: lebarkan dulu supaya submenu terlihat.
    const summary = t.closest('.sk-sidebar summary.sk-nav-item');
    if (summary && isDesktop() && sidebar.collapsed()) {
      e.preventDefault();
      sidebar.collapse(false);
      summary.parentElement.open = true;
      hideTip();
      return;
    }
    // Pindah halaman dari drawer: tutup drawer.
    if (t.closest('.sk-sidebar a[href]') && !isDesktop()) sidebar.drawer(false);
  });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && html.dataset.skDrawer === 'open') sidebar.drawer(false); });
  document.addEventListener('mouseover', (e) => {
    const item = e.target.closest?.('.sk-sidebar .sk-nav-item');
    if (item) showTip(item); else if (tip) hideTip();
  });
  document.addEventListener('focusin', (e) => { const item = e.target.closest?.('.sk-sidebar .sk-nav-item'); if (item) showTip(item); else hideTip(); });
  window.addEventListener('scroll', hideTip, true);
  window.matchMedia('(min-width: 1024px)').addEventListener('change', () => { delete html.dataset.skDrawer; syncToggles(); });
  document.addEventListener('livewire:navigated', () => { delete html.dataset.skDrawer; syncToggles(); });
  syncToggles();
}
