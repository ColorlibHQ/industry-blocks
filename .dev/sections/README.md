# Section modules

Every `.py` file here (sorted by filename, files starting with `_` skipped) is
imported by `build_patterns.py` after the core builders, and its `build()` is
called. A new section or page therefore touches **only its own file**; nobody
edits `build_patterns.py`, so parallel branches never conflict.

## The contract

```python
from sectionlib import SECTIONS, section, section_head, write, register_page

def build():
    write("careers", "Careers: open roles", section(...), categories=SECTIONS,
          keywords=[...], description="...")
    register_page("page-careers", "Page: careers", ["careers", "feedback-light"])
```

- Import helpers from `sectionlib` (block builders from `patternlib` are
  re-exported there). Do not import `build_patterns`.
- `write(slug, title, content, ...)` writes `patterns/<slug>.php`; pattern slugs
  are unique across the theme, so prefix with your feature.
- `register_page(slug, title, refs)` writes a `page-*` pattern that stacks the
  section patterns `refs` (by slug).
- Keep everything else (data, helpers) private to your module; share nothing
  between modules except through `sectionlib`.
- Each feature's CSS goes in its own `.dev/css/<feature>.css` fragment.
- `_example.py` shows the shape and is never run.

After building: `node .dev/normalize-blocks.mjs` (twice) then
`node .dev/validate-blocks.mjs`.
