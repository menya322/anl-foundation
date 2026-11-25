import './bootstrap';

import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import collapse from '@alpinejs/collapse';

Alpine.plugin(intersect);
Alpine.plugin(collapse);

const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])';

// Site header: shadow after scrolling, Events & Stories dropdown, mobile drawer with a focus trap.
Alpine.data('siteHeader', () => ({
    scrolled: false,
    drawer: false,
    dropdown: false,

    init() {
        this.onScroll();
    },

    onScroll() {
        this.scrolled = window.scrollY > 8;
    },

    openDrawer() {
        this.drawer = true;
        document.body.style.overflow = 'hidden';
        this.$nextTick(() => this.$refs.drawer.querySelector(FOCUSABLE)?.focus());
    },

    closeDrawer() {
        if (!this.drawer) return;
        this.drawer = false;
        document.body.style.overflow = '';
        this.$nextTick(() => this.$refs.burger?.focus());
    },

    trapFocus(event) {
        const items = [...this.$refs.drawer.querySelectorAll(FOCUSABLE)].filter((el) => el.offsetParent !== null);
        if (!items.length) return;
        const first = items[0];
        const last = items[items.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
