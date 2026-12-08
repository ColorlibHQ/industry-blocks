"""Safety record: four figures and a one-line commitment on the `accent` ground.

The figures are the counters' own blocks (`industry-counter__number`), so they
count up as they come into view and an owner edits them the same way. The
counters band sits on a dark photograph; this one is the palette's accent, the
colour of a hi-vis jacket in the default palette, so the two never look like
the same section twice. Everything on it is `on-accent`, the pair the palette
audit already holds at AA in all eight palettes and in dark mode, and the discs
turn over: an `on-accent` disc with accent figures.
"""

from sectionlib import SECTIONS, column, columns, group, paragraph, section_head, t, write

# Every figure is one that grows as the record gets better, because each one
# counts up from zero on the page: an injury rate counting up reads as injuries
# rising.
FIGURES = [
    ("3.2m", "Hours worked since our last lost-time injury"),
    ("4,600", "Near misses reported by our crews last year"),
    ("98%", "Near-miss reports closed out within seven days"),
    ("6,200", "Hours of safety training last year"),
]


def figure(number, label):
    return column(group("\n".join([
        paragraph(number, align="center", extra_class="industry-counter__number"),
        paragraph(t(label, note="Label under a safety figure, such as 3.2m or 98%."), align="center",
                  color="on-accent", extra_class="industry-counter__label"),
    ]), layout="constrained", gap="30", extra_class="industry-counter"))


def build():
    head = section_head(
        t("Everyone goes home safe, every day"),
        t("Every one of our 640 people can stop a job they think is unsafe, and is thanked for it."),
        color="on-accent", blurb_color="on-accent")
    write("safety-record", "Safety record: four figures and a commitment",
          group(head + "\n" + columns([figure(*f) for f in FIGURES], gap="40", extra_class="industry-counters"),
                align="full", background="accent", padding_y="80", anchor="safety",
                extra_class="industry-safety"),
          categories=SECTIONS, keywords=["safety", "health and safety", "counters", "figures", "trust"],
          description="A safety commitment over four figures in ringed discs on the accent ground: hours "
                      "without a lost-time injury, near misses reported and closed out, and training. The "
                      "figures count up when scrolled into view.")
