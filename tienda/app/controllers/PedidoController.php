<?php
require_once '../app/models/PedidoModel.php';

class PedidoController {
    private $model;

    public function __construct() {
        $db = (new Database())->conn;
        $this->model = new PedidoModel($db);
    }

    public function index() {
        $pedidos = $this->model->getAll();
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/pedidos/index.php';
        require_once '../app/views/layouts/footer.php';
    }

    public function detalle($id) {
        $pedido = $this->model->getById($id);
        $detalles = $this->model->getDetalles($id);
        require_once '../app/views/layouts/header.php';
        require_once '../app/views/pedidos/detalle.php';
        require_once '../app/views/layouts/footer.php';
    }
}
?>
