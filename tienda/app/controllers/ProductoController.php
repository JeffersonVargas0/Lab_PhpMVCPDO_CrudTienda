<?php
require_once '../app/models/ProductoModel.php';

class ProductoController {
    private $model;

    public function __construct() {
        $db = (new Database())->conn;
        $this->model = new ProductoModel($db);
    }

    public function index() {
        $productos = $this->model->getAll();
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/productos/index.php';
        require_once '../app/views/layouts/footer.php';
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            $stock = $_POST['stock'];
            $imagen = $_POST['imagen'] ?? '';

            if ($this->model->create($nombre, $descripcion, $precio, $stock, $imagen)) {
                header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/index');
            }
        }
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/productos/crear.php';
        require_once '../app/views/layouts/footer.php';
    }

    public function editar($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            $stock = $_POST['stock'];
            $imagen = $_POST['imagen'] ?? '';

            if ($this->model->update($id, $nombre, $descripcion, $precio, $stock, $imagen)) {
                header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/index');
            }
        }
        $producto = $this->model->getById($id);
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/productos/editar.php';
        require_once '../app/views/layouts/footer.php';
    }

    public function eliminar($id) {
        if ($this->model->delete($id)) {
            header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/index?msg=success');
        } else {
            header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/index?error=fk');
        }
    }
}
?>
