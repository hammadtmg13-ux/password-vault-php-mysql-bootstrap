# SecureVault - Simple Password Vault

A simple password vault built with HTML, CSS, JavaScript, Bootstrap 5, MySQL and PHP. Generate strong passwords, save them by category, and find any login in seconds.

## Features

- Dashboard with vault stats: passwords saved, weak passwords, favourites and categories
- Password generator with length slider (8 to 32 characters) and toggles for uppercase, lowercase, numbers and symbols
- Live strength meter: Weak, Fair, Good or Strong, with a colour coded bar
- Copy any password to the clipboard in one click
- Vault list with search by site or username and filter by category
- Show and hide password values, favourite star, edit and delete with confirmation
- Security tip card and vault health bar on the dashboard
- Works with MySQL through PDO, and falls back to built in sample data when no database is connected

## Demo data

The sample passwords in database.sql are fake demo values only. They are not real passwords. Replace them with your own accounts after setup.

## Setup

1. Import the database:
   `mysql -u root -p securevault_db < database.sql`
2. Open `config.php` and update `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS` to match your MySQL setup.
3. Serve the folder with PHP, for example:
   `php -S localhost:8000`
4. Open `http://localhost:8000/index.php` in your browser.

## Files

- `index.php` - dashboard with stats, recent passwords, security tip and quick generator
- `generate.php` - password generator page with strength meter and save to vault form
- `vault.php` - saved passwords list with search, filter, show/hide, copy, favourite, edit and delete
- `save_password.php` - handles add, edit and favourite toggling
- `delete_password.php` - handles delete with a confirmation step
- `config.php` - PDO MySQL connection with graceful fallback to sample data
- `database.sql` - passwords table schema and 8 sample rows
- `assets/css/style.css` - dark vault theme, deep navy with emerald accent
- `assets/js/script.js` - generator logic, strength meter, copy, show/hide, search/filter, favourites

## Categories

Social, Work, Banking, Shopping, Email, Other.

Built by Hammad Khan.
