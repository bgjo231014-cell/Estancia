<?php
// app/models/ComunidadModel.php

class ComunidadModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    /* ============================
       OBTENER REGISTROS
    ============================ */
    public function obtenerComunidades() {
        $sql = "SELECT * FROM comunidad ORDER BY año DESC";
        $result = $this->conn->query($sql);

        if (!$result) {
            die("Error al obtener comunidades: " . $this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerComunidadPorId($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM comunidad WHERE id_comunidad = $id";
        $result = $this->conn->query($sql);

        if (!$result) {
            die("Error al obtener comunidad: " . $this->conn->error);
        }

        return $result->fetch_assoc();
    }

    /* ============================
       CREAR REGISTRO
    ============================ */
    public function crearComunidad($data) {
        // Validar Año (solo enteros)
        if (!isset($data['año']) || !preg_match('/^\d+$/', (string)$data['año'])) {
            die("Error: El campo 'Año' solo acepta números enteros sin letras ni decimales.");
        }

        /* === VALIDACIÓN DE MESES === */
        $mesesValidos = [
            'enero','febrero','marzo','abril','mayo','junio',
            'julio','agosto','septiembre','octubre','noviembre','diciembre'
        ];

        $mes_1 = strtolower(trim($data['mes_1'] ?? ''));
        $mes_2 = strtolower(trim($data['mes_2'] ?? ''));
        $mes_3 = strtolower(trim($data['mes_3'] ?? ''));

        foreach (['mes_1' => $mes_1, 'mes_2' => $mes_2, 'mes_3' => $mes_3] as $campo => $valor) {
            if ($valor !== '' && !in_array($valor, $mesesValidos)) {
                die("Error: El valor ingresado en '$campo' no es un mes válido (Ejemplo: enero, febrero, marzo...).");
            }
        }

        $mesesIngresados = array_filter([$mes_1, $mes_2, $mes_3]);
        if (count($mesesIngresados) !== count(array_unique($mesesIngresados))) {
            die("Error: No se pueden repetir los mismos meses entre Mes 1, Mes 2 y Mes 3.");
        }
        /* === FIN VALIDACIÓN === */

        // Calcular totales y promedio
        $totales = $this->calcularTotales($data);

        // Sanitizar datos
        $año   = (int)$data['año'];
        $mes_1 = $this->escapar($data['mes_1'] ?? '');
        $mes_2 = $this->escapar($data['mes_2'] ?? '');
        $mes_3 = $this->escapar($data['mes_3'] ?? '');

        // Campos numéricos
        $n = fn($k) => floatval($data[$k] ?? 0);

        $admvo_1 = $n('admvo_1');  $admvo_2 = $n('admvo_2');  $admvo_3 = $n('admvo_3');
        $ptc_1   = $n('ptc_1');    $ptc_2   = $n('ptc_2');    $ptc_3   = $n('ptc_3');
        $hon_1   = $n('honorarios_1'); $hon_2 = $n('honorarios_2'); $hon_3 = $n('honorarios_3');
        $pa_1    = $n('pa_1');     $pa_2    = $n('pa_2');     $pa_3    = $n('pa_3');

        $jar_1 = $n('jardin_1');   $jar_2 = $n('jardin_2');   $jar_3 = $n('jardin_3');
        $lim_1 = $n('limpieza_1'); $lim_2 = $n('limpieza_2'); $lim_3 = $n('limpieza_3');
        $man_1 = $n('mantto_1');   $man_2 = $n('mantto_2');   $man_3 = $n('mantto_3');
        $vig_1 = $n('vigilancia_1'); $vig_2 = $n('vigilancia_2'); $vig_3 = $n('vigilancia_3');

        $lic_1 = $n('licenciatura_1'); $lic_2 = $n('licenciatura_2'); $lic_3 = $n('licenciatura_3');
        $pos_1 = $n('posgrado_1');     $pos_2 = $n('posgrado_2');     $pos_3 = $n('posgrado_3');

        $total_personal_1 = $totales['total_personal_1'];
        $total_personal_2 = $totales['total_personal_2'];
        $total_personal_3 = $totales['total_personal_3'];
        $promedio         = $totales['promedio'];

        $sql = "
            INSERT INTO comunidad (
                año, mes_1, mes_2, mes_3,
                admvo_1, admvo_2, admvo_3,
                ptc_1, ptc_2, ptc_3,
                honorarios_1, honorarios_2, honorarios_3,
                pa_1, pa_2, pa_3,
                jardin_1, jardin_2, jardin_3,
                limpieza_1, limpieza_2, limpieza_3,
                mantto_1, mantto_2, mantto_3,
                vigilancia_1, vigilancia_2, vigilancia_3,
                licenciatura_1, licenciatura_2, licenciatura_3,
                posgrado_1, posgrado_2, posgrado_3,
                total_personal_1, total_personal_2, total_personal_3,
                promedio
            ) VALUES (
                $año, '$mes_1', '$mes_2', '$mes_3',
                $admvo_1, $admvo_2, $admvo_3,
                $ptc_1, $ptc_2, $ptc_3,
                $hon_1, $hon_2, $hon_3,
                $pa_1, $pa_2, $pa_3,
                $jar_1, $jar_2, $jar_3,
                $lim_1, $lim_2, $lim_3,
                $man_1, $man_2, $man_3,
                $vig_1, $vig_2, $vig_3,
                $lic_1, $lic_2, $lic_3,
                $pos_1, $pos_2, $pos_3,
                $total_personal_1, $total_personal_2, $total_personal_3,
                $promedio
            )
        ";

        if (!$this->conn->query($sql)) {
            die("Error al insertar comunidad: " . $this->conn->error);
        }

        return true;
    }

    /* ============================
       ACTUALIZAR REGISTRO
    ============================ */
    public function actualizarComunidad($data) {
        if (!isset($data['id_comunidad'])) {
            die("Error: falta ID de comunidad.");
        }

        if (!isset($data['año']) || !preg_match('/^\d+$/', (string)$data['año'])) {
            die("Error: El campo 'Año' solo acepta números enteros sin letras ni decimales.");
        }

        /* === VALIDACIÓN DE MESES === */
        $mesesValidos = [
            'enero','febrero','marzo','abril','mayo','junio',
            'julio','agosto','septiembre','octubre','noviembre','diciembre'
        ];

        $mes_1 = strtolower(trim($data['mes_1'] ?? ''));
        $mes_2 = strtolower(trim($data['mes_2'] ?? ''));
        $mes_3 = strtolower(trim($data['mes_3'] ?? ''));

        foreach (['mes_1' => $mes_1, 'mes_2' => $mes_2, 'mes_3' => $mes_3] as $campo => $valor) {
            if ($valor !== '' && !in_array($valor, $mesesValidos)) {
                die("Error: El valor ingresado en '$campo' no es un mes válido (Ejemplo: enero, febrero, marzo...).");
            }
        }

        $mesesIngresados = array_filter([$mes_1, $mes_2, $mes_3]);
        if (count($mesesIngresados) !== count(array_unique($mesesIngresados))) {
            die("Error: No se pueden repetir los mismos meses entre Mes 1, Mes 2 y Mes 3.");
        }
        /* === FIN VALIDACIÓN === */

        $id  = (int)$data['id_comunidad'];
        $año = (int)$data['año'];

        $mes_1 = $this->escapar($data['mes_1'] ?? '');
        $mes_2 = $this->escapar($data['mes_2'] ?? '');
        $mes_3 = $this->escapar($data['mes_3'] ?? '');

        $n = fn($k) => floatval($data[$k] ?? 0);

        $admvo_1 = $n('admvo_1');  $admvo_2 = $n('admvo_2');  $admvo_3 = $n('admvo_3');
        $ptc_1   = $n('ptc_1');    $ptc_2   = $n('ptc_2');    $ptc_3   = $n('ptc_3');
        $hon_1   = $n('honorarios_1'); $hon_2 = $n('honorarios_2'); $hon_3 = $n('honorarios_3');
        $pa_1    = $n('pa_1');     $pa_2    = $n('pa_2');     $pa_3    = $n('pa_3');

        $jar_1 = $n('jardin_1');   $jar_2 = $n('jardin_2');   $jar_3 = $n('jardin_3');
        $lim_1 = $n('limpieza_1'); $lim_2 = $n('limpieza_2'); $lim_3 = $n('limpieza_3');
        $man_1 = $n('mantto_1');   $man_2 = $n('mantto_2');   $man_3 = $n('mantto_3');
        $vig_1 = $n('vigilancia_1'); $vig_2 = $n('vigilancia_2'); $vig_3 = $n('vigilancia_3');

        $lic_1 = $n('licenciatura_1'); $lic_2 = $n('licenciatura_2'); $lic_3 = $n('licenciatura_3');
        $pos_1 = $n('posgrado_1');     $pos_2 = $n('posgrado_2');     $pos_3 = $n('posgrado_3');

        $totales = $this->calcularTotales($data);
        $total_personal_1 = $totales['total_personal_1'];
        $total_personal_2 = $totales['total_personal_2'];
        $total_personal_3 = $totales['total_personal_3'];
        $promedio         = $totales['promedio'];

        $sql = "
            UPDATE comunidad SET
                año = $año,
                mes_1 = '$mes_1',
                mes_2 = '$mes_2',
                mes_3 = '$mes_3',
                admvo_1 = $admvo_1,
                admvo_2 = $admvo_2,
                admvo_3 = $admvo_3,
                ptc_1 = $ptc_1,
                ptc_2 = $ptc_2,
                ptc_3 = $ptc_3,
                honorarios_1 = $hon_1,
                honorarios_2 = $hon_2,
                honorarios_3 = $hon_3,
                pa_1 = $pa_1,
                pa_2 = $pa_2,
                pa_3 = $pa_3,
                jardin_1 = $jar_1,
                jardin_2 = $jar_2,
                jardin_3 = $jar_3,
                limpieza_1 = $lim_1,
                limpieza_2 = $lim_2,
                limpieza_3 = $lim_3,
                mantto_1 = $man_1,
                mantto_2 = $man_2,
                mantto_3 = $man_3,
                vigilancia_1 = $vig_1,
                vigilancia_2 = $vig_2,
                vigilancia_3 = $vig_3,
                licenciatura_1 = $lic_1,
                licenciatura_2 = $lic_2,
                licenciatura_3 = $lic_3,
                posgrado_1 = $pos_1,
                posgrado_2 = $pos_2,
                posgrado_3 = $pos_3,
                total_personal_1 = $total_personal_1,
                total_personal_2 = $total_personal_2,
                total_personal_3 = $total_personal_3,
                promedio = $promedio
            WHERE id_comunidad = $id
        ";

        if (!$this->conn->query($sql)) {
            die("Error al actualizar comunidad: " . $this->conn->error);
        }

        return true;
    }

    /* ============================
       ELIMINAR
    ============================ */
    public function eliminarComunidad($id) {
        $id = (int)$id;
        $sql = "DELETE FROM comunidad WHERE id_comunidad = $id";
        if (!$this->conn->query($sql)) {
            die("Error al eliminar comunidad: " . $this->conn->error);
        }
        return true;
    }

    /* ============================
       CÁLCULO DE TOTALES
    ============================ */
    private function calcularTotales($d) {
        $v = function($k) use ($d) {
            return isset($d[$k]) && $d[$k] !== '' ? floatval($d[$k]) : 0;
        };

        $total1 = $v('admvo_1') + $v('ptc_1') + $v('honorarios_1') + $v('pa_1') +
                  $v('jardin_1') + $v('limpieza_1') + $v('mantto_1') + $v('vigilancia_1') +
                  $v('licenciatura_1') + $v('posgrado_1');

        $total2 = $v('admvo_2') + $v('ptc_2') + $v('honorarios_2') + $v('pa_2') +
                  $v('jardin_2') + $v('limpieza_2') + $v('mantto_2') + $v('vigilancia_2') +
                  $v('licenciatura_2') + $v('posgrado_2');

        $total3 = $v('admvo_3') + $v('ptc_3') + $v('honorarios_3') + $v('pa_3') +
                  $v('jardin_3') + $v('limpieza_3') + $v('mantto_3') + $v('vigilancia_3') +
                  $v('licenciatura_3') + $v('posgrado_3');

        $promedio = ($total1 + $total2 + $total3) / 3;

        return [
            'total_personal_1' => $total1,
            'total_personal_2' => $total2,
            'total_personal_3' => $total3,
            'promedio'         => $promedio
        ];
    }

    /* ============================
       HELPERS
    ============================ */
    private function escapar($valor) {
        return $this->conn->real_escape_string($valor ?? '');
    }
}
?>
