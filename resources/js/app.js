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
    ticking: false,
    drawer: false,
    dropdown: false,

    init() {
        // Read scroll position after the first frame so startup doesn't force a synchronous layout.
        requestAnimationFrame(() => this.onScroll());
    },

    onScroll() {
        if (this.ticking) return;
        this.ticking = true;
        requestAnimationFrame(() => {
            this.scrolled = window.scrollY > 8;
            this.ticking = false;
        });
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

// Stats count-up: runs once on x-intersect. The server renders the final number, and reduced motion keeps it.
Alpine.data('countUp', (target) => ({
    shown: target,

    get formatted() {
        return this.shown.toLocaleString('en-US');
    },

    run() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const duration = 1600;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min(1, (now - start) / duration);
            this.shown = Math.round(target * (1 - Math.pow(1 - progress, 3)));
            if (progress < 1) requestAnimationFrame(step);
        };

        this.shown = 0;
        requestAnimationFrame(step);
    },
}));

// Lightbox: opens on thumbnail click, arrow keys, swipe, Esc, focus trap, focus-return.
Alpine.data('lightbox', (photos) => ({
    open: false,
    photos,
    index: 0,

    get photo() { return this.photos[this.index] ?? {} },

    openAt(i) {
        this.index = i;
        this.open = true;
        document.body.style.overflow = 'hidden';
        this.$nextTick(() => {
            this.$refs.closeBtn?.focus();
            this._preload(1);
        });
    },

    close() {
        this.open = false;
        document.body.style.overflow = '';
        const thumb = document.getElementById('thumb-' + this.index);
        this.$nextTick(() => thumb?.focus());
    },

    prev() {
        this.index = (this.index - 1 + this.photos.length) % this.photos.length;
        this._preload(-1);
    },

    next() {
        this.index = (this.index + 1) % this.photos.length;
        this._preload(1);
    },

    _preload(dir) {
        const ni = (this.index + dir + this.photos.length) % this.photos.length;
        const p = this.photos[ni];
        if (p && !p._loaded) { new Image().src = p.url; p._loaded = true; }
    },

    onKey(e) {
        if (!this.open) return;
        if (e.key === 'ArrowLeft') { e.preventDefault(); this.prev(); }
        if (e.key === 'ArrowRight') { e.preventDefault(); this.next(); }
        if (e.key === 'Escape') this.close();
        if (e.key === 'Tab') this._trapFocus(e);
    },

    _trapFocus(e) {
        const focusable = [...(this.$refs.lb?.querySelectorAll(FOCUSABLE) ?? [])].filter(el => el.offsetParent !== null);
        if (!focusable.length) return;
        const first = focusable[0], last = focusable[focusable.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    },

    touchStartX: 0,
    touchStart(e) { this.touchStartX = e.touches[0].clientX; },
    touchEnd(e) {
        const dx = e.changedTouches[0].clientX - this.touchStartX;
        if (Math.abs(dx) > 50) dx > 0 ? this.prev() : this.next();
    },
}));

// Gallery page: category chips, Show-more pagination and an integrated lightbox.
Alpine.data('galleryPage', (photos, initialCategory) => ({
    activeCategory: initialCategory || 'all',
    shown: 40,
    batchSize: 40,

    lb: false,
    lbIndex: 0,

    get filtered() {
        if (this.activeCategory === 'all') return photos;
        return photos.filter(p => p.cat === this.activeCategory);
    },

    get visiblePhotos() { return this.filtered.slice(0, this.shown); },
    get hasMore()       { return this.filtered.length > this.shown; },

    setCategory(cat) {
        this.activeCategory = cat;
        this.shown = this.batchSize;
        const url = new URL(window.location);
        if (cat === 'all') url.searchParams.delete('category');
        else url.searchParams.set('category', cat);
        history.replaceState(null, '', url);
    },

    showMore() { this.shown += this.batchSize; },

    get lbPhoto() { return this.filtered[this.lbIndex] ?? {}; },

    openLb(i) {
        this.lbIndex = i;
        this.lb = true;
        document.body.style.overflow = 'hidden';
        this.$nextTick(() => { this.$refs.lbClose?.focus(); this._preload(1); });
    },

    closeLb() {
        this.lb = false;
        document.body.style.overflow = '';
        const idx = Math.min(this.lbIndex, this.shown - 1);
        this.$nextTick(() => document.getElementById('gthumb-' + idx)?.focus());
    },

    prevLb() { this.lbIndex = (this.lbIndex - 1 + this.filtered.length) % this.filtered.length; this._preload(-1); },
    nextLb() { this.lbIndex = (this.lbIndex + 1) % this.filtered.length; this._preload(1); },

    _preload(dir) {
        const ni = (this.lbIndex + dir + this.filtered.length) % this.filtered.length;
        const p = this.filtered[ni];
        if (p && !p._loaded) { new Image().src = p.url; p._loaded = true; }
    },

    onKey(e) {
        if (!this.lb) return;
        if (e.key === 'ArrowLeft')  { e.preventDefault(); this.prevLb(); }
        if (e.key === 'ArrowRight') { e.preventDefault(); this.nextLb(); }
        if (e.key === 'Escape') this.closeLb();
        if (e.key === 'Tab') this._trapFocus(e);
    },

    _trapFocus(e) {
        const els = [...(this.$refs.lbDialog?.querySelectorAll(FOCUSABLE) ?? [])].filter(el => el.offsetParent !== null);
        if (!els.length) return;
        const first = els[0], last = els[els.length - 1];
        if (e.shiftKey && document.activeElement === first)       { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last)  { e.preventDefault(); first.focus(); }
    },

    touchStartX: 0,
    touchStart(e) { this.touchStartX = e.touches[0].clientX; },
    touchEnd(e) {
        const dx = e.changedTouches[0].clientX - this.touchStartX;
        if (Math.abs(dx) > 50) dx > 0 ? this.prevLb() : this.nextLb();
    },
}));

window.Alpine = Alpine;
Alpine.start();
