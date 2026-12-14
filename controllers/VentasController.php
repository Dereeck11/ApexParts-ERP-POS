<?php
require_once 'models/Venta.php';
require_once 'models/MovimientoModel.php';

class VentasController {
    private $pdo;
    private $ventaModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->ventaModel = new Venta($pdo);
    }

    public function index() {
        // Si viene una petición para guardar venta
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_guardar_venta'])) {
            
            // 1. Intentamos guardar la venta
            // Nota: Aquí deberías tener un método 'crearVenta' en tu modelo Venta
            $res = $this->ventaModel->crearVenta($_POST);

            if ($res) {
                // 2. Si la venta se creó, registramos el movimiento de SALIDA
                $movModel = new MovimientoModel($this->pdo);
                
                $datosMov = [
                    'id_producto' => $_POST['id_producto'],
                    'id_tipo_movimiento' => 2, // 2 suele ser SALIDA en tu DB
                    'cantidad' => $_POST['cantidad'],
                    'id_empleado' => $_SESSION['user_id'],
                    'id_motivo' => 1, // Motivo: Venta
                    'observacion' => "Salida por factura #" . $_POST['num_factura']
                ];

                $movModel->registrarMovimiento($datosMov);
                
                header("Location: factura?msj=exito");
            } else {
                header("Location: factura?msj=error");
            }
            exit();
        }

        // Mostrar el historial
        $busqueda = $_GET['buscar'] ?? null;
        $facturas = $this->ventaModel->obtenerHistorial($busqueda);
        
        apex_sidebar();
        require_once 'views/factura/index.php';
        apex_footer();
    }
}