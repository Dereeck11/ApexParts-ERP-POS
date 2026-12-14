<?php
// models/Dashboard.php
class Dashboard {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    /**
     * Obtiene las métricas generales del sistema
     * Se asegura de excluir ventas ANULADAS y manejar nulos
     */
    public function getMetricas() {
        try {
            // 1. Total de productos
            $totalProductos = $this->db->query("SELECT COUNT(*) FROM productos")->fetchColumn() ?: 0;
            
            // 2. Alertas de stock bajo
            $stockBajo = $this->db->query("SELECT COUNT(*) FROM productos WHERE stock < stock_minimo")->fetchColumn() ?: 0;
            
            // 3. Ventas de hoy (Siguiendo la lógica de la clase Caja)
            $sqlVentas = "SELECT IFNULL(SUM(total), 0) FROM ventas 
                          WHERE DATE(fecha) = CURDATE() 
                          AND estado != 'ANULADA'";
            $ventasHoy = $this->db->query($sqlVentas)->fetchColumn();
            
            // 4. Total de usuarios y clientes activos
            $totalUsuarios = $this->db->query("SELECT COUNT(*) FROM usuarios")->fetchColumn() ?: 0;
            $totalClientes = $this->db->query("SELECT COUNT(*) FROM clientes WHERE estado = 'activo' OR estado IS NULL")->fetchColumn() ?: 0;

            return [
                'total_productos' => $totalProductos,
                'stock_bajo'      => $stockBajo,
                'ventas_hoy'      => $ventasHoy,
                'total_usuarios'  => $totalUsuarios,
                'total_clientes'  => $totalClientes
            ];

        } catch (PDOException $e) {
            return [
                'total_productos' => 0,
                'stock_bajo'      => 0,
                'ventas_hoy'      => 0,
                'total_usuarios'  => 0,
                'total_clientes'  => 0
            ];
        }
    }

    /**
     * Obtiene el historial de ventas de los últimos 7 días
     * Excluye facturas ANULADAS para un gráfico preciso
     */
    public function getVentasSemanales() {
        $sql = "SELECT 
                    CASE DAYOFWEEK(fecha) 
                        WHEN 1 THEN 'Dom' WHEN 2 THEN 'Lun' WHEN 3 THEN 'Mar' 
                        WHEN 4 THEN 'Mie' WHEN 5 THEN 'Jue' WHEN 6 THEN 'Vie' WHEN 7 THEN 'Sab' 
                    END as dia, 
                    IFNULL(SUM(total), 0) as total 
                FROM ventas 
                WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                  AND estado != 'ANULADA'
                GROUP BY DAYOFWEEK(fecha), dia 
                ORDER BY MIN(fecha) ASC";
        
        try {
            $stmt = $this->db->query($sql);
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $resultado ?: [];
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Obtiene los 5 productos más vendidos del mes
     */
    public function getTopProductos() {
        $sql = "SELECT p.nombre_producto AS nombre, SUM(dv.cantidad) as total_vendido
                FROM detalle_ventas dv
                JOIN productos p ON dv.id_producto = p.id_producto
                JOIN ventas v ON dv.id_venta = v.id_venta
                WHERE MONTH(v.fecha) = MONTH(CURDATE()) 
                  AND YEAR(v.fecha) = YEAR(CURDATE())
                  AND v.estado != 'ANULADA'
                GROUP BY p.id_producto, p.nombre_producto
                ORDER BY total_vendido DESC
                LIMIT 5";
        try {
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Obtiene los 5 clientes con mayor volumen de compra
     */
    public function getTopClientes() {
        $sql = "SELECT c.nombre_cliente, SUM(v.total) as total_gastado
                FROM ventas v
                JOIN clientes c ON v.id_cliente = c.id_cliente
                WHERE v.estado != 'ANULADA'
                GROUP BY c.id_cliente, c.nombre_cliente
                ORDER BY total_gastado DESC
                LIMIT 5";
        try {
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Compara ventas del mes actual vs mes anterior
     */
    public function getComparativaMensual() {
        try {
            $actual = $this->db->query("SELECT SUM(total) FROM ventas WHERE MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE()) AND estado != 'ANULADA'")->fetchColumn() ?: 0;
            $anterior = $this->db->query("SELECT SUM(total) FROM ventas WHERE MONTH(fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND estado != 'ANULADA'")->fetchColumn() ?: 0;
            
            $porcentaje = 0;
            if ($anterior > 0) {
                $porcentaje = (($actual - $anterior) / $anterior) * 100;
            }

            return [
                'actual' => $actual,
                'anterior' => $anterior,
                'porcentaje' => round($porcentaje, 2)
            ];
        } catch (PDOException $e) {
            return ['actual' => 0, 'anterior' => 0, 'porcentaje' => 0];
        }
    }
}
?>