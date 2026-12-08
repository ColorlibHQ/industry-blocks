"""Timeline: the firm's milestones, 1984 to today.

One pattern, `timeline`, on the surface ground. Each milestone is a group of
three blocks (the year, an h3, a line of copy), so adding one is duplicating a
group and changing its words. .dev/css/content-timeline.css draws the
brand-colour rule and the markers from those groups: the year sits left of the
rule on a desktop and above the title on a phone, and the last milestone's
marker is filled, so "today" reads as where the line has got to.
"""

from sectionlib import SECTIONS, group, heading, paragraph, section, section_head, t, write

# (year, title, text). The year is a figure and is not translated; "Today" is.
MILESTONES = [
    ("1984", "Founded on the docks",
     "Two pipe fitters rent a lock-up on Dock Road and take on repairs for the ships and warehouses "
     "around them."),
    ("1989", "Our own fabrication shop",
     "We take over the old cooperage next door and fit it out for steel, so our work stops waiting on "
     "anyone else's schedule."),
    ("1996", "ISO 9001 certification",
     "Our quality system is certified to ISO 9001, and our first framework contract with a water utility "
     "follows within the year."),
    ("2003", "Our hundredth employee",
     "An apprentice welder becomes the hundredth person on the payroll. Today she runs the fabrication shop."),
    ("2011", "The Humber bank tank farm",
     "Our largest contract then: twelve process tanks, a pipe bridge and four kilometres of pipework for a "
     "chemical plant, built while the old plant kept running."),
    ("2019", "A renewables division",
     "Our own team for rooftop and ground-mounted solar, battery rooms and substations, and for the wind "
     "turbine supply chain on the Humber."),
    (None, "640 people on three sites",
     "Engineers, welders, electricians and project managers in Hull, Middlesbrough and Leeds, and still one "
     "engineer on every job from the first survey to the handover."),
]


def milestone(year, title, text):
    return group("\n".join([
        paragraph(year if year else t("Today", note="The last point of the company timeline: the present day."),
                  extra_class="industry-timeline__year"),
        heading(t(title), level=3, size="large"),
        paragraph(t(text)),
    ]), layout="default", extra_class="industry-timeline__item")


def build():
    head = section_head(t("Four decades on the docks"),
                        t("Milestones from a lock-up on Dock Road to three sites across the North."))
    line = group("\n".join(milestone(*m) for m in MILESTONES), layout="default",
                 extra_class="industry-timeline__line")
    write("timeline", "Timeline: milestones since 1984",
          section(head + "\n" + line, background="surface", anchor="history",
                  extra_class="industry-timeline"),
          categories=SECTIONS, keywords=["timeline", "history", "milestones", "about", "story"],
          description="Seven milestones from 1984 to today on a brand-colour rule, the year beside each on "
                      "a desktop and above it on a phone.")
