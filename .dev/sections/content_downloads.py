"""Downloads: the documents a buyer asks for before putting a contractor on a list.

One pattern, `downloads`, on the base ground: five documents, each a row with a
file-type icon, a title, one line on what is inside, the type and size, and a
button.

Where the buttons point. A core/file block needs a real file, and a theme has
no business shipping a made-up company's brochure as a PDF; an empty File block
is a placeholder in the editor and a "#" link goes nowhere. So each button is
"Request a copy" and opens the contact form, which works on a fresh install
(it mails the site's admin address). Sending documents on request is also how
many contractors prefer to hand out insurance and quality paperwork, since it
tells them who is asking. Once an owner has the PDF, they upload it to the
Media Library and point the button at it (or swap the row's button for a File
block); the icon, the size label and the row stay as they are.
"""

from sectionlib import (SECTIONS, button, buttons, group, heading, home, icon, paragraph, section,
                        section_head, t, write)

# (icon, title, what is inside, type and size)
DOCUMENTS = [
    ("file-type-pdf", "Company brochure",
     "Who we are, the sectors we build for and a dozen recent projects, in 24 pages.", "PDF, 4.8 MB"),
    ("file-type-pdf", "Capability statement",
     "Two pages for a tender file: services, capacity, plant, insurance and key people.", "PDF, 1.2 MB"),
    ("file-type-pdf", "Health and safety policy",
     "Our signed policy statement, how we organise safety on site, and five years of accident figures.",
     "PDF, 860 KB"),
    ("file-type-zip", "Quality certificates",
     "Current ISO 9001, ISO 14001 and ISO 45001 certificates, with our steelwork and welding approvals.",
     "ZIP, 3.1 MB"),
    ("file-type-pdf", "Sample method statement",
     "A real method statement from a pump replacement, names removed, to show how we plan work.",
     "PDF, 1.6 MB"),
]


def document(name, title, text, meta):
    return group("\n".join([
        group("\n".join([
            heading(t(title), level=3, size="large"),
            paragraph(t(text)),
            paragraph(t(meta, note="File type and size of a downloadable document."), size="small",
                      extra_class="industry-downloads__meta"),
        ]), layout="default", extra_class="industry-downloads__text"),
        buttons([button(t("Request a copy"), home("/contact/#industry-form-contact"), style="industry-outline")]),
    ]), layout="default", extra_class="industry-downloads__item " + icon(name))


def build():
    head = section_head(t("Documents for your tender pack"),
                        t("Ask for any of these and we will email it the same working day."))
    rows = group("\n".join(document(*d) for d in DOCUMENTS), layout="constrained", content_size="900px",
                 extra_class="industry-downloads__list")
    write("downloads", "Downloads: five documents",
          section(head + "\n" + rows, anchor="downloads", extra_class="industry-downloads"),
          categories=SECTIONS, keywords=["downloads", "documents", "brochure", "certificates", "files", "pdf"],
          description="Five documents in ruled rows, each with a file-type icon, its size and a button that "
                      "asks for a copy through the contact form.")
