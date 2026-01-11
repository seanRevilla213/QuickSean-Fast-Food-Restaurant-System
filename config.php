<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'quicksean_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application configuration
define('SITE_NAME', 'QuickSean');
define('CURRENCY', '₱');
define('TAX_RATE', 0.12); // 12% tax
define('DELIVERY_FEE', 50.00);

// Admin settings
define('ADMIN_USERNAME', 'admin');
define('ADMIN_EMAIL', 'admin@quicksean.com');

// Security
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
?>