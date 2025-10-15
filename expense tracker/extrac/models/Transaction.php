<?php
require_once __DIR__ . '/../includes/Database.php';

class Transaction {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll($filters = []) {
        $sql = "SELECT t.*, c.name as category_name, c.type as category_type 
                FROM transactions t 
                JOIN categories c ON t.category_id = c.id 
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['type'])) {
            $sql .= " AND t.type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['category_id'])) {
            $sql .= " AND t.category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['month'])) {
            $sql .= " AND DATE_FORMAT(t.date, '%Y-%m') = ?";
            $params[] = $filters['month'];
        }
        
        $sql .= " ORDER BY t.date DESC, t.created_at DESC";
        
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT ?";
            $params[] = (int)$filters['limit'];
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getById($id) {
        $sql = "SELECT t.*, c.name as category_name, c.type as category_type 
                FROM transactions t 
                JOIN categories c ON t.category_id = c.id 
                WHERE t.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    public function create($data) {
        return $this->db->insert('transactions', [
            'type' => $data['type'],
            'category_id' => $data['category_id'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?? null,
            'date' => $data['date']
        ]);
    }
    
    public function update($id, $data) {
        return $this->db->update('transactions', [
            'type' => $data['type'],
            'category_id' => $data['category_id'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?? null,
            'date' => $data['date']
        ], 'id = ?', [$id]);
    }
    
    public function delete($id) {
        return $this->db->delete('transactions', 'id = ?', [$id]);
    }
    
    public function getSummary($filters = []) {
        $sql = "SELECT 
                    SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE 0 END) as total_income,
                    SUM(CASE WHEN t.type = 'expense' THEN t.amount ELSE 0 END) as total_expense,
                    (SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE 0 END) - 
                     SUM(CASE WHEN t.type = 'expense' THEN t.amount ELSE 0 END)) as balance
                FROM transactions t
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['month'])) {
            $sql .= " AND DATE_FORMAT(t.date, '%Y-%m') = ?";
            $params[] = $filters['month'];
        }
        
        return $this->db->fetchOne($sql, $params);
    }
    
    public function getCategorySummary($type = null, $month = null) {
        $sql = "SELECT 
                    c.id as category_id,
                    c.name as category_name,
                    SUM(t.amount) as total_amount,
                    COUNT(t.id) as transaction_count
                FROM categories c
                LEFT JOIN transactions t ON c.id = t.category_id";
        
        $where = [];
        $params = [];
        
        if ($type) {
            $where[] = "c.type = ?";
            $params[] = $type;
        }
        
        if ($month) {
            $where[] = "DATE_FORMAT(t.date, '%Y-%m') = ?";
            $params[] = $month;
        }
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $sql .= " GROUP BY c.id, c.name";
        
        return $this->db->fetchAll($sql, $params);
    }
}
?>
