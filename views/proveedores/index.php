<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 40px; width: calc(100% - 280px); box-sizing: border-box; color: white; min-height: 100vh; background: #030308; font-family: 'Inter', sans-serif; position: relative; overflow: visible;">
    
    <!-- Geometric Background Elements -->
    <div style="position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(0, 245, 255, 0.15) 0%, transparent 70%); border-radius: 50%; filter: blur(40px); animation: float 8s ease-in-out infinite; z-index: 0; pointer-events: none;"></div>
    <div style="position: absolute; bottom: -150px; left: -150px; width: 500px; height: 500px; background: radial-gradient(circle, rgba(168, 85, 247, 0.15) 0%, transparent 70%); border-radius: 50%; filter: blur(40px); animation: float 10s ease-in-out infinite reverse; z-index: 0; pointer-events: none;"></div>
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
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="margin: 0; font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Gestión de Proveedores</h1>
                <p style="color: #9ca3af; margin: 5px 0 0 0; font-size: 1rem;">Administra las empresas y contactos clave de ApexParts.</p>
            </div>
            <button onclick="abrirModalProv()" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 28px; border-radius: 12px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.3s; box-shadow: 0 10px 15px -3px rgba(0, 245, 255, 0.3);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-plus-circle"></i> NUEVO PROVEEDOR
            </button>
        </div>

        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 25px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <form action="index.php?url=proveedores" method="GET" style="display: flex; gap: 15px;">
                <div style="flex: 1; position: relative; display: flex; align-items: center;">
                    <i class="fas fa-search" style="position: absolute; left: 15px; color: #00f5ff;"></i>
                    <input type="text" name="buscar" placeholder="Buscar por nombre de empresa o RTN..."
                           value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>"
                           style="width: 100%; padding: 14px 14px 14px 45px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none; transition: 0.3s;"
                           onfocus="this.style.borderColor='#00f5ff'">
                </div>
                <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;">BUSCAR</button>
                <?php if(isset($_GET['buscar'])): ?>
                    <a href="index.php?url=proveedores" style="color: #9ca3af; text-decoration: none; align-self: center; font-weight: 600; font-size: 0.9rem; border-bottom: 1px solid rgba(0, 245, 255, 0.3);">Limpiar Filtros</a>
                <?php endif; ?>
            </form>
        </div>

        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15);">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px;">
                        <th style="padding: 20px;">Empresa / Distribuidora</th>
                        <th style="padding: 20px;">RTN Fiscal</th>
                        <th style="padding: 20px;">Información de Contacto</th>
                        <th style="padding: 20px; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($proveedores)): ?>
                    <tr><td colspan="4" style="padding: 60px; text-align: center; color: #9ca3af;">No se encontraron proveedores registrados.</td></tr>
                <?php else: ?>
                    <?php foreach($proveedores as $prov): ?>
                    <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 20px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 2px solid rgba(0, 245, 255, 0.3);">
                                    <?php echo strtoupper(substr($prov['nombre_empresa'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #ffffff; font-size: 1rem;"><?php echo htmlspecialchars($prov['nombre_empresa']); ?></div>
                                    <div style="font-size: 0.75rem; color: #00f5ff; font-weight: 600;">Socio Comercial Activo</div>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 20px; color: #9ca3af; font-family: monospace; font-size: 0.95rem;">
                            <span style="background: #0a0a0f; padding: 4px 8px; border-radius: 6px; border: 1px solid rgba(0, 245, 255, 0.2);">
                                <?php echo htmlspecialchars($prov['rtn'] ?: 'N/A'); ?>
                            </span>
                        </td>
                        <td style="padding: 20px;">
                            <div style="font-size: 0.85rem; display: flex; flex-direction: column; gap: 6px;">
                                <span style="color: #cbd5e1;"><i class="fas fa-phone-alt" style="width: 18px; color: #00f5ff;"></i> <?php echo htmlspecialchars($prov['telefono']); ?></span>
                                <span style="color: #9ca3af;"><i class="fas fa-envelope" style="width: 18px; color: #00f5ff;"></i> <?php echo htmlspecialchars($prov['email']); ?></span>
                            </div>
                        </td>
                        <td style="padding: 20px; text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 10px;">
                                <button onclick='abrirModalEditarProv(<?php echo json_encode($prov); ?>)' 
                                        style="background: rgba(0, 245, 255, 0.1); border: 1px solid rgba(0, 245, 255, 0.2); color: #00f5ff; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: 0.2s;" 
                                        title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="confirmarEliminarProv(<?php echo $prov['id_proveedor']; ?>, '<?php echo addslashes($prov['nombre_empresa']); ?>')" 
                                        style="background: rgba(236, 72, 153, 0.1); border: 1px solid rgba(236, 72, 153, 0.2); color: #ec4899; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: 0.2s;" 
                                        title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalProv" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.9); align-items:center; justify-content:center; backdrop-filter: blur(10px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(20px); padding:40px; border-radius:32px; width:500px; border: 1px solid rgba(0, 245, 255, 0.2); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8); animation: zoomIn 0.3s ease-out;">
        <h2 id="modal_titulo_prov" style="color: #ffffff; margin-top: 0; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Nuevo Proveedor</h2>
        <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 30px;">Registre la información legal y de contacto de la empresa proveedora.</p>
        
        <form id="formProveedor" method="POST" action="index.php?url=proveedores">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_proveedor" id="prov_id">
            
            <div style="margin-bottom:20px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Nombre de la Empresa</label>
                <input type="text" name="nombre_empresa" id="prov_nombre" required minlength="3" 
                       style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; outline: none; box-sizing: border-box; font-weight: 600;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">RTN (Identificación Fiscal)</label>
                <input type="text" name="rtn" id="prov_rtn" required 
                       placeholder="0000-0000-000000"
                       pattern="\d{4}-\d{4}-\d{6}" 
                       maxlength="16"
                       title="Formato: 0000-0000-000000 (14 dígitos)"
                       style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; outline: none; box-sizing: border-box; font-family: monospace;">
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; margin-bottom:30px;">
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Teléfono</label>
                    <input type="text" name="telefono" id="prov_tel" required
                           placeholder="0000-0000"
                           maxlength="9"
                           title="Formato: 0000-0000"
                           style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; outline: none; box-sizing: border-box;">
                </div>
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Email</label>
                    <input type="email" name="email" id="prov_email" required
                           placeholder="ejemplo@empresa.com"
                           style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; outline: none; box-sizing: border-box;">
                </div>
            </div>

            <div style="display:flex; gap:15px;">
                <button type="submit" name="btn_guardar" id="btn_submit_prov" style="flex:2; background:linear-gradient(135deg, #00f5ff, #a855f7); color:#030308; border:none; padding:18px; border-radius:14px; font-weight:900; cursor:pointer; transition: 0.3s; letter-spacing: 0.5px;">GUARDAR PROVEEDOR</button>
                <button type="button" onclick="cerrarModalProv()" style="flex:1; background:rgba(0, 245, 255, 0.1); color:#ffffff; border:1px solid rgba(0, 245, 255, 0.2); padding:18px; border-radius:14px; font-weight: 600; cursor:pointer;">CANCELAR</button>
            </div>
        </form>
    </div>
</div>

<script>
// Máscara y validación para RTN (0000-0000-000000)
document.getElementById('prov_rtn').addEventListener('input', function (e) {
    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,4})(\d{0,4})(\d{0,6})/);
    e.target.value = !x[2] ? x[1] : x[1] + '-' + x[2] + (x[3] ? '-' + x[3] : '');
});

// Máscara y validación para Teléfono (0000-0000)
document.getElementById('prov_tel').addEventListener('input', function (e) {
    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,4})(\d{0,4})/);
    e.target.value = !x[2] ? x[1] : x[1] + '-' + x[2];
});

function abrirModalProv() {
    document.getElementById('modal_titulo_prov').innerText = "Nuevo Proveedor";
    document.getElementById('btn_submit_prov').name = "btn_guardar";
    document.getElementById('formProveedor').reset();
    document.getElementById('prov_id').value = "";
    document.getElementById('modalProv').style.display = 'flex';
}

function abrirModalEditarProv(p) {
    document.getElementById('modal_titulo_prov').innerText = "Editar Proveedor";
    document.getElementById('btn_submit_prov').name = "btn_actualizar";
    document.getElementById('prov_id').value = p.id_proveedor;
    document.getElementById('prov_nombre').value = p.nombre_empresa;
    document.getElementById('prov_rtn').value = p.rtn;
    document.getElementById('prov_tel').value = p.telefono;
    document.getElementById('prov_email').value = p.email;
    document.getElementById('modalProv').style.display = 'flex';
}

function cerrarModalProv() { 
    document.getElementById('modalProv').style.display = 'none'; 
}

function confirmarEliminarProv(id, nombre) {
    if(confirm('¿Seguro que deseas eliminar al proveedor "' + nombre + '"? Esta acción no se puede deshacer si tiene registros asociados.')) {
        window.location.href = 'index.php?url=proveedores&eliminar=' + id;
    }
}

window.addEventListener('keydown', (e) => { if (e.key === "Escape") cerrarModalProv(); });
window.onclick = function(event) {
    let modal = document.getElementById('modalProv');
    if (event.target == modal) cerrarModalProv();
}
</script>

<style>
@keyframes zoomIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
/* Estilo para inputs inválidos */
input:invalid:not(:placeholder-shown) {
    border-color: #f87171 !important;
}
</style>