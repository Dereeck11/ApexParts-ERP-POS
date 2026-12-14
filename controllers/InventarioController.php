<?php
require_once 'models/Producto.php';

class InventarioController {
    private $modelo;
    private $db_conn; // Guardamos la conexión por seguridad

    public function __construct($db) {
        // Verificamos que $db sea realmente un objeto PDO
        if (!is_object($db)) {
            die("Error crítico: La conexión a la base de datos no es válida.");
        }
        $this->db_conn = $db;
        $this->modelo = new Producto($db);
    }

    public function index() {
        // 1. PROCESAR ACTUALIZACIÓN PRIMERO (Evita error de Headers already sent)
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_ajustar'])) {
            
            // Validación: Verificar que los campos existan en el POST
            if (isset($_POST['id_producto'], $_POST['nuevo_stock'])) {
                $id = $_POST['id_producto'];
                $nuevoStock = $_POST['nuevo_stock'];
                
                // Validamos que los datos sean numéricos y que el stock no sea negativo
                if (is_numeric($id) && is_numeric($nuevoStock)) {
                    $id = intval($id);
                    $nuevoStock = intval($nuevoStock);

                    if ($id > 0 && $nuevoStock >= 0) {
                        if ($this->modelo->actualizarStock($id, $nuevoStock)) {
                            // Redirigir de inmediato para limpiar el POST
                            header("Location: inventario?success=1");
                            exit();
                        }
                    } else {
                        // Error: El stock no puede ser menor a cero
                        header("Location: inventario?error=valor_invalido");
                        exit();
                    }
                }
            }
        }

        // 2. MANEJAR BÚSQUEDA
        // Sanitizamos la búsqueda con htmlspecialchars para evitar XSS al mostrarla en la vista
        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : null;

        // 3. OBTENER DATOS PARA LA TABLA
        // Asegúrate de que obtenerTodos() en el modelo Producto acepte el parámetro $busqueda
        $inventario = $this->modelo->obtenerTodos($busqueda);
        
        // 4. CARGAR LA VISTA
        require_once 'views/inventario/index.php';
    }
}
?>