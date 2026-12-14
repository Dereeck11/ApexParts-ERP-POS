<?php
// models/EmpleadoModel.php
class EmpleadoModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo; 
    }

    /**
     * Lista todos los empleados con JOIN a puestos y estados
     */
    public function listarEmpleados($busqueda = "") {
        try {
            $sql = "SELECT e.*, p.nombre_puesto AS cargo, s.nombre_estado AS estado 
                    FROM empleados e
                    LEFT JOIN puestos p ON e.id_puesto = p.id_puesto
                    LEFT JOIN estados_empleado s ON e.id_estado = s.id_estado";
            
            if (!empty($busqueda)) {
                $sql .= " WHERE e.nombre LIKE :b 
                          OR e.apellido LIKE :b 
                          OR e.identidad LIKE :b 
                          OR p.nombre_puesto LIKE :b";
            }
            
            $sql .= " ORDER BY e.id_empleado DESC";

            $stmt = $this->db->prepare($sql);
            if (!empty($busqueda)) {
                $stmt->bindValue(':b', "%$busqueda%", PDO::PARAM_STR);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarEmpleados: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Valida si una identidad ya existe en la base de datos
     */
    private function identidadExiste($identidad, $id_excluir = null) {
        try {
            $sql = "SELECT COUNT(*) FROM empleados WHERE identidad = :ide";
            if ($id_excluir) {
                $sql .= " AND id_empleado != :id";
            }
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':ide', $identidad, PDO::PARAM_STR);
            if ($id_excluir) {
                $stmt->bindValue(':id', (int)$id_excluir, PDO::PARAM_INT);
            }
            $stmt->execute();
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Inserta un nuevo empleado con validaciones
     */
    public function insertar($datos) {
        try {
            // 1. Validar identidad duplicada
            if ($this->identidadExiste($datos['identidad'])) {
                return "error_duplicado";
            }

            $sql = "INSERT INTO empleados (nombre, apellido, identidad, id_puesto, id_estado) 
                    VALUES (:nombre, :apellido, :identidad, :id_puesto, :id_estado)";
            $stmt = $this->db->prepare($sql);
            
            // 2. Ejecutar con vinculación explícita de tipos
            $stmt->bindValue(':nombre', trim($datos['nombre']), PDO::PARAM_STR);
            $stmt->bindValue(':apellido', trim($datos['apellido']), PDO::PARAM_STR);
            $stmt->bindValue(':identidad', trim($datos['identidad']), PDO::PARAM_STR);
            $stmt->bindValue(':id_puesto', (int)$datos['id_puesto'], PDO::PARAM_INT);
            $stmt->bindValue(':id_estado', (int)$datos['id_estado'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) { 
            error_log("Error en Insertar Empleado: " . $e->getMessage());
            return false; 
        }
    }

    /**
     * Edita un empleado con validaciones
     */
    public function editar($datos) {
        try {
            // 1. Validar que la nueva identidad no pertenezca a OTRO empleado
            if ($this->identidadExiste($datos['identidad'], $datos['id_empleado'])) {
                return "error_duplicado";
            }

            $sql = "UPDATE empleados SET 
                    nombre = :nombre, 
                    apellido = :apellido, 
                    identidad = :identidad, 
                    id_puesto = :id_puesto, 
                    id_estado = :id_estado 
                    WHERE id_empleado = :id_empleado";
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':nombre', trim($datos['nombre']), PDO::PARAM_STR);
            $stmt->bindValue(':apellido', trim($datos['apellido']), PDO::PARAM_STR);
            $stmt->bindValue(':identidad', trim($datos['identidad']), PDO::PARAM_STR);
            $stmt->bindValue(':id_puesto', (int)$datos['id_puesto'], PDO::PARAM_INT);
            $stmt->bindValue(':id_estado', (int)$datos['id_estado'], PDO::PARAM_INT);
            $stmt->bindValue(':id_empleado', (int)$datos['id_empleado'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) { 
            error_log("Error en Editar Empleado: " . $e->getMessage());
            return false; 
        }
    }

    /**
     * Elimina un empleado por su ID
     */
    public function eliminar($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM empleados WHERE id_empleado = :id");
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            $resultado = $stmt->execute();
            return ($resultado && $stmt->rowCount() > 0);
        } catch (PDOException $e) {
            error_log("Error al eliminar empleado ID $id: " . $e->getMessage());
            return false; 
        }
    }

    /**
     * Catálogos para los Selects
     */
    public function obtenerPuestos() {
        try {
            return $this->db->query("SELECT * FROM puestos ORDER BY nombre_puesto ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function obtenerEstados() {
        try {
            return $this->db->query("SELECT * FROM estados_empleado ORDER BY nombre_estado ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>