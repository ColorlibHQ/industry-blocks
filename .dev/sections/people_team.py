"""Team: the key contacts, four people a client or a candidate can write to.

One shoot (Kindel Media on Pexels), cropped 4:5 with the eyes on one line, so
the four portraits read as one row. Each card is a portrait on a brand rule, the
name, the role, one line and an email link. Names, the address and the first
name inside the link are not translated; everything else is.
"""

from sectionlib import (EMAIL_HREF, SECTIONS, column, columns, group, heading, icon, image, paragraph, section,
                        section_head, t, ta, tf, write)

# (image, name, first name for the link, role, line, alt text)
PEOPLE = [
    ("team-1", "Ruth Asante", "Ruth", "Managing director",
     "Started here as an apprentice fitter in 1996 and has run the company since 2017.",
     "A woman in a yellow hard hat and a high-visibility vest, looking straight at the camera"),
    ("team-2", "Claire Whitfield", "Claire", "Head of engineering",
     "Chartered mechanical engineer. Signs off every design before it goes to the fabrication shop.",
     "A smiling woman in a white hard hat and an orange high-visibility vest"),
    ("team-3", "Abena Owusu", "Abena", "Health and safety manager",
     "Writes the safety plan for every site, and can stop any job she is not happy with.",
     "A woman in a yellow hard hat and a green neck scarf, turned towards the camera"),
    ("team-4", "Joy Adeyemi", "Joy", "Estimating lead",
     "Prices enquiries from drawings or a site survey, usually within five working days.",
     "A smiling woman with short dark hair in a yellow high-visibility vest"),
]


def person(slug, name, first, role, line, alt):
    link = '<a href="%s">%s</a>' % (EMAIL_HREF, tf(
        "Email %s", "'%s'" % first, html=False,
        note="%s: the first name of the person the email link writes to."))
    return column(group("\n".join([
        image(slug, ta(alt), ratio="4/5", extra_class="industry-team__photo"),
        heading(name, level=3, size="large", extra_class="industry-team__name"),
        paragraph(t(role, note="A job title on the team's key contacts."), size="small",
                  extra_class="industry-team__role"),
        paragraph(t(line), extra_class="industry-team__line"),
        paragraph(link, extra_class="industry-team__contact " + icon("mail")),
    ]), layout="default", gap="20", extra_class="industry-team__card"))


def build():
    head = section_head(t("Key contacts"),
                        t("The people who answer for the work, from the first price to the final inspection."))
    write("team-contacts", "Team: key contacts",
          section(head + "\n" + columns([person(*p) for p in PEOPLE], gap="40", extra_class="industry-team__grid"),
                  anchor="key-contacts", extra_class="industry-team"),
          categories=SECTIONS, keywords=["team", "people", "staff", "contacts", "about"],
          description="Four people, each a portrait on a brand-colour rule with a name, a role, one line and "
                      "an email link. Four across on a desktop, two by two on a tablet, a row each on a phone.")
