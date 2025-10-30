<?php
class Pet {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function getAll($filter = 'all', $search = '', $sort = 'recent') {
        if (!$this->pdo) {
            error_log("Database connection is not available");
            return [];
        }
        
        $sql = "SELECT * FROM pets WHERE is_active = TRUE";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($filter !== 'all') {
            $sql .= " AND type = ?";
            $params[] = $filter;
        }
        
        switch ($sort) {
            case 'age_asc': $sql .= " ORDER BY age ASC"; break;
            case 'age_desc': $sql .= " ORDER BY age DESC"; break;
            default: $sql .= " ORDER BY added_date DESC"; break;
        }
        
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetchAll();
            error_log("Found " . count($result) . " pets in database");
            return $result;
        } catch (Exception $e) {
            error_log("Error fetching pets: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById($id) {
        if (!$this->pdo) return null;
        
        $stmt = $this->pdo->prepare("SELECT * FROM pets WHERE id = ? AND is_active = TRUE");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getCount($filter = 'all', $search = '') {
        if (!$this->pdo) return 0;
        
        $sql = "SELECT COUNT(*) FROM pets WHERE is_active = TRUE";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($filter !== 'all') {
            $sql .= " AND type = ?";
            $params[] = $filter;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }
    
    public function create($name, $type, $age, $description, $image_url = null) {
        if (!$this->pdo) return false;
        
        $stmt = $this->pdo->prepare("INSERT INTO pets (name, type, age, description, image_url) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$name, $type, $age, $description, $image_url]);
    }
    
    public function update($id, $name, $type, $age, $description, $image_url = null) {
        if (!$this->pdo) return false;
        
        $stmt = $this->pdo->prepare("UPDATE pets SET name = ?, type = ?, age = ?, description = ?, image_url = ? WHERE id = ?");
        return $stmt->execute([$name, $type, $age, $description, $image_url, $id]);
    }
    
    public function delete($id) {
        if (!$this->pdo) return false;
        
        $stmt = $this->pdo->prepare("UPDATE pets SET is_active = FALSE WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
