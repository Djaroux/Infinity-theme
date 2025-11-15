# Installation Guide - Infinity 2025 Theme

## Prerequisites

Before installing the Infinity 2025 theme, ensure your environment meets the following requirements:

### Server Requirements
- **PHP**: Version 8.0 or higher
- **WordPress**: Version 6.0 or higher
- **MySQL**: Version 5.7 or higher / MariaDB 10.3 or higher
- **HTTPS**: Recommended for production environments

### Development Requirements
- **Node.js**: Version 16.x or higher
- **npm**: Version 8.x or higher
- **Composer**: Version 2.x or higher
- **Git**: For version control (optional but recommended)

### Recommended PHP Extensions
- `mbstring` - Multibyte string support
- `gd` or `imagick` - Image processing
- `curl` - HTTP requests
- `zip` - Archive handling
- `xml` - XML processing

## Installation Steps

### 1. Download the Theme

Navigate to your WordPress themes directory:

```bash
cd wp-content/themes/
```

Clone or download the theme:

```bash
# If using Git
git clone [repository-url] infinity-2025

# Or download and extract the ZIP file to wp-content/themes/infinity-2025
```

### 2. Install PHP Dependencies

Navigate to the theme directory and install Composer dependencies:

```bash
cd infinity-2025
composer install
```

For production environments, use:

```bash
composer install --no-dev --optimize-autoloader
```

### 3. Install Node Dependencies

Install npm packages required for asset compilation:

```bash
npm install
```

### 4. Configure Development Environment

The theme includes a development mode for easier debugging:

**Option A: Using wp-config.php**

Add this constant to your `wp-config.php` file:

```php
define('INFINITY_DEV_MODE', true);
```

**Option B: Using .env file** (if using Bedrock or similar)

```
INFINITY_DEV_MODE=true
```

Development mode enables:
- Detailed error logging
- Asset source maps
- Hot module replacement (HMR)
- Debug information in templates

**Important**: Always set `INFINITY_DEV_MODE` to `false` in production!

### 5. Build Assets

#### For Development

Run the development build with file watching:

```bash
npm run dev
```

This command will:
- Compile SCSS to CSS
- Process JavaScript files
- Generate source maps
- Watch for file changes and auto-rebuild

#### For Production

Build optimized assets for production:

```bash
npm run build
```

This command will:
- Minify CSS and JavaScript
- Optimize images
- Remove source maps
- Generate versioned asset files

### 6. Activate the Theme

#### Via WordPress Admin

1. Log in to your WordPress admin panel
2. Navigate to **Appearance > Themes**
3. Find "Infinity 2025" in the theme list
4. Click **Activate**

#### Via WP-CLI

```bash
wp theme activate infinity-2025
```

## Post-Installation Configuration

### 1. Theme Settings

After activation, configure your theme:

1. Go to **Appearance > Customize**
2. Configure:
   - Site Identity (logo, site icon)
   - Colors and Typography
   - Header and Footer settings
   - Homepage settings

### 2. Required Plugins

The theme may suggest installing recommended plugins. Install them via:

- **Appearance > Install Plugins** (if using TGMPA)
- Or manually through **Plugins > Add New**

### 3. Import Demo Content (Optional)

If demo content is available:

1. Go to **Tools > Import**
2. Select **WordPress** importer
3. Upload the demo content XML file
4. Import posts, pages, and media

### 4. Permalink Settings

Ensure pretty permalinks are enabled:

1. Go to **Settings > Permalinks**
2. Select **Post name** or custom structure
3. Click **Save Changes**

## Development Workflow

### File Structure

```
infinity-2025/
├── app/                  # Application logic
│   ├── Core/            # Core functionality
│   ├── Models/          # Data models
│   ├── Controllers/     # Request handlers
│   └── Services/        # Business logic
├── assets/              # Source assets
│   ├── scss/           # Stylesheets
│   ├── js/             # JavaScript
│   └── img/            # Images
├── config/              # Configuration files
├── dist/                # Compiled assets (auto-generated)
├── languages/           # Translation files
├── templates/           # Template files
│   ├── components/     # Reusable components
│   ├── layouts/        # Layout templates
│   └── pages/          # Page templates
└── vendor/              # Composer dependencies
```

### Available npm Scripts

```bash
# Development with watch mode
npm run dev

# Production build
npm run build

# Watch files without building
npm run watch

# Lint CSS
npm run lint:css

# Lint JavaScript
npm run lint:js

# Fix CSS issues
npm run fix:css

# Fix JavaScript issues
npm run fix:js
```

## Troubleshooting

### Assets Not Loading

1. Verify assets are compiled: `npm run build`
2. Check file permissions (755 for directories, 644 for files)
3. Clear WordPress cache
4. Check browser console for errors

### White Screen / Fatal Error

1. Enable WordPress debug mode in `wp-config.php`:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);
   ```
2. Check `wp-content/debug.log` for errors
3. Verify PHP version compatibility
4. Ensure all Composer dependencies are installed

### Composer Issues

```bash
# Clear Composer cache
composer clear-cache

# Update dependencies
composer update

# Reinstall dependencies
rm -rf vendor/
composer install
```

### npm Issues

```bash
# Clear npm cache
npm cache clean --force

# Remove and reinstall node_modules
rm -rf node_modules/
npm install

# Use legacy peer deps if conflicts occur
npm install --legacy-peer-deps
```

## Production Deployment

### Pre-Deployment Checklist

- [ ] Set `INFINITY_DEV_MODE` to `false`
- [ ] Run `composer install --no-dev --optimize-autoloader`
- [ ] Run `npm run build`
- [ ] Test on staging environment
- [ ] Verify all pages load correctly
- [ ] Check responsive design on multiple devices
- [ ] Test forms and interactive elements
- [ ] Verify SEO meta tags
- [ ] Check page load performance
- [ ] Ensure HTTPS is enabled

### Deployment Steps

1. **Build Production Assets**
   ```bash
   npm run build
   composer install --no-dev --optimize-autoloader
   ```

2. **Upload Files**
   Upload these directories to your server:
   - `/app`
   - `/config`
   - `/dist`
   - `/languages`
   - `/templates`
   - `/vendor`
   - All root files (style.css, functions.php, etc.)

3. **Set Permissions**
   ```bash
   find . -type d -exec chmod 755 {} \;
   find . -type f -exec chmod 644 {} \;
   ```

4. **Activate Theme**
   ```bash
   wp theme activate infinity-2025
   ```

5. **Clear Caches**
   - WordPress object cache
   - Page cache (if using caching plugin)
   - CDN cache (if applicable)

## Support

For issues, questions, or contributions:

- **Documentation**: [Link to documentation]
- **Issue Tracker**: [Link to issue tracker]
- **Support Forum**: [Link to support forum]
- **Email**: contact@infinitystudio.com

## License

This theme is licensed under the GPL v2 or later.

---

Last updated: November 15, 2025
