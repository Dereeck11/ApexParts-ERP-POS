<?php
// models/Log.php
class Log {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    /**
     * Registra una acción en la base de datos
     */
    public function registrar($id_usuario, $accion, $detalle) {
        try {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $sql = "INSERT INTO logs_actividad (id_usuario, accion, detalle, ip) 
                    VALUES (:id_u, :acc, :det, :ip)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id_u', $id_usuario, PDO::PARAM_INT);
            $stmt->bindValue(':acc', $accion, PDO::PARAM_STR);
            $stmt->bindValue(':det', $detalle, PDO::PARAM_STR);
            $stmt->bindValue(':ip', $ip, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en Registro de Log: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene los últimos logs para visualización (opcional)
     */
    public function obtenerUltimos($limite = 50) {
        try {
            $sql = "SELECT l.*, u.nombre_completo 
                    FROM logs_actividad l
                    JOIN usuarios u ON l.id_usuario = u.id_usuario
                    ORDER BY l.fecha DESC LIMIT :lim";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':lim', (int)$limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
