<?php
require_once 'models/MovimientoModel.php';
require_once 'models/Producto.php';       
require_once 'models/EmpleadoModel.php';   

class MovimientosController {
    private $model;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->model = new MovimientoModel($pdo);
    }

    public function index() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_guardar_mov'])) {
            $res = $this->model->registrarMovimiento($_POST);
            header("Location: movimientos?msj=" . ($res ? 'exito' : 'error'));
            exit();
        }

        $busqueda = $_GET['buscar'] ?? "";
        $listaMovimientos = $this->model->listarMovimientos($busqueda);
        
        // --- AQUÍ EL CAMBIO CLAVE ---
        $prodModel = new Producto($this->pdo); // Usamos 'Producto' en lugar de 'ProductoModel'
        $empModel = new EmpleadoModel($this->pdo);
        
        $productos = $prodModel->listarProductos();
        $empleados = $empModel->listarEmpleados();
        $tipos = $this->model->listarTipos();      
        $motivos = $this->model->listarMotivos();  

        apex_sidebar();
        require_once 'views/movimientos/index.php';
        apex_footer();
    }
}