<?php

/**
 * Service Controller
 * 
 * Handles HTTP requests for service endpoints.
 * Implements controller pattern for request handling logic.
 */

require_once __DIR__ . '/Response.php';
require_once __DIR__ . '/Validator.php';
require_once __DIR__ . '/ServiceRepository.php';

class ServiceController {
    private ServiceRepository $repository;
    
    /**
     * Constructor - Initialize repository
     */
    public function __construct() {
        $this->repository = new ServiceRepository();
    }
    
    /**
     * Handle GET request for listing services with pagination
     * 
     * @return void
     */
    public function index(): void {
        try {
            // Get and validate pagination parameters
            $page = $_GET['page'] ?? PAGINATION_DEFAULT_PAGE;
            $limit = $_GET['limit'] ?? PAGINATION_DEFAULT_LIMIT;
            
            $pagination = Validator::validatePagination($page, $limit);
            $page = $pagination['page'];
            $limit = $pagination['limit'];
            
            // Calculate offset
            $offset = ($page - 1) * $limit;
            
            // Get data from repository
            $totalRecords = $this->repository->getTotalCount();
            $services = $this->repository->getPaginated($limit, $offset);
            
            // Calculate pagination metadata
            $totalPages = (int) ceil($totalRecords / $limit);
            
            // Prepare response data
            $responseData = [
                'pagination' => [
                    'currentPage' => $page,
                    'limit' => $limit,
                    'totalRecords' => $totalRecords,
                    'totalPages' => $totalPages,
                    'hasNextPage' => $page < $totalPages,
                    'hasPreviousPage' => $page > 1
                ],
                'data' => $services
            ];
            
            Response::success($responseData);
            
        } catch (InvalidArgumentException $e) {
            Response::error($e->getMessage(), 400);
        } catch (PDOException $e) {
            error_log('Database error in ServiceController::index: ' . $e->getMessage());
            Response::error(
                'Failed to retrieve services',
                APP_ENV === 'development' ? 500 : 500
            );
        } catch (Exception $e) {
            error_log('Unexpected error in ServiceController::index: ' . $e->getMessage());
            Response::error('An unexpected error occurred', 500);
        }
    }
}

