# Quick Setup Guide

## 🚀 Getting Started in 5 Minutes

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** services

### Step 2: Setup Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click "Import" tab
3. Choose the `database.sql` file from this project
4. Click "Go" to import

### Step 3: Test Installation
1. Visit: http://localhost/api%20try/install.php
2. Verify all checks pass (green checkmarks)
3. Delete `install.php` file after successful setup

### Step 4: Login
1. Visit: http://localhost/api%20try/login.php
2. Use default admin credentials:
   - **Username**: `admin`
   - **Password**: `admin123`

## 🎯 What You Can Do

### As Admin:
- ✅ View all users in `all_users.php`
- ✅ Add new users via modal
- ✅ Search users by name/username
- ✅ Manage user accounts

### As Regular User:
- ✅ Register new account in `register.php`
- ✅ Login to dashboard
- ✅ View personalized welcome message

## 🔧 Features Included

- **Form Validation**: Real-time validation with SweetAlert notifications
- **Password Security**: Minimum 8 characters, confirmation matching
- **Username Checking**: Real-time availability checking
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Admin Panel**: Full user management interface
- **Search Functionality**: Find users quickly
- **Session Management**: Secure login/logout

## 🛠️ Troubleshooting

**Database Connection Error?**
- Check if MySQL is running in XAMPP
- Verify database credentials in `config.php`

**Can't Access Pages?**
- Make sure Apache is running
- Check file permissions
- Clear browser cache

**JavaScript Not Working?**
- Check browser console for errors
- Ensure JavaScript is enabled
- Try a different browser

## 📁 File Structure
```
├── api.php          # API endpoints
├── config.php       # Database config
├── database.sql     # Database schema
├── index.php        # Dashboard
├── login.php        # Login page
├── register.php     # Registration
├── all_users.php    # Admin panel
├── includes/        # Shared components
└── assets/          # CSS and assets
```

## 🎨 Customization

- Edit `assets/css/custom.css` for styling
- Modify `config.php` for database settings
- Update `includes/header.php` for global changes

## 🔒 Security Notes

- Change default admin password after setup
- Keep `config.php` secure
- Delete `install.php` after setup
- Use HTTPS in production

---

**Need Help?** Check the full `README.md` for detailed documentation.
