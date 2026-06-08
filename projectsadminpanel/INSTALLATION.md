# Installation Guide

## Step 1: Download CodeIgniter 3

Since CodeIgniter 3 is not included in this repository, you need to download it:

1. Visit: https://codeigniter.com/en/download
2. Download CodeIgniter 3.x (latest stable version)
3. Extract the downloaded file
4. Copy the `system` folder to your project root:
   ```
   blogsadminpannel/
   └── system/  (copy from CodeIgniter download)
   ```

## Step 2: Database Setup

1. Create a MySQL database:
   ```sql
   CREATE DATABASE blog_admin;
   ```

2. Import the schema:
   ```bash
   mysql -u root -p blog_admin < database/migrations.sql
   ```
   
   Or use phpMyAdmin:
   - Open phpMyAdmin
   - Select `blog_admin` database
   - Go to Import tab
   - Select `database/migrations.sql`
   - Click Go

3. Update database credentials in `application/config/database.php`:
   ```php
   'hostname' => 'localhost',
   'username' => 'root',
   'password' => 'your_password',
   'database' => 'blog_admin',
   ```

## Step 3: Configure Application

1. Update `base_url` in `application/config/config.php`:
   ```php
   $config['base_url'] = 'http://localhost/blogsadminpannel/';
   ```

2. Generate encryption key:
   - Visit: https://www.codeigniter.com/userguide3/libraries/encryption.html
   - Or use: `openssl rand -base64 32`
   - Update in `application/config/config.php`:
     ```php
     $config['encryption_key'] = 'your-generated-key-here';
     ```

## Step 4: Set Permissions

Make sure these directories are writable:
```bash
chmod 755 application/cache
chmod 755 application/logs
chmod 755 uploads/media
```

Or on Windows, ensure these folders have write permissions.

## Step 5: Generate Default Admin Password Hash

The default password in the migration might not work. Generate a new hash:

1. Create a temporary PHP file:
   ```php
   <?php
   echo password_hash('admin123', PASSWORD_DEFAULT);
   ?>
   ```

2. Run it and copy the output

3. Update the database:
   ```sql
   UPDATE users SET password = 'your-generated-hash' WHERE username = 'admin';
   ```

## Step 6: Access Admin Panel

1. Start your web server (XAMPP, WAMP, etc.)
2. Navigate to: `http://localhost/blogsadminpannel/auth/login`
3. Login with:
   - Username: `admin`
   - Password: `admin123`

## Troubleshooting

### 404 Errors
- Check `.htaccess` file exists
- Enable mod_rewrite in Apache
- Verify `base_url` is correct

### Database Connection
- Verify MySQL is running
- Check database credentials
- Ensure database exists

### Session Issues
- Check `application/cache` is writable
- Verify PHP session settings

### Password Not Working
- Generate new password hash (see Step 5)
- Update database with new hash
