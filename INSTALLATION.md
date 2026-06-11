# Real Estate Website Installation Guide

## Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- Composer (optional, for dependency management)

## Installation Steps

### 1. Database Setup
1. Create a new MySQL database called `real_estate`
2. Import the database structure from `db_structure/real_estate_db.sql`

### 2. Configuration
1. Update `includes/config.php` with your database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'real_estate');
```

### 3. File Permissions
Ensure the web server has read access to all files and write access to:
- `error.log` (for error logging)

### 4. Web Server Configuration
Configure your web server to serve files from the project root directory.

### 5. Access the Application
Visit your domain or localhost to access the real estate website.

## Security Notes
- Change default database credentials before going to production
- Ensure error logging is enabled in production
- Regularly backup your database
- Keep PHP and MySQL updated

## Troubleshooting
1. If you see database connection errors, verify your MySQL credentials in `includes/config.php`
2. If you see "Property not found" errors, ensure your database contains property records
3. Check `error.log` for detailed error information