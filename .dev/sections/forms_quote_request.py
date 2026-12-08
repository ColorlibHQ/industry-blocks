"""Quote: full request form (patterns/quote-request.php).

The whole quote form, labels showing and the optional link to drawings
included, beside a dark card that says what happens after the button: a call
within one working day, a site survey, a fixed price, and the breakdown line
for anyone whose plant has stopped now.

Ground: base. It sits well after the process steps (surface) on the services
page, or after the pale reviews (surface) on the projects page. Above the
contact section (surface) on the contact page it works too, but puts two
forms on one page with only the map between them. It should not share a page
with about-quote, which already carries the compact quote panel.

Side by side from 960px; under that the card goes under the form
(.dev/css/forms-quote-request.css).

The form is the theme's shortcode, not markup, so it survives being expanded
into a page (see inc/enquiry.php); its layout lives in assets/css/forms.css
and this section's own layout in .dev/css/forms-quote-request.css.
"""

from sectionlib import (PHONE_LINK, SECTIONS, column, columns, group, heading, icon, kicker,
                        paragraph, section, separator, shortcode, t, ta, tf, write)

# The first step names the same person the form's thank-you notice does ("An
# engineer will call or email within one working day", inc/enquiry.php).
STEPS = [
    ("We call within one working day",
     "An engineer rings to talk through the site, the scope and the timing."),
    ("A site survey",
     "The same engineer measures up and sees the plant running, at a time that suits your shifts."),
    ("A fixed price",
     "A written quotation with drawings, a programme and one price that holds."),
]


def steps_list(items):
    """An ordered core/list of the steps, each a bold line and a sentence.

    The line ends in a space and a <br>, not in CSS: the editor shows a space
    that opens a line, and text taken out of the page (an excerpt, a feed)
    loses a line break with no space beside it. Written in the shape core's
    save() writes; normalize-blocks.mjs re-serialises it through the editor
    like every other block here."""
    lis = "\n".join(
        '<!-- wp:list-item -->\n<li><strong>%s</strong> <br>%s</li>\n<!-- /wp:list-item -->' % (t(title), t(text))
        for title, text in items
    )
    return ('<!-- wp:list {"ordered":true,"className":"industry-quote-request__steps"} -->\n'
            '<ol class="wp-block-list industry-quote-request__steps">%s</ol>\n'
            '<!-- /wp:list -->' % ("\n" + lis + "\n"))


def build():
    form = group("\n".join([
        kicker(t("Request a quote")),
        heading(t("Tell us about the job"), level=2),
        paragraph(t("Drawings help, but a few lines about the site, the scope and the timing are enough "
                    "for us to start."), extra_class="industry-lede"),
        shortcode('[industry_form type="quote" layout="full" drawings="yes" button="%s"]'
                  % ta("Request free quote")),
    ]), layout="default", extra_class="industry-quote-request__form")

    breakdown = paragraph(
        "<strong>%s</strong> <br>%s" % (
            t("Breakdown?"),
            tf("Call %s, day or night.", PHONE_LINK,
               note="%s: the breakdown phone number, as a link.")),
        extra_class="industry-quote-request__breakdown " + icon("phone"))

    card = group("\n".join([
        heading(t("What happens next"), level=3, size="x-large", color="overlay"),
        steps_list(STEPS),
        separator(),
        breakdown,
    ]), background="dark", text="on-dark", layout="default",
        padding={"top": "50", "right": "50", "bottom": "50", "left": "50"},
        extra_class="industry-quote-request__next")

    write("quote-request", "Quote: full request form",
          section(columns([
              column(form, width="66.66%"),
              column(card, width="33.33%"),
          ], gap="60"), anchor="quote-request", extra_class="industry-quote-request"),
          categories=SECTIONS, keywords=["quote", "form", "enquiry", "estimate", "contact"],
          description="The full quote request form, with a link to drawings, beside a dark card: "
                      "what happens next and the breakdown phone line.")
