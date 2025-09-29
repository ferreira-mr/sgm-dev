<?php
require_once 'config/database.php';
require_once 'models/Colaborador.php';

class ColaboradorController {
    private $db;
    private $colaborador;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->colaborador = new Colaborador($this->db);
    }

    public function index() {
        $stmt = $this->colaborador->read();
        include 'views/colaboradores/index.php';
    }

    public function create() {
        include 'views/colaboradores/create.php';
    }

    public function store() {
        if ($_POST) {
            $this->colaborador->nome = $_POST['nome'];
            $this->colaborador->nif = $_POST['nif'];
            $this->colaborador->email = $_POST['email'];
            $this->colaborador->senha = $_POST['senha'];

            if ($this->colaborador->create()) {
                header("Location: /index.php?action=index&status=success");
            } else {
                header("Location: /index.php?action=index&status=error");
            }
        }
    }

    public function show() {
        $this->colaborador->id = $_GET['id'];
        $this->colaborador->readOne();
        include 'views/colaboradores/show.php';
    }

    public function edit() {
        $this->colaborador->id = $_GET['id'];
        $this->colaborador->readOne();
        include 'views/colaboradores/edit.php';
    }

    public function update() {
        if ($_POST) {
            $this->colaborador->id = $_POST['id'];
            $this->colaborador->nome = $_POST['nome'];
            $this->colaborador->nif = $_POST['nif'];
            $this->colaborador->email = $_POST['email'];
            
            // A senha só será atualizada se um novo valor for enviado
            if(!empty($_POST['senha'])){
                $this->colaborador->senha = $_POST['senha'];
            } else {
                $this->colaborador->senha = null; // Garante que a senha não seja alterada se o campo estiver vazio
            }

            if ($this->colaborador->update()) {
                header("Location: /index.php?action=index&status=updated");
            } else {
                header("Location: /index.php?action=index&status=error");
            }
        }
    }

    public function delete() {
        if ($_GET['id']) {
            $this->colaborador->id = $_GET['id'];
            if ($this->colaborador->delete()) {
                header("Location: /index.php?action=index&status=deleted");
            } else {
                header("Location: /index.php?action=index&status=error");
            }
        }
    }
}
?>