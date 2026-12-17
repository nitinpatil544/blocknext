=== BlockNext ===

Contributors: nitinp544
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: full-site-editing, block-patterns, style-variations, blog, e-commerce, portfolio, one-column, wide-blocks, custom-colors, custom-logo, custom-menu, editor-style, featured-images, rtl-language-support, translation-ready, threaded-comments

A modern Full Site Editing block theme for content and commerce.

== Description ==

BlockNext is a Full Site Editing block theme built around a complete design system in theme.json.
Every colour, font size and spacing value is defined once as a preset, so patterns adapt
automatically when you switch style variations.

Features:

* Full Site Editing with the block editor — no Customizer required
* Fluid typography and fluid spacing that scale smoothly across screen sizes
* Eleven style variations beside the default: seven colour schemes (Slate, Fern, Lagoon, Iris, Orchid, Ruby, Ember) and four full styles (Midnight dark mode, Neon, Press editorial serif, Sand)
* Swappable header and footer template parts
* 22 block patterns: heroes, features, pricing, team, gallery, testimonials, FAQs, calls to action and contact details
* Four full-page starters (landing, about, services and contact) that assemble the section patterns
* Custom block styles for Group, Image, Quote, Separator and List
* Styled WooCommerce product, cart and checkout blocks
* Blank canvas and full width page templates for page builders
* Accessible focus states, reduced-motion support and RTL-ready logical properties
* Translation ready

== Installation ==

1. In your WordPress admin, go to Appearance > Themes > Add New.
2. Click Upload Theme and choose the blocknext.zip file.
3. Click Install Now, then Activate.
4. Go to Appearance > Editor to customise templates, styles and patterns.

== Frequently Asked Questions ==

= Does BlockNext require a plugin? =

No. The theme is fully functional on its own.

= Where do I change colours and fonts? =

Go to Appearance > Editor > Styles. Every value comes from theme.json presets, so changes
apply consistently across the whole site.

= Does it support WooCommerce? =

Yes. The theme declares support and styles product cards, selects, the quantity stepper and
the sale badge with the same presets as the rest of the site.

= How do I add the page starters? =

Add a new page, open the block inserter, choose the Patterns tab and look under
"BlockNext: Full pages". The starters are for pages only.

== Copyright ==

BlockNext WordPress Theme, (C) 2026 Nitin Patil.
BlockNext is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of
the GNU General Public License as published by the Free Software Foundation, either version 2
of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
See the GNU General Public License for more details.

= Bundled fonts =

All fonts are bundled locally under assets/fonts/. The theme makes no external
requests, so no visitor IP address is ever sent to a third-party font host.
Full licence texts are in assets/fonts/LICENSE.txt.

Inter
Copyright 2016 The Inter Project Authors
License: SIL Open Font License 1.1
Source: https://github.com/rsms/inter

Bricolage Grotesque
Copyright 2022 The Bricolage Grotesque Project Authors
License: SIL Open Font License 1.1
Source: https://github.com/ateliertriay/bricolage

Instrument Serif
Copyright 2022 The Instrument Serif Project Authors
License: SIL Open Font License 1.1
Source: https://github.com/Instrument/instrument-serif

Only the Latin subset is bundled, to keep the download small. Sites written in
other scripts fall back to the system font stack declared in theme.json.

== Changelog ==

= 1.0.2 =
* Added bbPress support: forum lists, topics, replies, forms, notices and pagination use the theme's design presets.
* bbPress styles load only when bbPress is active.

= 1.0.1 =
* Footer and home page now show the site's own tagline and title instead of fixed text.
* Pattern text is neutral placeholder text that tells you what to write.
* Removed the licence line from the footer.
* Removed the unused sidebar template part area and an unused function.
* Corrected the theme description and tags. Tested up to WordPress 7.2.

= 1.0.0 =
* Initial release.
* Full Site Editing block theme with all design values defined in theme.json.
* 22 patterns: 18 sections and four full-page starters.
* Eleven style variations, including a dark mode and an editorial serif style.
* Styled WooCommerce cart, checkout and My Account pages.
* Responsive header with a full-screen mobile menu and styled submenus.
