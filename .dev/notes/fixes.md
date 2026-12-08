# fixes: counters, heading outline, axe and keyboard fixes

Branch `1.1/fixes`. No new patterns, no new icons, no new images, no new
translatable strings (make-pot: 286 msgids, the same as `release/1.1.0`).

## functions.php

One line, after the `inc/updates.php` require:

```php
require get_template_directory() . '/inc/accessibility.php';
```

`inc/accessibility.php` holds one filter (`comment_form_defaults`, see below).
If another branch also adds a require there, keep both lines.

## Changelog bullets (readme.txt, 1.1.0)

```text
* Counters sit two by two on phones and tablets (on phones and small tablets they used to stack one to a row; on larger tablets the two rows now sit a little further apart). A long figure such as "12,500+" widens its disc instead of spilling out of it, and its label stays level with its neighbours'. Pages built with 1.0 get all of this too.
* Counters give screen readers the final figure while they count up.
* Heading levels no longer skip: the feature titles are h2 (they come straight after the page's h1 on the home page) and the comment form's "Leave a Reply" is an h2. Both look as before.
* The page title banner on every inner page is now inside the main landmark, so the skip link lands on the page title and screen readers find the h1 in the main content.
* The reviews slider can be reached and scrolled with the keyboard. Its dots have 44px touch targets, so they now sit 44px apart (they had 10px gaps), and with more reviews than fit across a phone they continue on a second row. Their focus ring is visible on the dark reviews band.
* The plain social icons in the header bar and the footer have 44px touch targets and sit 22px apart (were 20px). Where the footer's narrow column wraps them onto a second row (on tablets and small laptops) the rows are 22px apart too (were 4px).
* The phone menu's open and close buttons have 44px touch targets (the close button's focus ring is 44px too).
* In dark mode, and in the Night shift and Graphite palettes, the phone menu and the navigation's dropdowns now open in the header's own colours. They used to open white, and the current page's link could hardly be read on it. On a dark header the dropdowns also have a visible edge.
* Focus is visible on the news card photographs and in the sidebar search box.
* The dark mode switch now also responds to the Space key.
```

## Credits (readme.txt)

Nothing to add.

## Doc notes

- Counters: a figure of six characters or fewer ("1,800+", "12.5K+",
  "£4.2m") fits the standard 90px disc. A longer one still fits: its disc
  grows round it, still round, about the same centre, and the labels stay
  level.
- Feature titles inserted from 1.1 are h2. Pages built with 1.0 keep the h3
  they were saved with, and look the same, so their outline still goes from
  the h1 straight to h3 (axe reports heading-order on them). To fix it, select
  each title and set it to H2 in the block toolbar; the size stays. (Say this
  in the readme's upgrade notes and the changelog too.)
- The page title banner is inside `main` in the templates the theme ships. A
  template the owner has edited and saved in the Site Editor is stored in the
  database and keeps its old layout, banner outside `main`, until it is reset
  (Site Editor › Templates › the template › Reset); the page looks the same
  either way. Additional CSS aimed at `main`'s padding, or at a direct child
  of `main` such as `main > .wp-block-columns`, now meets the banner pattern
  and the inner `div` that holds the old main group's layout and padding.

## (a) Counters

`.dev/css/fixes-counters.css`, keyed on `.industry-counters`, so stored 1.0
content gets it:

- Up to 1024px the columns block is a two-column grid (core stacked columns one
  to a row below 782px, and the theme's old 600–1024px rule lost to core's
  `flex-basis: 100% !important`). An odd last counter spans the row, centred.
  A columns block set "not stacked on mobile" is left alone.
- Up to 479px the disc is 80px and the ring 18px out (118px across, in a 133px
  column at 320px).
- `style.css`, `.industry-counter__number`: `width: fit-content` with
  `min-width: 5.625rem`, `min-height: 5.625rem`, `aspect-ratio: 1`,
  `padding-inline: 0.25rem`, so a figure too long for the 90px disc widens it,
  still round. The min-height (80px on phones) keeps the standard disc round in
  a browser without `aspect-ratio` (Safari before 15); elsewhere it changes
  nothing. The old 600–1024px block is removed; a comment points to the
  fragment.
- A counter that is just its figure and its label (the pattern's, and 1.0's
  stored markup; matched with `:has()`) is a two-row grid whose first row is
  the standard disc and its margins (140px, 118px on phones). A bigger disc
  grows about its own centre, and every label in a row starts on the same
  line. The label's top margin becomes the difference of the two margins that
  used to collapse (40 - 25px, 32 - 19px on phones), so standard counters
  render pixel for pixel as before (home and about bands, 320 to 1440). A
  counter an owner has added blocks to keeps the plain stack.
- Labels are not hyphenated. A round of review fixes tried `hyphens: auto`
  for long translated labels, but Safari and every iOS browser then split
  "Projects deliv- / ered" at 320 to 360px, where Chromium keeps "Projects /
  delivered"; it was removed. A translator can still put a soft hyphen
  (`&shy;`) in a long word. WebKit and Chromium now break every English label
  the same way at 320 to 430px (`logs/fixes/round3/hyph.txt`,
  `hyph-pages.txt`: home, about, projects, long figures).
- `assets/js/interactions.js`: the count-up holds the disc at the final
  figure's size, so it does not pulse as the digits change.

Measured with `logs/fixes/counters-measure.mjs` (home page):

| width | layout | disc | "1,800+" room each side |
| ---: | --- | --- | --- |
| 320 | grid 2 x 2 | 80 | 7.4px |
| 390 | grid 2 x 2 | 80 | 7.0px |
| 600 | grid 2 x 2 | 90 | 10.5px |
| 768 | grid 2 x 2 | 90 | 9.4px |
| 1024 | grid 2 x 2 | 90 | 7.7px |
| 1440 | flex, 4 across | 90 | 5.9px |

No figure wraps, no page scrolls sideways. Before: four counters stacked one
per row from 320 to 768px (the band was about 400px taller on a phone).
`/fixes-counters-long/` (12,500+, £4.2m, 98%, 42, plus a row of three): the
"12,500+" disc is 84px at 320 and 99px at 1440. Its label sat 4 to 9px below
its neighbours' (`logs/fixes/probe-labels.mjs`: 4.0 at 320, 5.1 at 390, 1.0
at 768, 5.0 at 1024, 9.2 at 1440); now every row's labels and disc centres
are level, also on every frame of the count-up (`logs/fixes/count-labels.mjs`).
Disc sizes stay constant through the count-up once the web font is in; if
the count starts before the font has loaded, a long figure's disc can settle
by about 2px when it ends (the labels do not move).

## (b) Heading outline

Audited `/`, `/about/`, `/services/`, `/projects/`, `/contact/`, `/blog/`, all
six posts, a category, search with and without results, and 404
(`logs/fixes/outline.mjs`).

Before:

- `/`: h1 "We build for heavy industry" then h3 "Planned maintenance" (features;
  skipped h2).
- `/apprentices-in-the-fab-shop/` (a post with no subheadings): h1 then h3
  "Leave a Reply" (core's comment form title).
- Every inner page: the banner h1 sat outside any landmark (between the header
  and `main`); the skip link jumped past it.

After: one h1 per page, inside `main`, no skipped level, on every one of them.

- `build_features()`: titles are `heading(..., level=2, size="large")`, so they
  look the same (18px). `patterns/features.php` is the only pattern that changed.
- `inc/accessibility.php`: `comment_form_defaults` makes the reply title an h2
  (`#reply-title.comment-reply-title`); `h2.comment-reply-title` in
  `fixes-a11y.css` keeps its 24px size and spacing. A plugin or child theme that
  passes its own `title_reply_before` to `comment_form()` still wins. The rule
  is keyed on the h2 (it was `.comment-reply-title`): WooCommerce's review
  title is a `span.comment-reply-title` with `role="heading"` and keeps its own
  size, and core's `font-size: inherit` for a comments form block with a font
  size set (0,2,0) still wins (a `.wp-block-post-comments-form` scope would
  have tied with it and won on source order). Posts render pixel for pixel as
  before.
- 13 templates (`404`, `archive`, `author`, `category`, `date`, `home`,
  `index`, `page`, `page-with-sidebar`, `search`, `single`, `single-no-sidebar`,
  `tag`): `main` is now a flow group with `blockGap: 0` holding the banner
  pattern and the old main group (same constrained layout and padding, now a
  `div`). `page-no-title.html` has no banner and is unchanged. Full-page renders
  of the five starter pages, the blog, two posts, a category, search and 404
  at 1440 and 390 (light) and 1440 (dark) match
  `release/1.1.0` pixel for pixel outside the intended changes (counters, dot
  and icon spacing); the only other differences were photographs that had not
  finished loading in two of the base dark captures.

## (c) axe-core

axe-core 4.14.1, injected with `page.addScriptTag({ path })` on `/`, `/about/`,
`/services/`, `/projects/`, `/blog/`, `/contact/`, two posts, a category,
search and 404, light and dark, 1440 and 390, as a logged-out visitor (the admin
bar is core's). Three runs each: the default rules; every WCAG 2.0/2.1/2.2 A and
AA rule plus best practices and experimental rules; and motion on, scrolled
through so reveals and counters run.

Before (`release/1.1.0`):

| rule | where | fixed by |
| --- | --- | --- |
| heading-order | home, the apprentices post | feature h2, comment form h2 |
| region | every inner page (the banner) | banner inside `main` |
| scrollable-region-focusable | pages with the reviews slider | slider `tabindex="0"` (interactions.js) and a focus ring |
| target-size (2.5.8) | slider dots, 10x10 with 16px between | dots 44px apart with 44px targets |
| aria-prohibited-attr (needs review) | counters, `aria-label` on a `<p>` while counting | final figure as screen-reader text, moving figure `aria-hidden` |

After: no violations in the default and motion runs; in the extended run only
`p-as-heading` (see below).

Re-run after the review fixes (`logs/fixes/axe-run-visitor.mjs`,
`axe-run-ext-visitor.mjs`): default rules 0 violations in 44 of 44
page-runs; extended rules over the same pages plus `/fixes-counters-long/` and
`/fixes-many-reviews/` (52 page-runs) only `p-as-heading`. With the phone menu
open (`logs/fixes/axe-menu.mjs`, `/about/` at 390, all 8 palettes, light and
dark): 0 violations in 16 of 16.

Left, with reasons:

- `p-as-heading` (experimental rule): the counter figures and the process
  step numbers (01 to 04), bold and large in a `<p>`. They are figures, not
  headings (each step already has an h3 title); as headings they would put
  "1,800+" and "01" into the outline.
- `color-contrast` needs review on text over photographs (axe cannot read an
  image). `.dev/contrast-rendered.mjs` samples those pixels; it passes.
- `frame-tested`: the contact page's OpenStreetMap embed is a cross-origin
  iframe, which axe does not enter.
- Logged in only: `aria-allowed-role` on core's admin bar.
- `target-size`: core's image lightbox button ("Enlarge", projects) is 20x20.
  It is core's, and the image itself opens the lightbox too.
- `color-contrast` with motion on and no scrolling, on post cards caught
  half-way through their fade-in (`/blog/`, `/?s=steel`, `/services/`): a
  scan artefact, the same on `release/1.1.0`. Scanned with reduced motion, or
  after scrolling and waiting for the reveals, the cards pass.
- `/fixes-legacy-features/` (1.0's stored features) still reports
  `heading-order`, as expected: stored h3 titles are not rewritten.

## (d) Other fixes

- Slider dots: the focus ring is `currentColor`, and a button does not inherit
  colour, so it was black, invisible on the dark reviews band at 390px. The dots
  now inherit the band's text colour (white on dark, grey on the light band).
- Small targets on 44px hit areas, drawn by an empty absolutely placed
  `::after`, so nothing moves and the layout never sees it: slider dots (gap
  10 -> 34px so targets meet without overlapping), plain social icons (gap 20
  -> 22px), the phone menu's open button. The close button (already absolute)
  grows to 44px with padding and gives the room back with a negative margin, so
  nothing moves; its focus ring now goes round the 44px button.
  `logs/fixes/probe-targets.mjs` measures the hit areas with `elementFromPoint`
  (44x44 each; the first dot's is 42x44 at 390, cut by the window's edge),
  `logs/fixes/probe-stolen.mjs` confirms no control's own box is answered by a
  neighbour, on 8 pages at 390, 782, 800, 834, 1024, 1060 and 1440
  (`logs/fixes/round3/stolen.txt`).
- The plain social icons' rows are 22px apart as well as their columns (row
  gap 4 -> 22px), so wrapped rows also sit 44px apart, centre to centre. The
  footer's "Follow us" column is 109 to 151px wide from 782 to 1060px and
  wraps the four icons onto two rows; 4px apart, the lower row's targets lay
  over the bottom 7px of the upper row's icons, so a click or tap on the lower
  half of Facebook opened YouTube (found in review; the first probe ran only
  at 390 and 1440, where the list does not wrap). With the old 4px gap
  injected, `probe-stolen.mjs` reports "Facebook :: 30/100 points answered by
  YouTube" at 800 and 1024; with the fix, nothing. The footer list is 18px
  taller only where it wraps. The header bar's list never wraps (154px wide
  in a row of 720px or more; hidden below 768px).
- The `::after` is not invisible to the browser's own focus ring, though:
  Chrome and Edge draw that ring (`outline-style: auto`) round a link and
  everything placed inside it. On the plain social icons the ring became a
  44px box, cut off by the top of the window in the header bar and 4px over the
  navigation row. Those links now draw their own ring, `2px solid
  currentColor`, 2px out, which every engine keeps on the 22px link
  (`logs/fixes/probe-ring.mjs`: 30x30, 4px out, in Chromium, Firefox and
  WebKit, light and dark; header bar ring from y=5 to 35 inside the 40px bar).
  Buttons are not affected (the open button's ring measured 30x30 round its
  28px box before and after), and the dots already drew their own.
- Dots with many reviews: a row of n dots is 10n + 34(n - 1) pixels, so with
  eight reviews or more on a 320px phone it no longer fit the slider (ten dots
  shrank to 0px wide and ran 16px past it). The row wraps now, with the same
  44px between rows (`logs/fixes/probe-dots.mjs` on `/fixes-many-reviews/`:
  7 + 3 at 320, 8 + 2 at 390, one row from 768; every dot 10x10 with a 44px
  target).
- Phone menu and dropdowns: core paints the open phone menu and the navigation
  dropdowns white with black words whenever the navigation block has no colours
  of its own. In dark mode and in the night shift and graphite palettes the
  phone menu opened as a white sheet on which the current page's link read at
  1.5 to 2.9:1 (10 of 16 palette and mode pairs failed AA,
  `logs/fixes/probe-menu.mjs`), and a dropdown link turned the same colour on
  white when hovered or focused (1.51:1 in dark mode). Both now take `base` and
  `contrast` (`.industry-header .wp-block-navigation:not(.has-background)` /
  `:not(.has-text-color)`, mirroring core's conditions and its
  `:not(.disable-default-overlay)`, one class more specific). Worst item now
  5.38:1 (industry light, unchanged), dark mode 6.37 to 12.20:1, night shift
  light 11.84:1, graphite light 8.76:1; the close icon at least 15.9:1.
  Dropdown links 15.9:1 and more, hovered 5.38 to 12.20:1
  (`logs/fixes/probe-submenu.mjs`, after `logs/fixes/add-submenu.mjs` gives
  the menu a submenu). The six light palettes look as before in light mode;
  colours chosen on the block, overlay colours, and core's custom overlay
  still win. Keyed on `.industry-header`, so chrome's header variations get it
  if they keep that class.
- Dropdown edge: core's `1px solid rgba(0,0,0,.15)` vanished once the
  dropdown took the dark header's ground, so it ran straight into the header
  and the photo below. The border colour is now 15% of the dropdown's own text
  colour (`color-mix(in srgb, currentColor 15%, transparent)`, only where the
  navigation has no background of its own): a light edge on dark grounds,
  and on light ones about what it was (15% of `contrast` instead of 15%
  black). The phone menu's nested list has no border and is unchanged
  (`logs/fixes/round3/submenu.txt`, `shots/round3/submenu-edge.png`).
- Focus not visible before, visible now: the news card photo links (the
  frame's `overflow: hidden` clipped the ring; it now goes on the frame) and
  the sidebar search field (core removes its outline; the box shows focus).
- The dark mode switch is `<a role="button">`; links answer Enter only. Space
  now switches it too, without scrolling the page (`assets/js/scheme-toggle.js`).

## For other branches and the integrator

- New templates with a banner (casestudy, content, heroes): put the banner
  pattern inside `main`, as in `templates/page.html` on this branch, or axe's
  `region` rule comes back and the skip link skips the h1.
- forms: the enquiry and newsletter fields are 40px tall and the newsletter's
  round submit button is 40x40, under the 44px target the brief asks for.
- details / chrome: the header's nav links (20px tall), the top bar phone and
  email (17px) and the breadcrumb home link (22px) are under 44px. They pass
  WCAG 2.2 AA 2.5.8 on spacing.
- `inc/scheme.php`: the switch changes its label ("Switch to dark/light mode")
  and also sets `aria-pressed`, so a screen reader hears "Switch to light mode,
  toggle button, pressed". Use one or the other: a fixed label with
  `aria-pressed`, or the changing label without it.
- `.dev/check-rendered.sh` takes its page list from `PAGES` (space separated).
  `INDUSTRY_PATHS` set in the environment overrides `INDUSTRY_URL` inside
  `contrast-rendered.mjs`, so every per-page contrast run then checks the whole
  list. Pass `PAGES` only.
- Core's image lightbox button ("Enlarge") is 20x20; the image itself opens the
  lightbox too.
- chrome / details: a header that drops the `.industry-header` class needs the
  same phone menu and dropdown colours (`fixes-a11y.css`), or core's white
  sheet comes back in dark mode and the dark palettes.

## Checks run on the final state

After the second round of review fixes (row gap of the plain social icons,
no hyphenation of the counter labels, dropdown edge), in
`logs/fixes/round3/`:

- `socialclick.mjs` (the reviewer's): at 800 and 1024, mouse and touch, every
  point of the Facebook icon's 22px box opens Facebook (before: y+15 to y+21
  opened YouTube). `socialgeo.mjs` from 320 to 1440: the footer list wraps
  only from 782 to 1060px, rows now 44px apart; the header bar's list never
  wraps. `probe-stolen.mjs`, 8 pages at 390, 782, 800, 834, 1024, 1060 and
  1440: no control covered by another (with the old 4px row gap injected:
  "Facebook :: 30/100 points answered by YouTube" at 800 and 1024).
  `probe-targets.mjs` at 834 and 1024: each footer icon's target is 44x44.
- `hyph.mjs` (the reviewer's), WebKit and Chromium at 320 to 430px: both give
  "Projects / delivered" up to 360px and "Projects delivered" from 375px; the
  same on about, projects and the long-figures page in WebKit.
- `check-rendered.sh`, the 14 pages above, all 8 palettes, light and dark,
  plus overflow, alignment and dead selectors, run in three parts on the
  final state after a Playground restart: 243 runs, 241 ok. The two failures
  (contrast, hi-vis dark and copper dark, `/services/`) were Chromium closing
  the page ("Target page, context or browser has been closed") with other
  agents' checks running; both pass when run again (60 text nodes, all at
  AA). Before the dropdown edge was added: 243 runs, 0 failed.
- axe default rules over 11 pages at 1440, 1024, 834 and 390, light and dark:
  0 violations in 88 of 88 page-runs. Extended rules over 6 pages at 1440,
  1024 and 390: only `p-as-heading`.
- Full pages at 1440 and 390 light and 1440 dark: identical to the previous
  round, except photographs that had not loaded in one earlier blog capture.
  At 1024 the home and about pages differ only in the footer: the YouTube
  icon on its own row, 22px lower, and the page 10 to 11px taller.

After the first round of review fixes:

- `php -l` on 39 files, `py_compile` on `.dev/*.py` and `.dev/sections/*.py`,
  `node --check` on both scripts, 18 JSON files parse.
- `build_patterns.py`, `normalize-blocks.mjs` twice (30, then 0 of 31
  rewritten), `validate-blocks.mjs`: every block in every template, part,
  pattern, page and menu is valid. `build_css.py` leaves `style.css` as
  committed; `dead-selectors.py`: every selector is live.
- `editor-check.mjs`: all 31 patterns open clean.
- make-pot: 286 msgids, the same as `release/1.1.0`.
- `check-rendered.sh` with `PAGES` = the ten default pages, the apprentices
  post and the three test pages: 243 runs, 0 failed. (Before the review, 227
  runs on two test pages: 226 ok, the one failure Chromium failing to launch
  with many checks running on the machine; that check passed when run again.)
- axe as in (c). The review's Tab walk (`logs/fixes/review-rerun/focuswalk.mjs`)
  over `/`, `/blog/`, a post and 404, 1440 and 390, light and dark: 704 stops,
  every one shows focus.
- Full pages as a logged-out visitor, 1440 and 390 light and 1440 dark: pixel
  for pixel the same as the branch before the review fixes (what changed only
  shows with a menu open, a link focused, a figure longer than the standard
  disc, or more dots than fit across). 1440 in night shift looked at: nothing
  out of place.

## Test pages

`logs/fixes/make-test-pages.mjs` (`WP_URL=... node make-test-pages.mjs`) logs in,
builds three pages from the registered patterns and prints their paths:
`/fixes-counters-long/` (long figures, and a row of three),
`/fixes-legacy-features/` (the 1.0 features markup with h3 titles beside the
counters, as live sites store it) and `/fixes-many-reviews/` (the reviews band
with ten reviews). They show up in search results, so search page captures
differ while they exist (`logs/fixes/trash-test-pages.mjs` removes them).
