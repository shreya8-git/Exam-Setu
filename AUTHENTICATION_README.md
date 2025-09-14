# User Authentication System

This document describes the complete user authentication system implemented for the Comprehensive Exam Hub.

## Features Implemented

### 1. User Registration (`register.php`)
- **Form Validation**: Email format, password strength, password confirmation
- **Security**: Password hashing using PHP's `password_hash()` function
- **Database**: Stores user information in the `users` table
- **Features**:
  - Email uniqueness validation
  - Password confirmation
  - Terms of service agreement
  - Verification token generation (for future email verification)

### 2. User Login (`login.php`)
- **Authentication**: Email/password verification
- **Security**: Password verification using `password_verify()`
- **Session Management**: Creates secure user sessions
- **Features**:
  - Redirect to original page after login
  - Error handling for invalid credentials
  - Session data storage (user ID, name, email, role)

### 3. User Logout (`logout.php`)
- **Session Cleanup**: Destroys all session data
- **Cookie Cleanup**: Removes session cookies
- **Redirect**: Returns to home page with success message

### 4. Forgot Password (`forgot-password.php`)
- **Password Reset**: Generates secure reset tokens
- **Security**: Token expiration (1 hour)
- **Features**:
  - Email validation
  - Secure token generation
  - Database storage of reset tokens
  - Generic success message (security best practice)

### 5. User Profile (`profile.php`)
- **Profile Management**: View and edit user information
- **Password Change**: Secure password update functionality
- **Features**:
  - Current password verification
  - New password validation
  - Profile information display
  - Account statistics

### 6. Authentication Middleware (`includes/auth.php`)
- **Protection**: Include this file to protect pages
- **Session Validation**: Verifies user session and database record
- **Auto-redirect**: Redirects to login if not authenticated

## Database Schema

The authentication system uses the existing `users` table with the following structure:

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    is_active BOOLEAN DEFAULT TRUE,
    email_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(255),
    reset_token VARCHAR(255),
    reset_token_expiry DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Session Management

### Session Variables
- `$_SESSION['user_logged_in']`: Boolean indicating login status
- `$_SESSION['user_id']`: User's database ID
- `$_SESSION['user_name']`: User's display name
- `$_SESSION['user_email']`: User's email address
- `$_SESSION['user_role']`: User's role (user/admin)
- `$_SESSION['redirect_after_login']`: URL to redirect after login

### Security Features
- Session start in `config.php`
- Session validation on each protected page
- Secure session destruction on logout
- Cookie cleanup

## Helper Functions

### In `includes/config.php`
- `isUserLoggedIn()`: Check if user is logged in
- `requireUserLogin()`: Redirect to login if not authenticated
- `isAdminLoggedIn()`: Check if admin is logged in
- `redirect()`: Secure redirect function

## Navigation Integration

### Updated Header (`includes/header.php`)
- **Logged In Users**: Dropdown menu with profile and logout options
- **Logged Out Users**: Login and Register links
- **Admin Users**: Separate admin section

### Navigation Features
- User name display in dropdown
- Profile link
- Logout link
- Admin section (separate from user section)

## Security Best Practices

### Password Security
- **Hashing**: Uses PHP's `password_hash()` with default algorithm
- **Verification**: Uses `password_verify()` for secure comparison
- **Strength**: Minimum 6 characters required
- **Confirmation**: Password confirmation on registration and change

### Session Security
- **Validation**: Session validation on each request
- **Cleanup**: Proper session destruction
- **Database Verification**: Verifies user still exists in database

### Input Security
- **Sanitization**: Uses `sanitizeInput()` function
- **Validation**: Email format validation
- **SQL Injection Protection**: Prepared statements
- **XSS Protection**: HTML escaping

### Error Handling
- **Generic Messages**: Don't reveal if email exists
- **Secure Redirects**: Proper redirect handling
- **Session Protection**: Secure session management

## Usage Examples

### Protecting a Page
```php
<?php
require_once 'includes/config.php';
require_once 'includes/auth.php'; // This will redirect if not logged in

// Your protected page content here
?>
```

### Checking Login Status
```php
<?php
if (isUserLoggedIn()) {
    echo "Welcome, " . $_SESSION['user_name'];
} else {
    echo "Please login";
}
?>
```

### Redirect After Login
```php
<?php
if (!isUserLoggedIn()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    redirect('login.php');
}
?>
```

## Test Account

A test account has been created for testing:
- **Email**: test@example.com
- **Password**: password123

## File Structure

```
├── index.php              # Entry point - redirects to login or dashboard
├── login.php              # Main login page with welcome message
├── register.php           # User registration page
├── logout.php             # User logout handler
├── forgot-password.php    # Password reset request
├── dashboard.php          # Main dashboard (protected)
├── profile.php            # User profile management (protected)
├── exams.php              # Browse exams (protected)
├── resources.php          # Study resources (protected)
├── quiz.php               # Practice tests (protected)
├── includes/
│   ├── auth.php           # Authentication middleware
│   ├── config.php         # Configuration and helper functions
│   └── header.php         # Updated navigation header
└── AUTHENTICATION_README.md # This documentation
```

## Future Enhancements

1. **Email Verification**: Implement email verification for new registrations
2. **Password Reset**: Complete password reset functionality with email
3. **Remember Me**: Implement "remember me" functionality
4. **Two-Factor Authentication**: Add 2FA support
5. **Account Lockout**: Implement account lockout after failed attempts
6. **Password History**: Prevent reuse of recent passwords
7. **Activity Logging**: Log user login/logout activities

## New Authentication Flow

### Entry Point
- **Root URL (`/`)**: Automatically redirects to login page if not authenticated
- **Login Page (`/login.php`)**: Main entry point for all users
- **Registration Page (`/register.php`)**: For new user registration

### Protected Pages
- **Dashboard (`/dashboard.php`)**: Main dashboard after login
- **Exams (`/exams.php`)**: Browse government exams
- **Resources (`/resources.php`)**: Study materials and resources
- **Quiz (`/quiz.php`)**: Practice tests and quizzes
- **Profile (`/profile.php`)**: User profile management

### User Experience
1. **First Visit**: User sees login page with welcome message
2. **Registration**: New users can create account
3. **Login**: Users authenticate with email/password
4. **Dashboard**: After login, users see main dashboard
5. **Navigation**: All protected pages require authentication

## Testing

To test the authentication system:

1. **Visit Root**: Go to `/` - should redirect to login page
2. **Registration**: Visit `/register.php` to create a new account
3. **Login**: Visit `/login.php` to login with existing credentials
4. **Dashboard**: After login, you'll be redirected to `/dashboard.php`
5. **Protected Pages**: All main content pages require authentication
6. **Logout**: Use the logout link in the navigation

## Security Notes

- All passwords are hashed using PHP's secure password hashing
- Sessions are properly managed and validated
- SQL injection is prevented using prepared statements
- XSS attacks are prevented through input sanitization
- CSRF protection can be added for forms
- Rate limiting can be implemented for login attempts
