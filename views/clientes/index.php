<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 40px; width: calc(100% - 280px); box-sizing: border-box; color: white; min-height: 100vh; background: #030308; position: relative; overflow: visible;">
    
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
        <!-- Se eliminaron los banners de alerta tradicionales para usar SweetAlert2 -->

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 20px;">
        <div>
            <h1 style="margin: 0; font-size: 2rem; color: #fff; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Gestión de Clientes</h1>
            <p style="color: #9ca3af; margin: 5px 0 0 0;">Panel administrativo para clientes de ApexParts.</p>
        </div>
        <button onclick="abrirModalCliente()" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 12px 24px; border-radius: 12px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; box-shadow: 0 8px 20px rgba(0, 245, 255, 0.3);">
            <i class="fas fa-user-plus"></i> Registrar Cliente
        </button>
    </div>

    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 20px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 25px;">
        <form action="clientes" method="GET" style="display: flex; gap: 15px; align-items: center;">
            <div style="flex: 1; position: relative; display: flex; align-items: center;">
                <i class="fas fa-search" style="position: absolute; left: 15px; color: #00f5ff;"></i>
                <input type="text" name="buscar" placeholder="Buscar por nombre, RTN, email o teléfono..." 
                       maxlength="100"
                       value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                       style="width: 100%; padding: 12px 12px 12px 45px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none;">
            </div>
            <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 12px 25px; border-radius: 12px; font-weight: bold; cursor: pointer;">BUSCAR</button>
            
            <?php if(isset($_GET['buscar']) && $_GET['buscar'] !== ''): ?>
                <a href="clientes" style="background: rgba(236, 72, 153, 0.1); color: #ec4899; border: 1px solid rgba(236, 72, 153, 0.2); padding: 10px 20px; border-radius: 12px; font-weight: bold; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-times"></i> LIMPIAR
                </a>
            <?php endif; ?>
        </form>
    </div>

    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15);">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; text-transform: uppercase; font-size: 0.75rem;">
                    <th style="padding: 20px;">ID</th>
                    <th style="padding: 20px;">Cliente</th>
                    <th style="padding: 20px;">RTN</th>
                    <th style="padding: 20px;">Contacto</th>
                    <th style="padding: 20px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($listaClientes)): ?>
                    <tr><td colspan="5" style="padding: 60px; text-align: center; color: #9ca3af;">No se encontraron clientes registrados.</td></tr>
                <?php else: ?>
                    <?php foreach($listaClientes as $cliente): ?>
                    <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 20px; color: #9ca3af; font-family: monospace;"><?php echo str_pad((int)$cliente['id_cliente'], 4, "0", STR_PAD_LEFT); ?></td>
                        <td style="padding: 20px; font-weight: 600; color: #ffffff;"><?php echo htmlspecialchars($cliente['nombre_cliente'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td style="padding: 20px; color: #9ca3af; font-family: monospace;"><?php echo htmlspecialchars($cliente['dni_rtn'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td style="padding: 20px;">
                            <?php if(!empty($cliente['telefono'])): ?>
                                <span style="color: #cbd5e1;"><i class="fas fa-phone-alt" style="width: 18px; color: #00f5ff;"></i> <?php echo htmlspecialchars($cliente['telefono'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 20px; text-align: center;">
                            <button onclick='abrirModalEditarCliente(<?php echo json_encode($cliente, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)' 
                                    style="background:none; border:none; color:#00f5ff; cursor:pointer; margin-right: 12px;" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="confirmarEliminarCliente(<?php echo (int)$cliente['id_cliente']; ?>)" 
                                    style="background:none; border:none; color:#ec4899; cursor:pointer;" title="Eliminar">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </div>
</div>

<div id="modalCliente" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.95); align-items:center; justify-content:center; backdrop-filter: blur(12px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.08), rgba(168, 85, 247, 0.04)); backdrop-filter: blur(25px); padding:50px; border-radius:40px; width:620px; border: 1px solid rgba(0, 245, 255, 0.25); box-shadow: 0 30px 60px rgba(0,0,0,0.9);">
        <div style="text-align: center; margin-bottom: 35px;">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #00f5ff, #a855f7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.3);">
                <i class="fas fa-user-plus" style="font-size: 28px; color: #030308;"></i>
            </div>
            <h2 id="cliente_modal_titulo" style="color: #ffffff; margin: 0 0 8px 0; font-weight: 800; font-size: 1.8rem; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Registrar Cliente</h2>
            <p style="color: #9ca3af; margin: 0; font-size: 0.95rem;">Complete la información del cliente</p>
        </div>
        
        <form method="POST" action="clientes" id="formCliente">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_cliente" id="cliente_edit_id">
            
            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-user" style="margin-right: 8px;"></i>Nombre Completo / Razón Social
                </label>
                <input type="text" name="nombre_cliente" id="cliente_nombre" required maxlength="200" 
                       placeholder="Ej: Juan Pérez García o Empresa S.A. de C.V."
                       style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-size: 1rem; font-weight: 500; transition: 0.3s;"
                       onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'"
                       onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-id-card" style="margin-right: 8px;"></i>RTN
                </label>
                <input type="text" name="dni_rtn" id="cliente_rtn" required 
                       placeholder="0000-0000-00000" 
                       style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-family: monospace; font-size: 1rem; font-weight: 600; transition: 0.3s;"
                       onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'"
                       onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="margin-bottom: 35px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-phone" style="margin-right: 8px;"></i>Teléfono
                </label>
                <input type="text" name="telefono" id="cliente_telefono" required maxlength="20" 
                       placeholder="0000-0000"
                       style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-family: monospace; font-size: 1rem; font-weight: 600; transition: 0.3s;"
                       onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'"
                       onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="display:flex; gap:18px; margin-top: 40px;">
                <button type="submit" name="btn_guardar_cliente" id="cliente_btn_submit" style="flex:2; background:linear-gradient(135deg, #00f5ff, #a855f7); color:#030308; border:none; padding:18px 24px; border-radius:16px; font-weight:900; cursor:pointer; transition: 0.3s; font-size: 1rem; letter-spacing: 0.5px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.3);"
                        onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(0, 245, 255, 0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 245, 255, 0.3)'">
                    <i class="fas fa-save" style="margin-right: 10px;"></i>GUARDAR CLIENTE
                </button>
                <button type="button" onclick="cerrarModalCliente()" style="flex:1; background:rgba(236, 72, 153, 0.15); color:#ffffff; border:2px solid rgba(236, 72, 153, 0.3); padding:18px; border-radius:16px; cursor:pointer; font-weight: 700; transition: 0.3s; font-size: 1rem;"
                        onmouseover="this.style.background='rgba(236, 72, 153, 0.25)'; this.style.transform='translateY(-3px)'"
                        onmouseout="this.style.background='rgba(236, 72, 153, 0.15)'; this.style.transform='translateY(0)'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>

// Auto-formateo de RTN
document.getElementById('cliente_rtn').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    let formatted = "";
    if (value.length > 0) formatted += value.substr(0, 4);
    if (value.length > 4) formatted += '-' + value.substr(4, 4);
    if (value.length > 8) {
        formatted += '-' + value.substr(8, 6); // Acepta hasta 6 dígitos más para RTN de empresa
    }
    e.target.value = formatted;
});

// Auto-formateo de teléfono
document.getElementById('cliente_telefono').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    let formatted = "";
    if (value.length > 0) formatted += value.substr(0, 4);
    if (value.length > 4) formatted += '-' + value.substr(4, 4);
    e.target.value = formatted;
});

function abrirModalCliente() {
    document.getElementById('cliente_modal_titulo').innerText = "Registrar Nuevo Cliente";
    document.getElementById('cliente_btn_submit').name = "btn_guardar_cliente";
    document.getElementById('cliente_edit_id').value = "";
    document.getElementById('formCliente').reset();
    document.getElementById('modalCliente').style.display = 'flex';
}

function abrirModalEditarCliente(cliente) {
    document.getElementById('cliente_modal_titulo').innerText = "Actualizar Información de " + cliente.nombre_cliente;
    document.getElementById('cliente_btn_submit').name = "btn_editar_cliente";
    document.getElementById('cliente_edit_id').value = cliente.id_cliente;
    document.getElementById('cliente_nombre').value = cliente.nombre_cliente;
    document.getElementById('cliente_rtn').value = cliente.dni_rtn;
    document.getElementById('cliente_telefono').value = cliente.telefono;
    
    document.getElementById('modalCliente').style.display = 'flex';
}

function cerrarModalCliente() { 
    document.getElementById('modalCliente').style.display = 'none'; 
}

function confirmarEliminarCliente(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción eliminará al cliente del sistema y no se puede deshacer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        background: '#1e293b',
        color: '#fff'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "clientes?eliminar=" + id;
        }
    });
}

// Mostrar notificaciones de SweetAlert si hay parámetros en la URL (compatible con SPA)
(function clientesPageBoot() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('msj')) {
        const msj = urlParams.get('msj');
        if (msj === 'exito') {
            Swal.fire({
                title: '¡Éxito!',
                text: 'Operación realizada correctamente.',
                icon: 'success',
                timer: 3000,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#fff'
            });
        } else if (msj === 'eliminado') {
            Swal.fire({
                title: 'Eliminado',
                text: 'El cliente ha sido removido.',
                icon: 'info',
                timer: 3000,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#fff'
            });
        }
    }

    if (urlParams.has('error')) {
        const error = urlParams.get('error');
        let errorMsg = 'Ocurrió un error inesperado.';
        
        if (error === 'duplicado') errorMsg = 'El RTN ya está registrado.';
        if (error === 'campos_vacios') errorMsg = 'Los campos Nombre y RTN son obligatorios.';
        if (error === 'rtn_formato') errorMsg = 'Formato de RTN inválido.';

        Swal.fire({
            title: 'Error',
            text: errorMsg,
            icon: 'error',
            background: '#1e293b',
            color: '#fff'
        });
    }
})();
</script>
