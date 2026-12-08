"""Example section module. Inactive: files starting with `_` are skipped.

Copy to `.dev/sections/<feature>.py` (no underscore) to activate.
"""

from sectionlib import (SECTIONS, columns, column, group, heading, paragraph,
                        register_page, section, section_head, write)


def build():
    def item(title, text):
        return column(group("\n".join([heading(title, level=3, size="large"), paragraph(text)]),
                            layout="constrained", gap="30"))

    inner = section_head("Example heading", "One line beneath it.")
    write("example", "Example: two cards",
          section(inner + "\n" + columns([item("One", "First."), item("Two", "Second.")], gap="40"),
                  anchor="example"),
          categories=SECTIONS, keywords=["example"],
          description="Two cards under a section heading.")
    register_page("page-example", "Page: example", ["example"])
