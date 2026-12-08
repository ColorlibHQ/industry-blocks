# Content sections for 1.1: FAQ, timeline, locations, downloads

Branch `1.1/content`. Five new section patterns, each usable alone from the
inserter (category "Industry: sections"), each a module in `.dev/sections/` with
its CSS in `.dev/css/`. Nothing existing was renamed, removed or edited apart
from the generated fragments block at the end of `style.css`.

## Patterns

| Slug | Title | Ground | Anchor | Where it goes |
|------|-------|--------|--------|---------------|
| `industry/faq-centred` | FAQ: questions in one column | surface | `#faq` | Contact page, last: contact (surface), locations (base), **faq-centred (surface)** |
| `industry/faq-split` | FAQ: heading beside the questions | base | `#faq` | Services page, last: sectors-all (base), process (surface), feedback (dark photo), **faq-split (base)** |
| `industry/timeline` | Timeline: milestones since 1984 | surface | `#history` | About page, after counters: about-quote (surface), features (base), counters (dark photo), **timeline (surface)**, sectors (base), feedback-light (surface) |
| `industry/locations` | Locations: three sites | base | `#locations` | Contact page, after contact: contact (surface), **locations (base)**, faq-centred (surface) |
| `industry/downloads` | Downloads: five documents | base | `#downloads` | About page, last, after feedback-light (surface) |

With all five placed the grounds still alternate on every page. The page
patterns (`page-about.php`, `page-contact.php`, `page-services.php`) and the
starter pages were left alone, since they are not this branch's files; adding
the references there is the integrator's call. The two FAQ patterns share the
`faq` anchor, so use one of them per page.

Headings: each section has one h2; timeline milestones, location towns and
download titles are h3. The FAQ questions are the `<summary>` text of core
Details blocks, not headings, so no level is skipped.

## Changelog bullets (1.1.0)

```text
* New patterns: questions and answers in one column, or with the heading beside them. Each answer opens in place with the Details block, so no JavaScript is involved.
* New pattern: a timeline of the company's milestones on a brand-colour rule, the year beside each milestone on a desktop and above it on a phone.
* New pattern: three locations, each with its address, phone number, opening hours and a link to the site on OpenStreetMap.
* New pattern: five documents for a tender pack, each with a file-type icon, its size and a button that asks for a copy through the contact form.
```

## Credits

Nothing to add. The five new icons are from Tabler Icons (outline set, copied
unchanged apart from being put on one line like the others), which readme.txt
already credits:

```text
Tabler Icons
License: MIT, https://github.com/tabler/tabler-icons/blob/main/LICENSE
Source: https://tabler.io/icons
```

## New icons

`assets/icons/`: `map-pin.svg`, `clock.svg`, `map.svg` (locations),
`file-type-pdf.svg`, `file-type-zip.svg` (downloads). Each has its
`.industry-icon--<name>` rule in the fragment that uses it. The locations
phone line reuses the existing `industry-icon--phone`, and the timeline markers
reuse `hexagon-filled.svg`.

## functions.php

No require line: there is no PHP. The CSS is built into `style.css` by
`build_css.py` and the patterns are picked up from `patterns/`.

## Notes for the documentation (readme.txt FAQ, if wanted)

```text
= How do I offer a document for download? =

The downloads section ships without files, so each button asks for a copy
through the contact form. To offer the file itself, upload it under Media →
Add New, copy its address, select the row's button and paste the address as
its link (and change "Request a copy" to "Download"). Or replace the button
with a File block. The icon, the size and the row stay as they are.

= How do I change the map links in the locations section? =

Each "View on OpenStreetMap" line is an ordinary link. Open
openstreetmap.org, find your site, choose Share → Link, and paste the address
into the link. Delete the line and the card closes up.
```

Other points for the docs or the demo:

- Why "Request a copy" and not core/file: a File block needs a real file, and
  a theme should not ship a made-up company's brochure as a PDF. An empty File
  block is a placeholder in the editor, and a `#` link goes nowhere. The
  button opens `/contact/#industry-form-contact`, the contact form the theme
  builds on activation, which works on a fresh install. Many contractors send
  insurance and quality paperwork on request anyway, since it tells them who
  is asking.
- The FAQ carries no FAQPage structured data, as briefed. Each question is a
  Details block: the first is open, duplicate one to add a question. Answers
  open with a short height transition where the browser supports
  `interpolate-size`, and instantly for anyone who asks for reduced motion.
- The addresses are placeholders. The street numbers are invented and the
  postcodes (HU9 5ZW, TS2 1YZ, LS1 4YX) are well-formed but were never
  allocated (checked against postcodes.io, live and terminated), so no card
  points at somebody's real door. Every card shows the theme's placeholder
  number, +44 1632 960 214.
- To change an icon on a location line or a download row, change its
  `industry-icon--<name>` class under Advanced → Additional CSS class(es).

## For other owners

- Forms: the "Request a copy" buttons could say which document is wanted if
  the contact form read a query argument (say `?document=capability-statement`)
  into its message field. That is `inc/enquiry.php`, not this branch, so the
  buttons link to the plain form for now.
- Forms, right to left: the honeypot `.industry-form__trap` in
  `assets/css/forms.css` sits at `left: -9999px`. In a right-to-left language
  that overflow is scrollable, so every page (the footer newsletter form is on
  all of them) becomes about 11,000px wide with a sideways scrollbar.
  `inset-inline-start: -9999px`, or hiding it with a clip as
  `.screen-reader-text` does, would fix it. This is the same on
  `release/1.1.0` and was not changed here.
- Phone numbers, right to left: "+44 1632 960 214" displays as
  "214 960 1632 44+" in an RTL paragraph unless it is isolated. The new
  sections set `direction: ltr; unicode-bidi: isolate` on their own `tel:`
  links; the header's top bar and the contact section do not (in the top bar
  the number even splits around the email address). One global
  `a[href^="tel:"]` rule would cover every number.
- Tooling: `check-rendered.sh` takes its pages from `PAGES` (space separated).
  Exporting `INDUSTRY_PATHS` instead makes every contrast run check every page.

## Test pages

`make-test-pages.mjs` (kept outside the repo with the logs) creates
`/test-faq-centred/`, `/test-faq-split/`, `/test-timeline/`, `/test-locations/`,
`/test-downloads/`, and the three composed pages with the placements above:
`/test-about/`, `/test-contact/`, `/test-services/`.
