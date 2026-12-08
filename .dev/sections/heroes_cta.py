"""Call-to-action bands (Industry 1.1).

- cta-brand   the brand band: the `accent` ground with its `on-accent` words, a
              headline, a button and the breakdown line.
- cta-photo   a darkened photograph, a headline and two buttons.

`brand` is decoration only and carries no text in any palette, so the band
that is "the brand colour" is the `accent` ground: `on-accent` on `accent` is
audited at 4.5:1 in all eight palettes and in dark mode, which makes it the one
pair that can carry words. The button on it turns over (an `on-accent` fill and
an `accent` label, the same audited pair), because an `accent` button on an
`accent` ground vanishes. The colours are set in .dev/css/heroes-cta.css, not as
preset classes: those carry !important and would freeze the hover.
"""

from sectionlib import (PHONE_LINK, SECTIONS, button, buttons, column, columns, cover, group, heading,
                        home, icon, paragraph, t, tf, write)

CTA = ["call-to-action"]


def build_brand():
    pitch = "\n".join([
        heading(t("Planning a shutdown, a new line or a repair?"), level=2, color="on-accent"),
        paragraph(t("Tell us about the job and an engineer will call you back within one working day.")),
    ])
    actions = "\n".join([
        buttons([button(t("Request a quote"), home("/#quote"), extra_class="industry-caps")]),
        paragraph(tf("Breakdown? Call %s, day or night.",
                     PHONE_LINK,
                     note="%s: the phone number, as a link."),
                  extra_class="industry-cta__phone " + icon("phone")),
    ])
    body = columns([
        column(group(pitch, layout="constrained", gap="20"), width="62%", vertical="center",
               extra_class="industry-cta__pitch"),
        column(group(actions, layout="constrained", gap="30"), width="38%", vertical="center",
               extra_class="industry-cta__actions"),
    ], gap="60", vertical="center")
    write("cta-brand", "CTA: brand band",
          group(body, align="full", background="accent", text="on-accent", padding_y="70", layout="constrained",
                extra_class="industry-cta industry-cta--brand"),
          categories=SECTIONS + CTA, keywords=["call to action", "cta", "quote", "phone", "band"],
          description="A band in the brand colour with a headline, a quote button and the breakdown phone "
                      "line, edged with a strip of hazard stripes.")


def build_photo():
    inner = "\n".join([
        heading(t("Have a project on the drawing board?"), level=2, align="center", color="overlay"),
        paragraph(t("Send us the drawings, or a few lines about the site. An engineer will visit, measure up "
                    "and come back with a fixed price."), align="center", color="overlay"),
        buttons([
            button(t("Request a quote"), home("/#quote"), extra_class="industry-caps"),
            button(t("Talk to an engineer"), home("/contact/"), style="industry-outline", extra_class="industry-caps"),
        ], align="center", gap="30"),
    ])
    write("cta-photo", "CTA: photograph",
          cover(group(inner, layout="constrained", content_size="730px", gap="30"), "feedback", dim=70,
                padding_y="80", focal=(0.5, 0.45), extra_class="industry-cta industry-cta--photo"),
          categories=SECTIONS + CTA, keywords=["call to action", "cta", "quote", "contact", "photograph"],
          description="A headline, a line of copy and two buttons, centred on the darkened foundry.")


def build():
    build_brand()
    build_photo()
