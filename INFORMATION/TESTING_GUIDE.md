# Testing & Demonstration Guide

## System Testing Overview

This guide provides comprehensive testing procedures for the Secure Authentication System. Use these scenarios during your presentation to demonstrate all system features and security implementations.

---

## Part 1: Basic Functionality Testing

### 1.1 Signup (Registration) Test

**Objective:** Verify user registration with all required fields and validations.

#### Test Case 1: Valid Registration

```
1. Navigate to: http://localhost/INFORMATION/pages/signup.php
2. Fill in the form:
   - Full Name: John Doe
   - Email: john.doe@example.com
   - Password: SecurePass@123
   - Confirm Password: SecurePass@123
   - Contact Number: +1-555-123-4567
   - Address: 123 Main Street, New York, NY 10001
   - Birthdate: 1995-05-15
   - Security Question: In what city were you born?
   - Security Answer: New York
3. Click "Sign Up"

Expected Result:
✅ Registration successful message
✅ Redirected to login page
✅ Audit log entry: REGISTRATION - SUCCESS
✅ User created with encrypted/hashed data
```

#### Test Case 2: Invalid Password Strength

```
1. Navigate to signup page
2. Fill in form with:
   - Full Name: Jane Smith
   - Email: jane.smith@example.com
   - Password: weak (doesn't meet requirements)
   - Confirm Password: weak
   - (Other fields filled correctly)
3. Click "Sign Up"

Expected Result:
❌ Error message: "Password must contain: 8+ characters, uppercase, lowercase, number, and special character"
✅ Form data preserved (except passwords)
```

#### Test Case 3: Mismatched Passwords

```
1. Navigate to signup page
2. Fill in form with:
   - Password: SecurePass@123
   - Confirm Password: DifferentPass@456
   - (Other fields filled correctly)
3. Click "Sign Up"

Expected Result:
❌ Error message: "Passwords do not match"
```

#### Test Case 4: Duplicate Email

```
1. Navigate to signup page
2. Try to register with email of existing user: testuser@example.com
3. Fill in form and click "Sign Up"

Expected Result:
❌ Error message: "Email already registered"
```

#### Test Case 5: Missing Required Fields

```
1. Navigate to signup page
2. Leave one or more required fields empty
3. Click "Sign Up"

Expected Result:
❌ Error message: "Missing required field: [field_name]"
```

---

### 1.2 Login Test

**Objective:** Verify user authentication and session creation.

#### Test Case 6: Valid Login

```
1. Navigate to: http://localhost/INFORMATION/pages/login.php
2. Enter credentials:
   - Email: testuser@example.com (existing user)
   - Password: Correct password
3. Click "Login"

Expected Result:
✅ Login successful
✅ Redirected to dashboard.php
✅ Welcome message with user's name
✅ Audit log entry: LOGIN - SUCCESS
✅ Session created with user_id, role_id, email
```

#### Test Case 7: Invalid Password

```
1. Navigate to login page
2. Enter credentials:
   - Email: testuser@example.com
   - Password: WrongPassword@123
3. Click "Login"

Expected Result:
❌ Error message: "Invalid email or password"
✅ Audit log entry: LOGIN - FAILED
✅ No session created
```

#### Test Case 8: Non-existent Email

```
1. Navigate to login page
2. Enter credentials:
   - Email: nonexistent@example.com
   - Password: SomePass@123
3. Click "Login"

Expected Result:
❌ Error message: "Invalid email or password"
✅ Audit log entry: LOGIN - FAILED - Email not found
```

#### Test Case 9: Rate Limiting

```
1. Navigate to login page
2. Attempt to login with wrong password 5 times rapidly
3. Try 6th login attempt

Expected Result:
❌ After 5th failed attempt: "Too many login attempts. Please try again later."
✅ Audit log entries: 5x LOGIN - FAILED
```

#### Test Case 10: Remember Me

```
1. Navigate to login page
2. Enter valid credentials
3. Check "Remember Me" checkbox
4. Click "Login"

Expected Result:
✅ Login successful
✅ Cookie set: user_id (expires 30 days)
✅ Audit log entry: LOGIN - SUCCESS
```

---

### 1.3 Dashboard Test

**Objective:** Verify user dashboard access and role-based navigation.

#### Test Case 11: Regular User Dashboard

```
1. Login as: testuser@example.com (role: User)
2. Observe dashboard

Expected Result:
✅ Welcome message with user's full name
✅ Role badge showing "User"
✅ Navigation shows: Profile, Logout
✅ Navigation does NOT show: Admin Panel, Audit Logs
✅ Cards displayed: My Profile, Security
```

#### Test Case 12: Admin Dashboard

```
1. Login as: admin@example.com (role: Admin)
2. Observe dashboard

Expected Result:
✅ Welcome message with user's full name
✅ Role badge showing "Admin"
✅ Navigation shows: Profile, Admin Panel, Logout
✅ Cards displayed: My Profile, Security, Admin Panel, Audit Logs
```

---

## Part 2: Access Control Testing (RBAC)

### 2.1 Unauthorized Access Attempts

**Objective:** Verify RBAC enforcement prevents unauthorized access.

#### Test Case 13: User Accessing Admin Panel

```
1. Login as: testuser@example.com (regular user)
2. Manually navigate to: http://localhost/INFORMATION/pages/admin.php

Expected Result:
❌ 403 Forbidden page displayed
✅ Message: "Access Denied - You do not have permission to access this page"
✅ Link back to dashboard provided
```

#### Test Case 14: User Accessing Audit Logs

```
1. Login as: testuser@example.com (regular user)
2. Manually navigate to: http://localhost/INFORMATION/pages/audit_logs.php

Expected Result:
❌ 403 Forbidden page displayed
✅ Message: "Access Denied"
✅ Redirected to unauthorized.php
```

#### Test Case 15: Unauthenticated Access to Protected Pages

```
1. Logout (or use private browser)
2. Try to access: http://localhost/INFORMATION/pages/dashboard.php

Expected Result:
❌ Redirected to login.php
✅ No access to dashboard without authentication
```

---

### 2.2 Admin Panel Access

**Objective:** Verify admin can access restricted pages.

#### Test Case 16: Admin Accessing Admin Panel

```
1. Login as: admin@example.com (admin user)
2. Navigate to: Admin Panel
3. Observe the page

Expected Result:
✅ Admin panel loads successfully
✅ Statistics displayed:
   - Total Logins
   - Failed Logins
   - Total Registrations
   - Profile Updates
✅ Recent Activity table shows recent logs
✅ Link to view all audit logs available
```

---

## Part 3: Data Manipulation & Security Testing

### 3.1 Profile Data Testing

**Objective:** Verify profile CRUD operations and encryption.

#### Test Case 17: View Own Profile

```
1. Login as: testuser@example.com
2. Click: Profile or navigate to profile.php
3. Click tab: Profile Information

Expected Result:
✅ Profile data displayed:
   - Full Name
   - Email
   - Birthdate (decrypted from AES-256-CBC)
   - Address (decrypted from AES-256-CBC)
   - Member Since (created_at)
✅ Contact number: NOT displayed (hashed, cannot be retrieved)
```

#### Test Case 18: Update Profile Information

```
1. Login as: testuser@example.com
2. Navigate to Profile
3. Click tab: Profile Information
4. Update fields:
   - Full Name: Updated Name
   - Email: newemail@example.com
   - Address: 456 Elm Street, Los Angeles, CA 90001
5. Enter current password for verification
6. Click "Update Profile"

Expected Result:
✅ Success message: "Profile updated successfully"
✅ Audit log entry: UPDATE_PROFILE - SUCCESS
✅ Data refreshed and displayed with updates
✅ Updated data encrypted before storing:
   - Address: Re-encrypted with new IV
   - Birthdate: Remains encrypted (if not updated)
✅ Timestamp updated_at changed
```

#### Test Case 19: Update Profile Without Password

```
1. Login as: testuser@example.com
2. Navigate to Profile
3. Try to update profile WITHOUT entering password
4. Submit form

Expected Result:
❌ Error message: "Current password is incorrect"
✅ No data updated
✅ Audit log entry: UPDATE_PROFILE - FAILED
```

#### Test Case 20: Duplicate Email Update

```
1. Login as: testuser@example.com
2. Try to update email to: admin@example.com (already taken)
3. Enter current password
4. Submit form

Expected Result:
❌ Error message: "Email is already in use"
✅ No data updated
```

---

### 3.2 Password Security Testing

**Objective:** Verify password change and security enforcement.

#### Test Case 21: Change Password (Valid)

```
1. Login as: testuser@example.com
2. Navigate to Profile
3. Click tab: Security
4. Enter:
   - Current Password: correct password
   - New Password: NewPassword@456
   - Confirm Password: NewPassword@456
5. Click "Change Password"

Expected Result:
✅ Success message: "Password changed successfully"
✅ Audit log entry: CHANGE_PASSWORD - SUCCESS
✅ Old password no longer works
✅ New password works for login
```

#### Test Case 22: Change Password (Wrong Current)

```
1. Login as: testuser@example.com
2. Navigate to Profile
3. Click tab: Security
4. Enter:
   - Current Password: WrongPassword@123
   - New Password: NewPassword@456
   - Confirm Password: NewPassword@456
5. Click "Change Password"

Expected Result:
❌ Error message: "Current password is incorrect"
✅ Audit log entry: CHANGE_PASSWORD - FAILED
✅ Password unchanged
```

#### Test Case 23: Change Password (Weak New Password)

```
1. Login as: testuser@example.com
2. Navigate to Profile
3. Click tab: Security
4. Enter:
   - Current Password: correct password
   - New Password: weak
   - Confirm Password: weak
5. Click "Change Password"

Expected Result:
❌ Error message about password strength requirements
✅ Audit log entry: CHANGE_PASSWORD - FAILED
✅ Password unchanged
```

#### Test Case 24: Change Password (Mismatched)

```
1. Login as: testuser@example.com
2. Navigate to Profile
3. Click tab: Security
4. Enter:
   - Current Password: correct password
   - New Password: NewPassword@456
   - Confirm Password: DifferentPass@789
5. Click "Change Password"

Expected Result:
❌ Error message: "New passwords do not match"
✅ Password unchanged
```

---

### 3.3 Account Deletion Testing

**Objective:** Verify account deletion with security verification.

#### Test Case 25: Delete Account (Valid)

```
1. Create a test account: deletetest@example.com / DeleteTest@123
2. Login with this account
3. Navigate to Profile
4. Click tab: Delete Account
5. Enter:
   - Password: DeleteTest@123
   - Security Answer: (the answer you set during signup)
6. Click "Delete My Account" and confirm in dialog

Expected Result:
✅ Redirect to login.php with message: "Account deleted successfully"
✅ Audit log entry: DELETE_ACCOUNT - SUCCESS
✅ Cannot login with deleted account
✅ User data not physically deleted (soft delete):
   - Account status changed to 'deleted'
   - All data retained for compliance
```

#### Test Case 26: Delete Account (Wrong Password)

```
1. Login as: testuser@example.com
2. Navigate to Profile
3. Click tab: Delete Account
4. Enter:
   - Password: WrongPassword@123
   - Security Answer: correct answer
5. Click "Delete My Account"

Expected Result:
❌ Error message: "Password is incorrect"
✅ Account NOT deleted
✅ Audit log entry: DELETE_ACCOUNT - FAILED - Invalid password verification
```

#### Test Case 27: Delete Account (Wrong Security Answer)

```
1. Login as: testuser@example.com
2. Navigate to Profile
3. Click tab: Delete Account
4. Enter:
   - Password: correct password
   - Security Answer: WrongAnswer
5. Click "Delete My Account"

Expected Result:
❌ Error message: "Security answer is incorrect"
✅ Account NOT deleted
✅ Audit log entry: DELETE_ACCOUNT - FAILED - Invalid security answer
```

---

## Part 4: Audit Logging & Admin Functions

### 4.1 Admin Panel Testing

**Objective:** Verify admin dashboard and statistics.

#### Test Case 28: View Admin Statistics

```
1. Login as: admin@example.com
2. Navigate to: Admin Panel
3. Observe statistics cards

Expected Result:
✅ Display shows:
   - Total Logins: Count of successful logins
   - Failed Logins: Count of failed login attempts
   - Total Registrations: Count of successful registrations
   - Profile Updates: Count of successful profile updates
✅ All statistics are accurate
```

#### Test Case 29: View Recent Activity

```
1. Login as: admin@example.com
2. Navigate to: Admin Panel
3. View "Recent Activity" table

Expected Result:
✅ Table shows last 20 audit log entries with:
   - User ID
   - Action (LOGIN, LOGOUT, REGISTRATION, UPDATE_PROFILE, DELETE_ACCOUNT)
   - Status (SUCCESS or FAILED)
   - Details (truncated at 50 chars)
   - IP Address
   - Timestamp
✅ Most recent entries appear first
```

---

### 4.2 Audit Logs Page Testing

**Objective:** Verify comprehensive audit log viewing and filtering.

#### Test Case 30: View All Audit Logs

```
1. Login as: admin@example.com
2. Navigate to: Audit Logs
3. Observe the full list

Expected Result:
✅ Complete audit log table displayed
✅ Shows pagination controls
✅ Total record count displayed at top
✅ Shows last 50 records by default
✅ Each entry shows:
   - User ID
   - Action
   - Status (with color-coded badge)
   - Details
   - IP Address
   - Timestamp
```

#### Test Case 31: Filter by Action

```
1. Login as: admin@example.com
2. Navigate to: Audit Logs
3. Select: "Login" from Action dropdown
4. Click: Filter

Expected Result:
✅ Display filtered to show only LOGIN entries
✅ All entries have action = LOGIN
✅ Total count updated
✅ Pagination recalculates for filtered results
```

#### Test Case 32: Filter by Status

```
1. Login as: admin@example.com
2. Navigate to: Audit Logs
3. Select: "Failed" from Status dropdown
4. Click: Filter

Expected Result:
✅ Display filtered to show only FAILED entries
✅ Status badges show "FAILED" with red background
✅ Failed login attempts visible
✅ Failed profile update attempts visible
```

#### Test Case 33: Combine Filters

```
1. Login as: admin@example.com
2. Navigate to: Audit Logs
3. Select:
   - Action: "Login"
   - Status: "Failed"
4. Click: Filter

Expected Result:
✅ Display shows only FAILED LOGIN attempts
✅ Total count updated (intersection of both filters)
```

#### Test Case 34: Clear Filters

```
1. Login as: admin@example.com
2. Apply some filters (e.g., Action=LOGIN)
3. Click: "Clear" button

Expected Result:
✅ All filters cleared
✅ Display shows all audit logs again
✅ Dropdowns reset to "All" options
```

---

### 4.3 Export Functionality Testing

**Objective:** Verify audit log export to CSV.

#### Test Case 35: Export All Logs to CSV

```
1. Login as: admin@example.com
2. Navigate to: Audit Logs
3. Click: "📥 Export to CSV" button

Expected Result:
✅ CSV file download triggered
✅ Filename format: audit_logs_YYYY-MM-DD_HH-MM-SS.csv
✅ CSV contains columns:
   - ID, User ID, Action, Status, Details, IP Address, User Agent, Timestamp
✅ All logs included (not just displayed 50)
```

#### Test Case 36: Export Filtered Logs to CSV

```
1. Login as: admin@example.com
2. Navigate to: Audit Logs
3. Filter by: Action=LOGIN, Status=FAILED
4. Click: "📥 Export to CSV" button

Expected Result:
✅ CSV file download triggered
✅ Only filtered logs exported (failed logins)
✅ CSV valid and opens in Excel/Google Sheets
```

---

## Part 5: Security Demonstrations

### 5.1 Data Encryption Verification

**Objective:** Demonstrate that encrypted data is unreadable in database.

#### Test Case 37: Verify Address Encryption

```
1. Register user with Address: "123 Secret Street, Hidden City, HC 12345"
2. Login to database (phpMyAdmin)
3. View users table
4. Examine address_encrypted column

Expected Result:
✅ Stored value is unreadable: Something like:
   "2N3PII7YdvRD1x6UYeDcmVNqZ0xZeGZTdkVpSHpzOVRiTnhOd0E9PQ=="
✅ Completely encrypted
✅ When user views profile:
   "123 Secret Street, Hidden City, HC 12345" is displayed correctly
```

#### Test Case 38: Verify Contact Number Hashing

```
1. Register user with Contact: "+1-555-123-4567"
2. Login to database (phpMyAdmin)
3. View users table
4. Examine contact_number_hash column

Expected Result:
✅ Stored value is hash: "8cfd89da548e37f65451ebced79f1f74bd910bb881826ea73069b5496bef7b4d"
✅ Cannot be reversed
✅ Cannot be displayed to user
✅ Only used for security verification (if needed)
```

#### Test Case 39: Verify Password Hashing

```
1. Register user with Password: "SecurePass@123"
2. Login to database (phpMyAdmin)
3. View users table
4. Examine password_hash column

Expected Result:
✅ Stored value is bcrypt hash: Something like:
   "$2y$12$6pXHWaADONfyDSkN.JAo3e2bmMqqpCo4TGLhiGwWo2HjIWwBX/G2i"
✅ Different every time (salt included)
✅ Bcrypt algorithm evident ($2y$12$)
✅ Cannot be reversed or compared directly
```

---

### 5.2 Session Security

**Objective:** Demonstrate session protection mechanisms.

#### Test Case 40: Session Timeout

```
1. Login as: testuser@example.com
2. Note the login time
3. Wait for 31 minutes (SESSION_TIMEOUT = 30 minutes)
4. Try to navigate to: dashboard.php

Expected Result:
❌ Redirected to login.php
✅ Message: "Session expired" (optional)
✅ Must login again
```

#### Test Case 41: Session Hijacking Prevention

```
1. Login as: testuser@example.com
2. Note the session:
   - $_SESSION['ip_address']: Should be your current IP
   - $_SESSION['user_agent']: Should be your browser
3. Try to access with different IP or browser (manual testing):
   - Open Browser DevTools
   - Modify User-Agent header
   - Make request

Expected Result:
❌ Session destroyed
✅ Redirected to login.php
✅ Session mismatch detected (IP or user agent changed)
```

---

### 5.3 CSRF Protection

**Objective:** Verify CSRF token protection on forms.

#### Test Case 42: CSRF Token Presence

```
1. Login as: testuser@example.com
2. Navigate to: Profile page
3. Open page source (Ctrl+U or F12)
4. Search for: csrf_token

Expected Result:
✅ Hidden input found: <input type="hidden" name="csrf_token" value="...">
✅ Token is unique for each session
✅ Token changes between requests (regenerated)
```

#### Test Case 43: Invalid CSRF Token Rejection

```
1. Login as: testuser@example.com
2. Navigate to: Profile
3. Edit the csrf_token value in page source (using DevTools)
4. Submit form with invalid token

Expected Result:
❌ Error message: "Invalid request. Please try again."
✅ No data updated
```

---

### 5.4 Input Validation & Sanitization

**Objective:** Verify protection against injection attacks.

#### Test Case 44: XSS Prevention

```
1. Navigate to: Signup page
2. Try to enter in Full Name: <script>alert('XSS')</script>
3. Register and login
4. View Profile

Expected Result:
✅ Script is not executed
✅ Displayed as: &lt;script&gt;alert('XSS')&lt;/script&gt;
✅ htmlspecialchars() properly escapes
```

#### Test Case 45: SQL Injection Prevention

```
1. Navigate to: Login page
2. Try to enter in Email: ' OR '1'='1
3. Try to login

Expected Result:
❌ Login fails: "Invalid email or password"
✅ No database error shown
✅ Prepared statements prevent injection
✅ Audit log shows failed attempt
```

---

## Part 6: Presentation Narrative

### Opening (2-3 minutes)

"Welcome to the Secure Authentication System presentation. This system demonstrates comprehensive security practices for user authentication and data protection. We'll test three main areas: valid system functionality, unauthorized access prevention, and data security."

### Demo Flow (15-20 minutes)

**Section 1: Normal User Journey (3-4 min)**

- Test Case 6: Login as testuser@example.com
- Test Case 11: Show user dashboard
- Test Case 17: View encrypted/protected profile data
- Test Case 21: Change password successfully

**Section 2: Failed Login Attempt (2 min)**

- Test Case 7: Demonstrate invalid password handling
- Show audit log entry for failed attempt
- Explain rate limiting (Test Case 9 if time allows)

**Section 3: Unauthorized Access Attempt (2-3 min)**

- Test Case 13: Regular user trying to access admin panel
- Show 403 Forbidden page
- Explain RBAC enforcement

**Section 4: Admin Functionality (3-4 min)**

- Test Case 12: Login as admin
- Test Case 16: Show admin panel with statistics
- Test Case 30: View comprehensive audit logs
- Test Case 31: Demonstrate filtering
- Test Case 35: Export logs to CSV

**Section 5: Data Protection Demo (3-4 min)**

- Test Case 37: Show encrypted address in database
- Test Case 38: Show hashed contact number
- Explain AES-256-CBC encryption process
- Test Case 39: Show bcrypt password hash
- Explain why different methods for different data

**Section 6: Security Features (2-3 min)**

- Test Case 42: Show CSRF token in HTML
- Test Case 44: Demonstrate XSS prevention
- Test Case 45: Explain SQL injection prevention
- Discuss rate limiting and session security

### Closing (1-2 minutes)

"Key takeaways:

1. Multiple authentication levels (RBAC)
2. Appropriate encryption methods for sensitive data
3. Comprehensive audit logging for compliance
4. Protection against common attacks (XSS, SQL injection, CSRF)
5. Secure session management with rate limiting"

---

## Quick Reference: Test Credentials

### Regular User

```
Email: testuser@example.com
Password: (set during registration or see SQL dump)
Role: User (ID: 2)
```

### Admin User

```
Email: admin@example.com
Password: (set during registration or see SQL dump)
Role: Admin (ID: 1)
```

### Test Data for Signup

```
Name: Demo User
Email: demo.user@example.com
Password: DemoPass@123
Contact: +1-555-999-9999
Address: 789 Test Ave, Test City, TC 54321
Birthdate: 1990-01-15
Security Q: In what city were you born?
Security A: Test City
```

---

## Troubleshooting

| Issue                      | Solution                                       |
| -------------------------- | ---------------------------------------------- |
| Login not working          | Check if user exists in DB, verify password    |
| Admin panel not accessible | Verify user role in DB (role_id = 1 for admin) |
| Data not encrypting        | Check ENCRYPTION_KEY in config.php             |
| Audit logs empty           | Check if AuditLog::log() being called          |
| Session timeout too quick  | Increase SESSION_TIMEOUT in config             |
| CSRF errors on forms       | Clear cookies, try in private browser          |
| Database connection error  | Verify DB credentials in config.php            |

---

**Last Updated:** April 30, 2026  
**Version:** 1.0
