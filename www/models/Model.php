<?php
class Model {
    protected $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    protected function sanitize($data) {
        foreach ($data as $key => $value) {
            $data[$key] = htmlspecialchars(trim($value));
        }
        return $data;
    }
}