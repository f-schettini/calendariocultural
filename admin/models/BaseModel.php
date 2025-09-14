<?php

class BaseModel {
    protected $db;
    protected $table;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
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
        $data['fecha_creacion'] = date('Y-m-d H:i:s');
        $data['fecha_modificacion'] = date('Y-m-d H:i:s');
        
        $fields = array_keys($data);
        $placeholders = ':' . implode(', :', $fields);
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute($data)) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function update($id, $data) {
        $data['fecha_modificacion'] = date('Y-m-d H:i:s');
        
        $fields = array_keys($data);
        $set = implode(' = ?, ', $fields) . ' = ?';
        $sql = "UPDATE {$this->table} SET $set WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([...array_values($data), $id]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    

}