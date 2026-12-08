"""Hero variants and the slim page banner (Industry 1.1).

Three first sections for a page, each carrying the page's only <h1>:

- hero-split         the headline beside a photograph that runs to the edge of
                     the screen, on the `surface` ground.
- hero-quote         a full-screen photograph with the headline and three
                     promises on the left and the compact quote form on the right.
- page-banner-slim   a shorter inner-page banner: the page's title, one line and
                     the breadcrumb, left-aligned on the port photograph.

Each one is meant for a page on the "Page without banner" template (or the
front page): on the default page template the theme's own banner already
prints an <h1>. The classes are modifiers of the existing blocks
(`industry-hero`, `industry-banner`), so the hero rules in style.css, and
anything that treats a hero as the page's largest paint, apply to them too.
CSS: .dev/css/heroes-hero.css.
"""

import json

from sectionlib import (SECTIONS, button, buttons, column, columns, cover, eyebrow, flex_row, group,
                        heading, home, icon, image, paragraph, shortcode, t, ta, write)

BANNER = ["banner"]


def _list(items, color=None, extra_class=None, item_class=None):
    """A core/list of plain items, each optionally carrying a class (an icon)."""
    data = {}
    cls = ["wp-block-list"]
    if color:
        data["textColor"] = color
        cls += ["has-%s-color" % color, "has-text-color"]
    if extra_class:
        data["className"] = extra_class
        cls.append(extra_class)
    li_data = (" " + json.dumps({"className": item_class}, separators=(",", ":"))) if item_class else ""
    li_attr = ' class="%s"' % item_class if item_class else ""
    lis = "\n".join('<!-- wp:list-item%s -->\n<li%s>%s</li>\n<!-- /wp:list-item -->' % (li_data, li_attr, text)
                    for text in items)
    return '<!-- wp:list%s -->\n<ul class="%s">%s</ul>\n<!-- /wp:list -->' % (
        (" " + json.dumps(data, separators=(",", ":"))) if data else "", " ".join(cls), "\n" + lis + "\n")


def build_split():
    """The headline beside a photograph, on `surface`.

    The photograph is a plain core/image, so replacing it is one click; on a
    desktop it fills the right half of the screen to the window's edge, and
    stacked on a phone it follows the words at 4:3. The text column is padded
    on the left to line up with every other section's content edge
    (.dev/css/heroes-hero.css). Its caption is the project tag the mosaic
    uses for the same photograph.
    """
    text = "\n".join([
        eyebrow(t("Engineering contractor since 1984")),
        heading(t("Industrial plant, designed and built by one team"), level=1, size="display",
                extra_class="industry-hero__title"),
        paragraph(t("Our engineers, welders and electricians on the Hull docks take a job from the first site "
                    "survey to the maintenance plan: process piping, steelwork, plant rooms and production halls, "
                    "with nobody else's schedule in the way."),
                  extra_class="industry-hero__text"),
        buttons([
            button(t("Request a quote"), home("/#quote"), extra_class="industry-caps"),
            button(t("See our projects"), home("/projects/"), style="industry-outline", extra_class="industry-caps"),
        ], gap="30"),
    ])
    photo = image("project-1", ta("A long, sunlit industrial hall with steel roof trusses and a yellow gantry crane"),
                  ratio="4/3", extra_class="industry-hero__photo")
    # A line break, not a space, between the two lines: the editor keeps a
    # caption's spaces (pre-wrap), so a space would indent the second line there.
    caption = '<figcaption class="wp-element-caption"><strong>%s</strong><br>%s</figcaption>' % (
        t("Riverside rail works"), t("Conversion to a distribution hall"))
    photo = photo.replace("/></figure>", "/>" + caption + "</figure>")

    body = columns([
        column(text, width="50%", vertical="center", extra_class="industry-hero__body"),
        column(photo, width="50%", extra_class="industry-hero__media"),
    ], align="full", extra_class="industry-hero__split")
    write("hero-split", "Hero: split",
          group(body, align="full", background="surface", layout="constrained",
                extra_class="industry-hero industry-hero--split"),
          categories=SECTIONS + BANNER, keywords=["hero", "banner", "split", "headline", "photograph"],
          description="The page's headline, a line of copy and two buttons beside a photograph that runs to "
                      "the edge of the screen. For the top of a page on the Page without banner template.")


QUOTE_POINTS = [
    "A free site survey by one of our engineers",
    "One fixed price for design, fabrication and installation",
    "Breakdown cover day and night, most sites reached within four hours",
]


def build_quote():
    """A full-screen photograph, the pitch on the left, the quote form on the right.

    The form panel is the `dark` ground, not more photograph: the compact form
    draws pale hairlines and white words, which need a steady dark field under
    them however the photograph is changed. `industry-hero--fill` is the main
    hero's own height (the window less the header), so at 1440x900 the whole
    form sits above the fold.

    The panel carries the `quote` anchor that About with the quote form has
    on the starter Home page, so the theme's quote buttons (`/#quote`) still
    land on a form when this hero takes that section's place, and a page
    built round this hero can link `#quote` to its own form.
    """
    pitch = "\n".join([
        eyebrow(t("Engineers on the Hull docks"), color="overlay"),
        heading(t("Your next plant job, priced this week"), level=1, size="display",
                color="overlay", extra_class="industry-hero__title"),
        paragraph(t("Send a few lines about the site, the scope and the timing. A project engineer reads "
                    "every request and replies within one working day."),
                  color="overlay", extra_class="industry-hero__text"),
        _list([t(p) for p in QUOTE_POINTS], color="overlay", extra_class="industry-hero__points",
              item_class=icon("circle-check")),
    ])
    panel = group("\n".join([
        heading(t("Request a quote"), level=2, size="x-large", color="overlay"),
        shortcode('[industry_form type="quote" layout="compact" button="%s"]' % ta("Request free quote")),
    ]), background="dark", layout="constrained", gap="30", extra_class="industry-hero__panel",
        padding={"top": "50", "right": "50", "bottom": "50", "left": "50"}, anchor="quote")

    inner = columns([
        column(pitch, width="55%", vertical="center", extra_class="industry-hero__body"),
        column(panel, width="45%", vertical="center", extra_class="industry-hero__aside"),
    ], gap="70", vertical="center")
    write("hero-quote", "Hero: with quote form",
          cover(inner, "hero", dim=50, min_height=88, min_height_unit="vh", padding_y="60",
                extra_class="industry-hero industry-hero--fill industry-hero--form"),
          categories=SECTIONS + BANNER, keywords=["hero", "quote", "form", "enquiry", "landing"],
          description="A full-screen photograph with the headline, a line of copy and three promises beside "
                      "the quote request form. For the top of a page on the Page without banner template. "
                      "One quote form per page: remove About with the quote form from the page first.")


def build_slim_banner():
    """A shorter banner for an inner page: the page's own title, a line, the breadcrumb.

    The title is the page's (core/post-title), as on the template's banner, so
    the pattern is right on whichever page it is inserted into; the line under
    it is the page's to write. Left-aligned, to tell it apart from the
    template's centred banner at a glance.
    """
    crumbs = flex_row("\n".join([
        paragraph('<a href="%s">%s</a>' % (home("/"), t("Home", context="Breadcrumb label")), color="overlay",
                  extra_class="industry-breadcrumb__home"),
        '<!-- wp:post-title {"level":0,"textColor":"overlay"} /-->',
    ]), justify="left", gap="30", wrap="wrap", extra_class="industry-breadcrumb")
    inner = group("\n".join([
        '<!-- wp:post-title {"level":1,"textColor":"overlay"} /-->',
        paragraph(t("Engineering, fabrication and maintenance for industrial plant, from one team on the "
                    "Hull docks."), color="overlay", extra_class="industry-banner__line"),
        crumbs,
    ]), layout="constrained", gap="20")
    write("page-banner-slim", "Page banner: slim",
          cover(inner, "hero", dim=60, min_height=260, padding_y="50", focal=(0.5, 0.62),
                extra_class="industry-banner industry-banner--slim"),
          categories=SECTIONS + BANNER, keywords=["banner", "page title", "breadcrumb", "header"],
          description="A shorter banner for an inner page: the title of the page it is placed on (it appears "
                      "once inserted), one line of copy and the breadcrumb, on the darkened port. For a page "
                      "on the Page without banner template.")


def build():
    build_split()
    build_quote()
    build_slim_banner()
