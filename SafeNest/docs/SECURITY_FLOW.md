# SafeNest Security Flow Explanation

## A) Authentication Request Flow

1. User submits login/register form.
2. CSRF token is validated.
3. CAPTCHA answer is checked against session challenge.
4. Inputs are sanitized in request objects.
5. Login attempts are rate-limited.
6. On success:
   - Session is regenerated
   - Remember token can be rotated
   - `last_login_at` and `user_activities` are updated
7. On failure:
   - Rate limiter count increments
   - Suspicious/fraud log entry may be created

## B) Protected Route Flow

1. Request enters web middleware stack.
2. HTTPS enforcement runs (if enabled).
3. Security headers are appended to response.
4. Suspicious payload scan runs; malicious input is blocked/logged.
5. Route middleware checks:
   - `auth` / `verified`
   - `not_blocked`
   - `inactivity` timeout
   - `role` / `perm` for admin resources

## C) Session Timeout Flow

1. `InactivityTimeout` reads last activity timestamp from session.
2. If inactivity exceeds configured threshold:
   - User is logged out
   - Session invalidated
   - Token regenerated
3. Otherwise, timestamp is refreshed.

## D) Upload Security Flow

1. Admin uploads image for product.
2. Server validates MIME, extension, size, and dimensions.
3. Invalid uploads are rejected with validation errors.
4. Valid files are written to controlled storage disk.

## E) Security Monitoring Flow

1. Failed logins, suspicious input, and checkout anomalies are logged.
2. Records are stored in `fraud_logs` and `user_activities`.
3. Admin dashboard can consume these logs for incident visibility.

