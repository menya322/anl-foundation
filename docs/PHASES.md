# ANL Foundation website: phased build prompts

This file is for you, not for the AI. Paste **one phase per chat**. Wait for the AI to finish, check the result in the browser, commit, then open a **new chat** for the next phase. Starting fresh each time keeps every session small and cheap.

---

## Before Phase 0 (one-time, about 10 minutes)

1. **Install Claude Code in VS Code** from the Extensions panel and sign in. That's the only thing you install by hand. Claude installs PHP, Composer and Node itself in Phase 0A, then Laravel 12 in Phase 0.
2. **Set up your project folder.** It should look like this:
   ```
   your-folder/
   ├── CLAUDE.md          ← from this kit
   ├── docs/
   │   ├── CONTENT.md     ← from this kit
   │   └── PHASES.md      ← this file
   └── (all your photos)
   ```
3. **Name the logo, and add optional extras.**
   - Name the ANL logo `logo.svg` (best, because its colours are exact) or `logo.png`. Phase 0 measures the site's brand colours from it.
   - If you have an SVG outline of Uganda's map, name it `uganda-outline.svg`. The hero photo will then be shaped like Uganda; without it, the photo uses a soft organic shape.
4. **Use the right instructions file for your AI tool.**
   - **Claude Code** (VS Code extension or terminal) reads `CLAUDE.md` automatically.
   - **GitHub Copilot (Agent mode):** after Phase 0, copy `CLAUDE.md` to `.github/copilot-instructions.md`.
   - **Cline, Cursor or others:** every prompt below already starts with "Follow CLAUDE.md".
5. **Know these token savers.**
   - Never paste screenshots unless something looks wrong.
   - Fix bugs with the short **Fix** prompt at the bottom of this file, not by re-running a whole phase.
   - If a chat gets long or dies mid-phase, use the **Resume** prompt in a new chat.

---

## Phase 0A: Claude installs the tools
```
PHASE 0A — Install the development tools. Follow CLAUDE.md. Do NOT create the Laravel project yet.
1. Detect my OS and check what's already installed: php -v, composer -V, node -v, npm -v, git --version.
2. Install only what's missing:
   - PHP 8.4 + Composer + Laravel installer, using the official php.new command from the Laravel 12 docs:
     macOS:  /bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.4)"
     Linux:  /bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.4)"
     Windows (needs an administrator PowerShell):
     Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.4'))
     If your terminal isn't elevated, stop and tell me to paste that one command into PowerShell opened with "Run as administrator".
   - Node LTS + npm: Windows `winget install OpenJS.NodeJS.LTS`; macOS `brew install node` (if Homebrew is missing, tell me); Linux via nvm.
   - Git if missing: Windows `winget install Git.Git`; macOS `xcode-select --install`.
3. Check these PHP extensions are enabled: pdo_sqlite, sqlite3, mbstring, openssl, fileinfo, curl, zip, gd (gd is needed to read the logo colours). Enable any that are off in php.ini (`php --ini` shows where it is).
4. Reply in 8 lines or fewer: what you installed, the versions, and anything I must do by hand.
Finally, tell me to close and reopen VS Code completely so the new PATH loads, then start Phase 0 in a new chat.
```
**Your check:** after reopening VS Code, `php -v`, `composer -V` and `node -v` should each print a version in a new terminal.

---

## Phase 0: Laravel 12 install, images and brand colours
```
PHASE 0 — Laravel 12 setup + image inventory. Follow CLAUDE.md.
This folder holds my photos, CLAUDE.md and docs/. Use commands that work on my OS.
1. Move every image file (jpg, jpeg, png, webp, svg, gif) from the root into _incoming_images/.
2. Composer won't install into a non-empty folder, so run
   composer create-project laravel/laravel:^12.0 _app
   then move everything from _app (including hidden files: .env, .env.example, .gitignore, .editorconfig, etc.) into the root and delete _app. Keep CLAUDE.md and docs/.
   Don't use `laravel new`: it installs the newest Laravel, not 12.
3. Check that `php artisan --version` shows 12.x. Keep SQLite and run migrations. Set APP_NAME="ANL Foundation" and the app timezone to Africa/Kampala.
4. npm install; npm install alpinejs @alpinejs/intersect @alpinejs/collapse (register them in resources/js/app.js); composer require blade-ui-kit/blade-heroicons.
5. Images: look at each image ONCE (this is the only phase that views images). Move each into public/images/{logo,hero,about,people,programs,campaigns,events,stories,misc}/ with a lowercase kebab-case descriptive name (keep uganda-outline.svg at public/images/). Write docs/IMAGE_MAP.md as a table: new path | original name | what it shows (≤10 words) | best use on the site | alt text | size KB. Mark files over 400 KB with ⚠. Delete _incoming_images/.
6. Create PROGRESS.md with a checklist of these phases and the empty sections "Content to confirm" and "Missing images":
   0A Tools · 0 Laravel 12, images & brand colours · 1 Design system & layout · 2 Data layer · 3 Home · 4 About & Programs · 5 Campaigns & Donate · 6 Events & Stories · 7 Get Involved, Contact & Newsletter · 8 Admin (Filament) · 9 SEO, polish & deploy prep · 10 Online payments (optional)
7. Brand colours come from the logo. Get the logo's exact colours: read the fill values if it's an SVG; if it's a PNG/JPG, run a short PHP GD script that counts pixel colours, ignoring white, grey and transparent pixels. Don't guess by eye. Write docs/BRAND.md with each hex, its share of the logo and the contrast results. Then replace the hex values in the CLAUDE.md §3 colour table, keeping the token names:
   - the main logo colour → brand-green; the second colour → brand-orange
   - the -dark shades are about 15% darker; sand is a light tint of the second colour; the dot colours are any other logo colours
   - white text on both button colours must pass WCAG AA; if one fails, use its -dark shade for buttons
   - if the logo has only one colour, keep the fallback orange as the accent and tell me
8. git init and commit "Phase 0: Laravel 12 setup, images, brand colours".
Done when: `composer run dev` serves the Laravel 12 welcome page, IMAGE_MAP.md lists every image and BRAND.md has the logo colours.
```
**Your check:**
- Open `docs/IMAGE_MAP.md` and correct any wrong descriptions.
- Compress any ⚠ files at squoosh.app (WebP, about 80% quality) and keep the same names.

---

## Phase 1: Design system, layout and components
```
PHASE 1 — Design system, global layout and components. Follow CLAUDE.md §3 and §6. No page content yet.
1. resources/css/app.css: all tokens from §3 in @theme (colours + font families), base styles, and the classes .container-site, .section, .eyebrow, .dot-pattern (CSS radial-gradient dots with a mask fade).
2. config/anl.php from the "config/anl.php values" section of docs/CONTENT.md. Add the ugx() helper in app/helpers.php (autoload it via composer.json).
3. layouts/app.blade.php: Bunny Fonts, Vite, title/description/OG slots, skip link, and the header, footer, newsletter and floating-donate partials.
4. Header: logo from IMAGE_MAP (fallback: "ANL Foundation" wordmark in the serif font with a small orange heart); the nav from §4 with an Alpine dropdown for Events & Stories; the phone number from config; the Donate pill. Sticky, with a shadow after scrolling. Mobile: hamburger → slide-in drawer, focus-trapped, closes on Esc.
5. Footer and newsletter strip: build them from CONTENT.md "Footer" and "Newsletter strip". For now the "Our Programs" column lists the 6 program titles from CONTENT.md (Phase 2 swaps in DB data). Form markup only; it gets wired up in Phase 7.
6. All components listed in §6. x-button variants: primary (green), accent (orange), outline, light (white), link-arrow; sizes sm and md; optional icon slot.
7. Routes for every page in §4 (except /admin), each returning a view with only x-page-header for now. Name the routes exactly as in §4.
8. A /styleguide route (local env only) that renders every component once.
9. tests/Feature/PagesTest.php: every public route returns 200.
Done when: /styleguide looks on-brand at 375px and 1280px and every nav link resolves.
```

---

## Phase 2: Database, models and seed content
```
PHASE 2 — Data layer. Follow CLAUDE.md §5. Content source: docs/CONTENT.md sections Programs, Campaigns, Events, Stories.
1. Migrations + models for all 8 tables in §5: fillable, casts, slug auto-generated from title (unique), scopes published/featured/active/upcoming/past, the image_url accessor, Campaign::percent (0–100) and Story::reading_time. Enums in app/Enums for StoryCategory, InvolvementType and PaymentMethod.
2. Factories for Campaign, Event and Story.
3. Seeders: 6 programs with full bodies; the EXAMPLE campaigns, events and stories exactly as written in CONTENT.md (events relative to now()); images from IMAGE_MAP. Comment every example seeder block with "// EXAMPLE – replace before launch". Add each [TODO]/[EXAMPLE] item to PROGRESS.md → "Content to confirm".
4. A view composer sharing $footerPrograms (active, ordered, cached 1h, cache cleared when a Program is saved). Swap it into the footer.
5. php artisan migrate:fresh --seed must run clean. Extend PagesTest with one show URL per content type.
Done when: seeding succeeds and Campaign::featured()->count() === 3.
```

---

## Phase 3: Home page
```
PHASE 3 — Home page. Follow CLAUDE.md §3 "Signature elements" 1→8 in order. Copy: docs/CONTENT.md → Home. Images: docs/IMAGE_MAP.md.
- HomeController (invokable): featured campaigns (3), latest published stories (3), active programs, and stats from config.
- Hero: the photo inside an SVG clipPath (Uganda outline if public/images/uganda-outline.svg exists, otherwise an organic blob); a dot-pattern background; 4 decorative dots; the avatar stack from IMAGE_MAP people/ photos. Hero image eager-loaded with fetchpriority="high". Below lg, the image stacks under the text.
- Partner strip only if config('anl.partners') is non-empty. "Watch Our Story" only if config('anl.video_url') is set.
- Stats count up once on x-intersect; with reduced motion, show the final numbers.
- Fade-up reveal on section headings and cards (once, subtle).
Done when: the page matches the design rhythm at 375/768/1280px with no console errors, and Lighthouse mobile scores ≥85 for Performance and ≥95 for Accessibility after `npm run build`.
```
**Your check:** compare the page side by side with the Dribbble shot and note at most 3 fixes, then use the Fix prompt.

---

## Phase 4: About and Programs
```
PHASE 4 — About page + Programs index/detail. Follow CLAUDE.md. Copy: docs/CONTENT.md → About, Programs. Reuse existing components; create new ones only for timeline and founder-card.
- /about: intro, timeline (vertical on mobile, horizontal from lg), founder card (hide the quote while it's a TODO), mission/vision [DRAFT], value cards, what-we-do list linking to programs, stats strip, CTA banner.
- /programs: page header + 6 program cards (image, icon tile, title, excerpt).
- /programs/{slug}: image header, "What we do", "Who it's for", related campaigns, a sticky sidebar card (Donate + Get Involved), and other programs. 404 for inactive programs.
- Unique meta title/description per page.
Done when: all 6 program pages render, and the timeline and founder card look right on mobile.
```

---

## Phase 5: Campaigns and Donate (sets the form pattern)
```
PHASE 5 — Campaigns index/detail + Donate page with pledge form. Follow CLAUDE.md §6 Forms. Copy: docs/CONTENT.md → Campaigns, Donate.
- /campaigns: grid of x-campaign-card (featured first), 9 per page.
- /campaigns/{slug}: progress card (raised, goal, %, days left if ends_at), body, "How to give" box (payment details from config with copy-to-clipboard via Alpine), "Pledge to this campaign" → /donate?campaign=slug, share links (WhatsApp, Facebook, X, copy link).
- /donate: 3 payment cards + a muted "Card & international — coming soon" card; pledge form (amount chips + custom amount, method, optional campaign preselected from the query string); a thank-you panel repeating the chosen method's details; the "Your gift helps us" list; the transparency note.
- Build the reusable form pattern here: a FormRequest, a honeypot component <x-honeypot/>, throttle:5,1, store a DonationPledge, a Mailable notification to config('anl.notify_email') (log driver locally), flash success, and inline validation errors styled on-brand.
- Feature test: a valid pledge is stored; the honeypot blocks submission.
Done when: a pledge submits, shows the thank-you panel and appears in storage/logs/laravel.log as mail.
```

---

## Phase 6: Events and Stories
```
PHASE 6 — Events + Stories. Follow CLAUDE.md. Copy: docs/CONTENT.md → Events, Stories.
- /events: Upcoming (default) / Past tabs via ?when=past, 9 per page, x-event-card with a date badge. Empty state: "No upcoming events right now. Check back soon or join a community group for updates."
- /events/{slug}: image, date/time, venue + Google Maps link, body, Register button (if registration_url) or "Contact us to attend", an .ics download route (events.ics), more events.
- /stories: category filter chips (?category=), 9 per page, x-story-card.
- /stories/{slug}: category, date, reading time, body (escape output; allow basic formatting via Str::markdown), share links, 3 related stories, Donate CTA.
- The Events & Stories dropdown highlights the active item. Tests for both index pages with filters.
Done when: tabs, filters and pagination work, and the .ics file opens in a calendar app.
```

---

## Phase 7: Get Involved, Contact and Newsletter
```
PHASE 7 — Get Involved + Contact + newsletter wiring. Reuse the Phase 5 form pattern exactly. Copy: docs/CONTENT.md → Get Involved, Contact.
- /get-involved: 5 cards; each button scrolls to the form and preselects its type (Alpine). The organisation field shows only for "partner". If whatsapp_join_url is set, the Join card links to it instead. Store an InvolvementRequest + notify.
- /contact: detail cards from config, social links, form → ContactMessage + notify, lazy-loaded Google Maps iframe (Wakiso).
- Newsletter strip: POST route, unique email (a repeat signup still shows a friendly success), works from any page and returns to the same scroll position (#newsletter).
- Feature tests for all three forms.
Done when: all three forms store data, send log mail and show success messages.
```

---

## Phase 8: Admin panel
```
PHASE 8 — Admin with Filament. Follow CLAUDE.md. composer require filament/filament (let Composer choose the version compatible with Laravel 12), then install a panel at /admin with brand colours (primary = brand-green) and the ANL logo.
- Resources:
  - Programs (sortable), Campaigns, Events, Stories: image upload to the public disk, markdown editor for body, slug auto-fill, toggles for published/featured.
  - Read-only lists with filters and CSV export: InvolvementRequests, ContactMessages, DonationPledges (status editable: new/contacted/confirmed), NewsletterSubscribers.
  - Campaign: editable raised_amount so staff can update progress.
- Dashboard widgets: counts of new submissions this week, total pledged this month.
- Run php artisan storage:link and confirm image_url works for both seeded and uploaded images.
- Restrict panel access via canAccessPanel() to emails listed in env ADMIN_EMAILS.
- Don't seed a password. Tell me to run: php artisan make:filament-user
Done when: I can log in, create a story with an image, and see it on /stories.
```

---

## Phase 9: SEO, performance, accessibility and launch prep
```
PHASE 9 — Polish + launch prep. Follow CLAUDE.md.
- SEO: meta title/description on every page, Open Graph + Twitter tags (default OG image from IMAGE_MAP), canonical URLs, JSON-LD NGO schema on home (name, url, logo, address Wakiso UG, sameAs LinkedIn), robots.txt, sitemap.xml with spatie/laravel-sitemap (all published content).
- Pages: /privacy and /terms from CONTENT.md Legal; a custom on-brand 404 and 500 with a "Back home" button.
- Performance: confirm lazy loading + width/height on every <img>, preload the hero image and fonts, no unused JS, `npm run build` output < 100 KB JS gzipped.
- Accessibility: keyboard-test the nav, drawer, dropdown, tabs and forms; check contrast of orange text on cream (darken via token if < AA for small text).
- Write docs/DEPLOY.md for shared hosting with SSH (e.g. Hostinger Business or a cPanel host): build assets locally, upload, point the domain to /public (or the public_html method), production .env (APP_ENV=production, APP_DEBUG=false, MySQL, mail SMTP, ANL_NOTIFY_EMAIL, ADMIN_EMAILS, QUEUE_CONNECTION=sync), php artisan migrate --force, storage:link, optimize, and how to update the site later via git pull.
- Update PROGRESS.md with a final "Before launch" checklist (all TODO/EXAMPLE content, real payment details, real stats).
Done when: Lighthouse mobile is ≥90 on Performance, Accessibility, Best Practices and SEO for Home, and all tests pass.
```

---

## Phase 10 (optional, later): Online payments
Do this phase only after ANL opens a merchant account with a provider that supports MTN MoMo, Airtel Money and cards in Uganda, for example Flutterwave or Pesapal.
```
PHASE 10 — Online donations via [PROVIDER]. Follow CLAUDE.md. Use the provider's official PHP SDK or plain Laravel Http client (ask me before adding a package). Keep the pledge form; add a "Pay now" option that creates a payment, redirects/opens checkout, and handles the callback + webhook (verify signature) to mark the DonationPledge as paid and add the amount to the campaign's raised_amount. Keys only in .env. Use sandbox mode until I say otherwise. Feature tests with faked HTTP.
```

---

## Short utility prompts (use these to save tokens)

**Resume** (new chat after an interruption):
```
Follow CLAUDE.md. Read PROGRESS.md and continue Phase [N] from the first unticked item. Don't redo finished items.
```

**Fix** (small issue):
```
Follow CLAUDE.md. Fix only this: [describe what's wrong + page URL + screen size].
Likely files: [e.g. resources/views/home.blade.php]. Don't change anything else. Reply in ≤5 lines.
```

**Content change:**
```
Update content only: [what to change]. Use config/anl.php or the seeders/DB, not hard-coded text in views. No layout changes.
```

**Design tweak:**
```
Design tweak only on [section/page]: [what to change]. Use existing tokens/components. Show me nothing but the files changed.
```
