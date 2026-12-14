<?php
require_once "Conexion.php";

class VentasModel {
    public static function mdlMostrarFacturas($tabla) {
        // Unimos ventas con clientes y usuarios para traer los nombres reales
        $stmt = Conexion::conectar()->prepare("
            SELECT 
                v.id_venta, 
                v.num_factura, 
                v.fecha, 
                v.total, 
                c.nombre_cliente, 
                u.nombre_completo AS vendedor
            FROM $tabla v
            INNER JOIN clientes c ON v.id_cliente = c.id_cliente
            INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
            ORDER BY v.fecha DESC
        ");

        $stmt->execute();
        return $stmt->fetchAll();
        $stmt->close();
        $stmt = null;
    }
}