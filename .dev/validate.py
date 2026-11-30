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
  7. No literal colour outside settings.color (presets only)
  8. WCAG 2.1 AA contrast in every style variation
  9. theme.json's own preset references resolve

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
# 7. Raw colours outside the palette
# --------------------------------------------------------------------------
# The design system lives in theme.json. A literal colour is legitimate only
# where a preset is DEFINED (settings.color.palette / gradients). Anywhere
# else it is a value that will not follow the style variations.
section("Raw colours outside the palette")

HEX = re.compile(r"^#[0-9a-fA-F]{3,8}$")


def literal_colours(node, path, found):
    if isinstance(node, dict):
        for key, value in node.items():
            literal_colours(value, path + [str(key)], found)
    elif isinstance(node, list):
        for index, value in enumerate(node):
            literal_colours(value, path + [str(index)], found)
    elif isinstance(node, str) and HEX.match(node.strip()):
        found.append("/".join(path))


for path in ["theme.json"] + variation_files:
    data = json.load(open(path, encoding="utf-8"))
    found = []
    literal_colours(data, [], found)
    stray = [f for f in found if not f.startswith("settings/color/")]
    report(not stray, path, "; ".join(stray[:4]) + ("; ..." if len(stray) > 4 else ""))


# --------------------------------------------------------------------------
# 8. Contrast in every style variation
# --------------------------------------------------------------------------
# WCAG 2.1: 4.5:1 for body text, 3:1 for the boundary of a control. Palettes
# are measured, never eyeballed -- a variation that reads well on one screen
# can still fail here.
section("Contrast (WCAG 2.1 AA)")

# foreground slug, background slug, what it is, minimum ratio
COLOUR_PAIRS = [
    ("contrast", "base", "body text", 4.5),
    ("contrast", "base-alt", "text on alt surface", 4.5),
    ("contrast", "surface", "text on surface", 4.5),
    ("contrast-soft", "base", "muted text", 4.5),
    ("primary", "base", "link", 4.5),
    ("base", "primary", "button label", 4.5),
    ("base", "primary-dark", "button label on hover", 4.5),
    ("base", "contrast", "text on inverted band", 4.5),
    ("primary", "base-alt", "link on alt surface", 4.5),
    ("danger", "base", "error text", 4.5),
    ("primary-dark", "base-alt", "hovered link on alt surface", 4.5),
    ("primary-dark", "surface", "active account link on surface", 4.5),
]

# text colour slug, gradient slug, what it is
GRADIENT_PAIRS = [
    ("base", "contrast-deep", "text on deep band"),
    ("contrast", "surface-soft", "text on soft surface"),
]


def _channel(value):
    value /= 255
    return value / 12.92 if value <= 0.04045 else ((value + 0.055) / 1.055) ** 2.4


def luminance(hex_colour):
    h = hex_colour.lstrip("#")
    if len(h) == 3:
        h = "".join(c * 2 for c in h)
    r, g, b = (int(h[i:i + 2], 16) for i in (0, 2, 4))
    return 0.2126 * _channel(r) + 0.7152 * _channel(g) + 0.0722 * _channel(b)


def contrast(a, b):
    la, lb = luminance(a), luminance(b)
    return (max(la, lb) + 0.05) / (min(la, lb) + 0.05)


def resolved(path):
    """Palette and gradients a variation actually renders with."""
    palette = {c["slug"]: c["color"] for c in tj["settings"]["color"]["palette"]}
    gradients = {g["slug"]: g["gradient"] for g in tj["settings"]["color"]["gradients"]}
    if path != "theme.json":
        data = json.load(open(path, encoding="utf-8"))
        colour = data.get("settings", {}).get("color", {})
        palette.update({c["slug"]: c["color"] for c in colour.get("palette", [])})
        gradients.update({g["slug"]: g["gradient"] for g in colour.get("gradients", [])})
    return palette, gradients


for path in ["theme.json"] + variation_files:
    palette, gradients = resolved(path)
    errs = []
    worst = ("", 99.0)

    for fg, bg, label, minimum in COLOUR_PAIRS:
        if fg not in palette or bg not in palette:
            continue
        ratio = contrast(palette[fg], palette[bg])
        if ratio < minimum:
            errs.append(f"{label} {ratio:.2f}:1 (needs {minimum})")
        if ratio < worst[1]:
            worst = (label, ratio)

    # a gradient is only as safe as its weakest stop
    for fg, slug, label in GRADIENT_PAIRS:
        if fg not in palette or slug not in gradients:
            continue
        for stop in re.findall(r"#[0-9a-fA-F]{3,8}", gradients[slug]):
            ratio = contrast(palette[fg], stop)
            if ratio < 4.5:
                errs.append(f"{label} {ratio:.2f}:1 at {stop}")
            if ratio < worst[1]:
                worst = (label, ratio)

    detail = "; ".join(errs) if errs else f"tightest: {worst[0]} {worst[1]:.2f}:1"
    report(not errs, f"{path:<22}{detail if errs else ''}", "" if errs else "")
    if not errs:
        print(f"        {detail}")


# --------------------------------------------------------------------------
# 9. Preset references inside theme.json itself
# --------------------------------------------------------------------------
# Check 5 reads patterns and templates. theme.json refers to its own presets
# too, and a slug that does not exist there fails silently: the CSS variable
# resolves to nothing and the property is simply dropped, so a card loses its
# border and nothing anywhere reports it.
section("Preset references inside theme.json")

REF = re.compile(r"var:preset\|([a-z-]+)\|([A-Za-z0-9-]+)")
CUSTOM_REF = re.compile(r"var:custom\|([A-Za-z0-9|-]+)")

defined = {
    "color": {c["slug"] for c in tj["settings"]["color"]["palette"]},
    "gradient": {g["slug"] for g in tj["settings"]["color"]["gradients"]},
    "font-size": {f["slug"] for f in tj["settings"]["typography"]["fontSizes"]},
    "font-family": {f["slug"] for f in tj["settings"]["typography"]["fontFamilies"]},
    "spacing": {s["slug"] for s in tj["settings"]["spacing"].get("spacingSizes", [])},
    "shadow": {s["slug"] for s in tj["settings"].get("shadow", {}).get("presets", [])},
}


def custom_paths(node, prefix=""):
    """Every var:custom path theme.json defines, e.g. radius|large."""
    out = set()
    if isinstance(node, dict):
        for key, value in node.items():
            # theme.json camelCase maps to kebab-case in the CSS variable
            kebab = re.sub(r"(?<!^)(?=[A-Z])", "-", key).lower()
            path = f"{prefix}|{kebab}" if prefix else kebab
            out.add(path)
            out |= custom_paths(value, path)
    return out


defined_custom = custom_paths(tj["settings"].get("custom", {}))

for path in ["theme.json"] + variation_files:
    raw = open(path, encoding="utf-8").read()
    errs = []
    for kind, slug in set(REF.findall(raw)):
        if kind not in defined:
            errs.append(f'unknown preset type "{kind}"')
        elif slug not in defined[kind]:
            errs.append(f'{kind} "{slug}" is not defined')
    for ref in set(CUSTOM_REF.findall(raw)):
        if ref not in defined_custom:
            errs.append(f'custom "{ref}" is not defined')
    report(not errs, path, "; ".join(sorted(set(errs))))


# --------------------------------------------------------------------------
# Summary
# --------------------------------------------------------------------------
print()
if problems:
    print(f"\033[91m{len(problems)} problem(s) found in {checks_run} checks.\033[0m")
    sys.exit(1)

print(f"\033[92mAll {checks_run} checks passed.\033[0m")
sys.exit(0)
