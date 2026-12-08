# Trust sections (branch 1.1/trust)

Four new section patterns that answer a buyer's "can we trust them?": who
already uses the firm, what it is certified to, and how safely it works. No
page pattern, page builder, `functions.php` or `readme.txt` was touched; the
placements below are suggestions for whoever composes the 1.1 pages.

## Changelog (readme.txt, = 1.1.0 =)

* New section: Clients: logo strip. Six sample client logos under a one-line title, on the pale ground. Keep as many logos as you like: they sit six to a row (three on a tablet, two on a phone) and a short last row stays centred. Logos you put in their place are drawn in one quiet tone, as the samples are, so the strip suits every palette and dark mode without any changes.
* New sections: Accreditations, as six badges or as four beside an introduction with a button. Each badge is an icon in a ringed seal over text you edit (the standard, what it covers, a line of detail), so no certification body's logo is needed.
* New section: Safety record. A one-line safety commitment over four figures that count up as they come into view, on the accent ground edged with hazard stripes.
* Six more Tabler icons for the badges: certificate, first-aid-kit, leaf, shield-check, users-group and umbrella.

## Credits (readme.txt, == Copyright ==, after "Tabler Icons")

```text
Client logos
The six sample client logos (assets/images/logos/*.svg) and their marks are
the theme's own, under the GPL; the companies are invented. Their lettering
is drawn as outlines from these fonts, all under the SIL Open Font License
1.1, from https://github.com/google/fonts:

* quayholm.svg — Archivo, Copyright 2020 The Archivo Project Authors
* fernmill.svg — Fraunces, Copyright 2018 The Fraunces Project Authors
* voltmere.svg — Exo 2, Copyright 2013 The Exo 2 Project Authors
* draymoor.svg — Barlow Condensed, Copyright 2017 The Barlow Project Authors
* stelhurst.svg — Saira Stencil One, Copyright 2019 The Saira Stencil Project Authors
* kestrail.svg — Overpass, Copyright 2021 The Overpass Project Authors
```

The six new icons are Tabler Icons (MIT), already credited.

## New patterns

| Slug | Title | Ground | Suggested placement |
| --- | --- | --- | --- |
| `industry/clients-logos` | Clients: logo strip | `surface` | page-home, after `feedback` (photograph) and before `latest-posts` (base): reviews, then the names behind them. |
| `industry/accreditations` | Accreditations: six badges | `base` | page-about, last, after `feedback-light` (surface), above the footer (dark). |
| `industry/accreditations-intro` | Accreditations: badges beside an introduction | `surface` | page-services, last, after `feedback` (photograph), above the footer (dark). |
| `industry/safety-record` | Safety record: four figures and a commitment | `accent` | page-about, between `sectors` (base) and `feedback-light` (surface). |

Grounds then alternate on every page they join:

* home: hero (photo), features (base), about-quote (surface), sectors (base), counters (photo), projects (base), feedback (photo), **clients-logos (surface)**, latest-posts (base), footer (dark)
* about: about-quote (surface), features (base), counters (photo), sectors (base), **safety-record (accent)**, feedback-light (surface), **accreditations (base)**, footer (dark)
* services: sectors-all (base), process (surface), feedback (photo), **accreditations-intro (surface)**, footer (dark)

Keep at least one section between `safety-record` and `counters`: both are
rows of ringed figures. The two accreditations patterns are variants of one
section and share the anchor `#accreditations`, as `projects`/`projects-all`
share `#projects`; use one per page. Anchors: `#clients`, `#accreditations`,
`#safety`.

## New icons (assets/icons/, rules in .dev/css/trust-accreditations.css)

`certificate`, `first-aid-kit`, `leaf`, `shield-check`, `users-group`,
`umbrella`: Tabler Icons 3.56.0, outline, copied from the official SVGs in
github.com/tabler/tabler-icons with only the metadata comment (tags,
category) taken out and the whitespace collapsed, as the existing icons are.
Each has a `.industry-icon--<name>` rule.

Merging: `certificate.svg` is byte-identical to the one 1.1/people adds
(checked again for this round), so the two branches merge without a
conflict, and the duplicate `.industry-icon--certificate` rule in the two
fragments is the same declaration. No other branch adds `first-aid-kit`,
`leaf`, `shield-check`, `users-group` or `umbrella`. The safety-scheme badge
uses `shield-check` rather than `clipboard-check` because 1.1/casestudy adds a
`clipboard-check.svg` drawn at stroke-width 1.5, which would conflict with the
official 2 used here.

## functions.php

No change, no require line: the sections are patterns, CSS fragments and
image files only.

## Documentation notes

**Client logos.** Click a logo, choose Replace in the toolbar and upload the
client's logo; then write the client's name as its alternative text, which is
what a screen reader announces. Use each client's ordinary logo, the version
made for a white page, as a PNG on a transparent or pure white (#ffffff)
background, about 64px tall (the strip shows logos 32px tall); an off-white
or grey box around a logo shows as a grey box. WordPress does not accept SVG
uploads unless a plugin allows them; an SVG can still go in with Replace →
Insert from URL. The strip draws every logo in one quiet tone, as it draws the
samples: the dark and coloured parts become the tone and the white parts drop
out, so a logo supplied on a white box loses the box, and letters cut out of a
mark stay cut out. The tone is the opposite of the ground behind it, dark grey
on the pale palettes and light grey on the dark palettes and in dark mode, so
nothing needs changing when the palette or a visitor's scheme changes. Keep
the strip on a neutral ground (base, surface or dark): on a coloured one, such
as accent or primary, owners' logos take the ground's opposite hue
(blue-grey on the yellow) while the samples stay grey. A white (reversed) logo
disappears, as does any part of a logo paler than a very light grey: use the
ordinary version. Link a logo like any image; a linked logo is a 44px target
and comes up to full strength when pointed at or focused.

Any number of logos works, with nothing to set: six to a row from 1100px wide,
three to a row below that and two on a phone, every logo in a cell of the same
width, and a last row that is not full is centred. Newer versions of WordPress
insert a pattern with only its words and images editable, so Replace works
straight away, but to add or remove logos select the section and choose Edit
pattern in its toolbar first. Then duplicate a logo (or add an Image block in
the row) to add one, and delete one to remove it.

**How the logos follow the palette.** Every logo is an ordinary image block
in one wrapping flex row (the group's own layout: wrap, justified centre), and
every rule keys on an image block in that row
(`.industry-clients__logos > .wp-block-image`), not on a class of its own, so
a logo added with the inserter is treated exactly as a duplicated one. Each
cell's basis is a seventh of the row (so six fit with room to spare and never
seven) and it grows to a sixth of the row less the gaps; below 1100px the same
with a quarter and a third, and below 600px a third and a half.
style.css recognises the six samples by their exact file names, hides the
file's own pixels and paints the logo's shape in the palette's `muted` colour
through a mask, which turns light in dark mode. Every other image (an
owner's own logo, or any file that is not one of the six) gets a CSS filter
that turns it grey and cuts it at a pale grey, dark parts to ink and white
parts to nothing, and is then blended with `difference`, which draws the ink
in the opposite of whatever ground is behind it. The editor shows exactly what
the site shows, at the same 32px height. In Windows high-contrast mode the
samples are drawn in the system text colour and owners' logos blend with the
system background. In print the samples keep their tone and owners' logos
print in grey.

Why this and not the alternatives:

* core/image with the samples' mask keyed on the exact file name (chosen): an
  owner replaces a logo with the toolbar's Replace and writes alt text the way
  they would for any image, and each sample file is cached and reused.
* A mask set on the block itself (an extra class per logo): the owner's
  replacement would still be painted over by the sample's shape until they
  found and removed a CSS class.
* Inline SVG in a Custom HTML block: the editor shows Custom HTML as code
  until it is previewed, replacing a logo means editing SVG source, and the
  markup is repeated on every page that uses the strip.
* For owners' logos, plain greyscale (the first version of this branch):
  a dark logo vanished on the dark palettes and in dark mode, where the owner,
  browsing in light mode, would never see it.
* A white silhouette in dark mode only, plus a "Light logos" block style for
  the two dark palettes: CSS cannot tell a dark palette from a light one, the
  owner would have to know to pick the style (and it would show on every group
  block), and a silhouette turns a logo on a white box into a white block and
  fills in the letters cut out of a mark.

**Accreditations.** Every word on a badge is ordinary text: type over the
standard, what it covers and the detail line. To change a badge's icon,
select the seal (an empty paragraph), open Advanced → Additional CSS
class(es) and replace `industry-icon--certificate` with another icon name:
`certificate`, `first-aid-kit`, `leaf`, `shield-check`, `users-group`,
`umbrella`, `tool`, `building-factory-2`, `urgent`, `phone`, `mail` or
`home`. Certification bodies and schemes issue their own marks with their own
rules of use; the badges are text so that a firm can say what it holds
without them. Below 782px the six badges turn on their side, seal beside the
words, and form one centred list; the four beside the introduction sit two to
a row down to 600px and in one column on a phone.

**Safety record.** Type over the figures: they count up from zero as they
come into view, keeping decimals, prefixes and suffixes ("3.2m", "98%",
"4,600"), and show at once for visitors who ask for reduced motion. Choose
figures that grow as the record improves: a rate of injuries counting up from
zero reads as injuries rising. The band is the palette's accent with
everything on it in the `on-accent` colour (the pair every palette keeps
readable, as a button's fill and label are); if you change the band's
background, change the text colours with it. The hazard stripes along its top
and bottom edges are part of the band's own background, so they stay in place
when the band is selected in the editor.

## For the integrator and other branches

* `safety-record` reuses `.industry-counters`, `.industry-counter`,
  `.industry-counter__number` and `.industry-counter__label`, which 1.1/fixes
  owns with the counters builder. A rename there must carry this pattern
  along. Pre-existing and also theirs: the `.industry-counters` 2x2 tablet
  rule loses to core's column stacking between 600 and 781px, so this band
  (like the counters band) is a single column there; re-shoot it after
  merging fixes.
* Pre-existing, not changed here: the counter script sets `aria-label` on a
  `<p>`, which assistive technology ignores; no section anchor (`#clients`,
  `#accreditations`, `#safety` or the existing ones) has a `scroll-margin`
  under the sticky header, which wants one theme-wide rule rather than one
  per section; the features' hexagon icons disappear in forced-colours mode,
  as the accreditation seals did before this round (fixed here with
  `forced-color-adjust: none` and `CanvasText` on the seal's `::before`).
* In dark mode the safety band stays a full accent fill, which a reviewer
  found bright on the dark page. It is left as scheme.css draws it: dark mode
  lifts every accent fill (the buttons' too) and keeps the `on-accent` pair
  at AA in all eight palettes, and a darkened yellow turns olive. Toning it
  down belongs with scheme.css, for every accent fill at once.
* `.dev/editor-check.mjs` checks the `industry-icon--` masks but not image
  sizes. Rounds 2 and 3 compared every logo's box in the editor with the
  site using scripts in the log folder (`verify-editor.mjs`,
  `verify-editor2.mjs`); comparing image boxes in editor-check itself would
  catch the next inline-style surprise.
* Each sample logo is requested twice, once for the image and once in CORS
  mode for the mask (browsers fetch mask images that way): 12 requests for
  the six, whose files come to 16 KB, so about 33 KB if neither copy is
  cached. On a real server the second request is usually an HTTP-cache hit. With the strip on screen at load on an idle
  Playground, WebKit drew all six within about 60 ms of the load event and
  Chromium within about 180 ms (`logs/trust/webkit-first-paint.mjs`); the
  4 to 5 s blank a reviewer saw was a congested Playground. Owners' logos
  are one request each.
* Sample names: no notable company uses any of the six. One, Draymoor,
  matches a small UK holding company (DRAYMOOR LIMITED, in liquidation) on
  Companies House; renaming it is optional.
* The sample logos' generator is outside the repo:
  `logs/trust/fonttool/build-logos-v2.mjs` (opentype.js, the instanced OFL
  fonts beside it). This round it rounds every point on the 0.1-unit grid
  absolutely, where the first version rounded each relative step and let the
  error build up along a contour into small nicks at the glyphs' extremes, and
  Stelhurst's lettering went from 16.5 to 18.5 units of cap height (it read
  smallest in the strip). Files are 1.9 to 4.5 KB.

## Verification (on this branch)

* `python3 .dev/build_patterns.py`, then `node .dev/normalize-blocks.mjs` twice
  (second run: 0 of 35 rewritten), then `node .dev/validate-blocks.mjs`: every
  block in every template, part, pattern, page and menu valid. Only the four
  trust patterns differ from release/1.1.0.
* `PATTERNS=clients-logos,accreditations,accreditations-intro,safety-record
  node .dev/editor-check.mjs`: all four open clean, 10 icons drawn.
* Logo rows measured on the site with 1 to 12 logos at 12 widths from 1440 to
  320px (`logs/trust/rows.mjs`): every row centred to the pixel, one cell
  width per width, every logo 32px tall, no overflow; six to a row from
  1100px, three from 600px, two below.
* Every logo's box measured in the editor (canvas 1320px and 820px wide) and
  on the site (`logs/trust/verify-editor2.mjs`): samples, owners' PNGs (wide,
  square, on a white box), a logo saved with `width:120px;height:auto`, two
  logos added with createBlock as the inserter adds them (one linked) and a
  five-logo strip. Identical in every case, rows centred in the editor too,
  and the row's own toolbar shows the flex controls and an appender.
* Inserted from the inserter (WordPress 7.2), the strip's images are
  contentOnly and the section offers Edit pattern
  (`logs/trust/editor-insert2.mjs`); the notes above say so.
* Owners' logos measured from the rendered pixels against their ground in
  light and dark mode (motion allowed and reduced), Night shift, Graphite,
  Steel, Night shift in dark mode and forced colours: 5.9:1 to 8.6:1
  everywhere (6.49:1 again this round, in the editor). The samples measure
  5.1:1 to 7.5:1 (21:1 in forced colours). In print the samples keep their
  tone and owners' logos print grey.
* A linked logo's link box is 44px tall (161x44 for a 149x32 logo) and its
  figure stays 32px tall, like an unlinked one; keyboard focus draws the ring
  round the padding.
* The safety band in the editor, selected and not: both stripes drawn from
  the band's two background layers, and core's selection outline (::after)
  covers the whole band (`logs/trust/editor-safety2.mjs`).
* Headings at 320 to 768px: no line of one word in the clients title or the
  safety heading; "Employers' and / public liability" balanced.
* Accreditations at 14 widths (`logs/trust/accr-widths.mjs`): below 782px the
  six badges are one list of 34rem badges, centred to the pixel, with 24px
  between every pair; beside the introduction the four sit two to a row from
  1024 down to 600px and, stacked, 28px apart every time; stacked, the
  introduction's longest line is 73 characters (it was 125).
* `.dev/check-rendered.sh`, split into four palette runs and one layout run:
  195 runs, 0 failed. Contrast at AA on 11 pages (one per pattern, three
  placement pages, three owner-logo pages, the inserted-logo page) in all
  eight palettes, light and dark (176 runs); every button visible as one
  (16); overflow clean at 1400/1024/768/390 on those pages plus the 4-, 5-
  and 7-logo pages (56 page-widths); alignment (174 measured on 14 pages);
  dead selectors clean.
* `wp i18n make-pot` (to a scratch file, not committed): 36 new msgids
  against release/1.1.0 and none removed; none contains "--". This round
  changed two: the accreditations blurb and the clients pattern's
  description.
