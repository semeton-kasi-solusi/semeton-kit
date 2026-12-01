/**
 * Alpine.js cadangan. Dimuat oleh @skScripts secara default.
 * Dicek saat DOMContentLoaded: bila Alpine sudah ada (Livewire 3/4 memasangnya sendiri) file ini tidak melakukan apa-apa,
 * sehingga aman di halaman Blade biasa, Livewire 2, maupun Livewire 3/4.
 */
import Alpine from 'alpinejs';

const boot = () => {
  if (window.Alpine) return;
  window.Alpine = Alpine;
  Alpine.start();
};

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
