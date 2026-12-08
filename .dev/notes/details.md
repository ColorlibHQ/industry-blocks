# Industry 1.1: business details, Block Bindings and structured data (branch 1.1/details)

## What this adds

- **Settings → General → Business details**: phone number, email address, a
  five-part postal address (street, town or city, county/state/region,
  postcode, country), opening hours, and a "Describe the business to search
  engines" checkbox. One option, `industry_site_details`, registered with
  `register_setting()` on `init`, `show_in_rest` with an object schema
  (`additionalProperties: false`, 200 characters at most per field, the email
  an address or nothing), so it is also at `/wp/v2/settings`. Until any field
  is filled in, the site shows the demo's sample details; from then on only
  what was typed, and an empty field shows nothing.
- **Block bindings source `industry/site-details`**: `register_block_bindings_source()`
  on the server; `registerBlockBindingsSource()` with `getValues` and
  `getFieldsList` in the editor (`assets/js/site-details-editor.js`, plain JS on
  the `wp.*` globals). The header's phone/email paragraph and the contact
  section's address, phone, hours and email are bound to it. The Attributes
  panel (WordPress 6.9+) offers the nine fields that work in any block, each
  previewed in plain words.
- **JSON-LD on the home page**: a schema.org `Organization`, built from the site
  title and tagline, the home URL, the custom logo (or the site icon), the
  details the owner typed in (never the samples), and the social profiles the
  header and footer link to. Skipped when Yoast SEO, Rank Math, All in One SEO,
  SEOPress or The SEO Framework is active.

With the details left at their defaults, the header, footer and contact
section are pixel-identical to release/1.1.0 (see Verification).

## Files

| File | What |
| --- | --- |
| `inc/site-details.php` (new) | The option: defaults, samples, sanitising, REST schema, the Settings → General section, and the PHP API (`industry_site_details()`, `industry_site_detail()`, `industry_site_detail_keys()`). |
| `inc/site-details-bindings.php` (new) | The `industry/site-details` source, the editor script's enqueue with its data, and a `render_block_core/group` filter that leaves out a contact item with nothing left to show. |
| `inc/schema.php` (new) | The Organization JSON-LD, the SEO-plugin skip, the filters. |
| `assets/js/site-details-editor.js` (new) | Editor side of the source, and a "Business details" note in a bound block's settings. |
| `.dev/detailslib.py` (new) | Python helpers for bound blocks: `detail()`, `detail_url()`, `bind()`, `named()`. |
| `.dev/css/details-contact.css` (new) | Draws the contact section's new two-paragraph details as 1.0's one paragraph was (the detail line inline-block, as the `<strong>` was), and hides a detail line left empty along with its icon. |
| `.dev/build_patterns.py` | `build_header` and `build_contact` use bound blocks; one import line added under the sectionlib import. `build_footer` unchanged (see Decisions). |
| `patterns/header.php`, `patterns/contact.php` | Regenerated and normalised. No other pattern changed. |
| `functions.php` | Three require lines (below). |
| `style.css` | Only the generated fragments block (build_css.py). |

### functions.php require lines added

```php
require get_template_directory() . '/inc/site-details.php';
require get_template_directory() . '/inc/site-details-bindings.php';
require get_template_directory() . '/inc/schema.php';
```

They go after `inc/updates.php`. The other two call functions from
`site-details.php`, but only once hooks run, after every file has loaded, so
the order is for the reader; keep `site-details.php` first anyway.

## Patterns

No new patterns. Two existing ones change markup, not looks:

| Slug | Title | Ground | Change |
| --- | --- | --- | --- |
| `industry/header` | Header | base (top bar charcoal) | The top bar's `industry-topbar__contacts` paragraph is bound to `contact_links`, and named "Phone and email" in List View. Same single paragraph, same classes, same two links. |
| `industry/contact` | Contact: map, details and form | surface | Each of the three details is now a group (`industry-contact-item industry-icon--…`, named Address / Phone / Email) holding two paragraphs: the detail (`industry-details-value`, bound) and a line about it (bound to `address_line2` / `hours`, or the breakdown line, which stays text). Every paragraph is named too ("Address, first line", "Opening hours", "Breakdown note"…), so the list WordPress 7.x shows for a content-only pattern reads. Where it belongs: unchanged (Page: contact). |

## Changelog bullets (user-facing)

- New: Settings → General → Business details. Type your phone number, email address, address and opening hours once and the header and the contact section show them. Until you fill in any of them, the theme's sample details stay in place; once you have, only your details are shown, and a field you leave empty shows nothing (no sample phone number on a business that has none).
- New: the header's phone number and email address, and the contact section's address, phone, hours and email, are connected to Business details (WordPress block bindings), and show your details in the editor too (WordPress 6.7 and later).
- New: in WordPress 6.9 and later, a paragraph, heading or button can be connected to a business detail from its Attributes panel: the phone number or email address (as plain text or as a link), the address (on one line, on two lines, or either line) and the opening hours. Connect a button's link to the phone number or email address and it calls or emails.
- New: the home page describes the business to search engines as structured data (schema.org Organization): name, address, logo, phone, email and social profiles. Only details you have entered are used. It switches itself off when Yoast SEO, Rank Math, All in One SEO, SEOPress or The SEO Framework is active, and the Business details checkbox turns it off.
- Contact pages and customised headers built with Industry 1.0 keep the text they were built with, and you can still edit it in the editor. To have them show your Business details instead, fill in the details first. Then insert the Contact section again and delete the old one, or reset the header in Appearance → Editor. Resetting the header undoes every change you made to it, its social links included, so note them first and add them back afterwards.

## Credits

None. No new icons, photographs, fonts or third-party code.

## Doc notes (readme FAQ material)

= Where do I put my phone number and address? =

Settings → General → Business details. The header's top bar and the contact
section show what you type there. Until you fill in any of the fields, the
theme's sample details are shown; once you have, a field you leave empty shows
nothing, so a business without a public phone number or street address simply
leaves it out. If you give more than one phone number, put the one to call
first: the phone link dials the first number (an extension or a second number
after it is shown, not dialled).

Contact pages and customised headers built with Industry 1.0 keep the text
they were built with, and you can still edit it in the editor. To have them
show your Business details instead, fill in the details first. Then insert the
Contact section again and delete the old one, or reset the header in
Appearance → Editor. Resetting the header undoes every change you made to it,
its social links included, so note them first and add them back afterwards.
The map in the contact section is changed in the editor (it is not connected
to the address).

= Does the theme add structured data? =

Yes, on the home page: a schema.org Organization with the site title and
tagline, the logo (or site icon), the business details you entered and the
social profiles your header and footer link to (links left at "#" are ignored).
It is left out when Yoast SEO, Rank Math, All in One SEO, SEOPress or The SEO
Framework is active, since they describe the business themselves. Untick
Settings → General → Business details → Search engines to turn it off, or use
`add_filter( 'industry_enable_schema', '__return_false' );`. The
`industry_schema` filter receives the array before it is printed: change the
type, add opening hours in schema.org's format, or return an empty value to
print nothing.

### Hooks added

| Hook | Kind | What |
| --- | --- | --- |
| `industry_site_details` | filter | The details as visitors see them (the samples until the owner gives any detail; composed lines built). Second argument: what was saved. It does not reach the JSON-LD, which is built from what was saved: use `industry_schema` there. |
| `industry_enable_schema` | filter | Whether the home page prints the JSON-LD (default: checkbox on and no SEO plugin active). |
| `industry_schema` | filter | The Organization array before printing; return empty to print nothing. Second argument: what was saved. |

### Keys of `industry/site-details`

| Key | Type | In the Attributes panel | Value with the defaults |
| --- | --- | --- | --- |
| `phone` | text | yes ("Phone number") | +44 1632 960 214 |
| `phone_link` | html | yes ("Phone number, linked") | `<a href="tel:+441632960214">+44 1632 960 214</a>` |
| `phone_href` | url | no (a link bound to "Phone number" gets this) | `tel:+441632960214` |
| `email` | text | yes ("Email address") | `hello@yourdomain.com` |
| `email_link` | html | yes ("Email address, linked") | `<a href="mailto:…">hello@yourdomain.com</a>` |
| `email_href` | url | no (a link bound to "Email address" gets this) | `mailto:hello@yourdomain.com` |
| `contact_links` | html | no (the top bar only) | phone_link then email_link |
| `address` | text | yes ("Address on one line") | Riverside Works, Dock Road, Hull, United Kingdom |
| `address_lines` | html | yes ("Address on two lines") | line 1 `<br>` line 2 |
| `address_line1` | text | yes ("Address, first line") | Riverside Works, Dock Road (without a street: the first part given) |
| `address_line2` | text | yes ("Address, second line") | Hull, United Kingdom (the rest, joined with the locale's list separator) |
| `hours` | text | yes ("Opening hours") | Monday to Friday, 7am to 6pm |

A paragraph or heading takes any key (text keys are escaped, html keys are
finished markup); so do a list item and an image caption where WordPress can
bind them (7.2 can, 6.6 cannot). A link attribute (a button's or navigation
link's `url`, an image's `href`) takes a link address: the `*_href` keys, and
`phone`, `phone_link`, `email` and `email_link`, which give their tel: or
mailto: address (the `href` entry in `industry_site_detail_keys()`). Where a
key cannot go as it is, its plain words stand in: a `*_href` key bound to text
shows the number or address it links to, `phone_link`, `email_link` and
`address_lines` in a button's text (a link already) or an image's alt show
`phone`, `email` and `address`. An unknown key, a key with no link address in a
link attribute, or `contact_links` anywhere but rich text outside a button,
leaves the block's saved value.

The Attributes panel lists the nine "yes" fields for every attribute it can
connect: core lists every field whose type matches, and a paragraph's text and
a button's link are both strings. So each listed field works wherever it lands,
and each preview is plain words: the editor script answers a request without a
block (the panel's previews ask that way) with the plain-text form, so an
address with an apostrophe or an ampersand reads "St John's Wharf, Quay &
Dock", not its HTML. For a button's link the phone and email fields preview
their tel: and mailto: addresses and the others show no preview (choosing one
leaves the link as it was). `contact_links` is not listed: outside the top bar
it runs its two links together. Blocks bound to `phone_href`, `email_href` or
`contact_links` keep working, and the panel names them "Business details".

From PHP: `industry_site_detail( 'phone_link' )` returns the same escaped HTML
the binding prints; `industry_site_detail( 'phone', 'url' )` (or `phone_href`)
the raw tel: URL; `industry_site_detail( 'phone', 'text' )` the raw text
(escape it yourself).

## For the chrome agent: adopting the bound blocks in header/footer variations

In a section module (`.dev/sections/chrome_*.py`), import the helpers; `.dev`
is on `sys.path` when build_patterns.py runs the modules:

```python
from detailslib import bind, detail, detail_url, named
from sectionlib import button, buttons, paragraph, ta

# The top bar's phone and email, exactly as the default header has them
# (keeps the .industry-topbar__contacts CSS and its `a + a` spacing):
contacts = named(bind(paragraph(detail("contact_links"), color="overlay",
                                extra_class="industry-topbar__contacts"), "contact_links"),
                 ta("Phone and email", context="Block name"))

# One detail per paragraph:
phone = bind(paragraph(detail("phone_link")), "phone_link")
address = bind(paragraph(detail("address_lines")), "address_lines")

# A "call us" button: text and link both bound.
call = bind(bind(button(detail("phone"), detail_url("phone_href")), "phone", "text"), "phone_href", "url")

# The contact section's look (icon beside two lines) for a footer column:
#   group(industry-contact-item industry-icon--phone) > p.industry-details-value (bound) + p (bound or text)
# The detail line is inline-block and wraps inside its column (max-width: 100%);
# only inside .industry-contact (the contact section) may it run half the
# column gap past it, as 1.0 did. An empty detail line is hidden with its icon,
# and an item with no text left in it is left out of the page (the group filter
# in inc/site-details-bindings.php works on any industry-contact-item group).
```

`detail(key)` is PHP that prints the value as the bound block's saved text, so
the saved copy is right when a page is built from the pattern, in 6.6's editor
and after a theme switch. `bind()` raises on an unknown key or a non-URL key for
`url`. Run normalize-blocks twice after building, as always.

## Decisions

- **Settings → General, not an Appearance screen.** The details describe the
  business, not the look, and sit beside the site title and tagline that the
  JSON-LD also uses. Core's Settings API on that screen does the capability
  check (`manage_options`), the nonce (`general-options`, checked by options.php)
  and the save; a theme screen would rebuild all three. The section has the id
  `industry-site-details`, which the editor note links to.
- **The samples go as one set.** Until any field is filled in, every detail
  shows the demo's sample; once one is, none does, and a field left empty
  shows nothing. Every sample is a made-up detail, so a mix would put a fake
  phone number (or street) on a real business's site: the top bar's phone and
  email are one block, so an owner without a public phone number could not
  even remove the sample there. (1.1's first cut filled in samples field by
  field; review showed that trap.) The form shows the samples as placeholders,
  not values, so saving General for another reason stores nothing and the
  samples stay translatable. In the contact section an empty detail line is
  hidden, and so is its icon (`:has()`), which would otherwise label the line
  under it as the missing detail. That line stays: opening hours given without
  a phone number still show, and so does the breakdown line without an email
  address (it is the page's text, edited in the editor; it still says "call",
  which an owner without a phone number changes there). An item with no text
  left in it (no address at all) is left out of the page by a
  `render_block_core/group` filter, not hidden by CSS: hidden, it still counted
  in the column's spacing, and with the address missing the details started a
  gap (24px) below the form beside them. The filter only touches items made of
  paragraphs with a bound one among them. In the editor an empty item stays,
  each empty line showing its field's name ("Phone number, linked"), so it can
  be removed there.
- **Two address lines from five fields**: the street, then the rest; without a
  street the first part given leads, so the dark first line is never the empty
  one. Parts are joined with WordPress's list separator
  (`wp_get_list_item_separator()`, ", " in English), not a hard-coded comma.
- **Limits are the same everywhere**: 200 characters a field in the form
  (`maxlength`), the sanitising (cut to 200) and the REST schema (`maxLength`,
  so REST answers 400 instead of cutting silently). A bad email is a notice on
  the form and a 400 from REST (`anyOf`: an email address, or empty); either
  way the saved one stays. A stored value always passes the schema, which
  matters: `/wp/v2/settings` returns null for a setting whose stored value
  fails it.
- **A phone number's link dials the first number in the field, as dialled**
  (`industry_site_details_tel()`). The number runs from the first digit or "+"
  to the first thing that cannot be part of one (a letter, so an extension
  such as "ext. 210" or a second number after "or" is left out; a comma; a
  second "+"). Two numbers with " / " or " - " between them, or a note in
  brackets after one ("(24/7)"), keep only the first, once it is whole: a
  break after fewer than eight digits is inside the number, so
  "0161 - 496 0000" and "+49 33631 / 12345" stay one (eight digits: more than
  a country code and an area code take together, fewer than nearly any whole
  number). "(0)" goes only after a country code ("+44 (0)1482" dials
  +441482); without one it is the number's own 0. No-break and thin spaces and
  any dash count as plain spaces and hyphens (a French number pasted with
  narrow no-break spaces linked to "tel:01" before). More than 15 digits (the
  E.164 maximum) gets no link and no JSON-LD `telephone`, rather than a number
  that reaches nobody. The text shown is what was typed. The JSON-LD
  `telephone` uses the same dialled form. Round 3 fixed this after review:
  "01482 220400 / 07700 900123" had linked to a 22-digit number, and
  "(0)1632 960214" had lost its 0.
- **The samples never reach search engines**: the JSON-LD uses only what was
  typed in.
- **Organization, not GeneralContractor**: the theme serves manufacturers too,
  and Google requires an address for LocalBusiness markup, which a fresh
  install does not have (samples are never published). One filter line
  switches the type (documented in inc/schema.php).
- **No opening hours in the JSON-LD**: the hours field is the sentence
  visitors read ("Monday to Friday, 7am to 6pm"); `openingHours` needs
  `Mo-Fr 07:00-18:00`. Converting free text would be a guess. The
  `industry_schema` filter is the place to add it.
- **Social profiles** are read from the Social Icons blocks in the header and
  footer template parts as the site uses them (customised or the theme's own,
  pattern references followed). Only absolute http(s) links to another host
  count, so the demo's `#` links never appear.
- **The header keeps one paragraph** bound to `contact_links` (both links)
  rather than two paragraphs: same DOM, same CSS, same look, and stored 1.0
  headers and child-theme CSS that target `.industry-topbar__contacts a + a`
  keep working.
- **The contact details became groups of two paragraphs**: a binding replaces a
  block's whole text, and the second line of each detail is a different thing
  (hours under the phone, the breakdown sentence under the email). The new
  fragment draws the first line exactly as the old `<strong>` (inline-block,
  1rem, contrast, 0.2rem under it); the old `.industry-contact-item strong`
  rules stay for stored pages.
- **The detail line is inline-block, with a cap.** An inline-block's width
  ignores `overflow-wrap: break-word`, so 1.0's `<strong>` let the sample email
  run up to 11px past its column between 782 and 815px instead of breaking it
  mid-word (a block paragraph broke it, "hello@yourdomain.co / m", and the
  section grew 27px; review found it). `max-width` keeps the old look and stops
  a long address an owner types: 100% of the column when the columns stack, and
  half the column gap (`--wp--preset--spacing--60`, 20 to 30px) past it beside
  the form, which is more than the sample ever needs (measured in every type
  pairing) and keeps a long address 20px or more clear of the form. A plain
  `overflow-wrap: normal` would have matched too, but lets a long address run
  over the form.
- **The Attributes panel lists nine fields, each working wherever it lands.**
  Core lists every field whose type matches the attribute (all strings), for a
  paragraph's text and a button's link alike, and previews each with
  `getValues()` called without a block (no `clientId`), printing the result as
  plain text. So: (1) a call without a `clientId` gets the plain-text form of
  every field (round 2 sent the escaped HTML, and a saved "St John's Wharf,
  Quay & Dock" previewed as "St John&#039;s Wharf, Quay &amp; Dock"; review
  found it); the canvas always passes its `clientId` and keeps the HTML. (2)
  "Phone number" and "Email address" give a link attribute its tel: or mailto:
  address, so the two "as a link address" fields, which looked exactly like
  them in a paragraph, are no longer listed, and connecting a button's link to
  "Phone number" works instead of doing nothing. (3) The linked forms are
  listed again ("Phone number, linked", "Email address, linked", "Address on
  two lines"): their previews are plain words now, they give a clickable number
  in a paragraph, and an empty bound line in the editor shows its field's name
  rather than "Business details" (core takes the placeholder from this list).
  `contact_links` stays out: outside the top bar it runs its links together.
  Where a key cannot go as it is, its plain words stand in (a link address in
  text, a link in a button's text or an alt), in PHP and in the editor alike.
  The theme's own bound blocks keep their keys.
- **The footer is not bound.** It holds no phone, email, address or hours: its
  columns are the about text with the copyright line, the newsletter and the
  social icons. The only site-specific word is the company name in
  "© Industry. All rights reserved. Theme by Colorlib.", and a binding would
  replace that whole line, credit link included, and make it read-only in the
  editor, where owners edit it most (to add a company number, say). It stays
  text; the footer's social icons feed the JSON-LD.
- **Read-only in the editor**: the source has no `setValues`, so bound blocks
  cannot be typed into. The note in the block's settings says where the
  details are changed and links there (administrators only). On WordPress 6.6,
  where the editor cannot ask the source, the note says the editor shows the
  saved text and the site the details.
- **Values reach the editor as inline data**, not from `/wp/v2/settings`, which
  only administrators can read; an editor or author opening the contact page
  would otherwise see nothing.
- **Stored 1.0.x content is untouched**: no migration, no string replacement
  at render. Old contact pages and customised headers keep their literal text
  and their CSS.
- **The contact map is not connected.** It is a Custom HTML block (an
  OpenStreetMap iframe with a fixed box around the demo's docks), which
  bindings cannot reach, and an address has no coordinates to aim it with. The
  owner changes it in the editor, as in 1.0.
- **The logo goes out as an ImageObject with width and height in pixels**, as
  Yoast SEO writes it, so a reader can see the size without fetching the image
  (Google asks for at least 112 px). schema.org's range for width/height is Distance or
  QuantitativeValue, so a strict validator notes the numbers (see
  Verification); schema.org asks consumers to accept them.

## Defects or traps outside my area (not fixed)

- `.dev/check-rendered.sh` ignores `INDUSTRY_PATHS`: it builds its own list
  from `PAGES` (space-separated) and passes it to the node scripts, and
  contrast-rendered.mjs prefers `INDUSTRY_PATHS` over the per-page
  `INDUSTRY_URL` the loop sets, so exporting `INDUSTRY_PATHS` makes every
  contrast run measure all of them. Use `PAGES="/ /contact/ …"` instead.
- WordPress 7.2 adds `wp-block-paragraph` to every rendered paragraph; nothing
  in the theme depends on it either way.
- `.dev/detailslib.py` is a new shared helper, outside the files this item was
  listed as owning (the brief asked for a documented helper the chrome agent's
  header and footer variations can adopt). Nothing else imports it, so it
  cannot conflict; accept it knowingly.
- **For the integrator, when chrome merges**: the JSON-LD's `sameAs` is read
  from the Social Icons blocks in the template parts named `header` and
  `footer` (inc/schema.php, `industry_schema_profiles()`). If chrome ships
  header or footer variations as parts with other slugs, or puts the social
  links in a navigation block or a synced pattern, add those slugs there.
- Pre-existing and unchanged (pixel identity forbids changing it here): the top
  bar's phone and email links are 17px tall and the contact links 23px, under
  the 44px target, and the top bar hides below 768px, so phones never see the
  header's contact details.
- `.dev/build_patterns.py` still imports `PHONE`, `PHONE_HREF` and `EMAIL` from
  sectionlib, and after this branch nothing in it uses them. I left that shared
  import line alone so other branches' edits to it merge cleanly; drop the three
  names after merging if no other builder uses them (sectionlib keeps them).
- **For the integrator, when chrome merges (colours)**: `.dev/css/chrome-sections.css`
  on 1.1/chrome makes `.industry-contact-item strong` take the words' colour in
  the Dark and Brand section styles. Since 1.1 the first line of each contact
  detail is `p.industry-details-value`, which sets
  `color: var(--wp--preset--color--contrast)` (specificity 0,2,0), so a contact
  section given chrome's Dark style would keep dark text on a dark ground. Add
  `.industry-contact-item .industry-details-value` to that list (its rule is
  0,3,0, so it wins).
- **For the integrator: other branches print the sample details as fixed
  text.** New patterns on chrome (`chrome_parts.py`), content
  (`content_faq.py`, `content_locations.py`), heroes (`heroes_cta.py`),
  casestudy (`casestudy_pages.py`), forms (`forms_quote_request.py`) and people
  (`people_careers.py`, `people_team.py`) write sectionlib's `PHONE`,
  `PHONE_HREF` and `EMAIL` (or the same words) into their markup. After the
  merge, an owner who fills in Business details would still see
  +44 1632 960 214 and hello@yourdomain.com there. Each can switch to bound
  blocks with `.dev/detailslib.py` (see the chrome section above); after that,
  `PHONE`, `PHONE_HREF` and `EMAIL` can come out of the build_patterns.py import
  line. Section modules are told to import helpers from sectionlib only, so
  sectionlib may want to re-export `bind`, `detail`, `detail_url` and `named`
  (sectionlib is not this item's file).
- `.dev/overflow-check.mjs` reads the contact section's long-address allowance as
  overflow: with a 45-character email address typed in
  (enquiries@northernindustrialengineering.co.uk) it reports the detail line
  26 to 30px past its column at 1024 and 1400. That is the half-gap the line may
  run beside the form, as 1.0's `<strong>` did (it stays 20px or more clear of
  the form); check-rendered passes with the samples and ordinary details, and
  would report this with such test values.
- Core behaviour, not the theme's: `POST /wp/v2/settings` with
  `{"industry_site_details": null}` answers 500 (`rest_invalid_stored_value`)
  while the option has never been saved, because core validates
  `get_option( …, false )` against the object schema; once saved, null resets it.
  On WordPress 6.6 the Attributes panel shows a bound block as
  "content: industry/site-details", since 6.6 has no editor-side source to
  name it; the Business details note under it explains.
- On WordPress 6.6 (the theme's minimum, tested on 6.6.12 with PHP 7.4.33) the
  block editor reports "Block validation failed" for the core/cover blocks in
  the hero, banner, film, counters, feedback and quote-panel patterns: they
  were normalised with 7.2's serialiser, whose cover markup 6.6 does not
  produce. Those pattern files are byte-identical to release/1.1.0 (this branch
  changes only header.php and contact.php, which hold no cover block), so it is
  not from this work. The site renders them fine. Review saw the same on
  6.7.12, where debug.log also has a core warning from
  class-wp-rest-autosaves-controller.php:167 (core's own template-part
  autosave request, not the theme).

## Verification

Run against Playground (WordPress 7.2, PHP 8.3) on this branch, with
release/1.1.0 in a second Playground as the baseline. Third round, after the
second review; every step below was run again on the final tree.

1. **Syntax**: `php -l` on functions.php, every inc/*.php and every pattern
   (41 files): clean. `python3 -m py_compile .dev/*.py .dev/sections/*.py`:
   clean. `node --check` on assets/js/*.js and .dev/*.mjs (17 files): clean.
   The 18 tracked JSON files parse. PHP 7.4 itself ran the code (item 10).
2. **Patterns**: build_patterns.py (31), then normalize-blocks twice (first
   pass 30 of 31 rewritten as usual, second pass 0), then validate-blocks:
   "Every block in every template, part, pattern, page and menu is valid." The
   rebuilt files are byte-identical to the committed ones. dead-selectors.py:
   every selector live.
3. **editor-check.mjs**: all 31 patterns open clean.
4. **check-rendered.sh** with `PAGES="/ /contact/ /details-contact/ /details-sampler/"`:
   83 runs, 0 failed. Contrast on all four pages and the buttons check, in
   all 8 palettes, light and dark; overflow at 1400, 1024, 768 and 390 (16
   clean page-widths); alignment (81 measured); dead selectors. With nothing failing there
   was no base failure to prove on release/1.1.0.
5. **Pixel identity with the defaults**: the branch against release/1.1.0,
   one element screenshot per width, compared pixel by pixel. Third round:
   the contact section, header and footer every 4px from 320 to 1440 in
   light (281 widths each), every 20px in dark mode and in
   colors-7-night-shift (57 widths each), and the contact section every 2px
   from 760 to 840: 1,226 comparisons, 0 different. Second round: every
   even width in light and the four other type pairings, 6,782 comparisons,
   0 different. Before the round-1 fix the contact section split
   "hello@yourdomain.co / m" and grew 27px between 782 and 815px; measured
   on release/1.1.0, the sample runs up to 11px past its column there in
   Poppins and never with the system font. A 45-character address typed in
   (enquiries@northernindustrialengineering.co.uk) wraps and stays 26 to
   32px clear of the form beside it, and wraps inside its column on a phone.
6. **Phone links**: `industry_site_details_tel()` run directly on 39 inputs,
   on PHP 8.6 and on PHP 7.4.33 (php-wasm): all as expected. Among them two
   numbers joined by " / ", " - ", an en dash, a comma, a semicolon or "or"
   (the first is dialled); "+44 (0)1482 220400" and "0044 (0)1632 960214"
   (the "(0)" dropped after the country code); "(0)1632 960214" (kept, as
   there is no country code); "030/12345678", "+49 (0)30 / 12345678" and
   "+49 33631 / 12345" (an area code before a slash stays part of the
   number); "0161 - 496 0000"; "01482 220400 (24 hours)" and
   "(option 2)"; "ext." and "x" extensions; North American forms; narrow
   no-break and no-break spaces and a non-breaking hyphen; 16 digits, and two
   numbers with only a space between them (no link); no digits; and a string
   that is not UTF-8.
7. **Settings** (46 checks, all pass, on 7.2 and on 6.6 with PHP 7.4): the
   section and its labelled fields on Settings → General, its wrapper class
   (no literal `%s`), 200 characters at most per field, samples as
   placeholders, a bad email refused with a notice saying the rest was saved,
   tags stripped, the site title untouched by the save. The samples as one
   set: with only a phone number saved, the top bar has that one link and no
   sample email, no sample detail shows anywhere, the address item is left
   out of the page, the phone item keeps its icon, the email item keeps only
   the breakdown line and loses its icon, and the details column still starts
   level with the form (0px); with only opening hours saved, the phone item
   shows them without an empty phone line or its icon and the top bar has no
   links. With every field saved each item shows its icon and lines. Without
   a street, the town leads the first line ("Testville" /
   "East Riding, TE1 1ST, United Kingdom"). For each of
   "+44 (0)1482 220 400 ext. 210", "01482 220400 / 07700 900123",
   "01482 220400 - 07700 900123", "(0)1632 960214", "030/12345678",
   "+44 (0)1482 220400 / +44 (0)7700 900123", "0161 - 496 0000" and
   "01482 220400 (24 hours)", both tel: links on the page (top bar and
   contact section) and the JSON-LD telephone are the first number in its
   dialled form; with "01632 960214 01632 960215" (22 digits) there is no
   link and no telephone, and the number is still shown as typed. REST as
   administrator: GET, the object schema with `additionalProperties: false`,
   `maxLength` 200 and the email's `anyOf`; 400 for an unknown key, a number,
   a bad email and a 500-character value; an empty email taken; a partial
   update keeping the other keys. An editor refused Settings → General (403),
   REST GET and POST (rest_forbidden) and options.php (403); a forged nonce
   refused for the administrator (403); nothing changed by any of them.
   Restoring the empty option brings the samples back.
8. **Bindings**: with test values saved, the top bar, the contact section and
   the sampler page show them on the site, and the post and site editors show
   them in the bound blocks, read-only, with the note and link in the block
   settings. On 7.2 and on 6.9, with the street "St John's Wharf, Quay &
   Dock", the email "o'neil.works@example.co.uk" and the hours
   `Mon–Fri 07:00–18:00 "24h callout"` saved, an unbound paragraph's
   Attributes panel offers "Business details" with nine fields, each
   previewed in plain words (no `&#039;`, `&amp;` or `&quot;`); picking
   "Phone number" binds it and the canvas shows the number. "Phone number,
   linked" gives a link in the canvas and on the site, "Address on two lines"
   two lines. A button's link lists the same nine, previewing `tel:` and
   `mailto:` addresses for the phone and email ones and nothing for the
   rest; bound to "Phone number" its link is `tel:+441482220400` in the
   canvas and on the site. A button's text bound to "Email address, linked"
   shows the address as plain words (no link inside its link). With only an
   address saved, the empty phone and email lines show the field's name
   ("Phone number, linked") as their placeholder in the editor. The
   `industry_site_details` filter reaches the bound blocks. Console: no page
   errors, only core's own warnings.
9. **JSON-LD**: validated offline with jsonld.js in safe mode (schema.org's
   context loaded from a local copy) plus a check of every type, property,
   domain and range against schema.org's vocabulary file: 0 errors and 0 notes
   with nothing saved, with every detail saved, with some saved, with two
   phone numbers (telephone "01482220400") and with a 22-digit phone (no
   telephone) beside an apostrophe, an ampersand and quotes, on 6.6 with
   PHP 7.4; the round-1 run with a logo and social profiles gave 0 errors and
   2 notes (the logo's numeric width and height, see Decisions), and a broken
   control page 6 errors. A site title containing `</script>` comes out as
   `\u003C/script\u003E` in one intact script tag. Social links that are `#`,
   `javascript:` or on the site's own host are left out. Not printed on inner
   pages or page 2. The checkbox, `industry_enable_schema` and
   `industry_schema` (type changed to GeneralContractor) all work.
10. **WordPress 6.6.12 on PHP 7.4.33**: the site renders the bound header and
   contact section, the 46 settings checks pass, no PHP notices. In the editor
   the bound blocks show their saved text, locked, and the note reads "On the
   site, this block shows the business details from Settings → General … In
   this version of WordPress the editor shows the text saved with the block
   instead."; the script registers nothing and throws nothing. Round 1 caught
   `"telephone":false` in the JSON-LD with no phone saved (PHP 7.4's `substr()`
   returns false past the end of a string); fixed, and checked on 7.4 with no
   phone, a phone with an extension and a phone with no digits.
11. **Yoast SEO 29.0 installed and active** (round 1): Yoast's schema graph is
   printed and the theme's JSON-LD is not; the Search engines field says Yoast
   SEO handles it.
12. **Screenshots** of the header, footer and contact section at 1440 and 390
   (default palette), 1440 colors-7-night-shift and 1440 dark mode; the
   contact section with nothing saved, everything saved, phone only, email
   only, hours only, no email and no phone; the settings section, the
   Attributes panel on 7.2 and 6.9 and both editors; looked at one by one.
13. **Strings**: `wp i18n make-pot` picks up every new string under the
   `industry` domain (327 msgids in all); none contains "--".
   languages/industry.pot is not committed.

### Test pages (not in the repo)

The rendered checks ran on two extra pages, made by a throwaway script kept
with this run's logs (`make-test-pages.mjs`, run from the theme worktree with
`WP_URL` set):

- `/details-contact/`: the `industry/contact` pattern as registered now.
- `/details-sampler/`: one bound block per key (paragraphs, a heading, buttons
  with text and link both bound, an unknown key) on the base and surface
  grounds.
