#!/usr/bin/env python3
"""Blocks bound to the business details (Settings -> General -> Business details).

A bound block shows one detail through the `industry/site-details` block
bindings source (inc/site-details-bindings.php): what the owner typed in, or
the demo's sample until they do. Its saved text is the same value, printed by
PHP when the pattern loads (industry_site_detail()), so the saved copy is right
on the day a page is built from the pattern, in WordPress 6.6's editor (which
cannot ask the source), and on a site that later switches theme.

    from detailslib import bind, detail, detail_url, named

    # A paragraph showing the phone number as a link:
    bind(paragraph(detail("phone_link"), extra_class="..."), "phone_link")

    # A button: the number as its text, the tel: link as its link:
    bind(bind(button(detail("phone"), detail_url("phone_href")), "phone", "text"), "phone_href", "url")

    # A name for the block in List View:
    named(group(...), ta("Address"))

Keys (industry_site_detail_keys() in inc/site-details.php has the labels):
phone, email, hours, address, address_line1, address_line2 (plain text);
phone_href, email_href (link addresses, for a button's url); phone_link,
email_link, contact_links, address_lines (ready-made links or lines, for a
paragraph or heading). contact_links is the header's top bar and needs its
CSS (`.industry-topbar__contacts`) to space the two links. The editor's
Attributes panel offers only the plain-text keys and the link addresses; the
linked ones are for patterns like these. A button's text bound to a linked key
shows its plain words (a link inside a button's link would be invalid HTML).

Run normalize-blocks.mjs after building, as for any pattern: it puts the
metadata where the editor writes it.
"""

import json
import re

SOURCE = "industry/site-details"

KEYS = {
    "phone": "text", "email": "text", "hours": "text", "address": "text",
    "address_line1": "text", "address_line2": "text",
    "phone_href": "url", "email_href": "url",
    "phone_link": "html", "email_link": "html", "contact_links": "html", "address_lines": "html",
}

_OPENER = re.compile(r"<!-- wp:([a-z0-9/-]+)( (\{.*?\}))? (/?)-->", re.S)


def _key(key, kinds):
    if key not in KEYS:
        raise ValueError("unknown business detail %r; the keys are %s" % (key, ", ".join(sorted(KEYS))))
    if KEYS[key] not in kinds:
        raise ValueError("business detail %r is %s, not %s" % (key, KEYS[key], " or ".join(kinds)))
    return key


def detail(key):
    """PHP that prints a detail as HTML: a bound block's saved text."""
    return "<?php echo wp_kses_post( industry_site_detail( '%s' ) ); ?>" % _key(key, ("text", "html", "url"))


def detail_url(key):
    """PHP that prints a *_href detail for an href attribute: a bound button's saved link."""
    return "<?php echo esc_url( (string) industry_site_detail( '%s', 'url' ) ); ?>" % _key(key, ("url",))


def _metadata(markup, change):
    """Rewrite the metadata of the first block in `markup`."""
    match = _OPENER.search(markup)
    if not match:
        raise ValueError("no block comment in %r" % markup[:80])
    data = json.loads(match.group(3)) if match.group(3) else {}
    metadata = data.pop("metadata", {})
    change(metadata)
    # Metadata first, as WordPress's own serialiser tends to write it; the
    # normaliser settles the order either way.
    data = dict([("metadata", metadata)] + list(data.items()))
    opener = "<!-- wp:%s %s %s-->" % (match.group(1), json.dumps(data, separators=(",", ":"), ensure_ascii=False),
                                     match.group(4))
    return markup[:match.start()] + opener + markup[match.end():]


def bind(markup, key, attribute="content"):
    """Bind `attribute` of the first block in `markup` to a business detail.

    `content` for a paragraph or heading, `text` and `url` for a button. The
    block's saved text should be detail(key) (detail_url(key) for a url), so
    the copy saved with it matches what the binding shows."""
    kinds = ("url",) if attribute == "url" else ("text", "html", "url")
    _key(key, kinds)

    def change(metadata):
        metadata.setdefault("bindings", {})[attribute] = {"source": SOURCE, "args": {"key": key}}
    return _metadata(markup, change)


def named(markup, name):
    """Give the first block in `markup` a name, shown in List View (core's block renaming)."""
    def change(metadata):
        metadata["name"] = name
    return _metadata(markup, change)
