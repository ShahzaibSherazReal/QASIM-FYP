# SafeNest Security Documentation

This project uses layered protections based on Laravel built-ins and OWASP-aligned practices.

## 1) Authentication Security

- **Password hashing**: Laravel hashed casts + `Hash::make()` are used for stored credentials.
- **Login rate limiting**: `LoginRequest` uses Laravel RateLimiter (5 attempts window).
- **Remember token hardening**: token is rotated on successful remembered login.
- **Session regeneration**: session ID regenerated at login to reduce fixation risk.

## 2) Input Security

- **SQL injection prevention**: Eloquent ORM + parameterized query builder usage.
- **XSS prevention**: Blade escaped output by default (`{{ }}`), with strict security headers.
- **CSRF protection**: Laravel `ValidateCsrfToken` middleware in `web` group.
- **Input sanitization**:
  - Login/Register requests sanitize critical fields in `prepareForValidation()`.
  - Suspicious payloads (`<script>`, SQLi signatures) are blocked and logged.

## 3) Access Control

- **RBAC middleware**:
  - `role:*` for role checks
  - `perm:*` for permission checks
- **Admin routes** are protected by:
  - `auth`, `verified`, `not_blocked`, `inactivity`, `role:admin`, and `perm:*`
- **AI/JSON endpoints** are protected by auth + CSRF + throttle middleware.

## 4) Security Monitoring

- **Fraud/suspicious logs**:
  - Failed login attempts
  - Suspicious request payloads
  - Fraud signals during checkout
- Stored in `fraud_logs`.
- **Login monitoring**:
  - successful login activity in `user_activities`
  - `last_login_at` tracked on user record

## 5) Bot Protection

- **CAPTCHA (math challenge)** on login and registration forms.
- Challenge answer validated server-side against session-stored expected value.

## 6) Session Security

- **Idle auto logout** via `InactivityTimeout` middleware.
- **Encrypted session data** enabled.
- **Secure cookie + strict same-site** defaults configured.

## 7) Secure File Uploads

- Product image upload validation includes:
  - file must be image
  - MIME/type allowlist: jpg/jpeg/png/webp
  - size limit: 3MB
  - dimension constraints
- Files are stored via Laravel storage API (`public` disk).

## 8) HTTPS / SSL Readiness

- `APP_FORCE_HTTPS` enables HTTPS redirect middleware and forced URL scheme.
- Security headers and secure cookie defaults are HTTPS-friendly.

## OWASP-oriented Controls Summary

- A01 Broken Access Control: RBAC + permission middleware
- A02 Cryptographic Failures: hashed passwords, encrypted sessions
- A03 Injection: Eloquent + suspicious input blocking
- A05 Security Misconfiguration: secure headers + HTTPS force flag
- A07 Identification/Auth Failures: throttling + CAPTCHA + activity logs
- A09 Logging/Monitoring Failures: fraud/activity logs and alert surfaces

