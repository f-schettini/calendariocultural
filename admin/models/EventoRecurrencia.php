<?php

class EventoRecurrencia extends BaseModel {
    protected $table = 'eventos_recurrencia';
    
    public function getAll($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        $stmt = $this->db->prepare("
            SELECT er.*, e.titulo as evento_titulo 
            FROM {$this->table} er
            LEFT JOIN eventos e ON er.evento_id = e.id
            ORDER BY er.fecha_creacion DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT er.*, e.titulo as evento_titulo 
            FROM {$this->table} er
            LEFT JOIN eventos e ON er.evento_id = e.id
            WHERE er.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (evento_id, tipo_recurrencia, dias_semana, dia_mes, fecha_fin_recurrencia, horario_especifico, usuario_modifica) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['evento_id'],
            $data['tipo_recurrencia'],
            $data['dias_semana'] ?? null,
            $data['dia_mes'] ?? null,
            $data['fecha_fin_recurrencia'] ?? null,
            $data['horario_especifico'] ?? null,
            $_SESSION['user_id'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET evento_id = ?, tipo_recurrencia = ?, dias_semana = ?, dia_mes = ?, fecha_fin_recurrencia = ?, horario_especifico = ?, usuario_modifica = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['evento_id'],
            $data['tipo_recurrencia'],
            $data['dias_semana'] ?? null,
            $data['dia_mes'] ?? null,
            $data['fecha_fin_recurrencia'] ?? null,
            $data['horario_especifico'] ?? null,
            $_SESSION['user_id'] ?? null,
            $id
        ]);
    }
}