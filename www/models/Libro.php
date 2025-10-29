<?php
require_once 'Model.php';

class Libro extends Model {
    public function getAll() {
        $stmt = $this->db->query("
            SELECT l.*, a.nombre as autor_nombre 
            FROM libros l 
            JOIN autores a ON l.autor_id = a.id
            ORDER BY l.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM libros WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($data) {
        $data = $this->sanitize($data);
        $stmt = $this->db->prepare("
            INSERT INTO libros (titulo, autor_id, anio_publicacion, genero, isbn)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['titulo'],
            $data['autor_id'],
            $data['anio_publicacion'],
            $data['genero'],
            $data['isbn']
        ]);
    }
    
    public function update($id, $data) {
        $data = $this->sanitize($data);
        $stmt = $this->db->prepare("
            UPDATE libros 
            SET titulo = ?, autor_id = ?, anio_publicacion = ?, genero = ?, isbn = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['titulo'],
            $data['autor_id'],
            $data['anio_publicacion'],
            $data['genero'],
            $data['isbn'],
            $id
        ]);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM libros WHERE id = ?");
        return $stmt->execute([$id]);
    }
}