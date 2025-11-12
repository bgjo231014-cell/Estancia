<?php
// app/models/AguaModel.php

class AguaModel {
    private $conn;

    public function __construct($connection) {
        $this->conn = $connection;
    }

    /*public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }*/

    /* =====================================================
        OBTENER DATOS DE AMBAS TABLAS
    ===================================================== */
    public function obtenerDatos() {
        $registros = $this->conn->query("SELECT * FROM registro_agua ORDER BY periodo_mensual DESC");
        $consumos  = $this->conn->query("SELECT * FROM consumo_agua ORDER BY mes DESC");

        return [
            'registros_agua' => $registros ? $registros->fetch_all(MYSQLI_ASSOC) : [],
            'consumos_agua'  => $consumos ? $consumos->fetch_all(MYSQLI_ASSOC) : []
        ];
    }

    /* =====================================================
        REGISTRO DE AGUA
    ===================================================== */
    public function crearRegistro($data) {
        $v = fn($k) => floatval($data[$k] ?? 0);
        $periodo = $data['periodo_mensual'] ?? '';

        if (empty($periodo) || !strtotime($periodo)) return false;

        $sql = "INSERT INTO registro_agua
                (periodo_mensual, metros_cubicos_descargados, dbo_mg_l, sst_mg_l, nt_mg_l, percapita)
                VALUES (?, ?, ?, ?, ?, ?)";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("sddddd",
                $periodo,
                $v('metros_cubicos_descargados'), $v('dbo_mg_l'),
                $v('sst_mg_l'), $v('nt_mg_l'), $v('percapita')
            );
            $stmt->execute();
            $stmt->close();
        }

        $sqlCopy = "INSERT INTO consumo_agua (mes, metros_cubicos, costo, percapita, consumo_agua_riego)
                    VALUES (?, 0, 0, 0, 0)";
        if ($stmtCopy = $this->conn->prepare($sqlCopy)) {
            $stmtCopy->bind_param("s", $periodo);
            $stmtCopy->execute();
            $stmtCopy->close();
        }

        $this->actualizarTotalesRegistro();
        return true;
    }

    public function editarRegistro($data) {
        $v = fn($k) => floatval($data[$k] ?? 0);
        $id = intval($data['id'] ?? 0);
        $periodo = $data['periodo_mensual'] ?? '';
        if ($id <= 0 || empty($periodo) || !strtotime($periodo)) return false;

        $sql = "UPDATE registro_agua SET
                periodo_mensual=?, metros_cubicos_descargados=?, dbo_mg_l=?, sst_mg_l=?, nt_mg_l=?, percapita=?
                WHERE id=?";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("sdddddi",
                $periodo,
                $v('metros_cubicos_descargados'), $v('dbo_mg_l'),
                $v('sst_mg_l'), $v('nt_mg_l'), $v('percapita'),
                $id
            );
            $stmt->execute();
            $stmt->close();
        }

        $this->actualizarTotalesRegistro();
        return true;
    }

    public function eliminarRegistro($id) {
        $id = intval($id);
        if ($id <= 0) return false;

        $sql = "DELETE FROM registro_agua WHERE id=?";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }

        $this->actualizarTotalesRegistro();
        return true;
    }

    /* =====================================================
        CONSUMO DE AGUA
    ===================================================== */
    public function crearConsumo($data) {
        $v = fn($k) => floatval($data[$k] ?? 0);
        $resPeriodo = $this->conn->query("SELECT periodo_mensual FROM registro_agua ORDER BY periodo_mensual DESC LIMIT 1");
        if (!$resPeriodo || $resPeriodo->num_rows === 0) return false;
        $mes = $resPeriodo->fetch_assoc()['periodo_mensual'];

        $sql = "INSERT INTO consumo_agua
                (mes, metros_cubicos, costo, percapita, consumo_agua_riego)
                VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("sdddd",
                $mes,
                $v('metros_cubicos'), $v('costo'), $v('percapita'), max(0, $v('metros_cubicos') - 0)
            );
            $stmt->execute();
            $stmt->close();
        }

        $this->actualizarTotalesConsumo();
        return true;
    }

    public function editarConsumo($data) { /* ... idéntico al anterior, usando $this->conn ... */ }
    public function eliminarConsumo($id) { /* ... idéntico al anterior, usando $this->conn ... */ }

    /* =====================================================
        TOTALES
    ===================================================== */
    private function actualizarTotalesRegistro() { /* ... igual que antes ... */ }
    private function actualizarTotalesConsumo() { /* ... igual que antes ... */ }
}
?>
