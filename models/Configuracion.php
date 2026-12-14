<?php
/**
 * Model: Configuracion
 * Gestiona los datos de la empresa y los datos fiscales SAR
 * que aparecen en cada factura impresa.
 */
class Configuracion {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    /**
     * Obtiene la única fila de configuración (id = 1).
     * Retorna array asociativo o false si no existe.
     */
    public function obtener() {
        $stmt = $this->db->query("SELECT * FROM configuracion WHERE id = 1 LIMIT 1");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Guarda/actualiza los datos de configuración.
     * @param array $datos Claves: nombre_empresa, rtn, direccion, telefono,
     *                             cai, rango_inicial, rango_final, fecha_limite
     * @return bool
     */
    public function guardar(array $datos): bool {
        $sql = "UPDATE configuracion
                SET nombre_empresa  = ?,
                    rtn             = ?,
                    direccion       = ?,
                    telefono        = ?,
                    cai             = ?,
                    rango_inicial   = ?,
                    rango_final     = ?,
                    fecha_limite    = ?
                WHERE id = 1";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $datos['nombre_empresa'],
            $datos['rtn'],
            $datos['direccion'],
            $datos['telefono'],
            $datos['cai'],
            $datos['rango_inicial'],
            $datos['rango_final'],
            $datos['fecha_limite'],
        ]);
    }
}
