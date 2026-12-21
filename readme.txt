=== Industry ===

Contributors: colorlib
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, portfolio, full-site-editing, block-patterns, block-styles, template-editing, wide-blocks, accessibility-ready, translation-ready, custom-colors, custom-menu, custom-logo, featured-images, threaded-comments, one-column, two-columns, right-sidebar, rtl-language-support, sticky-post, theme-options

A block theme for industrial manufacturers, engineering contractors and construction firms.

== Description ==

Industry is a full site editing theme for industrial manufacturers,
engineering contractors and construction firms: services and market sectors,
a captioned project mosaic that opens in a lightbox, counters that count up,
client reviews beside a video, a quote request form, a contact page with a
map, a newsletter sign-up and a blog. The quote, contact and newsletter forms
need no plugin.

It is built from the Industry HTML template: the charcoal top bar over the
white navigation, the full-screen hero, the hexagon features, the about block
beside the quote form, the ringed counters, the project mosaic and the dark
footer are all there, as blocks you can edit.

It also has the pages a contractor's site grows into: a case study, a
service in depth, careers with open roles and apprenticeships, the team, the
company's history, accreditations, a safety record, client logos, locations,
downloads for a tender pack and questions and answers. Each comes as a whole
page in the dialog a new page opens with, and as sections to insert anywhere.
Your phone number, email and address go in once, under Settings → General.

Activate it on a new site and it builds the pages for you — Home, About,
Services, Projects, Blog and Contact — with a menu to match. On a site that
already has pages it leaves them alone.

Eight colour palettes and five type pairings, each checked for contrast before
release rather than by eye. Visitor-facing dark mode that follows the reader's
system setting until they choose for themselves. WooCommerce is styled if you
install it and loads nothing if you do not.

== Installation ==

1. In WordPress, go to Appearance → Themes → Add New Theme → Upload Theme.
2. Choose industry.zip and click Install Now, then Activate.
3. Appearance → Editor is where the header, footer, colours and templates live.

== Guided starter sites ==

Choose Appearance > Starter Sites. Pick a full website or one page, edit
the title, logo, main action and cards, then preview your pages. An optional
external action URL replaces the main button destination.

Available designs (6): Construction, Manufacturing, Engineering, Plant maintenance, Process equipment, Infrastructure.

Applying a starter publishes new pages and changes site-wide styles, template
parts and navigation. Review on a staging site first. Your old pages remain.
Use Finish your website to open the pages or the Site Editor. Undo is available
for the last setup until you edit its content or design. New content moves
to Trash or drafts. An update alone does not apply a starter.

The service headings on Services supply the quote options. On one-page sites edit them on Home. Review the quote destination, site scope and any drawing links before sharing.

== Frequently Asked Questions ==

= Do I need a plugin for the quote form? =

No. The quote, contact and newsletter forms are part of the theme and send
with WordPress's own wp_mail() to the site's admin address. If your host cannot
send mail, install any SMTP plugin — whatever fixes a lost password-reset email
fixes the forms too. To send submissions somewhere else (a CRM, a mailing
list), hook the `industry_form_handlers` filter and return true. The services
offered in the quote form's first field come from the
`industry_quote_services` filter.

= Where do I put my phone number and address? =

Settings → General → Business details. The header's top bar, the contact
section and the new sections that mention them show what you type there.
Until you fill in any of the fields, the theme's sample details are shown;
once you have, a field you leave empty shows nothing, so a business without a
public phone number or street address simply leaves it out. If you give more
than one phone number, put the one to call first: the phone link dials the
first number, and a note such as "24/7" or an extension is shown, not dialled.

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
social profiles your header and footer link to. It is left out when Yoast SEO,
Rank Math, All in One SEO, SEOPress or The SEO Framework is active, since they
describe the business themselves. Untick Settings → General → Business details
→ Search engines to turn it off, or use
`add_filter( 'industry_enable_schema', '__return_false' );`. The
`industry_schema` filter receives the array before it is printed.

= How do I use the split hero, the quote hero or the slim banner? =

Insert the pattern as the first block of the page. These patterns carry the
page's main heading, so on a page that holds one the theme leaves out its own
page banner, whichever template the page uses. The slim banner shows the
page's own title: change it by editing the page title. The same goes for the
case study banner.

= Can I put the quote hero on the same page as the About section with the form? =

No. A page holds one quote form. To open the Home page with the quote hero,
remove both Hero and About with the quote form from it first, then insert
Hero: with quote form at the top. The quote buttons across the site link to
the Home page's form (`/#quote`), and the quote hero's form carries that
anchor, so they keep working.

= How do I change the colours? =

Appearance → Editor → Styles → Browse styles. Eight palettes are included —
Industry (the template's own yellow), Hi-vis, Steel, Signal, Machine, Copper,
and the dark Night shift and Graphite — and each restyles every section.

= Why are links amber rather than the brand yellow? =

The template's yellow, #fab700, is 1.8:1 against white, and white words on it
are 1.8:1 too; both fail WCAG AA. So the yellow stays as the button fill with
dark words on it (9:1), with a darker edge so a yellow button still reads as
a button on a white page, and a deeper amber carries links and small coloured
text. The yellow also draws the rules, the counter rings and the logo mark.

= How do I change the map on the contact page? =

The map is a Custom HTML block holding an OpenStreetMap embed. Open
openstreetmap.org, find your site, choose Share → HTML, and paste the new
address into the block's src.

= How do I change the video? =

Select the play button in the reviews section and change its link to any
YouTube address. It opens in a popup; without JavaScript it is a plain link.

= Can I turn dark mode off? =

Yes: add add_filter( 'industry_enable_dark_mode', '__return_false' ); to a
child theme or a small plugin. The switch in the header disappears with it.

= Can I turn the scroll animations off? =

Yes: add add_filter( 'industry_enable_scroll_animations', '__return_false' );
to a child theme or a small plugin. That stops the reveals and the counting;
visitors who have asked their system for reduced motion never see either. The
reviews slider and the video popup keep working.

= What does the update check send? =

Industry is distributed from colorlib.com, not the WordPress.org directory, so
it asks updates.colorlib.com for new versions, twice a day at most. It sends
the theme's version, the WordPress and PHP versions, the locale, whether the
site is a multisite, and a one-way hash of the site address — no site name, no
email address, nothing personal. add_filter( 'industry_check_for_updates',
'__return_false' ); stops it entirely.

== Theme Check ==

Theme Check reports REQUIRED findings that are deliberate, and each is the
price of something the theme does on purpose.

1. **add_shortcode() in inc/enquiry.php.** The forms have to keep working after
   a pattern is expanded into a page's content, where PHP never runs. A
   shortcode is the only mechanism WordPress offers for that. Moving it to a
   plugin would mean the quote form stops working the moment the plugin is
   disabled, on a page the theme built.
2. **Update URI in style.css.** This theme is distributed outside the
   WordPress.org directory and checks colorlib.com for its own updates. A theme
   inside the directory must not carry this header.
3. **Photo credits naming Pixabay.** Every photograph ships under the Pexels
   License, but five of them were uploaded to Pexels by its Pixabay account,
   and the credit below names that account. The Pexels License is not
   GPL-compatible; replace the photographs with your own and the finding goes
   with them.

== Copyright ==

Industry WordPress Theme, (C) 2026 Colorlib.
Industry is distributed under the terms of the GNU GPL v2 or later.

Poppins and Oswald
License: SIL Open Font License 1.1
Source: https://fontsource.org/

Tabler Icons
License: MIT, https://github.com/tabler/tabler-icons/blob/main/LICENSE
Source: https://tabler.io/icons

The logo mark and the hexagons (assets/icons/mark.svg, hexagon*.svg) are the
theme's own, under the GPL.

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

Photographs
All from Pexels, under the Pexels License, https://www.pexels.com/license/.
Photographer, then the photograph's page.

* hero.webp — Felix Rottmann,
  https://www.pexels.com/photo/aerial-shot-of-a-harbor-center-10027239/
* quote.webp — Pixabay (Pexels account),
  https://www.pexels.com/photo/ageing-plant-357440/
* film.webp — Kateryna Babaieva,
  https://www.pexels.com/photo/person-welding-wearing-a-prootective-metal-mask-3158651/
* feedback.webp — Kateryna Babaieva,
  https://www.pexels.com/photo/man-standing-near-fire-3361235/
* counters.webp — Pixabay (Pexels account),
  https://www.pexels.com/photo/low-angle-view-of-slightly-opened-door-structure-221047/
* sector-1.webp — Sonny Vermeer,
  https://www.pexels.com/photo/old-abandoned-factory-somewhere-in-belgium-17728782/
* sector-2.webp — Korie Jenkins,
  https://www.pexels.com/photo/city-at-night-9501147/
* sector-3.webp — Pixabay (Pexels account),
  https://www.pexels.com/photo/rocket-factory-256297/
* sector-4.webp — Willians Huerta,
  https://www.pexels.com/photo/industrial-warehouse-with-forklift-and-shelving-36398150/
* sector-5.webp — Gustavo Fring,
  https://www.pexels.com/photo/electricians-inspecting-the-solar-panels-4254167/
* sector-6.webp — Daniel Dan,
  https://www.pexels.com/photo/stainless-steel-tank-in-an-industrial-plant-7598915/
* project-1.webp — Pixabay (Pexels account),
  https://www.pexels.com/photo/train-subway-236698/
* project-2.webp — Pixabay (Pexels account),
  https://www.pexels.com/photo/lighted-lamp-280014/
* project-3.webp — T6 Adventures,
  https://www.pexels.com/photo/machinery-in-an-old-textile-factory-in-lodz-16472162/
* project-4.webp — ClickerHappy,
  https://www.pexels.com/photo/engine-engineering-equipment-factory-633860/
* project-5.webp — Kritsada Channel,
  https://www.pexels.com/photo/factory-in-countryside-26855281/
* project-6.webp — Mike van Schoonderwalt,
  https://www.pexels.com/photo/yellow-tower-cranes-5504388/
* project-7.webp — Mark Stebnicki,
  https://www.pexels.com/photo/steel-tanks-in-brewery-17765433/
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

The smaller copies beside each photograph (name-480.webp and so on) are the
same photographs at smaller sizes.

== Changelog ==

= 1.2.1 =
* Add Appearance → Share your site. Administrators can opt in to a private Colorlib review, check status and withdraw without a plugin.

= 1.2.0 =
* Add 6 guided starter designs, full and one-page imports, personalized previews, native navigation, page editing links and guarded Undo.


= 1.1.0 =
New pages and sections
* Page: case study. One project from start to finish: a banner with its name, key facts beside a summary, the brief, the work and the result, three result figures, a gallery, the client's words and a call to request a quote.
* Page: service detail. One service in depth: an introduction beside a photograph, what it includes, how a project runs, the sectors served, questions and answers, and a call to book a survey.
* Page: careers. Open roles with location, hours, pay and an Apply button; what every job comes with; apprenticeships.
* The page layouts are offered in the "Choose a pattern" dialog a new page opens with.
* Team: key contacts. Four people with a portrait, a job title, one line and an email link.
* Clients: logo strip. Logos you put in place of the samples are drawn in one quiet tone, so the strip suits every palette and dark mode.
* Accreditations, as six badges or as four beside an introduction. Each badge is an icon in a ringed seal over text you edit, so no certification body's logo is needed.
* Safety record: a commitment over four figures that count up, edged with hazard stripes.
* Questions and answers in one column or beside their heading. Answers open in place with the Details block, with no JavaScript.
* A company timeline, three locations with links to OpenStreetMap, and downloads for a tender pack.
* Hero: split, Hero: with quote form and Page banner: slim, to open a page with its main heading. On a page that opens with one of these, or with the case study banner, the template's own page banner is left out.
* CTA: brand band and CTA: photograph.
* Quote: full request form, with its labels showing beside a card that says what happens next. The quote form can take a link to drawings or a specification.

Headers, footers and section styles
* Header: no top bar and Header: centred. Footer: compact and Footer: with call to action. Select the header or footer in Appearance → Editor and pick one under Design.
* Pale, Dark and Brand section styles for groups and columns: the headings, text, links, buttons and quotes inside change to match, in every palette and in dark mode.

Business details
* Settings → General → Business details: type your phone number, email address, address and opening hours once, and the header, the contact section and the new sections show them.
* The header's and the contact section's details are connected to them with block bindings, so the editor shows them too (WordPress 6.7 and later). From WordPress 6.9 any paragraph, heading or button can be connected to a detail from its Attributes panel.
* The home page describes the business to search engines (schema.org Organization). It steps aside when an SEO plugin does the same.
* Contact pages and customised headers built with 1.0 keep their text; see the FAQ to switch them over.

Speed
* The theme's photographs come in several sizes and each browser downloads the one that fits the screen. Pages built with 1.0 get this without any change to them.
* The photograph at the top of each page is fetched first, also when you have replaced it with your own, and photographs further down load as the visitor scrolls to them.
* Five photographs under an overlay were re-compressed (161 KB less, no visible change).
* Dark mode's stylesheet is part of the page instead of a separate file, and the form stylesheet loads only on pages with a form (the `industry_load_form_styles` filter restores the old behaviour).

Accessibility and fixes
* Counters sit two by two on phones and tablets, a long figure widens its disc instead of spilling out, and screen readers hear the final figure.
* Heading levels no longer skip, and the page title banner is inside the main landmark, so the skip link lands on the page title.
* The reviews slider can be used with the keyboard; its dots, the plain social icons and the phone menu buttons have 44px touch targets.
* In dark mode and the Night shift and Graphite palettes, the phone menu and the dropdowns open in the header's colours instead of white.
* Focus is visible on news card photographs, in the sidebar search box and on form fields in dark mode. The dark mode switch responds to the Space key.

Translations
* Industry now comes in German, French, Spanish (Spain), Brazilian Portuguese, Turkish and Simplified Chinese. The theme follows the site language in Settings → General.

For developers
* `[industry_form]` takes `layout="full"` and `drawings="yes|no"`. A quote submission passed to `industry_form_handlers` now always has a `drawings` key ('' when the field is not shown).
* New filters: `industry_site_details`, `industry_enable_schema`, `industry_schema`, `industry_load_form_styles`.
* Every string the theme prints can be translated; languages/industry.pot is up to date.
* 27 new Tabler icons, five new Pexels photographs and six sample client logos (see Copyright).

= 1.0.1 =
* Update requests no longer name the site. WordPress's default User-Agent carries the site address; the update check and core's package download to updates.colorlib.com now send only the theme and WordPress versions, so the one-way site identifier is the only thing that tells installs apart.

= 1.0.0 =
* Initial release.
