# Ivuko Farm WordPress Theme

A custom WordPress theme for Ivuko Farm - showcasing organic farming, seasonal events, and community gatherings in Rwanda.

## Features

- **Modern Design**: Clean, elegant design with dark green color scheme (#4a5d4e)
- **Responsive Layout**: Fully responsive across all devices
- **Custom Post Types**: Events, bookings, and inquiries
- **Page Templates**:
  - Farm Story page with timeline
  - Contact page with form and map
  - Events archive and single event pages
  - Weddings page with inquiry form
- **Full-Screen Hero**: Customizable hero section with background images and CTAs
- **Booking System**: Complete event booking functionality with email notifications
- **WordPress Customizer Integration**: Easy content management through WordPress admin
- **Logo Integration**: Professional logo display with responsive sizing
- **SEO Optimized**: Clean, semantic HTML structure

## Tech Stack

- WordPress 6.7+
- PHP 8.0+
- MySQL 8.0
- Docker & Docker Compose

## Installation

### Using Docker (Recommended)

1. Clone this repository
2. Navigate to the project directory
3. Run Docker Compose:
   ```bash
   docker-compose up -d
   ```
4. Access the site at http://localhost:8000
5. Access phpMyAdmin at http://localhost:8080

### Manual Installation

1. Copy the `wp-content/themes/ivuko-theme` folder to your WordPress themes directory
2. Activate the theme in WordPress admin
3. Configure the theme through Appearance > Customize

## Theme Structure

```
wp-content/themes/ivuko-theme/
├── assets/
│   ├── css/         # Stylesheets
│   ├── js/          # JavaScript files
│   └── images/      # Theme images and logos
├── inc/             # Theme functionality
│   └── customizer.php
├── page-templates/  # Custom page templates
├── template-parts/  # Reusable template parts
├── functions.php    # Theme functions
└── style.css        # Main stylesheet
```

## Customization

The theme can be customized through:
- **WordPress Customizer**: Appearance > Customize
- **Page Templates**: Assign templates to pages
- **Custom Post Types**: Add events through the admin panel

## Database

- Theme settings are stored in `wp_options` table under `theme_mods_ivuko-theme`
- Events are stored as custom post type `event`
- Bookings are stored as custom post type `booking`
- Inquiries are stored as custom post type `inquiry`
- Sample events are automatically seeded on theme activation

## Current Version

**v2.6.0** - Latest updates:
- Removed weddings navigation and sections per client request
- Added Ivuko logo integration to header
- Replaced all placeholder images with real Ivuko farm photos
- Updated site title to "Ivuko"
- Added logo watermark background on contact page

## Repository

GitHub: https://github.com/AlainKay/ivuko-farm-wordpress

## Support

For questions or issues, please refer to the HANDOVER.md documentation.

## License

Proprietary - All rights reserved

## Credits

Developed for Ivuko Farm, Rwanda
