"""Careers: open roles, what every job comes with, apprenticeships, and the page.

Grounds: the roles are on `base`, the benefits on `surface`, the apprenticeships
split on `base`. Page: careers stacks roles (base), the counters (photograph),
benefits (surface) and apprenticeships (base), so no two neighbours share one,
and the page banner above (photograph) and the footer below (dark) differ too.

Every Apply button goes to the contact page and says only "Apply". The role's
h3 just above it, in the same card, gives the link its purpose in context
(WCAG 2.4.4, technique H80). The label stays one plain run of text on purpose:
core/button has no aria-label, and a hidden "Apply for the ... role" span beside
the visible word broke as soon as anyone edited the label, because the caret
lands between the two spans.
"""

import json

from sectionlib import (EMAIL_LINK, SECTIONS, button, buttons, column, columns, flex_row, group, heading, home, icon,
                        image, kicker, paragraph, register_page, section, section_head, t, ta, tf, write)

# (title, where, hours and contract, pay, one line)
ROLES = [
    ("Mechanical fitter", "Hull and client sites", "Full time, permanent", "£36,000 to £40,000 a year",
     "Installing and servicing pumps, compressors and conveyors, in our workshop and on clients' sites."),
    ("Coded pipe welder", "Fabrication shop, Hull", "Full time, days", "£20 to £22 an hour",
     "TIG and stick welding of carbon and stainless pipework to coded procedures, mostly in the shop."),
    ("Electrical and instrument technician", "Sites across Yorkshire", "Full time, permanent",
     "£40,000 to £46,000 a year",
     "Wiring, testing and fault-finding on motors, panels and process instruments, from install to handover."),
    ("Shift maintenance engineer", "Client site, East Yorkshire", "Four on, four off, 12-hour shifts",
     "£48,000 a year with shift allowance",
     "Planned and breakdown maintenance on a food factory's production lines, in a resident team of six."),
    ("Project engineer", "Hull office and sites", "Full time, hybrid", "£50,000 to £58,000 a year",
     "Running plant-room and piping jobs from survey to handover, with one site manager beside you."),
]

BENEFITS = [
    ("certificate", "Training in work time",
     "Courses, tickets and renewals are paid for and booked in working hours, never on your days off."),
    ("school", "Apprenticeships",
     "Four-year apprenticeships in fitting, welding and electrical work, for school leavers and career "
     "changers alike."),
    ("truck", "Tools and a van",
     "A full tool kit when you start, and a company van for site roles, fuelled and insured."),
    ("pig-money", "Pension and life cover",
     "We pay 6 per cent of your salary into your pension, and life cover pays four times your salary."),
    ("calendar-time", "Shift patterns",
     "Rotas posted eight weeks ahead, and overtime paid at time and a half, offered fairly and never assumed."),
    ("heart-handshake", "Health and time off",
     "25 days' holiday plus bank holidays, a health cash plan and free eye tests."),
]

CHECKS = [
    "Paid from your first day, with a rise every year",
    "College fees, tools and workwear paid for",
    "A mentor who served the same apprenticeship here",
    "A permanent job offer when you qualify",
]


def checklist(items, extra_class):
    """A core/list of plain items; normalize-blocks.mjs canonicalises it."""
    data = json.dumps({"className": extra_class}, separators=(",", ":"))
    lis = "\n\n".join('<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->' % item for item in items)
    return '<!-- wp:list %s -->\n<ul class="wp-block-list %s">%s</ul>\n<!-- /wp:list -->' % (data, extra_class, lis)


def fact(text, name, note):
    """One line of a role's facts, behind its icon."""
    return paragraph(t(text, note=note), size="small", extra_class="industry-careers__fact " + icon(name))


def role(title, place, hours, pay, summary):
    text = group("\n".join([
        heading(t(title), level=3, size="large", extra_class="industry-careers__title"),
        flex_row("\n".join([
            fact(place, "map-pin", "Where an open role is based."),
            fact(hours, "clock", "An open role's hours and contract."),
            fact(pay, "coin-pound", "An open role's pay."),
        ]), gap="40", extra_class="industry-careers__facts"),
        paragraph(t(summary), extra_class="industry-careers__summary"),
    ]), layout="default", gap="20", extra_class="industry-careers__text")
    apply = buttons([button(t("Apply", context="Button on an open role"), home("/contact/"),
                            extra_class="industry-careers__apply")])
    return flex_row(text + "\n" + apply, justify="space-between", gap="40", extra_class="industry-careers__role")


def build_roles():
    head = section_head(t("Open roles"),
                        t("Every application is read by the manager you would work for."))
    cv = tf("No role that fits? Send your CV to %s and tell us what you do best.",
            EMAIL_LINK,
            note="%s: the email address CVs go to, as a link.")
    inner = "\n".join([
        head,
        group("\n".join(role(*r) for r in ROLES), layout="default", gap="30", extra_class="industry-careers__roles"),
        paragraph(cv, align="center", extra_class="industry-careers__cv"),
    ])
    write("careers-roles", "Careers: open roles",
          section(inner, anchor="open-roles", extra_class="industry-careers industry-careers--roles"),
          categories=SECTIONS, keywords=["careers", "jobs", "vacancies", "recruitment"],
          description="Five open roles, each a bordered card with the title, where it is based, the hours and "
                      "contract, the pay, one line, and an Apply button to the contact page.")


def build_benefits():
    def item(name, title, text):
        return column(group("\n".join([
            paragraph("", extra_class="industry-careers__tile " + icon(name), placeholder=" "),
            heading(t(title), level=3, size="large"),
            paragraph(t(text)),
        ]), layout="default", gap="20", extra_class="industry-careers__benefit"))

    rows = "\n".join(columns([item(*b) for b in BENEFITS[i:i + 3]], gap="40") for i in (0, 3))
    head = section_head(t("Why work here"), t("What comes with every job here, from the shop floor to the drawing office."))
    write("careers-benefits", "Careers: why work here",
          section(head + "\n" + group(rows, layout="default", gap="60", extra_class="industry-careers__benefits"),
                  background="surface", anchor="why-work-here", extra_class="industry-careers industry-careers--benefits"),
          categories=SECTIONS, keywords=["careers", "benefits", "jobs", "icons"],
          description="Six benefits in two rows of three, each under a square icon tile in the button colour.")


def build_apprenticeships():
    text = "\n".join([
        kicker(t("Apprenticeships")),
        heading(t("Learn a trade on the docks"), level=2),
        paragraph(t("Four years to a qualified trade, learned on working plant rather than from a textbook."),
                  extra_class="industry-lede"),
        paragraph(t("Every September we take on twelve apprentices in mechanical fitting, welding and electrical "
                    "maintenance. You spend four days a week with our crews and one at college. Most of our "
                    "supervisors started this way, and so did our managing director.")),
        checklist([t(c) for c in CHECKS], "industry-careers__checks"),
        buttons([button(t("Apply for an apprenticeship"), home("/contact/"))]),
    ])
    photo = image("team-apprentice", ta("A young woman in an orange high-visibility vest, safety glasses pushed up "
                                        "and a yellow hard hat under her arm"),
                  ratio="4/5", extra_class="industry-careers__photo")
    write("careers-apprenticeships", "Careers: apprenticeships",
          section(columns([
              column(photo, width="41.66%", vertical="center"),
              column(group(text, layout="default", gap="30", extra_class="industry-careers__apprentice-text"),
                     width="58.33%", vertical="center"),
          ], gap="60", vertical="center"), anchor="apprenticeships",
              extra_class="industry-careers industry-careers--apprenticeships"),
          categories=SECTIONS, keywords=["careers", "apprenticeships", "training", "jobs"],
          description="A photograph of an apprentice beside what the apprenticeship pays and teaches, a "
                      "checklist and an Apply button to the contact page.")


def build():
    build_roles()
    build_benefits()
    build_apprenticeships()
    register_page("page-careers", "Page: careers",
                  ["careers-roles", "counters", "careers-benefits", "careers-apprenticeships"],
                  description="Open roles, the company in four figures, what every job comes with, and "
                              "the apprenticeships.")
