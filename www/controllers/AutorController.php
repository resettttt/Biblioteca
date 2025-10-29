<?php
require_once 'Controller.php';
require_once __DIR__ . '/../models/Autor.php';

class AutorController extends Controller {
    private $autorModel;
    
    public function __construct($db) {
        parent::__construct($db);
        $this->autorModel = new Autor($db);
    }
    
    public function index() {
        $autores = $this->autorModel->getAll();
        $this->renderView('autores/index', ['autores' => $autores]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->autorModel->create($_POST);
                $this->redirect('/index.php?controller=autor&action=index');
            } catch (Exception $e) {
                $this->renderView('autores/form', [
                    'autor' => $_POST,
                    'error' => $e->getMessage()
                ]);
            }
        } else {
            $this->renderView('autores/form', ['autor' => []]);
        }
    }
    
    public function edit($id) {
        $autor = $this->autorModel->getById($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->autorModel->update($id, $_POST);
                $this->redirect('/index.php?controller=autor&action=index');
            } catch (Exception $e) {
                $this->renderView('autores/form', [
                    'autor' => $_POST,
                    'error' => $e->getMessage()
                ]);
            }
        } else {
            $this->renderView('autores/form', ['autor' => $autor]);
        }
    }
    
    public function delete($id) {
        try {
            $this->autorModel->delete($id);
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        $this->redirect('/index.php?controller=autor&action=index');
    }
}