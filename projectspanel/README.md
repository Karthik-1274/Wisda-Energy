# Blog Admin Panel - CodeIgniter 3

A comprehensive blog administration panel built with CodeIgniter 3, featuring advanced content management capabilities.

## Features

- **Posts Management**: Create, edit, delete, and manage blog posts with rich text editor
- **Categories & Tags**: Organize content with categories and tags
- **User Management**: Manage admin users with role-based permissions (Admin, Editor, Author)
- **Comments Moderation**: Approve, reject, edit, and delete comments
- **Media Library**: Upload and manage media files (images, documents)
- **Settings**: Configure site settings and SEO options
- **Custom Fields**: Add custom fields to posts
- **Theme Management**: Manage and activate themes
- **Analytics Dashboard**: View statistics and recent activity

## Requirements

- PHP 5.6+ (PHP 7.4+ recommended)
- MySQL 5.6+ or MariaDB
- Apache with mod_rewrite enabled
- CodeIgniter 3.x (included)

## Installation

1. **Extract CodeIgniter 3** to the project directory (if not already included)
   - Download from https://codeigniter.com/en/download
   - Extract the `system` folder to the project root

2. **Configure Database**
   - Create a MySQL database named `blog_admin` (or your preferred name)
   - Import the database schema from `database/migrations.sql`
   - Update database credentials in `application/config/database.php`

3. **Configure Application**
   - Update `base_url` in `application/config/config.php`
   - Generate a new encryption key and update it in `application/config/config.php`
   - Ensure `application/cache` and `application/logs` directories are writable

4. **Set Permissions**
   - Make sure `uploads/media` directory is writable (chmod 755 or 777)

5. **Access Admin Panel**
   - Navigate to: `http://localhost/blogsadminpannel/auth/login`
   - Default credentials:
     - Username: `admin`
     - Password: `admin123`

## Default Login Credentials

- **Username**: admin
- **Password**: admin123

**Important**: Change the default password immediately after first login!

## Project Structure

```
blogsadminpannel/
├── application/
│   ├── config/          # Configuration files
│   ├── controllers/     # Controllers
│   ├── models/          # Models
│   ├── views/           # Views
│   ├── libraries/       # Custom libraries
│   └── helpers/         # Helper functions
├── assets/
│   ├── css/             # Stylesheets
│   └── js/              # JavaScript files
├── uploads/
│   └── media/           # Uploaded media files
├── database/
│   └── migrations.sql   # Database schema
└── system/              # CodeIgniter core (if included)
```

## Database Schema

The database includes the following tables:
- `users` - Admin users
- `posts` - Blog posts
- `categories` - Post categories
- `tags` - Post tags
- `post_categories` - Post-category relationships
- `post_tags` - Post-tag relationships
- `comments` - Post comments
- `media` - Media library
- `settings` - Site settings
- `custom_fields` - Custom post fields
- `themes` - Theme management

## Security Features

- Password hashing using PHP's `password_hash()`
- CSRF protection (CodeIgniter built-in)
- XSS filtering
- SQL injection prevention (Active Record)
- Session-based authentication
- Role-based access control

## Usage

### Creating a Post

1. Navigate to **Posts** > **New Post**
2. Enter title, content, and select status
3. Choose categories and tags
4. Add featured image (optional)
5. Add custom fields (optional)
6. Click **Create Post**

### Managing Comments

1. Navigate to **Comments**
2. Filter by status (Pending, Approved, Rejected)
3. Click **Approve** or **Reject** to moderate
4. Click **Edit** to modify comment content

### Uploading Media

1. Navigate to **Media Library**
2. Click **Upload Media**
3. Select files (images, PDFs, documents)
4. Files will be uploaded and stored in `uploads/media/`

### Managing Users

1. Navigate to **Users** (Admin only)
2. Click **New User** to create
3. Assign roles: Admin, Editor, or Author
4. Edit or delete users as needed

## Configuration

### Base URL
Update in `application/config/config.php`:
```php
$config['base_url'] = 'http://localhost/blogsadminpannel/';
```

### Database
Update in `application/config/database.php`:
```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'blog_admin',
    ...
);
```

### Encryption Key
Generate a new key and update in `application/config/config.php`:
```php
$config['encryption_key'] = 'your-32-character-encryption-key-here';
```

## Troubleshooting

### 404 Errors
- Ensure mod_rewrite is enabled in Apache
- Check `.htaccess` file exists
- Verify `base_url` is correct

### Database Connection Errors
- Verify database credentials
- Ensure database exists
- Check MySQL service is running

### Upload Errors
- Check `uploads/media` directory permissions
- Verify PHP upload settings in `php.ini`
- Check file size limits

### Session Errors
- Ensure `application/cache` is writable
- Check PHP session configuration

## Development

### Adding Custom Features

1. **New Controller**: Create in `application/controllers/`
2. **New Model**: Create in `application/models/`
3. **New View**: Create in `application/views/admin/`
4. **Routes**: Add to `application/config/routes.php`

### Customization

- **Styling**: Modify `assets/css/admin.css`
- **JavaScript**: Modify `assets/js/admin.js`
- **Layout**: Edit `application/views/admin/layouts/`

## License

This project is open source and available for use and modification.

## Support

For issues or questions, please refer to:
- CodeIgniter 3 Documentation: https://codeigniter.com/userguide3/
- CodeIgniter Forums: https://forum.codeigniter.com/

## Notes

- This is a development/admin panel - not intended for public-facing use
- Always change default credentials in production
- Regularly backup your database
- Keep CodeIgniter and PHP updated for security
