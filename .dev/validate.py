#!/usr/bin/env python3
"""
BlockNext static validator.

Runs the checks that cannot be done without PHP or a browser:
  1. Block markup balance and valid JSON block attributes
  2. PHP structural sanity (opening tag, brace/paren balance, pattern ?> before markup)
  3. Required theme files present
  4. style.css header completeness and trademark rule
  5. Every preset reference resolves against theme.json
  6. Style variations use identical slugs to the parent theme.json

Usage:  python3 .dev/validate.py      (run from the theme root)
Exit:   0 = clean, 1 = problems found

This file is a development tool. Exclude it from the release ZIP.
"""

import glob
import json
import os
import re
import sys

problems = []
checks_run = 0


def report(ok, label, detail=""):
    global checks_run
    checks_run += 1
    if ok:
        print(f"  \033[92mok\033[0m    {label}")
    else:
        print(f"  \033[91mFAIL\033[0m  {label}  {detail}")
        problems.append(f"{label} {detail}".strip())


def section(title):
    print(f"\n\033[1m{title}\033[0m")


# --------------------------------------------------------------------------
# 1. Block markup
# --------------------------------------------------------------------------
OPEN_RE = re.compile(r"<!--\s*wp:([a-z0-9-]+/?[a-z0-9-]*)\s*(\{.*?\})?\s*(/)?-->", re.S)
CLOSE_RE = re.compile(r"<!--\s*/wp:([a-z0-9-]+/?[a-z0-9-]*)\s*-->")

section("Block markup")
markup_files = sorted(
    glob.glob("templates/*.html") + glob.glob("parts/*.html") + glob.glob("patterns/*.php")
)
if not markup_files:
    report(False, "markup files found", "none — are you in the theme root?")

for path in markup_files:
    src = open(path, encoding="utf-8").read()
    stack, errs = [], []

    for m in re.finditer(r"<!--\s*/?wp:.*?-->", src, re.S):
        token = m.group(0)
        closing = CLOSE_RE.match(token)
        if closing:
            name = closing.group(1)
            if not stack:
                errs.append(f"stray closing /wp:{name}")
            elif stack[-1] != name:
                errs.append(f"expected /wp:{stack[-1]}, found /wp:{name}")
            else:
                stack.pop()
        else:
            opening = OPEN_RE.match(token)
            if not opening:
                errs.append(f"unparsable comment: {token[:60]}")
                continue
            if not opening.group(3):  # not self-closing
                stack.append(opening.group(1))

    if stack:
        errs.append("never closed: " + ", ".join(f"wp:{s}" for s in stack))

    for m in OPEN_RE.finditer(src):
        if m.group(2):
            try:
                json.loads(m.group(2))
            except json.JSONDecodeError as exc:
                errs.append(f"invalid JSON on wp:{m.group(1)} — {exc}")

    report(not errs, path, "; ".join(errs))


# --------------------------------------------------------------------------
# 2. PHP structure
# --------------------------------------------------------------------------
section("PHP structure")
for path in sorted(glob.glob("*.php") + glob.glob("inc/*.php") + glob.glob("patterns/*.php")):
    src = open(path, encoding="utf-8").read()
    errs = []

    if not src.startswith("<?php"):
        errs.append("does not start with <?php")

    # Strip comments first, then strings, then count only inside PHP blocks.
    stripped = re.sub(r"/\*.*?\*/", "", src, flags=re.S)
    stripped = re.sub(r"//[^\n]*", "", stripped)
    stripped = re.sub(r"'(?:\\.|[^'\\])*'", "''", stripped)
    stripped = re.sub(r'"(?:\\.|[^"\\])*"', '""', stripped)
    php_only = "".join(re.findall(r"<\?php(.*?)(?:\?>|\Z)", stripped, flags=re.S))

    for opener, closer, name in (("{", "}", "braces"), ("(", ")", "parens")):
        if php_only.count(opener) != php_only.count(closer):
            errs.append(f"{name} unbalanced ({php_only.count(opener)}/{php_only.count(closer)})")

    if path.startswith("patterns/"):
        if "?>" not in src:
            errs.append("pattern must close PHP with ?> before the block markup")
        header = src[:800]
        for field in ("Title:", "Slug:", "Categories:"):
            if field not in header:
                errs.append(f"pattern header missing {field}")
        slug_match = re.search(r"Slug:\s*(\S+)", src)
        if slug_match and not slug_match.group(1).startswith("blocknext/"):
            errs.append(f"pattern slug must start with blocknext/ (found {slug_match.group(1)})")

    report(not errs, path, "; ".join(errs))


# --------------------------------------------------------------------------
# 3. Required files
# --------------------------------------------------------------------------
section("Required files")
for required in (
    "style.css",
    "theme.json",
    "functions.php",
    "templates/index.html",
    "screenshot.png",
    "readme.txt",
):
    report(os.path.exists(required), required, "missing")


# --------------------------------------------------------------------------
# 4. style.css header
# --------------------------------------------------------------------------
section("style.css header")
header = open("style.css", encoding="utf-8").read()[:2500]
for field in (
    "Theme Name:",
    "Author:",
    "Description:",
    "Version:",
    "License:",
    "License URI:",
    "Text Domain:",
    "Requires at least:",
    "Requires PHP:",
    "Tags:",
):
    report(field in header, f"has {field}", "missing")

name_match = re.search(r"Theme Name:\s*(.+)", header)
theme_name = name_match.group(1).strip() if name_match else ""
banned = re.search(r"\b(wordpress|wp)\b", theme_name, re.I)
report(not banned, "theme name avoids the WordPress/WP trademark", f"found in '{theme_name}'")


# --------------------------------------------------------------------------
# 5. Preset references
# --------------------------------------------------------------------------
section("Preset references")
tj = json.load(open("theme.json", encoding="utf-8"))
settings = tj["settings"]
colors = {c["slug"] for c in settings["color"]["palette"]}
grads = {g["slug"] for g in settings["color"]["gradients"]}
sizes = {f["slug"] for f in settings["typography"]["fontSizes"]}
spaces = {s["slug"] for s in settings["spacing"]["spacingSizes"]}
families = {f["slug"] for f in settings["typography"]["fontFamilies"]}
radii = set(settings["custom"]["radius"].keys())

PATTERNS = (
    (r"var:preset\|color\|([a-z0-9-]+)", colors, "color preset"),
    (r"var:preset\|spacing\|([a-z0-9-]+)", spaces, "spacing preset"),
    (r"var:preset\|font-family\|([a-z0-9-]+)", families, "font family"),
    (r"var:preset\|font-size\|([a-z0-9-]+)", sizes, "font size preset"),
    (r"var:custom\|radius\|([a-z0-9-]+)", radii, "radius token"),
    (r'"fontSize":"([a-z-]+)"', sizes, "fontSize attribute"),
    (r'"gradient":"([a-z-]+)"', grads, "gradient attribute"),
    (r'"(?:backgroundColor|textColor)":"([a-z-]+)"', colors, "colour attribute"),
)

for path in markup_files:
    src = open(path, encoding="utf-8").read()
    errs = []
    for pattern, valid, label in PATTERNS:
        for slug in sorted(set(re.findall(pattern, src))):
            if slug not in valid:
                errs.append(f'{label} "{slug}" is not defined in theme.json')
    report(not errs, path, "; ".join(errs))


# --------------------------------------------------------------------------
# 6. Style variation parity
# --------------------------------------------------------------------------
section("Style variation parity")
variation_files = sorted(glob.glob("styles/*.json"))
if not variation_files:
    report(False, "style variations found", "none in styles/")

for path in variation_files:
    data = json.load(open(path, encoding="utf-8"))
    errs = []
    if "title" not in data:
        errs.append("missing title")
    if data.get("version") != tj["version"]:
        errs.append(f'version mismatch (theme.json is {tj["version"]})')

    var_colors = {c["slug"] for c in data.get("settings", {}).get("color", {}).get("palette", [])}
    var_grads = {g["slug"] for g in data.get("settings", {}).get("color", {}).get("gradients", [])}

    if var_colors and var_colors != colors:
        missing = colors - var_colors
        extra = var_colors - colors
        if missing:
            errs.append("missing colours: " + ", ".join(sorted(missing)))
        if extra:
            errs.append("unknown colours: " + ", ".join(sorted(extra)))
    if var_grads and var_grads != grads:
        errs.append("gradient slugs differ from theme.json")

    report(not errs, path, "; ".join(errs))


# --------------------------------------------------------------------------
# Summary
# --------------------------------------------------------------------------
print()
if problems:
    print(f"\033[91m{len(problems)} problem(s) found in {checks_run} checks.\033[0m")
    sys.exit(1)

print(f"\033[92mAll {checks_run} checks passed.\033[0m")
sys.exit(0)
