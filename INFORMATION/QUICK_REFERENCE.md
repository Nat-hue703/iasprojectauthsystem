# Quick Reference Guide - Class & Method API

Comprehensive API reference for all classes and methods in the Secure Authentication System.

---

## Class Index

1. **Auth.php** - Authentication (signup, login, logout)
2. **UserProfile.php** - User CRUD operations
3. **RBAC.php** - Role-based access control
4. **Security.php** - Encryption, hashing, validation
5. **AuditLog.php** - Action logging
6. **Database.php** - Database connection & queries

---

## Auth Class Methods

### signup(array $data)

Register a new user with validation.

```php
$auth = new Auth();
$result = $auth->signup([
    'full_name', 'email', 'password', 'confirm_password',
    'contact_number', 'address', 'birthdate',
    'security_question', 'security_answer'
]);
// Returns: ['success' => bool, 'message' => string, 'user_id' => int]
```

### login(string $email, string $password, bool $rememberMe = false)

Authenticate user and create session.

```php
$result = $auth->login('user@example.com', 'Password@123', true);
// Returns: ['success' => bool, 'message' => string, 'user_id' => int, 'role_id' => int]
```

### logout()

Destroy session and logout user.

### isLoggedIn()

Check if current user is authenticated.

### getCurrentUserId()

Get logged-in user's ID.

### getCurrentUserRole()

Get logged-in user's role ID.

### verifySession()

Verify session validity (IP, User Agent, timeout).

---

## UserProfile Class Methods

### getProfile(int $userId)

Retrieve user's complete profile with decrypted data.

### updateProfile(int $userId, array $data, string $currentPassword)

Update profile information (requires password verification).

### changePassword(int $userId, string $oldPass, string $newPass, string $confirmPass)

Change user password with current password verification.

### deleteAccount(int $userId, string $password, string $securityAnswer)

Delete user account (soft delete) with password & security question verification.

---

## RBAC Class Methods

### hasRole(int $userId, int $requiredRole)

Check if user has specific role.

### isAdmin(int $userId)

Check if user is admin.

### isUser(int $userId)

Check if user is regular user.

### checkPermission(int $userId, string $action, string $resource)

Check if user has permission for action on resource.

### getRoleName(int $roleId)

Get human-readable role name.

### getRoleDescription(int $roleId)

Get role description.

### getAllPermissions(int $roleId)

Get all permissions for a role.

### enforceAccess(int $userId, int $requiredRole)

Redirect if user doesn't have required role.

---

## Security Class Methods

### hashPassword(string $password)

Hash password using bcrypt.

### verifyPassword(string $password, string $hash)

Verify password against bcrypt hash.

### hashData(string $data)

Hash data using SHA-256.

### encrypt(string $data)

Encrypt data using AES-256-CBC.

### decrypt(string $data)

Decrypt AES-256-CBC encrypted data.

### sanitize(string $input)

Sanitize input with htmlspecialchars().

### validateEmail(string $email)

Validate email format.

### validatePasswordStrength(string $password)

Validate password meets requirements.

### validatePhone(string $phone)

Validate phone number format.

### validateBirthdate(string $date, int $minAge = 13)

Validate birthdate and minimum age.

### generateToken(int $length = 32)

Generate secure random token (hex).

### generateOTP(int $length = 6)

Generate one-time password (numeric).

### validateCSRFToken(string $token)

Validate CSRF token.

### generateCSRFToken()

Generate CSRF token.

### checkRateLimit(string $key, int $maxAttempts, int $timeWindow)

Check rate limit for key.

### getClientIP()

Get client IP address (handles proxies).

### getUserAgent()

Get client user agent string.

---

## AuditLog Class Methods

### log(int $userId, string $action, string $status, string $details, string $resourceType, int $resourceId)

Log an action to audit trail.

### getUserLogs(int $userId, int $limit, int $offset)

Get logs for specific user.

### getAllLogs(int $limit, int $offset, array $filters)

Get all logs with optional filtering.

### getLogCount(array $filters)

Get total count of logs matching filters.

### getLoginHistory(int $userId, int $limit)

Get login history for user.

### getFailedLogins(int $limit)

Get failed login attempts.

### exportToCSV(array $filters)

Export logs to CSV format.

### getStatistics()

Get audit log statistics (totals).

---

## Database Class Methods

### getInstance()

Get database singleton instance.

### getConnection()

Get MySQLi connection object.

### select(string $query, array $params)

Execute SELECT query and return results.

### query(string $query, array $params)

Execute INSERT/UPDATE/DELETE query.

---

## Key Numbers Reference

| Item                | Value      | Purpose              |
| ------------------- | ---------- | -------------------- |
| Password Min Length | 8          | Security requirement |
| Bcrypt Cost         | 12         | Hash time ~100ms     |
| Session Timeout     | 1800 sec   | 30 minutes           |
| Login Rate Limit    | 5 attempts | Per 300 seconds      |
| Token Length        | 32         | Bytes for token      |
| OTP Length          | 6          | Digits               |
| Min Age             | 13         | Years                |
| Phone Min Length    | 10         | Digits               |
| Phone Max Length    | 15         | Digits               |
| Field Name Max      | 255        | Characters           |

---

## Constants (config.php)

```php
DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT
APP_NAME, APP_URL
SESSION_TIMEOUT = 1800
ENCRYPTION_KEY = 'your-key'
CIPHER_METHOD = 'AES-256-CBC'
```

---

## Includes/Middleware

### check_auth.php

Include to require authentication.
Available variables: $userId, $userEmail, $userRole, $auth

### check_admin.php

Include to require admin role.
Also includes check_auth.php 3. **Password** - 8+ chars, mixed case, number, special, required 4. **Confirm Password** - Must match password, required 5. **Contact Number** - 10-15 digits, required 6. **Address** - Text, encrypted, required 7. **Birthdate** - Valid date, 13+ years old, encrypted, required 8. **Security Question** - Dropdown selection, required 9. **Security Answer** - Text, hashed, required

---

## Data Protection Decision Table

| Field           | Type            | Why                             |
| --------------- | --------------- | ------------------------------- |
| Password        | bcrypt          | Adaptive, cannot be reversed    |
| Email           | Plaintext       | Needed for login                |
| Contact         | SHA-256 Hash    | Encrypted would need decryption |
| Address         | AES-256 Encrypt | Users need to see it            |
| Birthdate       | AES-256 Encrypt | Users need to see it            |
| Security Answer | SHA-256 Hash    | Only for verification           |

**Quick Rule:**

- Passwords & Answers → Hash (never decrypt)
- Login credentials → Plaintext (needed to look up)
- Personal data users see → Encrypt (decrypt on display)
- Personal data you verify → Hash (don't need to decrypt)

---

## 2 Roles and Permissions

### Admin Role (ID: 1)

**Permissions:**

- View own profile
- Edit own profile
- Delete own account
- View user list _(admin extension)_
- Edit any user _(admin extension)_
- Delete any user _(admin extension)_
- View audit logs
- Export audit logs
- Manage users _(admin extension)_

**Access:**

- Dashboard (full access)
- Admin panel
- Audit logs viewer

### User Role (ID: 2)

**Permissions:**

- View own profile
- Edit own profile
- Delete own account

**Access:**

- Dashboard (limited view)
- Profile management
- Cannot access: Admin panel, Audit logs

---

## 10 Security Defenses

| Defense               | Implementation         | Example                                 |
| --------------------- | ---------------------- | --------------------------------------- |
| **SQL Injection**     | Prepared statements    | `bind_param()` used everywhere          |
| **XSS**               | Output escaping        | `htmlspecialchars()` on all output      |
| **CSRF**              | Token validation       | Token required on all forms             |
| **Weak Hashing**      | Bcrypt for passwords   | `password_hash($pass, PASSWORD_BCRYPT)` |
| **Session Fixation**  | ID regeneration        | `regenerate_id()` after login           |
| **IDOR**              | Ownership verification | User ID from `$_SESSION`, not URL       |
| **Plaintext Storage** | Encryption/Hashing     | Never store passwords plaintext         |
| **No Validation**     | Input validation       | Check format, length, range             |
| **Verbose Errors**    | Silent failures        | Log errors, show generic message        |
| **Open Redirects**    | Hardcoded URLs only    | No user URL parameter in redirect       |

---

## Attack Scenario Examples

### SQL Injection Attack

```
Email: admin' OR '1'='1
Query becomes: SELECT * FROM users WHERE email = 'admin' OR '1'='1'
Returns: All users instead of one
Fix: Use prepared statement → Email treated as data, not SQL
```

### XSS Attack

```
Full Name: <script>alert('XSS')</script>
Display: Script executes, alert appears
Fix: htmlspecialchars() → Converts < and > to safe entities
```

### CSRF Attack

```
Attacker site has: <form action="change_email" method="POST">
Victim visits, form auto-submits with victim's session
Email changed without victim knowing
Fix: CSRF token required → Attacker can't generate valid token
```

### IDOR Attack

```
User 1 tries: /profile.php?id=2
Access User 2's profile, modify data, delete account
Fix: User ID from session → Cannot be modified by user
```

### Session Hijacking

```
Attacker steals session cookie
Uses cookie to access system
Fix: IP binding → Session valid only from original IP
```

---

## Quick Authentication Flow

### Signup Flow

1. User fills 9 fields
2. Validation: Email format, uniqueness, password strength, birthdate age
3. Encryption: Address, Birthdate → AES-256
4. Hashing: Password → Bcrypt; Contact → SHA-256; Security Answer → SHA-256
5. Insert into database
6. Audit log: REGISTRATION event
7. Show: Success message + login link

### Login Flow

1. User enters email + password
2. Rate limit check: < 5 fails in 300 sec?
3. Query: SELECT password_hash FROM users WHERE email = ?
4. Verify: `password_verify(input_password, hash_from_db)`
5. Session: `session_regenerate_id()`
6. Store: user_id, email, ip, user_agent in SESSION
7. Audit log: LOGIN event (success or failed)
8. Show: Dashboard

### Logout Flow

1. Audit log: LOGOUT event
2. Session: `$_SESSION = []`
3. Cookie: `setcookie()` with past expiry
4. Redirect: To login page

### Profile Update Flow

1. User enters new data + current password
2. Verify: `password_verify(input_password, stored_hash)`
3. Encrypt: New address, birthdate → AES-256
4. Hash: New contact → SHA-256
5. Update database
6. Audit log: UPDATE_PROFILE event with old values in details
7. Show: Success message

---

## Critical Code Patterns

### Pattern 1: Safe Database Query

```php
// ✅ SAFE - Prepared statement
$stmt = $connection->prepare("SELECT email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// ❌ UNSAFE - String concatenation
$query = "SELECT email FROM users WHERE id = " . $_GET['id'];
$result = mysqli_query($connection, $query);
```

### Pattern 2: Safe Output

```php
// ✅ SAFE - Escaped output
echo htmlspecialchars($user_name, ENT_QUOTES, 'UTF-8');

// ❌ UNSAFE - Direct output
echo $user_name;
```

### Pattern 3: Safe Password Storage

```php
// ✅ SAFE - Bcrypt hashing
$hash = password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => 12]);

// ❌ UNSAFE - Plain password
$hash = $_POST['password'];

// ❌ UNSAFE - Simple hash
$hash = md5($_POST['password']);
```

### Pattern 4: Safe Session

```php
// ✅ SAFE - Session from $_SESSION (server-side)
$user_id = $_SESSION['user_id'];

// ❌ UNSAFE - Session from URL
$user_id = $_GET['id'];

// ❌ UNSAFE - Session without validation
// No IP/timeout checks
```

---

## Presentation Talking Points

**Opening Statement:**
"This is a secure authentication system built with PHP and MySQL that demonstrates enterprise-grade security practices including role-based access control, encrypted data storage, and comprehensive audit logging."

**Key Features:**

1. **Secure signup** with 9 fields and full validation
2. **Two-factor authentication** through security questions
3. **Role-based access control** (Admin, User)
4. **Encrypted data** for sensitive fields
5. **Audit logging** for compliance
6. **Rate limiting** to prevent brute force
7. **Session security** to prevent hijacking
8. **CSRF protection** on all forms

**Security Achievements:**

- ✅ All OWASP Top 10 vulnerabilities addressed
- ✅ Enterprise-grade encryption (AES-256)
- ✅ Adaptive password hashing (Bcrypt)
- ✅ Immutable audit logs
- ✅ Prepared statements (no SQL injection)
- ✅ Output escaping (no XSS)
- ✅ CSRF tokens (no CSRF)

---

## Vulnerable vs. Secure Code Comparison

### SQL Injection

```php
// VULNERABLE
$user = $_POST['email'];
$query = "SELECT * FROM users WHERE email = '" . $user . "'";
$result = mysqli_query($connection, $query);

// SECURE
$stmt = $connection->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $_POST['email']);
$stmt->execute();
```

### XSS

```php
// VULNERABLE
echo "<h1>" . $_POST['name'] . "</h1>";

// SECURE
echo "<h1>" . htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') . "</h1>";
```

### CSRF

```php
// VULNERABLE
<form method="POST" action="update_profile.php">
    <input type="text" name="email">
    <input type="submit">
</form>

// SECURE
<form method="POST" action="update_profile.php">
    <input type="text" name="email">
    <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
    <input type="submit">
</form>

// Handler: Check token
if (!Security::validateCSRFToken($_POST['csrf_token'])) {
    die('Invalid request');
}
```

---

## Key Files You Need to Know

### For Database Queries

- **`classes/Database.php`** - All queries use prepared statements here

### For Encryption/Hashing

- **`classes/Security.php`** - Password hashing, data encryption, validation

### For User Authentication

- **`classes/Auth.php`** - Signup, login, logout logic

### For Access Control

- **`classes/RBAC.php`** - Role checking, permission enforcement

### For Activity Tracking

- **`classes/AuditLog.php`** - Logging all actions

### For User Data

- **`classes/UserProfile.php`** - Profile CRUD operations

---

## Memory Tricks

**Remember the 9 Signup Fields:**
"**FACE PEACE** + 2 Passwords"

- F - Full Name
- A - Address
- C - Contact
- E - Email
- P - Password (+ Confirm)
- E - Email (wait, that's already listed... think of: **NAME, EMAIL, PASSWORD, CONTACT, ADDRESS, BIRTHDATE, QUESTION, ANSWER**)

Actually, better way: **"NE-PC-AB-QA"**

- NE: Name, Email
- PC: Password (& Confirm)
- AB: Address, Birthdate
- QA: Question, Answer

**2 Roles:** Admin (full) + User (self-only)

**3 Encryption Strategies:** Hash (passwords), Encrypt (personal), Plaintext (login)

**6 Core Classes:** Database, Security, Auth, RBAC, AuditLog, UserProfile

**8 Pages:** Login, Signup, Dashboard, Profile, Logout, Admin, Logs, Unauthorized

---

## Quick Fire Q&A

**Q: What protects passwords?**
A: Bcrypt with cost 12 (adaptive, ~100ms per hash)

**Q: What prevents SQL injection?**
A: Prepared statements with bind_param()

**Q: What prevents XSS?**
A: htmlspecialchars() on all output

**Q: What prevents CSRF?**
A: CSRF token validation on forms

**Q: What prevents brute force?**
A: Rate limiting (5 attempts per 300 sec)

**Q: What prevents session hijacking?**
A: IP + User Agent binding

**Q: Who can see audit logs?**
A: Admins only

**Q: Can users see encrypted data?**
A: Yes, address and birthdate are decrypted on display

**Q: Can audit logs be deleted?**
A: No, immutable through database structure

**Q: What's the default admin account?**
A: admin@example.com / Admin@123

---

## Before Your Presentation

✅ **Memorize:**

- [ ] 9 signup fields
- [ ] 2 roles and their permissions
- [ ] 6 core classes
- [ ] 10 security defenses
- [ ] 4 main vulnerabilities (SQL injection, XSS, CSRF, weak hashing)

✅ **Practice:**

- [ ] Login with admin account
- [ ] Signup new user
- [ ] Verify role-based access
- [ ] View audit logs
- [ ] Show code examples of security

✅ **Prepare:**

- [ ] Understand each vulnerability fix
- [ ] Have examples ready
- [ ] Know class relationships
- [ ] Explain data protection choices

✅ **During Presentation:**

- [ ] Show the working system (login/signup)
- [ ] Demonstrate RBAC (unauthorized error)
- [ ] Explain security (show code)
- [ ] Defend decisions (explain why)

---

**Status**: Ready for memorization and presentation

**Print/Save this file for quick reference during study and presentation!**

Version 1.0 | 2024
