# CodeIgniter 4 Migration Guide

## ⚠️ IMPORTANT: This is a MAJOR Migration

Upgrading from CodeIgniter 3 to CodeIgniter 4 requires:
- **PHP 7.4+** (You currently have PHP 7.3.30 - needs upgrade)
- Complete rewrite of controllers, models, and configuration
- New directory structure
- Different routing system
- Different database query syntax

## Prerequisites

1. **Upgrade PHP to 7.4+**
   ```bash
   # Check your PHP version
   php -v
   
   # You need PHP 7.4 or higher for CI4
   ```

2. **Download CodeIgniter 4**
   - Visit: https://codeigniter.com/download
   - Download the latest CI4 framework
   - Or use Composer: `composer create-project codeigniter4/appstarter`

## Migration Steps

### Step 1: Install CodeIgniter 4

1. Download CI4 framework
2. Extract to a temporary location
3. Copy the `system` folder to your project root
4. The directory structure should be:
   ```
   blogsadminpannel/
   ├── app/          (your application code)
   ├── public/       (web root - move index.php here)
   ├── system/       (CI4 framework)
   ├── writable/     (cache, logs, uploads)
   └── .env          (configuration)
   ```

### Step 2: Directory Structure Changes

- `application/` → `app/`
- `application/controllers/` → `app/Controllers/`
- `application/models/` → `app/Models/`
- `application/views/` → `app/Views/`
- `application/config/` → `app/Config/`
- `application/libraries/` → `app/Libraries/`
- `application/helpers/` → `app/Helpers/`

### Step 3: Key Code Changes

#### Controllers
- Add namespace: `namespace App\Controllers;`
- Extend `BaseController` instead of `CI_Controller`
- Use `$this->request->getPost()` instead of `$this->input->post()`
- Use `return view()` instead of `$this->load->view()`
- Use `return redirect()->to()` instead of `redirect()`

#### Models
- Add namespace: `namespace App\Models;`
- Extend `CodeIgniter\Model` instead of `CI_Model`
- Use `$this->db` directly (no need to load)
- Define `$table` and `$allowedFields`

#### Views
- Remove `defined('BASEPATH')` checks
- Use `<?= csrf_field() ?>` for forms
- Use `old('field_name')` instead of `set_value()`

#### Database
- Query builder syntax mostly the same
- Use `$db = \Config\Database::connect();` to get database instance

### Step 4: Configuration

1. **Database**: Update `app/Config/Database.php`
2. **Routes**: Update `app/Config/Routes.php` (completely different syntax)
3. **App Config**: Update `app/Config/App.php`
4. **Environment**: Create `.env` file for configuration

### Step 5: Authentication

The authentication library needs to be converted to CI4 format:
- Use Services pattern
- Use Session service
- Update all session calls

## Files Converted

I've created CI4 versions of key files in the `app/` directory:
- `app/Controllers/BaseController.php`
- `app/Config/App.php`
- `app/Config/Database.php`
- `app/Config/Routes.php`

## Next Steps

1. **Upgrade PHP to 7.4+**
2. **Download and install CI4 framework**
3. **Convert remaining controllers** (see examples in `app/Controllers/`)
4. **Convert remaining models** (see examples in `app/Models/`)
5. **Update all views** (remove BASEPATH checks, update form helpers)
6. **Test thoroughly**

## Important Notes

- Your database structure can stay the same
- All your views need minor updates
- All controllers need complete rewrite
- All models need complete rewrite
- Routing system is completely different

## Backup

Your CI3 code is backed up in `ci4_backup/` directory.

## Need Help?

Refer to:
- CI4 User Guide: https://codeigniter.com/user_guide/
- Migration Guide: https://codeigniter.com/user_guide/installation/upgrade_4xx.html
