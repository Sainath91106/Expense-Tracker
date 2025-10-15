<?php
require_once __DIR__ . '/../includes/Database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll($type = null) {
        $sql = "SELECT * FROM categories";
        $params = [];
        
        if ($type) {
            $sql .= " WHERE type = ?";
            $params[] = $type;
        }
        
        $sql .= " ORDER BY type, name";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    public function create($type, $name) {
        return $this->db->insert('categories', [
            'type' => $type,
            'name' => $name
        ]);
    }
    
    public function update($id, $name) {
        return $this->db->update('categories', 
            ['name' => $name],
            'id = ?', 
            [$id]
        );
    }
    
    public function delete($id) {
        // First check if the category is used in any transactions
        $sql = "SELECT COUNT(*) as count FROM transactions WHERE category_id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        
        if ($result && $result['count'] > 0) {
            throw new Exception('Cannot delete category: it is being used in transactions');
        }
        
        return $this->db->delete('categories', 'id = ?', [$id]);
    }
    
    public function getCategoriesByType($grouped = true) {
        $categories = $this->getAll();
        
        if (!$grouped) {
            return $categories;
        }
        
        $grouped = [
            'income' => [],
            'expense' => []
        ];
        
        foreach ($categories as $category) {
            $grouped[$category['type']][$category['id']] = $category['name'];
        }
        
        return $grouped;
    }
    
    public function getCategoryId($type, $name) {
        $sql = "SELECT id FROM categories WHERE type = ? AND name = ?";
        $result = $this->db->fetchOne($sql, [$type, $name]);
        
        if ($result) {
            return $result['id'];
        }
        
        // If category doesn't exist, create it
        return $this->create($type, $name);
    }
}
?>
