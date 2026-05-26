# J&B Coffee WordPress Theme - Installation Guide

This theme is a zero-deployment solution designed for direct installation on any WordPress site, including cPanel environments, without any build steps.

## Installation Steps

1. **Upload the Theme**:
   - Log in to your WordPress Admin dashboard.
   - Go to **Appearance > Themes > Add New**.
   - Upload the `jnb-coffee-theme.zip` file (or the `jnb-coffee-theme` folder via FTP/File Manager to `/wp-content/themes/`).
   - Click **Activate**.

2. **Setup Menus**:
   - Go to **Appearance > Menus**.
   - Create a new menu (e.g., "Main Menu").
   - Add your pages (Home, Story, Menu, Ambiance, Events, Contact).
   - Assign it to the **Primary Menu** and **Footer Menu** locations.

3. **Configure Customizer Settings**:
   - Go to **Appearance > Customize**.
   - **Site Identity**: Upload your logo.
   - **Contact Info**: Enter your Phone, Email, Address, and Social Media links.
   - **Opening Hours**: Enter the hours for Mon-Fri, Sat, and Sun.

4. **Create Pages**:
   - Create the following pages and assign their respective templates in the **Page Attributes** box:
     - **Home**: (Automatically uses `front-page.php`)
     - **Our Story**: Template: `Story Page`
     - **Menu**: Template: `Menu Page`
     - **Ambiance**: Template: `Ambiance Page`
     - **Events**: Template: `Events Page`
     - **Contact**: Template: `Contact Page`

5. **Add Content (CPTs)**:
   - **Menu Items**: Add your coffee, cakes, and food items. Assign them to **Menu Categories**.
   - **Reviews**: Add guest testimonials with ratings.
   - **Timeline Events**: Add the history of J&B Coffee for the Story page.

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
