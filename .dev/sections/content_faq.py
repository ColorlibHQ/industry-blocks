"""FAQ: the questions an industrial client asks before hiring a contractor.

Two patterns share the same seven questions:

- `faq-centred`  the questions in one column under a centred heading (surface ground)
- `faq-split`    a heading, an introduction and a button beside the questions (base ground)

Every question is a core/details block, so it opens and closes with no
JavaScript, from the keyboard as well as the mouse, and an editor can add one
with the ordinary Details block. The rules, the plus/minus and the focus ring
are drawn by .dev/css/content-faq.css from the palette.

There is deliberately no FAQPage structured data: Google shows FAQ rich results
only for authoritative government and health sites, and the theme leaves schema
to SEO plugins.
"""

import json

from sectionlib import (PHONE_LINK, SECTIONS, button, buttons, column, columns, group, heading,
                        home, kicker, paragraph, section, section_head, t, tf, write)

# (question, answer). Plain British English, one firm's answers: the contractor
# on the docks in Hull with a depot in Middlesbrough and an office in Leeds.
FAQ = [
    ("How quickly can you get an engineer to site?",
     "Breakdown calls are answered by an engineer, not a call centre, day and night, and most sites in "
     "the North of England see one of our vans within four hours. Planned work is booked in within ten "
     "working days of an order."),
    ("What insurance and accreditations do you hold?",
     "We carry £10 million employer's and public liability cover and £5 million professional indemnity. "
     "Our management systems are certified to ISO 9001, ISO 14001 and ISO 45001, our structural steelwork "
     "to BS EN 1090 execution class 2, and our welders are qualified to BS EN ISO 9606. We send copies with "
     "every tender."),
    ("Can you work on a live site or during a shutdown?",
     "Most of our work happens around running plant. We plan to your production calendar, work nights, "
     "weekends and bank holidays, and follow your permit-to-work system. For a planned shutdown we book "
     "crews, cranes and spares weeks ahead and agree an hour-by-hour plan with your engineers."),
    ("What warranty do you give?",
     "Twelve months on our workmanship from the day of handover, and the manufacturer's warranty on any "
     "equipment we supply, which we claim on your behalf. Design and build projects carry a twelve-month "
     "defects period, with a free inspection visit before it ends."),
    ("Who takes responsibility for the design?",
     "When we design it, we do: a chartered engineer signs off every calculation and drawing, and our "
     "professional indemnity insurance stands behind them. When your consultant designs it, we build to "
     "their drawings and tell you before fabrication if anything will not work. Under CDM 2015 we can act "
     "as principal designer, principal contractor or both."),
    ("Which areas do you cover?",
     "Day-to-day work across the North of England and the Midlands, from our works in Hull, our depot in "
     "Middlesbrough and our office in Leeds. For projects and planned shutdowns we work anywhere in the UK."),
    ("How do you price a job?",
     "After a site survey you get a fixed price for defined work, broken down into labour, materials and "
     "plant hire so you can see where the money goes. Breakdowns and small works are charged at day rates "
     "we publish every April, and larger projects can be priced as a target cost with open-book accounting."),
]


def details(summary, inner, open_=False):
    """A core/details block. normalize-blocks.mjs re-serialises it as the editor would."""
    data = {"showContent": True} if open_ else {}
    attrs = " " + json.dumps(data, separators=(",", ":")) if data else ""
    return ('<!-- wp:details%s -->\n<details class="wp-block-details"%s><summary>%s</summary>%s</details>\n'
            '<!-- /wp:details -->' % (attrs, " open" if open_ else "", summary, inner))


def questions():
    """The seven questions, the first open so a visitor sees what an answer looks like."""
    return "\n".join(details(t(q), paragraph(t(a)), open_=(i == 0)) for i, (q, a) in enumerate(FAQ))


def contact_line(text):
    """'…send us a message or call +44…' with the contact page and the phone as arguments."""
    return tf(text, "esc_url( home_url( '/contact/' ) )", PHONE_LINK,
              note="%1$s: link to the contact page. %2$s: the phone number, as a link.")


def build():
    head = section_head(t("Questions we are asked most"),
                        t("Straight answers for plant managers, buyers and project directors."))
    items = group(questions(), layout="constrained", content_size="800px", extra_class="industry-faq__list")
    more = paragraph(contact_line('Something we have not covered? <a href="%1$s">Send us a message</a> '
                                  'or call %2$s.'),
                     align="center", extra_class="industry-faq__more")
    write("faq-centred", "FAQ: questions in one column",
          section("\n".join([head, items, more]), background="surface", anchor="faq",
                  extra_class="industry-faq industry-faq--centred"),
          categories=SECTIONS, keywords=["faq", "questions", "answers", "accordion", "details"],
          description="Seven questions a client asks before hiring a contractor, each opening in place "
                      "under a centred heading, with a line to the contact page beneath.")

    intro = group("\n".join([
        kicker(t("Questions and answers")),
        heading(t("What clients ask us first"), level=2),
        paragraph(t("Plant managers and buyers ask the same handful of questions before they put a "
                    "contractor on their tender list. Here are our answers.")),
        paragraph(contact_line('Something else? <a href="%1$s">Send us a message</a> or call '
                               '%2$s and an engineer will answer.'),
                  extra_class="industry-faq__more"),
        buttons([button(t("Ask a question"), home("/contact/"))]),
    ]), layout="constrained", gap="30", extra_class="industry-faq__intro")
    items = group(questions(), layout="default", extra_class="industry-faq__list")
    write("faq-split", "FAQ: heading beside the questions",
          section(columns([column(intro, width="41.66%"), column(items, width="58.33%")], gap="60"),
                  anchor="faq", extra_class="industry-faq industry-faq--split"),
          categories=SECTIONS, keywords=["faq", "questions", "answers", "accordion", "details"],
          description="A heading, a short introduction and a button on the left; seven questions that "
                      "open in place on the right.")
