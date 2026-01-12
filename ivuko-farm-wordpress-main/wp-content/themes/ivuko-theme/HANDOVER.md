# Ivuko WordPress Theme - Handover Documentation

## Overview
This is a custom WordPress theme built specifically for Ivuko Farm. It includes customizable sections for events, weddings, farm story, and contact information.

## For Your Customer: How to Make Changes

### 1. Editing Content via WordPress Admin

Your customer can edit most content without touching code by going to:
**WordPress Admin → Appearance → Customize**

Here's what they can edit:

#### **Homepage Hero Section**
- Hero title (default: "Ivuko Farm")
- Hero subtitle
- Hero background image URL
- Primary button text and link
- Secondary button text and link

#### **Contact Information**
- Phone number
- Email address
- Physical address

#### **Social Media**
- Instagram URL
- Facebook URL (optional)
- Twitter URL (optional)
- Pinterest URL (optional)

#### **About/Story Section**
- About title
- About text
- About link

#### **Wedding Section**
- Wedding title
- Wedding description
- Wedding link

#### **Farm Story Page**
- Farm heading
- Introduction paragraph
- Four story sections (each with title and text)

#### **Weddings Page**
- Weddings title
- Weddings description

### 2. How Code and Customizer Work Together

**Important concept:**
- The **theme files** (PHP) contain fallback/default values
- The **WordPress Customizer** overrides these with customer edits
- Edits are saved in the **database** (not in files)

**Flow:**
```
Customer edits in Customizer → Saves to database → Displays on website
If no edits made → Uses defaults from theme files
```

### 3. Pages and Templates

The theme includes these page templates:

| Template Name | What It's For | How to Use |
|--------------|---------------|------------|
| **Default Template** | Regular pages | Create page, don't select template |
| **Contact** | Contact page with map, info, form | Create page, select "Contact" template |
| **Farm Story** | Farm history and story | Create page, select "Farm Story" template |
| **Weddings** | Wedding venue information | Create page, select "Weddings" template |

**To apply a template:**
1. Edit page in WordPress admin
2. Look for "Page Attributes" or "Template" panel on right side
3. Select desired template from dropdown
4. Click "Update"

### 4. Managing Content

#### **Navigation Menus**
**Location:** WordPress Admin → Appearance → Menus

Current menus:
- **Primary Menu** (top right): Home, About, Contact, etc.

To edit:
1. Go to Appearance → Menus
2. Select "Primary Menu"
3. Add/remove/reorder pages
4. Click "Save Menu"

#### **Events** (if using events system)
**Location:** WordPress Admin → Events → Add New

#### **Bookings/Inquiries**
**Location:** WordPress Admin → Bookings or Inquiries

#### **Media (Images)**
**Location:** WordPress Admin → Media → Add New

**Best practices:**
- Upload images at least 1920px wide for hero/banner images
- Optimize images before uploading (use tools like TinyPNG)
- Use descriptive file names (e.g., "ivuko-farm-barn.jpg")

### 5. Contact Forms

The contact page has a built-in contact form. Form submissions are:
- Sent via email to the address in Settings → General
- Stored in database (check Inquiries in admin)

## For Developers: Initial Setup

### One-Time Setup After Installation

Simply activate the theme in WordPress admin (Appearance > Themes > Activate "Ivuko").

The theme includes default values in the code that will be used until the customer makes edits via the Customizer. All Ivuko branding, colors, and content are pre-configured.

### File Structure

```
ivuko-theme/
├── inc/
│   ├── customizer.php          # Customizer settings (what appears in Appearance → Customize)
│   ├── custom-post-types.php   # Events, Bookings, Inquiries
│   └── theme-support.php       # Theme features
├── page-templates/
│   ├── template-contact.php    # Contact page template
│   ├── template-farm-story.php # Farm Story page template
│   └── template-weddings.php   # Weddings page template
├── template-parts/
│   └── hero-section.php        # Reusable hero component
├── js/
│   └── main.js                 # AJAX forms, mobile menu
├── style.css                   # All theme styles
├── front-page.php              # Homepage template
├── header.php                  # Site header
├── footer.php                  # Site footer with Instagram icon
├── functions.php               # Theme initialization
└── setup-defaults.php          # WP-CLI script for initial setup
```

### Key Files for Common Edits

**Want to change...** | **Edit this file...**
---|---
Default values customer sees in Customizer | `inc/customizer.php`
What Customizer fields are available | `inc/customizer.php`
Footer layout | `footer.php`
Header/navigation | `header.php`
Homepage structure | `front-page.php`
Contact page layout | `page-templates/template-contact.php`
Styles/colors | `style.css`

### Theme Customizer Options

All customizer options use the prefix `ivuko_` followed by the setting name.

**Example:**
```php
get_theme_mod('ivuko_hero_title', 'Ivuko Farm');
```

This retrieves the hero title from database, or uses 'Ivuko Farm' if not set.

### Contact Information

The theme uses these values throughout:
- **Phone:** `+250 000 000 000`
- **Email:** `info@ivuko.rw`
- **Location:** `Ivuko Farm, Rutobwe, Rwanda`
- **Coordinates:** `1°59'13.6"S 29°50'34.0"E`
- **Instagram:** `https://www.instagram.com/ivukohospitality?igsh=b25yYmJnbzRhemly`

### Updating Contact Info Globally

Contact information appears in:
1. **Customizer settings** (`inc/customizer.php` - defaults)
2. **Contact page template** (`page-templates/template-contact.php` - hardcoded in map/grid)
3. **Front page** (`front-page.php` - contact strip section)

**To update globally:**
- Customer should edit via Customizer
- Developer should update defaults in `inc/customizer.php`

## Customer Success Tips

### What Your Customer Should Know

1. **Always use the Customizer first**
   - Most content can be changed without code
   - Changes are immediate and reversible
   - No risk of breaking the site

2. **Page templates are powerful**
   - Different templates for different purposes
   - Easy to switch templates on any page
   - Each template has its own layout

3. **Images matter**
   - High-quality images make the site shine
   - Compress before uploading
   - Use relevant file names for SEO

4. **Keep it simple**
   - Don't change what works
   - Test changes on a staging site first
   - Keep backups before major updates

5. **When to call for help**
   - Customizer doesn't have the field you need → Developer can add it
   - Layout needs to change → Developer work required
   - New page template needed → Developer work required
   - Site is broken → Check recent changes first, then call developer

## Support and Maintenance

### Regular Maintenance Tasks

**Monthly:**
- Update WordPress core
- Update plugins
- Check contact form submissions
- Review site analytics

**Quarterly:**
- Review and refresh homepage content
- Update event listings
- Add new photos to media library
- Test all forms and links

**Yearly:**
- Full content audit
- Design refresh (if needed)
- Performance optimization
- Security audit

### Backup Strategy

Recommended: Use a backup plugin like:
- UpdraftPlus
- BackupBuddy
- VaultPress

Schedule:
- **Database:** Daily
- **Files:** Weekly
- **Full site:** Before any major updates

## Troubleshooting

### "My changes aren't showing"

1. Check if you saved in Customizer
2. Clear browser cache (Ctrl+Shift+R or Cmd+Shift+R)
3. Check if caching plugin is active (clear cache)
4. Try in incognito/private browsing mode

### "Customizer section is missing"

- Make sure theme is activated
- Try deactivating plugins to check for conflicts
- Check that `inc/customizer.php` is present

### "Contact form not sending emails"

1. Check WordPress Settings → General → Email Address
2. Verify email server is working (use plugin like WP Mail SMTP)
3. Check spam folder
4. Review server email logs

### "Page template not appearing"

1. Make sure you're editing a Page (not Post)
2. Look for "Page Attributes" or "Template" in editor
3. Some templates only work on specific pages
4. Try switching to default editor if using block editor

## Next Steps After Handover

### For Customer:

1. **Familiarize yourself with WordPress admin**
   - Watch WordPress.org tutorials
   - Practice making small edits
   - Test on a staging site if possible

2. **Customize your content**
   - Go to Appearance → Customize
   - Update hero text, contact info, etc.
   - Upload your own images

3. **Create your pages**
   - Use the page templates provided
   - Add your content and media
   - Build out your navigation

4. **Set up events/bookings** (if using)
   - Add your first event
   - Test the booking form
   - Configure email notifications

5. **Launch checklist**
   - All content proofread
   - All images optimized
   - Contact forms tested
   - Social links working
   - Mobile responsive check
   - Browser compatibility check

### For Developer:

1. Activate the Ivuko theme
2. Verify sample events were auto-created (Events > All Events)
3. Create initial pages (Home, Events, Our Story, Contact)
4. Assign page templates where needed
5. Configure navigation menus (Appearance > Menus)
6. Upload customer's images to Media Library
7. Set up staging environment (if needed)
8. Document any custom features
9. Provide training session for client
10. Set up monitoring/backups
11. Hand over credentials securely

## Contact

For technical support or questions about this theme:
- Developer: [Your contact information]
- Documentation: This file
- WordPress Support: https://wordpress.org/support/

---

**Built with ❤️ for Ivuko Farm**
