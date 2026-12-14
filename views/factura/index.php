<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 60px; width: calc(100% - 280px); color: white; background: #030308; min-height: 100vh; font-family: 'Inter', sans-serif; box-sizing: border-box; position: relative; overflow: visible;">
    
    <!-- Geometric Background Elements -->
    <div style="position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(0, 245, 255, 0.15) 0%, transparent 70%); border-radius: 50%; filter: blur(40px); animation: float 8s ease-in-out infinite; z-index: 0; pointer-events: none;"></div>
    <div style="position: absolute; bottom: -150px; left: -150px; width: 500px; height: 500px; background: radial-gradient(circle, rgba(168, 85, 247, 0.15) 0%, transparent 70%); border-radius: 50%; filter: blur(40px); animation: float 10s ease-in-out infinite reverse; z-index: 0; pointer-events: none;"></div>
    <div style="position: absolute; top: 50%; right: 10%; width: 200px; height: 200px; border: 2px solid rgba(0, 245, 255, 0.1); border-radius: 50%; animation: pulse 6s ease-in-out infinite; z-index: 0; pointer-events: none;"></div>
    <div style="position: absolute; bottom: 20%; left: 5%; width: 150px; height: 150px; border: 2px solid rgba(168, 85, 247, 0.1); border-radius: 50%; animation: pulse 8s ease-in-out infinite reverse; z-index: 0; pointer-events: none;"></div>
    <div style="position: absolute; top: 20%; left: 20%; width: 100px; height: 100px; background: linear-gradient(45deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.1)); transform: rotate(45deg); animation: rotate 20s linear infinite; z-index: 0; pointer-events: none;"></div>
    <div style="position: absolute; top: 60%; right: 20%; width: 80px; height: 80px; background: linear-gradient(45deg, rgba(236, 72, 153, 0.1), rgba(249, 115, 22, 0.1)); transform: rotate(45deg); animation: rotate 15s linear infinite reverse; z-index: 0; pointer-events: none;"></div>
    
    <!-- Circuit Lines - AI Style -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; opacity: 0.3; z-index: 0;">
        <svg style="position: absolute; top: 5%; left: 0%; width: 100%; height: 100%;" viewBox="0 0 1000 800">
            <!-- Circuit Path 1 -->
            <path d="M0,100 L150,100 L200,150 L200,300 L150,350 L50,350 L0,400" stroke="rgba(0, 245, 255, 0.15)" stroke-width="1" fill="none" stroke-dasharray="5,5">
                <animate attributeName="stroke-dashoffset" from="100" to="0" dur="20s" repeatCount="indefinite"/>
            </path>
            <!-- Circuit Path 2 -->
            <path d="M1000,200 L850,200 L800,250 L800,400 L850,450 L950,450 L1000,500" stroke="rgba(168, 85, 247, 0.15)" stroke-width="1" fill="none" stroke-dasharray="5,5">
                <animate attributeName="stroke-dashoffset" from="0" to="100" dur="25s" repeatCount="indefinite"/>
            </path>
            <!-- Circuit Path 3 -->
            <path d="M0,600 L200,600 L250,550 L400,550 L450,500 L600,500 L650,550 L800,550 L850,600 L1000,600" stroke="rgba(0, 245, 255, 0.1)" stroke-width="1" fill="none" stroke-dasharray="10,10">
                <animate attributeName="stroke-dashoffset" from="200" to="0" dur="30s" repeatCount="indefinite"/>
            </path>
            <!-- Nodes -->
            <circle cx="200" cy="150" r="4" fill="rgba(0, 245, 255, 0.3)">
                <animate attributeName="r" values="4;6;4" dur="2s" repeatCount="indefinite"/>
            </circle>
            <circle cx="800" cy="250" r="4" fill="rgba(168, 85, 247, 0.3)">
                <animate attributeName="r" values="4;6;4" dur="2.5s" repeatCount="indefinite"/>
            </circle>
            <circle cx="400" cy="550" r="4" fill="rgba(0, 245, 255, 0.3)">
                <animate attributeName="r" values="4;6;4" dur="3s" repeatCount="indefinite"/>
            </circle>
            <circle cx="600" cy="500" r="4" fill="rgba(168, 85, 247, 0.3)">
                <animate attributeName="r" values="4;6;4" dur="2.2s" repeatCount="indefinite"/>
            </circle>
            <!-- Rotating Circles -->
            <circle cx="150" cy="200" r="60" stroke="rgba(0, 245, 255, 0.1)" stroke-width="1" fill="none" stroke-dasharray="3,7">
                <animateTransform attributeName="transform" type="rotate" from="0 150 200" to="360 150 200" dur="15s" repeatCount="indefinite"/>
            </circle>
            <circle cx="850" cy="400" r="80" stroke="rgba(168, 85, 247, 0.1)" stroke-width="1" fill="none" stroke-dasharray="5,10">
                <animateTransform attributeName="transform" type="rotate" from="360 850 400" to="0 850 400" dur="20s" repeatCount="indefinite"/>
            </circle>
            <circle cx="500" cy="700" r="50" stroke="rgba(0, 245, 255, 0.1)" stroke-width="1" fill="none" stroke-dasharray="2,8">
                <animateTransform attributeName="transform" type="rotate" from="0 500 700" to="360 500 700" dur="18s" repeatCount="indefinite"/>
            </circle>
        </svg>
    </div>
    
    <!-- Content Wrapper -->
    <div style="position: relative; z-index: 10; pointer-events: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h1 style="font-size: 2.5rem; font-weight: 800; margin: 0; letter-spacing: -1px; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Nueva Venta</h1>
                <p style="color: #9ca3af; margin: 8px 0 0 0; font-size: 1rem;">Punto de venta y facturación.</p>
            </div>
            <button onclick="vaciarPreventa()" style="background: rgba(236, 72, 153, 0.1); border: 1px solid rgba(236, 72, 153, 0.2); color: #ec4899; padding: 14px 28px; border-radius: 12px; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 0.5px;">
                <i class="fas fa-times"></i> Cancelar Venta
            </button>
        </div>

    <!-- Selector de Cliente -->
    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 25px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 30px;">
        <h3 style="margin: 0 0 20px 0; font-size: 1.1rem; color: #00f5ff; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-user"></i> Cliente
        </h3>
        <div style="display: flex; gap: 15px; align-items: center;">
            <div style="flex: 1;">
                <select id="cliente_select" style="width: 100%; padding: 12px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none; font-size: 1rem;">
                    <option value="1">Consumidor Final</option>
                    <?php 
                    require_once 'models/ClienteModel.php';
                    $clienteModel = new ClienteModel($pdo);
                    $clientes = $clienteModel->listarClientes();
                    foreach($clientes as $c): ?>
                        <option value="<?php echo $c['id_cliente']; ?>">
                            <?php echo htmlspecialchars($c['nombre_cliente'], ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($c['dni_rtn'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button onclick="abrirModalNuevoCliente()" style="background: rgba(0, 245, 255, 0.1); border: 1px solid rgba(0, 245, 255, 0.2); color: #00f5ff; padding: 12px 20px; border-radius: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-plus"></i> Nuevo Cliente
            </button>
        </div>
    </div>

    <div style="display: flex; gap: 30px; align-items: flex-start; width: 100%;">
        
        <div style="flex: 3; background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3); min-height: 60vh;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">
                        <th style="padding: 22px 30px;">Descripción del Repuesto</th>
                        <th style="padding: 22px 30px;">Precio Unit.</th>
                        <th style="padding: 22px 30px; text-align: center;">Cant.</th>
                        <th style="padding: 22px 30px;">Subtotal</th>
                        <th style="padding: 22px 30px; text-align: center;">Acción</th>
                    </tr>
                </thead>
                <tbody id="tabla_factura_items"></tbody>
            </table>
            
            <div id="carrito_vacio_msg" style="display: none; padding: 100px 20px; text-align: center; color: #9ca3af;">
                <i class="fas fa-receipt" style="font-size: 5rem; margin-bottom: 20px; opacity: 0.2; display: block; margin-left: auto; margin-right: auto; color: #00f5ff;"></i>
                <span style="font-size: 1.2rem;">No hay repuestos en la lista de venta.</span>
            </div>
        </div>

        <div style="flex: 1; min-width: 380px;">
            <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.05)); padding: 35px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); position: sticky; top: 30px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);">
                <h3 style="margin: 0 0 25px 0; font-size: 1.4rem; color: #ffffff; display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-cash-register" style="color: #00f5ff;"></i> Resumen de Cobro
                </h3>
                
                <div style="border-top: 1px solid rgba(0, 245, 255, 0.15); padding-top: 25px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 1.1rem;">
                        <span style="color: #9ca3af;">Subtotal:</span>
                        <span id="factura_subtotal" style="color: #ffffff; font-weight: 600;">L. 0.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 1.1rem;">
                        <span style="color: #9ca3af;">ISV (15%):</span>
                        <span id="factura_isv" style="color: #ffffff; font-weight: 600;">L. 0.00</span>
                    </div>
                    
                    <div style="margin-top: 25px; padding-top: 25px; border-top: 2px dashed rgba(0, 245, 255, 0.2);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #ffffff; font-weight: 800; font-size: 1.2rem;">TOTAL:</span>
                            <span id="factura_total" style="color: #00f5ff; font-weight: 800; font-size: 2.4rem; text-shadow: 0 0 15px rgba(0, 245, 255, 0.2);">L. 0.00</span>
                        </div>
                    </div>
                </div>

                <button id="btn-procesar" onclick="finalizarVentaApex()" style="width: 100%; background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 20px; border-radius: 12px; font-weight: 800; font-size: 1.1rem; cursor: pointer; margin-top: 30px; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <i class="fas fa-check-circle"></i> COMPLETAR VENTA
                </button>
            </div>
        </div>
    </div>
    </div>
    </div>
</div>

<!-- Modal para registrar nuevo cliente -->
<div id="modalNuevoCliente" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.95); align-items:center; justify-content:center; backdrop-filter: blur(12px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.08), rgba(168, 85, 247, 0.04)); backdrop-filter: blur(25px); padding:50px; border-radius:40px; width:620px; border: 1px solid rgba(0, 245, 255, 0.25); box-shadow: 0 30px 60px rgba(0,0,0,0.9);">
        <div style="text-align: center; margin-bottom: 35px;">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #00f5ff, #a855f7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.3);">
                <i class="fas fa-user-plus" style="font-size: 28px; color: #030308;"></i>
            </div>
            <h2 style="color: #ffffff; margin: 0 0 8px 0; font-weight: 800; font-size: 1.8rem; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Registrar Nuevo Cliente</h2>
            <p style="color: #9ca3af; margin: 0; font-size: 0.95rem;">Complete la información del cliente</p>
        </div>
        
        <form id="formNuevoCliente" onsubmit="guardarNuevoCliente(event)">
            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-users" style="margin-right: 8px;"></i>Tipo de Cliente
                </label>
                <select id="nuevo_cliente_tipo" onchange="cambiarFormatoRTN()" style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-size: 1rem; font-weight: 500; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
                    <option value="individual">Individual</option>
                    <option value="empresa">Empresa</option>
                </select>
            </div>

            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-user" style="margin-right: 8px;"></i>Nombre del Cliente
                </label>
                <input type="text" name="nombre_cliente" id="nuevo_cliente_nombre" required maxlength="200" placeholder="Ej: Juan Pérez o Empresa S.A."
                       style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-size: 1rem; font-weight: 500; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 35px;">
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                        <i class="fas fa-id-card" style="margin-right: 8px;"></i>RTN/DNI
                    </label>
                    <input type="text" name="dni_rtn" id="nuevo_cliente_rtn" 
                           placeholder="0000-0000-00000" 
                           style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-family: monospace; font-size: 1rem; font-weight: 600; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
                </div>
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                        <i class="fas fa-phone" style="margin-right: 8px;"></i>Teléfono
                    </label>
                    <input type="text" name="telefono" id="nuevo_cliente_telefono" 
                           placeholder="0000-0000"
                           style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-family: monospace; font-size: 1rem; font-weight: 600; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
                </div>
            </div>

            <div style="display:flex; gap:18px; margin-top: 40px;">
                <button type="submit" style="flex:2; background:linear-gradient(135deg, #00f5ff, #a855f7); color:#030308; border:none; padding:18px 24px; border-radius:16px; font-weight:900; cursor:pointer; transition: 0.3s; font-size: 1rem; letter-spacing: 0.5px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.3);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(0, 245, 255, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 245, 255, 0.3)'">
                    <i class="fas fa-save" style="margin-right: 10px;"></i>GUARDAR
                </button>
                <button type="button" onclick="cerrarModalNuevoCliente()" style="flex:1; background:rgba(236, 72, 153, 0.15); color:#ffffff; border:2px solid rgba(236, 72, 153, 0.3); padding:18px; border-radius:16px; cursor:pointer; font-weight: 700; transition: 0.3s; font-size: 1rem;" onmouseover="this.style.background='rgba(236, 72, 153, 0.25)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='rgba(236, 72, 153, 0.15)'; this.style.transform='translateY(0)'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
/**
 * Refresca la tabla y valida la integridad de los datos
 */
function refrescarVistaFactura() {
    let carrito = [];
    try {
        carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    } catch (e) {
        console.error("Error al leer el carrito");
        carrito = [];
    }

    const tbody = document.getElementById('tabla_factura_items');
    const msgVacio = document.getElementById('carrito_vacio_msg');
    let subtotalGlobal = 0;

    if (carrito.length === 0) {
        tbody.innerHTML = '';
        msgVacio.style.display = 'block';
        actualizarNumeros(0);
        return;
    }

    msgVacio.style.display = 'none';
    tbody.innerHTML = carrito.map((item, index) => {
        const precio = parseFloat(item.precio) || 0;
        const cantidad = parseInt(item.cantidad) || 0;
        const sub = precio * cantidad;
        subtotalGlobal += sub;

        return `
            <tr style="border-bottom: 1px solid #1f2937; transition: 0.2s;">
                <td style="padding: 22px 30px;">
                    <div style="color: #fff; font-weight: 600;">${item.nombre_producto}</div>
                    <div style="color: #4b5563; font-size: 0.8rem; font-family: monospace;">SKU: AP-00${item.id_producto}</div>
                </td>
                <td style="padding: 22px 30px; color: #94a3b8;">L. ${precio.toLocaleString('es-HN', {minimumFractionDigits: 2})}</td>
                <td style="padding: 22px 30px; text-align: center;">
                    <input type="number" 
                           value="${cantidad}" 
                           min="1" 
                           onchange="cambiarCantidad(${index}, this.value)"
                           style="background: #1f2937; color: #38bdf8; padding: 6px; border-radius: 6px; font-weight: bold; border: 1px solid #334155; width: 60px; text-align: center; outline: none;">
                </td>
                <td style="padding: 22px 30px; color: #34d399; font-weight: 700;">L. ${sub.toLocaleString('es-HN', {minimumFractionDigits: 2})}</td>
                <td style="padding: 22px 30px; text-align: center;">
                    <button onclick="console.log('Click eliminar, index:', ${index}); eliminarFila(${index})" style="background:none; border:none; color:#4b5563; cursor:pointer; transition: 0.3s; padding: 5px;" onmouseover="this.style.color='#ef4444'">
                        <i class="fas fa-times-circle" style="font-size: 1.3rem; pointer-events: none;"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');

    actualizarNumeros(subtotalGlobal);
}

/**
 * Nueva función para permitir aumentar o disminuir cantidades directamente
 */
function cambiarCantidad(index, nuevaCant) {
    let car = JSON.parse(localStorage.getItem('carrito')) || [];
    let cantInt = parseInt(nuevaCant);
    
    if (cantInt >= 1) {
        car[index].cantidad = cantInt;
        localStorage.setItem('carrito', JSON.stringify(car));
        refrescarVistaFactura();
        if(window.actualizarBurbujaSidebar) window.actualizarBurbujaSidebar();
    } else {
        refrescarVistaFactura(); // Revierte a 1 si ponen 0 o negativo
    }
}

function actualizarNumeros(sub) {
    const isv = sub * 0.15;
    const total = sub + isv;
    document.getElementById('factura_subtotal').innerText = 'L. ' + sub.toLocaleString('es-HN', {minimumFractionDigits: 2});
    document.getElementById('factura_isv').innerText = 'L. ' + isv.toLocaleString('es-HN', {minimumFractionDigits: 2});
    document.getElementById('factura_total').innerText = 'L. ' + total.toLocaleString('es-HN', {minimumFractionDigits: 2});
}

function eliminarFila(i) {
    console.log('=== ELIMINAR FILA INICIADO ===');
    console.log('Índice recibido:', i);

    try {
        // Validar índice
        if (typeof i !== 'number' || i < 0) {
            console.error('Índice inválido:', i);
            return;
        }

        // Leer carrito del localStorage
        const carritoStr = localStorage.getItem('carrito');
        console.log('Carrito en localStorage (raw):', carritoStr);

        if (!carritoStr || carritoStr === 'null' || carritoStr === 'undefined') {
            console.error('Carrito está vacío o inválido');
            localStorage.removeItem('carrito');
            refrescarVistaFactura();
            return;
        }

        let car = JSON.parse(carritoStr);
        console.log('Carrito parseado:', car);
        console.log('Tipo de carrito:', typeof car);
        console.log('¿Es array?', Array.isArray(car));

        // Validar que sea un array
        if (!Array.isArray(car)) {
            console.error('Carrito no es un array, reiniciando');
            localStorage.setItem('carrito', JSON.stringify([]));
            refrescarVistaFactura();
            return;
        }

        // Validar índice dentro del rango
        if (i >= car.length) {
            console.error('Índice fuera de rango:', i, 'longitud:', car.length);
            return;
        }

        // Eliminar item
        const itemEliminado = car.splice(i, 1);
        console.log('Item eliminado:', itemEliminado);
        console.log('Carrito después de eliminar:', car);

        // Guardar en localStorage
        localStorage.setItem('carrito', JSON.stringify(car));

        // Refrescar vista
        refrescarVistaFactura();
        if(window.actualizarBurbujaSidebar) window.actualizarBurbujaSidebar();

        console.log('=== ELIMINAR FILA EXITOSO ===');
    } catch (e) {
        console.error('=== ERROR AL ELIMINAR FILA ===');
        console.error('Error:', e);
        console.error('Mensaje:', e.message);
        console.error('Stack:', e.stack);
    }
}

function vaciarPreventa() {
    Swal.fire({
        title: '¿Descartar venta?',
        text: "Se vaciará la lista de repuestos actual.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Sí, vaciar',
        cancelButtonText: 'Continuar venta',
        background: '#1e293b',
        color: '#fff'
    }).then((result) => {
        if (result.isConfirmed) {
            localStorage.removeItem('carrito');
            refrescarVistaFactura();
            if(window.actualizarBurbujaSidebar) window.actualizarBurbujaSidebar();
        }
    });
}

async function finalizarVentaApex() {
    const carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    if (carrito.length === 0) {
        return Swal.fire({
            icon: 'error',
            title: 'Lista vacía',
            text: 'Debe añadir repuestos antes de procesar.',
            background: '#1e293b',
            color: '#fff'
        });
    }

    const id_cliente = document.getElementById('cliente_select').value;
    console.log('ID Cliente seleccionado:', id_cliente);
    console.log('Carrito:', carrito);

    const result = await Swal.fire({
        title: '¿Confirmar Venta?',
        text: "¿Desea procesar el pago y generar el comprobante?",
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#38bdf8',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Sí, cobrar',
        cancelButtonText: 'Cancelar',
        background: '#1e293b',
        color: '#fff'
    });

    if (!result.isConfirmed) return;

    const btn = document.getElementById('btn-procesar');
    btn.disabled = true;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-sync fa-spin"></i> PROCESANDO...';

    try {
        const response = await fetch('index.php?url=factura/finalizarVenta', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo $_SESSION['csrf_token']; ?>'
            },
            body: JSON.stringify({
                carrito: carrito,
                id_cliente: id_cliente
            })
        });

        const res = await response.json();
        console.log('Response:', res);
        console.log('id_venta:', res.id_venta);

        if (res.status === 'success') {
            // Limpiar carrito y refrescar vista
            localStorage.removeItem('carrito');
            refrescarVistaFactura();
            if (window.actualizarBurbujaSidebar) window.actualizarBurbujaSidebar();

            // Generar PDF automáticamente
            generarPDFVenta(res.id_venta, res.factura, carrito, id_cliente);

            Swal.fire({
                icon: 'success',
                title: '¡Venta Exitosa!',
                text: 'La factura ha sido generada y descargada.',
                timer: 2000,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#fff'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error en venta',
                text: res.message,
                background: '#1e293b',
                color: '#fff'
            });
        }
    } catch (e) {
        Swal.fire({
            icon: 'error',
            title: 'Error de red',
            text: 'No se pudo comunicar con el servidor.',
            background: '#1e293b',
            color: '#fff'
        });
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

function generarPDFVenta(idVenta, numFactura, carrito, idCliente) {
    const sub = carrito.reduce((a, b) => a + (b.precio * b.cantidad), 0);
    const isv = sub * 0.15;
    const total = sub + isv;
    const now = new Date();
    const fecha = now.toLocaleDateString('es-HN');
    const hora = now.toLocaleTimeString('es-HN', {hour: '2-digit', minute:'2-digit'});
    const clienteSelect = document.getElementById('cliente_select');
    const clienteNombre = clienteSelect.options[clienteSelect.selectedIndex].text;
    const clientePartes = clienteNombre.split(' - ');
    const nombreClienteFinal = clientePartes[0] || 'Consumidor Final';
    const rtnClienteFinal = clientePartes[1] || '_________________';

    const win = window.open('', '', 'height=700,width=350');
    win.document.write(`
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Ticket #${numFactura}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Courier New', Courier, monospace; background: #374151; padding: 20px; }
                .ticket { width: 302px; margin: 0 auto; background: #fff; padding: 14px; font-size: 11px; color: #000; line-height: 1.4; }
                .center  { text-align: center; }
                .right   { text-align: right; }
                .bold    { font-weight: bold; }
                .line       { border-bottom: 1px dashed #000; margin: 5px 0; }
                .line-solid { border-bottom: 1px solid  #000; margin: 3px 0; }
                table { width: 100%; border-collapse: collapse; }
                td, th { padding: 2px 0; vertical-align: top; font-size: 11px; }
                .sar-block { border: 1px solid #000; padding: 5px; margin: 6px 0; font-size: 9px; line-height: 1.6; }
                .acciones { margin-top: 18px; display: flex; gap: 8px; justify-content: center; }
                .btn-ticket { padding: 9px 18px; border: none; cursor: pointer; font-weight: bold; font-size: 11px; border-radius: 4px; }
                .btn-imprimir { background: #111; color: #fff; }
                .btn-cerrar   { background: #6b7280; color: #fff; }
                @media print {
                    html, body { background: none !important; padding: 0 !important; margin: 0 !important; }
                    .ticket { width: 100%; max-width: none; padding: 0; margin: 0; }
                    .no-print { display: none !important; }
                    @page { size: 80mm auto; margin: 4mm; }
                }
            </style>
        </head>
        <body>
        <div class="ticket">
            <div class="center">
                <div style="font-size:14px;font-weight:bold;text-transform:uppercase;">APEXPARTS</div>
                <div>RTN: [Configurar en sistema]</div>
                <div>[Dirección de la empresa]</div>
                <div>Tel: [Teléfono de la empresa]</div>
            </div>
            <div class="line"></div>
            <div>
                <span class="bold">FACTURA N°:</span> ${numFactura}<br>
                <span class="bold">TICKET:</span> ${idVenta}<br>
                <span class="bold">FECHA:</span> ${fecha} <span class="bold">HORA:</span> ${hora}<br>
                <span class="bold">USUARIO:</span> [USUARIO]<br>
                <span class="bold">ROL:</span> [ROL]<br>
                <span class="bold">ESTADO:</span> ACTIVA
            </div>
            <div class="line"></div>
            <div>
                <span class="bold">CLIENTE:</span> ${nombreClienteFinal.toUpperCase()}<br>
                <span class="bold">RTN:</span> ${rtnClienteFinal}
            </div>
            <div class="line"></div>
            <table>
                <thead>
                    <tr>
                        <th style="text-align:left;border-bottom:1px solid #000;">DESCRIPCIÓN</th>
                        <th style="text-align:right;border-bottom:1px solid #000;">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    ${carrito.map(p => {
                        const precio = parseFloat(p.precio);
                        const cantidad = parseInt(p.cantidad);
                        const subtotal = precio * cantidad;
                        return `
                            <tr>
                                <td>${cantidad} x ${p.nombre_producto}<br><span style="font-size:9px;color:#555;">L.${precio.toFixed(2)} c/u</span></td>
                                <td class="right">L.${subtotal.toFixed(2)}</td>
                            </tr>
                        `;
                    }).join('')}
                </tbody>
            </table>
            <div class="line"></div>
            <table>
                <tr><td class="right">SUBTOTAL:</td><td class="right" style="min-width:75px;">L.${sub.toFixed(2)}</td></tr>
                <tr><td class="right">DESCUENTOS:</td><td class="right">L.0.00</td></tr>
                <tr><td class="right">EXENTO:</td><td class="right">L.0.00</td></tr>
                <tr><td class="right">GRAVADO 15%:</td><td class="right">L.${sub.toFixed(2)}</td></tr>
                <tr><td class="right">GRAVADO 18%:</td><td class="right">L.0.00</td></tr>
                <tr><td class="right">I.S.V. 15%:</td><td class="right">L.${isv.toFixed(2)}</td></tr>
                <tr><td colspan="2"><div class="line-solid"></div></td></tr>
                <tr style="font-size:13px;font-weight:bold;">
                    <td class="right">TOTAL A PAGAR:</td>
                    <td class="right">L.${total.toFixed(2)}</td>
                </tr>
            </table>
            <br>
            <div class="sar-block center">
                <span class="bold">DATOS DEL RÉGIMEN DE FACTURACIÓN SAR</span><br>
                CAI: [Configurar en sistema]<br>
                RANGO AUTORIZADO:<br>
                DEL: [Configurar en sistema]<br>
                AL: [Configurar en sistema]<br>
                <span class="bold">FECHA LÍMITE:</span> [Configurar en sistema]
            </div>
            <div class="center" style="margin-top:6px;line-height:1.6;">
                "GRACIAS POR SU COMPRA"<br>
                <small>ORIGINAL: CLIENTE / COPIA: EMISOR</small>
            </div>
            <div class="acciones no-print">
                <button class="btn-ticket btn-imprimir" onclick="window.print()">🖨️ IMPRIMIR</button>
                <button class="btn-ticket btn-cerrar"   onclick="window.close()">✕ CERRAR</button>
            </div>
        </div>
        </body>
        </html>
    `);
    win.document.close();
}

function abrirModalNuevoCliente() {
    document.getElementById('modalNuevoCliente').style.display = 'flex';
    document.getElementById('formNuevoCliente').reset();
    document.getElementById('nuevo_cliente_tipo').value = 'individual';
    cambiarFormatoRTN();
}

function cerrarModalNuevoCliente() {
    document.getElementById('modalNuevoCliente').style.display = 'none';
}

function cambiarFormatoRTN() {
    const tipo = document.getElementById('nuevo_cliente_tipo').value;
    const rtnInput = document.getElementById('nuevo_cliente_rtn');
    
    if (tipo === 'empresa') {
        rtnInput.placeholder = '0000-0000-000000';
        rtnInput.maxLength = 16;
        rtnInput.required = true;
    } else {
        rtnInput.placeholder = '0000-0000-00000';
        rtnInput.maxLength = 15;
        rtnInput.required = false;
    }
    rtnInput.value = '';
}

// Auto-formateo de RTN
document.getElementById('nuevo_cliente_rtn').addEventListener('input', function (e) {
    const tipo = document.getElementById('nuevo_cliente_tipo').value;
    let value = e.target.value.replace(/\D/g, '');
    let formatted = "";
    
    if (tipo === 'empresa') {
        if (value.length > 0) formatted += value.substr(0, 4);
        if (value.length > 4) formatted += '-' + value.substr(4, 4);
        if (value.length > 8) formatted += '-' + value.substr(8, 6);
    } else {
        if (value.length > 0) formatted += value.substr(0, 4);
        if (value.length > 4) formatted += '-' + value.substr(4, 4);
        if (value.length > 8) formatted += '-' + value.substr(8, 5);
    }
    
    e.target.value = formatted;
});

async function guardarNuevoCliente(event) {
    event.preventDefault();
    
    const nombre = document.getElementById('nuevo_cliente_nombre').value;
    const rtn = document.getElementById('nuevo_cliente_rtn').value;
    const telefono = document.getElementById('nuevo_cliente_telefono').value;
    const tipo = document.getElementById('nuevo_cliente_tipo').value;
    
    // Validar RTN para empresas
    if (tipo === 'empresa' && !rtn) {
        Swal.fire({
            icon: 'error',
            title: 'RTN Requerido',
            text: 'Para empresas, el RTN es obligatorio.',
            background: '#1e293b',
            color: '#fff'
        });
        return;
    }
    
    try {
        const response = await fetch('index.php?url=factura/registrar-cliente', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo $_SESSION['csrf_token']; ?>'
            },
            body: JSON.stringify({
                nombre_cliente: nombre,
                dni_rtn: rtn,
                telefono: telefono
            })
        });
        
        const res = await response.json();
        
        if (res.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Cliente Registrado',
                text: 'El cliente se ha registrado correctamente.',
                background: '#1e293b',
                color: '#fff'
            });
            
            // Agregar el nuevo cliente al selector
            const select = document.getElementById('cliente_select');
            const option = document.createElement('option');
            option.value = res.id_cliente;
            option.textContent = nombre + (rtn ? ' - ' + rtn : '');
            select.appendChild(option);
            select.value = res.id_cliente;
            
            cerrarModalNuevoCliente();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: res.message,
                background: '#1e293b',
                color: '#fff'
            });
        }
    } catch (e) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo registrar el cliente.',
            background: '#1e293b',
            color: '#fff'
        });
    }
}

(function () {
    refrescarVistaFactura();
})();
</script>