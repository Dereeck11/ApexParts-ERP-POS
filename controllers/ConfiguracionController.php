<?php
require_once 'models/Configuracion.php';

class ConfiguracionController {
    private $db;
    private $model;

    public function __construct($pdo) {
        $this->db    = $pdo;
        $this->model = new Configuracion($pdo);
    }

    /* ────────────────────────────────────────────────────────────────────
     * Formulario de configuración
     * NOTA: La verificación de rol ya se hace en index.php ANTES de
     *       cargar el sidebar, así que aquí solo procesamos el formulario.
     * ──────────────────────────────────────────────────────────────────── */
    public function index() {
        $errores = [];
        $exito   = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre_empresa' => trim($_POST['nombre_empresa'] ?? ''),
                'rtn'            => trim($_POST['rtn']            ?? ''),
                'direccion'      => trim($_POST['direccion']      ?? ''),
                'telefono'       => trim($_POST['telefono']       ?? ''),
                'cai'            => trim($_POST['cai']            ?? ''),
                'rango_inicial'  => trim($_POST['rango_inicial']  ?? ''),
                'rango_final'    => trim($_POST['rango_final']    ?? ''),
                'fecha_limite'   => trim($_POST['fecha_limite']   ?? ''),
                'leyenda_sar'    => trim($_POST['leyenda_sar']    ?? 'GRACIAS POR SU COMPRA'),
            ];

            foreach (['nombre_empresa','rtn','direccion','cai','rango_inicial','rango_final','fecha_limite'] as $c) {
                if (empty($datos[$c])) $errores[] = $c;
            }

            if (empty($errores)) {
                $exito = $this->model->guardar($datos);
            }
        }

        $conf = $this->model->obtener();
        require_once 'views/configuracion/index.php';
    }

    /* ── Ticket de rollo (80mm) ── */
    public function verTicket() {
        $datos = $this->_cargarDatosVenta();
        extract($datos);
        require_once 'views/ticket/ver.php';
    }

    /* ── Factura formal A4 ── */
    public function verFactura() {
        $datos = $this->_cargarDatosVenta();
        extract($datos);
        require_once 'views/factura_view/ver.php';
    }

    /* ── Helper privado: carga todos los datos de una venta ── */
    private function _cargarDatosVenta(): array {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            die("Error: Falta el ID de venta.");
        }

        $id_venta = (int) $_GET['id'];

        $conf = $this->model->obtener();
        if (!$conf) {
            die("Error crítico: No hay configuración de empresa. <a href='configuracion' style='color:#38bdf8'>Ir a Configuración</a>");
        }

        $stmt = $this->db->prepare(
            "SELECT v.*, u.nombre_completo, u.username, u.id_rol, c.nombre_cliente, c.dni_rtn
             FROM ventas v
             LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
             LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
             WHERE v.id_venta = ? LIMIT 1"
        );
        $stmt->execute([$id_venta]);
        $venta = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$venta) die("Venta #$id_venta no encontrada.");

        $stmt_det = $this->db->prepare(
            "SELECT d.*, p.nombre_producto
             FROM detalle_ventas d
             JOIN productos p ON d.id_producto = p.id_producto
             WHERE d.id_venta = ?"
        );
        $stmt_det->execute([$id_venta]);
        $detalles = $stmt_det->fetchAll(PDO::FETCH_ASSOC);

        $total_venta   = (float) $venta['total'];
        $subtotal_base = $total_venta / 1.15;
        $isv_monto     = $total_venta - $subtotal_base;

        $nombre_cliente = !empty($venta['nombre_cliente']) ? $venta['nombre_cliente'] : 'CONSUMIDOR FINAL';
        $num_ticket     = str_pad($id_venta, 5, "0", STR_PAD_LEFT);

        return compact('conf','venta','detalles','num_ticket',
                       'total_venta','subtotal_base','isv_monto','nombre_cliente');
    }
}