<?php
// index.php - Punto de entrada principal
require_once 'core/db.php';
require_once 'controllers/AuthController.php';
require_once 'models/Log.php';

// Configuración de errores para producción
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');

// Configuración de seguridad de sesión ANTES de iniciarla
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // Cambiar a 1 si usas HTTPS
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Lax');

// Iniciar sesión de forma centralizada
session_start();

// Regenerar ID de sesión periódicamente para evitar fijación de sesión
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 1800) { // Cada 30 minutos
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// Generar token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verificar CSRF en todas las peticiones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Para formularios estándar (x-www-form-urlencoded)
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Para peticiones AJAX/JSON (usando cabecera personalizada)
    if (empty($csrf_token)) {
        $headers = getallheaders();
        $csrf_token = $headers['X-CSRF-TOKEN'] ?? '';
    }

    if (empty($csrf_token) || $csrf_token !== $_SESSION['csrf_token']) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Token CSRF inválido o ausente.']);
        exit();
    }
}

$url = $_GET['url'] ?? 'login';
$auth = new AuthController($pdo);
$logger = new Log($pdo);

require_once __DIR__ . '/core/apex_layout.php';

$apex_spa_routes = [
    'dashboard', 'usuarios', 'empleados', 'clientes', 'proveedores', 'inventario', 'productos',
    'factura', 'reporte-ventas', 'cuadrar-caja', 'movimientos', 'ventas', 'configuracion',
];

$apex_wants_partial = isset($_GET['partial']) && $_GET['partial'] === '1'
    && isset($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strcasecmp((string) $_SERVER['HTTP_X_REQUESTED_WITH'], 'XMLHttpRequest') === 0
    && in_array($url, $apex_spa_routes, true);

// Lista de rutas públicas (accesibles sin login)
$rutas_publicas = ['login'];

// Verificar si la ruta es pública o si el usuario está logueado
if (!in_array($url, $rutas_publicas) && !isset($_SESSION['user_id'])) {
    if ($apex_wants_partial) {
        http_response_code(401);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['login' => true]);
        exit();
    }
    header("Location: login");
    exit();
}

$GLOBALS['APEX_PARTIAL'] = $apex_wants_partial && isset($_SESSION['user_id']);
if (!empty($GLOBALS['APEX_PARTIAL'])) {
    header('Content-Type: text/html; charset=UTF-8');
}

// Lógica de seguridad para el acceso al login directo
if ($url === 'login') {
    // Si el usuario ya está logueado, lo mandamos al dashboard
    if (isset($_SESSION['user_id'])) {
        header("Location: dashboard");
        exit();
    }
}

switch ($url) {
    case 'login':
        $auth->login();
        if (isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $logger->registrar($_SESSION['user_id'], 'INICIO_SESION', 'Usuario ingresó al sistema');
        }
        break;

    case 'logout':
        if (isset($_SESSION['user_id'])) {
            $logger->registrar($_SESSION['user_id'], 'CIERRE_SESION', 'Usuario salió del sistema');
        }
        $auth->logout();
        break;

    case 'dashboard':
        require_once 'models/Dashboard.php';
        $dashModel = new Dashboard($pdo);
        $metricas = $dashModel->getMetricas();
        $graficaVentas = $dashModel->getVentasSemanales();
        $topProductos = $dashModel->getTopProductos();
        $topClientes = $dashModel->getTopClientes();
        $comparativa = $dashModel->getComparativaMensual();
        apex_sidebar(); 
        require_once 'views/dashboard/home.php';
        if (isset($_SESSION['cierre_exitoso'])) {
            $logger->registrar($_SESSION['user_id'], 'CAJA_CERRADA', 'Caja cerrada con éxito');
            unset($_SESSION['cierre_exitoso']);
        }
        apex_footer();
        break;

    case 'usuarios':
        require_once 'models/Usuario.php';
        $userModel = new Usuario($pdo);

        if (isset($_GET['eliminar'])) {
            $userModel->eliminar($_GET['eliminar']);
            header("Location: usuarios"); 
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_usuario'] ?? null;
            $nom = htmlspecialchars(trim($_POST['nombre']));
            $usr = htmlspecialchars(trim($_POST['username']));
            $pass = $_POST['password'] ?? null;
            $rol = $_POST['rol'];

            if (isset($_POST['btn_guardar'])) {
                $userModel->registrar($nom, $usr, $pass, $rol);
            } elseif (isset($_POST['btn_editar'])) {
                $userModel->actualizar($id, $nom, $usr, $rol, $pass);
            }
            header("Location: usuarios"); 
            exit();
        }

        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : null;
        $listaUsuarios = $userModel->obtenerTodos($busqueda);
        apex_sidebar();
        require_once 'views/usuarios/index.php';
        apex_footer();
        break;

    case 'productos':
        require_once 'models/Producto.php';
        $prodModel = new Producto($pdo);

        if (isset($_GET['eliminar'])) {
            $prodModel->eliminar($_GET['eliminar']);
            header("Location: productos");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_producto'] ?? null;
            $nom = htmlspecialchars(trim($_POST['nombre']));
            $pre = filter_var($_POST['precio'], FILTER_VALIDATE_FLOAT);
            $sto = filter_var($_POST['stock'], FILTER_VALIDATE_INT);
            $des = htmlspecialchars(trim($_POST['description'] ?? '')); 

            if (isset($_POST['btn_guardar'])) {
                $prodModel->guardar($nom, $pre, $sto, $des);
            } elseif (isset($_POST['btn_actualizar'])) {
                $prodModel->actualizar($id, $nom, $pre, $sto, $des);
            }
            header("Location: productos");
            exit();
        }

        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : null;
        $listaProductos = $prodModel->obtenerTodos($busqueda);
        apex_sidebar();
        require_once 'views/productos/index.php';
        apex_footer();
        break;

    case 'proveedores':
        require_once 'models/Proveedor.php';
        $provModel = new Proveedor($pdo);

        if (isset($_GET['eliminar'])) {
            $provModel->eliminar($_GET['eliminar']);
            header("Location: proveedores");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_proveedor'] ?? null;
            $nom = htmlspecialchars(trim($_POST['nombre_empresa']));
            $rtn = htmlspecialchars(trim($_POST['rtn']));
            $tel = htmlspecialchars(trim($_POST['telefono']));
            $cor = filter_var(trim($_POST['email'] ?? $_POST['correo'] ?? ''), FILTER_SANITIZE_EMAIL); 
            $dir = htmlspecialchars(trim($_POST['direccion']));

            if (isset($_POST['btn_guardar'])) {
                $provModel->guardar($nom, $rtn, $tel, $cor, $dir);
            } elseif (isset($_POST['btn_actualizar'])) {
                $provModel->actualizar($id, $nom, $rtn, $tel, $cor, $dir);
            }
            header("Location: proveedores");
            exit();
        }

        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : null;
        $proveedores = $provModel->obtenerTodos($busqueda);
        apex_sidebar();
        require_once 'views/proveedores/index.php';
        apex_footer();
        break;

    case 'factura':
        apex_sidebar(); 
        require_once 'views/factura/index.php';
        apex_footer();
        break;

    case 'factura/finalizarVenta':
        session_start();
        if(!isset($_SESSION['user_id'])) { exit(json_encode(['status'=>'error','message'=>'Sesión expirada'])); }
        require_once 'controllers/FacturaController.php';
        $facturaCtrl = new FacturaController($pdo);
        $facturaCtrl->finalizarVenta(); 
        break;

    case 'factura/registrar-cliente':
        session_start();
        if(!isset($_SESSION['user_id'])) { exit(json_encode(['status'=>'error','message'=>'Sesión expirada'])); }
        require_once 'models/ClienteModel.php';
        $clienteModel = new ClienteModel($pdo);
        
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        $datos = [
            'nombre_cliente' => $data['nombre_cliente'] ?? '',
            'dni_rtn' => $data['dni_rtn'] ?? '',
            'telefono' => $data['telefono'] ?? ''
        ];
        
        if (empty($datos['nombre_cliente'])) {
            echo json_encode(['status' => 'error', 'message' => 'El nombre del cliente es obligatorio']);
            exit;
        }
        
        $resultado = $clienteModel->insertar($datos);
        
        if ($resultado === "error_duplicado") {
            echo json_encode(['status' => 'error', 'message' => 'El RTN ya está registrado']);
        } elseif ($resultado === true) {
            $id_nuevo = $pdo->lastInsertId();
            echo json_encode(['status' => 'success', 'message' => 'Cliente registrado', 'id_cliente' => $id_nuevo]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error al registrar cliente']);
        }
        exit;
        break;

    case 'inventario':
        require_once 'controllers/InventarioController.php';
        $controller = new InventarioController($pdo);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->index();
            exit();
        }

        apex_sidebar(); 
        $controller->index();
        apex_footer();
        break;

    case 'movimientos':
        require_once 'controllers/MovimientosController.php';
        $movCtrl = new MovimientosController($pdo);
        $movCtrl->index();
        break;

    case 'cuadrar-caja':
        require_once 'controllers/CajaController.php';
        $cajaCtrl = new CajaController($pdo);
        apex_sidebar();
        $cajaCtrl->index();
        apex_footer();
        break;

    case 'caja/cerrar':
        require_once 'controllers/CajaController.php';
        $cajaCtrl = new CajaController($pdo);
        $cajaCtrl->cerrar();
        break;

    case 'caja/diagnostic':
        require_once 'controllers/CajaController.php';
        $cajaCtrl = new CajaController($pdo);
        $cajaCtrl->diagnosticar();
        break;

    case 'empleados':
        require_once 'models/EmpleadoModel.php';
        $empModel = new EmpleadoModel($pdo);

        if (isset($_GET['eliminar'])) {
            $id = filter_var($_GET['eliminar'], FILTER_VALIDATE_INT);
            if ($id && $id > 0) {
                if ($empModel->eliminar($id)) {
                    header("Location: empleados?msj=eliminado");
                } else {
                    header("Location: empleados?error=no_eliminado");
                }
            } else {
                header("Location: empleados?error=id_invalido");
            }
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = [
                'nombre'    => htmlspecialchars(trim($_POST['nombre'])),
                'apellido'  => htmlspecialchars(trim($_POST['apellido'])),
                'identidad' => htmlspecialchars(trim($_POST['identidad'])),
                'id_puesto' => filter_var($_POST['id_puesto'], FILTER_VALIDATE_INT),
                'id_estado' => filter_var($_POST['id_estado'], FILTER_VALIDATE_INT)
            ];

            if (isset($_POST['btn_guardar_emp'])) {
                $empModel->insertar($datos);
            } elseif (isset($_POST['btn_editar_emp'])) {
                $datos['id_empleado'] = filter_var($_POST['id_empleado'], FILTER_VALIDATE_INT);
                $empModel->editar($datos);
            }
            header("Location: empleados");
            exit();
        }

        $listaPuestos = $pdo->query("SELECT * FROM puestos")->fetchAll(PDO::FETCH_ASSOC);
        $listaEstados = $pdo->query("SELECT * FROM estados_empleado")->fetchAll(PDO::FETCH_ASSOC);
        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : null;
        $listaEmpleados = $empModel->listarEmpleados($busqueda);
        apex_sidebar();
        require_once 'views/empleados/index.php';
        apex_footer();
        break;

    case 'clientes':
        require_once 'controllers/ClientesController.php';
        $clientesCtrl = new ClientesController($pdo);
        $clientesCtrl->index();
        break;

    case 'reporte-ventas':
        require_once 'controllers/ClientesController.php';
        $clientesCtrl = new ClientesController($pdo);
        $clientesCtrl->reporteVentas();
        break;

    case 'ventas':
        require_once 'models/Venta.php';
        $ventaModel = new Venta($pdo);
        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : null;
        $listaFacturas = $ventaModel->obtenerHistorial($busqueda);
        apex_sidebar();
        require_once 'views/ventas/historial.php';
        apex_footer();
        break;

    case 'obtener-detalle-venta':
        $idVenta = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        if (!$idVenta) exit('ID inválido');
        
        $stmt = $pdo->prepare("SELECT d.*, p.nombre_producto 
                               FROM detalle_ventas d 
                               INNER JOIN productos p ON d.id_producto = p.id_producto 
                               WHERE d.id_venta = :id");
        $stmt->execute([':id' => $idVenta]);
        $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $subtotalSinImpuesto = 0;

        echo '<table style="width: 100%; border-collapse: collapse; color: white;">
                <thead>
                    <tr style="color: #94a3b8; font-size: 0.8rem; border-bottom: 1px solid #334155;">
                        <th style="padding: 10px; text-align: left;">PRODUCTO</th>
                        <th style="padding: 10px; text-align: center;">CANT.</th>
                        <th style="padding: 10px; text-align: right;">PRECIO</th>
                        <th style="padding: 10px; text-align: right;">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>';

        foreach($detalles as $d) {
            $subtotalFila = $d['cantidad'] * $d['precio_unitario_aplicado'];
            $subtotalSinImpuesto += $subtotalFila;
            echo '<tr style="border-bottom: 1px solid #1e293b;">
                    <td style="padding: 12px 10px;">'.$d['nombre_producto'].'</td>
                    <td style="padding: 12px 10px; text-align: center;">'.$d['cantidad'].'</td>
                    <td style="padding: 12px 10px; text-align: right;">L. '.number_format($d['precio_unitario_aplicado'], 2).'</td>
                    <td style="padding: 12px 10px; text-align: right;">L. '.number_format($subtotalFila, 2).'</td>
                  </tr>';
        }

        $isv = $subtotalSinImpuesto * 0.15;
        $totalAPagar = $subtotalSinImpuesto + $isv;

        echo '</tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="padding: 15px 10px 5px 10px; text-align: right; color: #94a3b8;">Subtotal:</td>
                        <td style="padding: 15px 10px 5px 10px; text-align: right;">L. '.number_format($subtotalSinImpuesto, 2).'</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="padding: 5px 10px; text-align: right; color: #94a3b8;">ISV (15%):</td>
                        <td style="padding: 5px 10px; text-align: right;">L. '.number_format($isv, 2).'</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="padding: 15px 10px; text-align: right; font-weight: bold; color: #fff; font-size: 1rem;">TOTAL A PAGAR:</td>
                        <td style="padding: 15px 10px; text-align: right; color: #38bdf8; font-size: 1.3rem; font-weight: bold; border-top: 1px solid #334155;">
                            L. '.number_format($totalAPagar, 2).'
                        </td>
                    </tr>
                </tfoot>
              </table>';
        break;

    case 'anular-factura':
        $idVenta = $_GET['id'];
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT id_producto, cantidad FROM detalle_ventas WHERE id_venta = ?");
            $stmt->execute([$idVenta]);
            $productos = $stmt->fetchAll();
            foreach($productos as $p) {
                $upd = $pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id_producto = ?");
                $upd->execute([$p['cantidad'], $p['id_producto']]);
            }
            $updFactura = $pdo->prepare("UPDATE ventas SET estado = 'ANULADA' WHERE id_venta = ?");
            $updFactura->execute([$idVenta]);
            $pdo->commit();
            header("Location: ventas?msj=Factura Anulada Correctamente");
        } catch(Exception $e) {
            $pdo->rollBack();
            die("Error al anular: " . $e->getMessage());
        }
        break;

    // ── Módulo configuración ─────────────────────────────────────────────
    case 'configuracion':
        if (!isset($_SESSION['user_id'])) {
            header("Location: login");
            exit();
        }
        // ── Sin restricción de rol: cualquier usuario autenticado accede ──
        // (Si necesitas restringirlo, agrega el valor exacto de $_SESSION['rol'] aquí)
        require_once 'controllers/ConfiguracionController.php';
        $confCtrl = new ConfiguracionController($pdo);
        apex_sidebar();
        $confCtrl->index();
        apex_footer();
        break;

    // ── Ticket de rollo (80mm) — ventana nueva, sin sidebar ─────────────
    case 'ticket/ver':
        if (!isset($_SESSION['user_id'])) { header("Location: login"); exit(); }
        require_once 'controllers/ConfiguracionController.php';
        $confCtrl = new ConfiguracionController($pdo);
        $confCtrl->verTicket();
        break;

    // ── Factura formal A4 — ventana nueva, sin sidebar ──────────────────
    case 'factura/ver':
        if (!isset($_SESSION['user_id'])) { header("Location: login"); exit(); }
        require_once 'controllers/ConfiguracionController.php';
        $confCtrl = new ConfiguracionController($pdo);
        $confCtrl->verFactura();
        break;

    default:
        if(!isset($_SESSION['user_id'])) { header("Location: login"); exit(); }
        apex_sidebar();
        echo "<div style='margin-left:280px; padding:40px; color:white;'>
                <h2>Módulo de " . ucfirst($url) . " en desarrollo</h2>
              </div>";
        apex_footer();
        break;
}
?>