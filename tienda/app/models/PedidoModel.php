<?php
class PedidoModel {
    private $conn;
    private $table_name = "pedidos";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT p.*, c.nombre as cliente_nombre FROM " . $this->table_name . " p JOIN clientes c ON p.cliente_id = c.id ORDER BY p.fecha DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT p.*, c.nombre as cliente_nombre FROM " . $this->table_name . " p JOIN clientes c ON p.cliente_id = c.id WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDetalles($pedido_id) {
        $query = "SELECT dp.*, p.nombre as producto_nombre FROM detalle_pedido dp JOIN productos p ON dp.producto_id = p.id WHERE dp.pedido_id = :pedido_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':pedido_id', $pedido_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($cliente_id, $total, $detalles) {
        try {
            $this->conn->beginTransaction();

            $query = "INSERT INTO " . $this->table_name . " (cliente_id, fecha, total) VALUES (:cliente_id, NOW(), :total)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cliente_id', $cliente_id);
            $stmt->bindParam(':total', $total);
            $stmt->execute();

            $pedido_id = $this->conn->lastInsertId();

            $queryDetalle = "INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio) VALUES (:pedido_id, :producto_id, :cantidad, :precio)";
            $stmtDetalle = $this->conn->prepare($queryDetalle);

            foreach ($detalles as $detalle) {
                $stmtDetalle->bindParam(':pedido_id', $pedido_id);
                $stmtDetalle->bindParam(':producto_id', $detalle['producto_id']);
                $stmtDetalle->bindParam(':cantidad', $detalle['cantidad']);
                $stmtDetalle->bindParam(':precio', $detalle['precio']);
                $stmtDetalle->execute();

                // Actualizar stock
                $queryStock = "UPDATE productos SET stock = stock - :cantidad WHERE id = :producto_id";
                $stmtStock = $this->conn->prepare($queryStock);
                $stmtStock->bindParam(':cantidad', $detalle['cantidad']);
                $stmtStock->bindParam(':producto_id', $detalle['producto_id']);
                $stmtStock->execute();
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>
