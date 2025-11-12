<?php
require_once __DIR__ . '/../../config/database.php';

class ElectricidadModel {
    private $conn;

    // Constructor: establece la conexión con la base de datos
    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    /**
     * Cierra la conexión a la base de datos.
     */
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // MÉTODO 1: obtenerRegistros()
    public function obtenerRegistros() {
        $registros = [];
        $sql = "SELECT * FROM electricidad ORDER BY id_elec DESC"; // Cambiado a DESC para ver los más recientes primero
        
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->execute();
            $result = $stmt->get_result();
            $registros = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            error_log("Error al preparar la consulta obtenerRegistros: " . $this->conn->error);
        }
        return $registros;
    }

    // MÉTODO 2: agregarRegistro($data)
    public function agregarRegistro($data) {
        $sql = "INSERT INTO electricidad
                (mes_elec, cons_kw_mes_elec, costo_elec, cons_percap_elec, ener_sud1_elec, ener_sl172_elec, ener_scid_elec)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        if (!$stmt = $this->conn->prepare($sql)) {
            error_log("Error al preparar INSERT en electricidad: " . $this->conn->error);
            return false;
        }

        // Se vinculan los valores (todos los valores numéricos se asumen como 'd' - double/float)
        $stmt->bind_param("sdddddd",
            $data['mes_elec'],
            $data['cons_kw_mes_elec'],
            $data['costo_elec'],
            $data['cons_percap_elec'],
            $data['ener_sud1_elec'],
            $data['ener_sl172_elec'],
            $data['ener_scid_elec']
        );

        if (!$stmt->execute()) {
            error_log("Error al ejecutar INSERT en electricidad: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $stmt->close();
        return true;
    }

    // MÉTODO 3: actualizarRegistro($data)
    public function actualizarRegistro($data) {
        $sql = "UPDATE electricidad SET
                    mes_elec = ?,
                    cons_kw_mes_elec = ?,
                    costo_elec = ?,
                    cons_percap_elec = ?,
                    ener_sud1_elec = ?,
                    ener_sl172_elec = ?,
                    ener_scid_elec = ?
                WHERE id_elec = ?";

        if (!$stmt = $this->conn->prepare($sql)) {
            error_log("Error al preparar UPDATE en electricidad: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("sddddddi",
            $data['mes_elec'],
            $data['cons_kw_mes_elec'],
            $data['costo_elec'],
            $data['cons_percap_elec'],
            $data['ener_sud1_elec'],
            $data['ener_sl172_elec'],
            $data['ener_scid_elec'],
            $data['id_elec']
        );

        if (!$stmt->execute()) {
            error_log("Error al ejecutar UPDATE en electricidad: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $stmt->close();
        return true;
    }

    // MÉTODO 4: eliminarRegistro($id)
    public function eliminarRegistro($id) {
        if (!$stmt = $this->conn->prepare("DELETE FROM electricidad WHERE id_elec = ?")) {
            error_log("Error al preparar DELETE en electricidad: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            error_log("Error al ejecutar DELETE en electricidad: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $stmt->close();
        return true;
    }

    // MÉTODO 5: obtenerRegistroPorId($id)
    public function obtenerRegistroPorId($id) {
        $sql = "SELECT * FROM electricidad WHERE id_elec = ?";
        
        if (!$stmt = $this->conn->prepare($sql)) {
            error_log("Error al preparar SELECT por ID en electricidad: " . $this->conn->error);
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
