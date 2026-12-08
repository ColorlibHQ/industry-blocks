# Forms: notes for the 1.1 integrator

Branch `1.1/forms`. Everything below is for whoever writes readme.txt,
README.md, CLAUDE.md and the changelog; this branch does not touch them.

## Integration tasks

1. **Place `quote-request` on a page pattern** (none is changed here). Best
   on the services page (after "process") or the projects page (after
   "feedback-light"); see "New pattern" below.
2. **With 1.1/details: the breakdown number.** The section's breakdown line
   is the sentence "Call %s, day or night." with the sample number as its
   argument (`PHONE_HREF` / `PHONE` in `.dev/sections/forms_quote_request.py`),
   so after the merge a site that enters its own number in Business details
   still shows the sample here. Do as details did in the contact section:
   keep a sentence without a number (for example "Breakdown? Call us any
   time, day or night.") and add a paragraph bound to `phone_link`
   (`bind(paragraph(detail("phone_link"), ...), "phone_link")`). Do not pass
   `industry_site_detail( 'phone_link' )` into the sentence: details returns
   '' for a field the owner left empty once any field is filled, which would
   print "Call , day or night." The link rule
   `.industry-quote-request__breakdown a { display: inline-block }` (one
   line unless a whole line cannot hold the number) and the paragraph's
   indent in `.dev/css/forms-quote-request.css` are written for a number
   inside the breakdown paragraph: a separate bound paragraph needs the same
   indent (`padding-inline-start: 2.5rem`) and the same link rule.
3. **With 1.1/chrome:** `.dev/css/chrome-sections.css` makes
   `.industry-field__label` and `.industry-field__required` take the words'
   colour inside the Dark and Brand section styles. Add
   `.industry-field__help` (new on this branch, the line under the link to
   drawings) to that list, or a full form in a Dark section shows muted help
   text on a dark ground.
4. **CLAUDE.md:** the forms row of the file map reads
   `[industry_form type= layout= button=]`; it gains `drawings=`.
5. **readme.txt:** the changelog bullets and the FAQ material below.
6. Regenerate languages/industry.pot (this branch adds 19 msgids).

## Changelog bullets (1.1.0)

* New section pattern, "Quote: full request form" (`quote-request`): the whole quote form with its labels showing, beside a dark card that says what happens after the button (a call within one working day, a site survey, a fixed price) and gives the breakdown phone line. The card sits beside the form from 960px wide and under it below that.
* The quote form can take a link to drawings or a specification. The field is optional. The browser asks for an address starting with http:// or https:// before sending, and the server checks it again: an http or https address with a host, at most 2,048 characters as typed. javascript:, data: and every other scheme are refused with their own message. The link reaches the email and the `industry_form_handlers` filter.
* For developers: a quote submission handed to `industry_form_handlers` now always carries a `drawings` key, also from the compact and stacked forms, where it is ''. A handler that maps every key onto a CRM field gets one more, empty, field.
* New `layout="full"` for `[industry_form]`: labels shown, short answers in pairs, the long fields across both columns, and the link to drawings shown by default. The pairs follow the form's own width, so a full form in a sidebar or a narrow column is one column. New `drawings="yes|no"` attribute to show or hide the link in any layout.
* In dark mode a focused form field takes the amber edge it has in light mode; before, only a faint outline marked it.
* The form stylesheet (assets/css/forms.css) now loads only on pages that draw a form: the theme's own forms, a search or comment form, or a form plugin's. The starter footer carries the newsletter form, so on a site built from the starter content it still loads on every page; it stops loading on pages without a form once the newsletter leaves the footer. The `industry_load_form_styles` filter brings back the old always-on behaviour.
* Every form a 1.0 site has stored renders exactly as before, byte for byte.

## Credits

Nothing new to credit. No new fonts, photographs or third-party code; the
section uses the phone icon the theme already ships (Tabler Icons, already
credited).

## New icons

None. The breakdown line uses the existing `industry-icon--phone`.

## functions.php

No new require line: no new file under inc/.

## New pattern

| Slug | Title | Ground | Where it goes |
| --- | --- | --- | --- |
| `quote-request` | Quote: full request form | base (its "What happens next" card is a `dark` group inside it) | Services page: after "process" (surface), before "feedback" (photograph). Projects page: after "feedback-light" (surface), before the footer. The contact page, above "contact" (surface), also works, but puts two forms on one page with only the map between them; the services and projects slots read more cleanly. Not on a page that already has "about-quote" (the compact quote panel): two quote forms on one page work (ids, labels and the result notice stay apart, tested) but ask the visitor the same thing twice. |

Category: the theme's sections category. Keywords: quote, form, enquiry,
estimate, contact. The page patterns (page-services etc.) are not changed on
this branch; placing it there is the integrator's call.

Layout: the form and the card side by side from 960px (where the header's
navigation opens out); below that the card goes under the form, as
core/columns already puts it under 782px. The breakdown number never breaks
across lines.

Source: `.dev/sections/forms_quote_request.py` and
`.dev/css/forms-quote-request.css` (built into style.css by build_css.py).
The form itself is the shortcode
`[industry_form type="quote" layout="full" drawings="yes" button="Request free quote"]`,
so it survives being expanded into a starter page.

## Documentation notes

For README.md and CLAUDE.md (the forms row in CLAUDE.md's file map reads
`[industry_form type= layout= button=]`; it gains `drawings=`).

### Shortcode attributes

| Attribute | Values | Default |
| --- | --- | --- |
| `type` | `quote`, `contact`, `newsletter` | `quote` |
| `layout` | `compact`, `full`, `split`, `stacked`, `inline` | per type: quote `compact`, contact `split`, newsletter `inline` |
| `button` | any text | per type |
| `drawings` | `yes` or `no` (also true/false, 1/0, on/off) | `yes` for `full`, `no` for every other layout |

The `drawings` default is "no" for the four layouts 1.0 had so that a stored
1.0 shortcode does not change; `drawings="yes"` adds the field to any of them.

### What a handler receives

`industry_form_handlers` gets the submission keyed by field name. A quote
carries `service`, `company`, `name`, `email`, `phone`, `message` and
`drawings`, from every layout. `drawings` is `''` when no link was given or
the form did not show the field (the compact and stacked forms by default);
otherwise it is an http or https address. The 2,048-character limit counts
the address as typed, as the field's `maxlength` does. A space, quote, angle
bracket or backslash in it is then percent-encoded (a space becomes `%20`),
so the value handed on can be longer: at most three times the limit. The
default email adds a line `Link to drawings or a specification: https://…`
when there is one.

### Field definitions

A field definition (`industry_form_fields` filter) may carry, besides
`label`, `type`, `required`, `options`, `autocomplete` and `min`:
`placeholder` (where the label shows), `help` (a line under the control,
named by aria-describedby), `maxlength`, `pattern` with `title` (checked by
the browser before sending; `title` is the message it shows when the pattern
is not met), and for a select `prompt` (the first option where the label
shows; only the full layout uses it, so a stacked form keeps 1.0's markup). A
new field type, `url`, is validated as above. The drawings field's pattern is
`\s*[Hh][Tt][Tt][Pp][Ss]?://.+`: spaces around a pasted link are allowed,
because the server trims them.

### The full layout

A full form keys its ids, its anchor and its result to `quote-full`
(`#industry-form-quote-full`, `?industry-form=sent&industry-form-type=quote-full`)
and posts a hidden `industry_form_layout=full`, so it can share a page with
the compact panel. Every 1.0 layout keeps the bare type.

Its fields are in pairs while the form is at least two 16rem fields and the
gap wide (about 34rem), and in one column under that, wherever it is placed:
the section, a sidebar, a third of a row. The button is full width on a
phone (a viewport up to 599px).

### Result messages

One new result, `link`: "That link does not look right. Paste the whole web
address, starting with https://, or leave the field empty." The browser's
own check catches most refused links first (an address that is not a URL, or
one with another scheme), so the visitor does not lose what they typed.

### The form stylesheet

Drawing a form makes a note; the stylesheet is enqueued at its usual place
in `wp_enqueue_scripts`, so the order of the stylesheets in the head is
unchanged (industry-style, industry-forms, industry-scheme). It is not
enqueued from inside the shortcode: a block theme renders the template
before wp_head(), and an enqueue made then puts style.css ahead of core's
block library and global styles (measured: the header grows by the block
gap and 179 elements change computed style across five pages). A form drawn
after the head (a widget or a plugin's footer output) is enqueued at that
moment and printed with the footer's late styles (wp_footer, priority 20);
one drawn later in wp_footer than that gets the stylesheet printed at once,
just before the form. Noticed: the theme's shortcode, any block or shortcode
whose output contains `<form` (search, comments, Contact Form 7, WPForms,
Gravity Forms, Fluent Forms, Forminator), Ninja Forms' container, and
comment_form(). The editor always loads it (add_editor_style), unchanged. A
child theme that unhooks `industry_enqueue_form_styles` keeps it unhooked,
late forms included.

    add_filter( 'industry_load_form_styles', '__return_true' ); // every page, as 1.0

### Accessibility

The section has one h2 and one h3 and adds no h1. Every control is 50px
tall and the button 45px; focus shows the forms' own outline and a primary
edge on the controls (in dark mode too, at 11:1 against the field) and the
browser's ring on the button and the phone link. The breakdown number is a
link inside a sentence, like the contact section's numbers (WCAG 2.5.8's
inline exception), so it keeps the text's height. The steps are an ordered
list; their numbers (01 to 03) are drawn by CSS from a counter, at the
heading's edge, with the list's own markers turned off. Turning markers off
does not cost an `<ol>` its list role (Safari's heuristic drops it only for
an unordered list), and a screen reader reads the number before each step.
The help line is tied to the link field with aria-describedby. Lines in the
card and the full form's labels use `text-wrap: pretty`, so a title does not
end on one word and a label does not leave its `*` alone on a line.

The new CSS uses logical properties (`padding-inline-start`,
`inset-inline-start`), so the card's numbers and icon move to the right in a
right-to-left language.

## Evidence (scripts and logs in the forms log directory, not in the repo)

* Byte comparison with v1.0.1 (`compare-forms.mjs`, a v1.0.1 Playground beside
  this branch's): 37 pages, two forms each, identical after normalising only
  the site address and the nonce: the home, about and contact starter pages;
  `[industry_form type="quote" layout="compact" button="Request free quote"]`;
  and every type (quote, contact, newsletter, an unknown type) with every
  layout 1.0 accepted plus an unknown one. The result notices (sent, email,
  invalid, expired, failed) are identical too; only the new `link` result
  differs, as it must.
* Submit path (`submit-tests.mjs`, mail captured by pre_wp_mail in a
  Playground mu-plugin): 85 checks pass. Valid full and compact submissions
  (303, notice on the submitted form only, link in the email and in the
  handler data), empty link, two quote forms on one page, 22 refused links
  (javascript: in several disguises, data:, vbscript:, file:, ftp:, no
  scheme, no host, a space in the host, a port that is not a number, CR LF,
  NUL, 2,049 to 100,000 characters), 13 accepted ones (an underscore in a
  bucket host, an IPv4 file server, an internationalised domain, exactly
  2,048 characters, and 1,021 or 2,048 typed characters with spaces, longer
  once encoded), honeypot, bad, missing and array nonces, crafted hidden
  fields and redirects, markup and script in every field. The theme raised
  no PHP notice, warning or deprecation in any test or check.
* The browser's check of the link (`pattern.mjs`, Chromium; WebKit too):
  file:, smb:, ftp:, javascript: and data: links (with or without leading
  spaces) are stopped before sending and the typed message stays; http and
  https links, upper case, IP hosts, underscores, punycode and links with
  spaces around them go through.
* Stylesheet loading (`css-load.mjs`, `editor-css.mjs`): with the starter
  footer every page loads it; with a footer without the newsletter, the
  services, projects and a no-form page do not, and every page with a form
  does, in the head and in the same order; a form drawn after the head
  prints it in the footer; a form drawn at wp_footer priority 100, on a page
  with no other form, gets it printed once, just before the form, and is
  styled; with the stylesheet unhooked by a child theme none of them gets
  it; the editor canvas carries its rules.
* The section across widths (`wrapcheck.mjs`, 25 widths from 320 to 1920):
  the breakdown number is on one line at every width, the card's heading on
  one, no orphaned `*` in a label, no horizontal overflow. The card goes
  under the form from 959px down (782 to 959 had it at 231 to 288px wide).
  With the browser's text size raised to 20, 24 or 32px (`zoomtext.mjs`)
  the number stays inside the card, breaking only where a line cannot hold
  it; a nowrap rule pushed it up to 156px past the card's edge. At the
  default size the card is pixel-identical either way (`cardparity.mjs`).
  Step numbers start at the heading's edge and the step and breakdown words
  at one edge (`markers.mjs`, measured from pixels at 320 to 1440, and in
  WebKit).
* The full layout's columns (`grid.mjs`): two from a 542px form (a 590px
  window), one under it; one column in a third of a row at 782 to 1920; the
  contact and newsletter full forms as before.
* Dark mode focus (`focus-dark.mjs`): a focused field's edge is `primary` in
  light and dark mode (11.26:1 against the field in dark mode; before, the
  divider colour at 1.2:1).
* Pixel comparison with the base branch (`visual-parity.mjs`): the nine
  starter pages (home, about, services, projects, contact, blog, a post,
  search, 404) at 1440 and 390, light and dark: 36 of 36 identical. (The
  search page differs while the test pages exist, as they match "steel";
  with them removed it is identical.)
* `bash .dev/check-rendered.sh` with `PAGES` set to the ten default pages
  and the test pages (the section alone, on the services and contact
  compositions, with the compact panel, compact and stacked with the link,
  a full contact form, and a full form in a third of a row): contrast and
  buttons in all eight palettes, light and dark; overflow at four widths;
  alignment; dead selectors. 307 runs, 0 failed, on the last commit (each
  run made as the script makes it, four at a time, by `cr/unit.sh`, as the
  whole script was being stopped from outside part way through).
* `node .dev/editor-check.mjs`: all 32 patterns open clean, quote-request,
  about-quote, contact and footer among them. In the editor, with a step
  selected and typed into, its number stays beside its title
  (`editor-select.mjs`); typing in and around the breakdown number edits it
  as it did before the link became an inline block (`editor-link.mjs`).
  Headings on the test pages: one h1, no skipped level.

## Open issues (not fixed here)

* **Pre-existing, not changed because 1.0 markup must stay byte-identical:**
  every form's nonce input has `id="industry_form_nonce"` (wp_nonce_field()),
  so any page with two forms, which with the footer newsletter is every page
  with a form, repeats that id. A fix would hand-write the nonce input
  without an id.
* **Pre-existing:** core/shortcode wraps the form in a paragraph, which the
  browser closes before the form and reopens after it: two empty `<p>`
  elements around every theme form. The quote-request section's CSS spaces
  around them.
* **Pre-existing:** the name, company, phone and message fields have no
  server-side length limit (a 200,000-character message is accepted and
  mailed). Only the new link field is capped.
* **Pre-existing:** sanitize_email() turns `"<script>"@example.com` into
  `script@example.com` and the form accepts it; an empty or refused
  `industry_redirect` answers with a relative `?industry-form=…` Location,
  which lands on the page that posted. Both safe, both as 1.0.
* **Pre-existing:** a submission the server refuses comes back with the form
  empty (post, redirect, get, with nothing kept), as every 1.0 result does.
  The drawings field's pattern now stops most refused links in the browser
  first.
* **Pre-existing, for whoever owns scheme.css:** in dark mode the controls
  of a form on a surface section (the contact section) take the surface
  colour, the same as the section, so only their border marks them.
* **Pre-existing:** the theme's other CSS (`.industry-contact-item` and the
  like) uses physical `padding-left` and `left`, though the theme is tagged
  rtl-language-support. This branch's new CSS uses logical properties.
* The breakdown link is an inline block, and CSS allows a line break after
  an inline block even before punctuation: where "Call" and the number fill
  a line to within the comma's width, the comma starts the next line
  (`commacheck.mjs`). In English at the default text size no window width
  does this (the line keeps 21px or more to spare); it goes away when the
  number moves to its own paragraph (integration task 2).
* With the browser's text size raised to 24px, the card beside the form is
  too narrow at some widths (960 to 1100 and 1920 of those measured,
  `zoomwide.mjs`): "Breakdown?" breaks inside the word and the number takes
  two lines, inside the card. Its padding and the 2.5rem indent grow with
  the text; the column does not. Not changed here.
* Two full quote forms on one page would share the `quote-full` ids. That
  needs two quote-request sections on one page.
* The inserter preview and the editor canvas show the form as core's
  Shortcode box, as about-quote and contact already do; inserting the
  pattern opens it in core's content-only "Edit pattern" mode. Core
  behaviour, not a defect.
* `.dev/check-rendered.sh` reads its pages from `PAGES` (space-separated)
  and sets `INDUSTRY_PATHS` itself for the layout checks; an exported
  `INDUSTRY_PATHS` is instead read by contrast-rendered.mjs on every pass
  of its per-page loop, so each pass checks every listed page. The runs for
  this branch used `PAGES`.
* make-pot warns that "Search" has four different translator comments
  (patterns/hidden-404.php); the base branch gives the same warning.
* Playwright's Firefox would not start on this machine, so the browser
  checks ran in Chromium and WebKit only.
