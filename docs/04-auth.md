# 04 - Authentication System

## Features

- **Register:** Email + Password with Google OAuth. Includes a 6-digit email verification step.
- **Login:** Session-based authentication / Google OAuth. Requires verified email.
- **Logout:** Destroy session.
- **Forgot Password / Reset:** Secure token-based flow.
- **Google OAuth:** One-click registration and login via Google Cloud API.

## UI Components
- **Toasts:** Use the global `showToast(message, type)` function for all user feedback. **Inline status messages (errorMsg/statusMsg) are deprecated and have been removed from all auth pages.** Supported types: `success`, `error`, `warning`, `info`. Located in `includes/toast.php`.
- **Validation:** 
    - **Passwords:** Minimum 8 characters required (enforced both client-side and server-side).
    - **Email:** Standard email format validation.
    - **Redirection:** All successful auth flows now redirect to `index.php` (Dashboard).

## Registration & Verification Flow
1. User submits registration form (Name, Email, Password).
2. System generates a 6-digit verification code.
3. System sends verification email via `NotificationService`.
4. User is redirected to `auth/verify.php`.
5. User enters code; system validates and marks user as `is_verified`.
6. User is redirected to the dashboard.

- All passwords MUST be hashed using PHP's native `password_hash()` (bcrypt).
- Passwords MUST be at least 8 characters long.
- Password verification MUST use `password_verify()`.
- **Expiry Checks:** All verification and reset codes use PHP-synchronized timestamps (`date('Y-m-d H:i:s')`) to prevent issues with mismatched MySQL timezones.
- Sessions must be secure (HTTPOnly, secure flags where applicable).

## Forgot Password Flow

1. User submits email address.
2. System generates a secure, randomized token.
3. Save the token and its expiry timestamp in the database.
4. Dispatch reset link via Email (`NotificationService`).
5. User clicks link and inputs new password.
6. Token is immediately invalidated upon successful reset.

## Google OAuth Flow

1. User clicks "Continue with Google".
2. User authenticates via Google's secure consent screen.
3. Google redirects to `api/google_auth.php` with an authorization code.
4. System exchanges code for user information (Email, Name).
5. If the email exists, the user is logged in.
6. If the email does not exist, a new verified account is created automatically.
7. User is redirected to `index.php`.


## Email Template Design
*   **Engine:** PHPMailer.
*   **Aesthetics:** High-fidelity, premium HTML email matching the platform's UI (Dark/Light contrasts, bold monospace-inspired headers).
*   **Structure:** Secure, encapsulated inline styles with clear call-to-action buttons (e.g., `#ccff00` accents) and legal footers.
