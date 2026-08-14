import Alpine from 'alpinejs';

window.Alpine = Alpine;

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

Alpine.data('sliderTrack', () => ({
    atStart: true,
    atEnd: false,

    init() {
        this.$nextTick(() => this.update());
        this.update();
    },

    update() {
        const el = this.$refs.track;
        if (!el) return;
        const maxScroll = el.scrollWidth - el.clientWidth;
        this.atStart = el.scrollLeft <= 1;
        this.atEnd = maxScroll <= 1 || el.scrollLeft >= maxScroll - 1;
    },

    scroll(direction) {
        const el = this.$refs.track;
        if (!el) return;
        el.scrollBy({
            left: direction * 360,
            behavior: prefersReducedMotion() ? 'auto' : 'smooth',
        });
    },
}));

Alpine.start();
