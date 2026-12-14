<?php
class Producto {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    /**
     * Obtiene todos los productos o filtra por nombre.
     */
    public function obtenerTodos($busqueda = null) {
        try {
            if ($busqueda) {
                $sql = "SELECT * FROM productos WHERE nombre_producto LIKE :buscar ORDER BY id_producto DESC";
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':buscar', '%' . $busqueda . '%', PDO::PARAM_STR);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            return $this->db->query("SELECT * FROM productos ORDER BY id_producto DESC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerTodos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene un solo producto por su ID.
     */
    public function obtenerPorId($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM productos WHERE id_producto = ?");
            $stmt->execute([(int)$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Registra un nuevo producto y devuelve el ID generado.
     */
    public function guardar($nombre, $precio, $stock, $descripcion) {
        try {
            $sku = "REP-" . strtoupper(substr(uniqid(), -5)); 
            $sql = "INSERT INTO productos (nombre_producto, precio, stock, descripcion, sku) VALUES (:nom, :pre, :sto, :des, :sku)";
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':nom', trim($nombre), PDO::PARAM_STR);
            $stmt->bindValue(':pre', $precio, PDO::PARAM_STR); // Decimales como STR para precisión PDO
            $stmt->bindValue(':sto', (int)$stock, PDO::PARAM_INT);
            $stmt->bindValue(':des', trim($descripcion), PDO::PARAM_STR);
            $stmt->bindValue(':sku', $sku, PDO::PARAM_STR);

            $resultado = $stmt->execute();
            return $resultado ? $this->db->lastInsertId() : false; 
        } catch (PDOException $e) {
            error_log("Error al guardar producto: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza los datos generales de un producto.
     */
    public function actualizar($id, $nombre, $precio, $stock, $descripcion) {
        try {
            $sql = "UPDATE productos SET nombre_producto = :nom, precio = :pre, stock = :sto, descripcion = :des WHERE id_producto = :id";
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':nom', trim($nombre), PDO::PARAM_STR);
            $stmt->bindValue(':pre', $precio, PDO::PARAM_STR);
            $stmt->bindValue(':sto', (int)$stock, PDO::PARAM_INT);
            $stmt->bindValue(':des', trim($descripcion), PDO::PARAM_STR);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Elimina un producto por su ID.
     */
    public function eliminar($id) {
        try {
            $sql = "DELETE FROM productos WHERE id_producto = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(1, (int)$id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Cuenta alertas solo cuando el stock es MENOR que el mínimo.
     */
    public function contarAlertasStock() {
        try {
            $sql = "SELECT COUNT(*) as total FROM productos WHERE stock < stock_minimo";
            $stmt = $this->db->query($sql);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Retorna la lista de repuestos que necesitan reabastecimiento.
     */
    public function listarAlertasStock() {
        try {
            $sql = "SELECT * FROM productos WHERE stock < stock_minimo ORDER BY stock ASC";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Descuenta la cantidad vendida del stock actual.
     */
    public function descontarStock($id_producto, $cantidad_vendida) {
        try {
            $sql = "UPDATE productos SET stock = stock - :cant WHERE id_producto = :id AND stock >= :cant";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':cant', (int)$cantidad_vendida, PDO::PARAM_INT);
            $stmt->bindValue(':id', (int)$id_producto, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Verifica si existe disponibilidad física antes de procesar una venta.
     */
    public function validarStock($id_producto, $cantidad_solicitada) {
        $producto = $this->obtenerPorId($id_producto);
        return ($producto && (int)$producto['stock'] >= (int)$cantidad_solicitada);
    }

    /**
     * Ajuste manual de stock tras auditoría.
     */
    public function actualizarStock($id, $cantidad) {
        try {
            $sql = "UPDATE productos SET stock = :stock WHERE id_producto = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':stock', (int)$cantidad, PDO::PARAM_INT);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Alias para obtener todos los productos usado por el módulo de movimientos.
     */
    public function listarProductos() {
        return $this->obtenerTodos();
    }
}