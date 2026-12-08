"""Locations: the firm's three sites, each a card with address, phone and hours.

One pattern, `locations`, on the base ground: head office and works in Hull, a
depot in Middlesbrough for Teesside, a regional office in Leeds. Each line is a
paragraph carrying a Tabler icon class, so an owner edits plain text and
changes an icon in Advanced -> Additional CSS class(es). The last line of each
card links to OpenStreetMap (no embed, no cookies, nothing loads until the
visitor asks); delete the paragraph and the card closes up.

The addresses are invented: the streets are plausible, the numbers are made up
and the postcodes are well-formed but have never been allocated (checked
against postcodes.io, live and terminated). Every site shows the theme's one
placeholder number. The map links point at real streets in the right districts.
"""

from sectionlib import (PHONE_LINK, SECTIONS, column, columns, group, heading, icon, kicker,
                        paragraph, section, section_head, t, write)

# (role, town, address line, town line, hours, note, (lat, lon) for the map link)
SITES = [
    ("Head office and works", "Hull", "Riverside Works, Dock Road", "Hull HU9 5ZW",
     "Monday to Friday, 7am to 6pm", "Breakdowns: call any time, day or night", ("53.7445", "-0.2750")),
    ("Teesside depot", "Middlesbrough", "Unit 7, Bessemer Way", "Middlesbrough TS2 1YZ",
     "Monday to Friday, 6am to 4pm", "Spares counter: Saturday, 7am to noon", ("54.5873", "-1.2452")),
    ("Regional office", "Leeds", "Third floor, 18 Wellington Street", "Leeds LS1 4YX",
     "Monday to Friday, 8.30am to 5.30pm", "Visits by appointment", ("53.7969", "-1.5564")),
]


def osm(lat, lon):
    """An OpenStreetMap link with a marker, at street level."""
    return "https://www.openstreetmap.org/?mlat=%s&amp;mlon=%s#map=16/%s/%s" % (lat, lon, lat, lon)


def detail(name, text, extra=""):
    return paragraph(text, extra_class=("industry-locations__detail %s %s" % (icon(name), extra)).strip())


def site(role, town, street, town_line, hours, note, where):
    return column(group("\n".join([
        kicker(t(role)),
        heading(t(town), level=3, size="x-large"),
        detail("map-pin", "%s<br>%s" % (t(street), t(town_line))),
        detail("phone", "<?php echo wp_kses_post( %s ); ?>" % PHONE_LINK),
        detail("clock", "%s<br>%s" % (t(hours), t(note))),
        detail("map", '<a href="%s">%s</a>' % (osm(*where), t("View on OpenStreetMap")),
               extra="industry-locations__map"),
    ]), layout="default", extra_class="industry-locations__site"))


def build():
    head = section_head(t("Where to find us"),
                        t("Head office and works in Hull, a depot on Teesside and a regional office in Leeds."))
    write("locations", "Locations: three sites",
          section(head + "\n" + columns([site(*s) for s in SITES], gap="40"), anchor="locations",
                  extra_class="industry-locations"),
          categories=SECTIONS, keywords=["locations", "offices", "address", "opening hours", "contact", "map"],
          description="Three sites in cards: address, phone, opening hours and a link to the map for each.")
