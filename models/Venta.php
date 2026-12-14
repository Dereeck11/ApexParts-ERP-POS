<?php
class Venta {
    private $db; // Usaremos $db para evitar confusiones

    public function __construct($pdo) {
        // Esta línea es la que está fallando si no está exactamente así
        $this->db = $pdo; 
    }

    public function obtenerHistorial($busqueda = null) {
        // Aquí cambiamos $this->pdo por $this->db
        $sql = "SELECT v.id_venta, v.num_factura, v.fecha, v.total, v.estado, 
                       c.nombre_cliente, u.username as vendedor 
                FROM ventas v
                LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
                INNER JOIN usuarios u ON v.id_usuario = u.id_usuario";
        
        if ($busqueda) {
            $sql .= " WHERE v.num_factura LIKE :b OR c.nombre_cliente LIKE :b OR u.username LIKE :b";
        }
        
        $sql .= " ORDER BY v.fecha DESC";
        
        // Usamos $this->db que es donde guardamos la conexión
        $stmt = $this->db->prepare($sql);
        
        if ($busqueda) {
            $stmt->execute([':b' => "%$busqueda%"]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}