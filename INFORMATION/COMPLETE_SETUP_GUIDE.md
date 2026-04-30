# Complete Setup Guide - Authentication System

## ✅ Pre-Setup Requirements

### 1. Environment Setup

- **PHP**: Version 7.4 or higher (8.0+ recommended)
- **MySQL**: Version 5.7 or higher
- **Web Server**: Apache (with mod_rewrite) or Nginx
- **Environment**: XAMPP, WAMP, or LAMP stack

### 2. Verify MySQL is Running

```bash
# Windows (Command Prompt as Admin)
mysql --version

# Or check if service is running
sc query MySQL80  # or MySQL57, depending on your version
```

### 3. Verify PHP is Installed

```bash
php -v
```

---

## 📋 STEP 1: Initial Setup (5 minutes)

### 1.1 Extract Files

- Ensure all files are in your web root: `C:\xampp\htdocs\INFORMATION\` (or your equivalent)
- Directory structure should match exactly as shown in README.md

### 1.2 Verify Directory Structure

```
INFORMATION/
├── classes/          ✓ Auth.php, Database.php, Security.php, UserProfile.php, RBAC.php, AuditLog.php
├── config/          ✓ config.php
├── includes/        ✓ check_auth.php, check_admin.php
├── pages/           ✓ All page files present
├── DATABASE/        ✓ auth_system.sql (for reference)
├── logs/            ✓ (empty, will be created)
├── config.php       ✓
├── setup.php        ✓
└── index.php        ✓
```

### 1.3 Create Log Directory

If the `logs/` directory doesn't exist, create it manually and ensure it has write permissions.

---

## 🗄️ STEP 2: Database Setup (3 minutes)

### 2.1 Option A: Automatic Setup (Recommended)

1. Open your browser
2. Navigate to: `http://localhost/INFORMATION/setup.php`
3. Wait for the message: **"✓ Database setup completed successfully!"**
4. Note the default admin credentials displayed

### 2.2 Option B: Manual Setup

If the automatic setup doesn't work:

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Go to "SQL" tab
3. Open and run: `DATABASE/auth_system.sql`
4. Verify tables were created:
   - `users`
   - `audit_logs`
   - `role_permissions`

---

## ⚙️ STEP 3: Configuration Check (1 minute)

### 3.1 Verify config.php

Edit: `config/config.php`

Check these values:

```php
define('DB_HOST', 'localhost');        // ✓ Correct for local development
define('DB_USER', 'root');             // ✓ Default XAMPP user
define('DB_PASS', '');                 // ✓ Usually empty for XAMPP
define('DB_NAME', 'auth_system');      // ✓ Must match database name
define('DB_PORT', 3306);               // ✓ Default MySQL port

// Security (Change these in PRODUCTION ONLY)
define('ENCRYPTION_KEY', '6f7c3e1a9d5b2f8e4c6a9d2b7e1f5a3c8b6d9e2f');
define('JWT_SECRET', 'your-jwt-secret-key-change-this');
```

### 3.2 Production Configuration

If deploying to production, update:

```php
// Generate new random keys
define('ENCRYPTION_KEY', bin2hex(random_bytes(32)));
define('JWT_SECRET', bin2hex(random_bytes(32)));

// Enable HTTPS
ini_set('session.cookie_secure', 1);
```

---

## 🧪 STEP 4: System Verification (5 minutes)

### 4.1 Test 1: Database Connection

1. Navigate to: `http://localhost/INFORMATION/`
2. Should redirect to login page (not error)
3. Check browser console for any errors (F12)

### 4.2 Test 2: Admin Login

1. Go to: `http://localhost/INFORMATION/pages/login.php`
2. Email: `admin@example.com`
3. Password: `Admin@123`
4. Click **Login**
5. **Expected Result**: Redirects to dashboard with "Admin" badge

### 4.3 Test 3: User Registration

1. Go to: `http://localhost/INFORMATION/pages/signup.php`
2. Fill in the form with:
   - Full Name: `Test User`
   - Email: `test@example.com`
   - Password: `Test@1234` (must have: uppercase, lowercase, number, special char)
   - Confirm: `Test@1234`
   - Contact: `9876543210`
   - Address: `123 Test Street, City, State`
   - Birthdate: `2000-01-01` (must be 13+)
   - Security Q: Select any option
   - Security A: `answer`
3. Click **Create Account**
4. **Expected Result**: Success message, redirects to login

### 4.4 Test 4: User Login

1. Go to: `http://localhost/INFORMATION/pages/login.php`
2. Email: `test@example.com`
3. Password: `Test@1234`
4. Click **Login**
5. **Expected Result**: Redirects to dashboard (no Admin Panel option)

### 4.5 Test 5: Access Control

1. While logged in as test user
2. Try to access: `http://localhost/INFORMATION/pages/admin.php`
3. **Expected Result**: 403 Unauthorized page

### 4.6 Test 6: Profile Management

1. Click **My Profile** on dashboard
2. View current profile (decrypted data)
3. Click **Edit Profile**
4. Change an option (e.g., address)
5. Enter current password and click **Update**
6. **Expected Result**: Profile updated successfully

### 4.7 Test 7: Logout

1. Click **Logout**
2. **Expected Result**: Redirected to login page with success message

### 4.8 Test 8: Admin Panel

1. Login as: `admin@example.com` / `Admin@123`
2. Click **Admin Panel**
3. Verify dashboard with statistics
4. Go to **Audit Logs**
5. **Expected Result**: See all logged actions (registrations, logins, logouts, etc.)

### 4.9 Test 9: CSV Export

1. In **Audit Logs**, click **Export to CSV**
2. **Expected Result**: CSV file downloads with all audit records

### 4.10 Test 10: Rate Limiting

1. Go to login
2. Enter any email and wrong password 5 times
3. On 6th attempt, should see: "Too many login attempts"

---

## 🔒 Security Checklist

- [ ] Admin password changed after first login
- [ ] Database credentials secured
- [ ] Encryption key is secure
- [ ] Logs directory has proper permissions
- [ ] HTTPS enabled (production only)
- [ ] Database backups configured
- [ ] Error logging configured
- [ ] Session timeout set to appropriate value (currently 30 minutes)

---

## 🚀 Going Live (Production)

### Changes Required:

1. Update database credentials
2. Generate new encryption keys
3. Change JWT secret
4. Enable HTTPS
5. Set `session.cookie_secure = 1`
6. Move logs directory outside web root
7. Set proper file permissions (755 for dirs, 644 for files)
8. Configure database backups
9. Set up error monitoring
10. Change default admin password

### Database Security:

```sql
-- Create specific user for app (not root)
CREATE USER 'authapp'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON auth_system.* TO 'authapp'@'localhost';
FLUSH PRIVILEGES;
```

---

## 🐛 Troubleshooting

### Issue: "Database connection failed"

**Solution**:

- Check DB_HOST, DB_USER, DB_PASS in config.php
- Verify MySQL is running
- Check if database exists with correct name

### Issue: "Failed to register user"

**Solution**:

- Check password meets requirements (8+ chars, uppercase, lowercase, number, special char)
- Verify email not already in use
- Check `logs/error.log` for specific error

### Issue: "Session expired" error

**Solution**:

- Check SESSION_TIMEOUT value (currently 1800 seconds = 30 minutes)
- Clear browser cookies
- Verify PHP session directory has write permissions

### Issue: "Unauthorized access" after login

**Solution**:

- Check role_id in database (1=Admin, 2=User)
- Verify session variables are set
- Clear cookies and login again

### Issue: Encryption/Decryption errors

**Solution**:

- Verify ENCRYPTION_KEY is exactly 40 characters (20 bytes hex)
- Don't change encryption key after data is encrypted
- Ensure OpenSSL is enabled in PHP

### Issue: "The command... does not support verbose output"

**Solution**:

- This is just the dotnet build output, it's fine

---

## 📊 Default Credentials

| Role  | Email             | Password  | Purpose        |
| ----- | ----------------- | --------- | -------------- |
| Admin | admin@example.com | Admin@123 | Administration |
| User  | test@example.com  | Test@1234 | Testing        |

**⚠️ IMPORTANT**: Change all default passwords before going to production!

---

## 📁 Key Files Overview

| File                       | Purpose                        |
| -------------------------- | ------------------------------ |
| `config/config.php`        | Database & security settings   |
| `classes/Auth.php`         | Login/signup logic             |
| `classes/Security.php`     | Encryption & validation        |
| `classes/Database.php`     | Database connection            |
| `pages/login.php`          | Login interface                |
| `pages/signup.php`         | Registration interface         |
| `pages/dashboard.php`      | User dashboard                 |
| `pages/admin.php`          | Admin panel                    |
| `pages/audit_logs.php`     | Audit log viewer               |
| `includes/check_auth.php`  | Authentication middleware      |
| `includes/check_admin.php` | Admin authorization middleware |

---

## ✨ Features Verification Checklist

- [ ] User Registration with validation
- [ ] Secure Login with rate limiting
- [ ] Password hashing (bcrypt)
- [ ] Data Encryption (AES-256-CBC)
- [ ] CSRF Protection
- [ ] Session Management
- [ ] Session Hijacking Prevention
- [ ] Audit Logging
- [ ] Role-Based Access Control
- [ ] Profile Management (CRUD)
- [ ] Admin Panel
- [ ] Log Exporting
- [ ] Logout functionality
- [ ] 403 Unauthorized handling

---

## 📞 Support Resources

If you encounter issues:

1. Check error logs in `logs/error.log`
2. Enable debug mode in config.php
3. Verify all requirements are met
4. Test individual components
5. Check browser console for client-side errors

---

## Version Information

- **System Version**: 1.0.0
- **PHP Required**: 7.4+
- **MySQL Required**: 5.7+
- **Created**: April 2026

---

**Setup Complete!** Your authentication system is ready to use. 🎉
