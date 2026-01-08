<?php
// Application Configuration
session_start();

// PayPal Configuration
define('PAYPAL_CLIENT_ID', 'AVWoqaZMrniRYhdMSYG1XKM1SL936Pf_GLd5CXW2uK-xuQZ9jyTVPVfc8n1GhMHOuIRVGUy21KxbHadJ');
define('PAYPAL_CURRENCY', 'PHP');

// Site Configuration
define('SITE_NAME', 'CampusWear');
define('SITE_TAGLINE', 'University Merchandise Store');

// Include database
require_once __DIR__ . '/database.php';

// Include ISC database connection (if available)
require_once __DIR__ . '/database_isc.php';
?>
