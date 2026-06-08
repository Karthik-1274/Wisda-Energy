# PHP Version Requirements for CodeIgniter 4

## Minimum PHP Version

**CodeIgniter 4 requires PHP 7.4 or higher**

### Recommended Versions:
- **PHP 7.4** - Minimum required (End of Life: Nov 2022)
- **PHP 8.0** - Supported (End of Life: Nov 2023)
- **PHP 8.1** - Supported (End of Life: Nov 2024)
- **PHP 8.2** - Supported (Recommended)
- **PHP 8.3** - Supported (Latest)

## Check Your Current PHP Version

### On Command Line:
```bash
php -v
```

### On macOS with XAMPP:
```bash
/Applications/XAMPP/xamppfiles/bin/php -v
```

### In PHP File:
Create a file `phpinfo.php`:
```php
<?php
phpinfo();
?>
```
Visit it in your browser to see detailed PHP information.

## Upgrade PHP for CodeIgniter 4

### Option 1: Upgrade XAMPP (Easiest)
1. Download latest XAMPP from: https://www.apachefriends.org/
2. Install it (it includes PHP 8.x)
3. Update your project to use the new PHP version

### Option 2: Install PHP via Homebrew (macOS)
```bash
# Install PHP 8.2 (recommended)
brew install php@8.2

# Or install PHP 8.3 (latest)
brew install php@8.3

# Link it
brew link php@8.2
```

### Option 3: Use Multiple PHP Versions
```bash
# Install PHP version manager
brew install php-version

# List available versions
php-version

# Switch to PHP 8.2
php-version 8.2
```

## PHP Extensions Required

CodeIgniter 4 requires these PHP extensions (usually included by default):

### Required Extensions:
- ✅ `intl` - Internationalization
- ✅ `mbstring` - Multibyte string handling
- ✅ `curl` - HTTP client
- ✅ `json` - JSON support
- ✅ `xml` - XML parsing
- ✅ `zip` - ZIP archive support

### Check Installed Extensions:
```bash
php -m
```

### Install Missing Extensions (macOS):
```bash
# For Homebrew PHP
brew install php@8.2-intl
brew install php@8.2-mbstring
# etc.
```

## PHP Configuration

### Required Settings in `php.ini`:

```ini
; Memory limit (recommended: 256M or higher)
memory_limit = 256M

; Upload file size (adjust as needed)
upload_max_filesize = 10M
post_max_size = 10M

; Error reporting (for development)
display_errors = On
error_reporting = E_ALL

; Timezone
date.timezone = UTC
```

### Find Your `php.ini` File:
```bash
php --ini
```

## Compatibility Notes

### PHP 8.2+ Changes:
- **Dynamic Properties Deprecated**: CI4 handles this automatically
- **Null Safety**: CI4 uses proper null handling
- **Named Arguments**: CI4 supports modern PHP features

### PHP 8.0+ Features Used:
- Typed properties
- Constructor property promotion
- Match expressions
- Nullsafe operator

## Verify Installation

### Test PHP Version:
```bash
php -v
# Should show PHP 7.4.0 or higher
```

### Test CodeIgniter 4 Compatibility:
Create `test_ci4.php`:
```php
<?php
// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    die('PHP 7.4+ required. Current: ' . PHP_VERSION);
}

// Check required extensions
$required = ['intl', 'mbstring', 'curl', 'json', 'xml'];
$missing = [];

foreach ($required as $ext) {
    if (!extension_loaded($ext)) {
        $missing[] = $ext;
    }
}

if (!empty($missing)) {
    die('Missing extensions: ' . implode(', ', $missing));
}

echo "✅ PHP " . PHP_VERSION . " is compatible with CodeIgniter 4!\n";
echo "✅ All required extensions are installed!\n";
```

Run it:
```bash
php test_ci4.php
```

## For Production Server

### Check Server PHP Version:
1. Create `phpinfo.php` in your web root
2. Visit: `https://yourdomain.com/phpinfo.php`
3. Look for "PHP Version" line

### Update PHP on Production:
- **cPanel**: Use "Select PHP Version" tool
- **Plesk**: Use "PHP Settings"
- **VPS/Dedicated**: Update via package manager (apt/yum)

## Troubleshooting

### "PHP version too old" Error:
- Upgrade PHP to 7.4+
- Restart web server after upgrade

### "Extension not found" Error:
- Install missing extension
- Enable it in `php.ini`
- Restart web server

### XAMPP PHP Version:
- XAMPP 8.x includes PHP 8.x
- XAMPP 7.x includes PHP 7.x
- Download latest XAMPP for PHP 8.x

## Quick Reference

| CodeIgniter Version | Minimum PHP | Recommended PHP |
|---------------------|-------------|-----------------|
| CI 3.x              | PHP 5.6+    | PHP 7.2+        |
| CI 4.x              | PHP 7.4+    | PHP 8.2+        |

## Next Steps

1. ✅ Check your PHP version: `php -v`
2. ✅ Upgrade to PHP 7.4+ if needed
3. ✅ Verify required extensions are installed
4. ✅ Test CodeIgniter 4 compatibility
5. ✅ Proceed with CI4 installation

---

**Note**: This project is configured for CodeIgniter 4, which requires PHP 7.4 or higher.
