# Database Information - Ivuko WordPress Theme

## Overview

Your WordPress site is running in Docker containers with all data stored in a MySQL database.

## Database Configuration

**Database Server:** MySQL 8.0 (running in Docker container: `ivuko_db`)
**Database Name:** `ivuko_db`
**Database User:** `ivuko_user`
**Database Password:** `ivuko_password_change_me`
**Root Password:** `root_password_change_me`
**Table Prefix:** `wp_`

**Location:** The database files are stored in a Docker volume named `db_data` which persists even when containers are stopped.

## Where Theme Customizer Data is Stored

All your WordPress Customizer settings (the values your customer edits in Appearance → Customize) are stored in the **`wp_options`** table.

### Specific Storage Details

**Table:** `wp_options`
**Option Name:** `theme_mods_ivuko-theme`
**Data Format:** Serialized PHP array containing all theme modifications

**Current values stored:**
```json
{
  "ivuko_hero_title": "Ivuko Farm",
  "ivuko_hero_subtitle": "A place for feasts, weddings and seasonal events in the heart of Rwanda.",
  "ivuko_hero_image": "https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80",
  "ivuko_hero_cta_primary_text": "Upcoming Feasts",
  "ivuko_hero_cta_primary_link": "/events",
  "ivuko_hero_cta_secondary_text": "Weddings",
  "ivuko_hero_cta_secondary_link": "/weddings",
  "ivuko_phone": "+250 000 000 000",
  "ivuko_email": "info@ivuko.rw",
  "ivuko_address": "Ivuko Farm, Rutobwe, Rwanda",
  "ivuko_instagram": "https://www.instagram.com/ivukohospitality?igsh=b25yYmJnbzRhemly",
  "ivuko_facebook": "",
  "ivuko_twitter": "",
  "ivuko_pinterest": "",
  "ivuko_about_title": "Our Story",
  "ivuko_about_text": "Ivuko is a 100-acre organic farm...",
  "ivuko_wedding_title": "Weddings",
  "ivuko_wedding_text": "From our beautifully restored oak barn...",
  "ivuko_farm_heading": "The Journey of Ivuko Farm",
  "ivuko_weddings_title": "Weddings at Ivuko",
  ...and more
}
```

## How Code and Database Work Together

### The Flow:

1. **Theme code** (in `hero-section.php`, etc.) uses `get_theme_mod('ivuko_hero_title', 'Default Value')`
2. **WordPress looks up** the value in `wp_options` table under `theme_mods_ivuko-theme`
3. **If found in database:** Uses the database value
4. **If NOT found:** Uses the default value from code

### Example:

```php
// In hero-section.php:
$hero_title = get_theme_mod('ivuko_hero_title', 'Ivuko Farm');

// WordPress checks wp_options table:
// - Found in database? → Use that value
// - Not found? → Use 'Ivuko Farm' (the default)
```

## Accessing Your Database

### Method 1: phpMyAdmin (GUI - Easiest)

**URL:** http://localhost:8080
**Login:**
- Username: `root`
- Password: `root_password_change_me`

**To view theme settings:**
1. Go to http://localhost:8080
2. Login with root credentials
3. Click on `ivuko_db` database (left sidebar)
4. Click on `wp_options` table
5. Search for option_name: `theme_mods_ivuko-theme`
6. You'll see all customizer values in the `option_value` column

### Method 2: WP-CLI (Command Line)

WP-CLI is now installed in your WordPress Docker container.

**View all theme settings:**
```bash
docker exec ivuko_wordpress wp option get theme_mods_ivuko-theme --allow-root --format=json
```

**Get a specific setting:**
```bash
docker exec ivuko_wordpress wp option pluck theme_mods_ivuko-theme ivuko_hero_title --allow-root
```

**Update a specific setting:**
```bash
docker exec ivuko_wordpress wp option patch update theme_mods_ivuko-theme ivuko_hero_title "New Title" --allow-root
```

**Run the setup defaults script again:**
```bash
docker exec ivuko_wordpress wp eval-file /var/www/html/wp-content/themes/ivuko-theme/setup-defaults.php --allow-root
```

### Method 3: MySQL Command Line

**Access MySQL directly:**
```bash
docker exec -it ivuko_db mysql -u root -p
# Enter password: root_password_change_me
```

**Then run SQL:**
```sql
USE ivuko_db;
SELECT option_value FROM wp_options WHERE option_name = 'theme_mods_ivuko-theme';
```

## Other WordPress Data Tables

Your WordPress installation uses these tables:

| Table Name | What It Stores |
|------------|----------------|
| `wp_options` | Site settings, theme mods, plugin settings |
| `wp_posts` | Posts, pages, custom post types (events, bookings, inquiries) |
| `wp_postmeta` | Additional data for posts/pages |
| `wp_users` | User accounts |
| `wp_usermeta` | User profile information |
| `wp_terms` | Categories, tags, taxonomies |
| `wp_term_taxonomy` | Taxonomy definitions |
| `wp_term_relationships` | Links posts to categories/tags |
| `wp_comments` | Comments (if enabled) |
| `wp_commentmeta` | Comment metadata |
| `wp_links` | Links (rarely used in modern WP) |

## WP-CLI Common Commands

Now that WP-CLI is installed, here are useful commands:

### Check WordPress status:
```bash
docker exec ivuko_wordpress wp cli info --allow-root
```

### List all options (settings):
```bash
docker exec ivuko_wordpress wp option list --allow-root
```

### List all pages:
```bash
docker exec ivuko_wordpress wp post list --post_type=page --allow-root
```

### Create a new admin user:
```bash
docker exec ivuko_wordpress wp user create newadmin admin@ivuko.rw --role=administrator --user_pass=password123 --allow-root
```

### Export database:
```bash
docker exec ivuko_wordpress wp db export /var/www/html/wp-content/backup.sql --allow-root
```

### Import database:
```bash
docker exec ivuko_wordpress wp db import /var/www/html/wp-content/backup.sql --allow-root
```

### Search and replace in database (useful when changing domain):
```bash
docker exec ivuko_wordpress wp search-replace 'localhost:8000' 'ivuko.rw' --allow-root
```

### Clear all caches:
```bash
docker exec ivuko_wordpress wp cache flush --allow-root
```

## Backup Strategy

### What to Backup:

1. **Database** (contains all content, settings, users)
2. **wp-content folder** (contains themes, plugins, uploads)

### Quick Backup Commands:

**Backup database:**
```bash
# Export to SQL file
docker exec ivuko_wordpress wp db export /var/www/html/wp-content/backup-$(date +%Y%m%d).sql --allow-root

# Copy to your host machine
docker cp ivuko_wordpress:/var/www/html/wp-content/backup-$(date +%Y%m%d).sql ./
```

**Backup wp-content:**
```bash
# Already mapped to your host at:
# /Users/alaine.kayiranga/Desktop/Ivuko project/Ivuko v1/wp-content

# Just tar it:
tar -czf wp-content-backup-$(date +%Y%m%d).tar.gz wp-content/
```

### Automated Backup Script:

Create `backup.sh` in your project root:
```bash
#!/bin/bash
DATE=$(date +%Y%m%d-%H%M%S)
BACKUP_DIR="backups/$DATE"
mkdir -p "$BACKUP_DIR"

# Backup database
docker exec ivuko_wordpress wp db export "/var/www/html/wp-content/db-backup.sql" --allow-root
docker cp ivuko_wordpress:/var/www/html/wp-content/db-backup.sql "$BACKUP_DIR/"

# Backup wp-content
tar -czf "$BACKUP_DIR/wp-content.tar.gz" wp-content/

echo "Backup completed: $BACKUP_DIR"
```

## Reset to Defaults

If you ever need to reset theme customizer settings to defaults:

```bash
docker exec ivuko_wordpress wp option delete theme_mods_ivuko-theme --allow-root
docker exec ivuko_wordpress wp eval-file /var/www/html/wp-content/themes/ivuko-theme/setup-defaults.php --allow-root
```

## Database Volume Management

Your database is stored in a Docker volume for persistence.

**View volume details:**
```bash
docker volume inspect nancarrow-v1_db_data
```

**Backup the entire volume:**
```bash
docker run --rm -v nancarrow-v1_db_data:/data -v $(pwd):/backup ubuntu tar czf /backup/db_volume_backup.tar.gz /data
```

**Restore from volume backup:**
```bash
docker run --rm -v nancarrow-v1_db_data:/data -v $(pwd):/backup ubuntu tar xzf /backup/db_volume_backup.tar.gz -C /
```

## For Your Customer: Understanding the Database

**Simple Explanation:**
- Your website content is stored in a database (like a digital filing cabinet)
- Every time you edit something in WordPress, it updates the database
- The database is separate from the theme files (the code)
- Your customizations in Appearance → Customize are saved in the database
- If you switch themes, your content stays (it's in the database)
- If you update the theme code, your customizations stay (they're in the database)

**What this means:**
✅ Customer can edit content via WordPress admin without affecting code
✅ Developer can update theme code without affecting customer's content
✅ Easy to backup and restore
✅ Can migrate to different servers

## Security Notes

**IMPORTANT:** Change these default passwords in `.env` file before going to production:

```env
MYSQL_PASSWORD=ivuko_password_change_me  ← CHANGE THIS
MYSQL_ROOT_PASSWORD=root_password_change_me  ← CHANGE THIS
```

After changing, restart containers:
```bash
cd "/Users/alaine.kayiranga/Desktop/Ivuko project/Ivuko v1"
docker-compose down
docker-compose up -d
```

## Troubleshooting

### Can't connect to database
```bash
# Check if database container is running
docker-compose ps

# View database logs
docker logs ivuko_db

# Restart database
docker-compose restart db
```

### Database is corrupted
```bash
# Check and repair tables
docker exec ivuko_wordpress wp db check --allow-root
docker exec ivuko_wordpress wp db repair --allow-root
```

### Lost all customizer settings
```bash
# Re-run the defaults setup script
docker exec ivuko_wordpress wp eval-file /var/www/html/wp-content/themes/ivuko-theme/setup-defaults.php --allow-root
```

## Quick Reference

| What You Want | Command |
|---------------|---------|
| View all theme settings | `docker exec ivuko_wordpress wp option get theme_mods_ivuko-theme --allow-root` |
| Reset to defaults | `docker exec ivuko_wordpress wp eval-file /var/www/html/wp-content/themes/ivuko-theme/setup-defaults.php --allow-root` |
| Backup database | `docker exec ivuko_wordpress wp db export backup.sql --allow-root` |
| Access phpMyAdmin | Open http://localhost:8080 |
| Access WordPress admin | Open http://localhost:8000/wp-admin |
| Check WP-CLI version | `docker exec ivuko_wordpress wp --version --allow-root` |

---

**Last Updated:** Setup script run successfully on 2026-01-02
**All Ivuko defaults have been loaded into the database!**
