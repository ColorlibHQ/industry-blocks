# perf: LCP and image weight

Branch `1.1/perf`. Smaller copies of the theme's photographs, chosen per
screen at render time; the photograph that opens each page fetched first (the
theme's or an upload in its place), what shows beside it in the first screen
after it, and everything further down lazy; dark mode's stylesheet printed in
the page instead of fetched. No pattern, template, part, class, slug, palette
or shortcode changed, and no image was renamed: the photographs keep their
names and pixel sizes, and the copies sit beside them.

Source: `.dev/build_images.mjs` (variants, re-encodes, manifest),
`inc/images.php` (everything at render time), `inc/scheme.php` (how
scheme.css loads). No new patterns, icons, strings or CSS.

## Changelog (readme.txt, 1.1.0)

```text
* Faster pages on phones and laptops. The theme's photographs now come in several sizes, and each browser downloads the one that fits the screen: a phone no longer downloads the full desktop photograph. Pages built from the starter content before this update get the smaller sizes too, without any change to them.
* The photograph at the top of each page (the hero or the page banner) is now fetched first, also when it has been replaced with an uploaded photograph, and the photographs further down load as the visitor scrolls to them.
* Five photographs that sit under an overlay were re-compressed (161 KB less, no visible change).
* Dark mode's stylesheet is now part of the page instead of a separate file, so pages start drawing a little sooner.
```

## Credits

None to add. No new photographs or icons; the copies are resized versions of
the photographs already credited in readme.txt.

## Files

| File | What |
| --- | --- |
| `.dev/build_images.mjs` (new) | Writes `<name>-<width>.webp` copies (480, 768, 1200, 1600; only widths at most 85% of the original's), re-encodes five photographs under an overlay in place where that saves more than 15%, and writes `assets/images/manifest.json`. `--check` changes nothing and exits 1 when a photograph has no copies or the manifest is stale. Reports bytes before/after per file. After a re-encode it saves the original and a 100% centre crop of both versions to a temporary folder and prints where, with a reminder to compare them by eye before committing (and how to undo it). |
| `assets/images/*-<width>.webp` (32 new) | The copies. |
| `assets/images/manifest.json` (new) | Width, height, copy widths and sha1 of each of the 18 photographs; read at runtime. |
| `assets/images/{hero,counters,feedback,film,quote}.webp` | Re-encoded in place, same names and pixel sizes. |
| `inc/images.php` (new) | `Industry_Images`: width/height, srcset and sizes for theme photographs in `core/cover` and `core/image`; LCP priority and preload for the photograph that opens the page, whatever it is (theme photograph, upload, fixed background); loading for the photographs below it; the image lightbox's full size. The file docblock carries the sizes rule. |
| `inc/scheme.php` | `industry_scheme_css()`; `industry_scheme_assets()` prints scheme.css inline under the same `industry-scheme` handle. |
| `functions.php` | One require line. |

### functions.php require line

Appended after the `inc/updates.php` line:

```php
require get_template_directory() . '/inc/images.php';
```

`1.1/details` appends three lines at the same place
(`site-details.php`, `site-details-bindings.php`, `schema.php`): keep all four.

## What it does

### Sizes

Rule in full in the docblock of `inc/images.php`. In short: a block's box comes
from its ancestors at render time (full width: 100vw; constrained layout: the
content size 1110px or wide size 1290px less the root padding; a column: its
share from 782px up less its part of the row's gaps, the whole row below, where
columns stack). Gaps are the columns block's own block gap (a spacing preset
from theme.json, a `clamp()` taken at its minimum), at every level: the
sidebar page's two-thirds column and the projects grid inside it both lose
theirs. A cover crops its photograph to fill the box, so the photograph is
drawn at max(box width, box height x aspect ratio); the height comes from the
cover's min height, or a height style.css gives it (`styled_height()`: the
full-window hero, the quote panel, the split hero's photograph), or, when
content sets it, the whole photograph below 782px (where columns stack and a
band of them grows taller than the screen) and "no taller than the screen"
from 782px up (measured between 782 and 1199px wide: the counters band 430 to
580px tall, the reviews band 608 to 704px). The quote panel and the split
hero's photograph keep the whole photograph up to 1200px: the quote form makes
the panel 474 to 520px tall at 231 to 350px wide, and the split hero's words
make its row taller than a short screen. Widths round
up; factors of the screen (vh) are cut to two decimals so a 900px-tall screen
does not tip a 16:9 photograph from the 1600px copy to the 1920px file. Core's
`sizes="auto, …"` is taken back off cropped photographs, where the box width
would ask for too small a copy.

Examples from the starter pages: hero `(max-width: 767px) 1081px, (max-width:
781px) max(854px, calc(177.77vh - 195px)), max(100vw, calc(177.77vh - 195px),
854px)`; page banner `(max-width: 781px) max(100vw, 633px), 100vw`; sector card
`(max-width: 781px) calc(100vw - 48px), (max-width: 1157px) calc(33.34vw -
32px), 354px` (WordPress puts `auto, ` in front on the lazy ones; it was
`calc(33.34vw - 16px), 370px` before the gaps were counted); an upload of
1600x1000 in the banner `(max-width: 781px) max(100vw, 570px), 100vw`.

### LCP

The photograph that opens the page is the LCP image: a cover that is the
page's first section (after the header and wrappers such as `main`, post
content, template parts and patterns), or a photograph inside that section's
`.industry-hero` or `.industry-banner` with no cover around it (the heroes
branch's split hero). Whatever it shows (the theme's photograph, an upload a
site put in its place, in the page or in a template as the Site Editor stores
it, or any other address) it gets `fetchpriority="high"` (never a second: if
something already holds WordPress's high-priority slot it is left there),
loses any `loading="lazy"`, and is preloaded from the head with
`<link rel="preload" as="image" imagesrcset imagesizes fetchpriority="high">`
(no href when there is a srcset, so an old browser does not fetch the full file
too; an image without a srcset is preloaded by its href). An upload first gets
the width, height and srcset WordPress would give it later (core's own
functions, from the attachment id), and on a cover the sizes of the rule above
from the upload's own shape, so the preload and the img ask for the same file.
WordPress gives an image in a template none of this, which is why it has to
happen here: before, a replaced banner got no priority and no preload, and a
theme photograph further down took the slot. A cover with a fixed (parallax)
or repeated background has no img: its file is preloaded by href and the slot
marked as taken, so WordPress marks nothing below it high.

What loads next depends on how much of the first screen the opening photograph
fills. After the full-window hero (`industry-hero--fill`, or any cover at least
85vh tall) nothing else shows there, so WordPress's above-the-fold allowance is
spent and every photograph below loads lazily. After a page banner the next
section shows in the first screen, so the banner uses one of WordPress's slots
and the next images load at once as WordPress counts them (two, by default):
the quote panel on `/about/`, the first two sector cards on `/services/`, the
first two project photographs on `/projects/`, the first two blog cards, a
post's featured image, the first search result. Theme photographs in the
template itself, which WordPress gives no loading attributes, are counted here
the same way. Those eager images get `fetchpriority="low"`: at the browser's
default they shared the connection with the banner (Chrome raises the first
few large images to medium priority), and Lighthouse's mobile LCP on `/about/`
and `/services/` went from 3.31 s to 4.36 s; at low priority they still start
at once, ahead of lazy images, which wait for layout, but after the banner
(3.31 s again). A hero that fills the window keeps the browser's own priority
(`fetchpriority="auto"`) even there: put under a banner, it is larger than the
banner on a phone. Every theme photograph after that next section is
`loading="lazy" decoding="async"`, so the counters band on `/about/` (a
265 KB photograph on a phone, two screens down) still waits.

Keyed on classes and position only. A large image in the header cannot take
the slot before the first section is seen: with a 720x500 photograph put in the
header part, WordPress marks it high and the hero loses both the attribute and
its preload; with this branch's hold the header image is plain and the hero
keeps both. (The theme's own logo block draws the logo at 130px, too small for
WordPress to mark.) A page that opens with something else (text, say) keeps
WordPress's own logic, which the new width and height now let it apply: the
first images in the content load at once and the first large one is marked
high.

Checked with `fix1/lcp-check.mjs` (Chromium, CDP: the LCP element, the
priority each request started at, the preload, images fetched twice) on `/`,
`/about/`, `/services/`, `/projects/`, `/contact/`, `/blog/`, a post, a
category, search, 404 and the ten test pages below, at 390x844 @3, 412x823
@1.75 and 1440x900: 60 checks, exactly one `<img fetchpriority="high">` per
page (none where a fixed or repeated background opens it), and it is the LCP
element, fetched once, from the preload, at High priority; on the text-first
page WordPress's own choice, the hero, and no preload. The one exception is
`/perf-hero-under-banner/` on the 412px phone (below). With the uploaded
banner in the `page` template, on `/about/`, `/services/`, `/projects/`,
`/contact/`, `/rv-library/` and `/rv-upload-hero/` at the same three screens:
18 checks, the upload is the LCP element, the only high image and fetched from
the preload, everywhere. Base gave `fetchpriority="high"` to the first blog
card (`post-rotor.jpg`) at the bottom of the home page, because the theme
photographs had no dimensions for WordPress to judge; before this round, the
branch gave it to `quote.webp` on `/about/` (and the first sector or project
photograph on `/services/` and `/projects/`) once a site had replaced the
banner's photograph.

### Lightbox

The image block's lightbox reads the enlargement size from the image when
there is no attachment, and with a srcset that is the copy on the page. The
real width and height go to the lightbox (the interactivity state current
WordPress keeps it in, or the `data-wp-context` WordPress 6.6 uses), so the
enlarged photograph is the same size as before (1361x689 at 1440, 1501x760 at
1920, 413x209 at 412; base identical).

### scheme.css

Printed inline (`<style id="industry-scheme-inline-css">`, 1,753 bytes:
comments and spare whitespace stripped at runtime from the 3,889-byte file)
instead of a render-blocking `<link>`, still after style.css and still under
the `industry-scheme` handle, so `wp_dequeue_style( 'industry-scheme' )` still
removes it. Only when dark mode is on, as before. `assets/css/scheme.css` stays
the source (`build_theme.py` audits the palette from it, `photo-ground.mjs`
reads it). Core's `path` inlining was not used: it shares WordPress's 40 KB
inline budget with the block stylesheets, which already take about 35 KB of it,
and could push one of them out to a file.

## Measurements

All against two Playgrounds (WordPress 7.2, PHP 8.3) on the official blueprint
without `--login` (a logged-in visitor gets the admin bar): base `release/1.1.0`
on 9602 (BEFORE) and this branch on 9502 (AFTER).

### Lighthouse 13.4.1, mobile (default throttling), 3 interleaved runs, medians

| Page | Performance | LCP | FCP | Total bytes | Image bytes (requests) | Image-delivery savings (est.) |
| --- | --- | --- | --- | --- | --- | --- |
| `/` before | 74 | 6.09 s | 2.70 s | 2,010 KiB | 1,662 KiB (25) | 1,187 KiB |
| `/` after | **81** | **4.35 s** | 2.55 s | **820 KiB** | 469 KiB (16) | 311 KiB |
| `/about/` before | 79 | 4.83 s | 2.55 s | 1,196 KiB | 888 KiB (17) | 685 KiB |
| `/about/` after | **89** | **3.31 s** | 2.40 s | **829 KiB** | 520 KiB (14) | 370 KiB |
| `/services/` before | 76 | 5.71 s | 2.40 s | 1,050 KiB | 746 KiB (15) | 496 KiB |
| `/services/` after | **89** | **3.31 s** | 2.40 s | **743 KiB** | 438 KiB (13) | 336 KiB |

Summarised with the reviewers' `lh_summary.py` (its savings column adds up
every image's estimated waste, so it reads higher than the insight's headline
figure). Per run: before `/` 72/74/74, after 81/81/81; before `/about/`
79/84/79, after 89/89/89; before `/services/` 76/77/76, after 89/89/89. TBT 0
and CLS at most 0.006 everywhere, before and after. Base moves by several
points between sets (an earlier set gave it 72, 77 and 85 on the same pages);
the branch gives the same figure in every run. The Playground answers every
page in about 2.2 s, which sets the floor under FCP and LCP; bytes and request
counts are exact and the same in every run.

Before the images under a banner went to low priority, the same set gave
`/about/` 82 and `/services/` 82, LCP 4.36 s on both: the quote panel and the
first two sector cards, eager at the browser's default priority, shared the
connection with the banner, and Lighthouse counts medium-priority images
against the LCP. With everything below the banner lazy instead (one run
each), 89 and 3.31 s, as now.

LCP element, after, all three pages: the hero (home) or banner photograph, with
`fetchpriority="high"`, the only element carrying it, fetched from the preload
in the head at High priority (`hero.webp`, 91 KiB, on the home page: the
full-window hero is 608px tall on a phone, so it needs a 1081px-wide crop;
`hero-1200.webp`, 41.4 KiB, for the banners). Before: the same element with
neither the attribute nor a preload, so the browser started it at an image's
default low priority and raised it only once layout put it in view (118 KiB
`hero.webp` on all three pages).

What Lighthouse still estimates as image savings after: sector cards on its
1.75x phone (637 device px from a 720px original, no copy in between), the
quote panel's 800px original (637 device px needed, the only copy is 480), its
bytes-per-pixel heuristic on `counters.webp` (a content-height band on a
phone genuinely needs it at full width), and the hero and banner crops, which
it measures against the box rather than the cropped photograph.

#### With uploaded photographs (the defect's case)

`fix1/rv-upload.mjs template` on both Playgrounds: the `page` template
customised with a 1600x1000 JPEG from the media library in its banner, as the
Site Editor stores it, plus `/rv-upload-hero/` (the home hero's photograph
replaced by the same upload). Same runs and medians as above.

| Page | Performance | LCP | Total bytes | Image bytes (requests) | Opening photograph |
| --- | --- | --- | --- | --- | --- |
| `/about/` before | 82 | 4.23 s | 1,159 KiB | 851 KiB (17) | `rv-upload-768x480.jpg`, 81 KiB, no attribute, no preload |
| `/about/` after | 81 | 4.51 s | **914 KiB** | 605 KiB (14) | `rv-upload-1024x640.jpg`, 127 KiB, high, preloaded |
| `/services/` before | 82 | 4.21 s | 1,013 KiB | 709 KiB (15) | as `/about/` |
| `/services/` after | 80 | 4.73 s | **829 KiB** | 524 KiB (13) | as `/about/` |
| `/projects/` before | 74 | 6.61 s | 1,472 KiB | 1,143 KiB (16) | as `/about/` |
| `/projects/` after | **79** | **4.96 s** | **1,169 KiB** | 839 KiB (15) | as `/about/` |
| `/rv-upload-hero/` before | 80 | 4.51 s | 1,088 KiB | 770 KiB (11) | `rv-upload-768x480.jpg`, 81 KiB, high (WordPress's, in the content), no preload |
| `/rv-upload-hero/` after | 76 | 5.56 s | **1,013 KiB** | 695 KiB (11) | `rv-upload.jpg`, 252 KiB, high, preloaded |

Per run: `/about/` 83/82/81 before, 81/81/81 after; `/services/` 84/82/82,
80/80/80; `/projects/` 74/73/76, 77/79/79; `/rv-upload-hero/` 80/83/80,
76/76/76. In every after run the uploaded photograph is the LCP element and
the only `fetchpriority="high"` image, fetched from the preload at High
priority; nothing below it is high (the quote panel, sector cards and project
photographs under the banner load at once, at low priority).

Where after is slower, it is because it fetches a larger file: the crop-aware
sizes ask for the pixels the banner and hero draw, where WordPress's own sizes
(`100vw`) take the box's width and so a file too small for a cover that crops.
The upload the browser picked against the device pixels the crop is drawn at
(`fix1/upload-fit.mjs`, Chromium):

| Screen | Page | Before | After |
| --- | --- | --- | --- |
| 412x823 @1.75 (Lighthouse's phone) | `/about/` banner | 768px of 997 (77%) | 1024px (103%) |
| 412x823 @1.75 | `/rv-upload-hero/` | 768px of 1702 (45%) | 1600px, the largest (94%) |
| 390x844 @3 | `/about/` banner | 1536px of 1709 (90%) | 1600px (94%) |
| 390x844 @3 | `/rv-upload-hero/` | 1536px of 2918 (53%) | 1600px (55%) |
| 1440x900 @1 | both | 1536px of 1440 | 1536px of 1440 |

With the upload's sizes left as WordPress writes them (so the same 768px file
as base; one run each, then put back), after gave `/about/` 85, LCP 3.91 s,
and `/rv-upload-hero/` 82, LCP 4.37 s: above base on both. The priority and
the preload are a gain; the sharper photograph costs 46 KiB on the banner and
171 KiB on the full-window hero, the same trade the theme's own hero makes
(it needs the 1920px file on most phones). A site that uploads a WebP or a
more compressed JPEG pays less.

### Photographs (`node .dev/build_images.mjs`)

| File | Size | Before KB | After KB | Copies (width: KB) |
| --- | --- | --- | --- | --- |
| `counters.webp` | 1920x1080 | 313.3 | 264.6 (-15.5%) | 480: 22.8, 768: 48.9, 1200: 99.9, 1600: 150.4 |
| `feedback.webp` | 1920x1280 | 176.2 | 125.7 (-28.7%) | 480: 20.4, 768: 37.7, 1200: 66.8, 1600: 88.7 |
| `film.webp` | 1110x700 | 54.9 | 45.2 (-17.7%) | 480: 13.7, 768: 25.8 |
| `hero.webp` | 1920x1080 | 117.9 | 91.2 (-22.6%) | 480: 9.9, 768: 20.6, 1200: 41.4, 1600: 59.1 |
| `project-1.webp` | 1500x760 | 233.0 | 233.0 | 480: 31.6, 768: 70.5, 1200: 137.3 |
| `project-2.webp` | 720x760 | 32.0 | 32.0 | 480: 17.3 |
| `project-3.webp` | 1110x760 | 143.8 | 143.8 | 480: 40.2, 768: 76.8 |
| `project-4.webp` | 1110x760 | 44.8 | 44.8 | 480: 15.5, 768: 27.2 |
| `project-5.webp` | 720x760 | 59.9 | 59.9 | 480: 27.3 |
| `project-6.webp` | 720x760 | 88.5 | 88.5 | 480: 41.8 |
| `project-7.webp` | 720x760 | 87.6 | 87.6 | 480: 39.6 |
| `quote.webp` | 800x1100 | 162.4 | 137.1 (-15.6%) | 480: 50.0 |
| `sector-1.webp` | 720x500 | 70.9 | 70.9 | 480: 33.8 |
| `sector-2.webp` | 720x500 | 83.3 | 83.3 | 480: 38.5 |
| `sector-3.webp` | 720x500 | 78.9 | 78.9 | 480: 38.0 |
| `sector-4.webp` | 720x500 | 77.9 | 77.9 | 480: 35.2 |
| `sector-5.webp` | 720x500 | 28.3 | 28.3 | 480: 13.6 |
| `sector-6.webp` | 720x500 | 53.7 | 53.7 | 480: 26.9 |

Originals 1,907.2 KB -> 1,746.2 KB (-161 KB). Copies 1,467.4 KB. Re-encoded:
only the five photographs under a dim overlay of 40% or more, at WebP 75,
compared with the originals as 100% crops before they were listed; the sector
and project photographs are not overlaid and stay byte-identical (at 75 only
project-2 and project-4 saved over 15%, and project-4 lost the glints on its
dark steel).

### Zip (`bash .dev/build-zip.sh`)

2,488,254 -> 3,845,678 bytes (+1,357,424, +55%; 2.4 MB -> 3.7 MB), unpacked
2.9 MB -> 4.3 MB. The copies are the whole increase.

### Render-blocking requests

Before: five stylesheets (style.css 41.6 KB, core navigation 21.2 KB, core
cover 20.2 KB, forms.css 12.0 KB, scheme.css 4.0 KB). After: four; scheme.css
is in the page. One request of 4 KB is too little to show in FCP behind the
Playground's 2.2 s server time (medians 2.26 to 2.70 s before, 2.40 to 2.55 s
after, in both directions); it counts on a real host, where the server answers
in a fraction of that. Lighthouse also lists the footer `scheme-toggle.js` as
blocking in some runs, before and after alike.

### Screenshots (1440 and 390, home and about, before vs after)

Full-page captures after scrolling the page through as a visitor would and
waiting for every image: every one of 385/340/274/229 element boxes in the same
place, page heights identical (6390, 9698, 3987, 6518). Pixels differing by more
than 32 of 255: home 0.039% (1440) and 0.111% (390), about 0.021% and 0.041%,
all inside the photographs (a smaller copy resampled to the same box, the
re-encodes); mean difference 0.7 to 1.2 of 255. Two captures of base differ by
0 pixels, so the capture itself adds no noise. Side by side, at 100%, the
photographs cannot be told apart. The same four captures in dark mode (the
visitor's stored choice, so the inline stylesheet does the work) and in the
Night shift palette give the same figures: dark mode draws identically from the
inline rules.

### Starter pages, no migration

For every starter page (home, about, services, projects, contact, blog), the
content stored at activation is byte-identical on base and this branch (the
site address aside), and every theme `<img>` in it is bare (`src`, `alt`,
`class` only: 12 on home, 6 about, 8 services, 9 projects). Rendered by base:
none of them has width, height, srcset or sizes. Rendered by this branch: every
one has all four (plus the template's banner on each inner page). So a site
that activated 1.0.x gets the copies the moment it updates.

### Copy chosen vs pixels needed

`fix1/rv-fit.mjs` (the reviewers' check): every theme photograph, the copy the
browser picked against max(box width, box height x aspect) x device pixel
ratio, after scrolling (a copy within 2% or the original counts as enough),
and every lazy image in the first screen before scrolling:

- Chromium, 17 pages (the seven standard pages with photographs and the ten
  test pages) at 390x844 @3, 412x823 @1.75, 768x1024 @2, 800x600, 1024x600,
  1024x768, 1180x820 @2, 1280x800, 1440x900, 1440x900 @2 and 1920x1080: 990
  checks, 0 under-served. 18 copies are more than 1.6 times what is drawn:
  the quote panel's 800px original from 800 to 1199px wide, where the panel
  keeps the whole photograph because its form sets its height (the 480px copy
  covers the heights measured, 474 to 520px); the split hero's original (see
  open issues); and the sidebar page's later cards and reviews band, which
  take a larger copy the browser already holds from an earlier page in the
  same run (loaded on its own, the page takes the 480px copies). Lazy images
  in the first screen: 16, every one the third card of a sector row (see
  open issues). The reviewers counted 27 on their pages and screens before
  this round; the same run now finds 3.
- WebKit, 8 pages at 390x844 @3, 1024x768 and 1440x900 @2: 171 checks, 0
  under-served; 3 lazy in the first screen, the same third card.
- Firefox 161 (`fix1/ff-fit.mjs`), 5 pages at 390x844 @3 and 1440x900: 92
  checks, 0 under-served; the LCP element is the claimed image, the only high
  one and preloaded, on all ten; 1 lazy in the first screen, the third card.
- Column gaps: the sidebar page's first project photograph now asks for 460px
  at 1440 (drawn 419px; it asked for 494); sector cards ask for 354px from
  1158px up, exactly (1110 - 2 x 24) / 3.
- Content-height covers between 782 and 1199px wide: a 1024x768 screen gets
  `counters-1600.webp` (150 KB) for the counters band instead of the 265 KB
  original, 800x600 and 1024x600 the 1200px copy (100 KB); the reviews band
  the 1200px copy. A 1440x900 screen gets `counters-1600.webp`, as before.
- The heroes branch's split hero (its markup, and its CSS in a Custom HTML
  block at the end of the page): a 412@1.75 phone gets the 1200px copy
  (137 KB) instead of the 233 KB original; 1440x900 still the original (see
  open issues).

Test pages (`make-test-pages.mjs` in the perf log directory, and
`split/make-split-page.mjs` there for the split hero):

- `/perf-cover-first/` (Page without banner): counters, sectors. The counters
  cover opens the page and is the LCP.
- `/perf-text-first/` (Page without banner): features, hero, projects. No
  photograph opens the page, so WordPress's own logic applies: the hero (first
  content image) is high, the next two eager, the rest lazy.
- `/perf-hero-under-banner/` (Page): the template's banner, then a hero. The
  banner is claimed (high, preloaded); the hero is in the next section, so it
  loads at once, at the browser's own priority (`fetchpriority="auto"`). On a
  phone the hero fills more of the first screen than the banner and the
  browser reports it as the LCP element (on a 1440x900 screen too, when the
  banner is an upload); it is eager and raised to high once in view, so it is
  not held back, only not first. No starter page puts a hero under a banner.
- `/perf-sidebar-projects/` (Page with sidebar): projects and feedback in the
  two-thirds column (the projects' sizes follow the narrower column).
- `/perf-hero-split/` (Page without banner): the heroes branch's split hero,
  projects. The split photograph is the LCP.
- `/perf-parallax/` (Page without banner): the hero with a fixed background,
  then sectors and projects. Its file is preloaded; nothing is high.
- `/perf-repeated/` (Page without banner): the counters band with a repeated
  background, then sectors. Its file is preloaded; the first two sector cards
  load at once.
- `/perf-split-upload/` (Page without banner): the split hero with its
  photograph replaced by an upload, then projects.

Uploads (`fix1/rv-upload.mjs`, with a 1600x1000 JPEG uploaded to the media
library):

- `/rv-upload-hero/` (Page without banner): the hero with its photograph
  replaced by the upload, then sectors and projects.
- `/rv-library/` (Page): text, a cover and two image blocks (one cropped) with
  the upload, sectors.
- `rv-upload.mjs template` customises the `page` template as the Site Editor
  stores it, with the upload in its banner, so `/about/`, `/services/`,
  `/projects/` and `/contact/` open with an uploaded banner
  (`rv-upload.mjs untemplate` removes it).

### WordPress 6.6 and PHP 7.4

The branch on WordPress 6.6 with PHP 7.4.33 (the theme's minimums), and on
7.2 with PHP 8.3, `WP_DEBUG` on: no PHP message from any theme file on the ten
standard pages and the ten test pages, nor on the inner pages with the
uploaded banner in the `page` template (a must-use plugin collected every
message from a theme file). On 6.6 every theme photograph has its srcset, one
image is high and preloaded per page (the fixed and repeated backgrounds
preloaded by href, nothing high), the uploaded banner is claimed with its
srcset preload, the images under a banner carry `fetchpriority="low"`, and the
lightbox's `data-wp-context` carries the photograph's real size (the enlarged
project photograph reaches 1500x758 at 1920, as before).

## Verification (final branch state)

Re-run after the review fixes, on the official blueprint with `--login`.

1. `php -l` on every PHP file (41); `py_compile` on `.dev/*.py` and
   `.dev/sections/*.py`; `node --check .dev/build_images.mjs`; `manifest.json`,
   `theme.json`, `styles/**/*.json` and `.dev/blueprint.json` parse.
   `node .dev/build_images.mjs --check`: all copies and the manifest current.
   `make-pot` into the log directory: the same 286 strings as base (no string
   added or removed); its two translator-comment warnings are base's.
2. `build_patterns.py` (31 patterns), `normalize-blocks.mjs` twice (second
   pass: 0 of 31 rewritten), `validate-blocks.mjs`: every block in every
   template, part, pattern, page and menu is valid. `patterns/` unchanged
   (`git status` clean after the three).
3. `editor-check.mjs`: all 31 patterns open clean.
4. `check-rendered.sh` with `PAGES` = the ten standard pages and the four test
   pages, as two palette halves with `SKIP_LAYOUT=1` and one `ONLY_LAYOUT=1`:
   243 runs, 0 failed (contrast in all eight palettes, light and dark; buttons;
   overflow, 56 clean page-widths; alignment, 212 measured; dead selectors).
   Nothing failed, so nothing needed proving on base.
5. No new patterns. Before/after captures of home and about at 1440 and 390,
   kept outside the repository (results above): after the review fixes the
   same figures as before them, every box in place and the same pixel
   differences, all inside photographs. Dark mode and Night shift were
   captured in the first round; nothing in this round touches colour.

## For the integrator

1. **After merging `1.1/people`, run `node .dev/build_images.mjs`** and commit
   what it writes. People adds `team-1..4.webp` (600x750) and
   `team-apprentice.webp` (800x1000): each gets a 480px copy and a manifest
   entry. A photograph without a manifest entry is simply left as it was (no
   width, height or srcset), so forgetting costs the gain, not the layout.
   `node .dev/build_images.mjs --check` exits 1 while anything is missing.
   Subfolders (trust's `logos/`) are skipped. Run it again after any branch
   adds or replaces a photograph in `assets/images/`.
2. **heroes**: covered without changes. `industry-hero--fill` (Hero: with quote
   form) and the slim banner's `minHeight: 260` are read as for the existing
   hero and banner; the split hero's photograph (`industry-hero__photo`, an
   image block in `.industry-hero`) is claimed as the LCP and has its own entry
   in `styled_height()`: 4:3 below 782px, the height of the row from 782px up,
   as `heroes-hero.css` draws it. The row's height comes from its words, so the
   entry asks for the whole photograph below 1200px (`'whole'`) and takes the
   row as tall as the screen above. If that CSS changes the photograph's
   height, or gives the row one, change the entry.
3. A new class in style.css that changes the height of a cover or a cropped
   image (as `industry-hero--fill` does) belongs in `styled_height()` too;
   until then the photograph is sized from its block attributes, which can ask
   for too small a copy.
4. `check-rendered.sh` takes its pages from `PAGES` (space-separated). Do not
   export `INDUSTRY_PATHS` around it: `contrast-rendered.mjs` prefers it over
   the per-page `INDUSTRY_URL`, so every per-page run would check every page.
5. Images that WordPress leaves eager just under a page banner get
   `fetchpriority="low"` (`behind_opening()`), whichever branch put them there.
   An image that must arrive with the banner (none does today) should carry
   its own `fetchpriority`, which is left alone.

## Proposals, not done

- **A minified style.css in the zip.** style.css is the largest render-blocking
  file: 42,327 bytes, 9,212 gzipped. Stripping comments and whitespace (the same
  pass as `industry_scheme_css()`) gives 27,872 bytes, 5,032 gzipped (-45%
  gzipped). `build-zip.sh` could write that into the zip's copy, keeping the
  theme header comment WordPress reads; the repository copy stays as it is.
  Worth it for the first visit on a phone; the cost is a shipped style.css
  that people editing the theme can no longer read, so a separate
  `style.min.css` enqueued unless `SCRIPT_DEBUG` is the friendlier form.
- **Core's cover and navigation stylesheets** (20.2 KB and 21.2 KB) stay
  render-blocking files: WordPress inlines block styles smallest first up to
  40,000 bytes (`styles_inline_size_limit`), and about 35 KB of smaller ones fill
  that. Raising the limit would inline them at the price of about 41 KB of
  uncached HTML on every page; not done.
- **`scheme-toggle.js`** is a footer script without `defer`; adding
  `'strategy' => 'defer'` to its `wp_enqueue_script()` would take it off
  Lighthouse's blocking list.

## Decisions

- Copies are WebP like the originals, not AVIF: a srcset cannot fall back by
  format, and `<picture>` would mean changing the markup stored in sites'
  pages. The originals keep their names and pixel sizes because patterns,
  templates and stored pages point at them.
- Everything happens at render time, from the block tree, rather than in the
  patterns: stored 1.0.x pages gain it without a migration, and no pattern,
  starter page or template changes (nothing for the other branches to merge
  around). The stored markup and the editor never change; width, height,
  srcset and sizes are added wherever blocks render (feeds and REST included),
  loading priority only while the front end's block template renders.
- `sizes` is computed per block rather than `100vw` or core's `auto`, because
  covers crop: a full-window hero on a phone is drawn 1081px wide in a 390px
  box. Where content sets a cover's height the rule asks for the whole
  photograph below 782px (1200px for the quote panel and the split hero)
  rather than guess, and from there takes it as no taller than the screen,
  which held for every band measured.
- Only theme photographs (`assets/images/` and in the manifest) get srcset and
  sizes wherever they are. An upload gets them only when it opens the page
  (WordPress's own srcset, from the attachment id; on a cover the crop-aware
  sizes of this rule), because the preload in the head must name the same
  file the img will pick; elsewhere attachment images keep WordPress's own.
  The claim covers whatever photograph opens the page; a page that opens with
  something else is left to WordPress, now with dimensions to decide with.
- One of WordPress's above-the-fold slots for a banner, all of them for a hero
  that fills the window: what shows in the first screen under the photograph
  that opens the page loads at once, nothing else does.
- Re-encodes only under overlays and only above 15%, judged by eye at 100%;
  `build_images.mjs` saves the crops to compare whenever it re-encodes, so a
  replaced photograph is not re-encoded unseen.

## Open issues and notes for other owners

- The third card of a three-card row just under a page banner (`/services/`,
  and the counters-first test page) loads lazily on screens 1024px and wider,
  where the row is in the first screen: WordPress counts two images at once
  after the banner and the third is the first it holds back. The browser still
  fetches it at once, because it is in view; it only starts a little later.
  WordPress's `wp_omit_loading_attr_threshold` filter (3 by default) is the
  knob, and it is site-wide, so left alone.
- The heroes branch's split hero on a 1440x900 screen gets its 1500px original
  where the 1200px copy would cover what is drawn: its row's height is set by
  its words, so the rule takes it as tall as the screen from 782px up (and
  the whole photograph below 1200px). That only ever asks for more, never
  less; a firmer height belongs to whoever owns `heroes-hero.css`, in the
  `industry-hero__photo` entry of `styled_height()`.
- A page title long enough to wrap the banner to more lines than its min height
  holds makes the banner taller than the rule assumes, and its sizes then ask
  for a copy a little too small (the docblock states the limit).
- A fixed background (parallax) cannot have a srcset: its preload fetches the
  file the CSS names, the full photograph, as the browser would anyway.
- The full-window hero needs the 1920px file on most phones (a 608px-tall crop
  of a 16:9 photograph). An art-directed portrait crop would cut that, but
  needs `<picture>` or another photograph.
- The zip grows by 1.3 MB (the copies).
- Firefox: Playwright's Firefox does not start in this environment, so Firefox
  161 (the installed browser) was driven with Puppeteer over WebDriver BiDi
  instead (results above).
- Pre-existing, for whoever owns the photographs: at 100% `quote.webp` shows a
  readable trade name ("KLINGER") on the equipment. Untouched here (the
  re-encode keeps it as legible as before).
