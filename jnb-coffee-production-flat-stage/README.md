# J&B Coffee Production Theme

This is the production-ready WordPress theme generated from the provided J&B Coffee snapshots and React reference app.

## Foundation Selection

The selected foundation was `jnb-coffee-theme` because it is the latest maintained WordPress snapshot in the upload, has the most complete template set, and already contains CPT/demo-import logic. The React app in `jnbcoffee-main/artifacts/jnb-coffee` was used as the visual reference.

## What Was Removed Or Avoided

- CDN Tailwind, CDN Alpine, CDN Lucide, and runtime build dependencies.
- React/Vite/Node deployment requirements.
- Duplicate theme snapshots and ZIP variants from the deployable package.
- Mojibake/corrupted copy found in older PHP snapshots.
- Placeholder plugin assumptions. ACF Pro is not bundled or required because it was not present in the provided files.

## CMS Controls

Admins can edit content through:

- Appearance > Customize for logo, colors, hero, contact, hours, stats, footer CTA, and page routing.
- Appearance > Menus for header/footer navigation.
- Gutenberg page editor for page content and reusable patterns.
- Simple classic editing screens are forced for pages, posts, and theme content types to avoid REST/JSON publish failures on shared hosting.
- Custom post types for Menu Items, Reviews, Timeline Events, Spaces, Event Types, Packages, FAQs, Team Members, Portfolio Items, Pricing Plans, and Gallery Items.
- Featured images for pages and CPT cards.
- Yoast SEO is the recommended SEO editor. The theme does not duplicate Yoast's meta tags when Yoast is active.
- Admin list columns show important content details without SEO clutter.
- Appearance > J&B CMS Guide explains where each editable area lives.
- Form recipient, CC/BCC, subject prefixes, and success message are editable in Appearance > Customize > J&B Coffee Settings > Email & Form Routing.
- Subpages can edit hero eyebrow/subtitle/image/CTA and enable an inquiry form from the Page edit screen.
- Page slugs are edited in the WordPress Page editor URL/Permalink field.
- Custom content base slugs are edited in Appearance > Customize > J&B Coffee Settings > URL Slugs.
- Business fallback info, geo coordinates, price range, local phrases, and section headings are editable in the Customizer.
- Yoast controls page titles, meta descriptions, canonical URLs, and social previews after it is installed.
- Demo import includes 20 sticky/featured Hetauda coffee intent blog posts with SEO title, meta description, focus keyword, clean slug, Article schema, and homepage featured display.
- Our Story is created at `/our-story/` and the reference alias `/story/` is also supported.
- Noob-friendly edit boxes are included: Simple Display Fields for cards/items and Page Header, Button & Form for pages. Menu card photo is controlled by Featured Image.
- Recommended free plugins: Yoast SEO for all SEO editing and Jetpack for image/CDN/content helpers. The theme shows install links in the WordPress dashboard when either plugin is missing.

## Activation Automation

On activation, the theme creates demo pages, assigns page templates, sets the homepage, creates menus, imports demo content, and flushes rewrites. It does not auto-install third-party plugins because no required plugin exists in the provided codebase and WordPress does not allow arbitrary plugin installation from a theme ZIP safely.

## Install

Upload `jnb-coffee-production.zip` through WordPress admin under Appearance > Themes > Add New > Upload Theme, then activate it.

## Hosting Compatibility

Designed for standard shared hosting/cPanel:

- PHP 7.4+
- WordPress 6.0+
- No terminal required after upload
- No npm/build step on the server
- Bundled CSS/JS only
- Optimized JPG photo assets and lazy loading for below-the-fold imagery

## Backup And Export

Use WordPress Tools > Export to export posts, pages, menus, and all CPT content. Customizer settings are stored in theme mods and are included in standard database backups.
