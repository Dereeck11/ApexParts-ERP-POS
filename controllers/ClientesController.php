<?php
require_once 'models/ClienteModel.php';

class ClientesController {
    private $model;

    public function __construct($pdo) {
        $this->db = $pdo;
        $this->model = new ClienteModel($pdo);
    }

    public function index() {
        // --- 1. LÓGICA DE ELIMINACIÓN ---
        if (isset($_GET['eliminar'])) {
            // Validación: Asegurar que el ID sea un número entero positivo
            $id = filter_var($_GET['eliminar'], FILTER_VALIDATE_INT);
            
            if ($id && $id > 0) {
                if ($this->model->eliminar($id)) {
                    header("Location: clientes?msj=eliminado");
                } else {
                    header("Location: clientes?error=no_eliminado");
                }
            } else {
                header("Location: clientes?error=id_invalido");
            }
            exit();
        }

        // --- 2. LÓGICA DE GUARDAR / EDITAR (POST) ---
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // Recolectar y sanitizar datos
            $nombre_cliente = htmlspecialchars(trim($_POST['nombre_cliente']));
            $dni_rtn = trim($_POST['dni_rtn']);
            $telefono = htmlspecialchars(trim($_POST['telefono']));

            // VALIDACIÓN DE SERVIDOR: Campos obligatorios
            if (empty($nombre_cliente) || empty($dni_rtn)) {
                header("Location: clientes?error=campos_vacios");
                exit();
            }

            // Validar formato de RTN (Honduras: 0000-0000-00000 o con un dígito más para empresas)
            // Aceptamos 14 o 15 dígitos con guiones
            if (!preg_match('/^\d{4}-\d{4}-\d{5,6}$/', $dni_rtn)) {
                header("Location: clientes?error=rtn_formato");
                exit();
            }

            $datos = [
                'nombre_cliente' => $nombre_cliente,
                'dni_rtn' => $dni_rtn,
                'telefono' => $telefono
            ];

            $resultado = false;

            if (isset($_POST['btn_guardar_cliente'])) {
                $resultado = $this->model->insertar($datos);
            } elseif (isset($_POST['btn_editar_cliente'])) {
                // Validación extra: Asegurar que el ID del cliente a editar sea válido
                $id_cliente_edit = isset($_POST['id_cliente']) ? intval($_POST['id_cliente']) : 0;
                if ($id_cliente_edit > 0) {
                    $datos['id_cliente'] = $id_cliente_edit;
                    $resultado = $this->model->editar($datos);
                } else {
                    header("Location: clientes?error=id_invalido");
                    exit();
                }
            }

            // MANEJO DE RESULTADOS
            if ($resultado === "error_duplicado") {
                header("Location: clientes?error=duplicado");
            } elseif ($resultado === true) {
                header("Location: clientes?msj=exito");
            } else {
                header("Location: clientes?error=desconocido");
            }
            exit();
        }

        // --- 3. CARGA DE DATOS PARA LA VISTA ---
        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : "";
        
        $listaClientes = $this->model->listarClientes($busqueda);

        apex_sidebar();
        require_once 'views/clientes/index.php';
        apex_footer();
    }

    /**
     * Reporte de ventas por periodo y usuario
     */
    public function reporteVentas() {
        $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-t');
        $id_usuario = $_GET['id_usuario'] ?? null;

        // Cargar lista de vendedores para el filtro
        require_once 'models/Usuario.php';
        $userModel = new Usuario($this->db);
        $listaVendedores = $userModel->obtenerTodos();

        $ventas = $this->model->reporteVentasPorPeriodo($fecha_inicio, $fecha_fin, $id_usuario);
        $resumen = $this->model->resumenVentasPorUsuario($fecha_inicio, $fecha_fin, $id_usuario);

        apex_sidebar();
        require_once 'views/reportes/ventas.php';
        apex_footer();
    }

}
?>
