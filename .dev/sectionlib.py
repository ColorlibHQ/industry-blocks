#!/usr/bin/env python3
"""Shared helpers for Industry's pattern generators.

Both build_patterns.py and every module in .dev/sections/ import from here, so
a new section needs no edit to build_patterns.py:

    from sectionlib import (write, register_page, section, section_head, home,
                            icon, SECTIONS, PAGES, ...)

Block markup itself comes from patternlib.py, re-exported below for convenience.
"""

import json
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from patternlib import (  # noqa: E402,F401
    button, buttons, column, columns, cover, group, heading, image,
    paragraph, separator, shortcode, sp, spacer,
)

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
PATTERNS = os.path.join(ROOT, "patterns")
WRITTEN = []

SECTIONS = ["industry-sections"]
PAGES = ["industry-pages"]

PHONE = "+44 1632 960 214"
PHONE_HREF = "tel:+441632960214"
EMAIL = "hello@yourdomain.com"
# The business details (Settings -> General, inc/site-details.php) as PHP, for a
# pattern's copy: the owner's own phone and email when the pattern loads, the
# demo's sample until they fill them in. The *_LINK values are expressions for
# tf() arguments; the *_HREF values print a link address for an href.
PHONE_LINK = "industry_site_detail( 'phone_link' )"
EMAIL_LINK = "industry_site_detail( 'email_link' )"
PHONE_HREF_DETAIL = "<?php echo esc_url( (string) industry_site_detail( 'phone_href', 'url' ) ); ?>"
EMAIL_HREF = "<?php echo esc_url( (string) industry_site_detail( 'email_href', 'url' ) ); ?>"
# Tennessee Valley Authority's own time-lapse of a power plant going up:
# public, embeddable, and exactly what this firm does.
VIDEO = "https://www.youtube.com/watch?v=3Cy5Kgls0U8"


# ---------------------------------------------------------------------------
# Translation. Every human-readable string a pattern prints goes through one of
# these, the way WordPress core's Twenty Twenty-Five patterns do it. Source
# strings are plain English with the plain character ("&", "©", "—"), never
# an entity. Do NOT wrap person names, phone numbers, e-mail addresses, URLs,
# bare numbers or figures ("1,800+", "01"). The source string must not contain
# "--": a translation lands inside a block comment, and "--" would close it.
# ---------------------------------------------------------------------------
def _q(text):
    """A PHP single-quoted string literal's body."""
    return text.replace("\\", "\\\\").replace("'", "\\'")


def _note(note):
    return "/* translators: %s */ " % note if note else ""


def t(text, context=None, note=None):
    """A plain text node: `esc_html_e`, or `esc_html_x` with a context.

    esc_html turns a quote into an entity (`Don't` -> `Don&#039;t`), which would
    change the bytes a pattern has always printed, so a string with a quote goes
    through wp_kses_post() instead, which leaves quotes alone and still turns a
    lone & into &amp;. Use `note` for a translators comment (a counter label,
    a one-word string whose meaning is not obvious)."""
    if "'" in text or '"' in text:
        if context:
            return "<?php echo wp_kses_post( %s_x( '%s', '%s', 'industry' ) ); ?>" % (
                _note(note), _q(text), _q(context))
        return "<?php echo wp_kses_post( %s__( '%s', 'industry' ) ); ?>" % (_note(note), _q(text))
    if context:
        return "<?php echo %sesc_html_x( '%s', '%s', 'industry' ); ?>" % (_note(note), _q(text), _q(context))
    return "<?php %sesc_html_e( '%s', 'industry' ); ?>" % (_note(note), _q(text))


def tm(text, note=None):
    """Text that contains markup (<strong>, <br>, <a href=...>): wp_kses_post( __() )."""
    return "<?php echo wp_kses_post( %s__( '%s', 'industry' ) ); ?>" % (_note(note), _q(text))


def ta(text, context=None, note=None):
    """An attribute value (alt, title, aria-label, placeholder, a label inside a
    block comment's JSON, a shortcode attribute): esc_attr__ so a quote in a
    translation can never break the attribute or the comment."""
    if context:
        return "<?php echo %sesc_attr_x( '%s', '%s', 'industry' ); ?>" % (_note(note), _q(text), _q(context))
    return "<?php echo %sesc_attr__( '%s', 'industry' ); ?>" % (_note(note), _q(text))


def tf(text, *args, note=None, html=True):
    """Translated text with placeholders (%s, %1$s, %d) filled by PHP expressions.

    `args` are PHP source, already escaped for where they land, e.g.
    "esc_url( home_url( '/about/' ) )" -- a URL is never part of the msgid.
    `html=True` (markup in the text) wraps the result in wp_kses_post();
    `html=False` (plain text) in esc_html(). `note` is the translators comment
    explaining the placeholders."""
    call = "sprintf( %s__( '%s', 'industry' ), %s )" % (_note(note), _q(text), ", ".join(args))
    return "<?php echo %s( %s ); ?>" % ("wp_kses_post" if html else "esc_html", call)


def write(slug, title, content, categories=None, keywords=None,
          description=None, inserter=True, block_types=None, post_types=None):
    header = ["Title: " + title, "Slug: industry/" + slug]
    if categories:
        header.append("Categories: " + ", ".join(categories))
    if keywords:
        header.append("Keywords: " + ", ".join(keywords))
    if block_types:
        header.append("Block Types: " + ", ".join(block_types))
    if post_types:
        header.append("Post Types: " + ", ".join(post_types))
    if description:
        header.append("Description: " + description)
    if not inserter:
        header.append("Inserter: no")

    body = (
        "<?php\n/**\n * " + "\n * ".join(header) + "\n *\n * @package Industry\n */\n\n"
        "defined( 'ABSPATH' ) || exit;\n?>\n" + content.strip() + "\n"
    )
    with open(os.path.join(PATTERNS, slug + ".php"), "w") as fh:
        fh.write(body)
    WRITTEN.append(slug)


def home(path="/"):
    """A link to one of the starter pages, resolved when the pattern loads.

    A literal `/contact/` breaks on a site installed in a subdirectory; `#`
    goes nowhere. The pattern is PHP, so it can ask WordPress, and the link is
    correct in the page activation builds from it.
    """
    return "<?php echo esc_url( home_url( '%s' ) ); ?>" % path


def icon(name):
    """The class that draws a Tabler icon on the block that carries it.

    style.css draws the icon from the class with a mask filled in the text
    colour, so it follows the palette and dark mode, shows in the editor (an
    empty inline element would not), and changing it is an edit to Advanced →
    Additional CSS class(es). Every name needs a `.industry-icon--<name>` rule;
    .dev/dead-selectors.py checks it."""
    return "industry-icon--%s" % name


def flex_row(inner, justify=None, gap=None, wrap="wrap", vertical="center", extra_class=None):
    """A horizontal group, written directly; normalize-blocks.mjs canonicalises it."""
    layout = {"type": "flex", "flexWrap": wrap}
    if justify:
        layout["justifyContent"] = justify
    if vertical:
        layout["verticalAlignment"] = vertical
    data = {}
    if extra_class:
        data["className"] = extra_class
    if gap is not None:
        data["style"] = {"spacing": {"blockGap": sp(gap) if gap != "0" else "0"}}
    data["layout"] = layout
    cls = "wp-block-group" + (" " + extra_class if extra_class else "")
    return '<!-- wp:group %s -->\n<div class="%s">\n%s\n</div>\n<!-- /wp:group -->' % (
        json.dumps(data, separators=(",", ":")), cls, inner
    )


def eyebrow(text, align=None, color=None):
    """The small spaced capitals above the hero's headline."""
    return paragraph(text, align=align, color=color, style="industry-eyebrow")


def kicker(text):
    """The template's coloured line above a heading, in sentence case."""
    return paragraph(text, extra_class="industry-kicker")


def section_head(title, blurb=None, color=None, blurb_color=None, align="center"):
    """A section title and one line beneath it, 60px above the content."""
    parts = [heading(title, level=2, align=align, color=color)]
    if blurb:
        parts.append(paragraph(blurb, align=align, color=blurb_color))
    return group("\n".join(parts), layout="constrained", content_size="730px" if align else None,
                 gap="20", extra_class="industry-section-head")


def social_links(style="industry-plain", justify="left", services=("facebook", "x", "linkedin", "youtube")):
    data = {"size": "has-small-icon-size", "className": "is-style-" + style,
            "layout": {"type": "flex", "justifyContent": justify, "flexWrap": "wrap"}}
    return (
        '<!-- wp:social-links %s -->\n'
        '<ul class="wp-block-social-links has-small-icon-size is-style-%s">%s</ul>\n'
        '<!-- /wp:social-links -->' % (
            json.dumps(data, separators=(",", ":")), style,
            "".join('<!-- wp:social-link {"url":"#","service":"%s"} /-->' % s for s in services))
    )


def section(inner, background=None, padding="80", anchor=None, extra_class=None):
    return group(inner, align="full", background=background, padding_y=padding,
                 layout="constrained", anchor=anchor, extra_class=extra_class)



def box(title, inner):
    """One of the sidebar's bordered boxes."""
    parts = []
    if title:
        parts.append(heading(title, level=2, size="large"))
    parts.append(inner)
    return group("\n".join(parts), layout="constrained", gap="40", style="industry-box")



def breadcrumb(current):
    """Home → current, as the template's banner has it."""
    return flex_row("\n".join([
        paragraph('<a href="%s">%s</a>' % (home("/"), t("Home", context="Breadcrumb label")), color="overlay",
                  extra_class="industry-breadcrumb__home"),
        current,
    ]), justify="center", gap="30", wrap="wrap", extra_class="industry-breadcrumb")


def banner(slug, title, description, title_block, current):
    inner = "\n".join([title_block, breadcrumb(current)])
    write(slug, title, cover(group(inner, layout="constrained", gap="20"), "hero", dim=50, min_height=356,
                             extra_class="industry-banner"),
          inserter=False, description=description)



def ref(slug):
    return '<!-- wp:pattern {"slug":"industry/%s"} /-->' % slug



def register_page(slug, title, refs, description=None):
    """Write a whole-page pattern made of section patterns.

    `slug` is the pattern slug (`page-careers`), `title` its inserter title
    (`Page: careers`), `refs` the slugs of the section patterns it stacks, in
    order. Grounds alternate on every page: no two neighbouring sections share one.
    """
    if description is None:
        description = ("A complete %s page, built from the theme's sections, as the template lays it out."
                       % title.split(": ")[-1])
    # Offered in the "Choose a pattern" dialog a new page opens with (core/post-content on pages),
    # except the home page, which the theme builds as the front page.
    starter = slug != "page-home"
    write(slug, title, "\n".join(ref(r) for r in refs), categories=PAGES, description=description,
          block_types=["core/post-content"] if starter else None, post_types=["page"] if starter else None)

