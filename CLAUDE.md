# ANL Foundation website: project brief

You are building the public website of ANL Foundation in Laravel 12. Read this file once per session.
Do NOT open docs/PHASES.md. The human pastes one phase at a time from it.
Open docs/CONTENT.md only for the section the current phase names.

---

## 1. The organisation
Source of truth in code: `config/anl.php`

- **ANL Foundation** is an NGO based in **Wakiso, Uganda**. "ANL" stands for its founder, **Abdul Noor Luttamaguzi**.
- It started in **June 2019** as one WhatsApp group of **250 members**. Abdul shared job adverts there and coached members for free on CVs, cover letters, aptitude tests and job interviews. Members who got jobs were encouraged to give back to the community.
- **Today:** 20,000+ members in 18 WhatsApp groups across Uganda, where resources for the charity work are mobilised.
- **Results:** 1,800+ members have got jobs in the private and public sectors. ANL has supported 2 hospitals, 2 children's homes and 2 schools, and has run trainings in secondary schools and in Rotary and Rotaract clubs.
- **Six focus areas** (the six Programs): employment support, youth livelihoods and enterprise, policy advocacy, disability inclusion, community development (health, water, education, agriculture), and emergency response.
- **Who visits:** young job-seekers, persons with disabilities, donors (local and diaspora), volunteers and mentors, and partners and employers. Most visit on phones with slow data, so performance matters.

## 2. Stack
Do not change the stack without asking.

- Laravel **12** (`^12.0`), PHP 8.2+, Blade views. Public pages use no React, Vue or Livewire.
- Tailwind CSS **v4** through Vite (it ships with Laravel 12), plus Alpine.js with `@alpinejs/intersect` and `@alpinejs/collapse`.
- Database: SQLite locally, MySQL in production.
- Approved packages:
  - `blade-ui-kit/blade-heroicons`
  - `filament/filament` (Phase 8 only)
  - `spatie/laravel-sitemap` (Phase 9 only)
  - Ask before adding anything else.
- Fonts come from Bunny Fonts: **DM Serif Display** for headings and **DM Sans** for body text.

## 3. Design system
The layout is inspired by the "HopeBridge" charity web layout. Adapt it; don't copy it.

The feel is warm, hopeful and editorial: cream backgrounds, serif headlines, deep green with warm orange, white rounded cards with soft shadows, generous whitespace and real photos of people.

### Colour tokens
Define these once in `resources/css/app.css` with `@theme`. Never hard-code hex values in views.

| Token | Value | Use |
|---|---|---|
| `brand-green` | `#12524D` | Primary buttons, links, checkmarks |
| `brand-green-dark` | `#0F4641` | Footer background, green hover |
| `brand-orange` | `#E86F29` | Accent word in large headlines, progress bars, icons, decorative accents (fails AA as text bg or small text) |
| `brand-orange-dark` | `#BC5A21` | Donate button background (white text 4.54:1), small orange text such as eyebrows on white |
| `cream` | `#FFF8F0` | Page and hero background |
| `sand` | `#FCEBE1` | Stats strip, CTA banner, icon circles |
| `ink` | `#1C1E1D` | Headings and body text |
| `muted` | `#6B6F6C` | Secondary text |
| `line` | `#EEE4D8` | Borders and dividers |
| `dot-red`, `dot-blue`, `dot-green` | `#E4572E`, `#2D9CDB`, `#3BAA5C` | Small decorative hero dots only |

Measured from `public/images/logo/anl-logo.png` in Phase 0; see `docs/BRAND.md` for shares and contrast. The logo has only green and orange, so the dot colours are the original fallbacks.

### Type, shape, layout and motion
- **Type:**
  - Headings use DM Serif Display 400 with line-height 1.1. `h1` is `clamp(2.5rem, 5vw, 3.75rem)` and `h2` is about `2.25rem`.
  - Body text uses DM Sans at 16px with line-height 1.7.
  - The **eyebrow** label above headings is DM Sans 600, 12px, uppercase, `tracking-[.2em]`, in orange.
- **Shape:**
  - Cards are white `rounded-2xl` with a 1px `line` border and the shadow `0 12px 32px -16px rgb(28 30 29 / .18)`.
  - Buttons are `rounded-lg`. The header Donate button is a `rounded-full` pill with a heart icon.
  - Icon tiles are an orange outline Heroicon inside a sand circle.
- **Layout:**
  - Containers are `max-w-7xl px-5`. Sections use `py-20 lg:py-28`.
  - Alternate cream and white section backgrounds.
  - Build mobile-first and check every page at 375px, 768px and 1280px.
- **Motion:**
  - Keep it subtle: fade-up on scroll with `x-intersect` (once), and a count-up on the stats strip.
  - Respect `prefers-reduced-motion`.

### Signature elements, in home-page order
1. **Hero:**
   - A cream background with a dotted world-map texture made from an SVG pattern of solid dots (no fade mask).
   - A 3-line serif headline where one word is orange, a short subline, a green "Donate Now" button with a heart icon, and a white "Explore Our Work" button with a play icon.
   - An avatar stack with the line "Join 20,000+ members across Uganda".
   - On the right, a photo inside an SVG `clipPath` shape. Use the Uganda outline if `public/images/uganda-outline.svg` exists; otherwise use an organic blob.
   - Four small coloured dots scattered around the photo.
2. **Value cards and stats:** a row of 4 white value cards, followed by a sand stats strip with 4 stats separated by vertical dividers.
3. **About block:**
   - Left: a collage of one large circular photo and two small overlapping circles over the dot texture.
   - Right: eyebrow, heading, paragraph, an orange-check list, a green "Learn More" button and a "Watch Our Story" play link.
4. **Programs:** a centred eyebrow and heading over icon cards, each with a title, two lines of text and "Learn more →".
5. **Campaign cards:** image, title, "Raised / Goal" line, orange progress bar and a small orange Donate button, with "View all campaigns →" below.
6. **Two columns:** "Why choose ANL" with a checklist and button on the left; the latest stories as 3 cards (image, title, date · category, Read more →) on the right.
7. **Volunteer banner:** a wide sand-coloured rounded banner with text on the left and a group photo on the right.
8. **Footer area:**
   - A newsletter strip (envelope icon, "Stay Updated", email field and green Subscribe button).
   - A dark-green footer with 5 columns and a bottom bar.
   - A floating orange "Donate" pill in the bottom-right corner on all sizes.

### Hard design rules (no AI slop)
- No gradients of any kind: no gradient backgrounds, text, buttons, borders, overlays or masks. Flat brand colours only. Text on photos sits on a solid panel or a flat ink/60 overlay.
- No glassmorphism (backdrop-blur), glows, neon, coloured shadows or shadow-xl/2xl. Use one neutral card shadow token only.
- No purple, indigo or default Tailwind blue. Use only the colour tokens in this file.
- Decoration is limited to the hero photo mask, the 4 hero dots and the dot texture (an SVG pattern of solid dots). No floating blobs, waves, sparkles or abstract shapes elsewhere.
- No emoji in the UI. One icon set (Heroicons outline), same size within a row.
- Radius scale: cards rounded-2xl, buttons and inputs rounded-lg, pill shape only for the Donate buttons.
- Motion: only the fade-up reveal and the stats count-up. No bounce, parallax, tilt, or scale-on-hover. Card hover = border colour change or a 2px lift at most.
- Text: two fonts only; uppercase only for eyebrows; body text left-aligned (centred only for section headings, as in the design).
- Copy comes only from docs/CONTENT.md. No filler lines, no extra sections, and none of these words: seamless, unlock, elevate, cutting-edge, revolutionise, harness, delve, tapestry, testament, "in today's world".
- Photos come only from docs/IMAGE_MAP.md. No stock or placeholder image services, and no AI-generated people.
- No fake trust signals: no invented testimonials, ratings, partner logos or numbers.

## 4. Sitemap
| Route | Name | Page |
|---|---|---|
| `/` | `home` | Home |
| `/about` | `about` | Story, founder, mission and vision, values, timeline, impact |
| `/programs`, `/programs/{program:slug}` | `programs.index` / `programs.show` | The 6 focus areas |
| `/campaigns`, `/campaigns/{campaign:slug}` | `campaigns.index` / `campaigns.show` | Fundraising causes with progress |
| `/events`, `/events/{event:slug}` | `events.index` / `events.show` | Upcoming and past events |
| `/stories`, `/stories/{story:slug}` | `stories.index` / `stories.show` | News, success stories, impact updates |
| `/get-involved` | `get-involved` | Join a group, volunteer, mentor, partner, give back |
| `/donate` | `donate` | Mobile money, bank details, pledge form |
| `/contact` | `contact` | Contact form, details, map |
| `/gallery`, `/gallery/{album:slug}` | `gallery.index` / `gallery.show` | Photo albums |
| `/privacy`, `/terms` | `privacy`, `terms` | Short legal pages |
| `/admin` | Filament | Content and submissions (Phase 8) |

**Main nav:** Home · About · Programs · Campaigns · Events & Stories (a dropdown with Events, Stories and Gallery) · Get Involved · Contact · **[♥ Donate]** pill.

## 5. Data model
- **Program:** `title`, `slug`, `icon` (Heroicon name), `excerpt`, `body`, `image`, `sort_order`, `is_active`
- **Campaign:** `program_id`?, `title`, `slug`, `excerpt`, `body`, `image`, `goal_amount`, `raised_amount` (integers in UGX), `ends_at`?, `is_featured`, `is_published`
- **Event:** `title`, `slug`, `excerpt`, `body`, `image`, `venue`, `starts_at`, `ends_at`?, `registration_url`?, `is_published`
- **Story:** `title`, `slug`, `category` (`news` | `success-story` | `impact` | `announcement`), `excerpt`, `body`, `image`, `published_at`, `is_published`
- **InvolvementRequest:** `type` (`member` | `volunteer` | `mentor` | `partner`), `name`, `email`, `phone`, `district`?, `organisation`?, `message`, `status`
- **ContactMessage:** `name`, `email`, `phone`?, `subject`, `message`, `read_at`?
- **DonationPledge:** `name`, `email`, `phone`, `amount`, `method` (`mtn` | `airtel` | `bank` | `other`), `campaign_id`?, `message`?, `status`
- **NewsletterSubscriber:** `email` (unique), `created_at`
- **GalleryAlbum:** `title`, `slug`, `description`?, `cover_image`, `event_id`?, `taken_on`?, `sort_order`, `is_published`
- **GalleryPhoto:** `gallery_album_id`, `image`, `caption`?, `alt`, `sort_order`

**Images:** the column stores a path. The `image_url` accessor returns `asset('images/…')` for seeded files and `Storage::url()` for uploads.

**Money:** store integers in UGX and display them with the `ugx()` helper, for example "UGX 1,500,000".

## 6. Code conventions
- **Views:**
  - The layout is `resources/views/layouts/app.blade.php`.
  - Partials go in `resources/views/partials/` (header, footer, newsletter, floating-donate).
  - UI components go in `resources/views/components/`: `x-button`, `x-eyebrow`, `x-section-heading`, `x-card`, `x-icon-tile`, `x-stat`, `x-progress`, `x-page-header` (title, subline and breadcrumb on cream), `x-checklist`, `x-program-card`, `x-campaign-card`, `x-event-card`, `x-story-card`.
- **Where content lives:**
  - Organisation facts (name, stats, contacts, socials, payment details, video URL, partners) live only in `config/anl.php`.
  - Page copy comes from `docs/CONTENT.md`.
- **Controllers and models:**
  - Keep controllers thin, with one controller per section.
  - Use route model binding by slug.
  - Add the scopes `published()`, `featured()`, `active()`, `upcoming()` and `past()`.
- **Forms:**
  - Use a Form Request for validation, a hidden honeypot field and `throttle:5,1`.
  - Save each submission to the database, then flash a success message.
  - Email a notification to `config('anl.notify_email')`. Use the `log` mail driver locally.
- **Accessibility:**
  - Use landmarks and a skip link, and take alt text from `docs/IMAGE_MAP.md`.
  - Keep focus states visible, meet AA contrast, and give every input a label.
- **Performance:**
  - Give images `loading="lazy"` plus width and height (the hero image is eager, with `fetchpriority="high"`).
  - Don't use jQuery, icon fonts or carousel libraries.

## 7. Images
- All supplied photos live in `public/images/`; Phase 0 organises them.
- `docs/IMAGE_MAP.md` says which file goes where. Always use it. Never invent file names or hotlink outside images.
- If a section has no suitable image, use a sand-coloured placeholder block and list it under "Missing images" in `PROGRESS.md`.

## 8. Never invent facts
- Do not make up partners, logos, statistics, prices, phone numbers, bank or mobile-money details, testimonials, quotes or people's names.
- Write unknowns as `'[TODO: …]'` in `config/anl.php` and list them in `PROGRESS.md` under "Content to confirm".
- The "Trusted by" logo strip renders only when `config('anl.partners')` is not empty.
- "Watch Our Story" renders only when `config('anl.video_url')` is set.

## 9. Token-saving rules
1. Do **only** the phase you are given. Don't refactor or "improve" earlier phases unless asked.
2. Start by reading `PROGRESS.md`. Open only the files you need, and never scan `vendor/` or `node_modules/`.
3. Edit files directly. Don't paste whole files into chat or restate the plan.
4. Reuse components. If markup appears twice, turn it into a component.
5. When a command fails, show only the relevant error lines, then fix the cause.
6. Ask at most one question per phase, and only if you are blocked.
7. Finish every phase this way:
   - Tick the phase's items in `PROGRESS.md` and add at most 5 lines of notes.
   - Run `php artisan test`.
   - Reply in 10 lines or fewer: files changed, commands for me to run, URLs to check.
   - Suggest the git commit message `Phase N: …`.
