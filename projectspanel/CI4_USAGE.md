# CodeIgniter 4 Usage Guide

## Important: Using CodeIgniter 4

This project has been migrated to **CodeIgniter 4**. Make sure you're accessing the application through the **`public/`** directory.

## Accessing the Application

### For Local Development (XAMPP)
- **URL**: `http://localhost/blogsadminpannel/public/`
- Or configure your web server to point to the `public/` folder as the document root

### For Production Server
- Point your web server's document root to the `public/` folder
- Or access via: `https://yourdomain.com/blogsadminpannel/public/`

## Key Differences from CI3

1. **Entry Point**: Use `public/index.php` instead of root `index.php`
2. **Directory Structure**: 
   - `application/` → `app/`
   - Views are in `app/Views/`
   - Controllers are in `app/Controllers/`
3. **Syntax**: Views use `<?= ?>` short tags and `base_url()` helper
4. **Routes**: Defined in `app/Config/Routes.php`

## Settings Implementation

The Settings functionality has been fully implemented in CI4:

- **Controller**: `app/Controllers/Admin/Settings.php`
- **Model**: `app/Models/SettingsModel.php`
- **View**: `app/Views/admin/settings/index.php`
- **Route**: `admin/settings` → `Admin\Settings::index`

### Features:
- General Settings (Site Name, Description, Email)
- SEO Settings (Meta Title, Description, Keywords)
- Tabbed interface
- Form validation
- Settings are stored in the `settings` table

## Database

The database structure remains the same. Make sure your `app/Config/Database.php` has the correct credentials.

## Troubleshooting

### If you see CI3 errors:
- Make sure you're accessing via `public/` directory
- Check that `public/index.php` exists
- Verify `.htaccess` in `public/` folder

### If Settings page doesn't load:
- Check that `app/Controllers/Admin/Settings.php` exists
- Verify route in `app/Config/Routes.php`
- Check database connection in `app/Config/Database.php`
- Ensure `settings` table exists in database

## Configuration

Update `app/Config/App.php` with your correct `baseURL`:
```php
public string $baseURL = 'http://yourdomain.com/blogsadminpannel/public/';
```

Or leave it empty for auto-detection:
```php
public string $baseURL = '';
```
