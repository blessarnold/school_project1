// File: SETUP_AND_DEPLOYMENT.md
// St. Lawrence School Website - Complete Setup Guide

# St. Lawrence Secondary School Website
## Complete Setup, Deployment & Security Guide

---

## TABLE OF CONTENTS

1. [Initial Setup](#initial-setup)
2. [Database Configuration](#database-configuration)
3. [Server Configuration](#server-configuration)
4. [Security Implementation](#security-implementation)
5. [SEO Implementation](#seo-implementation)
6. [Deployment Instructions](#deployment-instructions)
7. [Maintenance & Backups](#maintenance--backups)
8. [Troubleshooting](#troubleshooting)

---

## INITIAL SETUP

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server with mod_rewrite enabled
- SSL Certificate (for HTTPS)
- FTP or SSH access to hosting server

### Step 1: Download Project Files

```bash
# Clone or download project files
wget https://your-repo/st-lawrence-school.zip
unzip st-lawrence-school.zip
cd st-lawrence-school
```

### Step 2: Create Required Directories

```bash
# Create upload directories
mkdir -p uploads/news
mkdir -p uploads/gallery
mkdir -p uploads/staff
mkdir -p uploads/documents
mkdir -p logs

# Set proper permissions
chmod 755 uploads
chmod 755 uploads/*
chmod 755 logs
```

### Step 3: Install Project Dependencies

If using Composer (recommended):

```bash
composer install
```

---

## DATABASE CONFIGURATION

### Step 1: Create Database

```sql
-- Connect to MySQL
mysql -u root -p

-- Create database
CREATE DATABASE IF NOT EXISTS st_lawrence_school CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE st_lawrence_school;

-- Import schema
source database/schema.sql;
```

### Step 2: Update Configuration File

Edit `config.php`:

```php
define('DB_HOST', 'your-database-host');
define('DB_USER', 'your-db-username');
define('DB_PASS', 'your-db-password');
define('DB_NAME', 'st_lawrence_school');

define('SITE_URL', 'https://yourdomain.com/');
define('SITE_DOMAIN', 'yourdomain.com');

// Email Configuration
define('MAIL_FROM', 'noreply@yourdomain.com');
define('SMTP_HOST', 'smtp.gmail.com'); // or your email provider
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
```

### Step 3: Create Default Admin User

```sql
-- Default admin user (Change password immediately!)
INSERT INTO users (username, email, password, role, full_name) VALUES
('admin', 'admin@stlawrence.edu.ug', '$2y$10$m8VjfJKdD0PVlLlL5L6fJO4JlKf8P5Q8R9V7S3T1U0X2Y3Z4A5B6C7', 'admin', 'Administrator');
```

**Default Login:**
- Username: `admin`
- Password: `Change@123`

**⚠️ IMPORTANT: Change this password immediately after first login!**

---

## SERVER CONFIGURATION

### Apache Configuration (.htaccess)

Create `.htaccess` file in project root:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Remove .php extension
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^([^\.]+)$ $1.php [NC, L]
    
    # Redirect HTTP to HTTPS
    RewriteCond %{SERVER_PORT} 80
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Prevent directory listing
    Options -Indexes
</IfModule>

# Prevent access to sensitive files
<FilesMatch "\.(env|config|sql|json)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Security headers
<IfModule mod_headers.c>
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-Content-Type-Options "nosniff"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    Header set Permissions-Policy "geolocation=(), microphone=(), camera=()"
</IfModule>
```

### Enable mod_rewrite

```bash
# For Apache
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### PHP Configuration (php.ini)

```ini
# Security settings
disable_functions = exec,system,shell_exec,passthru
expose_php = Off
display_errors = Off
log_errors = On
error_log = /var/log/php-errors.log

# File upload security
upload_max_filesize = 5M
post_max_size = 5M
upload_tmp_dir = /tmp

# Session security
session.cookie_httponly = On
session.cookie_secure = On
session.cookie_samesite = Lax
session.use_strict_mode = On
```

---

## SECURITY IMPLEMENTATION

### 1. Enable HTTPS/SSL

```bash
# Using Let's Encrypt (recommended)
sudo apt install certbot python3-certbot-apache
sudo certbot certonly --apache -d yourdomain.com -d www.yourdomain.com
sudo certbot auto-renew
```

### 2. File & Directory Permissions

```bash
# Set proper permissions
chmod 644 *.php
chmod 644 css/*.css
chmod 644 js/*.js
chmod 755 components/
chmod 755 pages/
chmod 755 api/
chmod 755 admin/

# Protect sensitive directories
chmod 700 config.php
chmod 700 logs/
chmod 700 database/
```

### 3. Database Security

```sql
-- Create limited privilege user for application
CREATE USER 'st_lawrence_user'@'localhost' IDENTIFIED BY 'secure_password_here';

GRANT SELECT, INSERT, UPDATE, DELETE ON st_lawrence_school.* TO 'st_lawrence_user'@'localhost';

-- Revoke dangerous privileges
REVOKE FILE ON *.* FROM 'st_lawrence_user'@'localhost';
REVOKE SUPER ON *.* FROM 'st_lawrence_user'@'localhost';

-- Update config.php to use this user
```

### 4. Input Validation & Sanitization

All form inputs are validated using:

```php
// In config.php
function sanitize($input) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8'));
}

// Use in forms
$name = sanitize($_POST['name']);
$email = sanitize($_POST['email']);
```

### 5. CSRF Protection

CSRF tokens are generated and verified:

```php
// Generate token
$token = generate_csrf_token();

// In form
<input type="hidden" name="csrf_token" value="<?php echo $token; ?>">

// Verify
if (!verify_csrf_token($_POST['csrf_token'])) {
    die('CSRF token validation failed');
}
```

### 6. SQL Injection Prevention

All database queries use prepared statements:

```php
// SAFE: Using prepared statement
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND status = ?");
$stmt->bind_param("ss", $email, $status);
$stmt->execute();
$result = $stmt->get_result();

// NEVER do this:
// $query = "SELECT * FROM users WHERE email = '" . $_POST['email'] . "'";
```

### 7. Password Security

```php
// Hash password
$hashed = hash_password($_POST['password']);

// Verify password
if (verify_password($_POST['password'], $user['password'])) {
    // Password is correct
}
```

### 8. Rate Limiting (Login Attempts)

```php
// Prevent brute force attacks
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_ATTEMPT_TIMEOUT', 900); // 15 minutes

// Check login attempts before allowing login
function check_login_attempts($email) {
    // Compare attempt count and timestamp
    // Implement lockout after MAX_LOGIN_ATTEMPTS
}
```

---

## SEO IMPLEMENTATION

### 1. Meta Tags

All pages include proper meta tags in header.php:

```html
<meta name="description" content="Unique description for each page">
<meta name="keywords" content="relevant, keywords, for, page">
<meta name="author" content="St. Lawrence S.S">
<meta name="robots" content="index, follow">

<!-- Open Graph for social sharing -->
<meta property="og:title" content="Page Title">
<meta property="og:description" content="Page Description">
<meta property="og:url" content="https://yourdomain.com/page">
<meta property="og:image" content="https://yourdomain.com/image.jpg">
```

### 2. XML Sitemap

Create `sitemap.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://yourdomain.com/index.php</loc>
        <lastmod>2024-01-15</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>https://yourdomain.com/pages/about.php</loc>
        <lastmod>2024-01-15</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <!-- Add all pages -->
</urlset>
```

Submit to Google Search Console and Bing Webmaster Tools.

### 3. robots.txt

Create `robots.txt`:

```
User-agent: *
Allow: /
Disallow: /admin/
Disallow: /api/
Disallow: /database/
Disallow: /logs/
Disallow: /config.php

Sitemap: https://yourdomain.com/sitemap.xml
```

### 4. Semantic HTML

All pages use semantic HTML5:

```html
<header role="banner">
<nav role="navigation" aria-label="Main navigation">
<main id="main-content" role="main">
<article role="article">
<section role="region" aria-label="Section title">
<footer role="contentinfo">
```

### 5. Structured Data (Schema.org)

Add JSON-LD for rich snippets:

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "St. Lawrence Secondary School",
  "url": "https://yourdomain.com",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Sonde",
    "addressLocality": "Namugongo",
    "addressCountry": "UG"
  },
  "telephone": "+256-XXX-XXX-XXX",
  "email": "info@stlawrence.edu.ug"
}
</script>
```

### 6. Accessibility (WCAG 2.1 AA)

- All images have alt text
- Form labels are properly associated with inputs
- Color contrast meets WCAG standards
- Keyboard navigation is supported
- ARIA labels for interactive elements

---

## DEPLOYMENT INSTRUCTIONS

### Step 1: Choose Hosting Provider

Recommended providers:
- Bluehost, SiteGround, HostGator (Shared hosting)
- DigitalOcean, Linode, AWS (VPS)
- Heroku (Platform-as-a-Service)

### Step 2: Upload Files via FTP

```bash
# Using FileZilla or command line
ftp your-server.com
# Login with credentials
put -r st-lawrence-school/* public_html/

# Or using SFTP (secure)
sftp user@your-server.com
cd public_html
put -r st-lawrence-school/*
```

### Step 3: Configure Domain

- Point domain DNS to hosting provider
- Update nameservers or A records
- Wait for DNS propagation (up to 48 hours)

### Step 4: Set Up SSL Certificate

- Automatic via Let's Encrypt (recommended)
- Or upload existing certificate through cPanel

### Step 5: Test Website

```bash
# Check PHP version
php -v

# Verify MySQL connection
php -r "mysqli_connect('localhost', 'user', 'pass', 'db');"

# Test file permissions
ls -la config.php  # Should show restricted access
```

### Step 6: Setup Email (Optional)

For sending emails, configure SMTP:

```php
// Using PHPMailer library
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;
```

---

## MAINTENANCE & BACKUPS

### 1. Database Backup

```bash
# Automatic daily backup
0 2 * * * mysqldump -u user -p'password' st_lawrence_school > /backup/db-$(date +\%Y\%m\%d).sql

# Manual backup
mysqldump -u root -p st_lawrence_school > backup.sql
```

### 2. File Backup

```bash
# Backup entire project
tar -czf st-lawrence-backup-$(date +%Y%m%d).tar.gz /path/to/st-lawrence-school/

# Backup to external storage
rsync -av /path/to/st-lawrence-school/ /external-storage/backups/
```

### 3. Monitor Logs

```bash
# Check error logs
tail -f logs/error.log

# Check access logs
tail -f /var/log/apache2/access.log

# Check mail logs
tail -f /var/log/mail.log
```

### 4. Security Scanning

```bash
# Check for vulnerabilities
composer audit

# Scan files for malware
clamscan -r /path/to/st-lawrence-school/

# Check file integrity
find . -type f -name "*.php" -newermt "1 hour ago"
```

### 5. Regular Updates

- Update PHP version regularly
- Apply MySQL security patches
- Update any third-party libraries
- Review and apply CMS updates

---

## TROUBLESHOOTING

### Issue: 500 Internal Server Error

**Solution:**
1. Check error logs: `tail -f logs/error.log`
2. Verify PHP configuration: `php -l index.php`
3. Check file permissions
4. Increase PHP memory limit in php.ini: `memory_limit = 256M`

### Issue: Database Connection Failed

**Solution:**
1. Verify database credentials in config.php
2. Check MySQL service is running: `service mysql status`
3. Verify host permissions: `SELECT * FROM mysql.user;`
4. Test connection: `mysql -h localhost -u user -p database_name`

### Issue: Blank White Page

**Solution:**
1. Enable error reporting temporarily:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```
2. Check logs for PHP errors
3. Verify all required files are present

### Issue: Email Not Sending

**Solution:**
1. Verify SMTP settings in config.php
2. Check firewall isn't blocking SMTP port
3. Verify email credentials are correct
4. Check if mail server requires authentication

### Issue: Slow Website Performance

**Solution:**
1. Enable gzip compression in .htaccess
2. Optimize images (use WebP format)
3. Implement caching (use Redis or Memcached)
4. Database optimization: `OPTIMIZE TABLE tablename;`
5. Enable PHP opcode caching (opcache)

---

## MONITORING & ANALYTICS

### Google Analytics Setup

```html
<!-- Add to footer.php -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA-ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA-ID');
</script>
```

### Uptime Monitoring

Use services like:
- UptimeRobot (free)
- Pingdom
- Statuspage.io

### Regular Audits

- Run PageSpeed Insights monthly
- Check security with Sucuri
- Verify SSL certificate validity
- Monitor backup status

---

## CONCLUSION

Your St. Lawrence Secondary School website is now ready for deployment. Remember to:

✓ Change default admin password
✓ Enable HTTPS
✓ Set up regular backups
✓ Configure email settings
✓ Monitor server logs
✓ Keep software updated
✓ Test all functionality

For support and updates, contact your hosting provider or a qualified web administrator.
