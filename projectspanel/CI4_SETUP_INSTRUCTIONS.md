# CodeIgniter 4 Migration - Setup Instructions

## ⚠️ CRITICAL: What You Need to Do

Your code has been converted to CI4 format, but **you need the actual CI4 framework** to run it.

## Step 1: Download CodeIgniter 4

### Option A: Using Composer (Recommended)
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/
composer create-project codeigniter4/appstarter ci4_temp
```

Then copy the `system` folder:
```bash
cp -r ci4_temp/system /Applications/XAMPP/xamppfiles/htdocs/blogsadminpannel/
```

### Option B: Manual Download
1. Visit: https://codeigniter.com/download
2. Download CodeIgniter 4 (latest version)
3. Extract the ZIP file
4. Copy the `system` folder to your project root:
   ```bash
   cp -r /path/to/codeigniter4/system /Applications/XAMPP/xamppfiles/htdocs/blogsadminpannel/
   ```

## Step 2: Upgrade PHP (REQUIRED)

**CI4 requires PHP 7.4+**. You currently have PHP 7.3.30.

### On macOS with XAMPP:
1. Download PHP 7.4+ from php.net
2. Or use Homebrew: `brew install php@7.4`
3. Update XAMPP to use the new PHP version

## Step 3: Directory Structure

Your project should look like this:
```
blogsadminpannel/
├── app/                    ✅ Created
│   ├── Config/            ✅ Created
│   ├── Controllers/       ✅ Created
│   ├── Models/            ✅ Created
│   ├── Views/             ✅ Created
│   └── Libraries/         ✅ Created
├── public/                ✅ Created (web root)
│   ├── index.php          ✅ Created
│   ├── assets/            ✅ Copied
│   └── uploads/           ✅ Copied
├── writable/              ✅ Created
│   ├── cache/
│   ├── logs/
│   ├── session/
│   └── uploads/
├── system/                ❌ NEED TO DOWNLOAD
└── .env                   ✅ Created
```

## Step 4: Update Web Server Configuration

### Apache .htaccess
Create `public/.htaccess`:
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

### Update Virtual Host
Point your virtual host to the `public/` directory:
```apache
DocumentRoot "/Applications/XAMPP/xamppfiles/htdocs/blogsadminpannel/public"
```

## Step 5: Update Views

All views in `app/Views/admin/` need these changes:

1. **Remove BASEPATH checks:**
   ```php
   // REMOVE THIS:
   defined('BASEPATH') OR exit('No direct script access allowed');
   ```

2. **Update form helpers:**
   ```php
   // OLD (CI3):
   <?php echo form_open('admin/posts/create'); ?>
   <?php echo form_input(['name' => 'title', 'value' => set_value('title')]); ?>
   
   // NEW (CI4):
   <?= form_open('admin/posts/create') ?>
   <?= csrf_field() ?>
   <input type="text" name="title" value="<?= old('title') ?>">
   ```

3. **Update base_url() calls:**
   ```php
   // Both work, but CI4 prefers:
   <?= base_url('assets/css/admin.css') ?>
   ```

## Step 6: Test

1. Point browser to: `http://localhost/blogsadminpannel/public/`
2. Should redirect to login page
3. Test login functionality
4. Test post creation/editing
5. Test media uploads

## What's Been Converted

✅ **Controllers:**
- `app/Controllers/Auth.php`
- `app/Controllers/BaseController.php`
- `app/Controllers/Admin/Admin.php`
- `app/Controllers/Admin/Dashboard.php`
- `app/Controllers/Admin/Posts.php`
- `app/Controllers/Admin/Media.php`

✅ **Models:**
- `app/Models/PostModel.php`
- `app/Models/UserModel.php`
- `app/Models/MediaModel.php`

✅ **Libraries:**
- `app/Libraries/AdminAuth.php`

✅ **Configuration:**
- `app/Config/App.php`
- `app/Config/Database.php`
- `app/Config/Routes.php`
- `app/Config/Autoload.php`
- `.env` file

## What Still Needs Work

❌ **Views:** Need to remove BASEPATH checks and update form helpers
❌ **Routes:** May need adjustment based on CI4 routing
❌ **Testing:** Need to test all functionality
❌ **Framework Files:** Need to download CI4 `system/` folder

## Backup

Your original CI3 code is in `ci4_backup/` directory.

## Need Help?

- CI4 User Guide: https://codeigniter.com/user_guide/
- Migration Guide: https://codeigniter.com/user_guide/installation/upgrade_4xx.html
- Forum: https://forum.codeigniter.com/
