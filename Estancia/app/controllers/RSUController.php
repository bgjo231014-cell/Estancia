<?php 
// app/controllers/RSUController.php
require_once __DIR__ . '/../models/RSUModel.php';

class RSUController {
    private $model;

    public function __construct() {
        $this->model = new RSUModel();
    }

    /* =====================================================
       1️  MOSTRAR VISTA PRINCIPAL
    ===================================================== */
    public function index() {
        $this->verificarSesion();

        // Traer datos de la tabla RSU
        $registros = $this->model->obtenerRegistrosRSU();
        $estadisticas = $this->model->obtenerEstadisticasRSU();

        include __DIR__ . '/../views/rsu.php';
    }

    /* =====================================================
       2️  CREAR REGISTRO RSU
    ===================================================== */
    public function crear() {
        $this->verificarSesion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->crearRegistroRSU($_POST);
        }

        header("Location: index.php?view=rsu");
        exit();
    }

    /* =====================================================
       3️  EDITAR REGISTRO RSU
    ===================================================== */
    public function editar() {
        $this->verificarSesion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $this->model->actualizarRegistroRSU($_POST);
        }

        header("Location: index.php?view=rsu");
        exit();
    }

    /* =====================================================
       4️  ELIMINAR REGISTRO RSU
    ===================================================== */
    public function eliminar() {
        $this->verificarSesion();

        if (isset($_GET['id'])) {
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
            
            if ($id !== false) {
                $this->model->eliminarRegistroRSU($id);
            }
        }

        header("Location: index.php?view=rsu");
        exit();
    }

    /* =====================================================
       FUNCIÓN PRIVADA PARA VERIFICAR SESIÓN
    ===================================================== */
    private function verificarSesion() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?view=login");
            exit();
        }
    }
}
?>