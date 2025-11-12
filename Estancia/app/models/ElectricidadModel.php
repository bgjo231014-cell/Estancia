<?php


class ElectricidadModel {
    private $conn;

    //  Constructor: establece la conexión con la base de datos
    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    //  MÉTODO 1: obtenerRegistros()
    // Este método consulta y devuelve todos los registros de la tabla 'electricidad'.
    // Se utiliza una sentencia preparada para evitar inyecciones SQL.
    public function obtenerRegistros() {
        $stmt = $this->conn->prepare("SELECT * FROM electricidad ORDER BY id_elec ASC");
        if (!$stmt) {
            die("Error en prepare(): " . $this->conn->error);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    //  MÉTODO 2: agregarRegistro($data)
    // Inserta un nuevo registro en la tabla 'electricidad'.
    // Usa bind_param() para vincular los valores y ejecutar el INSERT de forma segura.
    public function agregarRegistro($data) {
        $sql = "INSERT INTO electricidad 
                (mes_elec, cons_kw_mes_elec, costo_elec, cons_percap_elec, ener_sud1_elec, ener_sl172_elec, ener_scid_elec)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die(" Error en prepare(): " . $this->conn->error);
        }

        // Variables que reciben los valores del formulario o del controlador
        $mes_elec = $data['mes_elec'] ?? '';
        $cons_kw_mes_elec = $data['cons_kw_mes_elec'] ?? 0;
        $costo_elec = $data['costo_elec'] ?? 0;
        $cons_percap_elec = $data['cons_percap_elec'] ?? 0;
        $ener_sud1_elec = $data['ener_sud1_elec'] ?? 0;
        $ener_sl172_elec = $data['ener_sl172_elec'] ?? 0;
        $ener_scid_elec = $data['ener_scid_elec'] ?? 0;

        // Vinculación de los parámetros con los tipos de datos
        $stmt->bind_param("sdddddd",
            $mes_elec,
            $cons_kw_mes_elec,
            $costo_elec,
            $cons_percap_elec,
            $ener_sud1_elec,
            $ener_sl172_elec,
            $ener_scid_elec
        );

        // Ejecución del INSERT
        if (!$stmt->execute()) {
            die(" Error al ejecutar INSERT: " . $stmt->error);
        }

        return true;
    }

    //  MÉTODO 3: actualizarRegistro($data)
    // Permite modificar un registro existente en la tabla 'electricidad' según su ID.
    // Se actualizan los campos con los nuevos valores enviados desde el formulario.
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

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die(" Error en prepare(): " . $this->conn->error);
        }

        // Se vinculan los valores nuevos a los campos del registro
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

        // Ejecución de la actualización
        if (!$stmt->execute()) {
            die(" Error al actualizar: " . $stmt->error);
        }

        return true;
    }

    //  MÉTODO 4: eliminarRegistro($id)
    // Elimina un registro específico de la tabla 'electricidad' usando su ID.
    public function eliminarRegistro($id) {
        $stmt = $this->conn->prepare("DELETE FROM electricidad WHERE id_elec = ?");
        if (!$stmt) {
            die(" Error en prepare(): " . $this->conn->error);
        }

        $stmt->bind_param("i", $id);

        // Ejecución del DELETE
        if (!$stmt->execute()) {
            die(" Error al eliminar: " . $stmt->error);
        }

        return true;
    }

    //  MÉTODO 5: obtenerRegistroPorId($id)
    // Recupera un solo registro de la tabla 'electricidad' según su ID.
    // Se utiliza cuando se desea mostrar o editar un registro específico.
    public function obtenerRegistroPorId($id) {
        $sql = "SELECT * FROM electricidad WHERE id_elec = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die(" Error en prepare(): " . $this->conn->error);
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>