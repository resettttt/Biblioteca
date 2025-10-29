<?php
require_once 'Model.php';

class Autor extends Model {
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM autores ORDER BY nombre");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM autores WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($data) {
        $data = $this->sanitize($data);
        $stmt = $this->db->prepare("
            INSERT INTO autores (nombre, biografia, fecha_nacimiento)
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['biografia'],
            $data['fecha_nacimiento']
        ]);
    }
    
    public function update($id, $data) {
        $data = $this->sanitize($data);
        $stmt = $this->db->prepare("
            UPDATE autores 
            SET nombre = ?, biografia = ?, fecha_nacimiento = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['biografia'],
            $data['fecha_nacimiento'],
            $id
        ]);
    }
    
    public function delete($id) {
        // Primero verificar si tiene libros asociados
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM libros WHERE autor_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("No se puede eliminar el autor porque tiene libros asociados.");
        }
        
        $stmt = $this->db->prepare("DELETE FROM autores WHERE id = ?");
        return $stmt->execute([$id]);
    }
}