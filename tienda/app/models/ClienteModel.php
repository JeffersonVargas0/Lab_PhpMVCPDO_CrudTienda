<?php
class ClienteModel {
    private $conn;
    private $table_name = "clientes";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($nombre, $email, $password, $direccion) {
        try {
            $query = "INSERT INTO " . $this->table_name . " (nombre, email, password, direccion) VALUES (:nombre, :email, :password, :direccion)";
            $stmt = $this->conn->prepare($query);
            
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $passwordHash);
            $stmt->bindParam(':direccion', $direccion);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry email
                return false;
            }
            throw $e;
        }
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $nombre, $email, $direccion) {
        $query = "UPDATE " . $this->table_name . " SET nombre = :nombre, email = :email, direccion = :direccion WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':direccion', $direccion);
        
        return $stmt->execute();
    }

    public function delete($id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Foreign Key constraint (pedidos)
                return false;
            }
            throw $e;
        }
    }
}
?>
