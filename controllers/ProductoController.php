<?php
require_once 'models/Producto.php';
require_once 'models/MovimientoModel.php'; // Requerido para el historial

class ProductoController {
    private $model;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->model = new Producto($pdo);
    }

    public function index() {
        // ACCIÓN: ELIMINAR
        if (isset($_GET['eliminar'])) {
            // Validación: Asegurar que el ID sea un número válido
            $id_eliminar = filter_var($_GET['eliminar'], FILTER_VALIDATE_INT);
            if ($id_eliminar && $id_eliminar > 0) {
                $this->model->eliminar($id_eliminar);
                header("Location: productos?msj=eliminado");
            } else {
                header("Location: productos?error=id_invalido");
            }
            exit;
        }

        // ACCIÓN: GUARDAR O ACTUALIZAR
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            if (isset($_POST['btn_guardar']) || isset($_POST['btn_actualizar'])) {
                
                // Recolectar y sanear datos (Manteniendo tus nombres de variables)
                $nombre = htmlspecialchars(trim($_POST['nombre']));
                $precio = filter_var($_POST['precio'], FILTER_VALIDATE_FLOAT);
                $stock  = filter_var($_POST['stock'], FILTER_VALIDATE_INT);
                $description = htmlspecialchars(trim($_POST['description']));

                // Validación de campos obligatorios y valores lógicos
                if (empty($nombre) || $precio === false || $stock === false || $precio < 0 || $stock < 0) {
                    header("Location: productos?error=datos_invalidos");
                    exit;
                }

                if (isset($_POST['btn_guardar'])) {
                    // 1. Guardar el producto y obtener su ID
                    $id_nuevo = $this->model->guardar(
                        $nombre,
                        $precio,
                        $stock,
                        $description
                    );

                    if ($id_nuevo) {
                        // 2. Conectamos con el historial
                        $movModel = new MovimientoModel($this->pdo);
                        
                        // PARAMETROS: 1 = Darwin (Empleado) | 1 = Entrada (Tipo) | 1 = Compra (Motivo)
                        $movModel->registrarMovimientoAutomatico(
                            $id_nuevo, 
                            1, 
                            1, 
                            1, 
                            $stock, 
                            "Carga inicial: Registro de nuevo producto en ApexParts"
                        );
                    }
                } elseif (isset($_POST['btn_actualizar'])) {
                    $id_producto = filter_var($_POST['id_producto'], FILTER_VALIDATE_INT);
                    
                    if ($id_producto && $id_producto > 0) {
                        $this->model->actualizar(
                            $id_producto,
                            $nombre,
                            $precio,
                            $stock,
                            $description
                        );
                    }
                }
                
                header("Location: productos?msj=exito");
                exit;
            }
        }

        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : null;
        $listaProductos = $this->model->obtenerTodos($busqueda);
        
        include 'views/productos/index.php';
    }
}