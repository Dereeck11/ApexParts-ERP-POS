<?php
require_once 'models/Producto.php';
require_once 'models/MovimientoModel.php';

class FacturaController {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function index() {
        require_once 'views/factura/index.php';
    }

    public function finalizarVenta() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Capturar los datos del carrito
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $productos = $data['carrito'] ?? [];
        $id_cliente = $data['id_cliente'] ?? 1; // Por defecto: Consumidor Final

        if (!$productos || empty($productos)) {
            echo json_encode(['status' => 'error', 'message' => 'El carrito está vacío']);
            return;
        }

        try {
            $this->db->beginTransaction();

            // 2. Identificación Dinámica del Usuario y Empleado
            $id_usuario_logueado = $_SESSION['user_id'] ?? null;

            if (!$id_usuario_logueado) {
                throw new Exception("Sesión no válida. Por favor, vuelva a iniciar sesión.");
            }

            // Buscamos el id_empleado vinculado directamente en la tabla usuarios
            $sqlUser = "SELECT id_empleado FROM usuarios WHERE id_usuario = ? LIMIT 1";
            $stmtUser = $this->db->prepare($sqlUser);
            $stmtUser->execute([$id_usuario_logueado]);
            $userData = $stmtUser->fetch(PDO::FETCH_ASSOC);

            // Si el usuario tiene un empleado asociado en la DB lo usamos, de lo contrario usamos el ID de sesión
            $id_responsable_mov = ($userData && $userData['id_empleado']) ? $userData['id_empleado'] : $id_usuario_logueado;

            // 3. Generar número de factura y calcular totales
            // CAMBIO REALIZADO AQUÍ: Formato corto (MinutosSegundos + 5 caracteres aleatorios) para coincidir con la captura
            // Formato: FAC- (AñoMesDía) - (HoraMinutos) - (3 caracteres aleatorios)
            $num_factura = "FAC-" . date("Ymd") . "-" . date("Hi") . "-" . strtoupper(substr(uniqid(), -2));
            
            $total_neto = 0;
            foreach ($productos as $p) {
                $total_neto += ($p['precio'] * $p['cantidad']);
            }
            $total_con_isv = $total_neto * 1.15; // Aplicando el 15% de ISV de Honduras

            // 4. Insertar en la tabla VENTAS
            $sqlVenta = "INSERT INTO ventas (num_factura, total, id_usuario, id_cliente, fecha, estado) 
                         VALUES (?, ?, ?, ?, NOW(), 'ACTIVA')";
            $stmtVenta = $this->db->prepare($sqlVenta);
            $stmtVenta->execute([$num_factura, $total_con_isv, $id_usuario_logueado, $id_cliente]);
            $id_venta = $this->db->lastInsertId();

            $movModel = new MovimientoModel($this->db);

            // 5. Procesar cada producto para inventario y movimientos
            foreach ($productos as $p) {
                $id_p = intval($p['id_producto']);
                $cant = intval($p['cantidad']);
                $prec = floatval($p['precio']);

                // A. Guardar Detalle de Venta
                $sqlDet = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario_aplicado) 
                           VALUES (?, ?, ?, ?)";
                $this->db->prepare($sqlDet)->execute([$id_venta, $id_p, $cant, $prec]);

                // B. Actualizar Stock (Validando que no quede en negativo)
                $sqlStock = "UPDATE productos SET stock = stock - ? WHERE id_producto = ? AND stock >= ?";
                $resStock = $this->db->prepare($sqlStock);
                $resStock->execute([$cant, $id_p, $cant]);

                if ($resStock->rowCount() == 0) {
                    throw new Exception("No hay suficiente stock para el producto ID: " . $id_p);
                }

                // C. Registrar Movimiento de Inventario con el Empleado Actual
                // id_tipo 2 = Salida | id_motivo 2 = Venta Realizada
                $movModel->registrarMovimientoAutomatico(
                    $id_p, 
                    $id_responsable_mov, 
                    2, 
                    2, 
                    $cant, 
                    "Venta procesada por " . ($_SESSION['username'] ?? 'Usuario') . ". Factura: " . $num_factura
                );
            }

            // Registrar en Logs de Auditoría
            require_once 'models/Log.php';
            $logger = new Log($this->db);
            $logger->registrar($id_usuario_logueado, 'VENTA_REALIZADA', "Se generó la factura $num_factura por un total de L. " . number_format($total_con_isv, 2));

            $this->db->commit();

// ── Actualizar el contador de rango en configuracion ──
try {
    $stmtConf = $this->db->prepare(
        "UPDATE configuracion SET rango_inicial = ? WHERE id = 1"
    );
    // Incrementamos el número secuencial del rango
    $stmtConf2 = $this->db->query(
        "SELECT rango_final FROM configuracion WHERE id = 1 LIMIT 1"
    );
    $confData = $stmtConf2->fetch(PDO::FETCH_ASSOC);
    if ($confData && !empty($confData['rango_final'])) {
        // Extrae el número del rango_inicial actual y lo incrementa
        // Formato esperado: 000-001-01-00000001
        $stmt_rango = $this->db->query(
            "SELECT rango_inicial FROM configuracion WHERE id = 1"
        );
        $rango = $stmt_rango->fetchColumn();
        if ($rango) {
            // Incrementa el último segmento numérico
            $partes = explode('-', $rango);
            $ultimo = end($partes);
            $nuevo_num = str_pad((intval($ultimo) + 1), strlen($ultimo), '0', STR_PAD_LEFT);
            $partes[count($partes)-1] = $nuevo_num;
            $nuevo_rango = implode('-', $partes);
            $stmtConf->execute([$nuevo_rango]);
        }
    }
} catch(Exception $e) {
    // No detiene la venta si falla el contador
    error_log("Error actualizando rango: " . $e->getMessage());
}

            echo json_encode([
                'status'   => 'success',
                'message'  => 'Venta completada y stock actualizado correctamente.',
                'factura'  => $num_factura,
                'id_venta' => $id_venta
            ]);

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            echo json_encode([
                'status' => 'error', 
                'message' => 'Error en ApexParts: ' . $e->getMessage()
            ]);
        }
        exit;
    }
}