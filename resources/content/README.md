# Events and stories content

These JSON files are the source of the Events and Stories pages. There is no database
entry for them, so the content is committed to the repository and appears in every
deployment of the site.

## Add or edit an event: `events.json`

Copy an existing block and change the values. Keep each block inside the square brackets
and separate blocks with a comma.

| Field | Notes |
|---|---|
| `title` | Shown as the page and card heading. |
| `slug` | URL part, lowercase words joined with hyphens, e.g. `career-clinic-2027`. Must be unique. |
| `excerpt` | One or two sentences, used on cards and as the meta description. |
| `body` | HTML for the detail page, e.g. `<p>Text</p>`. Use `<h2>` for subheadings. |
| `image` | Path under `public/`, e.g. `images/events/rotary-evening-group.jpg`. Use a photo listed in `docs/IMAGE_MAP.md`. |
| `venue` | Venue name and district. Leave out unconfirmed parts instead of writing `[TODO]`. |
| `starts_at` | `YYYY-MM-DD HH:MM:SS` in Uganda time (Africa/Kampala). |
| `ends_at` | Same format, or `null` when there is no end time. |
| `registration_url` | A form or ticket link, or `null` when people should contact ANL. |
| `is_published` | `false` keeps the event off the site. |

An event counts as upcoming until its end time (or start time plus two hours when
`ends_at` is `null`). After that it moves to the Past tab automatically.

## Add or edit a story: `stories.json`

| Field | Notes |
|---|---|
| `title` | Shown as the page and card heading. |
| `slug` | URL part, lowercase words joined with hyphens. Must be unique. |
| `category` | One of `news`, `success-story`, `impact`, `announcement`. |
| `excerpt` | Short summary used on cards and as the meta description. |
| `body` | Markdown. Leave a blank line between paragraphs. Raw HTML is shown as text, never executed. |
| `image` | Path under `public/`, from `docs/IMAGE_MAP.md`. |
| `published_at` | `YYYY-MM-DD HH:MM:SS` in Uganda time. A future date keeps the story hidden until that time. |
| `is_published` | `false` keeps the story hidden. |

Related stories are picked automatically from the same category.

## After editing

The pages read these files on every request, so a refresh is enough locally. On a
deployed server, deploy the updated files the same way as any other code change.
