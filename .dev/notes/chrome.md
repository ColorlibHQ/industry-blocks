# Industry 1.1: header and footer variations, section styles (branch 1.1/chrome)

## What this adds

- **Two header variations and two footer variations**, offered where WordPress
  offers a template part's alternatives: Appearance → Editor → select the
  header (or footer) → Settings tab → **Design**, which lists every pattern
  whose Block Types name that area. The two-row header and the three-column
  footer stay the defaults (`parts/header.html` and `parts/footer.html` are
  unchanged) and are listed there beside the new ones.
- **Three section styles** for a Group, a Columns block or a single Column:
  **Pale**, **Dark** and **Brand**, in the block's Styles panel (WordPress 6.6+
  block style variations, `styles/sections/*.json`). Each restyles what is
  inside the section: headings, text, links, buttons, captions, quotes,
  separators, the site title, navigation and social icons, and the theme's own
  components (kicker, lede, step numbers, form labels, outline and hover
  buttons, the newsletter's square button, the logo mark, stars, hexagons,
  the counters' discs, the reviews slider's dots). They hold AA in all eight
  palettes and in dark mode: `.dev/build_theme.py` measures every pair and
  refuses to write a style that fails.

## Files

| File | What |
| --- | --- |
| `.dev/build_theme.py` | `SECTION_STYLES` (one row per style), `build_section_variation()`, the audit of every pair in every palette, light and dark (`section_checks()`), and writing `styles/sections/section-N-<name>.json` (numbered for the Styles panel's order; stale files there are removed). `_mix()` generalises `_mix_with_white()`. theme.json and the colour and type variations come out byte-identical. |
| `styles/sections/section-1-pale.json`, `section-2-dark.json`, `section-3-brand.json` (new, generated) | The three section styles. |
| `.dev/css/chrome-sections.css` (new) | What theme.json cannot reach: the theme's classed components inside Dark and Brand (they take `inherit` / `currentColor`), button hovers (Outline fills under the pointer, the Dark button style is filled at rest), the newsletter button, the Brand rules for marks drawn in `brand` (rules, logo mark, stars, hexagon, counters, slider dots, ruled lists), the guard that stops all of it at a nested Pale, and padding for a styled group, row of columns or column. |
| `.dev/sections/chrome_parts.py` (new) | The four patterns. |
| `.dev/css/chrome-parts.css` (new) | Their layout: the header height the hero subtracts, how the headers and the compact footer give way to a long site name (long words included), the centred header's two lines and its collapse at 959px, 44px targets (in the editor too), the compact footer's row, mark and menu, the footers' top hairline off their own style, the call-to-action strip. |
| `patterns/header-no-top-bar.php`, `header-centred.php`, `footer-compact.php`, `footer-cta.php` (new, generated and normalised) | The patterns. |
| `style.css` | Only the generated fragments block (`build_css.py`). |
| `.dev/dead-selectors.py` (shared tool, 10 lines added) | Also reads the section styles WordPress registers from `styles/**/*.json` (files with `blockTypes` and a `slug`), so a rule for `.is-style-industry-section-pale` counts as a rule for a registered style. Before this it only knew functions.php's `register_block_style()` calls and passed only because the footers happen to emit the Dark and Brand classes; the Pale guard in chrome-sections.css made it fail. Keep this when merging. |

No functions.php require line, no new inc/ file, no new icons, no JavaScript.

## Patterns

| Slug | Title | Ground | Placement |
| --- | --- | --- | --- |
| `industry/header-no-top-bar` | Header: no top bar | `base` (white), as the default's main row | Header template part (Block Types `core/template-part/header`, category Headers). One 70px row: logo, navigation, dark-mode switch, Request a quote (`/#quote`). The quote button shows from 768px up, beside the six links and, from 959px down, beside the menu button they fold into; below 768px the row is the default header's (logo, menu button, switch). Sticky and collapsing at 959px like the default. Sits above the hero or a page banner (photographs), as the default does. |
| `industry/header-centred` | Header: centred | `base` | Header template part. Social links, the logo in the middle of the page and the switch with Request a quote on the first line; the navigation centred on a ruled line beneath (122px). From 959px down: logo, menu button, switch and quote button on one 70px row (the same order as the other headers); social links hidden; quote button hidden below 600px. Sticky like the default. |
| `industry/footer-compact` | Footer: compact | `dark` (the Dark section style; select the outer group to make it Pale or Brand) | Footer template part (`core/template-part/footer`, category Footers). One row: logo, a short menu, social links, the copyright line. The menu is a **list of four links** (`core/list` with class `industry-footer__nav`: About, Services, Projects, Contact, the starter pages), not a navigation block, so editing it never creates a menu (see Decisions). Wraps onto centred lines below 1100px; a long site name wraps beside the mark on a phone. Same ground as the default footer, so it follows a page's last section exactly as the default does. Switched to Pale, Brand or no style it draws the theme's `divider` hairline along its top edge, because About, Projects and Contact end on the pale ground (and Home on white). |
| `industry/footer-cta` | Footer: with call to action | `accent` strip (the Brand section style) over the default footer (`dark`) | Footer template part. A heading, one line and two buttons (Request a quote, Call +44 1632 960 214) on Brand, flush on the default footer, which is included by reference (`wp:pattern industry/footer`), so the pattern always carries the current default. No theme page ends on an `accent` section, so the strip never meets its own ground; a site whose pages end on an accent band should use another footer. Switched to Pale or no style the strip draws the same top hairline as the compact footer. |

Both headers keep `industry-header` (sticky shadow, navigation colours and
collapse, logo mark) and add `industry-header--no-top-bar` /
`industry-header--centred`. The footers carry only `industry-footer--compact`
/ `industry-footer--cta`: the `.industry-footer` rules are written for the
default footer's dark ground (white social icons, the newsletter button's
hairline), and these footers take their ground from a section style a site
owner can switch to Pale. The CTA footer contains the default footer, so
`.industry-footer` still applies inside it, to the default footer only.

## Section styles

| Slug (class `is-style-<slug>`) | Title | Ground | Text | Headings, site title, navigation, social icons | Links | Buttons |
| --- | --- | --- | --- | --- | --- | --- |
| `industry-section-pale` | Pale | `surface` | `muted` | `contrast` | `primary`, hover `primary-deep` | `accent` / `on-accent`, edge `accent-deep` (the theme's own) |
| `industry-section-dark` | Dark | `dark` | `on-dark` | `overlay` | `overlay`, underlined | `accent` / `on-accent`, with the pale hairline the cover buttons use (a deep accent is under 3:1 on `dark`) |
| `industry-section-brand` | Brand | `accent` | `on-accent` | `on-accent` | `on-accent`, underlined | turned over: `on-accent` fill, `accent` label |

Quotes keep a white panel on Pale and lose it on Dark and Brand; rules
(`brand`) turn to `on-accent` on Brand, where `brand` is the ground itself in
half the palettes, and so do the logo mark, stars, the hovered hexagon, the
counters' rings, the hover rule of a ruled list and the reviews slider's
current dot (the others are faint in the same colour). The counters' `accent`
disc turns over on Brand as its buttons do (`on-accent` disc, `accent`
figure). Hovered buttons inside Dark and Brand empty to an outline in the
section's words, as buttons on a photograph do. The Outline style does the
opposite, as it does on the page: under the pointer it fills in the
section's words, lettered in the ground (Dark: `overlay` fill, `dark` label;
Brand: `on-accent` fill, `accent` label, the pairs Dark's headings and
Brand's buttons already make). The Dark button style, a `contrast` fill that
cannot show on these grounds, is that fill at rest and empties to the
outline under the pointer; on Brand it matches Brand's default button. The
audit's weakest pair
over the eight palettes (edges scaled so 4.5 is the bar), light / dark mode:
Pale 5.08 / 5.09, Dark 5.83 / 5.09, Brand 5.83 / 5.09; Signal in dark mode is
the low for all three. The full table is printed by `python3 .dev/build_theme.py`.

**Nesting.** A Pale column inside a Dark or Brand row is the page again: every
rule in chrome-sections.css stops at it (the subject carries
`:not(:where(:is(<dark>, <brand>) <pale> *))`, which adds no specificity), so
its kicker stays `primary` and its Outline button the page's. The rules for
Brand alone also stop at a nested Dark, which keeps its own yellow marks. A
Brand or Dark column inside another style follows its own style. Three levels
(Dark in Pale in Dark) take the outer style's component rules.

**Padding.** Like Twenty Twenty-Five's, the styles set no padding or width.
A styled group, row of columns or column with no padding of its own gets core's
background padding (1.25em 2.375em). WordPress takes the side padding off a
group nested in the padded page, so a non-full-width styled group or row of
columns in a post gets 2.375em on the sides back (`.has-global-padding …
:not(.alignfull)`). Padding set on the block itself (an inline style) and the
root padding of a full-width section win over both.

## Changelog bullets (user-facing)

- New: two header designs, "Header: no top bar" (one white row with a Request a quote button) and "Header: centred" (the logo centred over the menu). Select the header in Appearance → Editor and pick one under Design.
- New: two footer designs, "Footer: compact" (logo, a short menu, social links and the copyright on one dark row) and "Footer: with call to action" (a quote request and your phone number on the brand colour above the usual footer).
- New: Pale, Dark and Brand section styles for groups, rows of columns and single columns. Pick one in the block's Styles panel and the headings, text, links, buttons and quotes inside it change to match, readable in every colour palette and in dark mode.

## Credits

None. No new icons, photographs, fonts or third-party code.

## Doc notes (readme FAQ material)

= How do I change the header or footer design? =

Appearance → Editor, open any template, select the header (or footer), open
the Settings tab of the block sidebar and pick a design under Design. Industry
offers "Header: no top bar", "Header: centred", "Footer: compact" and "Footer:
with call to action" beside its default header and footer. Picking one replaces
the content of that template part on every page; resetting the template part
(Appearance → Editor → Patterns → Template parts) brings the theme's own back.

= How do I change the links in the compact footer? =

They are a list. To rename a link, select its words in the Site Editor and
type over them (typing after the last letter adds words outside the link).
To change where it goes, click it and use the link button in the toolbar. To
add a link, press Enter at the end of the last one, type its words, select
them and press Ctrl+K (Cmd+K on a Mac) to link them. They point to the About,
Services, Projects and Contact pages Industry creates when it is activated,
so if you renamed or deleted one of those pages, edit its link. The list is
separate from your main menu, which the header shows.

= My logo disappears in the compact footer =

"Footer: compact" shows your site logo on the dark ground. A dark logo on a
transparent background will not show there: select the footer's outer group
and choose Pale or Brand in the Styles panel (both show a dark logo; Pale is
the pale grey ground, Brand the button colour), or use the default footer,
which shows no logo. On Pale, or with no style, the footer draws a thin line
along its top, so it stays apart from a page that ends on the same ground.

= What are the Pale, Dark and Brand styles? =

Section styles. Select a Group, a Columns block or a Column and choose Pale
(the pale grey ground), Dark (the footer's ground) or Brand (the button
colour) in the Styles panel; headings, text, links, buttons and quotes inside
change to colours that stay readable in every palette and in dark mode. A
colour set on the block itself (Styles → Color) wins over the section style:
clear the block's Background and Text colours after choosing one, and those of
any block inside that has its own (the counters' labels, for one, are white
for their photograph). Most of the theme's sections have a background colour
of their own, so clear it first.

## Integration notes

- **Business details (1.1/details).** Nothing here is bound yet: the binding
  helpers live in that branch. After merging it, bind the call-to-action's
  phone button in `build_footer_cta()` (`.dev/sections/chrome_parts.py`) as
  the details notes show for a "call us" button: the label becomes
  `detail("phone")` (the bare number; keep `extra_class="industry-caps"` and
  `style="industry-outline"`), bound to `phone` (text) and `phone_href` (url).
  The "Call %s" string then goes unused and drops out of the .pot. The compact
  footer's copyright line is the default footer's own string and is not bound,
  as the default footer is not.
- **Pin the header's navigation to the Primary menu (recommended, not done
  here).** Every header, the default included, has a navigation block with no
  `ref`, so it renders the most recently published `wp_navigation` post. The
  compact footer no longer creates one (it is a list now), but any menu an
  owner creates anywhere still takes over every header until its navigation
  block is pointed at Primary. Pinning is outside chrome's files (functions.php,
  inc/, build_header). Two ways: (1) filter `block_core_navigation_render_fallback`
  to return `parse_blocks()` of the `wp_navigation` post whose slug is
  `primary` (inc/front-page-setup.php creates it). That fixes the front end
  only: the editor gets its fallback from `WP_Navigation_Fallback::get_fallback()`
  through the REST route, which has a filter for whether to create a menu but
  none for which one it picks, so the editor would still show the newest
  menu. (2) Give the header patterns' navigation block the Primary menu's
  `ref` when the pattern loads (the patterns are PHP; look the menu up by
  slug, and write no `ref` when there is none). Editor and front end then
  agree, and an owner's saved header keeps the ref. It needs care in the
  toolchain: normalize-blocks.mjs swaps PHP for a bare token, which is not
  valid JSON in a number's place. Apply it to `build_header()` and to
  `navigation()` in chrome_parts.py together.
- **Default header (build_header, the details branch), three things the
  variations already do.** (a) Its phone menu is core's white in dark mode
  and in Night Shift; in dark mode the current page's link (lifted `primary`)
  measures 1.51:1 on it. The variations set `"overlayBackgroundColor":"base",
  "overlayTextColor":"contrast"` on their navigation block (12.20:1 in dark
  mode, unchanged 5.38:1 in light); the same two attributes fix the default.
  (b) With a long site name it wraps its links and overflows on phones:
  measured with `logs/chrome/fix/thresh.mjs`, the links wrap at 960px from 35
  characters (up to 1100px at 43), a control sits in the side padding at
  390px from 19 characters, and the page scrolls sideways from 19 characters
  at 360px, 26 at 390px, 35 at 480px and 43 at 599–640px. The variations' rules
  in chrome-parts.css would carry over to `.industry-header`: the brand
  `flex: 0 1 auto; min-width: 0; padding-block: 0.25rem`, the title
  `overflow-wrap: anywhere` (a word longer than the room breaks instead of
  overflowing), the nav group `flex: none` with `max-width: calc(100% -
  14rem)` from 960px, the tighter phone gap and the `large` title below
  390px. (c) Its targets are under 44px (top-bar social icons
  22×22, phone and email 17px tall, menu links 20px, site title 24px, menu
  button 28×28, close button 24×24); the Targets rules in chrome-parts.css
  would carry over too.
- **Default header and footer patterns have no Categories**, so the
  inserter's Headers and Footers categories list only the variations. Adding
  `categories=["header"]` / `["footer"]` to `write()` in build_header() and
  build_footer() (the details branch) fixes it.
- **check-rendered.sh** reads `PAGES` (space-separated), not `INDUSTRY_PATHS`,
  and **`INDUSTRY_PATHS` must not be set in the environment** when it runs:
  contrast-rendered.mjs prefers `INDUSTRY_PATHS` over the per-page
  `INDUSTRY_URL` the script's loop sets, so an exported space-separated value
  turns every contrast run into one bogus URL that still passes (the code
  reviewer's first pass printed "61 text nodes, all at AA" for every page).
  check-rendered.sh is a shared tool, so it is not changed here: an
  `unset INDUSTRY_PATHS` before its palette loop (or `env -u INDUSTRY_PATHS`
  on the contrast line) closes the trap. The test pages were checked with
  `env -u INDUSTRY_PATHS PAGES="<the ten defaults> /chrome-parts-a/ /chrome-parts-b/ /chrome-section-styles/"`.
- **Long site names have no check in `.dev`.** The probes live in the log
  folder: `logs/chrome/fix2/thresh2.mjs` (both variation headers, 25 widths ×
  11 names of 8 to 43 characters: wrapped links or controls, overflow, a
  control off the screen or in the side padding, header height against
  `--industry-header-height`, the title near the row's edge) and
  `logs/chrome/fix/fthresh.mjs` (the compact footer). A `.dev` long-title pass
  (set the title over REST, run overflow-check on the header variations) would
  catch a regression; adding one is a shared-tool change, so it is left to
  the integrator. The default header fails it today (above).
- **WordPress 6.6 runs need a pinned blueprint.** `.dev/blueprint.json` sets
  `preferredVersions.wp` to `"latest"`, which overrides the CLI's `--wp=6.6`:
  the Playground banner says 6.6 but the site runs the latest release (the
  code reviewer's "6.6" served WordPress 7.2, and so did this branch's
  earlier "6.6" runs). A copy of the blueprint with `"wp": "6.6"` gives 6.6.x.
  The integrator's minimum-version runs should use such a copy (or the
  blueprint should read the version from the CLI).
- **The REST block-types listing** (`/wp/v2/block-types/core/group`) does not
  include JSON-registered styles; the editor does
  (`wp.data.select('core/blocks').getBlockStyles('core/group')` lists
  `industry-box`, `industry-section-pale`, `industry-section-dark`,
  `industry-section-brand`). A check that reads REST will not see them.
- **Order in the Design panel** follows the pattern file names, so the
  variations are listed before `industry/header` and `industry/footer`
  (`footer-compact.php` sorts before `footer.php`). Renaming the defaults is not
  an option (slugs are stored by 1.0 sites), and `header-`/`footer-` is this
  branch's required prefix.

## Decisions

- **Design panel, not new template parts.** Patterns with Block Types are what
  WordPress lists for a header or footer; extra `parts/*.html` files would
  appear as separate parts a template must be edited to use. Nothing stored by
  1.0 sites changes: no part, template, slug or class was renamed.
- **The compact footer's menu is a list of links, not a navigation block.** A
  navigation block with links written into it (as the first build had, after
  Twenty Twenty-Five) turns them into a new `wp_navigation` post the first time
  an owner clicks one in the Site Editor; once saved, that post is the newest
  menu and every header's ref-less navigation showed the footer's four links
  instead of the site's six (reproduced by both reviewers on WordPress 7.2 and
  6.6). A navigation block with no links would show the header's six. A
  `core/list` is edited as text, creates nothing, and looks the same in the
  editor as on the page: the same 12px capitals, weight, spacing and 44px
  targets as the menu it replaces (measured: link boxes at the same x and
  width to the pixel at 1440, 390 and 320). It is not a navigation landmark,
  so the header's is the only one on the page; the footer is the contentinfo
  landmark around it. The links take the section style's link colour (Dark
  `overlay`, Brand `on-accent`, Pale `primary`) without the underline, which
  comes back under the pointer and the keyboard.
- **The header variations keep `industry-header`** and add only what differs,
  so the sticky shadow, the navigation's colours and its 959px collapse, and
  the logo mark stay one set of rules. The hero's height is told each header's
  height (`--industry-header-height` on `.wp-site-blocks:has(> header …)`), so
  the hero still fills the screen exactly: measured 70 + 830 and 122 + 778 at
  1440×900.
- **A long site name wraps before anything else gives way.** In both
  variations the brand may shrink (`flex: 0 1 auto; min-width: 0`), so the
  name breaks between words onto a second line, which fits the 70px row (line
  height 1.15), and a word longer than the room left for it (one long word,
  or a compound such as "Schwermaschinenbau") breaks inside the word
  (`overflow-wrap: anywhere`) instead of pushing a control off the screen; a
  word that fits never breaks. The controls never wrap. No top bar: the nav
  group keeps its width and may take at most `100% - 14rem` from 960px; the
  quote button shows from 768px up (beside the six links, and beside the menu
  button from 959px down), except that a menu of seven or more links drops it
  at 960–1199px so the links stay on one row (checked with 7, 8 and 9 links at
  960–1280px during integration), and
  the name gives way to it. Round 1 hid it at 960–1199px too; that took the
  call to action away from every site at tablet-landscape widths and from the
  Site Editor canvas on a 1366 or 1440 laptop with the sidebar open (canvas
  1038 and 1112px), for the sake of names of 31 characters and more, which now
  take a third line at 960–1023px instead (see Open issues). Centred: the logo
  leaves each side at least 15rem (the switch and the quote button), neither
  side goes narrower than what it holds, so a long name wraps instead of
  pushing the tools onto a line of their own. Below 960px both close the gap
  before the menu button to 16px. The brand keeps 4px clear above and below
  the name (`padding-block: 0.25rem`): three lines of an 18px name fill the
  70px row exactly, and a name that needs more grows the row instead of
  touching the photograph. Below 390px the name steps down to the `large`
  size (18px instead of the fluid `x-large`'s 20px): at 360–389px a
  four-word name of 27 characters took three 20px lines, which do not fit
  70px (the design reviewer's 360px screenshot), and now takes two. The
  compact footer's logo may shrink too, with the same `min-width: 0` and
  `overflow-wrap: anywhere`, so on a phone a long name breaks beside the mark
  instead of running off both edges (it did from 26 characters at 320px, 27
  at 375px and 35 at 390px); its row wraps before the logo is squeezed, so
  from 1100px a name of 19 characters or more (13 at exactly 1100px) puts the
  copyright line on a second line under the logo.
- **One reading order for the three headers**: logo, navigation, switch (and
  quote). The centred header's navigation comes before its tools in the
  markup; from 960px CSS `order` draws it on its own line beneath, and below
  960px the menu button sits between the logo and the switch, as in the other
  two. The cost: from 960px the Tab key goes from the logo to the menu (line
  two) and then up to the switch and quote (line one, right).
- **The variations' phone menu takes the page's colours**
  (`overlayBackgroundColor` `base`, `overlayTextColor` `contrast`), so it
  turns dark with the palette and with dark mode. Core's overlay is always
  white, and the current page's lifted `primary` measured 1.51:1 on it in dark
  mode (the default header still has this; see Integration notes).
- **The footers' grounds are section styles**, not background colours, so a
  site owner can switch them in the Styles panel and the colours inside follow.
- **Targets.** Everything pressable in the two headers and the compact footer
  is at least 44×44px: menu links (7px each side, 44px tall, min 44px wide,
  the 1.5rem between labels kept), the compact footer's list links (the same),
  social icons (14px glyph, 44px box, the template's pitch), the site title
  link, the menu button (28px + 8px) and its close button (24px + 10px), the
  quote buttons (45px). In "Footer: with call to action" that holds for the
  strip's two buttons; the default footer beneath it keeps its own (22×22
  social icons, a 40×40 Subscribe button), unchanged from 1.0.
- **Section styles carry no padding and no width** (as Twenty Twenty-Five's);
  see Padding above for what a styled box gets.
- **Inside Dark and Brand, components take `inherit` and `currentColor`**, not a
  slug, so they stay right in every palette, in dark mode and in nesting (a
  Brand column in a Dark row, a Dark group in Brand, a Pale column in Dark:
  checked).
- **Brand buttons turn over** (`on-accent` fill, `accent` label): an `accent`
  button would vanish into an `accent` ground. The counters' disc does the same.
- **A hairline where a footer can meet its own ground.** The compact footer
  off Dark (Pale, Brand or no style) and the call-to-action strip on Pale or
  no style draw a 1px `divider` line along their top edge. About, Projects and
  Contact end on `surface` and Home on `base`, so a Pale footer (the FAQ's
  advice for a dark logo) or an unstyled one would otherwise read as part of
  the section above (measured: same ground on all three pages, in every
  palette and mode). `divider` is the theme's own hairline (separators, the
  centred header's rule): 1.17–1.38:1 against `surface`, the same as the
  separators it already draws there. Dark stays without one, as the default
  footer does; the call-to-action strip on Dark sits on the dark default
  footer, where a pale line would read as a stray rule.
- **The compact footer keeps the default footer's copyright string**
  ("© Industry. All rights reserved. Theme by %s."): one msgid for both, and
  an owner who renames the business edits it in either footer the same way.
  A line without the name would suit a footer that already shows the logo,
  but it would be a second string to translate and to bind once the details
  branch binds the default's; left for that work to decide.

## Verification

On the final state of round 2, in Playground (WordPress latest, 7.2, on
9510; real 6.6.12 on 9610 with a blueprint pinned to 6.6, see Integration
notes). Scripts and logs are in `logs/chrome/fix2/` (round 2), `logs/chrome/fix/`
(round 1) and `logs/chrome/`.

- **Syntax.** `php -l` on the four patterns and functions.php, `py_compile` on
  `.dev/*.py` and `.dev/sections/*.py`, `node --check` on make-test-pages.mjs;
  theme.json and the 16 style files parse. No JavaScript in the theme changed.
- **Patterns.** `build_patterns.py` (35) → `normalize-blocks.mjs` (34
  rewritten, then 0) → `validate-blocks.mjs`: every block in every template,
  part, pattern, page and menu is valid on latest. On real 6.6.12 the four
  chrome patterns validate, but the base patterns do not: core/cover in the
  banners and page patterns is invalid there, and core/post-comments-count
  does not exist before 6.7 (`fix2/wp66/validate.log`, 61 lines, none of them
  chrome's). Round 1's "valid on latest and on 6.6" was wrong: its "6.6"
  Playground ran the latest release (the blueprint trap above).
- **editor-check.** The six header and footer patterns (the four new, the two
  defaults) open clean on latest; the four new open clean on 6.6.12.
- **check-rendered** with `env -u INDUSTRY_PATHS` and `PAGES` = the ten
  defaults + `/chrome-parts-a/`, `/chrome-parts-b/`, `/chrome-section-styles/`
  (`fix2/run-cr.sh`, logs in `fix2/cr/`): 227 runs, 0 failed. Contrast at AA
  on 13 pages × 8 palettes × light and dark, with real per-page counts (190
  text nodes on `/chrome-section-styles/`); all 65 buttons visible in every
  palette and scheme; overflow 52 page-widths clean; alignment 351 measured;
  dead selectors clean.
- **Quote button (defect 1).** Front end: the button shows at every width
  from 768px (`fix2/thresh2-b.txt`, `q` in every cell from 1440 to 768).
  Site Editor with the sidebar open (`fix2/canvas-widths.mjs`, `fix2/se/`):
  canvas 952 / 1038 / 1112 / 1208px at 1280 / 1366 / 1440 / 1536 — the button
  shows in all of them (before: hidden at 1366 and 1440).
- **Footer edge (defect 2).** `fix2/palefooter.mjs` sets the real footer part
  to Footer: compact on Pale, Brand, no style and Dark and measures the
  ground above it on /about/, /projects/, /contact/ and / in all 8 palettes,
  light and dark (`fix2/palefooter.txt`, 304 rows). Wherever the footer shares
  the ground above it (Pale on the three pages, 60 rows; no style on Home, 16)
  it now has a 1px `divider` top edge, at least 1.17:1 against both grounds,
  as the theme's separators on `surface`; 0 rows with the same ground and no
  edge (before: border 0 on all three pages). Screenshots
  `fix2/shots/palefooter/` (Industry and Night Shift, light and dark, 1440 and
  390). The footer part is reset afterwards.
- **Long names** (`fix2/thresh2.mjs`, both variations, 25 widths × 11 names):
  nothing overflows, goes off the screen, wraps the links or the controls or
  sits in the side padding; heights as in Open issues. Before round 2,
  "Electromechanical Contractors" scrolled 8px at 360px and
  "Schwermaschinenbau Brennan GmbH" 19–63px from 390px down. With the site
  title set to each of "Schwermaschinenbau Brennan GmbH" and "Brennan & Sons
  Construction Group", overflow-check on `/chrome-parts-a/` and
  `/chrome-parts-b/` at 17 widths from 1440 to 320: 34 page-widths clean each.
  The compact footer (`fix/fthresh.mjs`, 15 widths × 7 names): nothing past
  the row or the screen. Screenshots of the edge cases: `fix2/shots/ln-*`.
- **Buttons in Dark and Brand** (`fix2/hover.mjs`, every button inside a Dark
  or Brand block on `/chrome-section-styles/`, at rest and hovered, 8 palettes
  × light and dark, 448 states): every hovered Outline button now changes
  (32 of 32 on Dark, 32 of 32 on Brand; before, none did); Dark: Outline
  hovered and the Dark style at rest at least 17.4:1 (label and edge), the
  Dark style hovered 8.68:1; Brand: every state at least 5.1:1. The 28 states
  under 3:1 are all in the Pale column nested in Dark, hovered (the theme's own
  hover; see Open issues). The call-to-action strip's Call button turns over
  under the pointer (`fix2/shots/cta-*`).
- **Editor icons.** In the post editor canvas the centred header's social
  icons are spaced 44px apart as on the page (`fix2/editor/canvas__header-centred.png`;
  before, 16px and packed tight).
- **From round 1, on code this round did not touch.** Footer menu in the
  Site Editor (`fix/se-footer.mjs`, run on latest; the reviewer repeated it on
  real 6.6.12): switching the footer to Footer: compact and editing its links
  creates no `wp_navigation` post and the header keeps its six links. Brand:
  the slider's current dot 8.97:1 on the ground (11.17:1 in dark mode), the
  counters' disc figure 8.97:1; a Pale column in Dark keeps its `primary`
  kicker at 5.13:1; the variations' phone menu in dark mode, current item
  12.20:1.
- **Screenshots** (`logs/chrome/shots/fix2-final/`): both test pages and the
  section-styles page at 1440 and 390, Night Shift and dark mode at 1440, full
  page after walking down it, header, footer and each section; looked at.
- **Strings.** make-pot to `logs/chrome/fix2/check.pot` (not languages/): the
  new description of Header: no top bar is extracted with the "Pattern
  description" context; no other string changed.

## Open issues and defects elsewhere

- **A block's own colour beats a section style** (WordPress's design: preset
  colour classes carry `!important`). Choosing Dark on a section that has a
  Background colour of its own gives Dark's words on the old ground (white
  headings on `surface`, for one). Documented in the FAQ; the editor shows it
  at once.
- **Very long names make the variation headers taller.** Measured with
  `logs/chrome/fix2/thresh2.mjs` (25 widths from 1440 to 320 × 11 names of 8
  to 43 characters; table in `fix2/thresh2-b.txt`). Names up to 29
  characters keep both headers at 70px (122px for Header: centred from 960px)
  at every width from 320px. From 31 characters the name takes a third line
  where its room is narrowest, and the header grows to 78–88px (the hero
  then runs that much past the screen): Header: no top bar at 960–1023px,
  where the quote button now shows beside the six links (43 characters also
  at 1024–1100px; "Northern Industrial Maintenance Ltd" takes four lines,
  112px, at exactly 960px, as no two of its words fit the 190px left); Header:
  centred at exactly 600px (43 characters at 600–700px); both at 390–480px.
  At 320–344px names of 31 to 43 characters take four or five lines (91–111px).
  Nothing overflows, wraps a control or goes off the screen at any width or
  length (round 2 adds the long-word break: before, "Electromechanical
  Contractors" scrolled the page 8px at 360px and "Schwermaschinenbau Brennan
  GmbH" 19–63px from 390px down). A site with a name that long is better
  served by a logo image.
- **Reviewer finding not reproduced: the centred header's height.** The code
  review measured Header: centred at 121px against a 122px
  `--industry-header-height`. On the front end it is 122px at every width
  from 960 (`fix2/hh.mjs`: the logo's 70px line plus the 52px menu line, and
  the hero's bottom edge lands on the window's: 932 − 32px admin bar = 900),
  as in the reviewer's own `review-code-2/longname-1.json` (h 122, varH 122).
  121px is the inserter preview's height in the post editor
  (`fix2/editor.mjs`), where the site logo is a placeholder. Left at 7.625rem.
- **Pale's hovered buttons lose their edge in some palettes** (pre-existing,
  the theme's own hover): a hovered button turns to an `on-accent` fill, which
  is close to `surface` in Steel, Signal, Machine, Copper, Night Shift and
  Graphite and in every palette's dark mode (1.06–1.11:1; the label stays at
  5:1 or more). On a white page the same hover measures the same against
  `base` (white on white in Steel), so it is not Pale's to fix: it belongs to
  the button hover in style.css.
- **The default header's height variable is 2px out below 768px**
  (pre-existing): `--industry-header-height` is 4.5rem (72px) there and the
  header is 70px.
- **The home page skips a heading level** (pre-existing): the hero's h1 is
  followed by the features' h3 cards with no h2 between (`/` and both test
  pages built from Page: home).
- **WordPress's own patterns in the Design panel** (pre-existing). Below
  Industry's designs, the header's and footer's Design lists also show core's
  remote patterns ("Centered footer with social links", "Footer with site
  title and credit line", and others credited "Proudly powered by WordPress").
  `remove_theme_support( 'core-block-patterns' )` in functions.php would stop
  both core's bundled patterns and the remote ones; that changes the whole
  inserter, so it is a product decision, and functions.php is not chrome's.
- **The review film's `brand` wash on Brand.** In Client reviews (light) on the
  Brand style, the film tile's yellow wash is the ground's own colour, so the
  tile's edge disappears into the section (the play button stays readable).
  Left as is: the wash is a preset class with `!important`.
- **Inactive slider dots are faint by design** (pre-existing): on the page
  they are 50% grey, about 1.8:1 on white; on Brand the faint dots measure
  2.18:1 (2.38:1 in dark mode) and the current dot 8.97:1 (11.17:1).
- **Right-to-left pages scroll sideways** (pre-existing, forms): the
  newsletter honeypot `.industry-form__trap` sits at `left: -9999px`, so any
  page with the default footer scrolls 9,609px in an RTL language (measured
  by the code reviewer on /about/ with `dir=rtl`); "Footer: with call to
  action" includes that footer. `inset-inline-start` or a clip would fix it
  (assets/css/forms.css).
- **Night Shift's footer** (pre-existing): the `dark` ground barely stands
  apart from that palette's `base`.
- **The contact section's email address spills at 782–800px** (pre-existing,
  contact pattern; found by the 17-width overflow run): `.industry-contact-item
  strong` is `display: inline-block`, so "hello@yourdomain.com" cannot wrap
  and runs 5–11px past its column on /contact/ (and on any page with that
  section). `overflow-wrap: anywhere` or `max-width: 100%` on it would fix it.
  The same rule is in base b1692c8; no chrome class is on that page.
