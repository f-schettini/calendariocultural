<?php

class BaseModel {
    protected $db;
    protected $table;
    
    public function __construct() {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getAll($limit = null, $offset = 0) {
        $orderBy = in_array($this->table, ['paises', 'provincias', 'ciudades']) ? 'nombre' : 'id DESC';
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy}";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$limit, $offset]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function count($search = '') {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $params = [];
        
        if ($search) {
            $columns = $this->getSearchableColumns();
            $conditions = array_map(function($col) { return "$col LIKE ?"; }, $columns);
            $sql .= " WHERE " . implode(' OR ', $conditions);
            $params = array_fill(0, count($columns), "%$search%");
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
    
    public function search($search, $limit = 20, $offset = 0) {
        $columns = $this->getSearchableColumns();
        $conditions = array_map(function($col) { return "$col LIKE ?"; }, $columns);
        $orderBy = in_array($this->table, ['paises', 'provincias', 'ciudades']) ? 'nombre' : 'id DESC';
        
        $sql = "SELECT * FROM {$this->table} WHERE " . implode(' OR ', $conditions) . " ORDER BY {$orderBy} LIMIT ? OFFSET ?";
        $params = array_merge(array_fill(0, count($columns), "%$search%"), [$limit, $offset]);
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    protected function getSearchableColumns() {
        return ['nombre'];
    }
    
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        // Only add timestamp fields if they exist in the table
        if ($this->hasColumn('fecha_creacion')) {
            $data['fecha_creacion'] = date('Y-m-d H:i:s');
        }
        if ($this->hasColumn('fecha_actualizacion')) {
            $data['fecha_actualizacion'] = date('Y-m-d H:i:s');
        }
        
        // Filter only existing columns
        $data = $this->filterExistingColumns($data);
        
        $fields = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute(array_values($data))) {
            autoClearCache('create');
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        // Only add timestamp field if it exists in the table
        if ($this->hasColumn('fecha_actualizacion')) {
            $data['fecha_actualizacion'] = date('Y-m-d H:i:s');
        }
        
        // Filter only existing columns
        $data = $this->filterExistingColumns($data);
        
        // Check if we have data to update
        if (empty($data)) {
            throw new Exception('No valid fields to update');
        }
        
        $fields = array_keys($data);
        $setParts = [];
        foreach ($fields as $field) {
            $setParts[] = "$field = ?";
        }
        $set = implode(', ', $setParts);
        $sql = "UPDATE {$this->table} SET $set WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([...array_values($data), $id]);
        if ($result) {
            autoClearCache('update');
        }
        return $result;
    }
    
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([$id]);
        if ($result) {
            autoClearCache('delete');
        }
        return $result;
    }
    
    public function hasColumn($columnName) {
        try {
            $sql = "SHOW COLUMNS FROM {$this->table} LIKE ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$columnName]);
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    protected function filterExistingColumns($data) {
        $filtered = [];
        foreach ($data as $column => $value) {
            if ($this->hasColumn($column)) {
                $filtered[$column] = $value;
            }
        }
        return $filtered;
    }
}