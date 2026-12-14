<?php
class Caja {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
        $this->crearTablaArqueosSiNoExiste();
    }

    /**
     * Obtiene el resumen del día excluyendo facturas ANULADAS
     */
    public function obtenerResumenDia() {
        $sql = "SELECT 
                    IFNULL(SUM(total), 0)     AS total_ventas,
                    COUNT(id_venta)           AS num_ventas
                FROM ventas
                WHERE DATE(fecha) = CURDATE()
                  AND estado != 'ANULADA'";
        try {
            $stmt = $this->db->query($sql);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return [
                'total_ventas' => $resultado['total_ventas'] ?? 0,
                'num_ventas'   => $resultado['num_ventas']   ?? 0
            ];
        } catch (PDOException $e) {
            return ['total_ventas' => 0, 'num_ventas' => 0];
        }
    }

    /**
     * Guarda el cierre de caja (monto_sistema excluye anuladas)
     */
    public function guardarCierre($monto_real, $diferencia, $id_usuario) {
        $sql = "INSERT INTO arqueos_caja 
                    (fecha_arqueo, hora_arqueo, monto_sistema, monto_real, diferencia, id_usuario)
                VALUES (
                    CURDATE(),
                    CURTIME(),
                    (SELECT IFNULL(SUM(total), 0) FROM ventas
                     WHERE DATE(fecha) = CURDATE() AND estado != 'ANULADA'),
                    :monto_real,
                    :diferencia,
                    :id_usuario
                )";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':monto_real', $monto_real,        PDO::PARAM_STR);
            $stmt->bindValue(':diferencia', $diferencia,        PDO::PARAM_STR);
            $stmt->bindValue(':id_usuario', (int)$id_usuario,   PDO::PARAM_INT);
            $result = $stmt->execute();
            return $result;
        } catch (PDOException $e) {
            error_log("ERROR en guardarCierre: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene el historial de arqueos de caja
     */
    public function obtenerHistorialArqueos($limit = 50) {
        $sql = "SELECT ac.*, u.nombre_completo as nombre_usuario
                FROM arqueos_caja ac
                LEFT JOIN usuarios u ON ac.id_usuario = u.id_usuario
                ORDER BY ac.fecha_arqueo DESC, ac.id_arqueo DESC
                LIMIT :limit";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            error_log("ERROR en obtenerHistorialArqueos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Verifica si la tabla arqueos_caja existe
     */
    public function verificarTablaArqueos() {
        $sql = "SHOW TABLES LIKE 'arqueos_caja'";
        try {
            $stmt = $this->db->query($sql);
            $result = $stmt->fetch();
            return $result !== false;
        } catch (PDOException $e) {
            error_log("ERROR verificando tabla arqueos_caja: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Cuenta los arqueos en la tabla
     */
    public function contarArqueos() {
        $sql = "SELECT COUNT(*) as total FROM arqueos_caja";
        try {
            $stmt = $this->db->query($sql);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("ERROR contando arqueos: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Crea la tabla arqueos_caja si no existe
     */
    public function crearTablaArqueosSiNoExiste() {
        $sql = "CREATE TABLE IF NOT EXISTS arqueos_caja (
            id_arqueo INT AUTO_INCREMENT PRIMARY KEY,
            fecha_arqueo DATE NOT NULL,
            hora_arqueo TIME NOT NULL,
            monto_sistema DECIMAL(10,2) NOT NULL,
            monto_real DECIMAL(10,2) NOT NULL,
            diferencia DECIMAL(10,2) NOT NULL,
            id_usuario INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        try {
            $this->db->exec($sql);
            // Agregar columna hora_arqueo si la tabla ya existe pero no tiene la columna
            $this->agregarColumnaHoraSiNoExiste();
            return true;
        } catch (PDOException $e) {
            error_log("ERROR creando tabla arqueos_caja: " . $e->getMessage());
            return false;
        }
    }

    private function agregarColumnaHoraSiNoExiste() {
        try {
            $check = $this->db->query("SHOW COLUMNS FROM arqueos_caja LIKE 'hora_arqueo'");
            if ($check->rowCount() == 0) {
                $this->db->exec("ALTER TABLE arqueos_caja ADD COLUMN hora_arqueo TIME NOT NULL AFTER fecha_arqueo");
                error_log("Columna hora_arqueo agregada a arqueos_caja");
            }
        } catch (PDOException $e) {
            error_log("ERROR agregando columna hora_arqueo: " . $e->getMessage());
        }
    }
}
?>