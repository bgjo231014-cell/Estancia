<?php
require_once(__DIR__ . '/Model.php');

class CapacitacionModel extends Model
{
    public function __construct($connection = null)
    {
        parent::__construct($connection);
    }

    public function getAll()
    {
        $sql = "SELECT * FROM capacitacion ORDER BY año DESC";
        $result = $this->db->query($sql);

        $capacitaciones = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $capacitaciones[] = $row;
            }
        }
        return $capacitaciones;
    }

    public function insert($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO capacitacion (año, mes_1, mes_2, mes_3, admvo1, admvo2, admvo3, PTC1, PTC2, PTC3,
                                      Honorarios1, Honorarios2, Honorarios3, PA1, PA2, PA3, Servicios1, Servicios2, Servicios3,
                                      Alumnos1, Alumnos2, Alumnos3, Visitantes1, Visitantes2, Visitantes3)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "isssiiiiiiiiiiiiiiiiiiiii",
            $data['año'], $data['mes_1'], $data['mes_2'], $data['mes_3'],
            $data['admvo1'], $data['admvo2'], $data['admvo3'],
            $data['PTC1'], $data['PTC2'], $data['PTC3'],
            $data['Honorarios1'], $data['Honorarios2'], $data['Honorarios3'],
            $data['PA1'], $data['PA2'], $data['PA3'],
            $data['Servicios1'], $data['Servicios2'], $data['Servicios3'],
            $data['Alumnos1'], $data['Alumnos2'], $data['Alumnos3'],
            $data['Visitantes1'], $data['Visitantes2'], $data['Visitantes3']
        );

        $stmt->execute();
        $stmt->close();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE capacitacion
            SET año = ?, mes_1 = ?, mes_2 = ?, mes_3 = ?,
                admvo1 = ?, admvo2 = ?, admvo3 = ?, PTC1 = ?, PTC2 = ?, PTC3 = ?,
                Honorarios1 = ?, Honorarios2 = ?, Honorarios3 = ?,
                PA1 = ?, PA2 = ?, PA3 = ?,
                Servicios1 = ?, Servicios2 = ?, Servicios3 = ?,
                Alumnos1 = ?, Alumnos2 = ?, Alumnos3 = ?,
                Visitantes1 = ?, Visitantes2 = ?, Visitantes3 = ?
            WHERE id_capacitacion = ?
        ");

        $stmt->bind_param(
            "isssiiiiiiiiiiiiiiiiiiii",
            $data['año'], $data['mes_1'], $data['mes_2'], $data['mes_3'],
            $data['admvo1'], $data['admvo2'], $data['admvo3'],
            $data['PTC1'], $data['PTC2'], $data['PTC3'],
            $data['Honorarios1'], $data['Honorarios2'], $data['Honorarios3'],
            $data['PA1'], $data['PA2'], $data['PA3'],
            $data['Servicios1'], $data['Servicios2'], $data['Servicios3'],
            $data['Alumnos1'], $data['Alumnos2'], $data['Alumnos3'],
            $data['Visitantes1'], $data['Visitantes2'], $data['Visitantes3'],
            $id
        );

        $stmt->execute();
        $stmt->close();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM capacitacion WHERE id_capacitacion = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}
