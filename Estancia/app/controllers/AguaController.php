<?php
// app/controllers/AguaController.php
require_once __DIR__ . '/../models/AguaModel.php';

class AguaController {
    private $model;

    public function __construct($connection) {
        $this->model = new AguaModel($connection);
    }

    /* =====================================================
       1️  MOSTRAR VISTA PRINCIPAL
    ===================================================== */
    public function index() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?view=login");
            exit();
        }

        // Traer datos de ambas tablas
        $datos = $this->model->obtenerDatos();
        $registros_agua = $datos['registros_agua'];
        $consumos_agua  = $datos['consumos_agua'];

        // Envolver la vista con header/footer de Estancia
        include __DIR__ . '/../views/partials/header.php';
        include __DIR__ . '/../views/agua.php';
        include __DIR__ . '/../views/partials/footer.php';
    }

    /* =====================================================
       2️  REGISTRO DE DESCARGAS
    ===================================================== */
    public function crearRegistro() {
        $this->verificarSesion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->crearRegistro($_POST);
        }
        header("Location: index.php?view=agua");
    }

    public function editarRegistro() {
        $this->verificarSesion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $this->model->editarRegistro($_POST);
        }
        header("Location: index.php?view=agua");
    }

    public function eliminarRegistro() {
        $this->verificarSesion();
        if (isset($_GET['id'])) {
            $this->model->eliminarRegistro((int)$_GET['id']);
        }
        header("Location: index.php?view=agua");
    }

    /* =====================================================
        3️⃣ CONSUMO Y COSTOS
    ===================================================== */
    public function crearConsumo() {
        $this->verificarSesion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->crearConsumo($_POST);
        }
        header("Location: index.php?view=agua");
    }

    public function editarConsumo() {
        $this->verificarSesion();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $this->model->editarConsumo($_POST);
        }
        header("Location: index.php?view=agua");
    }

    public function eliminarConsumo() {
        $this->verificarSesion();
        if (isset($_GET['id'])) {
            $this->model->eliminarConsumo((int)$_GET['id']);
        }
        header("Location: index.php?view=agua");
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
