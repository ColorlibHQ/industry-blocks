"""Clients: a strip of six client logos, on the pale `surface` ground.

The logos are invented firms drawn for the theme (assets/images/logos/*.svg):
a mark and a wordmark each, the lettering outlined from an OFL face, so the
files are paths only. Each one is an ordinary core/image block in a wrapping
row that centres its lines, and style.css gives every image in that row a cell
of one width (six to a row, three on a tablet, two on a phone), so however
many logos an owner keeps, a short last row sits in the middle. style.css
paints the theme's own six, recognised by their exact file names, through a
mask in the palette's `muted` tone. Any other image, such as a client's real
logo put in with Replace (block toolbar) or a new image block, is cut to one
tone (its white parts drop out) and blended in the opposite of the ground, so
it too follows all eight palettes and dark mode without knowing which is
active. Both show the same in the editor as on the site, one height for every
logo. The alt text is the accessible name, and a logo can be linked like any
image.
"""

import json

from sectionlib import SECTIONS, group, heading, section, t, write

# Slug (assets/images/logos/<slug>.svg) and the firm's name, which is also the
# image's alt text. Names are proper nouns and are not translated.
CLIENTS = [
    ("quayholm", "Quayholm"),    # port operator
    ("fernmill", "Fernmill"),    # food manufacturer
    ("voltmere", "Voltmere"),    # energy company
    ("draymoor", "Draymoor"),    # logistics firm
    ("stelhurst", "Stelhurst"),  # steel stockholder
    ("kestrail", "Kestrail"),    # rail operator
]


def logo(slug, name):
    """A core/image of one of the theme's logo files, in the shape core saves.

    No class of its own: style.css styles every image block in the strip, so
    an image added with the inserter looks the same as a duplicated one."""
    url = "<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/%s.svg' ) ); ?>" % slug
    return (
        '<!-- wp:image {"linkDestination":"none"} -->\n'
        '<figure class="wp-block-image"><img src="%s" alt="%s"/></figure>\n'
        '<!-- /wp:image -->' % (url, name)
    )


def logos():
    # A wrapping row with its lines centred (the block's own flex layout, so the
    # editor's justification control tells the truth); style.css sizes the cells.
    data = {
        "className": "industry-clients__logos",
        "style": {"spacing": {"blockGap": {"top": "var:preset|spacing|50", "left": "var:preset|spacing|40"}}},
        "layout": {"type": "flex", "flexWrap": "wrap", "justifyContent": "center"},
    }
    return (
        '<!-- wp:group %s -->\n<div class="wp-block-group industry-clients__logos">\n%s\n</div>\n<!-- /wp:group -->'
        % (json.dumps(data, separators=(",", ":")), "\n".join(logo(*c) for c in CLIENTS))
    )


def build():
    title = heading(t("Some of the 320 clients who keep coming back"), level=2, align="center",
                    color="muted", size="small", extra_class="industry-clients__title")
    write("clients-logos", "Clients: logo strip",
          section(group(title + "\n" + logos(), layout="constrained", gap="50", extra_class="industry-clients"),
                  background="surface", padding="60", anchor="clients"),
          categories=SECTIONS, keywords=["clients", "logos", "customers", "trust"],
          description="Six client logos under a one-line title, on the pale ground. Keep as many as you like: "
                      "a short last row stays centred. Replace the samples with your clients' logos as PNGs on a "
                      "transparent or pure white background; every logo is drawn in one quiet tone that follows "
                      "the palette and dark mode.")
