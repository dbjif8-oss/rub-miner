# RUB Mining Platform

A simple RUB mining platform with double functionality, Payeer integration, and user/admin panels with banner monetization.

## Features

- User registration and login
- RUB mining functionality (0.50 RUB per click with 1-minute cooldown)
- Double game (1.9x multiplier)
- Payeer integration for withdrawals
- Admin panel for managing banners and users
- Transaction tracking
- Banner monetization system

## Installation

1. Create a MySQL database and import the table structure from the `config.php` file.
2. Update the database credentials in `config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'rub_miner');
   ```
3. Upload all files to your web server.
4. Access the platform through your web browser.

## Default Admin Account

- Username: `admin`
- Password: `admin123`

## How to Use

### For Users

1. Register an account or login if you already have one.
2. Click the "Mine RUB" button to earn 0.50 RUB per click (with a 1-minute cooldown).
3. Use the Double Game to multiply your balance (1.9x chance).
4. Withdraw your earnings to your Payeer account when you have at least 1.00 RUB.

### For Administrators

1. Login to the admin panel using the admin credentials.
2. Add, edit, or delete banners for monetization.
3. View all transactions and user data.
4. Monitor platform activity.

## File Structure

- `index.php` - Main dashboard for users
- `login.php` - User login page
- `register.php` - User registration page
- `admin.php` - Admin panel
- `admin_login.php` - Admin login page
- `config.php` - Database configuration and site settings
- `functions.php` - All core functions
- `header.php` / `footer.php` - Standard site templates
- `admin_header.php` / `admin_footer.php` - Admin panel templates
- `edit_banner.php` - Banner editing functionality
- `transactions.php` - Transaction management
- `users.php` - User management
- `logout.php` - User logout functionality

## Notes

- The platform uses a simple MySQL database for data storage.
- Passwords are hashed using PHP's password_hash() function for security.
- Payeer account validation is basic (starts with 'P' followed by 7 digits).
- In a production environment, additional security measures should be implemented.

## License

This project is for educational purposes only.
