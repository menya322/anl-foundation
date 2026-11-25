# ANL Foundation: page content (draft)

All copy is drafted from ANL's own description of itself.

| Tag | Meaning |
|---|---|
| **[DRAFT]** | Wording written for ANL. Confirm before launch. |
| **[EXAMPLE]** | Sample record to show the layout. Replace with real data before launch. |
| **[TODO]** | Missing fact. Keep it as a placeholder in `config/anl.php`. |

---

## config/anl.php values

```php
'name'          => 'ANL Foundation',
'tagline'       => 'Empowering youth. Creating jobs. Transforming communities.',
'founded'       => 'June 2019',
'founder'       => 'Abdul Noor Luttamaguzi',
'location'      => 'Wakiso, Uganda',
'address'       => '[TODO: street / plot, Wakiso]',
'phone'         => '[TODO: +256 …]',
'email'         => '[TODO: info@…]',
'hours'         => '[TODO: Mon – Fri, 9:00 – 17:00]',
'notify_email'  => env('ANL_NOTIFY_EMAIL', 'admin@example.com'),
'video_url'     => null,                      // YouTube link for "Watch Our Story"
'whatsapp_join_url' => null,                  // if ANL wants a public join link
'socials' => [
    'linkedin'  => 'https://ug.linkedin.com/company/anl-foundation',
    'facebook'  => null, 'x' => null, 'instagram' => null, 'youtube' => null, 'tiktok' => null,
],
'stats' => [
    ['value' => 20000, 'suffix' => '+', 'label' => 'Members across Uganda',      'icon' => 'user-group'],
    ['value' => 1800,  'suffix' => '+', 'label' => 'Members now employed',       'icon' => 'briefcase'],
    ['value' => 18,    'suffix' => '',  'label' => 'Community groups',           'icon' => 'chat-bubble-left-right'],
    ['value' => 6,     'suffix' => '',  'label' => 'Hospitals, homes & schools supported', 'icon' => 'building-library'],
],
'partners' => [],   // ['name' => '', 'logo' => 'images/logo/…'] – strip hidden while empty
'payments' => [
    'mtn'    => ['label' => 'MTN Mobile Money', 'number' => '[TODO]', 'name' => '[TODO]'],
    'airtel' => ['label' => 'Airtel Money',     'number' => '[TODO]', 'name' => '[TODO]'],
    'bank'   => ['bank' => '[TODO]', 'account_name' => '[TODO]', 'account_number' => '[TODO]', 'branch' => '[TODO]', 'swift' => '[TODO]'],
],
```

---

## Home

### Hero
- **Headline:**
  - Line 1: Empowering Youth.
  - Line 2: Creating **Jobs.** ← the word "Jobs." is orange
  - Line 3: Transforming Communities.
- **Subline:** What began in 2019 as one WhatsApp group sharing job adverts is now a community of 20,000+ Ugandans helping each other find work, build skills and give back.
- **Buttons:**
  - ♥ Donate Now → `/donate`
  - Explore Our Work ▶ → `/programs`
- **Social proof:** an avatar stack of 4 small photos, then "Join **20,000+** members across Uganda".

### Value cards (4)
| Title | Text | Icon |
|---|---|---|
| Community-Funded | Members who found work through ANL give back to fund our charity work. | `hand-raised` |
| Transparent | We report openly on how every contribution is raised and used. | `eye` |
| Inclusive | Young people and persons with disabilities are at the centre of what we do. | `users` |
| Proven Impact | 1,800+ members now employed in the public and private sectors. | `check-badge` |

### Stats strip
Use `config('anl.stats')` with the count-up effect.

### About block
- **Eyebrow:** ABOUT US
- **Heading:** From One WhatsApp Group / To 20,000 Changemakers.
- **Paragraph:** ANL Foundation is a Ugandan NGO based in Wakiso. It began in June 2019, when Abdul Noor Luttamaguzi started a WhatsApp group of 250 people. He shared job adverts there and coached members on CVs, cover letters, aptitude tests and interviews, for free. Members who got jobs chose to give back, and that spirit still powers everything we do.
- **Checklist:**
  - Free career coaching and job opportunities
  - Skills, vocational training and business support
  - Employment and inclusion for persons with disabilities
  - Health, water, education and agriculture projects
- **Buttons:**
  - Learn More → `/about`
  - ▶ Watch Our Story (only if `video_url` is set)

### Programs section
- **Eyebrow:** OUR PROGRAMS
- **Heading:** Six Ways We Create Lasting Change
- **Sub:** Practical support that moves people from job-seeking to earning, and lifts the communities around them.
- **Cards:** the 6 programs (see below) in a 3×2 grid on desktop and 1 column on mobile.

### Campaigns section
- **Eyebrow:** CURRENT CAMPAIGNS
- **Heading:** Support a Cause Today
- **Sub:** Every contribution, big or small, goes straight into the work.
- **Cards:** 3 featured campaigns, then "View all campaigns →".

### Why ANL (left column)
- **Eyebrow:** WHY ANL
- **Heading:** Why 20,000 Ugandans Trust ANL
- **Checklist:**
  - Born from the community, funded by the community
  - Free coaching for job-seekers
  - Results you can count: 1,800+ members employed
  - Persons with disabilities included by design
  - Present across Uganda through 18 community groups
- **Button:** ♥ Donate Now

### Latest stories (right column)
- **Eyebrow:** LATEST EVENTS & STORIES
- **Cards:** the 3 newest published stories, then "View all stories →".

### Volunteer banner
- **Eyebrow:** GET INVOLVED
- **Heading:** Be the Reason / Someone Gets Hired.
- **Text:** Volunteer at a training, mentor a job-seeker, share openings from your workplace or partner with us on a project.
- **Button:** Explore Opportunities → `/get-involved`

### Newsletter strip
- **Title:** Stay Updated
- **Text:** Job tips, event invites and impact stories, straight to your inbox.
- **Button:** Subscribe

### Footer
- **Blurb:** Empowering youth and communities across Uganda through jobs, skills and support since 2019.
- **Social icons:** only for the socials that are set.
- **Columns:**
  - **Quick Links:** About, Programs, Campaigns, Events, Stories, Contact
  - **Our Programs:** the 6 programs
  - **Support:** Donate, Volunteer, Become a Mentor, Partner With Us, Join a Community Group
  - **Contact:** location, phone, email and hours from config
- **Bottom bar:** © {year} ANL Foundation. All rights reserved. · Privacy Policy · Terms of Use

---

## About (`/about`)

### Page header and intro
- **Page header:** About ANL Foundation. Subline: "A community that helps its own get to work, and then gives back."
- **Intro (2 columns):** reuse the home About paragraph and add this line: "Today, more than 20,000 members in 18 WhatsApp groups across Uganda share opportunities, skills and support, and pool resources for our charity work."

### Timeline
Vertical on mobile, horizontal on desktop.
1. **June 2019 — It starts with one group.** 250 members. Job adverts and free coaching on CVs, cover letters, aptitude tests and interviews.
2. **Giving back.** Members who land jobs start giving back, and the group's charity work begins.
3. **Growing across Uganda.** The community grows to 18 WhatsApp groups and 20,000 members.
4. **Today.** 1,800+ members employed. 2 hospitals, 2 children's homes and 2 schools supported. Trainings in secondary schools and in Rotary and Rotaract clubs.

### Founder
- **Image:** the founder's photo from IMAGE_MAP, if there is one.
- **Name and role:** Abdul Noor Luttamaguzi, Founder.
- **Text:** "ANL" stands for Abdul Noor Luttamaguzi. In 2019 he began sharing job adverts and coaching job-seekers for free in a single WhatsApp group. His one condition was simple: once you get a job, help the next person. That idea grew into ANL Foundation.
- **Quote:** [TODO: a short quote from Abdul]. Hide the quote block while it is a TODO.

### Mission and vision [DRAFT]
- **Mission:** To empower young people and communities across Uganda with the skills, opportunities and support they need to earn a decent living and give back.
- **Vision:** A Uganda where every young person, including persons with disabilities, has a fair chance to work, grow and thrive.

### Values, impact and CTA
- **Values:** the same 4 value cards as on Home.
- **What we do:** the six objectives, as a numbered list linking to each program.
- **Impact:** the stats strip.
- **CTA banner:** "Join 20,000 members making a difference", with buttons Get Involved and Donate.

---

## Programs (`/programs` and `/programs/{slug}`)

- **Index header:** Our Programs. Subline: "Six focus areas, one goal: dignified work and stronger communities."
- **Index:** 6 cards with image, icon, title and excerpt.
- **Detail page layout:**
  - Image header and body sections "What we do" and "Who it's for".
  - Related campaigns (where `program_id` matches).
  - A sidebar card with Donate and Get Involved buttons.
  - "Other programs" links.

### 1. Employment Support
- **Slug:** `employment-support`
- **Icon:** `briefcase`
- **Excerpt:** Capacity building, training and mentorship that help young people find and keep jobs.
- **What we do:**
  - Share verified job adverts across our 18 community groups
  - CV and cover-letter clinics
  - Aptitude-test and interview preparation
  - Mentorship from members already in work
- **Who it's for:** Graduates, school leavers and young job-seekers anywhere in Uganda.

### 2. Youth Livelihoods & Enterprise
- **Slug:** `youth-livelihoods`
- **Icon:** `building-storefront`
- **Excerpt:** Business skills, vocational training and support for small businesses.
- **What we do:**
  - Business-skills training
  - Vocational training
  - Support for youth-run small businesses
- **Who it's for:** Young people who want to start or grow a business, or learn a trade.

### 3. Policy Advocacy
- **Slug:** `policy-advocacy`
- **Icon:** `megaphone`
- **Excerpt:** Advocating for policies that promote youth economic growth and job creation.
- **What we do:** Raise the voices of young job-seekers. Engage leaders and institutions on youth employment and job creation.
- **Who it's for:** Young people, policymakers and partner organisations.

### 4. Disability Inclusion
- **Slug:** `disability-inclusion`
- **Icon:** `hand-raised`
- **Excerpt:** Supporting the employment of persons with disabilities, with a focus on inclusion, equality and empowerment.
- **What we do:**
  - Job-readiness support for persons with disabilities
  - Work with employers on inclusion
  - Advocacy for equal opportunity
- **Who it's for:** Persons with disabilities, their families and employers.

### 5. Community Development
- **Slug:** `community-development`
- **Icon:** `home-modern`
- **Excerpt:** Better living standards through health, water, education and sustainable agriculture.
- **What we do:** Support for health facilities, schools and children's homes, plus water and sustainable agriculture projects. So far ANL has supported 2 hospitals, 2 children's homes and 2 schools.
- **Who it's for:** Communities, institutions and families in need.

### 6. Emergency Response
- **Slug:** `emergency-response`
- **Icon:** `lifebuoy`
- **Excerpt:** Relief support for people in areas of crisis.
- **What we do:** Mobilise our members to deliver relief to people affected by crises.
- **Who it's for:** Families and communities hit by emergencies.

---

## Campaigns (`/campaigns` and `/campaigns/{slug}`)

- **Index header:** Our Campaigns. Subline: "Choose a cause and see exactly how close we are to the goal."
- **Detail page layout:**
  - Large image, title, progress card (raised, goal, % and days left if `ends_at` is set).
  - Body text.
  - A "How to give" box: mobile money and bank details from config, plus a "Pledge to this campaign" button → `/donate?campaign={slug}`.
  - Share links (WhatsApp, Facebook, X, copy link).

**[EXAMPLE] campaigns.** Amounts are placeholders. Replace all of them before launch.

| Title | Program | Excerpt | Goal (UGX) | Raised (UGX) | Featured |
|---|---|---|---|---|---|
| Career Readiness in Secondary Schools | employment-support | CV, interview and career-guidance sessions for students before they leave school. | 10,000,000 | 4,200,000 | yes |
| Skills & Start-up Kits for Youth with Disabilities | disability-inclusion | Vocational training and start-up tools so young people with disabilities can earn. | 15,000,000 | 6,000,000 | yes |
| Support Our Partner Children's Homes | community-development | Food, school supplies and care for children in the homes we support. | 8,000,000 | 3,100,000 | yes |
| Emergency Relief Fund | emergency-response | A ready fund so our members can respond fast when crisis hits. | 20,000,000 | 2,500,000 | no |

---

## Donate (`/donate`)

- **Header:** Donate. Subline: "Your gift helps a young Ugandan gain skills, find work and build a future, and strengthens the communities around them."
- **Ways to give (3 cards):**
  - MTN Mobile Money
  - Airtel Money
  - Bank transfer
  - Show each method's details from config, with a "Copy" button on each number.
  - Add a 4th, muted card: "Card & international giving — coming soon".
- **Pledge form:**
  - Fields: name, email, phone, amount (UGX), method, campaign (optional; preselected from `?campaign=`) and message.
  - Show amount chips (20,000 · 50,000 · 100,000 · 250,000 · Other). These are only button presets, not claims.
  - After submitting, show a thank-you panel that repeats the payment details for the chosen method.
- **Your gift helps us:**
  - Coach a job-seeker
  - Equip a young entrepreneur
  - Support a person with a disability into work
  - Care for children in our partner homes
  - Do not attach UGX amounts to these.
- **Transparency note [DRAFT]:** We are accountable to our members and donors. Contact us any time to ask how funds are used.

---

## Events (`/events` and `/events/{slug}`)

- **Header:** Events. Subline: "Trainings, career clinics and community outreach. Come and join us."
- **Tabs:**
  - Upcoming (default), sorted soonest first.
  - Past (`?when=past`), sorted newest first.
  - 9 events per page.
- **Event card:** date badge (day in big serif type, month in orange caps), title, venue, time, "Details →".
- **Detail page:**
  - Image, date and time, venue with a "Open in Google Maps" link, and body text.
  - A Register button if `registration_url` is set; otherwise "Contact us to attend".
  - "Add to calendar" (.ics download) and "More events".

**[EXAMPLE] events** (seed dates relative to today):
| Title | Venue | When | Excerpt |
|---|---|---|---|
| Career Clinic: CVs, Cover Letters & Interviews | [TODO], Wakiso | +2 weeks, 10:00 | Bring your CV and leave with a stronger one, plus interview practice. |
| Employability Talk with a Rotaract Club | [TODO] | +5 weeks, 14:00 | How to stand out to employers in today's job market. |
| Community Health Outreach | [TODO] | +8 weeks, 09:00 | Members and partners bring health services closer to the community. |
| Secondary School Career Day | [TODO] | −3 weeks | Career guidance for students preparing to leave school. |
| Members' Give-Back Day | [TODO] | −10 weeks | Members who found work through ANL came together to give back. |

---

## Stories (`/stories` and `/stories/{slug}`)

- **Header:** Stories. Subline: "News, success stories and updates from our community."
- **Filters:** category chips (All · News · Success Stories · Impact · Announcements). 9 stories per page.
- **Detail page:**
  - Image, category, date and estimated reading time.
  - Body text and share links.
  - 3 related stories from the same category.
  - A Donate CTA banner.

### Seed stories
These are based on real facts. The wording is [DRAFT].

1. **"From 250 to 20,000: How One WhatsApp Group Became a Movement"** (impact)
   - Tell the founding story in June 2019: job adverts, free coaching, and members giving back. Then the growth to 18 groups and 20,000 members.
2. **"1,800 Jobs and Counting"** (impact)
   - Members have found work in the public and private sectors through shared adverts, coaching and mentorship.
   - Close with a call for employers to share openings.
3. **"Giving Back: Hospitals, Children's Homes and Schools"** (impact)
   - Member contributions have supported 2 hospitals, 2 children's homes and 2 schools.
   - Name the institutions only if ANL confirms them: [TODO].
4. **"Taking Career Skills to Schools and Rotaract Clubs"** (news)
   - Trainings in secondary schools and in Rotary and Rotaract clubs on CVs, interviews and preparing for work.

---

## Get Involved (`/get-involved`)

- **Header:** Get Involved. Subline: "However you can help, there's a place for you at ANL."
- **Five cards.** Each card's button scrolls to the form with its type preselected.

| Card | Text | Button |
|---|---|---|
| Join a Community Group | Get job alerts, coaching and support in one of our 18 WhatsApp groups. | Request to Join (type `member`), or a link to `whatsapp_join_url` if set |
| Volunteer | Help run trainings, outreach and events in your district. | Volunteer (type `volunteer`) |
| Become a Mentor | In work already? Guide a job-seeker through CVs, interviews and their first months on the job. | Mentor (type `mentor`) |
| Partner With Us | Employers, schools, clubs and organisations: share openings, host a training or co-fund a project. | Partner (type `partner`) |
| Give Back | Found work through ANL? Join the members who pay it forward. | Donate → `/donate` |

- **Form:**
  - Fields: type (select), name, email, phone, district, organisation (shown only for `partner`) and message.
  - **Success message:** "Thank you! Our team will contact you soon."
- **Closing banner:** "Every opportunity shared changes a life." with a Donate button.

---

## Contact (`/contact`)

- **Header:** Contact Us. Subline: "Questions, partnerships or media enquiries? We'd love to hear from you."
- **Left column:**
  - Detail cards for location, phone, email and hours (from config).
  - Social links.
- **Right column:**
  - Form fields: name, email, phone, subject and message.
  - **Success message:** "Thanks for reaching out. We'll reply within [TODO] working days."
- **Map:** a full-width, lazy-loaded Google Maps iframe for `https://www.google.com/maps?q=Wakiso,+Uganda&output=embed` (no API key needed).

---

## Legal (`/privacy` and `/terms`) [DRAFT]

Write short, plain-English pages covering:
- What form data we collect: name, email, phone and message.
- Why we collect it: to respond, and to send updates only to people who subscribed.
- That we never sell it.
- How to ask us to delete it: email [TODO].
- Basic website terms of use.

Add a note at the top: "Last updated {date}. Under legal review."
