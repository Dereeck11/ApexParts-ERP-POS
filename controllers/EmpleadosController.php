<?php
require_once 'models/EmpleadoModel.php';

class EmpleadosController {
    private $model;

    public function __construct($pdo) {
        $this->model = new EmpleadoModel($pdo);
    }

    public function index() {
        // --- 1. LÓGICA DE ELIMINACIÓN ---
        if (isset($_GET['eliminar'])) {
            // Validación: Asegurar que el ID sea un número entero positivo
            $id = filter_var($_GET['eliminar'], FILTER_VALIDATE_INT);
            
            if ($id && $id > 0) {
                if ($this->model->eliminar($id)) {
                    header("Location: empleados?msj=eliminado");
                } else {
                    header("Location: empleados?error=no_eliminado");
                }
            } else {
                header("Location: empleados?error=id_invalido");
            }
            exit();
        }

        // --- 2. LÓGICA DE GUARDAR / EDITAR (POST) ---
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // Recolectar y sanitizar datos básicos (Manteniendo tus variables)
            // Usamos htmlspecialchars para evitar inyección de scripts (XSS)
            $nombre    = htmlspecialchars(trim($_POST['nombre']));
            $apellido  = htmlspecialchars(trim($_POST['apellido']));
            $identidad = trim($_POST['identidad']);
            $id_puesto = isset($_POST['id_puesto']) ? intval($_POST['id_puesto']) : 0;
            $id_estado = isset($_POST['id_estado']) ? intval($_POST['id_estado']) : 0;

            // VALIDACIÓN DE SERVIDOR: Campos obligatorios y formato
            if (empty($nombre) || empty($apellido) || empty($identidad) || $id_puesto <= 0 || $id_estado <= 0) {
                header("Location: empleados?error=campos_vacios");
                exit();
            }

            // Validar formato de identidad (Honduras: 0000-0000-00000)
            if (!preg_match('/^\d{4}-\d{4}-\d{5}$/', $identidad)) {
                header("Location: empleados?error=identidad_formato");
                exit();
            }

            $datos = [
                'nombre'    => $nombre,
                'apellido'  => $apellido,
                'identidad' => $identidad,
                'id_puesto' => $id_puesto,
                'id_estado' => $id_estado
            ];

            $resultado = false;

            if (isset($_POST['btn_guardar_emp'])) {
                $resultado = $this->model->insertar($datos);
            } elseif (isset($_POST['btn_editar_emp'])) {
                // Validación extra: Asegurar que el ID del empleado a editar sea válido
                $id_emp_edit = isset($_POST['id_empleado']) ? intval($_POST['id_empleado']) : 0;
                if ($id_emp_edit > 0) {
                    $datos['id_empleado'] = $id_emp_edit;
                    $resultado = $this->model->editar($datos);
                } else {
                    header("Location: empleados?error=id_invalido");
                    exit();
                }
            }

            // MANEJO DE RESULTADOS
            if ($resultado === "error_duplicado") {
                header("Location: empleados?error=duplicado");
            } elseif ($resultado === true) {
                header("Location: empleados?msj=exito");
            } else {
                header("Location: empleados?error=desconocido");
            }
            exit();
        }

        // --- 3. CARGA DE DATOS PARA LA VISTA ---
        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : "";
        
        $listaEmpleados = $this->model->listarEmpleados($busqueda);
        $listaPuestos = $this->model->obtenerPuestos();
        $listaEstados = $this->model->obtenerEstados();

        apex_sidebar();
        require_once 'views/empleados/index.php';
        apex_footer();
    }
}