# INFORMATION System - Presentation & Defense Guide

Complete guide for presenting the system and defending against code modification attacks.

---

## Part 1: System Presentation

### Opening Statement (30 seconds)
"This is a secure PHP-based authentication system with role-based access control, comprehensive audit logging, and data protection. It features bcrypt password hashing, AES-256 encryption for PII, and SQL injection prevention through prepared statements. The system includes 7 pages (signup, login, dashboard, profile, logout, admin panel, and audit logs) with complete RBAC enforcement and immutable audit logs."

### Key Points to Highlight

1. **Authentication**
   - Secure signup with validation
   - Bcrypt password hashing (not plaintext)
   - Rate-limited login (5 attempts/300 sec)
   - Session security with IP/user agent binding

2. **Data Protection**
   - Passwords: Bcrypt (irreversible)
   - Contact Number: SHA-256 (irreversible)
   - Address & Birthdate: AES-256 Encrypted (reversible for user)
   - Security Answer: SHA-256 (irreversible)
   - Email: Plaintext (needed for login)

3. **RBAC**
   - Admin role: Full system access, audit logs
   - User role: Profile management only
   - Access control enforced on all pages
   - Unauthorized access redirected to 403 page

4. **Audit Logging**
   - Every critical action logged
   - Immutable (cannot be edited/deleted)
   - Admin-only access to logs
   - Exportable to CSV
   - Includes: User, Action, Status, IP, Timestamp

5. **Security**
   - SQL Injection protected (prepared statements)
   - XSS protected (output escaping)
   - CSRF protected (token validation)
   - Session fixation prevented (ID regeneration)
   - IDOR prevented (ownership verification)

### Features to Demo (in order)
1. Signup with validation
2. Login with rate limiting
3. User dashboard
4. Profile management (CRUD)
5. Admin access control
6. Audit logs with filtering
7. Data encryption verification

---

## Part 2: Vulnerability Identification Guide

When code is modified and you need to identify vulnerabilities:

### Vulnerability Identification Checklist

#### SQL Injection
**Look for:**
- String concatenation in SQL: `"... WHERE id = " . $_GET['id']`
- No prepared statement
- User input directly in query

**Test it:**
- Email field: `admin@example.com' OR '1'='1`
- Should NOT bypass login
- Should show "Invalid email or password"

**Fix offered:**
```php
// VULNERABLE: SELECT * FROM users WHERE email = '" . $email . "'"
// FIX: Use prepared statement with bind_param()
```

#### Cross-Site Scripting (XSS)
**Look for:**
- `echo $_GET['name']` without escaping
- `<?= $user_input ?>` in HTML
- No `htmlspecialchars()` on output

**Test it:**
- Signup with name: `<script>alert('XSS')</script>`
- Try to view profile
- Alert should NOT appear
- Should show as text

**Fix offered:**
```php
// VULNERABLE: echo "Welcome " . $name;
// FIX: echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
```

#### CSRF (Cross-Site Request Forgery)
**Look for:**
- No csrf_token in forms
- POST requests without token verification
- No `Security::validateCSRFToken()` check

**Test it:**
- Inspect form source (F12)
- Should see: `<input type="hidden" name="csrf_token" value="...">`
- If missing → CSRF vulnerability

**Fix offered:**
```php
// VULNERABLE: if ($_POST['action'] === 'delete') { ... }
// FIX: if (!Security::validateCSRFToken($_POST['csrf_token'])) die();
```

#### Weak Password Hashing
**Look for:**
- `md5($password)` 
- `sha1($password)`
- `hash('sha256', $password)` for passwords
- No `password_hash()` or `password_verify()`

**Test it:**
- Signup user
- Check database
- Password should start with `$2y$12$` (bcrypt)
- If 32-char hex or 40-char hex → Weak hashing

**Fix offered:**
```php
// VULNERABLE: $hash = md5($password);
// FIX: $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
```

#### Session Fixation
**Look for:**
- No `session_regenerate_id()` on login
- Session ID visible in URL
- Session not validated

**Test it:**
- Login normally
- Check session behavior
- If session ID changes after login → Secure

**Fix offered:**
```php
// VULNERABLE: $_SESSION['user_id'] = $user_id; (no regenerate)
// FIX: session_regenerate_id(true); $_SESSION['user_id'] = $user_id;
```

#### Insecure Direct Object Reference (IDOR)
**Look for:**
- User ID from URL: `$user_id = $_GET['id']`
- No ownership check: `if ($user_id !== $_SESSION['user_id'])`
- Can modify other users' data

**Test it:**
- Login as user 1
- Try to edit profile with URL: `?id=2`
- Should NOT be able to edit user 2's profile
- Should be restricted to own ID

**Fix offered:**
```php
// VULNERABLE: $user_id = $_GET['id']; updateProfile($user_id, $data);
// FIX: $user_id = $_SESSION['user_id']; (from session, not URL)
```

#### Plaintext Password Storage
**Look for:**
- Password stored directly in database
- No hashing before insert
- Password visible in database

**Test it:**
- Check database field type
- Plaintext: You can read password
- Hashed: Looks like random characters starting with `$2y$`

**Fix offered:**
```php
// VULNERABLE: INSERT ... VALUES (..., $password, ...)
// FIX: INSERT ... VALUES (..., password_hash($password), ...)
```

#### Missing Input Validation
**Look for:**
- No validation before database insert
- No format checking
- No length limits
- No range checking

**Test it:**
- Signup with invalid email: `invalid`
- Should fail with validation error
- Signup with phone: `123` (too short)
- Should fail validation

**Fix offered:**
```php
// VULNERABLE: $email = $_POST['email']; INSERT ... VALUES ($email, ...)
// FIX: if (!filter_var($email, FILTER_VALIDATE_EMAIL)) die('Invalid');
```

#### Information Disclosure
**Look for:**
- Error messages showing stack traces
- Database error details shown to users
- File paths in error messages
- SQL query text visible

**Test it:**
- Trigger an error
- Should see: "An error occurred" (generic)
- Should NOT see: SQL error, file paths, stack trace

**Fix offered:**
```php
// VULNERABLE: die("Error: " . mysqli_error($connection));
// FIX: error_log('Error: ' . $error); die('An error occurred');
```

#### Unvalidated Redirects
**Look for:**
- `header('Location: ' . $_GET['redirect'])`
- No whitelist of allowed URLs
- User can redirect to external sites

**Test it:**
- If redirect parameter exists: `?redirect=http://evil.com`
- Should redirect ONLY to whitelisted URLs
- External URLs should be blocked

**Fix offered:**
```php
// VULNERABLE: header('Location: ' . $_GET['redirect']);
// FIX: Only allow known redirects: ['dashboard.php', 'profile.php']
```

---

## Part 3: Response Strategy During Code Defense

### When Code is Presented with Vulnerability

#### Step 1: Listen & Analyze (15 seconds)
- Let presenter show the vulnerable code
- Identify the vulnerability type
- Think of the attack scenario

#### Step 2: Identify & Explain (30 seconds)
**Script:**
"This code has a [VULNERABILITY NAME] vulnerability. Specifically, [DESCRIBE THE ISSUE]. An attacker could [EXPLAIN THE ATTACK]. For example: [PROVIDE CONCRETE EXAMPLE]."

**Example for SQL Injection:**
"This has an SQL Injection vulnerability. The user input is directly concatenated into the SQL query without using prepared statements. An attacker could enter: `admin' OR '1'='1` which would bypass authentication. This allows unauthorized access to any account."

#### Step 3: Demonstrate Impact (30 seconds)
**Script:**
"If this vulnerability exists, I would [DESCRIBE WHAT ATTACKER COULD DO]. The impact is [HIGH/MEDIUM/LOW] because [REASON]. A real-world example: [EXPLAIN CONSEQUENCE]."

#### Step 4: Propose Fix (45 seconds)
**Script:**
"To fix this, we should [DESCRIBE FIX]. Here's the secure code:"
```
[SHOW CORRECTED CODE]
```
"Why this works: [EXPLAIN WHY IT'S SECURE]"

#### Step 5: Verify Fix (30 seconds)
**Script:**
"With this fix in place, the attack [ATTACK METHOD] no longer works because [EXPLAIN WHY BLOCKED]. The system would: [DESCRIBE SECURE BEHAVIOR]."

---

## Part 4: Common Modification Scenarios & Responses

### Scenario 1: SQL Injection Introduced
**Vulnerable Code Shown:**
```php
$email = $_POST['email'];
$query = "SELECT * FROM users WHERE email = '" . $email . "'";
$result = mysqli_query($connection, $query);
```

**Your Response:**
"This introduces SQL Injection vulnerability. The email input is concatenated directly into SQL. An attacker could input: `admin' OR '1'='1` to return all users. Fix: Use prepared statement with bind_param() and placeholder `?`."

### Scenario 2: Passwords Not Hashed
**Vulnerable Code Shown:**
```php
$password = $_POST['password'];
$query = "INSERT INTO users (password) VALUES ('$password')";
```

**Your Response:**
"Passwords stored in plaintext. If database breached, all passwords exposed. Attacker can log in as anyone. Fix: Use `password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])` before storing."

### Scenario 3: XSS Vulnerability
**Vulnerable Code Shown:**
```php
$name = $_POST['name'];
echo "Welcome " . $name;
```

**Your Response:**
"XSS vulnerability. User input echoed without escaping. Attacker inputs: `<script>alert('XSS')</script>` and JavaScript executes. Fix: Use `htmlspecialchars($name, ENT_QUOTES, 'UTF-8')` on output."

### Scenario 4: No CSRF Token
**Vulnerable Code Shown:**
```php
if ($_POST['action'] === 'delete') {
    deleteUser($user_id);
}
```

**Your Response:**
"CSRF vulnerability. No token validation. Attacker can forge requests from another site. User's session used without consent. Fix: Generate and validate CSRF token on all forms."

### Scenario 5: Weak Session Security
**Vulnerable Code Shown:**
```php
if ($login_success) {
    $_SESSION['user_id'] = $user_id;
    // No session_regenerate_id()
}
```

**Your Response:**
"Session Fixation vulnerability. Session ID doesn't change after login. Attacker could hijack session. Fix: Call `session_regenerate_id(true)` after login to get new ID."

### Scenario 6: IDOR Vulnerability
**Vulnerable Code Shown:**
```php
$user_id = $_GET['id'];
$profile = getUserProfile($user_id);
updateProfile($user_id, $_POST['data']);
```

**Your Response:**
"IDOR vulnerability. User ID from URL parameter. User can change URL `?id=2` to access other users. No ownership check. Fix: Use `$user_id = $_SESSION['user_id']` from session instead."

### Scenario 7: No Input Validation
**Vulnerable Code Shown:**
```php
$email = $_POST['email'];
$age = $_POST['age'];
$stmt->bind_param('si', $email, $age);
$stmt->execute();
```

**Your Response:**
"No input validation. Invalid email format accepted. Age could be negative or 1000. Garbage data stored in database. Fix: Validate before insert - use `filter_var($email, FILTER_VALIDATE_EMAIL)` and age range checks."

### Scenario 8: Verbose Error Messages
**Vulnerable Code Shown:**
```php
if (!$result) {
    die("SQL Error: " . mysqli_error($connection));
}
```

**Your Response:**
"Information Disclosure. Error messages expose SQL structure and database details. Helps attackers plan attacks. Fix: Log error privately, show generic message to user: `error_log(...); die('An error occurred');\`"

---

## Part 5: Performance Under Pressure

### How to Stay Calm
1. **Take a breath** - You have time to analyze
2. **Ask clarifying questions** - "Can you explain what this code does?"
3. **Think out loud** - Describe what you see: "I see concatenation... no prepared statement... that's SQL injection"
4. **Break it down** - Explain in simple terms
5. **Provide evidence** - Show how attack would work

### Confidence Builders
- Know the Top 10 vulnerabilities by heart
- Practice explaining fixes out loud
- Remember: You built this system, you know it
- Focus on the vulnerability, not the person testing you
- It's okay to say "Let me think about that" for complex cases

### If You Don't Know
- **Honest response:** "I'm not immediately certain about that. Let me trace through the code path to understand the vulnerability."
- **Ask for time:** "Can I see the full context of that function?"
- **Relate to known issues:** "This looks similar to a [KNOWN VULNERABILITY], let me analyze if that applies here."
- **Defer when necessary:** "That's a valid point. I'd want to research the specific impact before making a definitive statement."

---

## Part 6: Key Facts to Memorize

### Data Protection Strategy
| Field | Method | Reason |
|-------|--------|--------|
| Password | Bcrypt | Cannot be reversed, adaptive cost |
| Contact | SHA-256 Hash | No decryption needed, secure |
| Address | AES-256 | Needs user visibility, encrypted |
| Birthdate | AES-256 | Needs user visibility, encrypted |
| Answer | SHA-256 Hash | No decryption needed |

### Role Permissions
- **Admin**: View users, audit logs, manage system
- **User**: View/edit own profile, change own password, delete own account

### Audit Logged Actions
- REGISTRATION, LOGIN, LOGOUT
- UPDATE_PROFILE, CHANGE_PASSWORD, DELETE_ACCOUNT

### Security Measures
- Prepared statements (SQL injection)
- Output escaping (XSS)
- CSRF tokens (form requests)
- Rate limiting (brute force)
- Session regeneration (fixation)
- IP binding (hijacking)
- Input validation (garbage data)

---

## Part 7: Presentation Timeline

### 5-Minute Demo
- Signup with validation (1 min)
- Login and dashboard (1 min)
- Admin access control (1 min)
- Audit logs (1 min)
- Data protection mention (1 min)

### 10-Minute Demo
- Signup with validation (2 min)
- Login, profile CRUD (2 min)
- Admin and RBAC (2 min)
- Audit logs with filtering (2 min)
- Data protection details (2 min)

### 15-Minute Demo
- Complete signup flow (2 min)
- Complete login flow (2 min)
- Profile management (3 min)
- RBAC and access control (2 min)
- Audit logging system (3 min)
- Security features (3 min)

---

## Summary Sheet (Print This)

### Top 10 Vulnerabilities You'll See
1. **SQL Injection** - String concat in SQL → Use prepared statements
2. **XSS** - No output escaping → Use htmlspecialchars()
3. **CSRF** - No token → Validate CSRF tokens
4. **Weak Hashing** - MD5/SHA1 → Use bcrypt
5. **Session Fixation** - No regenerate ID → Call session_regenerate_id()
6. **IDOR** - User ID from URL → Use $_SESSION['user_id']
7. **Plaintext Passwords** - No hashing → Hash before storage
8. **No Validation** - Any data accepted → Validate format/range
9. **Verbose Errors** - Stack trace shown → Log privately
10. **Open Redirects** - Any URL allowed → Whitelist URLs

### Your System's Defenses
✅ Prepared statements everywhere
✅ htmlspecialchars() on all output
✅ CSRF tokens on every form
✅ Bcrypt with cost 12
✅ Session regeneration on login
✅ Uses $_SESSION, not $_GET
✅ All passwords hashed
✅ Comprehensive input validation
✅ Errors logged, not displayed
✅ Hardcoded redirects

---

**Version**: 1.0
**Last Updated**: 2024
**Confidence Level**: Ready for Presentation
