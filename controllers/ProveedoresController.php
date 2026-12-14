<?php
require_once "models/Proveedor.php";

class ProveedoresController {
    public function index() {
        // 1. Validación de instancia: Asegurar que el modelo se cargue correctamente
        $modelo = new Proveedor();
        
        // 2. Validación de Búsqueda: Saneamiento preventivo por si se usa en la URL
        $busqueda = isset($_GET['buscar']) ? htmlspecialchars(trim($_GET['buscar'])) : null;

        // 3. Obtención de datos: Pasamos la búsqueda al modelo si este lo soporta
        // Manteniendo tu variable original $proveedores
        $proveedores = $modelo->obtenerTodos($busqueda);
        
        // 4. Validación de Integridad: Verificar que la vista existe antes de requerirla
        $vistaPath = "views/proveedores/index.php";
        if (file_exists($vistaPath)) {
            require_once $vistaPath;
        } else {
            die("Error: La vista de proveedores no fue encontrada.");
        }
    }
}