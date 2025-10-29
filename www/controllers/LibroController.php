<?php
require_once 'Controller.php';
require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../models/Autor.php';

class LibroController extends Controller {
    private $libroModel;
    private $autorModel;
    
    public function __construct($db) {
        parent::__construct($db);
        $this->libroModel = new Libro($db);
        $this->autorModel = new Autor($db);
    }
    
    public function index() {
        $libros = $this->libroModel->getAll();
        $this->renderView('libros/index', ['libros' => $libros]);
    }
    
    public function create() {
        $autores = $this->autorModel->getAll();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->libroModel->create($_POST);
                $this->redirect('/index.php?controller=libro&action=index');
            } catch (Exception $e) {
                $this->renderView('libros/form', [
                    'libro' => $_POST,
                    'autores' => $autores,
                    'error' => $e->getMessage()
                ]);
            }
        } else {
            $this->renderView('libros/form', [
                'libro' => [],
                'autores' => $autores
            ]);
        }
    }
    
    public function edit($id) {
        $libro = $this->libroModel->getById($id);
        $autores = $this->autorModel->getAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->libroModel->update($id, $_POST);
                $this->redirect('/index.php?controller=libro&action=index');
            } catch (Exception $e) {
                $this->renderView('libros/form', [
                    'libro' => $_POST,
                    'autores' => $autores,
                    'error' => $e->getMessage()
                ]);
            }
        } else {
            $this->renderView('libros/form', [
                'libro' => $libro,
                'autores' => $autores
            ]);
        }
    }
    
    public function delete($id) {
        try {
            $this->libroModel->delete($id);
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        $this->redirect('/index.php?controller=libro&action=index');
    }
}