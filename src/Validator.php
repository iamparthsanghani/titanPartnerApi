<?php

/**
 * Input Validator
 * 
 * Validates and sanitizes user input to prevent injection attacks
 * and ensure data integrity.
 */

class Validator {
    /**
     * Validate and sanitize pagination parameters
     * 
     * @param mixed $page Page number
     * @param mixed $limit Items per page
     * @return array ['page' => int, 'limit' => int]
     * @throws InvalidArgumentException If validation fails
     */
    public static function validatePagination($page, $limit): array {
        // Validate page
        $page = filter_var($page, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 1,
                'default' => PAGINATION_DEFAULT_PAGE
            ]
        ]);
        
        if ($page === false || $page < 1) {
            throw new InvalidArgumentException('Page must be a positive integer');
        }
        
        // Validate limit
        $limit = filter_var($limit, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => PAGINATION_MIN_LIMIT,
                'max_range' => PAGINATION_MAX_LIMIT,
                'default' => PAGINATION_DEFAULT_LIMIT
            ]
        ]);
        
        if ($limit === false || $limit < PAGINATION_MIN_LIMIT) {
            throw new InvalidArgumentException(
                sprintf('Limit must be between %d and %d', PAGINATION_MIN_LIMIT, PAGINATION_MAX_LIMIT)
            );
        }
        
        return [
            'page' => $page,
            'limit' => $limit
        ];
    }
    
    /**
     * Validate integer ID
     * 
     * @param mixed $id ID to validate
     * @return int Validated ID
     * @throws InvalidArgumentException If validation fails
     */
    public static function validateId($id): int {
        $id = filter_var($id, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);
        
        if ($id === false) {
            throw new InvalidArgumentException('ID must be a positive integer');
        }
        
        return $id;
    }
    
    /**
     * Sanitize string input
     * 
     * @param string $input Input string
     * @return string Sanitized string
     */
    public static function sanitizeString(string $input): string {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
}

