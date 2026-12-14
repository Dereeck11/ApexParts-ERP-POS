<?php
// models/Usuario.php
class Usuario {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // SOPORTE PARA LUPA: Busca por nombre_completo o username
    public function obtenerTodos($busqueda = null) {
        try {
            if ($busqueda) {
                $sql = "SELECT u.id_usuario, u.nombre_completo, u.username, u.id_rol, r.nombre_rol 
                        FROM usuarios u 
                        JOIN roles r ON u.id_rol = r.id_rol 
                        WHERE u.nombre_completo LIKE :buscar OR u.username LIKE :buscar
                        ORDER BY u.id_usuario ASC";
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':buscar', '%' . $busqueda . '%', PDO::PARAM_STR);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            $sql = "SELECT u.id_usuario, u.nombre_completo, u.username, u.id_rol, r.nombre_rol 
                    FROM usuarios u 
                    JOIN roles r ON u.id_rol = r.id_rol 
                    ORDER BY u.id_usuario ASC";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerTodos Usuarios: " . $e->getMessage());
            return [];
        }
    }

    public function registrar($nombre, $user, $password, $id_rol) {
        try {
            // Validación de password: No permitir registros sin contraseña
            if (empty($password)) return false;

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nombre_completo, username, password_hash, id_rol) 
                    VALUES (:nombre, :user, :pass, :rol)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':nombre', htmlspecialchars(trim($nombre)), PDO::PARAM_STR);
            $stmt->bindValue(':user', trim($user), PDO::PARAM_STR);
            $stmt->bindValue(':pass', $hash, PDO::PARAM_STR);
            $stmt->bindValue(':rol', (int)$id_rol, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al registrar usuario: " . $e->getMessage());
            return false;
        }
    }

    public function actualizar($id, $nombre, $user, $id_rol, $password = null) {
        try {
            $id = (int)$id;
            $id_rol = (int)$id_rol;
            $nombre = htmlspecialchars(trim($nombre));
            $user = trim($user);

            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE usuarios SET nombre_completo = :nom, username = :user, password_hash = :pass, id_rol = :rol WHERE id_usuario = :id";
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':pass', $hash, PDO::PARAM_STR);
            } else {
                $sql = "UPDATE usuarios SET nombre_completo = :nom, username = :user, id_rol = :rol WHERE id_usuario = :id";
                $stmt = $this->db->prepare($sql);
            }

            $stmt->bindValue(':nom', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':user', $user, PDO::PARAM_STR);
            $stmt->bindValue(':rol', $id_rol, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al actualizar usuario ID $id: " . $e->getMessage());
            return false;
        }
    }

    public function eliminar($id) {
        try {
            $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}