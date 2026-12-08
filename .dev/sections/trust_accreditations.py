"""Accreditations: credential badges built from Tabler icons and text.

No certification body's logo appears anywhere: each badge is an icon in a
ringed seal (the counters' ring, drawn small) over text the owner edits, so a
firm swaps in its own standards, scheme and cover without touching an image.

Two patterns:
- `accreditations`: six badges in two rows under a section title, on `base`.
- `accreditations-intro`: an introduction and a button beside four compact
  badges, on `surface`.
"""

from sectionlib import (SECTIONS, button, buttons, column, columns, flex_row, group, heading, home, icon,
                        kicker, paragraph, section, section_head, t, write)

# Icon, credential, what it covers, one line of detail. The standards' numbers
# are names and are not translated.
BADGES = [
    ("certificate", "ISO 9001", t("Quality management"),
     t("Certified since 1998 and audited every year.")),
    ("first-aid-kit", "ISO 45001", t("Health and safety"),
     t("Certified since 2019; every live site audited monthly.")),
    ("leaf", "ISO 14001", t("Environmental management"),
     t("Certified since 2008; waste and energy measured on every job.")),
    ("shield-check", t("Prequalified"), t("Contractor safety scheme"),
     t("Assessed every year, so clients need not audit us again.")),
    ("users-group", t("Member since 1992"), t("Engineering trade association"),
     t("Bound by its code of practice and its complaints process.")),
    ("umbrella", t("£10m insured"), t("Employers' and public liability"),
     t("Plus £5m professional indemnity on our design work.")),
]


def seal(name):
    """The ringed disc with the icon in it: an empty, sized paragraph, so the
    editor draws it too (the hexagons do the same)."""
    return paragraph("", extra_class="industry-accreditations__seal " + icon(name), placeholder=" ")


def badge(name, credential, scope, detail):
    return column(group("\n".join([
        seal(name),
        heading(credential, level=3, size="x-large", extra_class="industry-accreditations__credential"),
        paragraph(scope, extra_class="industry-lede industry-accreditations__scope"),
        paragraph(detail, size="small", extra_class="industry-accreditations__detail"),
    ]), layout="constrained", gap="20", extra_class="industry-accreditations__badge"))


def compact(name, credential, scope, detail):
    """Seal beside the words, for the narrower column of the intro variant."""
    words = group("\n".join([
        heading(credential, level=3, size="large", extra_class="industry-accreditations__credential"),
        paragraph(scope, extra_class="industry-lede industry-accreditations__scope"),
    ]), layout="constrained", gap="20", extra_class="industry-accreditations__words")
    # Top-aligned, so the credentials in a row line up when one badge's words
    # wrap to a second line and its neighbour's do not.
    return column(flex_row(seal(name) + "\n" + words, gap="40", wrap="nowrap", vertical="top",
                           extra_class="industry-accreditations__badge industry-accreditations__badge--compact"))


def build():
    rows = "\n".join(columns([badge(*b) for b in BADGES[i:i + 3]], gap="40") for i in (0, 3))
    head = section_head(t("Certified, audited and insured"),
                        t("What we are certified to, who we answer to and how we are insured."))
    write("accreditations", "Accreditations: six badges",
          section(head + "\n" + group(rows, layout="constrained", gap="60"), anchor="accreditations",
                  extra_class="industry-accreditations"),
          categories=SECTIONS, keywords=["accreditations", "certifications", "ISO", "insurance", "trust"],
          description="Six credential badges, each an icon in a ringed seal with the standard, what it covers "
                      "and a line of detail: quality, safety, environment, a safety scheme, a trade body and "
                      "insurance.")

    four = [BADGES[0], BADGES[1], BADGES[2], BADGES[5]]
    grid = group("\n".join(columns([compact(*b) for b in four[i:i + 2]], gap="50") for i in (0, 2)),
                 layout="constrained", gap="50", extra_class="industry-accreditations__grid")
    text = group("\n".join([
        kicker(t("Accreditations")),
        heading(t("The certificates buyers ask for"), level=2),
        paragraph(t("Every system we run is certified by an accredited body and audited every year, and "
                    "copies of the certificates go out with every tender we send.")),
        buttons([button(t("Ask for our certificates"), home("/contact/"))]),
    ]), layout="constrained", gap="30")
    write("accreditations-intro", "Accreditations: badges beside an introduction",
          section(columns([column(text, width="41.66%", vertical="center"),
                           column(grid, width="58.34%", vertical="center")], gap="70", vertical="center"),
                  background="surface", anchor="accreditations",
                  extra_class="industry-accreditations industry-accreditations--intro"),
          categories=SECTIONS, keywords=["accreditations", "certifications", "ISO", "insurance", "trust"],
          description="A short introduction with a button beside four credential badges on the pale ground: "
                      "quality, safety, environment and insurance.")
