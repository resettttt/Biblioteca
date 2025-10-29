<?php
class View {
    public function render($view, $data = []) {
        // Extraer datos para que estén disponibles en la vista
        extract($data);
        
        // Incluir el layout
        require_once __DIR__ . '/../views/layouts/header.php';
        
        // Incluir la vista específica
        require_once __DIR__ . "/../views/$view.php";
        
        // Incluir el footer
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}