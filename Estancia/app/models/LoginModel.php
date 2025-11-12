<?php
class LoginModel {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    // Verificar usuario
    public function verificarUsuario($correo, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM Usuario WHERE Correo=? LIMIT 1");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        // Validar existencia y contraseña
        if ($row && $row['Pass'] === $password) {
            return $row; // Usuario encontrado
        } else {
            return false; // No coincide
        }
    }
}
?>
