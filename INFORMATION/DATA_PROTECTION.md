# Data Protection & Security Strategy

## Overview

This document outlines the data protection methods used in the Secure Authentication System to protect user information and ensure compliance with security best practices.

---

## Data Protection Methods

### 1. **Hashing (SHA-256)**

**Purpose:** Irreversible transformation of sensitive data. Used for data that doesn't need to be retrieved.

- One-way function: Cannot be decrypted
- Deterministic: Same input always produces same hash
- Suitable for verification (password hashing uses bcrypt instead)

### 2. **Encryption (AES-256-CBC)**

**Purpose:** Reversible transformation for data that needs to be retrieved and displayed.

- Encryption Key: Stored in config/config.php (ENCRYPTION_KEY)
- Cipher: AES-256-CBC (256-bit Advanced Encryption Standard)
- Initialization Vector (IV): Generated randomly for each encryption
- Use Case: Personal data that users need to view/update

### 3. **Password Hashing (bcrypt - PHP's password_hash)**

**Purpose:** Specifically for password protection. Most secure method.

- Algorithm: BCRYPT
- Cost Factor: 12 (high security)
- Salt: Auto-generated and included in hash
- One-way function with adaptive cost
- Use Case: User authentication passwords only

### 4. **Plaintext (No Protection)**

**Purpose:** Publicly identifiable information that doesn't require protection.

- Risk: Low security impact
- Use Case: Names, emails (email is still unique constraint)

---

## Data Protection Table

| Field                  | Storage Method         | Reason                                                    | Retrievable | Notes                                                   |
| ---------------------- | ---------------------- | --------------------------------------------------------- | ----------- | ------------------------------------------------------- |
| **Full Name**          | Plaintext              | Public identifiable info, no security risk                | Yes         | Sanitized with htmlspecialchars() to prevent XSS        |
| **Email**              | Plaintext              | Required for login & identification, unique constraint    | Yes         | Validated with FILTER_VALIDATE_EMAIL, unique in DB      |
| **Password**           | Bcrypt Hash            | Authentication requires comparison, bcrypt is most secure | No          | Cost factor 12, admin cannot retrieve original          |
| **Contact Number**     | SHA-256 Hash           | PII, needs verification not retrieval                     | No          | Cannot be displayed to user, only hashed comparison     |
| **Address**            | AES-256-CBC Encryption | PII, user needs to view/edit their address                | Yes         | IV included with encrypted data, decrypted on request   |
| **Birthdate**          | AES-256-CBC Encryption | PII, user needs to view/edit their birthdate              | Yes         | IV included with encrypted data, decrypted on request   |
| **Security Question**  | Plaintext              | Recovery mechanism, user needs to see it                  | Yes         | Used for account deletion verification                  |
| **Security Answer**    | SHA-256 Hash           | Sensitive verification data, one-way comparison           | No          | Cannot be retrieved, only hashed comparison             |
| **Role ID**            | Plaintext              | System metadata for access control                        | Yes         | Integer value (1=Admin, 2=User)                         |
| **Account Status**     | Plaintext              | System metadata (active/inactive/deleted)                 | Yes         | Enum value for soft-delete implementation               |
| **IP Address (Audit)** | Plaintext              | Security audit trail                                      | Yes         | Logged for failed login attempts & session verification |
| **User Agent (Audit)** | Plaintext              | Security audit trail                                      | Yes         | Browser/device info for session hijacking detection     |

---

## Implementation Details

### Password Security

```php
// Hashing
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// Verification
$verified = password_verify($inputPassword, $hash);
```

### Encryption/Decryption

```php
// Encryption
$iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('AES-256-CBC'));
$encrypted = openssl_encrypt($data, 'AES-256-CBC', ENCRYPTION_KEY, 0, $iv);
$result = base64_encode($iv . $encrypted);

// Decryption
$data = base64_decode($encrypted_data);
$iv = substr($data, 0, openssl_cipher_iv_length('AES-256-CBC'));
$encrypted = substr($data, openssl_cipher_iv_length('AES-256-CBC'));
$decrypted = openssl_decrypt($encrypted, 'AES-256-CBC', ENCRYPTION_KEY, 0, $iv);
```

### Hashing Data

```php
// SHA-256 Hash
$hash = hash('sha256', $data);

// Secure Comparison (timing-safe)
$verified = hash_equals($storedHash, hash('sha256', $inputData));
```

---

## Data Lifecycle

### Registration

1. **Input Validation**: Email format, password strength, phone format, birthdate
2. **Sanitization**: All inputs sanitized with htmlspecialchars()
3. **Storage**:
   - Password → Bcrypt Hash
   - Contact Number → SHA-256 Hash
   - Address → AES-256-CBC Encryption
   - Birthdate → AES-256-CBC Encryption
   - Security Answer → SHA-256 Hash
   - Full Name, Email → Plaintext (sanitized)
4. **Audit Log**: Registration event logged with SUCCESS/FAILED status

### Login

1. **Input Validation**: Email and password required
2. **Database Lookup**: Find user by email (plaintext)
3. **Password Verification**: bcrypt comparison (secure)
4. **Rate Limiting**: Max 5 attempts per 5 minutes
5. **Session Creation**: User data stored in $\_SESSION
6. **Audit Log**: LOGIN event with SUCCESS/FAILED status + IP

### Profile View

1. **Authorization**: User can only view own profile
2. **Decryption**: Address and Birthdate decrypted on-demand
3. **Display**: Data properly HTML-escaped
4. **Hash Fields**: Contact number hash NOT displayed to user

### Profile Update

1. **Authorization**: User must provide current password
2. **Password Verification**: Bcrypt comparison
3. **Re-encryption**: Updated encrypted fields re-encrypted with new IV
4. **Audit Log**: UPDATE_PROFILE event logged
5. **Timestamp**: Updated_at timestamp automatically updated

### Account Deletion

1. **Verification**: Both password AND security answer required
2. **Soft Delete**: Account marked as 'deleted', data not removed
3. **Audit Log**: DELETE_ACCOUNT event logged
4. **Data Retention**: All audit logs retained indefinitely

---

## Security Features

### Input Protection

- **Sanitization**: htmlspecialchars() on all user inputs
- **Validation**: Type-specific validation for email, phone, birthdate
- **Prepared Statements**: MySQLi prepared statements prevent SQL injection
- **CSRF Tokens**: All forms include CSRF token validation

### Session Security

- **httponly Cookies**: Prevent JavaScript access to session cookies
- **Secure Cookies**: Set to 0 (set to 1 in production with HTTPS)
- **Strict Mode**: PHP session.use_strict_mode enabled
- **Session Timeout**: 30 minutes (SESSION_TIMEOUT = 1800)
- **IP/User Agent Verification**: Session verified against stored IP and user agent

### Authentication Security

- **Rate Limiting**: 5 login attempts per 5 minutes per email
- **Bcrypt**: Cost factor 12 (computational slow-down)
- **Password Requirements**:
  - Minimum 8 characters
  - At least 1 uppercase letter
  - At least 1 lowercase letter
  - At least 1 number
  - At least 1 special character (@$!%\*?&)

### Access Control

- **RBAC**: Role-Based Access Control with 2 roles (Admin, User)
- **Admin Functions**: Audit log viewing/export restricted to Admin only
- **Page Protection**: includes/check_auth.php on protected pages
- **Unauthorized Access**: Redirect to 403 page with message

### Audit Logging

- **Immutable Logs**: Audit logs stored securely, not user-editable
- **Non-Repudiation**: All critical actions logged with timestamp, IP, User Agent
- **Logged Actions**: REGISTRATION, LOGIN, LOGOUT, UPDATE_PROFILE, DELETE_ACCOUNT, CHANGE_PASSWORD
- **Admin Only**: Only admin users can view/export audit logs
- **Retention**: Logs stored permanently (soft deletes don't affect logs)

---

## Database Security

### Table Structure

```sql
-- Users Table
- password_hash: 255 chars (bcrypt)
- contact_number_hash: 64 chars (SHA-256)
- address_encrypted: LONGTEXT (AES-256-CBC + base64)
- birthdate_encrypted: LONGTEXT (AES-256-CBC + base64)
- security_answer_hash: 64 chars (SHA-256)

-- Audit Logs Table
- Indexed by: user_id, action, status, timestamp, ip_address
- Immutable: No update capability, only insert
- Retention: Permanent (never deleted)
```

### Constraints

- Email: UNIQUE constraint (prevents duplicate registrations)
- Role: Foreign key relationship would be good (future enhancement)
- Status: ENUM field (active, inactive, deleted)

---

## Configuration

### Environment Variables (config/config.php)

```php
// MUST be changed in production!
define('ENCRYPTION_KEY', 'your-secret-encryption-key-change-this');

// Session timeout
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Cipher method
define('CIPHER_METHOD', 'AES-256-CBC');
```

### Production Recommendations

1. **ENCRYPTION_KEY**: Use strong random string, store in environment variables
2. **HTTPS**: Set session.cookie_secure = 1 (requires HTTPS)
3. **Database Backup**: Regular encrypted backups
4. **Access Logs**: Monitor audit logs for suspicious activity
5. **Key Rotation**: Implement key rotation strategy for ENCRYPTION_KEY
6. **Admin Account**: Create admin account through secure initial setup process

---

## Compliance & Best Practices

### OWASP Top 10 Coverage

- ✅ **A01:2021 – Broken Access Control**: RBAC implementation
- ✅ **A02:2021 – Cryptographic Failures**: Encryption & hashing strategy
- ✅ **A03:2021 – Injection**: Prepared statements + input sanitization
- ✅ **A04:2021 – Insecure Design**: Security architecture in place
- ✅ **A05:2021 – Security Misconfiguration**: Secure defaults in config
- ✅ **A07:2021 – Cross-Site Scripting**: CSRF tokens + htmlspecialchars()
- ✅ **A09:2021 – Logging & Monitoring**: Comprehensive audit logs

### Data Privacy

- **Data Minimization**: Only collect necessary information
- **Purpose Limitation**: Data used only for stated purposes
- **Storage Limitation**: Soft deletes preserve data for compliance
- **Integrity & Confidentiality**: Encryption and integrity checks

---

## Testing & Verification

### Encryption Verification

```php
// Test: Can we decrypt what we encrypted?
$original = "123 Main Street";
$encrypted = Security::encrypt($original);
$decrypted = Security::decrypt($encrypted);
assert($original === $decrypted); // PASS
```

### Hash Verification

```php
// Test: Hash verification works?
$answer = "New York";
$hash = Security::hashData($answer);
assert(hash_equals($hash, Security::hashData("New York"))); // PASS
assert(!hash_equals($hash, Security::hashData("Boston"))); // PASS
```

### Password Security

```php
// Test: Bcrypt works?
$pwd = "Test@123";
$hash = Security::hashPassword($pwd);
assert(Security::verifyPassword("Test@123", $hash)); // PASS
assert(!Security::verifyPassword("Wrong@123", $hash)); // PASS
```

---

## Future Enhancements

1. **Multi-Factor Authentication (MFA)**: TOTP or SMS-based
2. **Key Rotation**: Automated encryption key rotation
3. **Data Anonymization**: Option to anonymize old account data
4. **Audit Log Encryption**: Encrypt sensitive audit log details
5. **API Authentication**: JWT tokens for API access
6. **Rate Limiting**: Database-backed rate limiting (currently session-based)
7. **Two-Factor Authentication**: Email/SMS confirmation for sensitive actions
8. **Data Export**: GDPR compliance - user data export capability

---

**Last Updated:** April 30, 2026  
**Version:** 1.0
