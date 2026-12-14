# ApexParts ERP / POS — Sistema Web MVC de Facturación, Inventario y Caja

![PHP](https://img.shields.io/badge/PHP-8%2B%20MVC%20Nativo-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB%20(PDO)-4479A1?logo=mysql&logoColor=white)
![Architecture](https://img.shields.io/badge/UI-SPA%20Parcial%20AJAX-0288D1)
![Security](https://img.shields.io/badge/Security-CSRF%20%2B%20Session%20Hardening%20%2B%20Audit%20Logs-2E7D32)

**ApexParts** es un sistema web empresarial **ERP / Punto de Venta (POS)** desarrollado en **PHP nativo con arquitectura MVC propia** y **MySQL (PDO)** para una tienda de repuestos automotrices. Combina enrutamiento centralizado, carga parcial de vistas estilo **SPA mediante AJAX (`?partial=1`)**, control transaccional de facturación e inventario con cálculo de **ISV (15%)**, arqueos de caja y auditoría de actividad.

---

## Arquitectura del Sistema

```mermaid
flowchart LR
    Browser["Navegador Web (UI + Peticiones AJAX ?partial=1)"]
    Router["index.php (Front Controller + Sesión + Verificación CSRF)"]
    Controllers["11 Controladores MVC"]
    Models["12 Modelos PDO (Transacciones + Consultas Preparadas)"]
    DB["MySQL / MariaDB (apexparts_db — 16 tablas)"]

    Browser -- "POST / X-CSRF-TOKEN" --> Router
    Router --> Controllers
    Controllers --> Models
    Models --> DB
```

---

## Módulos Implementados

- **Dashboard Analítico:** métricas operativas en tiempo real, gráfica de ventas semanales y ranking de productos más vendidos (`models/Dashboard.php`).
- **Punto de Venta y Facturación (`FacturaController`):** carrito JSON, transacciones SQL (`beginTransaction`) para registrar ventas, detalle de factura, cálculo automático de **15% ISV**, descuento de inventario y generación de comprobante/ticket imprimible (`views/factura_view`, `views/ticket`).
- **Control y Arqueo de Caja (`CajaController`, `models/Caja.php`):** cuadre de caja diario y diagnóstico de operaciones.
- **Inventario y Movimientos (`InventarioController`, `MovimientosController`):** entradas, salidas y ajustes tipificados (`tipos_movimiento`, `motivos_movimiento`) vinculados al empleado responsable.
- **Gestión Comercial y RR. HH.:** módulos CRUD completos para **Productos**, **Proveedores**, **Clientes**, **Empleados** (puestos y estados), **Usuarios/Roles** y **Configuración** del negocio.
- **Historial y Reportes de Ventas:** consulta histórica (`views/ventas/historial.php`) y reportes de ventas (`views/reportes/ventas.php`).
- **Auditoría de Actividad (`models/Log.php`):** registro en `logs_actividad` de inicios/cierres de sesión y eventos críticos del sistema.

---

## Medidas de Seguridad

- **Protección CSRF global:** generación de token criptográfico (`random_bytes(32)`) verificado en cada solicitud `POST`, tanto en formularios estándar como en peticiones AJAX vía encabezado `X-CSRF-TOKEN`.
- **Endurecimiento de sesiones:** `session.cookie_httponly = 1`, `use_only_cookies = 1`, `SameSite=Lax` y regeneración periódica del ID de sesión cada 30 minutos (`session_regenerate_id(true)`) contra *session fixation*.
- **Consultas preparadas PDO:** `ATTR_EMULATE_PREPARES => false` y `ERRMODE_EXCEPTION` sin exponer trazas de error al usuario (`display_errors = 0`, registro interno en log).

---

## Estructura del Proyecto

```text
ApexParts-ERP-POS/
├── index.php             # Front Controller: enrutamiento MVC, modo parcial SPA y middleware CSRF
├── .htaccess             # Reescritura de URLs limpias en Apache
├── core/
│   ├── db.php            # Conexión PDO parametrizada con variables de entorno
│   └── apex_layout.php   # Helper de renderizado completo vs parcial AJAX
├── controllers/          # 11 controladores (Auth, Caja, Clientes, Config, Empleados, Factura, Inventario, Movimientos, Producto, Proveedores, Ventas)
├── models/               # 12 modelos PDO (Caja, Cliente, Configuracion, Dashboard, Empleado, Log, Movimiento, Producto, Proveedor, Usuario, Venta, Ventas)
├── views/                # 16 carpetas de vistas + layout modular (sidebar, footer, ticket, factura)
├── assets/css/           # Animaciones y estilos
├── database/
│   └── schema.sql        # Esquema completo MySQL/MariaDB (16 tablas + datos demo seed)
└── docs/
    └── Modelado_Procesos_APEXPARTS.docx  # Modelado de procesos de negocio UML (UTH)
```

---

## Modelo Relacional (`database/schema.sql` — `apexparts_db`)

El esquema incluye las **16 tablas normalizadas (`InnoDB`, `utf8mb4`)** con claves foráneas, índices y datos seed listos para probar:
- **Seguridad y RR. HH.:** `usuarios`, `roles`, `empleados`, `puestos`, `estados_empleado`, `logs_actividad`, `configuracion`
- **Comercial e Inventario:** `clientes`, `proveedores`, `productos`, `movimientos`, `tipos_movimiento`, `motivos_movimiento`
- **Ventas y Caja:** `ventas`, `detalle_ventas`, `arqueos_caja`

---

## Despliegue Local (Docker o XAMPP)

**Opción A — Con Docker (1 comando, importa `database/schema.sql` automáticamente):**
```bash
docker compose up --build -d
# Abre http://localhost:8082/login (demo: admin / admin123)
```

**Opción B — Con XAMPP local (Apache + PHP 8):**
1. Copia el repositorio dentro de `C:\xampp\htdocs\ApexParts\` y asegúrate de tener `mod_rewrite` habilitado en Apache.
2. Importa `database/schema.sql` en phpMyAdmin, SQLyog o consola MySQL (`mysql -u root < database/schema.sql`).
3. *(Opcional)* Define las variables de conexión indicadas en `.env.example` (por defecto apunta a `localhost` / `root` sin contraseña para desarrollo local en XAMPP).
4. Accede desde el navegador a `http://localhost/ApexParts/login` e inicia sesión con las credenciales demo (`admin` / `admin123`).

---

## Autor

**Dereeck Baruc Laínez Castellanos**  
Estudiante de Ingeniería en Computación — Universidad Tecnológica de Honduras (UTH)  
GitHub: [@Dereeck11](https://github.com/Dereeck11)
