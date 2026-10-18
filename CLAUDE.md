# CLAUDE.md — BlockNext

Instructions for Claude working on this project. Read this first in any new session.

---

## 1. What this project is

**BlockNext** is a WordPress Full Site Editing (FSE) block theme built by **Nitin Patil**.

It is a multipurpose theme positioned as: **free theme on WordPress.org + a commercial companion plugin** (BlockNext Toolkit / Toolkit Pro) that supplies the custom blocks.

The core idea the whole project is built on: **the design system lives in `theme.json` and nowhere else.** Every colour, font size, spacing value and radius is a preset. Patterns reference presets, never raw values. This is what makes 8 style variations possible without redesigning anything.

Target integrations: WooCommerce, BuddyPress/bbPress, Elementor, LMS plugins, form plugins, SEO plugins.

| Item | Value |
|------|-------|
| Theme slug / folder | `blocknext` |
| Text domain | `blocknext` |
| PHP prefix | `blocknext_` |
| Constant prefix | `BLOCKNEXT_` |
| Future block namespace | `blocknext/` (registered by the plugin, **not** this theme) |
| Pattern categories | `blocknext-hero`, `blocknext-features`, `blocknext-social`, `blocknext-cta`, `blocknext-shop`, `blocknext-community`, `blocknext-pages` |
| Block style prefix | `blocknext-` (e.g. `is-style-blocknext-card`) |
| Licence | GPLv2 or later |
| Min WP / PHP | 6.7 / 7.4 |
| `theme.json` version | 3 |

---

## 2. Current status

**Phase 1–4 complete.** The theme is installed and detected by WordPress, but **not yet activated** (BuddyX is active on the test site).

Built and validated:

- `theme.json` v3 — full design system
- 10 templates, 3 template parts
- 6 patterns
- 4 style variations (Midnight, Sand, Forest, Neon)
- `inc/` modules, `readme.txt`, `screenshot.png`

Not built yet: WooCommerce templates, BuddyPress templates, the Toolkit plugin, self-hosted fonts, additional header/footer variants, the remaining ~84 patterns.

Planning documents live in the session outputs folder:

- `blocknext-theme-project-spec.md` — full project specification: name analysis, feature set, block and pattern inventory, design system, implementation roadmap, risks.
- `blocknext-mockups.html` — interactive visual reference with four screens and a live style switcher. The palette, type scale and spacing in it are authoritative and match `theme.json`.

Both were originally written under the working name "Nexoria" and were rewritten after BlockNext was chosen. Section 1 of the spec still lists Nexoria as a considered candidate — that is intentional, it records the decision.

---

## 3. Environment

| Thing | Detail |
|-------|--------|
| Local site | `http://astro.local/` (WordPress, admin already logged in) |
| Theme path (file tools) | `/Users/nitinpatil/sites/astro/app/public/wp-content/themes/blocknext` |
| Theme path (bash sandbox) | `/sessions/<session>/mnt/themes/blocknext` |
| Other themes present | `buddyx`, `reign-theme`, `twentytwentythree/four/five` |
| Plugins active on the site | WooCommerce, BuddyPress ("BuddyCommunity") — useful for integration work |

**Sandbox limitations — know these before wasting a call:**

- The bash sandbox **cannot reach `astro.local`**. It is an isolated Linux VM; that hostname only exists on the user's Mac. Do not try `curl astro.local`.
- **PHP is not installed** in the sandbox and cannot be installed. `php -l` is unavailable. Use the Python validator instead (see §7).
- Only the `themes/` directory is mounted. `wp-content/plugins/` and `wp-config.php` are **not** visible.
- **Chrome is connected** on the user's Mac. Use `mcp__claude-in-chrome__*` to view `astro.local`, take screenshots and verify rendering. This is the only way to see the theme actually render.

---

## 4. Hard rules — do not break these

1. **No custom blocks, CPTs, shortcodes or business logic in the theme.** They belong in the BlockNext Toolkit plugin. WordPress.org rejects themes that register blocks, and users lose content when they switch themes. The theme ships templates, parts, patterns, style variations and block *styles* only.

2. **No hard-coded colours, font sizes or spacing anywhere in templates, parts or patterns.** Always `var:preset|color|primary`, never `#2F6BFF`. The one accepted exception is `#ffffff` on text placed over a dark or gradient background where a preset would invert incorrectly with a style variation — and even then, prefer a preset if one works.

3. **Never put "WordPress" or "WP" in the theme name.** Trademark rule, automatic rejection.

4. **Every user-facing string is translatable** — `esc_html_e( 'Text', 'blocknext' )` in patterns, and the `blocknext` text domain everywhere.

5. **Escape all output, sanitise all input.** `esc_html`, `esc_attr`, `esc_url`, `wp_kses_post` on output. Never trust anything.

6. **Follow WordPress Coding Standards.** Tabs for indentation, Yoda conditions not required but braces always, full docblocks on every function with `@since`, `@param` and `@return`.

7. **Any new colour slug must be added to all four style variation files too.** If `styles/*.json` and `theme.json` have different colour slugs, patterns break when the user switches variation. The validator checks this.

8. **Do not remove the focus-visible outline** in `style.css`. Accessibility is a shipped feature, not a nice-to-have.

---

## 5. File map

```
blocknext/
├── style.css                  Header comment + only the CSS the block system cannot express
│                              (focus rings, skip link, reduced-motion). Keep this file small.
├── functions.php              Constants + requires only. No feature code here.
├── theme.json                 THE design system. Change tokens here, never in CSS.
├── readme.txt                 WordPress.org directory readme
├── screenshot.png             1200×900
├── CLAUDE.md                  This file
├── inc/
│   ├── setup.php              add_theme_support, template part areas
│   ├── enqueue.php            style.css enqueue + add_editor_style
│   ├── block-styles.php       register_block_style — presentation variants on core blocks
│   ├── patterns.php           register_block_pattern_category only
│   └── template-functions.php Small helpers (body classes, reading time)
├── templates/                 index, home, single, page, archive, search, 404,
│                              page-no-title, page-full-width, blank
├── parts/                     header, footer, post-meta
├── patterns/                  *.php with file header comments (auto-registered by WP)
├── styles/                    Style variations: midnight, sand, forest, neon
├── assets/                    fonts/, images/, css/, js/  (mostly empty so far)
└── .dev/                      Development tooling. EXCLUDE FROM THE RELEASE ZIP.
    └── validate.py            Static validator — run this after every change
```

---

## 6. Design tokens

Do not guess these — they are the contract every pattern depends on.

**Colours:** `base`, `base-alt`, `surface`, `contrast`, `contrast-soft`, `border`, `primary`, `primary-dark`, `secondary`, `accent`, `danger`

**Gradients:** `primary-fade`, `sunrise`, `surface-soft`, `contrast-deep`

**Font sizes:** `x-small`, `small`, `medium`, `large`, `x-large`, `xx-large`, `display` — all fluid via `clamp()`

**Font families:** `display`, `body`, `serif`, `mono` — currently system fallbacks; self-hosted WOFF2 comes later

**Spacing:** `20`, `30`, `40`, `50`, `60`, `70`, `80` — all fluid

**Custom:** `--wp--custom--gutter`, `--wp--custom--radius--{small|medium|large|x-large|pill}`, `--wp--custom--line-height--{tight|heading|body}`

**Layout:** content `680px`, wide `1280px`

**Block styles registered:** `blocknext-card`, `blocknext-surface` (Group); `blocknext-rounded` (Image); `blocknext-editorial` (Quote); `blocknext-dotted` (Separator); `blocknext-checklist` (List)

---

## 7. Verify every change

There is no PHP binary and no way to render the site from the sandbox, so verification has two parts and **both are required** before telling the user something works.

**a) Static validation** — catches unbalanced block markup, invalid JSON attributes, undefined preset references and style-variation drift:

```bash
cd /sessions/<session>/mnt/themes/blocknext && python3 .dev/validate.py
```

Run it after touching any template, part, pattern or `theme.json`. It exits non-zero on failure.

**b) Visual check in Chrome** — static validation cannot tell you whether a layout actually looks right:

```
mcp__claude-in-chrome__navigate  → http://astro.local/
mcp__claude-in-chrome__computer  → screenshot
```

Useful URLs: `/` (home), `/wp-admin/site-editor.php` (Site Editor), `/wp-admin/themes.php`, `/?p=1` (single post), `/?s=test` (search), `/no-such-page/` (404).

**Never claim a template renders correctly without taking a screenshot.**

---

## 8. How to add things

**A template** — create `templates/<name>.html` using block markup. Start with `<!-- wp:template-part {"slug":"header","tagName":"header"} /-->` and end with the footer part. Wrap content in `<!-- wp:group {"tagName":"main",...} -->`. If it is a user-selectable page template, also register it in `theme.json` → `customTemplates`.

**A template part** — create `parts/<name>.html`, then register it in `theme.json` → `templateParts` with the correct `area` (`header`, `footer`, `sidebar` or `uncategorized`).

**A pattern** — create `patterns/<slug>.php`. WordPress auto-registers it from the file header. Required header fields: `Title`, `Slug` (must be `blocknext/<name>`), `Categories`, `Keywords`, `Description`, `Viewport Width`. Close PHP with `?>` before the block markup. Wrap every string in `esc_html_e()`.

**A style variation** — copy an existing file in `styles/`. It must define the **exact same colour and gradient slugs** as `theme.json`, only with different values. Add a `title`. Then re-run the validator.

**A block style** — add a `register_block_style()` call in `inc/block-styles.php` with a `blocknext-` prefixed name, then style it in `style.css` or via `theme.json` → `styles.blocks.variations`.

**Never** add a `<?php` file to the theme that registers a block, a post type or an AJAX handler. That is plugin territory (rule 1).

---

## 9. Roadmap

| Phase | Work | Status |
|-------|------|--------|
| 0–4 | Setup, `theme.json`, templates, patterns, style variations | ✅ done |
| 5 | WooCommerce — Woo templates, product card part, cart drawer, shop header/footer, HPOS declaration | next |
| 6 | BuddyPress + bbPress — `buddypress.html`, `bp-container` part, `/buddypress/` overrides, BP Nouveau styling | |
| 7 | Elementor canvas templates, LMS, forms, SEO breadcrumb, `wpml-config.xml` | |
| 8 | Performance and accessibility — self-hosted WOFF2 fonts, lazy loading, axe + WAVE, keyboard and screen reader testing, contrast check in all variations | |
| 9 | BlockNext Toolkit plugin — free + Pro, 32 blocks, block extensions, demo importer, licensing | |
| 10 | QA (Theme Check, Theme Unit Test data, PHP 7.4–8.4, RTL), .org submission, launch | |

Remaining pattern count target: ~90 total. Remaining header/footer variants: 4 more of each.

---

## 10. Decisions already made — do not relitigate without asking

- **Name is BlockNext.** The user considered Nexoria (which I recommended for brandability) and chose BlockNext. Slug verified free on WordPress.org on 9 Aug 2026. Do not suggest renaming again unless asked.
- **Free theme + separate Pro plugin ZIP**, with Pro declaring the free plugin via the `Requires Plugins` header — not one plugin with a licence gate. Keeps the free version clean for .org review.
- **BP Nouveau only** for BuddyPress. Older template packs are not supported.
- **Woo Blocks cart and checkout**, not the shortcode versions.
- **No jQuery.** Vanilla ES modules and the Interactivity API.
- **Self-hosted fonts, no Google Fonts CDN.** GDPR and performance.
- **Fonts are system fallbacks for now** — this is deliberate, not an oversight. Do not "fix" it by adding a CDN link.

---

## 11. Working with Nitin

- He is a WordPress and frontend developer — HTML, CSS, JS, PHP, Elementor, Gutenberg, performance, basic SEO. Write at a professional developer level; do not over-explain basics he already knows.
- **English is not his first language and he is actively improving it.** After answering, correct any grammar, spelling or vocabulary mistakes in his message, briefly explain each correction so he learns, and suggest more natural phrasing where useful. Keep this short and put it at the end, separated from the technical answer.
- Use **clear, simple, professional English**. Be concise — cut words that do not change the meaning.
- Give **practical examples and step-by-step explanations** for technical questions.
- **Ask before multi-step work** using the question tool; do not assume scope.
- **Ask before activating the theme, changing site settings, or anything else that alters his site.** Reading and writing files inside `themes/blocknext/` is fine without asking.
