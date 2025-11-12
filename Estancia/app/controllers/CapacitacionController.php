<?php
require_once __DIR__ . '/../models/CapacitacionModel.php';

class CapacitacionController
{
    private $capacitacionModel;

    public function __construct($connection = null)
    {
        // Pasa la conexión al modelo
        $this->capacitacionModel = new CapacitacionModel($connection);
    }

    /**
     * Muestra la lista de registros de capacitaciones
     */
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $capacitaciones = $this->capacitacionModel->getAll();
        include __DIR__ . '/../views/capacitacion.php';
    }

    /**
     * Agrega un nuevo registro
     */
    public function agregar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->mapPostData($_POST);
            $this->capacitacionModel->insert($data);
            header("Location: index.php?view=capacitacion");
            exit;
        }
    }

    /**
     * Actualiza un registro existente
     */
    public function editar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_capacitacion'] ?? null;
            if (!$id) {
                die("ID de capacitación no proporcionado.");
            }

            $data = $this->mapPostData($_POST);
            $this->capacitacionModel->update($id, $data);
            header("Location: index.php?view=capacitacion");
            exit;
        }
    }

    /**
     * Elimina un registro
     */
    public function eliminar()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->capacitacionModel->delete($id);
        }
        header("Location: index.php?view=capacitacion");
        exit;
    }

    /**
     * Mapea los datos POST a un arreglo listo para el modelo
     */
    private function mapPostData($post)
    {
        return [
            'año' => $post['año'] ?? '',
            'mes_1' => $post['mes_1'] ?? '',
            'mes_2' => $post['mes_2'] ?? '',
            'mes_3' => $post['mes_3'] ?? '',
            'admvo1' => $post['admvo1'] ?? 0,
            'admvo2' => $post['admvo2'] ?? 0,
            'admvo3' => $post['admvo3'] ?? 0,
            'PTC1' => $post['PTC1'] ?? 0,
            'PTC2' => $post['PTC2'] ?? 0,
            'PTC3' => $post['PTC3'] ?? 0,
            'Honorarios1' => $post['Honorarios1'] ?? 0,
            'Honorarios2' => $post['Honorarios2'] ?? 0,
            'Honorarios3' => $post['Honorarios3'] ?? 0,
            'PA1' => $post['PA1'] ?? 0,
            'PA2' => $post['PA2'] ?? 0,
            'PA3' => $post['PA3'] ?? 0,
            'Servicios1' => $post['Servicios1'] ?? 0,
            'Servicios2' => $post['Servicios2'] ?? 0,
            'Servicios3' => $post['Servicios3'] ?? 0,
            'Alumnos1' => $post['Alumnos1'] ?? 0,
            'Alumnos2' => $post['Alumnos2'] ?? 0,
            'Alumnos3' => $post['Alumnos3'] ?? 0,
            'Visitantes1' => $post['Visitantes1'] ?? 0,
            'Visitantes2' => $post['Visitantes2'] ?? 0,
            'Visitantes3' => $post['Visitantes3'] ?? 0
        ];
    }
}
