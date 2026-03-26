<?php
// ============================================================
//  EcoAlert Africa — Configuration Template
//  Copy this file to config.php and fill in your credentials.
//  NEVER commit config.php to GitHub.
// ============================================================

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecoalert');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');

// API Keys
define('AQICN_API_KEY',  'your_aqicn_api_key_here');
define('OWM_API_KEY',    'your_openweathermap_api_key_here');

// App
define('APP_NAME', 'EcoAlert Africa');
define('APP_URL',  'https://ecoalert.africa');
define('APP_ENV',  'production'); // 'development' | 'production'

// Session
define('SESSION_LIFETIME', 86400); // 24 hours in seconds
