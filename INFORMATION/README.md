# INFORMATION System - Quick Start Guide

## Getting Started

### 1. Database Setup
1. Start XAMPP (Apache + MySQL)
2. Navigate to: **http://localhost/INFORMATION/setup.php**
3. Click the setup button to create database
4. Default admin credentials will be created

### 2. Access the System
- **Login Page**: http://localhost/INFORMATION/pages/login.php
- **Signup Page**: http://localhost/INFORMATION/pages/signup.php

### 3. Default Admin Account
- **Email**: admin@example.com
- **Password**: Admin@123
- **Note**: Change this password immediately after first login!

### 4. Test Accounts (After Signup)
Create test accounts with these details:
- Full Name: Any name
- Email: Any valid email
- Password: Must contain uppercase, lowercase, number, special char (e.g., Test@1234)
- Contact: Any 10-15 digit number
- Address: Any address
- Birthdate: Any date (must be 13+ years old)
- Security Question: Select from dropdown
- Security Answer: Your answer

---

## System Features

### For Regular Users
- ✅ Signup with secure password
- ✅ Login with email verification
- ✅ View and update profile
- ✅ Change password
- ✅ Delete account with verification
- ✅ Logout securely

### For Administrators
- ✅ View admin dashboard with stats
- ✅ View all audit logs
- ✅ Filter logs by action, status, user
- ✅ Export logs to CSV
- ✅ View failed login attempts
- ✅ Monitor user activity

---

## File Structure

```
INFORMATION/
├── setup.php                 # Database initialization
├── index.php                 # Home/redirect to login
├── DOCUMENTATION.md          # Complete documentation
├── README.md                 # This file
│
├── config/
│   └── config.php           # Configuration settings
│
├── classes/
│   ├── Database.php         # Database connection
│   ├── Security.php         # Encryption, validation, hashing
│   ├── Auth.php             # Authentication
│   ├── RBAC.php             # Role-based access control
│   ├── AuditLog.php         # Audit logging
│   └── UserProfile.php      # Profile management
│
├── includes/
│   ├── check_auth.php       # Auth middleware
│   └── check_admin.php      # Admin middleware
│
├── pages/
│   ├── login.php            # Login page
│   ├── signup.php           # Registration page
│   ├── dashboard.php        # User dashboard
│   ├── profile.php          # Profile management
│   ├── logout.php           # Logout handler
│   ├── admin.php            # Admin dashboard
│   ├── audit_logs.php       # Audit log viewer
│   └── unauthorized.php     # Access denied
│
└── logs/
    └── (error logs stored here)
```

---

## Data Protection

| Field | Protection | Can Decrypt |
|-------|-----------|-------------|
| Password | Bcrypt Hash | ❌ No |
| Email | Plaintext | ✅ Yes |
| Contact Number | SHA-256 Hash | ❌ No |
| Address | AES-256 Encrypted | ✅ Yes |
| Birthdate | AES-256 Encrypted | ✅ Yes |
| Security Answer | SHA-256 Hash | ❌ No |

---

## Security Features

✅ SQL Injection Protection - Prepared statements
✅ XSS Protection - Output escaping
✅ CSRF Protection - Token validation
✅ Password Security - Bcrypt with cost 12
✅ Session Security - IP binding, timeout, user agent check
✅ Rate Limiting - 5 login attempts per 5 minutes
✅ Audit Logging - All actions logged immutably
✅ Access Control - Role-based permissions
✅ Input Validation - All inputs validated
✅ Data Encryption - AES-256 for sensitive data

---

## Testing the System

### Test 1: Failed Login
1. Go to login
2. Enter wrong password
3. See error message
4. Check admin > audit logs for FAILED LOGIN

### Test 2: Unauthorized Access
1. Logout
2. Try to access `/pages/admin.php` directly
3. Should be redirected to login
4. Login as regular user
5. Try `/pages/admin.php` again
6. Should see 403 error

### Test 3: Update Profile
1. Login
2. Go to Profile
3. Try update without password
4. Should fail
5. Enter current password
6. Should succeed

### Test 4: Delete Account
1. Go to Profile > Delete Account
2. Enter password only
3. Should fail (needs security answer too)
4. Enter both password and security answer
5. Should be deleted and logged out

---

## Important Notes

⚠️ **BEFORE PRODUCTION**:
1. Change `ENCRYPTION_KEY` in `config.php`
2. Change `JWT_SECRET` in `config.php`
3. Change default admin password
4. Set up HTTPS
5. Enable secure cookies (`SESSION_COOKIE_SECURE = 1`)
6. Configure proper error logging
7. Back up database regularly
8. Review and test all features

---

## Troubleshooting

**Cannot access setup page?**
- Ensure Apache is running
- Check PHP is enabled
- Try: http://localhost/INFORMATION/setup.php

**Database errors?**
- Ensure MySQL is running
- Check config.php credentials
- Check file permissions on logs/ directory

**Session expires quickly?**
- Increase SESSION_TIMEOUT in config.php
- Clear browser cache and cookies
- Check system time is correct

**Cannot login after signup?**
- Check email was registered correctly
- Verify password meets requirements
- Check CAPS LOCK
- Try re-entering email carefully

---

## Support

For detailed information, see: **DOCUMENTATION.md**

Key sections:
- System Architecture
- Data Protection Table
- RBAC & Permissions
- Security Vulnerabilities & Fixes
- Testing Scenarios
- Setup & Installation
- Troubleshooting

---

**Version**: 1.0.0
**Status**: Production Ready
**Security Level**: HIGH
