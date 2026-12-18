# Progress

- [x] 0A Tools
- [x] 0 Laravel 12, images & brand colours
- [ ] 1 Design system & layout
- [x] 2 Data layer
- [x] 3 Home
- [x] 4 About & Programs
- [x] 5 Campaigns & Donate
- [x] 6 Events & Stories
- [x] 7 Get Involved, Contact & Newsletter
- [x] 7B Gallery (single-page)
- [ ] 8 Admin (Filament)
- [ ] 9 SEO, polish & deploy prep
- [ ] 10 Online payments (optional)

## Notes
- Phase 0: Laravel 12.74, SQLite, Africa/Kampala. Alpine and plugins are registered in `resources/js/app.js`; Heroicons are installed.
- 76 supplied images collapsed to 66 unique files (10 duplicate sets merged). 14 stock or unrelated files are in `misc/` and marked "Do not use".
- Brand: green `#12524D` and orange `#E86F29` measured from the logo. White on orange fails AA, so buttons use `brand-orange-dark` `#BC5A21` (see `docs/BRAND.md`).
- `docs/CONTENT.md` and `docs/PHASES.md` were moved from the root into `docs/`. `anl-build-kit.zip` is a copy of the kit and is git-ignored.

- Phase 7B (replaced): Single-page gallery. GalleryCategory enum (7 cases). GalleryPhoto model (category enum cast, event_id FK, published scope). 48 photos seeded from IMAGE_MAP.md across all 7 categories. Invokable GalleryController passes all photos as JSON for Alpine `galleryPage` component (category filter + Show-more + integrated lightbox, all within one Alpine.data). Gallery is top-level nav item (removed from Events & Stories dropdown). EventController now queries GalleryPhoto by event_id (up to 8); events/show uses existing `lightbox` component. Single `/gallery` route named `gallery`. 7 new tests (59 total).
- Phase 7: GetInvolvedController (5 cards, Alpine type preselection, organisation shown only for partner), ContactController, NewsletterController. 3 FormRequests, 2 Mailables, newsletter strip updated with `id="newsletter"` and flash success state. Duplicate email → `firstOrCreate` → still shows success. 15 new tests (52 total).
- Phase 1 (in progress): tokens, layout, header/drawer, footer, newsletter and floating Donate are done. Unknown config facts are hidden through `fact()`. Eyebrows use the orange token mixed 73% with black (AA on cream and sand). Links use `url()` paths until routes exist. Items 6+ of the Phase 1 brief were never received.
- Phase 2: 8 tables, models, enums, factories and seeders. `HasSlug`/`HasImageUrl` traits. Body fields are HTML. Footer programs come from a cached view composer. The show routes are temporary closures onto `stub.blade.php` until Phases 4–6. Tests use in-memory SQLite.
- Phase 3: invokable HomeController and 9 new components. `php artisan images:variants` writes 640/1280px WebP copies that `<x-img>` serves through srcset; rerun it after adding photos. The hero uses the blob clipPath (no Uganda SVG yet).
- Phase 3 Lighthouse (mobile, production build, APP_DEBUG=false): Performance 85–89, Accessibility 100, Best Practices 100, 0 console errors. Time to first byte is about 1 s on `artisan serve` and should be lower on a real host.
- Phase 4: AboutController, ProgramController (inactive → 404), and new components `x-page-header`, `x-timeline` and `x-founder-card`. Value cards and the stats strip are now partials shared with Home. `.rich-text` styles body HTML. About and program pages score Accessibility 100 and SEO 100.
- Phase 5 form pattern, reused in Phase 7: a FormRequest with a `website` honeypot rule (`prohibited`), `<x-honeypot/>`, `<x-field>` (inline errors, focus moves to the first invalid field), `throttle:5,1`, save, Mailable to `notify_email`, then flash. New components: `x-payment-method`, `x-copy-button`, `x-share-links`, plus an on-brand pagination view.
- Phase 6: EventController (tabs, show, `events.ics` via `App\Support\IcsCalendar`, checked with the ical.js parser), StoryController (category chips, 404 for drafts and future dates), and new components `x-event-card`, `x-filter-links` and `x-cta-banner`. **Story bodies are now Markdown** (`Story::body_html`, HTML escaped); events, programs and campaigns stay HTML. Event venues drop `[TODO]` parts.
- Verified end to end: a pledge submits, the thank-you panel appears and the mail is written to `storage/logs/laravel.log`.
- "Jobs." and the small orange icons use `brand-orange-dark`: plain `brand-orange` is 2.96:1 on cream and fails even the 3:1 large-text minimum.
- Home "Get involved" banner reworked (ad-hoc, no phase): intro + 4:3 framed photo on top, four white icon-tile cards below (2-up → 4-up at xl, equal heights, stretched link, border hover). Image no longer stretched to the text column.
- Home hero photo reworked (ad-hoc): now uses the mapped `images/hero/hero-childrens-home-donation-group.jpg` (was duplicating the About photo), portrait 4:5 crop in a white mat card with `shadow-card`; sand offset block removed; the 4 dots sit on the frame corners.
- `x-page-header` takes an optional `image` + `imageAlt` (full-bleed photo behind a cream wording card) and is now used by every page: About, Programs, Campaigns, Events, Stories, Gallery, Get Involved, Contact, Donate, plus the campaign, event and story detail pages. `x-img` now accepts absolute URLs, so `image_url` uploads work. Program detail keeps its own edge-to-edge photo (the header takes no duplicate).
- Ad-hoc: Programs, Campaigns, Gallery, Events and Stories now read static data from `App\Support\Programs`, `Campaigns`, `Gallery` and `App\Content\Events`, `Stories`. Events and stories live in `resources/content/*.json`; edit those files to add or change content. Their models, migrations, seeders and factories were removed; run `php artisan migrate:fresh` locally. Campaigns link to programs by `program_slug`; donation pledges store `campaign_slug`; event pages no longer show gallery photos.

## Content to confirm

- `config/anl.php` TODOs: address, office hours, `ANL_NOTIFY_EMAIL`, MTN/Airtel numbers and names, bank details, `video_url`, `whatsapp_join_url`, and the other social links. Public email is set (`info@anlfoundation.org`) and the contact number is `+256 703 821440` (`phone` and `phones`).

- `people/ceo-portrait-blue-blazer.jpg` is confirmed as the founder, so About uses it. Who is in `about/man-holding-anl-sign.jpg` (filename "abdul") and `programs/disability-therapy-room-toys.jpg` (filename "noor")?
- Name of the person in `people/man-headshot.jpg`.
- Are DAVCU Foundation and Rotaract Club of Kampala Central confirmed partners? Their logos are in `misc/`.
- Source and rights for `programs/pupil-computer-lesson.jpg`, `programs/water-taps-stock.jpg` and `programs/schoolchildren-at-window.jpg`, which look like stock photos.

- Payment details (MTN/Airtel numbers and names, bank details) are all [TODO]. Donate, the campaign "How to Give" box and the thank-you panel show "Details coming soon" until `config/anl.php` is filled in.
- [DRAFT] Donate transparency note.
- Founder quote: `config('anl.founder_quote')` is a [TODO]; the quote block stays hidden until it is set.
- [DRAFT] About mission and vision wording (docs/CONTENT.md).
- [EXAMPLE] 4 campaigns (CampaignSeeder): titles, goals and raised amounts are placeholders. The longer card stories are placeholder wording I wrote — replace with ANL's own copy.
- [EXAMPLE] 5 events (EventSeeder): dates are relative to today and all venues are `[TODO: venue]`. Bodies only repeat the excerpt.
- [DRAFT] 4 seed stories (StorySeeder): wording and publish dates. The names of the 2 hospitals, 2 children's homes and 2 schools are [TODO]; the Giving Back story leaves them out until ANL confirms them.

## Missing images

- `public/images/uganda-outline.svg` (the hero falls back to the organic blob).
- `stories/` has no dedicated photos.
- Founder photo: set to `people/ceo-portrait-blue-blazer.jpg` (confirmed by ANL); About no longer shows the sand placeholder.
- Hero avatar stack: `people/` has only 2 portraits, so 2 avatars are cropped from other photos (`about/man-holding-anl-sign.jpg`, `campaigns/childrens-home-visit-man-child.jpg`). Please send 2 more member portraits.
- Several photos are over 400 KB (⚠ in `docs/IMAGE_MAP.md`); compress them in Phase 9.
