# AGENTS.md

## Goal
- Complete JNB Coffee website with unified card design system and smart admin media upload UI

## Constraints & Preferences
- WordPress site hosted at `/home/krishihi/jnbcoffee.com.np`
- Development copy at `D:\wordpres\jnb-coffee-production`
- Custom post type "Menu Items" with featured images for card display
- WP_DEBUG currently enabled, needs to be disabled in production
- All admin image uploads must be visual (no raw URL fields) with auto-detection, auto-crop, drag-drop, and live preview
- All images auto-compressed to 85% JPEG quality; oversized images (>2560px) auto-resized on upload
- All forms autonomous with only recipient email configurable via admin GUI
- **All frontend text must be editable from WP admin GUI** (no hardcoded strings in templates)

## Progress
### Done
- `/verify/` page "Not Found" bug fixed — empty state now shows "Enter Reference" prompt instead of error
- `/verify/` card redesigned with premium modern UI (Playfair Display + Inter fonts, min-height consistency, text truncation, scrollable body, responsive)
- Unified card design system in `assets/css/theme.css`:
  - CSS custom properties for card tokens (`--card-bg`, `--card-shadow`, `--card-transition`, etc.)
  - Base `.jnb-card` class added
  - Truncation utilities (`.truncate`, `.clamp-2`/`-3`/`-4`)
  - All 12 card types standardized with `var(--card-transition)`, `var(--card-shadow-hover)`, -6px hover translateY
  - Text overflow protection across all card headings and body text
- Smart admin media upload system (complete rewrite in `functions.php`):

  **Auto Detection:**
  - Detects 16+ image types: Banner, Logo, Favicon, Certificate, QR Code, Gallery, Ambiance, Story, Social Preview, Profile, Thumbnail, Icon, Background, Document, etc.
  - Shows usage context per field (e.g. "BANNER · Full-width section", "PROFILE · Profile card")
  - Displays required dimensions and aspect ratio per field

  **Auto Crop Tool:**
  - Client-side crop modal opens automatically after every upload
  - Aspect ratio locked to field requirements (e.g. 4:3, 1:1, 1200:630)
  - Drag image to reposition behind crop window
  - Zoom slider (0.1x – 3x)
  - Rotate 90° button
  - Server-side crop via WP_Image_Editor with quality preservation
  - Cropped image replaces original automatically
  - "Skip Crop" to use original image uncropped

  **Auto Optimization:**
  - JPEG quality filter set to 85% (balanced quality/size)
  - Big image threshold at 2560px (auto-resize larger uploads)
  - WebP mime type enabled for upload
  - Oversized images auto-resized on upload via `wp_handle_upload_prefilter`
  - Server-side crop uses WP_Image_Editor `set_quality(90)`

  **User Experience:**
  - Visual upload progress bar (drag-drop shows real-time upload %)
  - Click-to-upload via WordPress Media Library
  - Drag-and-drop support with progress indicator
  - Live preview after selection
  - Replace image button
  - Remove image button
  - Friendly non-technical labels (no "URL" mentions)
  - No raw URL input fields — purely visual upload zones

  **Where Applied:**
  - Appearance → Site Images (all 25 image slots)
  - Post edit screens — menu items (Menu Item Photo), FAQ (Supporting Image), team (Staff Photo), franchise (Location Photo)
  - Page Hero meta box, Top Image meta box, SEO Social Image meta box

### Audit & Fixes (2026-05-25)
- **Created `page-blog.php`** — Proper blog template with featured images, pagination, post cards, hero section
- **Fixed missing `cake.jpg`** — Copied `latte.jpg` as fallback so all 16 references resolve without broken images
- **Fixed `theme.json`** — Secondary color changed from `#971F9E` (magenta) to `#5E2525` (deep plum, matching the codebase)
- **Added `wp_mail_from` filter** — Sets sender email to theme's configured email (falls back to admin_email)
- **Added `form_recipient` to Contact Content admin GUI** — Admin can now set the form recipient email without code
- **Upgraded contact email from plain text to HTML** — Professional styled email template with table layout
- **Per-form-type email subjects** — Each form type (contact, franchise, training, event booking) now has its own subject line setting
- **Fixed smart upload screen ID detection** — Changed from broad `strpos($id, 'jnb')` to explicit `$allowed` array + `_page_jnbcoffee` prefix check
- **Fixed smart upload remove button** — No longer duplicates progress bar element on multiple remove/restore cycles
- **Added `wp_reset_postdata()`** — After loops in `index.php`, `search.php`, `author.php` for WP best practice compliance
- **Consolidated "Design System" admin page** (Appearance → Design System) with 7 tabbed setting groups:
  - **Cards tab** — Border radius, shadow intensity, hover effect (lift/shadow/border), lift distance, image aspect ratio, button style, badge style
  - **Blog tab** — Layout (grid/list/classic), sidebar toggle, excerpt length, read more text, hero title/subtitle, author box/related/social/breadcrumb toggles
  - **Hero Settings tab** — Text alignment, height, overlay opacity, breadcrumb toggle, CTA button style, image alt template
  - **Forms tab** — All field labels (name/email/phone/message), placeholders, submit button texts per form type (contact/booking/franchise/training), validation error messages, sending text
  - **Certificate tab** — Verification page title/subtitle, search placeholder/button, verified heading, not found message, empty state heading/text
  - **Mobile tab** — Section padding, hero height, typography scale, menu style (slide/dropdown/full), hide sections, cards per row
  - **Content tab** — 404 heading/text/buttons, search not found text, footer CTA/description/developer credit, hero CTAs/scroll/story link, contact social buttons, menu "View More"/"View Full Menu", training page content (courses/how/benefits/durations/enroll sections — 30+ fields), single post labels, page form text, events placeholder
- **`jnbcoffee_design_setting()` helper added** — Wraps `get_theme_mod('jnbcoffee_' . $key)` for cleaner template code
- **Card/hero/mobile CSS custom properties** — Output via `wp_head` from `jnbcoffee_card_design_css()` with responsive breakpoints
- **Updated 20+ template files** to read from design system settings instead of hardcoded strings:
  - `404.php`, `search.php`, `footer.php`, `front-page.php`, `single.php`, `index.php`, `author.php`
  - `page-verify.php`, `page-blog.php`, `page-training.php`, `page-events.php`, `page.php`
  - `template-parts/form-inquiry.php`, `template-parts/section-blogs.php`, `template-parts/section-contact.php`
  - `template-parts/section-menu.php`, `template-parts/page-hero.php`

### In Progress
- (none)

### Blocked
- **Menu Items admin list** is broken; a plugin must be causing the issue (needs identification via one-by-one re-enabling in WP Admin)

## Key Decisions
- Smart upload stores raw image URL in hidden input (backward-compatible with `theme_mod` / `post_meta` storage) instead of attachment ID
- Crop tool is client-side DOM-based (CSS transforms for drag/zoom/rotate) with server-side processing via WP_Image_Editor
- Progress bar only shown for drag-drop uploads (media library selection is instant)
- Image optimization uses WordPress native filters (`jpeg_quality`, `wp_editor_set_quality`, `big_image_size_threshold`)
- All meta box image fields use `'type' => 'image'` to allow future special handling; `jnbcoffee_render_meta_box()` auto-detects via `$is_img()` closure
- `jnbcoffee_smart_upload_field()` accepts `$slot` config array so it works identically for theme mod fields and post meta fields
- WebP enabled via `upload_mimes` filter (WordPress 5.8+ natively supports WebP)
- Forms are fully autonomous: set recipient email in Appearance → Contact Content, all form types auto-send HTML emails with proper subjects
- **Consolidated "Design System" admin page** replaces scattered settings — single Appearance → Design System page with 7 tabs: Cards, Blog, Hero, Forms, Certificate, Mobile, Content
- **`jnbcoffee_design_setting()` helper** wraps `get_theme_mod()` with the `jnbcoffee_` prefix for cleaner template code
- **CSS custom properties output via `wp_head`** — responsive card/hero/mobile design settings output as inline CSS from PHP, no separate SCSS build needed

## Next Steps
1. Re-enable plugins one by one in WP Admin → Plugins to find the plugin breaking the Menu Items admin list
2. Upload Featured Images for each Menu Item in WP Admin → Menu Items (so card images show)
3. Set favicon in Appearance → Site Images (used as QR center logo)
4. Turn off WP_DEBUG:
   ```bash
   sed -i "s/define( 'WP_DEBUG', true );/define( 'WP_DEBUG', false );/" /home/krishihi/jnbcoffee.com.np/wp-config.php
   sed -i '/WP_DEBUG_LOG/d' /home/krishihi/jnbcoffee.com.np/wp-config.php
   ```

## Critical Context
- Site domain: `jnbcoffee.com.np`
- All theme settings stored as `theme_mod` via `jnbcoffee_setting()` wrapper around `get_theme_mod()`
- WP_DEBUG currently `true` and `WP_DEBUG_LOG` may be set; both need removal before production
- Menu Items admin list is non-functional (likely plugin conflict)
- Smart upload field renderer (`jnbcoffee_smart_upload_field()`) backward-compatible — existing URL-based fields with raw inputs still work alongside new visual fields
- Crop AJAX handler (`jnbcoffee_do_crop`) modifies the original attachment file in-place (destructive crop); `Skip Crop` preserves the original
- Forms: contact/franchise/training/event booking all send HTML emails automatically; recipient set in Appearance → Contact Content → "Form Recipient Email"

## Relevant Files
- `D:\wordpres\jnb-coffee-production\functions.php`:
  - `jnbcoffee_smart_upload_field()` — renderer (~line 3684)
  - `jnbcoffee_detect_image_type()` — type + usage detector (~line 3720)
  - `jnbcoffee_smart_upload_styles()` — admin CSS (~line 3774)
  - `jnbcoffee_smart_upload_script()` — JS + crop modal HTML (~line 3841)
  - `jnbcoffee_handle_dropped_upload()` — drag-drop AJAX (~line 4067)
  - `jnbcoffee_handle_crop()` — crop AJAX handler (~line 4087)
  - Image optimization filters: `jpeg_quality` (85), `wp_editor_set_quality`, `big_image_size_threshold` (2560), `upload_mimes` (WebP), `wp_handle_upload_prefilter` (auto-resize)
  - `jnbcoffee_contact_handler()` — form processor with HTML email (line ~2340)
  - `wp_mail_from` + `wp_mail_from_name` filters (line ~15)
  - Meta box configs: `jnbcoffee_meta_box()` (post type fields), `jnbcoffee_render_meta_box()` (smart field rendering)
  - `jnbcoffee_design_system_config()` — consolidated config with 7 tabs (~line 3280)
  - `jnbcoffee_design_system_menu()` — admin menu registration (~line 3296)
  - `jnbcoffee_render_design_system_page()` — tabbed admin page renderer (~line 3400)
  - `jnbcoffee_card_design_css()` — inline CSS custom properties via `wp_head` (~line 3454)
  - `jnbcoffee_design_setting()` — helper wrapper for `get_theme_mod()` (~line 3493)
- `D:\wordpres\jnb-coffee-production\page-blog.php`: Blog template with featured images and pagination
- `D:\wordpres\jnb-coffee-production\assets\css\theme.css`: Card design system tokens + `.jnb-card` base class + truncation utilities
- `D:\wordpres\jnb-coffee-production\page-verify.php`: Premium standalone verify card
- `/home/krishihi/jnbcoffee.com.np/wp-config.php`: WP_DEBUG settings
