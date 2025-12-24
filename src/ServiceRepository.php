<?php

/**
 * Service Repository
 * 
 * Data access layer for services table.
 * Implements repository pattern for better separation of concerns.
 */

require_once __DIR__ . '/../config/database.php';

class ServiceRepository {
    private PDO $db;
    
    /**
     * Constructor - Initialize database connection
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get total count of services
     * 
     * @return int Total number of services
     * @throws PDOException If query fails
     */
    public function getTotalCount(): int {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM services");
            $stmt->execute();
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log('Error getting service count: ' . $e->getMessage());
            throw new PDOException('Failed to retrieve service count', 0, $e);
        }
    }
    
    /**
     * Get paginated list of services
     * 
     * @param int $limit Number of items per page
     * @param int $offset Offset for pagination
     * @return array Array of service records
     * @throws PDOException If query fails
     */
    public function getPaginated(int $limit, int $offset): array {
        try {
            $stmt = $this->db->prepare(
                "SELECT id, service, description 
                 FROM services 
                 ORDER BY id ASC 
                 LIMIT :limit OFFSET :offset"
            );
            
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error fetching services: ' . $e->getMessage());
            throw new PDOException('Failed to retrieve services', 0, $e);
        }
    }
}

