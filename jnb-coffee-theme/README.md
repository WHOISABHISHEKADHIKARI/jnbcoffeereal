# J&B Coffee WordPress Theme - Installation Guide

This theme is a zero-deployment solution designed for direct installation on any WordPress site, including cPanel environments, without any build steps.

## Installation Steps

1. **Upload the Theme**:
   - Log in to your WordPress Admin dashboard.
   - Go to **Appearance > Themes > Add New**.
   - Upload the `jnb-coffee-ultimate.zip` file.
   - Click **Activate**.

2. **Wait for Auto-Setup (Zero Effort)**:
   - Upon activation, the theme automatically:
     - Creates all necessary **Pages** (Home, Menu, Story, etc.).
     - Assigns the correct **Templates** to each page.
     - Sets the **Homepage** and builds the **Navigation Menus**.
     - Configures **Customizer Settings** (Contact info, Hours, Stats).
     - Generates **Sample Content** for Menu, Spaces, Events, and FAQs.
     - Routes all **Buttons** to their respective dynamic pages.

3. **Final Touches (Optional)**:
   - Go to **Appearance > Customize** to upload your own **Logo** and update the **Gallery Images**.
   - Replace the sample content with your real items in the WordPress sidebar.
   - Set **Featured Images** for each page to customize their hero banners.

## Key Features

- **Zero Build Steps**: Pure PHP, CSS (via Tailwind CDN), and JavaScript (via Alpine.js).
- **Fully Manageable**: Every text, image, and data point is editable via the WordPress Admin.
- **Pixel-Perfect**: Replicates the original React-based design with identical typography, colors, and spacing.
- **Responsive**: Fully optimized for mobile, tablet, and desktop viewports.
- **No Dependencies**: All libraries (Tailwind, Alpine, Lucide) are loaded via CDN for ease of deployment.

## Technical Details

- **Tailwind CSS**: Used for styling, configured via `functions.php`.
- **Alpine.js**: Handles interactive elements like tabs, mobile menu, and accordions.
- **Lucide Icons**: Scalable SVG icons loaded dynamically.
- **CPTs & Meta Boxes**: Registered in `functions.php` for structured content management.
