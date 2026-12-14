<?php
require_once 'models/Caja.php';

class CajaController {
    private $modelo;

    public function __construct($pdo) {
        $this->modelo = new Caja($pdo);
    }

    public function index() {
        $resumen = $this->modelo->obtenerResumenDia();
        $arqueos = $this->modelo->obtenerHistorialArqueos(50);
        $exito = isset($_SESSION['cierre_exitoso']) ? $_SESSION['cierre_exitoso'] : false;
        unset($_SESSION['cierre_exitoso']);
        require_once 'views/caja/index.php';
    }

    public function cerrar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // 1. Validación: Verificar que el campo existe y no esté vacío
            if (!isset($_POST['monto_real']) || $_POST['monto_real'] === '') {
                $error = "El monto real es obligatorio para cerrar la caja.";
                $resumen = $this->modelo->obtenerResumenDia();
                $arqueos = $this->modelo->obtenerHistorialArqueos(50);
                require_once 'views/caja/index.php';
                return;
            }

            // 2. Validación: Asegurar que sea un valor numérico y no sea negativo
            $monto_real = $_POST['monto_real'];
            if (!is_numeric($monto_real) || $monto_real < 0) {
                $error = "El monto ingresado debe ser un número válido mayor o igual a cero.";
                $resumen = $this->modelo->obtenerResumenDia();
                $arqueos = $this->modelo->obtenerHistorialArqueos(50);
                require_once 'views/caja/index.php';
                return;
            }

            // 3. Validación de sesión: Verificar que el ID de usuario existe
            if (!isset($_SESSION['user_id'])) {
                header("Location: login");
                exit();
            }

            $resumen = $this->modelo->obtenerResumenDia();
            $esperado = $resumen['total_ventas'] ?? 0;
            $diferencia = $monto_real - $esperado;
            $id_usuario = $_SESSION['user_id'];

            if ($this->modelo->guardarCierre($monto_real, $diferencia, $id_usuario)) {
                $_SESSION['cierre_exitoso'] = true;
                header("Location: index.php?url=dashboard");
                exit();
            } else {
                $error = "Ocurrió un error al guardar el cierre en la base de datos.";
                $resumen = $this->modelo->obtenerResumenDia();
                $arqueos = $this->modelo->obtenerHistorialArqueos(50);
                require_once 'views/caja/index.php';
            }
        }
    }

    public function diagnosticar() {
        $tablaExiste = $this->modelo->verificarTablaArqueos();
        $totalArqueos = 0;
        
        if ($tablaExiste) {
            $totalArqueos = $this->modelo->contarArqueos();
        }
        
        $resultado = [
            'tabla_existe' => $tablaExiste,
            'total_arqueos' => $totalArqueos,
            'mensaje' => $tablaExiste 
                ? "La tabla arqueos_caja existe y contiene {$totalArqueos} registros."
                : "La tabla arqueos_caja no existe. Se creará automáticamente."
        ];
        
        require_once 'views/caja/diagnostic.php';
    }
}
?>