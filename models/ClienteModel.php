<?php
// models/ClienteModel.php
class ClienteModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo; 
    }

    /**
     * Lista todos los clientes con búsqueda
     */
    public function listarClientes($busqueda = "") {
        try {
            // Intentamos obtener solo los activos por defecto si existe la columna
            $sql = "SELECT * FROM clientes WHERE (estado = 'activo' OR estado IS NULL)";
            if (!empty($busqueda)) {
                $sql .= " AND (nombre_cliente LIKE :busq OR dni_rtn LIKE :busq OR telefono LIKE :busq)";
            }
            $sql .= " ORDER BY id_cliente DESC";
            
            try {
                $stmt = $this->db->prepare($sql);
                if (!empty($busqueda)) {
                    $stmt->bindValue(':busq', "%$busqueda%", PDO::PARAM_STR);
                }
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Fallback si la columna 'estado' no existe
                $sql = "SELECT * FROM clientes";
                if (!empty($busqueda)) {
                    $sql .= " WHERE nombre_cliente LIKE :busq OR dni_rtn LIKE :busq OR telefono LIKE :busq";
                }
                $sql .= " ORDER BY id_cliente DESC";
                $stmt = $this->db->prepare($sql);
                if (!empty($busqueda)) {
                    $stmt->bindValue(':busq', "%$busqueda%", PDO::PARAM_STR);
                }
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            error_log("Error en listarClientes: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Valida si un RTN ya existe en el sistema
     * Se asegura de limpiar espacios para evitar falsos positivos
     * Si el sistema usa borrado lógico, solo busca los activos
     */
    private function rtnExiste($rtn, $id_excluir = null) {
        try {
            $rtn = trim($rtn);
            
            // Intentamos verificar si existe la columna 'estado' para filtrar por activos
            // Si la consulta falla, es que la columna no existe en este esquema.
            $sql = "SELECT COUNT(*) FROM clientes WHERE dni_rtn = :rtn";
            if ($id_excluir) {
                $sql .= " AND id_cliente != :id";
            }
            
            // Intentamos agregar el filtro de estado de forma segura
            // (Si falla por no existir la columna, el catch manejará la consulta sin estado)
            $sql_with_status = $sql . " AND (estado = 'activo' OR estado IS NULL)";
            
            try {
                $stmt = $this->db->prepare($sql_with_status);
                $stmt->bindValue(':rtn', $rtn, PDO::PARAM_STR);
                if ($id_excluir) {
                    $stmt->bindValue(':id', (int)$id_excluir, PDO::PARAM_INT);
                }
                $stmt->execute();
                return $stmt->fetchColumn() > 0;
            } catch (PDOException $e) {
                // Si falla la consulta con 'estado', usamos la básica
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':rtn', $rtn, PDO::PARAM_STR);
                if ($id_excluir) {
                    $stmt->bindValue(':id', (int)$id_excluir, PDO::PARAM_INT);
                }
                $stmt->execute();
                return $stmt->fetchColumn() > 0;
            }
        } catch (PDOException $e) {
            error_log("Error en rtnExiste: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Inserta un nuevo cliente
     */
    public function insertar($datos) {
        try {
            // Validar RTN duplicado (solo entre los activos)
            if ($this->rtnExiste($datos['dni_rtn'])) {
                return "error_duplicado";
            }

            // --- Lógica de Reactivación (Soft-delete) ---
            // Si el cliente ya existe pero está inactivo, lo reactivamos con los nuevos datos
            try {
                $stmt_check = $this->db->prepare("SELECT id_cliente FROM clientes WHERE dni_rtn = :rtn AND estado = 'inactivo'");
                $stmt_check->bindValue(':rtn', trim($datos['dni_rtn']), PDO::PARAM_STR);
                $stmt_check->execute();
                $cliente_inactivo = $stmt_check->fetch();

                if ($cliente_inactivo) {
                    $sql_reactivar = "UPDATE clientes SET 
                                        nombre_cliente = :nombre, 
                                        telefono = :telefono, 
                                        estado = 'activo' 
                                      WHERE id_cliente = :id";
                    $stmt_reactivar = $this->db->prepare($sql_reactivar);
                    $stmt_reactivar->bindValue(':nombre', trim($datos['nombre_cliente']), PDO::PARAM_STR);
                    $stmt_reactivar->bindValue(':telefono', trim($datos['telefono']), PDO::PARAM_STR);
                    $stmt_reactivar->bindValue(':id', $cliente_inactivo['id_cliente'], PDO::PARAM_INT);
                    return $stmt_reactivar->execute();
                }
            } catch (PDOException $e) {
                // Si falla es que probablemente no existe la columna 'estado', procedemos con inserción normal
            }

            // Inserción normal
            $sql = "INSERT INTO clientes (nombre_cliente, dni_rtn, telefono) VALUES (:nombre, :rtn, :telefono)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':nombre', trim($datos['nombre_cliente']), PDO::PARAM_STR);
            $stmt->bindValue(':rtn', trim($datos['dni_rtn']), PDO::PARAM_STR);
            $stmt->bindValue(':telefono', trim($datos['telefono']), PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en Insertar Cliente: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Edita un cliente
     */
    public function editar($datos) {
        try {
            // Validar que el RTN no pertenezca a OTRO cliente
            if ($this->rtnExiste($datos['dni_rtn'], $datos['id_cliente'])) {
                return "error_duplicado";
            }

            $sql = "UPDATE clientes SET 
                    nombre_cliente = :nombre, 
                    dni_rtn = :rtn, 
                    telefono = :telefono
                    WHERE id_cliente = :id_cliente";
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':nombre', trim($datos['nombre_cliente']), PDO::PARAM_STR);
            $stmt->bindValue(':rtn', trim($datos['dni_rtn']), PDO::PARAM_STR);
            $stmt->bindValue(':telefono', trim($datos['telefono']), PDO::PARAM_STR);
            $stmt->bindValue(':id_cliente', (int)$datos['id_cliente'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) { 
            error_log("Error en Editar Cliente: " . $e->getMessage());
            return false; 
        }
    }

    /**
     * Elimina un cliente.
     * Intenta un borrado lógico (estado='inactivo') si la columna existe,
     * de lo contrario realiza un borrado físico.
     */
    public function eliminar($id) {
        try {
            // Intentamos borrado lógico primero
            try {
                $stmt = $this->db->prepare("UPDATE clientes SET estado = 'inactivo' WHERE id_cliente = :id");
                $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0) {
                    return true;
                }
            } catch (PDOException $e) {
                // Si falla (ej. no existe la columna 'estado'), procedemos al borrado físico
            }

            // Borrado físico
            $stmt = $this->db->prepare("DELETE FROM clientes WHERE id_cliente = :id");
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            $resultado = $stmt->execute();
            return ($resultado && $stmt->rowCount() > 0);
        } catch (PDOException $e) {
            error_log("Error al eliminar cliente ID $id: " . $e->getMessage());
            return false; 
        }
    }

    /**
     * Obtiene un cliente por ID
     */
    public function obtenerPorId($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM clientes WHERE id_cliente = :id");
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener cliente ID $id: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene reporte de ventas por periodo
     */
    public function reporteVentasPorPeriodo($fecha_inicio, $fecha_fin, $id_usuario = null) {
        try {
            $sql = "SELECT 
                        v.id_venta,
                        v.fecha,
                        v.total,
                        u.nombre_completo as vendedor,
                        c.nombre_cliente as cliente,
                        c.dni_rtn as rtn_cliente,
                        COUNT(d.id_detalle_venta) as cantidad_productos
                    FROM ventas v
                    INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
                    INNER JOIN detalle_ventas d ON v.id_venta = d.id_venta
                    LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
                    WHERE v.fecha BETWEEN :fecha_inicio AND :fecha_fin
                    AND v.estado != 'ANULADA'";
            
            if ($id_usuario) {
                $sql .= " AND v.id_usuario = :id_usuario";
            }
            
            $sql .= " GROUP BY v.id_venta
                     ORDER BY v.fecha DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':fecha_inicio', $fecha_inicio, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_fin', $fecha_fin, PDO::PARAM_STR);
            
            if ($id_usuario) {
                $stmt->bindValue(':id_usuario', (int)$id_usuario, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en reporteVentasPorPeriodo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Resumen de ventas por usuario con cálculo de comisiones
     */
    public function resumenVentasPorUsuario($fecha_inicio, $fecha_fin, $id_usuario = null) {
        try {
            $sql = "SELECT 
                        u.id_usuario,
                        u.nombre_completo,
                        COUNT(v.id_venta) as total_facturas,
                        SUM(v.total) as monto_total
                    FROM usuarios u
                    INNER JOIN ventas v ON u.id_usuario = v.id_usuario
                    WHERE v.fecha BETWEEN :fecha_inicio AND :fecha_fin
                    AND v.estado != 'ANULADA'";
            
            if ($id_usuario) {
                $sql .= " AND v.id_usuario = :id_usuario";
            }
            
            $sql .= " GROUP BY u.id_usuario, u.nombre_completo";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':fecha_inicio', $fecha_inicio);
            $stmt->bindValue(':fecha_fin', $fecha_fin);
            
            if ($id_usuario) {
                $stmt->bindValue(':id_usuario', (int)$id_usuario, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            $resumen = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Calcular comisiones basadas en volumen de venta (Lógica de negocio)
            foreach ($resumen as &$r) {
                $monto = $r['monto_total'];
                $porcentaje = 0;

                if ($monto > 50000) {
                    $porcentaje = 0.05; // 5% si vende más de 50k
                } elseif ($monto > 20000) {
                    $porcentaje = 0.03; // 3% si vende más de 20k
                } elseif ($monto > 5000) {
                    $porcentaje = 0.01; // 1% si vende más de 5k
                }

                $r['comision_porcentaje'] = $porcentaje * 100;
                $r['comision_monto'] = $monto * $porcentaje;
            }

            return $resumen;
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>
