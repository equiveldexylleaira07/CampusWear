# CampusWear - University Merchandise E-Commerce Website

A modern, modular e-commerce platform for university merchandise with full CRUD functionality, PayPal integration, AI chat assistant, and email authentication.

## Features

- **Merchandise Management**: Browse merchandise from all university organizations
- **Organization Categories**: 
  - Academic Organizations (9 orgs, 2 items each)
  - Non-Academic Organizations (11 orgs, 2 items each)
  - ISC Organization (5 items maximum)
- **User Authentication**: Email-based login system
- **Shopping Cart & Checkout**: PayPal payment integration
- **AI Chat Assistant**: Interactive chat for merchandise queries
- **Admin Panel**: Full CRUD operations for merchandise management
- **Favorites System**: Save favorite items
- **Purchase History**: Track all purchases
- **Responsive Design**: Bootstrap 5 with modern UI

## Installation

### 1. Database Setup

1. Open phpMyAdmin or MySQL command line
2. Import the database schema:
   ```sql
   source database_schema.sql
   ```
3. Import the merchandise data:
   ```sql
   source database_merchandise_data.sql
   ```

### 2. Configuration

Edit `config/database.php` with your database credentials:
```php
$host = "localhost:3308";  // Your MySQL host
$user = "root";             // Your MySQL username
$pass = "";                 // Your MySQL password
$dbname = "campuswear_db"; // Database name
```

### 3. PayPal Configuration

Update `config/config.php` with your PayPal Client ID:
```php
define('PAYPAL_CLIENT_ID', 'YOUR_PAYPAL_CLIENT_ID');
```

### 4. Create Admin User

Run this SQL to create an admin user:
```sql
INSERT INTO users (username, email, password, role) 
VALUES ('admin', 'admin@campuswear.com', '$2y$10$YourHashedPassword', 'admin');
```

Or register normally and update the role:
```sql
UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
```

## File Structure

```
PlugIN/
├── config/
│   ├── config.php          # Application configuration
│   └── database.php         # Database connection
├── includes/
│   ├── header.php          # HTML header
│   ├── navbar.php          # Navigation bar
│   └── footer.php          # Footer and scripts
├── api/
│   ├── merchandise.php     # Merchandise CRUD API
│   ├── favorites.php       # Favorites API
│   └── purchases.php       # Purchase API
├── assets/
│   ├── css/
│   │   └── style.css       # Custom styles
│   └── js/
│       └── main.js         # Main JavaScript
├── index.php               # Main homepage
├── auth.php                # Authentication page
├── admin.php               # Admin panel
├── logout.php              # Logout handler
├── database_schema.sql     # Database schema
└── database_merchandise_data.sql  # Sample merchandise data
```

## Organizations

### Academic Organizations (2 items each)
- AFBA
- COMSOC
- ITECH
- JPIIE
- OECES
- PSYCHSOC
- SEES
- PSTO
- YSFPA

### Non-Academic Organizations (2 items each)
- CSC
- SDSS
- Arise and Shine
- BHB
- Indak Batangan
- DAS
- Kataga
- Mozart's Guild
- Teatro Batangan
- The Searcher
- YSLM

### ISC Organization (5 items)
- ISC

## Usage

### For Users
1. Register/Login at `auth.php`
2. Browse merchandise on homepage
3. Filter by organization type
4. Add items to favorites
5. Purchase items with PayPal
6. View purchase history
7. Chat with AI assistant

### For Admins
1. Login with admin account
2. Access Admin Panel from navigation
3. Add/Edit/Delete merchandise
4. Manage stock and pricing

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: Bootstrap 5, JavaScript
- **Payment**: PayPal SDK
- **Icons**: Font Awesome 6

## Security Notes

- All user inputs are sanitized using `real_escape_string()`
- Passwords are hashed using `password_hash()`
- Admin routes are protected
- SQL injection prevention with prepared statements
- XSS prevention with `htmlspecialchars()`

## Support

For issues or questions, please check the code comments or contact the development team.

## License

This project is for educational purposes.
