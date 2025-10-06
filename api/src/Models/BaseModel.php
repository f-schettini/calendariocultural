<?php

require_once __DIR__ . '/../../config/database-dev.php';

abstract class BaseModel {
    protected $db;
    protected $table;
    
    public function __construct() {
        $database = new DatabaseConnection();
        $this->db = $database->getConnection();
    }
    
    public function findAll($limit = 20, $offset = 0, $orderBy = 'id', $orderDirection = 'DESC') {
        $query = "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$orderDirection} LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function findById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $fields = array_keys($data);
        $placeholders = str_repeat('?,', count($fields) - 1) . '?';
        
        $query = "INSERT INTO {$this->table} (" . implode(',', $fields) . ") VALUES ({$placeholders})";
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute(array_values($data))) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }
    
    public function update($id, $data) {
        $fields = array_keys($data);
        $setClause = implode(' = ?, ', $fields) . ' = ?';
        
        $query = "UPDATE {$this->table} SET {$setClause} WHERE id = ?";
        $stmt = $this->db->prepare($query);
        
        $values = array_values($data);
        $values[] = $id;
        
        return $stmt->execute($values);
    }
    
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    public function count($where = '') {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($where) {
            $query .= " WHERE {$where}";
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        
        return $result['total'];
    }
    
    public function exists($field, $value, $excludeId = null) {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE {$field} = ?";
        $params = [$value];
        
        if ($excludeId) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result['total'] > 0;
    }
    
    protected function buildWhereClause($filters) {
        $conditions = [];
        $params = [];
        
        foreach ($filters as $field => $value) {
            if ($value !== null && $value !== '') {
                $conditions[] = "{$field} = ?";
                $params[] = $value;
            }
        }
        
        return [
            'where' => !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '',
            'params' => $params
        ];
    }
}