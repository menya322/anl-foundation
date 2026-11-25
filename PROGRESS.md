# Progress

- [x] 0A Tools
- [x] 0 Laravel 12, images & brand colours
- [ ] 1 Design system & layout
- [ ] 2 Data layer
- [ ] 3 Home
- [ ] 4 About & Programs
- [ ] 5 Campaigns & Donate
- [ ] 6 Events & Stories
- [ ] 7 Get Involved, Contact & Newsletter
- [ ] 8 Admin (Filament)
- [ ] 9 SEO, polish & deploy prep
- [ ] 10 Online payments (optional)

## Notes
- Phase 0: Laravel 12.74, SQLite, Africa/Kampala. Alpine and plugins are registered in `resources/js/app.js`; Heroicons are installed.
- 76 supplied images collapsed to 66 unique files (10 duplicate sets merged). 14 stock or unrelated files are in `misc/` and marked "Do not use".
- Brand: green `#12524D` and orange `#E86F29` measured from the logo. White on orange fails AA, so buttons use `brand-orange-dark` `#BC5A21` (see `docs/BRAND.md`).
- `docs/CONTENT.md` and `docs/PHASES.md` were moved from the root into `docs/`. `anl-build-kit.zip` is a copy of the kit and is git-ignored.

- Phase 1 (in progress): tokens, layout, header/drawer, footer, newsletter and floating Donate are done. Unknown config facts are hidden through `fact()`. Eyebrows use the orange token mixed 73% with black (AA on cream and sand). Links use `url()` paths until routes exist.

## Content to confirm

- `config/anl.php` TODOs: address, phone, email, office hours, `ANL_NOTIFY_EMAIL`, MTN/Airtel numbers and names, bank details, `video_url`, `whatsapp_join_url`, and the other social links.

- Who is in `about/man-holding-anl-sign.jpg` (filename "abdul"), `people/ceo-portrait-blue-blazer.jpg` (name tag reads "Luttama…") and `programs/disability-therapy-room-toys.jpg` (filename "noor")? Is any of them the founder?
- Name of the person in `people/man-headshot.jpg`.
- Are DAVCU Foundation and Rotaract Club of Kampala Central confirmed partners? Their logos are in `misc/`.
- Source and rights for `programs/pupil-computer-lesson.jpg`, `programs/water-taps-stock.jpg` and `programs/schoolchildren-at-window.jpg`, which look like stock photos.

## Missing images

- `public/images/uganda-outline.svg` (the hero falls back to the organic blob).
- `stories/` has no dedicated photos.
- Several photos are over 400 KB (⚠ in `docs/IMAGE_MAP.md`); compress them in Phase 9.
