"""Header and footer variations for the Site Editor.

Each is a pattern for the header or footer template part (its Block Types),
so selecting the header or the footer in the Site Editor lists them under
Design, in the block's Settings tab, beside the theme's own. The two-row header
and the three-column footer stay the defaults; nothing here changes them, and
the footer with a call to action takes the default footer by reference, so the
pattern always carries the current one.

    Header: no top bar      the default's white row on its own, with a quote button
    Header: centred         the logo centred over the navigation
    Footer: compact         one row on the Dark section style
    Footer: with call to action   a Brand strip above the default footer

The headers keep `industry-header`: the sticky shadow (assets/js/interactions.js),
the navigation's colours and its collapse at 959px, and the logo mark all come
from it. All three headers, the default included, read in the same order:
logo, navigation, then the switch (and the quote button).

The footers carry only their modifier class, not `industry-footer`: its rules
are written for the default footer's dark ground (white social icons, the
newsletter button's hairline), and these take their ground from a section
style instead, which a site owner can switch to Pale in the Styles panel. The
compact footer's menu is a list of links, not a navigation block (see
footer_menu()). The CSS is .dev/css/chrome-parts.css.
"""

import json

from sectionlib import (PHONE_HREF_DETAIL, button, buttons, flex_row, group, heading, home, paragraph, ref,
                        social_links, t, ta, tf, write)

LOGO = '<!-- wp:site-logo {"width":130} /-->\n<!-- wp:site-title {"level":0} /-->'


def scheme_toggle():
    """The dark-mode switch, exactly as the default header has it.

    The class sits on the button, not on the buttons wrapper: inc/scheme.php
    and assets/js/scheme-toggle.js bind every element that carries it."""
    return button('<span class="screen-reader-text">%s</span>' % t("Switch between light and dark mode"), "#",
                  extra_class="industry-scheme-toggle")


def quote_button():
    return button(t("Request a quote"), home("/#quote"), extra_class="industry-caps industry-header__quote")


def navigation(**extra):
    """A navigation block with no menu of its own: like the default header's,
    it shows the site's menu (the Primary menu the theme builds on activation).

    Named "Main menu" for screen readers (WordPress 6.8 and later; an older
    one ignores the attribute). The phone menu that opens over the page takes
    the page's own `base` and `contrast`, so it turns dark with the palette
    and with dark mode; core's default is always white, and the current
    page's `primary`, lifted for a dark page, cannot be read on white."""
    data = {"overlayMenu": "mobile", "overlayBackgroundColor": "base", "overlayTextColor": "contrast",
            "ariaLabel": ta("Main menu")}
    data.update(extra)
    return "<!-- wp:navigation %s /-->" % json.dumps(data, separators=(",", ":"))


def stack(inner, extra_class):
    """A full-width group whose children sit flush: no block gap between them."""
    data = {"align": "full", "className": extra_class, "style": {"spacing": {"blockGap": "0"}},
            "layout": {"type": "default"}}
    return '<!-- wp:group %s -->\n<div class="wp-block-group alignfull %s">\n%s\n</div>\n<!-- /wp:group -->' % (
        json.dumps(data, separators=(",", ":")), extra_class, inner)


# ---------------------------------------------------------------------------
# Headers
# ---------------------------------------------------------------------------
def build_header_no_top_bar():
    brand = flex_row(LOGO, gap="30", wrap="nowrap", extra_class="industry-header__brand")
    nav = flex_row("\n".join([
        navigation(layout={"type": "flex", "justifyContent": "right", "flexWrap": "wrap"}),
        buttons([scheme_toggle(), quote_button()], gap="20"),
    ]), justify="right", gap="30", wrap="nowrap", extra_class="industry-header__nav")
    main = flex_row(brand + "\n" + nav, justify="space-between", gap="40", wrap="nowrap",
                    extra_class="industry-header__main")
    write("header-no-top-bar", "Header: no top bar",
          group(main, align="full", background="base", layout="constrained",
                extra_class="industry-header industry-header--no-top-bar"),
          categories=["header"], keywords=["header", "navigation", "quote", "one row"],
          description="One white row: the logo, the navigation, the dark-mode switch and a Request a quote "
                      "button (left out on phones), with no charcoal bar above it.",
          block_types=["core/template-part/header"])


def build_header_centred():
    # One wrapping row: social links, the logo and the tools share the first
    # line (the two sides take equal shares, so the logo sits in the middle),
    # and the navigation takes a line of its own beneath them. The navigation
    # comes before the tools in the markup, as in the other two headers, so a
    # screen reader and the Tab key meet the logo, the menu, then the switch;
    # from 960px up CSS `order` draws it on the second line. Below 960px the
    # navigation is only its menu button, which sits between the logo and the
    # switch as in the other headers, and the social links step aside.
    social = flex_row(social_links(style="industry-plain"), gap="30", wrap="nowrap",
                      extra_class="industry-header__social")
    brand = flex_row(LOGO, gap="30", wrap="nowrap", justify="center", extra_class="industry-header__brand")
    tools = flex_row(buttons([scheme_toggle(), quote_button()], gap="20"), justify="right", gap="30",
                     wrap="nowrap", extra_class="industry-header__tools")
    nav = navigation(className="industry-header__menu",
                     layout={"type": "flex", "justifyContent": "center", "flexWrap": "wrap"})
    main = flex_row("\n".join([social, brand, nav, tools]), justify="space-between", gap="40", wrap="wrap",
                    extra_class="industry-header__main")
    write("header-centred", "Header: centred",
          group(main, align="full", background="base", layout="constrained",
                extra_class="industry-header industry-header--centred"),
          categories=["header"], keywords=["header", "navigation", "centred", "centered", "logo"],
          description="The logo centred on white between the social links and a Request a quote button, with "
                      "the navigation centred on a ruled line beneath it.",
          block_types=["core/template-part/header"])


# ---------------------------------------------------------------------------
# Footers
# ---------------------------------------------------------------------------
FOOTER_LINKS = [("About", "/about/"), ("Services", "/services/"), ("Projects", "/projects/"),
                ("Contact", "/contact/")]


def footer_menu():
    """The short menu: a plain list of four links (core/list), not a
    navigation block.

    A navigation block with links written into it turns them into a new
    menu (a wp_navigation post) the first time someone edits one in the Site
    Editor. Every header's navigation block shows the most recently published
    menu, so the header would lose its six links to these four. A list is
    edited as text, creates nothing, and looks the same in the editor as on
    the page. The links are the starter pages the theme creates on activation.
    """
    items = "\n".join(
        '<!-- wp:list-item -->\n<li><a href="%s">%s</a></li>\n<!-- /wp:list-item -->' % (home(path), t(label))
        for label, path in FOOTER_LINKS)
    return ('<!-- wp:list {"className":"industry-footer__nav"} -->\n'
            '<ul class="wp-block-list industry-footer__nav">%s</ul>\n<!-- /wp:list -->' % items)


def copyright_line(extra_class):
    # The default footer's own line, word for word: the same msgid, one
    # string to translate.
    return paragraph(tf('\u00a9 Industry. All rights reserved. Theme by %s.',
                        "'<a href=\"https://colorlib.com/\" rel=\"nofollow\">Colorlib</a>'",
                        note="%s: link to the theme author, Colorlib."),
                     size="small", extra_class=extra_class)


def build_footer_compact():
    brand = flex_row(LOGO, gap="30", wrap="nowrap", extra_class="industry-footer__brand")
    row = flex_row("\n".join([
        brand,
        footer_menu(),
        social_links(style="industry-plain"),
        copyright_line("industry-footer__copyright"),
    ]), justify="space-between", gap="40", wrap="wrap", extra_class="industry-footer__row")
    write("footer-compact", "Footer: compact",
          group(row, align="full", padding_y="50", layout="constrained", style="industry-section-dark",
                extra_class="industry-footer--compact"),
          categories=["footer"], keywords=["footer", "compact", "menu", "copyright"],
          description="One row on the dark ground: the logo, a short menu, social links and the copyright "
                      "line. Select its outer group to make it Pale or Brand in the Styles panel.",
          block_types=["core/template-part/footer"])


def build_footer_cta():
    text = group("\n".join([
        heading(t("Planning a shutdown, a refit or a new building?"), level=2, size="x-large"),
        paragraph(t("Send us the drawings, or a few lines about the job, and an engineer will call you back "
                    "within one working day.")),
    ]), layout="default", gap="20", extra_class="industry-footer__cta-text")
    actions = buttons([
        button(t("Request a quote"), home("/#quote"), extra_class="industry-caps"),
        button(tf("Call %s", "industry_site_detail( 'phone', 'text' )", html=False,
                  note="%s: the firm's phone number."), PHONE_HREF_DETAIL, style="industry-outline",
               extra_class="industry-caps"),
    ], gap="30")
    strip = group(flex_row(text + "\n" + actions, justify="space-between", gap="50", wrap="wrap",
                           extra_class="industry-footer__cta-row"),
                  align="full", padding_y="60", layout="constrained", style="industry-section-brand",
                  extra_class="industry-footer__cta")
    write("footer-cta", "Footer: with call to action",
          stack(strip + "\n" + ref("footer"), "industry-footer--cta"),
          categories=["footer"], keywords=["footer", "call to action", "quote", "phone"],
          description="A quote request and the phone number on the brand colour, above the three-column "
                      "footer.",
          block_types=["core/template-part/footer"])


def build():
    build_header_no_top_bar()
    build_header_centred()
    build_footer_compact()
    build_footer_cta()
