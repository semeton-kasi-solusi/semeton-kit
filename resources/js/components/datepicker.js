import { watchWire } from '../core/icons.js';

/**
 * Datepicker berbasis flatpickr.
 * cfg: { mode: single|range|multiple, time, timeOnly, format, altFormat, min, max, locale, options }
 * Nilai yang dikirim ke server mengikuti `format` (default Y-m-d / Y-m-d H:i). Yang tampil memakai `altFormat`.
 */
export default (cfg = {}) => ({
  fp: null,
  async init() {
    const input = this.$refs.input;
    const [{ default: flatpickr }, l10n] = await Promise.all([
      import('flatpickr'),
      cfg.locale === 'en' ? Promise.resolve(null) : import('flatpickr/dist/l10n/id.js'),
    ]);
    const time = !!(cfg.time || cfg.timeOnly);
    const format = cfg.format || (cfg.timeOnly ? 'H:i' : time ? 'Y-m-d H:i' : 'Y-m-d');
    const altFormat = cfg.altFormat || (cfg.timeOnly ? 'H:i' : time ? 'j M Y, H:i' : 'j M Y');
    this.fp = flatpickr(input, {
      locale: l10n ? (l10n.Indonesian || l10n.default?.Indonesian || l10n.default?.default?.id) : undefined,
      mode: cfg.mode || 'single',
      enableTime: time,
      noCalendar: !!cfg.timeOnly,
      time_24hr: true,
      dateFormat: format,
      altInput: true,
      altFormat,
      altInputClass: input.className,
      minDate: cfg.min || undefined,
      maxDate: cfg.max || undefined,
      disableMobile: true,
      monthSelectorType: 'static',
      onChange: () => { this._last = input.value; input.dispatchEvent(new Event('input', { bubbles: true })); },
      ...(cfg.options || {}),
    });
    // wire:model sudah menulis input.value lebih dulu, jadi bandingkan dengan nilai terakhir dari kalender.
    this._last = input.value;
    watchWire(this, input, (v) => {
      if ((v || '') === (this._last || '')) return;
      this._last = v || '';
      this.fp.setDate(v || null, false);
    });
    if (this.fp.altInput) {
      ['aria-invalid', 'aria-describedby', 'placeholder'].forEach((a) => input.hasAttribute(a) && this.fp.altInput.setAttribute(a, input.getAttribute(a)));
      if (input.id) { this.fp.altInput.id = input.id; input.removeAttribute('id'); }
    }
  },
  clear() { this.fp?.clear(); },
  destroy() { this.fp?.destroy(); },
});
