<?php
class MovimientoModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function listarMovimientos($busqueda = "") {
        try {
            $sql = "SELECT m.*, 
                           p.nombre_producto, 
                           e.nombre AS nombre_empleado, 
                           e.apellido AS apellido_empleado,
                           tm.nombre_tipo, 
                           mm.descripcion_motivo
                    FROM movimientos m
                    JOIN productos p ON m.id_producto = p.id_producto
                    JOIN empleados e ON m.id_empleado = e.id_empleado
                    JOIN tipos_movimiento tm ON m.id_tipo = tm.id_tipo
                    JOIN motivos_movimiento mm ON m.id_motivo = mm.id_motivo";
            
            if (!empty($busqueda)) {
                $sql .= " WHERE p.nombre_producto LIKE :b 
                           OR tm.nombre_tipo LIKE :b 
                           OR mm.descripcion_motivo LIKE :b";
            }
            
            $sql .= " ORDER BY m.fecha_movimiento DESC";

            $stmt = $this->db->prepare($sql);
            if (!empty($busqueda)) {
                $stmt->bindValue(':b', "%$busqueda%", PDO::PARAM_STR);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function registrarMovimiento($datos) {
        try {
            // --- VALIDACIONES DE INTEGRIDAD ---
            if (empty($datos['id_producto']) || empty($datos['id_tipo']) || empty($datos['cantidad'])) {
                throw new Exception("Datos obligatorios faltantes.");
            }

            if (!is_numeric($datos['cantidad']) || $datos['cantidad'] <= 0) {
                throw new Exception("La cantidad debe ser un número mayor a cero.");
            }

            $this->db->beginTransaction();

            // 1. Obtener información del producto (Stock actual) con Bloqueo de Fila (FOR UPDATE)
            $stmtProd = $this->db->prepare("SELECT stock FROM productos WHERE id_producto = ? FOR UPDATE");
            $stmtProd->execute([(int)$datos['id_producto']]);
            $producto = $stmtProd->fetch(PDO::FETCH_ASSOC);

            if (!$producto) throw new Exception("El producto no existe.");

            // 2. Obtener el nombre del tipo para decidir si es + o -
            $stmtTipo = $this->db->prepare("SELECT nombre_tipo FROM tipos_movimiento WHERE id_tipo = ?");
            $stmtTipo->execute([(int)$datos['id_tipo']]);
            $tipo = $stmtTipo->fetchColumn();

            if (!$tipo) throw new Exception("Tipo de movimiento inválido.");

            // --- VALIDACIÓN DE REGLA DE NEGOCIO (STOCK NEGATIVO) ---
            if ($tipo != 'Entrada' && $producto['stock'] < $datos['cantidad']) {
                throw new Exception("Stock insuficiente para realizar esta salida (Stock actual: " . $producto['stock'] . ")");
            }

            $operador = ($tipo == 'Entrada') ? "+" : "-";

            // 3. Insertar el movimiento con bindValue para tipos estrictos
            $sql = "INSERT INTO movimientos (id_producto, id_empleado, id_tipo, id_motivo, cantidad, observacion, fecha_movimiento) 
                    VALUES (:id_p, :id_e, :id_t, :id_m, :cant, :obs, NOW())";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id_p', (int)$datos['id_producto'], PDO::PARAM_INT);
            $stmt->bindValue(':id_e', (int)$datos['id_empleado'], PDO::PARAM_INT);
            $stmt->bindValue(':id_t', (int)$datos['id_tipo'], PDO::PARAM_INT);
            $stmt->bindValue(':id_m', (int)$datos['id_motivo'], PDO::PARAM_INT);
            $stmt->bindValue(':cant', (int)$datos['cantidad'], PDO::PARAM_INT);
            $stmt->bindValue(':obs', htmlspecialchars(trim($datos['observacion'])), PDO::PARAM_STR);
            $stmt->execute();

            // 4. Actualizar el stock asegurando que la operación sea segura
            $sqlStock = "UPDATE productos SET stock = stock $operador :cant WHERE id_producto = :id_p";
            $stmtStock = $this->db->prepare($sqlStock);
            $stmtStock->bindValue(':cant', (int)$datos['cantidad'], PDO::PARAM_INT);
            $stmtStock->bindValue(':id_p', (int)$datos['id_producto'], PDO::PARAM_INT);
            $stmtStock->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return $e->getMessage(); 
        }
    }

    public function registrarMovimientoAutomatico($id_p, $id_e, $id_t, $id_m, $cant, $obs) {
        try {
            if ($cant <= 0) return false;

            $sql = "INSERT INTO movimientos (id_producto, id_empleado, id_tipo, id_motivo, cantidad, observacion) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                (int)$id_p, 
                (int)$id_e, 
                (int)$id_t, 
                (int)$id_m, 
                (int)$cant, 
                htmlspecialchars(trim($obs))
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function listarTipos() {
        return $this->db->query("SELECT * FROM tipos_movimiento")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarMotivos() {
        return $this->db->query("SELECT * FROM motivos_movimiento")->fetchAll(PDO::FETCH_ASSOC);
    }
}