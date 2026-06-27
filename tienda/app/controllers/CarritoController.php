<?php
require_once '../app/models/ProductoModel.php';
require_once '../app/models/PedidoModel.php';

class CarritoController {

    // Agregar producto al carrito usando la sesión
    public function agregar($id) {
        if (!isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id] = 1;
        } else {
            $_SESSION['carrito'][$id]++;
        }
        header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/index');
    }

    public function eliminar($id) {
        if (isset($_SESSION['carrito'][$id])) {
            unset($_SESSION['carrito'][$id]);
        }
        header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/carrito/ver');
    }

    // Ver los items del carrito y calcular subtotales y totales
    public function ver() {
        $db = (new Database())->conn;
        $productoModel = new ProductoModel($db);
        $items = [];
        $total = 0;

        foreach ($_SESSION['carrito'] as $id => $cantidad) {
            $producto = $productoModel->getById($id);
            if ($producto) {
                $subtotal = $producto['precio'] * $cantidad;
                $total += $subtotal;
                $producto['cantidad'] = $cantidad;
                $producto['subtotal'] = $subtotal;
                $items[] = $producto;
            }
        }

        require_once '../app/views/layouts/header.php';
        require_once '../app/views/carrito/ver.php';
        require_once '../app/views/layouts/footer.php';
    }

    // Procesar el pedido guardándolo en la base de datos
    public function procesar() {
        if (empty($_SESSION['carrito'])) {
            header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/carrito/ver');
            return;
        }

        // Simplificación: Asumimos un cliente logueado (ej. cliente_id = 1)
        // En un caso real, obtendríamos el ID del cliente de $_SESSION['cliente_id']
        $cliente_id = 1; 
        
        $db = (new Database())->conn;
        $productoModel = new ProductoModel($db);
        $pedidoModel = new PedidoModel($db);
        $detalles = [];
        $total = 0;

        foreach ($_SESSION['carrito'] as $id => $cantidad) {
            $producto = $productoModel->getById($id);
            if ($producto) {
                $subtotal = $producto['precio'] * $cantidad;
                $total += $subtotal;
                $detalles[] = [
                    'producto_id' => $id,
                    'cantidad' => $cantidad,
                    'precio' => $producto['precio']
                ];
            }
        }

        if ($pedidoModel->create($cliente_id, $total, $detalles)) {
            $_SESSION['carrito'] = []; // Vaciar el carrito
            header('Location: /Lab_PhpMVCPDO_CrudTienda/tienda/public/pedido/index');
        } else {
            echo "Hubo un error al procesar el pedido.";
        }
    }
}
?>
