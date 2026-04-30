# Quick Setup & Implementation Checklist

## Pre-Setup (5 minutes)

- [ ] XAMPP installed and running
  - [ ] Start Apache
  - [ ] Start MySQL
  
- [ ] Navigate to http://localhost/INFORMATION/
  - [ ] Should show login page or redirect
  
- [ ] Check directory structure
  - [ ] All files extracted to: C:\xampp\htdocs\INFORMATION\

---

## Database Setup (2 minutes)

1. [ ] Open browser
2. [ ] Navigate to: http://localhost/INFORMATION/setup.php
3. [ ] Wait for message: "✓ Database setup completed successfully!"
4. [ ] See message: Default admin user created
5. [ ] Note credentials:
   - Email: `admin@example.com`
   - Password: `Admin@123`

---

## Configuration Check (1 minute)

1. [ ] Open: `config/config.php`
2. [ ] Verify database settings:
   - [ ] `DB_HOST` = `localhost`
   - [ ] `DB_USER` = `root` (or your MySQL user)
   - [ ] `DB_PASS` = `` (empty or your password)
   - [ ] `DB_NAME` = `auth_system`

**PRODUCTION ONLY:**
- [ ] Change `ENCRYPTION_KEY` to random 32-char string
- [ ] Change `JWT_SECRET` to random string
- [ ] Change admin password after first login
- [ ] Enable HTTPS
- [ ] Set `SESSION_COOKIE_SECURE` to 1

---

## Verify Installation (3 minutes)

### Test 1: Admin Login
1. [ ] Go to: http://localhost/INFORMATION/pages/login.php
2. [ ] Email: `admin@example.com`
3. [ ] Password: `Admin@123`
4. [ ] Click Login
5. [ ] Should see dashboard with "Admin" role

### Test 2: Create Test User
1. [ ] Go to: http://localhost/INFORMATION/pages/signup.php
2. [ ] Fill all fields:
   - Full Name: `Test User`
   - Email: `test@example.com`
   - Password: `Test@1234` (uppercase, lowercase, number, special char)
   - Confirm: `Test@1234`
   - Contact: `9876543210`
   - Address: `123 Test Street`
   - Birthdate: `2000-01-01`
   - Security Q: Select any
   - Security A: `answer`
3. [ ] Click Create Account
4. [ ] Should see: "Registration successful"

### Test 3: User Login
1. [ ] Go to: http://localhost/INFORMATION/pages/login.php
2. [ ] Email: `test@example.com`
3. [ ] Password: `Test@1234`
4. [ ] Click Login
5. [ ] Should see dashboard (no Admin Panel link)

### Test 4: Access Control
1. [ ] While logged in as test user
2. [ ] Try to access: http://localhost/INFORMATION/pages/admin.php
3. [ ] Should see: "403 Access Denied"
4. [ ] Logout

### Test 5: Audit Logs
1. [ ] Login as admin
2. [ ] Go to: Admin Panel → Audit Logs
3. [ ] Should see:
   - [ ] REGISTRATION (test user)
   - [ ] LOGIN SUCCESS (test user)
   - [ ] LOGIN (admin login)
4. [ ] Filter by Action: "LOGIN"
5. [ ] Should show only login actions

---

## System Ready! (Verification)

- [ ] Database created with all tables
- [ ] Admin account functional
- [ ] Test user created successfully
- [ ] RBAC working (user cannot access admin)
- [ ] Audit logs recording actions
- [ ] All pages accessible
- [ ] No errors in console

---

## File Locations Reference

```
Essential Files:
├── pages/
│   ├── login.php           → Login page
│   ├── signup.php          → Registration page
│   ├── dashboard.php       → User/Admin dashboard
│   ├── profile.php         → Profile management
│   ├── admin.php           → Admin dashboard
│   └── audit_logs.php      → Audit log viewer
│
├── classes/
│   ├── Auth.php            → Authentication logic
│   ├── RBAC.php            → Access control
│   ├── AuditLog.php        → Logging system
│   └── Security.php        → Encryption/validation
│
├── config/
│   └── config.php          → Database config
│
└── Documentation files:
    ├── README.md                    → Quick start
    ├── DOCUMENTATION.md             → Complete guide
    ├── SECURITY_FIXES_GUIDE.md      → Vulnerability reference
    ├── TESTING_GUIDE.md             → Testing procedures
    ├── PRESENTATION_DEFENSE_GUIDE.md → Presentation tips
    └── This file                    → Setup checklist
```

---

## Default Credentials

### Admin Account
- **Email**: `admin@example.com`
- **Password**: `Admin@123`
- **Role**: Admin (full access)
- **Action**: Change password immediately on first login

### Test Account (Created during setup)
- **Email**: `test@example.com`
- **Password**: `Test@1234`
- **Role**: User (limited access)

---

## Key URLs

| Page | URL |
|------|-----|
| Login | http://localhost/INFORMATION/pages/login.php |
| Signup | http://localhost/INFORMATION/pages/signup.php |
| Dashboard | http://localhost/INFORMATION/pages/dashboard.php |
| Profile | http://localhost/INFORMATION/pages/profile.php |
| Admin | http://localhost/INFORMATION/pages/admin.php |
| Audit Logs | http://localhost/INFORMATION/pages/audit_logs.php |
| Setup | http://localhost/INFORMATION/setup.php |

---

## Common Tasks

### Change Admin Password (First Time)
1. Login as admin
2. Go to Profile → Security tab
3. Current Password: `Admin@123`
4. New Password: (your secure password)
5. Click Update

### Create Test Accounts
1. Go to signup page
2. Fill all required fields
3. Use unique email for each account
4. Password must have: uppercase, lowercase, number, special char

### View User Activity
1. Login as admin
2. Go to Admin → Audit Logs
3. Filter by action or user
4. Export to CSV if needed

### Reset Database
1. Delete database: `auth_system` (in MySQL)
2. Go to: http://localhost/INFORMATION/setup.php
3. Database recreated with fresh admin account

---

## Troubleshooting

### "Database connection failed"
**Solution:**
1. Ensure MySQL is running (XAMPP Control Panel)
2. Verify `config.php` has correct DB credentials
3. Check MySQL port (default 3306)

### "Page not found"
**Solution:**
1. Verify files extracted to correct location
2. Check URL is correct
3. Ensure Apache is running

### "Cannot login after signup"
**Solution:**
1. Verify signup completed successfully
2. Check email address is correct
3. Verify password meets requirements:
   - At least 8 characters
   - 1 uppercase letter
   - 1 lowercase letter
   - 1 number
   - 1 special character (@$!%*?&)

### "Session expired"
**Solution:**
1. Re-login to system
2. If frequent, increase `SESSION_TIMEOUT` in `config.php`

### "Access denied to admin page"
**Solution:**
1. Ensure logged in as admin account
2. Admin email: `admin@example.com`
3. Check audit logs to see roles

---

## Next Steps for Production

1. **Security**
   - [ ] Change all encryption keys
   - [ ] Set up HTTPS
   - [ ] Enable secure cookies
   - [ ] Change admin password

2. **Backup**
   - [ ] Backup database regularly
   - [ ] Backup logs directory
   - [ ] Document backup procedure

3. **Monitoring**
   - [ ] Set up error log monitoring
   - [ ] Review audit logs weekly
   - [ ] Monitor failed login attempts
   - [ ] Check system statistics

4. **Testing**
   - [ ] Run security tests
   - [ ] Perform penetration testing
   - [ ] Test backup/restore
   - [ ] Verify audit logs integrity

5. **Documentation**
   - [ ] Update security policies
   - [ ] Document user procedures
   - [ ] Create admin guide
   - [ ] Create user manual

---

## Support Files

- **README.md** - Quick start guide (READ THIS FIRST)
- **DOCUMENTATION.md** - Comprehensive documentation (16 sections)
- **TESTING_GUIDE.md** - How to test all features (8 demos)
- **SECURITY_FIXES_GUIDE.md** - Vulnerability reference (10 common issues)
- **PRESENTATION_DEFENSE_GUIDE.md** - Presentation tips (7 parts)

---

## Success Indicators

✅ **System is ready when:**
- Database setup completes without errors
- Admin login successful
- Test user signup successful
- Test user can login
- Admin can access admin panel
- Regular user cannot access admin
- Audit logs show actions
- Profile CRUD operations work
- Session management functional

---

**Setup Duration**: 15-20 minutes total
**Difficulty**: Beginner-friendly
**Support**: See documentation files above
**Status**: Ready for production (after config update)

---

Last Updated: 2024
Version: 1.0
