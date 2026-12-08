"""Case study and service detail: two whole pages and the sections they stack.

Case study (industry/page-case-study) tells the biomass boiler house from the
projects mosaic and the reviews as a page: the theme's page banner with the
project's name as the page's h1, the key facts beside a summary, the brief,
the work and the result, three figures on the dark ground, a gallery that
opens in core's lightbox (the project's own photograph among them), the
client's words and a call to request a quote. Its banner carries the h1, so
the page goes on the "Page without banner" template.

Service detail (industry/page-service-detail) is planned maintenance: an
introduction beside a photograph, what a plan includes (a list with icons on
the dark ground), the theme's own process steps and sector cards, a few
questions in core/details, and a call to book a survey. It sits under the
default page template's banner, which carries the page title as the h1.

Grounds alternate down both pages, footer included:
  case study      photograph, base, surface, dark, base, surface, photograph | dark footer
  service detail  (banner) base, dark, surface (process), base (sectors), surface, photograph | dark footer

Every class starts industry-case-study or industry-service-detail; the CSS is
.dev/css/casestudy-pages.css. Photographs are the theme's own; nothing new.
"""

import json

from sectionlib import (PHONE_LINK, SECTIONS, button, buttons, column, columns, cover, eyebrow,
                        flex_row, group, heading, home, icon, image, kicker, paragraph, register_page,
                        section, section_head, t, ta, tf, write)


# ---------------------------------------------------------------------------
# Block shapes sectionlib has no helper for. Written as core's save() writes
# them; normalize-blocks.mjs re-serialises them anyway.
# ---------------------------------------------------------------------------
def _attrs(data):
    return " " + json.dumps(data, separators=(",", ":"), ensure_ascii=False) if data else ""


def list_block(items, extra_class=None):
    """A core/list of core/list-item blocks. `items` are (inner HTML, item class or None)."""
    out = []
    for html, cls in items:
        data = {"className": cls} if cls else {}
        out.append('<!-- wp:list-item%s -->\n<li%s>%s</li>\n<!-- /wp:list-item -->'
                   % (_attrs(data), ' class="%s"' % cls if cls else "", html))
    data = {"className": extra_class} if extra_class else {}
    return '<!-- wp:list%s -->\n<ul class="wp-block-list%s">%s</ul>\n<!-- /wp:list -->' % (
        _attrs(data), " " + extra_class if extra_class else "", "\n".join(out))


def quote_block(text, citation, extra_class):
    """A core/quote: the words as a paragraph, the citation in <cite>."""
    return ('<!-- wp:quote%s -->\n<blockquote class="wp-block-quote %s">%s<cite>%s</cite></blockquote>\n'
            '<!-- /wp:quote -->' % (_attrs({"className": extra_class}), extra_class, paragraph(text), citation))


def details_block(summary, answer):
    """A core/details: the question is the summary, the answer a paragraph inside."""
    return ('<!-- wp:details -->\n<details class="wp-block-details"><summary>%s</summary>%s</details>\n'
            '<!-- /wp:details -->' % (summary, paragraph(answer)))


def call_line(text, note, extra_class):
    """A line under a call to action with the phone number as a link."""
    return paragraph(tf(text, PHONE_LINK, note=note),
                     align="center", color="overlay", extra_class=extra_class)


def cta(slug, title, photo, head, text, label, url, call, call_note, extra_class, keywords, description):
    """The closing band: a heading, a line, one button and the phone, on a darkened photograph.

    Dimmed 70 on `dark`, as the counters and the reviews bands are, so the
    white words and the button's pale hairline measure the same way there."""
    inner = "\n".join([
        heading(t(head), level=2, align="center", color="overlay"),
        paragraph(t(text), align="center", color="overlay"),
        buttons([button(t(label), url, extra_class="industry-caps")], align="center"),
        call_line(call, call_note, extra_class + "__call"),
    ])
    write(slug, title,
          cover(group(inner, layout="constrained", content_size="730px", gap="30"), photo, dim=70,
                min_height=None, padding_y="80", extra_class=extra_class),
          categories=SECTIONS, keywords=keywords, description=description)


# ---------------------------------------------------------------------------
# Case study: the biomass boiler house
# ---------------------------------------------------------------------------
PROJECT = "Biomass boiler house"

FACTS = [
    ("Client", "Renewable heat developer"),
    ("Sector", "Energy and renewables"),
    ("Location", "East Riding of Yorkshire"),
    ("Duration", "44 weeks, two ahead of programme"),
    ("Contract value", "£6.8 million"),
    ("Scope", "Design, steelwork, boiler and fuel store, heat main and controls"),
]

STORY = [
    ("The brief", [
        "Replace two factories' ageing gas boilers with one biomass plant that could be built beside a "
        "working site, run through the night without an operator and be supplying heat before the first "
        "cold month of the year.",
        "The site was a sloping field with a drainage ditch along one side and a busy road along another, "
        "and neither factory could lose heat while its old boilers were switched off.",
    ], []),
    ("What we did", [
        "Our engineers designed the building around the boiler maker's layout, and our fabrication shop on "
        "the docks made the steel frame, the fuel-store walls and the flue in the order they would go up.",
    ], [
        "Designed the foundations, the building and its steel frame in-house",
        "Fabricated 310 tonnes of steelwork and the 32-metre flue in our own shop",
        "Installed the 9 MW boiler, the moving-floor fuel store and the ash handling",
        "Laid 1.6 km of pre-insulated heat main to both factories",
        "Commissioned the plant and trained the client's operators",
    ]),
    ("The result", [
        "The boiler house was handed over in week 44 of a 46-week programme. Both factories changed over to "
        "biomass heat on the same weekend, one after the other, without losing a shift.",
        "The plant burns around 14,000 tonnes of locally grown wood chip a year, and our maintenance team has "
        "looked after it since the day it was handed over.",
    ], []),
]

# The figure, whether it carries a word that needs translating, and its label.
FIGURES = [
    ("9 MW", False, "Of heat from one boiler, for both factories"),
    ("2 weeks", True, "Ahead of a 46-week programme"),
    ("0", False, "Lost-time incidents in 61,000 hours on site"),
]

# In the order the job ran: the shop, the site, the plant room. The middle one
# is the project's own photograph (project-5, the mosaic's biomass boiler
# house, with the mosaic's alt text): at 720 x 760 it is exactly the tiles'
# 360/380 at twice their size, so it stays sharp here, where a full-width
# banner would enlarge it. The other two are photographs no other project in
# the theme claims. The cranes (project-6) are the harbourside hub's, in the
# projects mosaic and the blog alike.
PHOTOS = [
    ("film", "A welder in an orange mask working on a steel drum, blue smoke rising beside him",
     "Fabrication", "Flue sections, welded in our shop"),
    ("project-5", "A blue steel boiler house under construction beside a green field",
     "Steelwork", "The boiler house frame going up"),
    ("sector-1", "Blue pumps in a row along a pump-house floor, with yellow-lagged pipes overhead",
     "Plant room", "Pumps and lagged heat mains"),
]

QUOTE = ("We gave them a field and a planning consent, and less than a year later both factories were running "
         "on our heat. I had one engineer to call, a report every Friday and no surprises, and the boiler "
         "house was handed over two weeks early.")


def build_case_study():
    # Banner: the theme's page banner (.industry-banner), on the photograph and
    # dim every other banner uses (hero, 1920 wide, dimmed 50). The project's
    # own photograph is 720 wide: stretched across a full-width banner it was
    # enlarged 2x at 1440 and 2.7x at 1920 and looked soft, so it is in the
    # gallery instead, at its own size.
    crumbs = flex_row("\n".join([
        paragraph('<a href="%s">%s</a>' % (home("/"), t("Home", context="Breadcrumb label")), color="overlay",
                  extra_class="industry-breadcrumb__home"),
        paragraph('<a href="%s">%s</a>' % (home("/projects/"), t("Projects", context="Breadcrumb label")),
                  color="overlay", extra_class="industry-case-study__crumb"),
        paragraph(t(PROJECT), color="overlay"),
    ]), justify="center", gap="30", wrap="wrap", extra_class="industry-breadcrumb")
    inner = "\n".join([
        eyebrow(t("Case study"), align="center", color="overlay"),
        heading(t(PROJECT), level=1, align="center", color="overlay"),
        crumbs,
    ])
    write("case-study-banner", "Case study: photograph banner",
          cover(group(inner, layout="constrained", gap="20"), "hero", dim=50, min_height=356,
                extra_class="industry-banner industry-case-study-banner"),
          categories=SECTIONS, keywords=["case study", "banner", "project", "title"],
          description="The project's name as the page heading on the theme's page banner, under a Case "
                      "study label, with a breadcrumb back to the projects. It carries the page's h1: use "
                      "it on a page set to the Page without banner template.")

    # Summary beside the key facts (base).
    # Label and value split by a <br>, as the contact items are: a space there
    # would show as an indent in the editor, which keeps white space.
    facts = list_block([("<strong>%s</strong><br>%s" % (t(k, context="Case study fact label"), t(v)), None)
                        for k, v in FACTS], "industry-case-study__facts")
    panel = group("\n".join([heading(t("Key facts"), level=3, size="large"), facts]),
                  background="surface", layout="constrained", gap="30",
                  padding={"top": "50", "right": "50", "bottom": "50", "left": "50"},
                  extra_class="industry-case-study__panel")
    text = group("\n".join([
        kicker(t("Design and build for a renewable heat developer")),
        heading(t("Heat for two factories, from a green field in 44 weeks"), level=2),
        paragraph(t("A 9 MW wood-chip boiler house, its fuel store and a buried heat main, designed and built "
                    "under one contract and handed over two weeks early."), extra_class="industry-lede"),
        paragraph(t("The client had planning consent for a boiler house on a field beside two food factories "
                    "in the East Riding, and a contract to heat both of them from the following October. We "
                    "took the job from the first soil survey to the last heat meter: the design, the steel "
                    "frame, the boiler and its fuel handling, the heat main and the controls that let the "
                    "plant run through the night on its own.")),
        paragraph(t("One engineer ran it from start to finish, so the client's project director always had "
                    "one person to call.")),
    ]), layout="constrained", gap="30", extra_class="industry-case-study__intro")
    write("case-study-summary", "Case study: summary and key facts",
          section(columns([column(text, width="66.66%"), column(panel, width="33.33%")], gap="60"),
                  extra_class="industry-case-study-summary"),
          categories=SECTIONS, keywords=["case study", "project", "facts", "summary", "client"],
          description="The project in a few paragraphs beside a panel of key facts: client, sector, "
                      "location, duration, contract value and scope.")

    # The brief, what we did, the result (surface).
    def row(title, paras, items):
        body = [paragraph(t(p)) for p in paras]
        if items:
            body.append(list_block([(t(i), None) for i in items]))
        return columns([
            column(heading(t(title), level=2, size="x-large"), width="33.33%"),
            column(group("\n".join(body), layout="constrained", gap="30"), width="66.66%"),
        ], gap="60", extra_class="industry-case-study__row")

    write("case-study-story", "Case study: brief, work and result",
          section(group("\n".join(row(*r) for r in STORY), layout="constrained", gap="70"),
                  background="surface", extra_class="industry-case-study-story"),
          categories=SECTIONS, keywords=["case study", "project", "brief", "result", "challenge"],
          description="Three rows on the pale ground, each a heading beside its copy: the brief, what we "
                      "did (with a list of the work) and the result.")

    # Three figures on the dark ground.
    def figure(number, words, label):
        return column(group("\n".join([
            paragraph(t(number, note="A result figure: a length of time.") if words else number,
                      color="overlay", extra_class="industry-case-study__figure"),
            paragraph(t(label, note="Label under a result figure, such as 9 MW or 2 weeks.")),
        ]), layout="constrained", gap="30", extra_class="industry-case-study__result"))

    write("case-study-results", "Case study: three result figures",
          group(columns([figure(*f) for f in FIGURES], gap="60"), align="full", background="dark",
                text="on-dark", padding_y="70", layout="constrained", extra_class="industry-case-study-results"),
          categories=SECTIONS, keywords=["case study", "results", "figures", "numbers"],
          description="Three large figures from the job, each under a brand-colour rule with a line that "
                      "explains it, on the dark ground.")

    # Gallery (base): the projects' captioned tiles, opening in core's lightbox.
    # Title and line are split by a <br>, as the key facts are, not by the
    # mosaic's space, which the editor shows as an indent on the second line.
    def photo(slug, alt, title, kind):
        img = image(slug, ta(alt), ratio="360/380", lightbox=True, extra_class="industry-project")
        caption = '<figcaption class="wp-element-caption"><strong>%s</strong><br>%s</figcaption>' % (
            t(title, context="Case study gallery caption"), t(kind))
        return column(img.replace("/></figure>", "/>" + caption + "</figure>"))

    head = section_head(t("On site"),
                        t("From our fabrication shop on the docks to the finished plant room."))
    write("case-study-gallery", "Case study: photograph gallery",
          section(head + "\n" + columns([photo(*p) for p in PHOTOS], gap="40"),
                  extra_class="industry-case-study-gallery"),
          categories=SECTIONS, keywords=["case study", "gallery", "photographs", "lightbox"],
          description="Three captioned photographs from the job, the project's own among them, that "
                      "enlarge on click, as the projects mosaic does.")

    # The client's words (surface).
    citation = "<strong>Marta Kowalczyk</strong><br>%s" % t("Project director, energy developer")
    write("case-study-quote", "Case study: client quote",
          section(group(quote_block(t(QUOTE), citation, "industry-case-study__quote " + icon("quote")),
                        layout="constrained", content_size="830px"),
                  background="surface", extra_class="industry-case-study-quote"),
          categories=SECTIONS, keywords=["case study", "quote", "testimonial", "client"],
          description="One client's words about the job, large and centred under a quote mark, with their "
                      "name and role.")

    cta("case-study-cta", "Case study: request a quote", "feedback",
        "Planning a boiler house, a plant room or a new line?",
        "Tell us what the job is, where it is and when it needs to be done. An engineer will call you back "
        "within one working day to talk it through.",
        "Request a quote", home("/#quote"),
        "Or call us on %s.", "%s: the office phone number, as a link.",
        "industry-case-study-cta", ["case study", "call to action", "quote", "contact"],
        "A heading, a line and a request-a-quote button over a darkened photograph of a foundry, with the "
        "phone number beneath.")

    register_page("page-case-study", "Page: case study", [
        "case-study-banner", "case-study-summary", "case-study-story", "case-study-results",
        "case-study-gallery", "case-study-quote", "case-study-cta",
    ], description="A project told as a page: a photograph banner with the project's name, the key facts beside "
                   "a summary, the brief, the work and the result, three figures, a gallery, the client's "
                   "words and a call to request a quote. Use it on a page set to the Page without banner "
                   "template, since its banner carries the page heading.")


# ---------------------------------------------------------------------------
# Service detail: planned maintenance
# ---------------------------------------------------------------------------
INCLUDED = [
    ("calendar-check", "Scheduled inspections",
     "Every asset on a calendar set by its maker, its duty and its age, with visits booked around your "
     "production plan."),
    ("tool", "Servicing and repairs",
     "Filters, belts, bearings and seals changed on time, and small faults fixed on the same visit when the "
     "part is on the van."),
    ("clipboard-check", "Statutory examinations",
     "Thorough examinations of cranes, hoists and pressure systems arranged and recorded, so the insurer and "
     "the inspector find a complete file."),
    ("package", "Critical spares",
     "A spares list for every critical asset, with the parts that take weeks to arrive held in our stores on "
     "the docks."),
    ("gauge", "Condition monitoring",
     "Vibration readings, thermal images and oil samples that show a bearing or a motor failing weeks before "
     "it stops the line."),
    ("file-text", "A report after every visit",
     "One page: what we did, what we found and what it will cost to put right, with photographs."),
]

FAQ = [
    ("What does a maintenance plan cost?",
     "It depends on how many assets you have and how often they need attention. After the survey you get a "
     "fixed monthly price for the site, with the visits, the reports and the statutory examinations "
     "included, and a schedule of rates for any repairs beyond that."),
    ("How long is the contract?",
     "Plans run for twelve months. After the first year either side can end one with three months' notice, "
     "although most of our maintenance clients have stayed with us for more than five years."),
    ("Can you maintain plant you did not install?",
     "Yes, and most of what we maintain was built by someone else. The survey records every asset, its "
     "condition and its manuals, and where a manual is missing we write the tasks from the maker's data."),
    ("Will the work stop production?",
     "Routine visits are booked around your shifts. Anything that needs an isolation is planned into a "
     "shutdown, a weekend or a quiet night shift, and your shift leader signs off every isolation before "
     "the work starts."),
    ("What happens if something breaks down between visits?",
     "Call the breakdown line, day or night. Plan customers go to the front of the queue, and the engineer "
     "who comes already knows your site."),
]


def build_service_detail():
    # Introduction beside a photograph (base).
    text = group("\n".join([
        kicker(t("Maintenance plans for industrial plant")),
        heading(t("Make breakdowns the exception"), level=2),
        paragraph(t("Scheduled inspections, servicing and spares for pumps, compressors, cranes and conveyors, "
                    "from engineers who know your site."), extra_class="industry-lede"),
        paragraph(t("Helen Carver, a chartered mechanical engineer, runs our planned-maintenance team. Every "
                    "site we look after has a named engineer who walks the plant, keeps the asset register up "
                    "to date and writes a one-page report after every visit: what was done, what was found "
                    "and what it will cost to put right.")),
        paragraph(t("A plan can cover one compressor house or a whole factory, including plant we did not "
                    "build.")),
        buttons([button(t("Book a maintenance survey"), home("/contact/"), extra_class="industry-wide")]),
    ]), layout="constrained", gap="30", extra_class="industry-service-detail__text")
    photo = image("project-4", ta("Copper hydraulic lines fanning out from a brass manifold on a press"),
                  ratio="5/4", extra_class="industry-service-detail__photo")
    write("service-detail-intro", "Service detail: introduction beside a photograph",
          section(columns([column(text, width="50%", vertical="center"),
                           column(photo, width="50%", vertical="center")], gap="60", vertical="center"),
                  extra_class="industry-service-detail-intro"),
          categories=SECTIONS, keywords=["service", "introduction", "about", "maintenance"],
          description="One service introduced: a kicker, a heading, a few paragraphs and a button beside a "
                      "photograph.")

    # What's included: a list with icons (dark).
    items = list_block([("<strong>%s</strong><br>%s" % (t(title), t(text)), icon(name))
                        for name, title, text in INCLUDED], "industry-service-detail__list")
    head = section_head(t("What's included"),
                        t("Every plan covers the same six things. What changes is how often, and for how many "
                          "assets."), color="overlay", blurb_color="on-dark")
    write("service-detail-included", "Service detail: what's included",
          group(head + "\n" + items, align="full", background="dark", text="on-dark", padding_y="80",
                layout="constrained", extra_class="industry-service-detail-included"),
          categories=SECTIONS, keywords=["service", "included", "features", "list", "icons"],
          description="What the service includes, as a list in three columns, each item beside its own icon, "
                      "on the dark ground.")

    # Questions and answers (surface).
    questions = group("\n".join(details_block(t(q), t(a)) for q, a in FAQ), layout="constrained",
                      content_size="830px", extra_class="industry-service-detail__faq")
    head = section_head(t("Questions about maintenance plans"),
                        t("If yours is not here, ask the engineer who comes to survey your site."))
    write("service-detail-faq", "Service detail: questions and answers",
          section(head + "\n" + questions, background="surface", extra_class="industry-service-detail-faq"),
          categories=SECTIONS, keywords=["service", "faq", "questions", "answers"],
          description="Five questions about the service, each opening to its answer, on the pale ground.")

    cta("service-detail-cta", "Service detail: book a survey", "counters",
        "Book a free maintenance survey",
        "An engineer walks your site, lists every asset and its condition, and sends you a fixed monthly "
        "price within ten working days.",
        "Book a survey", home("/contact/"),
        "Something broken down? Call %s, day or night.", "%s: the breakdown line's phone number, as a link.",
        "industry-service-detail-cta", ["service", "call to action", "survey", "contact"],
        "A heading, a line and a button to book a survey over a darkened warehouse, with the breakdown "
        "line's number beneath.")

    register_page("page-service-detail", "Page: service detail", [
        "service-detail-intro", "service-detail-included", "process", "sectors", "service-detail-faq",
        "service-detail-cta",
    ], description="One service in detail: an introduction beside a photograph, what the service includes, how a "
                   "project runs, the sectors it serves, common questions and a call to book a survey. The "
                   "page banner above it shows the page title.")


def build():
    build_case_study()
    build_service_detail()
