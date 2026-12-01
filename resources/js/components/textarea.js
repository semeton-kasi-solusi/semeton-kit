/** Textarea: autosize + penghitung karakter. cfg: { autosize, max } */
export default (cfg = {}) => ({
  count: 0,
  max: cfg.max || null,
  init() {
    const ta = this.$refs.ta;
    const update = () => {
      this.count = ta.value.length;
      if (cfg.autosize) {
        ta.style.height = 'auto';
        ta.style.height = `${ta.scrollHeight + (ta.offsetHeight - ta.clientHeight)}px`;
      }
    };
    ta.addEventListener('input', update);
    this.$nextTick(update);
  },
});
