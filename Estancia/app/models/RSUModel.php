<?php
// Asegúrate de que esta ruta sea correcta para tu configuración de conexión

class RsuModel {
    private $conn;

    /**
     * Constructor: establece la conexión con la base de datos.
     */
    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    /**
     * Cierra la conexión a la base de datos cuando el objeto es destruido.
     */
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    /**
     * Consulta y devuelve todos los registros de la tabla 'rsu'.
     * @return array Registros de RSU.
     */
    public function obtenerRegistros() {
        $registros = [];
        $sql = "SELECT * FROM rsu ORDER BY id DESC";

        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->execute();
            $result = $stmt->get_result();
            $registros = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            error_log("Error al preparar la consulta obtenerRegistros RSU: " . $this->conn->error);
        }
        return $registros;
    }

    /**
     * Inserta un nuevo registro en la tabla 'rsu'.
     * @param array $data Contiene los valores a insertar.
     * @return bool True en éxito, false en caso de error.
     */
    public function agregarRegistro($data) {
        // La tabla 'rsu' tiene los siguientes campos (según SQLAAgregar.sql):
        // id, mes_rsu, peso_tot_kg_rsu, peso_carton_kg_rsu, peso_plast_kg_rsu, peso_vidrio_kg_rsu, peso_otros_kg_rsu, porc_recicl_rsu
        $sql = "INSERT INTO rsu
                (mes_rsu, peso_tot_kg_rsu, peso_carton_kg_rsu, peso_plast_kg_rsu, peso_vidrio_kg_rsu, peso_otros_kg_rsu, porc_recicl_rsu)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        if (!$stmt = $this->conn->prepare($sql)) {
            error_log("Error al preparar INSERT en RSU: " . $this->conn->error);
            return false;
        }

        // Tipo de parámetros: s d d d d d d (string y 6 doubles/floats)
        $stmt->bind_param("sdddddd",
            $data['mes_rsu'],
            $data['peso_tot_kg_rsu'],
            $data['peso_carton_kg_rsu'],
            $data['peso_plast_kg_rsu'],
            $data['peso_vidrio_kg_rsu'],
            $data['peso_otros_kg_rsu'],
            $data['porc_recicl_rsu']
        );

        if (!$stmt->execute()) {
            error_log("Error al ejecutar INSERT en RSU: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $stmt->close();
        return true;
    }

    /**
     * Permite modificar un registro existente en la tabla 'rsu' según su ID.
     * @param array $data Contiene los nuevos valores y el 'id' del registro.
     * @return bool True en éxito, false en caso de error.
     */
    public function actualizarRegistro($data) {
        $sql = "UPDATE rsu SET
                    mes_rsu = ?,
                    peso_tot_kg_rsu = ?,
                    peso_carton_kg_rsu = ?,
                    peso_plast_kg_rsu = ?,
                    peso_vidrio_kg_rsu = ?,
                    peso_otros_kg_rsu = ?,
                    porc_recicl_rsu = ?
                WHERE id = ?";

        if (!$stmt = $this->conn->prepare($sql)) {
            error_log("Error al preparar UPDATE en RSU: " . $this->conn->error);
            return false;
        }

        // Tipo de parámetros: s d d d d d d i (string, 6 doubles/floats, y un integer para el ID)
        $stmt->bind_param("sddddddi",
            $data['mes_rsu'],
            $data['peso_tot_kg_rsu'],
            $data['peso_carton_kg_rsu'],
            $data['peso_plast_kg_rsu'],
            $data['peso_vidrio_kg_rsu'],
            $data['peso_otros_kg_rsu'],
            $data['porc_recicl_rsu'],
            $data['id']
        );

        if (!$stmt->execute()) {
            error_log("Error al ejecutar UPDATE en RSU: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $stmt->close();
        return true;
    }

    /**
     * Elimina un registro específico de la tabla 'rsu' usando su ID.
     * @param int $id ID del registro a eliminar.
     * @return bool True en éxito, false en caso de error.
     */
    public function eliminarRegistro($id) {
        if (!$stmt = $this->conn->prepare("DELETE FROM rsu WHERE id = ?")) {
            error_log("Error al preparar DELETE en RSU: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            error_log("Error al ejecutar DELETE en RSU: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $stmt->close();
        return true;
    }

    /**
     * Recupera un solo registro de la tabla 'rsu' según su ID.
     * @param int $id ID del registro a recuperar.
     * @return array|null Registro de RSU o null si no se encuentra.
     */
    public function obtenerRegistroPorId($id) {
        $sql = "SELECT * FROM rsu WHERE id = ?";

        if (!$stmt = $this->conn->prepare($sql)) {
            error_log("Error al preparar SELECT por ID en RSU: " . $this->conn->error);
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $registro = $result->fetch_assoc();
        $stmt->close();

        return $registro;
    }
}
?>
