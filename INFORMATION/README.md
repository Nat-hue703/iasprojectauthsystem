# Secure Authentication System

A comprehensive PHP-based authentication and authorization system with advanced security features including RBAC, data encryption, comprehensive audit logging, and full CRUD operations for user profiles.

---

## 🎯 Project Overview

This system implements a complete, production-ready authentication framework with the following core components:

### **1. Authentication & Authorization**

- ✅ User signup with complete validation
- ✅ Secure login with password hashing (bcrypt)
- ✅ Session management with timeout and hijacking protection
- ✅ Logout functionality
- ✅ Role-Based Access Control (RBAC) with Admin and User roles
- ✅ Unauthorized access prevention (403 handling)

### **2. Data Protection**

- ✅ **Bcrypt Hashing** for passwords (PASSWORD_BCRYPT, cost=12)
- ✅ **AES-256-CBC Encryption** for sensitive personal data (address, birthdate)
- ✅ **SHA-256 Hashing** for security answers and contact numbers
- ✅ **Input sanitization** with htmlspecialchars() to prevent XSS
- ✅ **Prepared statements** to prevent SQL injection
- ✅ **Plaintext storage** for non-sensitive data (names, email with unique constraint)

### **3. User Profile Management (CRUD)**

- ✅ **Create:** User registration with 7 required fields
- ✅ **Read:** View own profile with decrypted personal data
- ✅ **Update:** Modify profile information with password verification
- ✅ **Delete:** Account deletion with soft-delete approach (data retained)
- ✅ Re-encryption of data on updates (new IV for encryption)

### **4. Audit Logging**

- ✅ Immutable audit logs (insert-only, never modified)
- ✅ Logs for: REGISTRATION, LOGIN, LOGOUT, UPDATE_PROFILE, DELETE_ACCOUNT, CHANGE_PASSWORD
- ✅ Captured data: User ID, Action, Status, Timestamp, IP Address, User Agent
- ✅ Admin-only viewing and export to CSV
- ✅ Permanent storage for compliance

### **5. Security Features**

- ✅ CSRF token protection on all forms
- ✅ Rate limiting (5 attempts per 5 minutes for login)
- ✅ Session timeout (30 minutes)
- ✅ Session hijacking prevention (IP + User Agent verification)
- ✅ Password strength validation
- ✅ Email format validation
- ✅ Phone number validation
- ✅ Birthdate validation (13+ age requirement)

---

## 📋 System Requirements

### Signup (Required Fields)

- Full Name
- Email (must be unique)
- Password (8+ chars, uppercase, lowercase, number, special char)
- Contact Number
- Address
- Birthdate (must be 13+)
- Security Question
- Security Answer

### Roles

| Role      | Permissions                                                          |
| --------- | -------------------------------------------------------------------- |
| **Admin** | View users, view/export audit logs, view reports, manage own profile |
| **User**  | View own profile, edit own profile, delete own account               |

---

## 📁 Project Structure

```
INFORMATION/
├── config/
│   └── config.php                    # Database and security configuration
├── classes/
│   ├── Database.php                  # Database connection & queries
│   ├── Auth.php                      # Authentication logic
│   ├── UserProfile.php               # User CRUD operations
│   ├── RBAC.php                      # Role-based access control
│   ├── Security.php                  # Encryption, hashing, validation
│   └── AuditLog.php                  # Audit logging
├── includes/
│   ├── check_auth.php                # Authentication middleware
│   └── check_admin.php               # Admin authorization middleware
├── pages/
│   ├── signup.php                    # User registration page
│   ├── login.php                     # Login page
│   ├── dashboard.php                 # User dashboard
│   ├── profile.php                   # User profile management
│   ├── admin.php                     # Admin panel with statistics
│   ├── audit_logs.php                # Detailed audit logs with filters
│   ├── logout.php                    # Logout handler
│   └── unauthorized.php              # 403 error page
├── DATABASE/
│   └── auth_system.sql              # Database schema
├── logs/
│   └── error.log                     # Application error log
├── README.md                         # This file
├── DATA_PROTECTION.md                # Data protection & encryption strategy
├── TESTING_GUIDE.md                  # Comprehensive testing & demo guide
├── QUICK_REFERENCE.md                # Quick reference guide
├── PRESENTATION_DEFENSE_GUIDE.md     # Presentation tips
└── SETUP_CHECKLIST.md                # Setup instructions
```

---

## 🔐 Data Protection Strategy

### Data Protection Table

| Field             | Method               | Reason                                          |
| ----------------- | -------------------- | ----------------------------------------------- |
| Full Name         | Plaintext            | Public identifier, no risk                      |
| Email             | Plaintext            | Public identifier, unique constraint            |
| Password          | **Bcrypt** (cost=12) | Authentication requires comparison, most secure |
| Contact Number    | **SHA-256 Hash**     | PII, hash-only for comparison                   |
| Address           | **AES-256-CBC**      | PII, user needs to retrieve/update              |
| Birthdate         | **AES-256-CBC**      | PII, user needs to retrieve/update              |
| Security Question | Plaintext            | Recovery mechanism, user needs to see           |
| Security Answer   | **SHA-256 Hash**     | Sensitive verification data, hash-only          |

**For complete details, see DATA_PROTECTION.md**

---

## 🚀 Getting Started

### Prerequisites

- PHP 7.4+
- MySQL 5.7+ or MariaDB
- Web server (Apache/Nginx)
- phpMyAdmin (optional, for database management)

### Installation

1. **Extract project files** to your web server directory

   ```bash
   C:\xampp\htdocs\INFORMATION (or equivalent)
   ```

2. **Create database:**

   ```bash
   # Import the SQL file
   mysql -u root < DATABASE/auth_system.sql
   ```

3. **Configure database** (edit `config/config.php`):

   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'auth_system');
   ```

4. **Set encryption key** (edit `config/config.php`):

   ```php
   define('ENCRYPTION_KEY', 'change-this-to-strong-random-key');
   ```

5. **Access the application:**
   ```
   http://localhost/INFORMATION/pages/login.php
   ```

---

## 🔒 Security Implementation

### Authentication

- Password hashing with bcrypt (cost=12)
- Secure password verification
- Rate limiting on login attempts

### Encryption

- AES-256-CBC for sensitive personal data
- Random IV generation for each encryption
- Secure decryption with stored IV

### Input Protection

- Sanitization with htmlspecialchars()
- Prepared statements for SQL injection prevention
- CSRF token protection on all forms

### Session Security

- httponly cookies
- Session timeout (30 minutes)
- IP and User Agent verification

---

## 🧪 Testing & Demonstration

This system includes comprehensive testing with 45+ test cases covering:

✅ Valid Operations  
✅ Invalid Input Handling  
✅ Access Control & RBAC  
✅ Data Security & Encryption  
✅ Audit Logging & Export  
✅ Security Features (CSRF, XSS, SQL Injection)

**See TESTING_GUIDE.md for detailed test cases and presentation flow.**

---

## 📚 Documentation Files

| File                          | Purpose                                     |
| ----------------------------- | ------------------------------------------- |
| README.md                     | System overview (this file)                 |
| SETUP_CHECKLIST.md            | Installation & setup guide                  |
| DATA_PROTECTION.md            | Encryption strategy & data protection table |
| TESTING_GUIDE.md              | 45+ test cases & presentation guide         |
| QUICK_REFERENCE.md            | Quick API reference                         |
| PRESENTATION_DEFENSE_GUIDE.md | Presentation tips & expected questions      |

---

## 🎓 Key Learning Outcomes

By studying this system, you will understand:

1. Authentication with bcrypt
2. Role-based access control (RBAC)
3. Data encryption (AES-256-CBC)
4. Hash functions (SHA-256, Bcrypt)
5. Audit logging & non-repudiation
6. OWASP security best practices
7. SQL injection prevention
8. XSS prevention
9. CSRF protection
10. Secure session management

---

## 🚨 Security Checklist

Before production deployment:

- [ ] Change ENCRYPTION_KEY to a strong random string
- [ ] Use environment variables for sensitive configuration
- [ ] Enable HTTPS (set session.cookie_secure = 1)
- [ ] Set up automated database backups
- [ ] Monitor audit logs regularly
- [ ] Implement rate limiting at HTTP server level
- [ ] Set up security patching schedule
- [ ] Consider multi-factor authentication
- [ ] Implement key rotation strategy
- [ ] Regular security audits

---

## 📝 Quick Test Credentials

```
Admin:     admin@example.com / [password]
User:      testuser@example.com / [password]
```

---

## 👥 Getting Started

1. Follow SETUP_CHECKLIST.md for installation
2. Review DATA_PROTECTION.md to understand security approach
3. Use TESTING_GUIDE.md for comprehensive testing
4. Prepare presentation using PRESENTATION_DEFENSE_GUIDE.md

---

**Version:** 1.0  
**Last Updated:** April 30, 2026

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

| Field           | Protection        | Can Decrypt |
| --------------- | ----------------- | ----------- |
| Password        | Bcrypt Hash       | ❌ No       |
| Email           | Plaintext         | ✅ Yes      |
| Contact Number  | SHA-256 Hash      | ❌ No       |
| Address         | AES-256 Encrypted | ✅ Yes      |
| Birthdate       | AES-256 Encrypted | ✅ Yes      |
| Security Answer | SHA-256 Hash      | ❌ No       |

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
