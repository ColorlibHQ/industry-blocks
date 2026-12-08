# people: team and careers

Branch `1.1/people`. One team section, three careers sections and a careers
page. Every section is in the inserter on its own, under Industry: sections.

Source: `.dev/sections/people_team.py` and `.dev/sections/people_careers.py`
(patterns), `.dev/css/people-team.css` and `.dev/css/people-careers.css`
(styles, built into `style.css`). Nothing in `functions.php` or `inc/` changed,
so there is no `require` line to add. No existing pattern, class, slug or image
changed.

## Changelog (readme.txt, 1.1.0)

* New pattern "Team: key contacts". Four people, each a portrait standing on a brand-colour rule, with a name, a job title, one line and an email link. Four across on a desktop; below 1025px each card turns on its side, the portrait beside the words.
* New careers patterns. "Careers: open roles" lists five jobs as bordered cards with where the job is based, the hours, the pay and an Apply button to the contact page. "Careers: why work here" sets out six benefits under square icon tiles. "Careers: apprenticeships" puts a photograph of an apprentice beside what the apprenticeship pays and teaches. "Page: careers" puts them together with the counters.
* Five new photographs from one Pexels shoot and ten new icons from Tabler Icons: map pin, clock, pound coin, certificate, school, truck, piggy bank, calendar with clock, heart and handshake, and circled tick.

## Credits (readme.txt, "Photographs")

Add to the end of the photograph list, after project-7.webp, in the existing form:

    * team-1.webp — Kindel Media,
      https://www.pexels.com/photo/female-engineer-with-her-arms-crossed-8486897/
    * team-2.webp — Kindel Media,
      https://www.pexels.com/photo/woman-in-reflective-vest-and-white-hardhat-8486965/
    * team-3.webp — Kindel Media,
      https://www.pexels.com/photo/female-engineer-in-yellow-hardhat-8486933/
    * team-4.webp — Kindel Media,
      https://www.pexels.com/photo/close-up-photo-of-woman-in-reflective-vest-8487397/
    * team-apprentice.webp — Kindel Media,
      https://www.pexels.com/photo/female-engineer-in-reflective-vest-8487402/

The icon files are Tabler Icons, which readme.txt already credits (MIT), so
nothing needs adding for them. The five source lines are in
`.dev/photo-credits.txt`.

## Photographs: where they come from and what was checked

All five are from one shoot by Kindel Media on Pexels (Los Angeles; each page
is dated 25 June 2021): the same pale wall, the same daylight, four different
women in hard hats and high-visibility vests, and one apprentice. It was the
only single shoot I found with four distinct people, site clothing, matching
light and no branding, and it happens to be an all-women crew. A mixed team
would need portraits from a second shoot, cropped to the recipe below.

* **Uploader.** Each photo page names Kindel Media as the photographer and
  links to the account https://www.pexels.com/@kindelmedia/. The profile's
  gallery (about 11,000 uploads) only shows its newest twelve to a fetch, so I
  could not see these five listed there; the photo pages are the evidence.
* **Reverse image search.** TinEye worked from here (its JSON endpoint, oldest
  first, and again filtered to stock sites). 8486897, 8486965, 8486933 and
  8487397: no matches at all. 8487402: one match, a blog page on rmagreen.com
  first crawled 16 October 2026, years after the Pexels upload. No stock-agency
  match for any of the five. Yandex (empty results even for control images
  that are copied all over the web), Google Lens (an "unusual traffic" captcha)
  and Bing visual search (dropped to the generic images page) did not work
  from here, so those were not run.
* **Marks.** No logo or lettering is visible in any crop. The apprentice's
  original has a printed badge at the foot of the vest, in the bottom 3% of
  the frame; the crop stops above it.
* **Expressions.** Ruth (team-1) and Abena (team-3) do not smile, beside two
  smiling faces. The other frames of the same two women downloaded from the
  shoot (8486899, 8486910, 8486975) do not smile either, so a softer frame
  would mean a new search and new checks; that was left as it is.

Crops, if a portrait is ever replaced: 4:5, 600x750 webp (quality 80, no
metadata, 23 to 25 KB each), the eyes 43% from the top and centred, the
eye-to-mouth distance about 18.5% of the height. `team-apprentice.webp` is
800x1000 (35 KB), the full width of the original from its top edge. If the perf
branch generates responsive variants of `assets/images/`, re-run it after the
merge so the new files get theirs.

## New patterns

Neighbouring sections never share a ground. The page banner is a photograph
and the footer is `dark`.

| Slug | Title | Ground | Placement |
| --- | --- | --- | --- |
| `team-contacts` | Team: key contacts | base | The About page, as its last section after `feedback-light` (surface); or the Contact page, above `contact` (surface). Not added to `page-about` or `page-contact`, which this work does not change. |
| `careers-roles` | Careers: open roles | base | First section of a careers page, under the default page banner. |
| `careers-benefits` | Careers: why work here | surface | Between base sections or after a photograph band (the counters). |
| `careers-apprenticeships` | Careers: apprenticeships | base | After a surface section; fine as the last section before the footer. |
| `page-careers` | Page: careers | (page banner) base, photograph (`counters`), surface, base, then the dark footer | A new page on the **default** template, whose banner shows the page title as the h1. |

`page-careers` stacks `careers-roles`, the existing `counters`,
`careers-benefits` and `careers-apprenticeships` by reference. The counters
did not change.

None of the patterns has an h1. Section titles are h2, card titles h3.
The section ids are `key-contacts`, `open-roles`, `why-work-here` and
`apprenticeships`; ids must be unique on a page, so check them against any
other branch's sections that share a page with these.

**Starter page (integrator's call).** `inc/front-page-setup.php` creates the
starter pages from the page patterns (home, about, services, projects, blog,
contact). A Careers starter page would need an entry there for
`industry/page-careers` on the default template, and a place in its menu order.
That file is outside this work, so it is not done. Every Apply button links to
`/contact/`, which is a starter page already.

## New icons (assets/icons/)

Tabler Icons outline originals from github.com/tabler/tabler-icons
(`icons/outline/`), with the metadata comment dropped and written in the
one-line form of the theme's `mail.svg` (the conversion reproduces the theme's
`mail.svg` and `phone.svg` byte for byte). Geometry and stroke width (2) are
unchanged.

* `map-pin.svg`, `clock.svg`, `coin-pound.svg`: where a role is based, its
  hours and its pay.
* `certificate.svg`, `school.svg`, `truck.svg`, `pig-money.svg`,
  `calendar-time.svg`, `heart-handshake.svg`: the six benefit tiles.
* `circle-check.svg`: the apprenticeship checklist.

The first nine have `.industry-icon--<name>` rules in
`.dev/css/people-careers.css`, in the theme's form. `circle-check.svg` is drawn
by `.industry-careers__checks li::before` with its URL, as the hexagon is,
because a list item cannot carry a class of its own.

**Shared with other branches (checked against every `1.1/*` branch on
8 December).** `1.1/content` adds `clock.svg` and `map-pin.svg`, `1.1/heroes`
adds `circle-check.svg` and `1.1/trust` adds `certificate.svg`. All four are
byte-identical to this branch's files (`certificate.svg` is blob `e92cba5` on
both branches; the content branch saves its two with a final newline, so this
branch's two were matched to them), so they merge without a conflict.
`1.1/content` also has `.industry-icon--map-pin` and `.industry-icon--clock`
rules in `content-locations.css`, and `1.1/trust` an
`.industry-icon--certificate` rule in `trust-accreditations.css`, with the same
values as the ones in `people-careers.css`; keeping both copies changes
nothing, and after the merge either copy of each can go. `1.1/heroes` has a
`.industry-icon--circle-check` rule; this branch has no class rule for that
icon, so nothing is duplicated there. In the changelog, count map pin, clock,
circled tick and certificate once across the four branches. No other branch
adds `coin-pound.svg`.

## Notes for the documentation

* **Portraits.** Select a portrait and Replace it; the 4:5 shape and the brand
  rule stay. Each "Email ..." link writes to hello@yourdomain.com (the demo
  keeps to the theme's one placeholder address): change each person's address
  in the link. Names are not translated; titles and lines are. On phones
  narrower than 390px a smaller portrait sits beside the name and role, and the
  line and the link run the full width beneath.
* **Roles.** To add a role, select one role card (a Group) and Duplicate it,
  then change the title, place, hours, pay and line. The Apply button is a
  plain button that says "Apply" and links to the contact page; edit its text
  and link like any other button. There is no hidden label to keep in step:
  the role's title just above the button, in the same card, tells a screen
  reader user which job it applies for (WCAG 2.4.4, link purpose in context).
* **Benefit icons.** Each tile is an empty paragraph whose icon is a class in
  Advanced, Additional CSS class(es): `industry-icon--certificate`, `-school`,
  `-truck`, `-pig-money`, `-calendar-time`, `-heart-handshake`, or any other
  theme icon (`-tool`, `-urgent`, `-building-factory-2`, `-phone`, `-mail`,
  `-home`, `-map-pin`, `-clock`, `-coin-pound`).
* **Apprenticeship photograph.** Between 600px and 781px wide, where the
  columns stack and a 4:5 portrait would run 900px tall, the theme shows it as
  a 3:2 landscape cut of the same photograph. That happens only while the
  image keeps the pattern's 4:5 aspect ratio: choose any other ratio (or
  Original) in the image's settings and it is shown that way at every width.

## Checking it

* Four published test pages, each made by inserting patterns into a new
  page, in this order (in the editor: Add page, then the inserter's Patterns
  tab; the script used for this work, outside the repo, POSTed the same
  pattern content to `/wp-json/wp/v2/pages`):
  * `/careers-test/`: Page: careers.
  * `/about-team-test/`: Page: about, then Team: key contacts.
  * `/contact-team-test/`: Team: key contacts, then Page: contact.
  * `/people-sections-test/`: Team: key contacts, Careers: open roles,
    Careers: why work here, Careers: apprenticeships (for the checks only;
    the team and the roles are both on `base` there).
* `check-rendered.sh` takes its pages from `PAGES` (space-separated):
  `PAGES="/careers-test/ /about-team-test/ /contact-team-test/ /people-sections-test/" bash .dev/check-rendered.sh`.
  Do not export `INDUSTRY_PATHS` around it. The script sets that itself for the
  scripts it calls, and `contrast-rendered.mjs` reads an exported one before
  the per-page `INDUSTRY_URL` the script passes it.

## Found elsewhere, not fixed (not this work's files)

* **Form honeypot in RTL (forms).** `.industry-form__trap` in
  `assets/css/forms.css` sits at `left: -9999px`. With `dir="rtl"` on the page
  that makes the page scroll about 9,800px sideways: measured on `/`,
  `/contact/`, `/careers-test/` and `/people-sections-test/` at 1024px and
  390px (0px in LTR; 0px in RTL with the honeypot hidden). An
  `inset-inline-start: -9999px`, or a clip instead of an offset, would fix it.
  The people sections add no sideways scroll in RTL, and they mirror: the team
  and benefit rows run right to left, icons and ticks sit on the leading side,
  and a hovered role card shows its brand edge on its leading edge (screenshot
  at 1440px with the honeypot hidden).
* **Demo post (integrator).** `.dev/demo/import.php` line 163 says "the careers
  page has the details". With `page-careers` in place, a Careers page (starter
  or demo) would give that sentence somewhere to point.
* **Counters, 600 to 781px.** The counters' tablet rule in `style.css`,
  `.industry-counters > .wp-block-column { flex-basis: calc(50% - ...) !important }`,
  loses to core's `.wp-block-columns:not(.is-not-stacked-on-mobile) > .wp-block-column { flex-basis: 100% !important }`,
  which is more specific. Measured on `/careers-test/`: at 700px all four
  counters stack one to a row (flex-basis 100%); at 900px they are two by two
  as intended. The rule is unchanged from `release/1.1.0`. Naming the block,
  `.wp-block-columns.industry-counters:not(.is-not-stacked-on-mobile) > .wp-block-column`,
  outranks core, as `people-team.css` does for the team grid.
