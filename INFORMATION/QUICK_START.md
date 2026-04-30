# 🚀 Quick Start Guide - Authentication System

## ⚡ 30-Second Setup

### Step 1: Verify Setup

Open in browser: **http://localhost/INFORMATION/verify.php**

- Green checkmarks = Ready to go ✅
- See any red X's = Fix those issues first ❌

### Step 2: Initialize Database

If not done yet, open: **http://localhost/INFORMATION/setup.php**

Wait for: **"✓ Database setup completed successfully!"**

### Step 3: Login

Go to: **http://localhost/INFORMATION/pages/login.php**

**Admin Login:**

```
Email: admin@example.com
Password: Admin@123
```

---

## 📋 Default Test Accounts

| Role      | Email             | Password  |
| --------- | ----------------- | --------- |
| **Admin** | admin@example.com | Admin@123 |
| **User**  | test@example.com  | Test@1234 |

_(These are created during setup)_

---

## 🎯 What to Test First

1. **Login as Admin**
   - Email: admin@example.com
   - Password: Admin@123
   - Should see Admin Panel option

2. **Create Test User**
   - Go to Signup page
   - Use email: test@example.com
   - Password: Test@1234
   - Should succeed

3. **Login as Test User**
   - Email: test@example.com
   - Password: Test@1234
   - Should NOT see Admin Panel option

4. **View Audit Logs (Admin only)**
   - Login as admin
   - Click "Admin Panel"
   - Click "Audit Logs"
   - Should see all login/signup events

5. **Test Profile Update**
   - Login as any user
   - Click "My Profile"
   - Click "Edit Profile"
   - Change something
   - Enter your password to confirm
   - Should update successfully

---

## ✨ Key Features

✅ User Registration with validation  
✅ Secure Login (bcrypt hashing + rate limiting)  
✅ Session Management (30-min timeout)  
✅ AES-256 Encryption for sensitive data  
✅ Audit Logging (immutable)  
✅ RBAC (Admin/User roles)  
✅ Profile Management (CRUD)  
✅ Logout & Session Hijacking Prevention  
✅ CSRF Protection  
✅ CSV Export for logs

---

## 📁 Important Files

- **config/config.php** - Database credentials & encryption keys
- **setup.php** - Database initialization
- **verify.php** - System health check
- **pages/login.php** - Login form
- **pages/admin.php** - Admin dashboard (admin only)

---

## ⚙️ Configuration

**Database Settings** (config/config.php)

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Empty for XAMPP
define('DB_NAME', 'auth_system');
```

**Security Settings**

```php
define('ENCRYPTION_KEY', '6f7c3e1a9d5b2f8e4c6a9d2b7e1f5a3c8b6d9e2f');
define('SESSION_TIMEOUT', 1800);  // 30 minutes
```

---

## 🆘 Troubleshooting

### "Database connection failed"

→ Check config.php database settings  
→ Verify MySQL is running  
→ Run setup.php to create database

### "Can't login"

→ Verify admin account created during setup  
→ Check DB has users table  
→ Clear browser cookies and try again

### "Permission denied" on /pages/admin.php

→ This is correct! Only admins can access  
→ Login as admin@example.com to test

### Page shows errors

→ Check logs/error.log file  
→ Verify all files are extracted  
→ Run verify.php for diagnostic

---

## 🔗 Quick Links

- **Verification**: http://localhost/INFORMATION/verify.php
- **Setup**: http://localhost/INFORMATION/setup.php
- **Login**: http://localhost/INFORMATION/pages/login.php
- **Dashboard**: http://localhost/INFORMATION/pages/dashboard.php

---

## 📚 Full Documentation

For complete setup guide with screenshots:  
→ Read: **COMPLETE_SETUP_GUIDE.md**

---

**Ready to test?** → [Go to Login →](pages/login.php)
