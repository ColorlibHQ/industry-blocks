# casestudy: case study and service detail pages

Branch `1.1/casestudy`. Two new page patterns and the eleven sections they are
built from. Every section is in the inserter on its own, under Industry:
sections. Only the theme's own photographs are used; no image was added.

Source: `.dev/sections/casestudy_pages.py` (patterns) and
`.dev/css/casestudy-pages.css` (styles, built into `style.css`). Nothing in
`functions.php` or `inc/` changed, so there is no `require` line to add.

## Changelog (readme.txt, 1.1.0)

* New page pattern "Page: case study". It tells one project from start to finish: a banner with the project's name, the key facts beside a summary, the brief, the work and the result, three result figures, a gallery that opens in a lightbox, the client's words and a call to request a quote. Each of its seven sections can also be inserted on its own.
* New page pattern "Page: service detail". It covers one service (planned maintenance) in depth: an introduction beside a photograph, what the service includes, how a project runs, the sectors served, questions that open to their answers, and a call to book a survey. Its four new sections can also be inserted on their own.
* Nine new icons from Tabler Icons: calendar check, clipboard check, package, gauge, file text, quote, check, plus and minus.

## Credits (readme.txt)

No new photographs. The new icon files are Tabler Icons, which readme.txt
already credits in this form, so nothing needs adding:

    Tabler Icons
    License: MIT, https://github.com/tabler/tabler-icons/blob/main/LICENSE
    Source: https://tabler.io/icons

## New patterns

Grounds follow the theme's rule that neighbouring sections never share a
ground. The footer is `dark`.

| Slug | Title | Ground | Placement |
| --- | --- | --- | --- |
| `case-study-banner` | Case study: photograph banner | photograph (`hero`, dimmed 50 on `dark`, the same as every page banner) | First block of a page set to the **Page without banner** template. It carries the page's h1, so never put it under the default template's banner. |
| `case-study-summary` | Case study: summary and key facts | base (facts panel on surface) | Straight under the banner. |
| `case-study-story` | Case study: brief, work and result | surface | Between two base or dark sections. |
| `case-study-results` | Case study: three result figures | dark | Between light sections. Not next to the footer or another dark band. |
| `case-study-gallery` | Case study: photograph gallery | base | Between surface or dark sections. |
| `case-study-quote` | Case study: client quote | surface | Between base sections, or before a photograph band. |
| `case-study-cta` | Case study: request a quote | photograph (`feedback`, dimmed 70 on `dark`) | Last section before the footer. |
| `page-case-study` | Page: case study | photograph, base, surface, dark, base, surface, photograph, then the dark footer | A new page set to **Page without banner**. |
| `service-detail-intro` | Service detail: introduction beside a photograph | base | First section under the default page banner. |
| `service-detail-included` | Service detail: what's included | dark | Between light sections. Not next to the footer or another dark band. |
| `service-detail-faq` | Service detail: questions and answers | surface | Between base sections. |
| `service-detail-cta` | Service detail: book a survey | photograph (`counters`, dimmed 70 on `dark`) | Last section before the footer. |
| `page-service-detail` | Page: service detail | (page banner) base, dark, surface (`process`), base (`sectors`), surface, photograph, then the dark footer | A new page on the **default** template, whose banner shows the page title as the h1. |

`page-service-detail` stacks the existing `industry/process` and
`industry/sectors` patterns by reference. Neither pattern changed.

## New icons (assets/icons/)

Tabler Icons outline originals, in the repository's one-line form. The six
list icons, the tick and the quote mark use stroke width 1.5, as the theme's
large icons do (`tool.svg`, `building-factory-2.svg`), so the wrench reused
in the list matches its neighbours. Plus and minus keep 2, as the small arrows
do.

* `calendar-check.svg`, `clipboard-check.svg`, `package.svg`, `gauge.svg`,
  `file-text.svg`, `quote.svg`. Each has an `.industry-icon--<name>` rule in
  the fragment, in the same form as the theme's own icon rules.
* `check.svg` is the default marker of the "What's included" list, used when
  an item has no icon class.
* `plus.svg` and `minus.svg` are the open and close marks on the questions.

If a sibling branch adds a file with the same name, both are the same Tabler
icon. They may differ only in stroke width (1.5 here, 2 by Tabler's
default). Keep one file and one `.industry-icon--<name>` rule. A 2-stroke
version only makes that icon a little heavier than the wrench beside it.

## For the integrator

* **The phone number in the two calls to action, after merging `1.1/details`.**
  Both lines print the demo number through `call_line()` in
  `.dev/sections/casestudy_pages.py`, which passes
  `'<a href="tel:+441632960214">+44 1632 960 214</a>'` (from `PHONE_HREF`
  and `PHONE`) as the `tf()` argument. Once `industry_site_detail()` exists,
  make that argument `industry_site_detail( 'phone_link' )`, so the lines
  show the owner's number as the header and contact page will. A binding
  cannot do it, because the number sits inside a sentence. The CSS needs no
  change: `.industry-case-study-cta__call a` and
  `.industry-service-detail-cta__call a` keep any link in those lines on one
  line and left to right.
* **Same icon file names on other branches:** see New icons above.

## Documentation notes

**Case study page.** Add a page and choose "Page: case study" (Patterns,
Industry: pages). In the page settings, set Template to **Page without
banner**. The case study's own banner carries the page heading. If the
template is left on the default, the site hides that template's banner (in
every current browser, through `:has()`), so visitors still see one banner
and one heading; setting the template is still the proper fix.

* The project's name appears twice: in the banner heading and as the last
  breadcrumb. The middle breadcrumb links to `/projects/`.
* The banner uses the same photograph as every page banner. To show the
  project there instead, use the Cover block's Replace button and choose a
  photograph at least 1920px wide; a smaller one looks soft on a large
  screen. The project's own photograph is in the gallery.
* Key facts is a list. Each item is a bold label, a line break
  (Shift+Enter) and the value. Add or remove items freely.
* The gallery images have "Expand on click" switched on, as the projects
  mosaic does. Each caption is a bold title, a line break (Shift+Enter) and
  a short line. Below 782px wide the three photographs stack and turn
  landscape (3:2), whatever shape is set on them.

**Service detail page.** Add a page on the default template and choose
"Page: service detail". The page title appears in the banner.

* Each "What's included" item takes its icon from an Additional CSS class on
  the list item, such as `industry-icon--tool`. Any icon in the theme's set
  works, and an item with no class gets a tick.
* Each question is a Details block. To add one, duplicate a block and edit
  the question and the answer.
* The process steps and sector cards come from the theme's own sections.
  Once inserted they are ordinary blocks on that page, so edit their words
  to suit the service.

## Checking these pages

Build two pages on a Playground running this branch, as a buyer would:

* "Biomass boiler house": insert "Page: case study", template **Page
  without banner**.
* "Planned maintenance": insert "Page: service detail", default template.

A script can do the same through the REST API: fetch
`/wp-json/wp/v2/block-patterns/patterns`, replace every
`<!-- wp:pattern {"slug":"..."} /-->` in `industry/page-case-study` and
`industry/page-service-detail` with that pattern's content (as the inserter
and `inc/front-page-setup.php` do), and POST each result to
`/wp-json/wp/v2/pages`, with `template` set to `page-no-title` for the case
study and left empty for the service page.

Then give the paths to `check-rendered.sh` with `PAGES`, not
`INDUSTRY_PATHS`:

    PAGES="/biomass-boiler-house/ /planned-maintenance/" WP_URL=http://127.0.0.1:<port> bash .dev/check-rendered.sh

If `INDUSTRY_PATHS` is exported, `contrast-rendered.mjs` ignores the
`INDUSTRY_URL` it is given and measures every page on every pass. The run
still passes, but it takes many times longer.

## Found outside this item (not fixed here)

* **Third-party marks in existing photographs** (all shipped in 1.0.x):
  * `sector-3.webp` (Sectors, "Advanced manufacturing") shows a "FALCON 9
    SPRAY BOOTH" sign, rocket stages and a US flag. The page-service-detail
    pattern shows it through `industry/sectors`, as the brief asked.
  * `quote.webp` (the about block's quote panel) shows the KLINGER name cast
    into the valve handwheels.
  * `hero.webp` shows "MSC" on a ship's hull and "TERMINAL BURCHARDKAI" on
    the cranes. Every page banner shows it, and the case study banner now
    does too, with the same crop. Replacing the file under the same name
    would fix them all at once.

  Whether to replace them is for the photo owner to decide.
* **Right-to-left pages scroll about 9,800px sideways** (forms owner,
  `assets/css/forms.css`). The newsletter form's honeypot,
  `p.industry-form__trap`, is moved off screen with a large negative `left`.
  On a page with `dir="rtl"` that overflow can be scrolled to, so every page
  with the footer has a sideways scroll into empty space
  (`document.documentElement.scrollWidth` is 10,863 at 1100px). Hiding it
  with `clip-path`/`clip` and a 1px size, as `.screen-reader-text` does,
  would avoid that.
* **Projects mosaic captions in the editor.** `build_patterns.py` writes
  `<strong>title</strong> text` in `figcaption`, and
  `.industry-project figcaption strong` is `display: block`. RichText keeps
  white space, so in the editor the second line of every caption starts with
  a one-space indent. The front end is fine. The case study gallery no longer
  copies it: it writes `<strong>title</strong><br>text`, and its fragment
  makes that `strong` inline-block (scoped to
  `.industry-case-study-gallery`). The same change would fix the mosaic.
* **The default page banner at 320px** breaks a long title mid-word
  ("Planned" / "maintenanc" / "e"), because the post title's
  `overflow-wrap: anywhere` applies at a 242px measure. It is fine from
  360px up.
* **Small targets the theme already has:** core's lightbox "Enlarge" buttons
  are 20 x 20 and the breadcrumb links 22px tall, in the projects mosaic and
  the default banner alike. The new sections match them.
* **Cover bands on phones.** At 390px wide, the hero, the page banners, the
  counters, the feedback band and the two new call-to-action bands all have
  the cover's own 15px side padding. Every other section has 24px. The new
  bands match the theme's existing covers.
* **Text alignment storage (unverified).** Since 1.0.1 every pattern has been
  normalised on WordPress 7.x, which stores text alignment as
  `style.typography.textAlign`, while style.css says `Requires at least:
  6.6`. Someone should open the patterns in a 6.6 to 6.9 editor to confirm
  they still validate there.
* **The service page reuses `industry/process` and `industry/sectors`
  unchanged**, as the brief asked, so a planned-maintenance page speaks of
  "How a project runs" (survey, design, build, maintain) and "Sectors we
  build for". A buyer edits those words on the page; a maintenance variant of
  either section would be a separate item.
* **Key facts in Safari.** The key facts are a core/list with
  `list-style: none`. WebKit may stop exposing such a list as a list to
  VoiceOver; Chromium's accessibility tree has a list of six items. Core's
  list block cannot store `role="list"`, so this is left as it is.

## Open points

* The case study banner shows `hero.webp`, like every page banner, because
  the project's own photograph (`project-5.webp`, 720 x 760) was enlarged 2x
  at 1440 and 2.7x at 1920 across a full-width banner and looked soft. The
  project's photograph is in the gallery instead, at its own size. Better,
  later: a 1920px-wide crop of the same Pexels original
  (https://www.pexels.com/photo/factory-in-countryside-26855281/, already
  credited for project-5), saved by the photo or perf owner under a new file
  name. The banner then takes it with one argument in `build_case_study()`
  (`"hero"` to the new slug); a bright daytime shot wants `dim=60`.
