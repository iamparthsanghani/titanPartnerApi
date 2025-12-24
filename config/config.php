<?php

/**
 * Application Configuration
 * 
 * Loads environment variables and sets application-wide configuration.
 * This file centralizes all configuration management following best practices.
 */

// Load environment variables from .env file
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue; // Skip comments
        }
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Database Configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'titan_group');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');

// Application Configuration
define('APP_NAME', getenv('APP_NAME') ?: 'Titan Group Partners API');
define('APP_VERSION', getenv('APP_VERSION') ?: 'v1');
define('APP_ENV', getenv('APP_ENV') ?: 'production');

// CORS Configuration
define('CORS_ALLOWED_ORIGINS', getenv('CORS_ALLOWED_ORIGINS') ?: '*');
define('CORS_ALLOWED_METHODS', getenv('CORS_ALLOWED_METHODS') ?: 'GET, OPTIONS');
define('CORS_ALLOWED_HEADERS', getenv('CORS_ALLOWED_HEADERS') ?: 'Content-Type, Authorization');

// Pagination Defaults
define('PAGINATION_DEFAULT_PAGE', 1);
define('PAGINATION_DEFAULT_LIMIT', 5);
define('PAGINATION_MAX_LIMIT', 100);
define('PAGINATION_MIN_LIMIT', 1);

// Error Reporting (based on environment)
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

