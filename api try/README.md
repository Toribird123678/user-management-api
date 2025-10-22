# User Management System

A comprehensive user management system built with PHP, Bootstrap 5, CoreJS, and the Fetch API. This system provides user authentication, registration, and administrative user management features.

## Features

- **User Authentication**: Secure login and logout functionality
- **User Registration**: New user account creation with validation
- **Admin Panel**: User management interface for administrators
- **Form Validation**: Client-side and server-side validation with SweetAlert notifications
- **Responsive Design**: Bootstrap 5 responsive interface
- **Search Functionality**: Search users in the admin panel
- **Real-time Validation**: Username availability checking and password confirmation

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- XAMPP/WAMP/LAMP server
- Web browser with JavaScript enabled

## Installation

### 1. Database Setup

1. Start your XAMPP server (Apache and MySQL)
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the `database.sql` file to create the database and tables
4. The system will create a default admin user:
   - Username: `admin`
   - Password: `admin123`

### 2. File Setup

1. Copy all files to your web server directory (e.g., `C:\xampp\htdocs\api try\`)
2. Ensure the `config.php` file has the correct database credentials
3. Make sure the `includes/` directory is accessible

### 3. Configuration

Edit `config.php` if needed to match your database settings:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'user_management');
define('DB_USER', 'root');
define('DB_PASS', '');
```

## File Structure

```
├── api.php                 # API endpoint for handling requests
├── config.php              # Database configuration and helper functions
├── database.sql            # Database schema and initial data
├── index.php               # Dashboard (authenticated users only)
├── login.php               # User login page
├── logout.php              # Logout handler
├── register.php            # User registration page
├── all_users.php           # Admin user management page
├── includes/
│   ├── header.php          # Common header with Bootstrap and assets
│   └── footer.php          # Common footer with JavaScript functions
└── README.md               # This file
```

## Usage

### For Regular Users

1. **Registration**: Visit `register.php` to create a new account
2. **Login**: Use `login.php` to authenticate
3. **Dashboard**: Access `index.php` after login to see the welcome message

### For Administrators

1. **Login**: Use the default admin credentials or any account with admin privileges
2. **User Management**: Access `all_users.php` to:
   - View all registered users
   - Search users by name or username
   - Add new users
   - View user details

## API Endpoints

The `api.php` file handles the following actions:

- `login` - User authentication
- `register` - User registration
- `get_users` - Retrieve all users (admin only)
- `add_user` - Add new user (admin only)
- `check_username` - Check username availability

## Validation Features

The system includes comprehensive validation:

- **Required Fields**: All form fields are validated for completeness
- **Password Strength**: Minimum 8 characters required
- **Password Confirmation**: Passwords must match
- **Username Uniqueness**: Real-time username availability checking
- **SweetAlert Notifications**: User-friendly error and success messages

## Security Features

- Password hashing using PHP's `password_hash()` function
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- Session management for authentication
- Role-based access control (admin vs regular users)

## Default Admin Account

- **Username**: admin
- **Password**: admin123
- **Role**: Administrator

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Troubleshooting

### Common Issues

1. **Database Connection Error**: Check your database credentials in `config.php`
2. **Session Issues**: Ensure PHP sessions are enabled
3. **JavaScript Errors**: Check browser console for any JavaScript errors
4. **Permission Issues**: Ensure web server has read/write permissions

### Error Messages

- "Connection failed": Database connection issue
- "Access denied": Insufficient permissions
- "Username already exists": Username is taken
- "Password must be at least 8 characters": Password too short

## Development

To extend this system:

1. Add new API endpoints in `api.php`
2. Create new pages following the existing structure
3. Use the included JavaScript functions for API calls
4. Follow the existing validation patterns

## License

This project is open source and available under the MIT License.
