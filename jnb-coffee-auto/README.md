# J&B Coffee WordPress Theme - Installation Guide

This theme is a zero-deployment solution designed for direct installation on any WordPress site, including cPanel environments, without any build steps.

## Installation Steps

1. **Upload the Theme**:
   - Log in to your WordPress Admin dashboard.
   - Go to **Appearance > Themes > Add New**.
   - Upload the `jnb-coffee-direct.zip` file.
   - Click **Activate**.

2. **Setup Menus**:
   - Go to **Appearance > Menus**.
   - Create a new menu (e.g., "Main Menu").
   - Add your pages (Home, Story, Menu, Ambiance, Events, Contact).
   - Assign it to the **Primary Menu** and **Footer Menu** locations.

3. **Configure Customizer (Crucial for Button Routing)**:
   - Go to **Appearance > Customize**.
   - **Site Identity**: Upload your logo.
   - **Page Routing**: **Select which pages correspond to which sections.** This ensures all "Book a Table" and "Explore Menu" buttons point to the right place.
   - **Contact Info**: Enter your Phone, Email, Address, and Social Media links.
   - **Opening Hours**: Enter the hours for Mon-Fri, Sat, and Sun.
   - **Home Page Stats**: Set the 4 counter numbers and labels for the homepage.
   - **Ambiance Gallery**: Upload the 5 images for the ambiance gallery.

4. **Create Pages & Content**:
   - **Pages**: Create Home, Story, Menu, Ambiance, Events, Contact pages. Assign their templates in the "Page Attributes" box.
   - **Hero Images**: Set a **Featured Image** for each page to change its top banner.
   - **Menu Items**: Add your food/drinks and assign **Menu Categories**.
   - **Spaces**: Add your cafe areas (Main Hall, etc.) with images and capacity.
   - **Packages & Event Types**: Add your booking options for the Events page.
   - **FAQs**: Add questions for the Events page.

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
