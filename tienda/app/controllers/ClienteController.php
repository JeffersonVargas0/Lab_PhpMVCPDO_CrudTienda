<?php
require_once '../app/models/ClienteModel.php';

class ClienteController {
    private $model;

    public function __construct() {
        $db = (new Database())->conn;
        $this->model = new ClienteModel($db);
    }

    public function index() {
        $clientes = $this->model->getAll();
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/clientes/index.php';
        require_once '../app/views/layouts/footer.php';
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $direccion = $_POST['direccion'];

            if ($this->model->create($nombre, $email, $password, $direccion)) {
                header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/index?msg=created');
            } else {
                header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/index?error=duplicate_email');
            }
        }
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/clientes/crear.php';
        require_once '../app/views/layouts/footer.php';
    }

    public function editar($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $direccion = $_POST['direccion'];
            // Asumimos que la contraseña no se cambia aquí por simplicidad

            if ($this->model->update($id, $nombre, $email, $direccion)) {
                header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/index');
            }
        }
        $cliente = $this->model->getById($id);
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/clientes/editar.php';
        require_once '../app/views/layouts/footer.php';
    }

    public function eliminar($id) {
        if ($this->model->delete($id)) {
            header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/index?msg=deleted');
        } else {
            header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/index?error=fk');
        }
    }
}
?>
