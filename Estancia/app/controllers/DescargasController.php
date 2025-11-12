<?php
class DescargasController {
    private $connection;

    public function __construct($connection) {
        $this->connection = $connection;
    }

    // Acción principal: verifica sesión y redirige o muestra descargas
    public function index() {
        session_start();

        if (isset($_SESSION['usuario'])) {
            // Usuario autenticado → puede entrar
            include "app/views/descargas.php";
        } else {
            // No autenticado → permanece en home (el modal se encargará del aviso)
            header("Location: index.php?controller=home&action=index");
            exit;
        }
    }

    // Registra al nuevo invitado
    public function registrarInvitado() {
        require_once "app/models/usermodel.php";
        $model = new UserModel($this->connection);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'];
            $apellidoP = $_POST['apellidoPaterno'];
            $apellidoM = $_POST['apellidoMaterno'];
            $telefono = $_POST['telefono'];
            $correo = $_POST['correo'];
            $pass = $_POST['pass'] ?? '12345'; // Valor por defecto si no hay campo

            // Inserta como usuario invitado (idRol = 3)
            $model->insertarInvitado($nombre, $apellidoP, $apellidoM, $telefono, $correo, $pass);

            // Redirige al login
            header("Location: index.php?controller=login&action=index");
            exit;
        } else {
            // Si accede sin POST, mostrar formulario
            include "app/views/registro_invitado.php";
        }
    }
}
?>
