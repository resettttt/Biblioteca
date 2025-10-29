<?php
require_once __DIR__ . '/../core/View.php';

class Controller {
    protected $db;
    protected $view;
    
    public function __construct($db) {
        $this->db = $db;
        $this->view = new View();
    }
    
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
    
    protected function renderView($view, $data = []) {
        $this->view->render($view, $data);
    }
}