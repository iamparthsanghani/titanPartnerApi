<?php

/**
 * Services API Endpoint
 * 
 * Main entry point for services API.
 * Handles routing and delegates to appropriate controller.
 */

// Load configuration first
require_once __DIR__ . '/config/config.php';

// Load dependencies
require_once __DIR__ . '/src/ServiceController.php';

// Route request
try {
    $controller = new ServiceController();
    
    // Only allow GET requests
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $controller->index();
    } else {
        Response::error('Method not allowed', 405);
    }
    
} catch (Exception $e) {
    error_log('Fatal error in items.php: ' . $e->getMessage());
    Response::error('Internal server error', 500);
}
