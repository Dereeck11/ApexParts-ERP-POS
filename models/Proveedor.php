<?php
// models/Proveedor.php

class Proveedor {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function obtenerTodos($busqueda = null) {
        try {
            if ($busqueda) {
                $sql = "SELECT * FROM proveedores WHERE nombre_empresa LIKE :b OR rtn LIKE :b ORDER BY nombre_empresa ASC";
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':b', "%$busqueda%", PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $sql = "SELECT * FROM proveedores ORDER BY nombre_empresa ASC";
                $stmt = $this->db->prepare($sql);
                $stmt->execute();
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerTodos Proveedores: " . $e->getMessage());
            return [];
        }
    }

    public function guardar($nombre, $rtn, $telefono, $email, $direccion = null) {
        try {
            // Saneamiento básico de datos
            $nombre = htmlspecialchars(trim($nombre));
            $rtn = trim($rtn);
            $telefono = trim($telefono);
            $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);

            $sql = "INSERT INTO proveedores (nombre_empresa, rtn, telefono, email) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([$nombre, $rtn, $telefono, $email]);
        } catch (PDOException $e) {
            error_log("Error al guardar proveedor: " . $e->getMessage());
            return false;
        }
    }

    public function eliminar($id) {
        try {
            // Validación: Asegurar que el ID sea un entero positivo
            $id = (int)$id;
            if ($id <= 0) return false;

            $sql = "DELETE FROM proveedores WHERE id_proveedor = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar proveedor ID $id: " . $e->getMessage());
            return false;
        }
    }

    public function actualizar($id, $nombre, $rtn, $telefono, $email) {
        try {
            // Saneamiento de datos antes de la actualización
            $id = (int)$id;
            $nombre = htmlspecialchars(trim($nombre));
            $rtn = trim($rtn);
            $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);

            $sql = "UPDATE proveedores SET nombre_empresa = ?, rtn = ?, telefono = ?, email = ? WHERE id_proveedor = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$nombre, $rtn, $telefono, $email, $id]);
        } catch (PDOException $e) {
            error_log("Error al actualizar proveedor ID $id: " . $e->getMessage());
            return false;
        }
    }
}