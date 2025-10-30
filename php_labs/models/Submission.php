<?php
class Submission {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function create($pet_id, $customer_name, $phone, $message) {
        $stmt = $this->pdo->prepare("INSERT INTO submissions (pet_id, customer_name, phone, message) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$pet_id ?: null, $customer_name, $phone, $message]);
    }
    
    public function getAll() {
        // ПРОСТОЙ ЗАПРОС БЕЗ LIMIT
        $sql = "SELECT s.*, p.name as pet_name FROM submissions s 
                LEFT JOIN pets p ON s.pet_id = p.id 
                ORDER BY s.submission_date DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE submissions SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
}
?>
