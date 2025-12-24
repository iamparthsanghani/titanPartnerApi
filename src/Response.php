<?php

/**
 * HTTP Response Handler
 * 
 * Standardized response formatting with proper HTTP status codes
 * and consistent JSON structure across all API endpoints.
 */

class Response {
    /**
     * Send successful JSON response
     * 
     * @param mixed $data Response data
     * @param int $statusCode HTTP status code (default: 200)
     * @param string|null $message Optional message
     * @return void
     */
    public static function success($data, int $statusCode = 200, ?string $message = null): void {
        http_response_code($statusCode);
        self::setHeaders();
        
        $response = [
            'success' => true,
            'api' => APP_NAME,
            'version' => APP_VERSION,
            'timestamp' => date('c'), // ISO 8601 format
        ];
        
        if ($message !== null) {
            $response['message'] = $message;
        }
        
        if (is_array($data) && array_key_exists('data', $data)) {
            $response = array_merge($response, $data);
        } else {
            $response['data'] = $data;
        }
        
        echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Send error JSON response
     * 
     * @param string $message Error message
     * @param int $statusCode HTTP status code (default: 400)
     * @param mixed|null $errors Optional detailed error information
     * @return void
     */
    public static function error(string $message, int $statusCode = 400, $errors = null): void {
        http_response_code($statusCode);
        self::setHeaders();
        
        $response = [
            'success' => false,
            'api' => APP_NAME,
            'version' => APP_VERSION,
            'timestamp' => date('c'),
            'message' => $message
        ];
        
        if ($errors !== null) {
            $response['errors'] = $errors;
        }
        
        echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Set HTTP headers (CORS, Content-Type, Security)
     * 
     * @return void
     */
    private static function setHeaders(): void {
        // CORS headers
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
        
        if (CORS_ALLOWED_ORIGINS === '*') {
            header('Access-Control-Allow-Origin: *');
        } else {
            $allowedOrigins = explode(',', CORS_ALLOWED_ORIGINS);
            if (in_array($origin, $allowedOrigins)) {
                header("Access-Control-Allow-Origin: $origin");
            }
        }
        
        header('Access-Control-Allow-Methods: ' . CORS_ALLOWED_METHODS);
        header('Access-Control-Allow-Headers: ' . CORS_ALLOWED_HEADERS);
        header('Access-Control-Max-Age: 86400'); // 24 hours
        
        // Handle preflight OPTIONS request
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
        
        // Content type
        header('Content-Type: application/json; charset=utf-8');
        
        // Security headers
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        
        // Prevent caching of sensitive data
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
    }
}

