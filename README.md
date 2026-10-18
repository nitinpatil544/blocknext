# BlockNext

A modern WordPress Full Site Editing (FSE) block theme for content, commerce and community.

BlockNext ships a complete design system in `theme.json` — every colour, font size, spacing step and radius is a preset. Templates and patterns reference those presets and never raw values, which is what allows the style variations to restyle the whole theme without redesigning anything.

- **Requires WordPress:** 6.7 or later
- **Requires PHP:** 7.4 or later
- **Tested up to:** WordPress 6.8
- **Version:** 1.3.0
- **Licence:** GPL-2.0-or-later

## Installation

### For development

Clone into your WordPress themes directory:

```bash
cd wp-content/themes
git clone https://github.com/nitinpatil544/blocknext.git
```

Then activate **BlockNext** in Appearance → Themes.

There is no build step. The theme is plain PHP, HTML and CSS, so the files work as soon as they are in place.

### For a normal site

Download a release ZIP and install it through Appearance → Themes → Add New → Upload Theme.

## What is in the theme

| Folder | Contents |
| --- | --- |
| `templates/` | Block templates — front page, index, single, archive, search, 404, and page variants |
| `parts/` | Header and footer template parts |
| `patterns/` | Block patterns, registered under the `blocknext/` namespace |
| `styles/` | Style variations: seven hue swaps (Slate, Fern, Lagoon, Iris, Orchid, Ruby, Ember) and four full styles (Midnight, Neon, Press, Sand) |
| `inc/` | PHP includes loaded by `functions.php` |
| `assets/` | Fonts and images bundled with the theme |
| `languages/` | Translation files |

`theme.json` holds the design system. `style.css` holds only what the block system cannot express: focus visibility, reduced-motion safety and the skip link.

## Companion plugin

Custom blocks live in **BlockNext Toolkit**, a separate plugin. The theme is fully functional without it and degrades gracefully when it is inactive — it is never a requirement.

## Development notes

Patterns are cached by WordPress per theme version. After adding or renaming a pattern, bump the `Version` field in `style.css`, or the new pattern will not appear in the inserter.

Every pattern should be checked against all style variations before it is considered finished.

Run `python3 .dev/validate.py` from the theme root before committing. It checks block markup, preset references, variation parity, literal colours and WCAG contrast, and exits non-zero on any failure.

`.distignore` controls what is excluded from the distributable ZIP. It has no effect on Git — that is what `.gitignore` is for.

## Accessibility

BlockNext targets WCAG 2.1 AA: semantic landmarks, one `h1` per page, logical heading order, visible focus styles, keyboard-operable navigation, a skip link, and text contrast of at least 4.5:1 in every style variation. Colour palettes are contrast-checked rather than judged by eye.

## Licence

BlockNext is free software, distributed under the terms of the GNU General Public License v2 or later. See [LICENSE](LICENSE) for the full text.
