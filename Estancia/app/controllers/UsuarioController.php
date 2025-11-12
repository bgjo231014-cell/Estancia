<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function index() {
        session_start();
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'Administrador') {
            header("Location: index.php?view=login");
            exit();
        }

        $usuarios = $this->model->obtenerUsuarios();
        include __DIR__ . '/../views/gestion_usuarios.php';
    }

    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->agregarUsuario($_POST);
        }
        header("Location: index.php?view=usuarios");
    }

    public function editar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->actualizarUsuario($_POST);
        }
        header("Location: index.php?view=usuarios");
    }

    public function eliminar() {
        if (isset($_GET['id'])) {
            $this->model->eliminarUsuario($_GET['id']);
        }
        header("Location: index.php?view=usuarios");
    }
}
?>
