<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 40px; width: calc(100% - 280px); box-sizing: border-box; color: white; min-height: 100vh; background: #030308; position: relative; overflow: visible;">
    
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
    <?php if(isset($_GET['error'])): ?>
        <div style="background: rgba(236, 72, 153, 0.1); border: 1px solid rgba(236, 72, 153, 0.2); color: #ec4899; padding: 15px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-exclamation-circle"></i>
            <span>
                <?php 
                    switch($_GET['error']){
                        case 'duplicado': echo "Error: El número de identidad ya está registrado."; break;
                        case 'campos_vacios': echo "Error: Todos los campos son obligatorios."; break;
                        case 'identidad_formato': echo "Error: El formato de identidad debe ser 0000-0000-00000."; break;
                        default: echo "Ocurrió un error inesperado.";
                    }
                ?>
            </span>
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['msj'])): ?>
        <div style="background: rgba(0, 245, 255, 0.1); border: 1px solid rgba(0, 245, 255, 0.2); color: #00f5ff; padding: 15px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-check-circle"></i>
            <span>
                <?php 
                    if($_GET['msj'] == 'eliminado') {
                        echo "Empleado eliminado exitosamente del sistema.";
                    } elseif($_GET['msj'] == 'exito') {
                        echo "Operación realizada con éxito en el personal de ApexParts.";
                    }
                ?>
            </span>
        </div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="margin: 0; font-size: 2rem; color: #fff; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Gestión de Empleados</h1>
            <p style="color: #9ca3af; margin: 5px 0 0 0;">Panel administrativo para el personal de ApexParts.</p>
        </div>
        <button onclick="abrirModalEmpleado()" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 12px 24px; border-radius: 12px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; box-shadow: 0 8px 20px rgba(0, 245, 255, 0.3);">
            <i class="fas fa-user-plus"></i> Registrar Empleado
        </button>
    </div>

    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 20px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 25px;">
        <form action="empleados" method="GET" style="display: flex; gap: 15px; align-items: center;">
            <div style="flex: 1; position: relative; display: flex; align-items: center;">
                <i class="fas fa-search" style="position: absolute; left: 15px; color: #00f5ff;"></i>
                <input type="text" name="buscar" placeholder="Buscar por nombre, DNI o cargo..." 
                       maxlength="100"
                       value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                       style="width: 100%; padding: 12px 12px 12px 45px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none;">
            </div>
            <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 12px 25px; border-radius: 12px; font-weight: bold; cursor: pointer;">BUSCAR</button>
            
            <?php if(isset($_GET['buscar']) && $_GET['buscar'] !== ''): ?>
                <a href="empleados" style="background: rgba(236, 72, 153, 0.1); color: #ec4899; border: 1px solid rgba(236, 72, 153, 0.2); padding: 10px 20px; border-radius: 12px; font-weight: bold; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 5px;">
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
                    <th style="padding: 20px;">Empleado</th>
                    <th style="padding: 20px;">Identidad (DNI)</th>
                    <th style="padding: 20px;">Cargo / Puesto</th>
                    <th style="padding: 20px;">Estado</th>
                    <th style="padding: 20px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($listaEmpleados)): ?>
                    <tr><td colspan="6" style="padding: 60px; text-align: center; color: #9ca3af;">No se encontraron empleados registrados.</td></tr>
                <?php else: ?>
                    <?php foreach($listaEmpleados as $emp): ?>
                    <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 20px; color: #9ca3af; font-family: monospace;"><?php echo str_pad((int)$emp['id_empleado'], 4, "0", STR_PAD_LEFT); ?></td>
                        <td style="padding: 20px; font-weight: 600; color: #ffffff;"><?php echo htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td style="padding: 20px; color: #9ca3af;"><?php echo htmlspecialchars($emp['identidad'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td style="padding: 20px; color: #cbd5e1;"><?php echo htmlspecialchars($emp['cargo'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td style="padding: 20px;">
                            <span style="background: <?php echo ($emp['estado'] == 'Activo') ? 'rgba(0, 245, 255, 0.1)' : 'rgba(236, 72, 153, 0.1)'; ?>; 
                                         color: <?php echo ($emp['estado'] == 'Activo') ? '#00f5ff' : '#ec4899'; ?>; 
                                         padding: 6px 14px; border-radius: 8px; font-size: 0.75rem; font-weight: 700;">
                                <?php echo strtoupper(htmlspecialchars($emp['estado'])); ?>
                            </span>
                        </td>
                        <td style="padding: 20px; text-align: center;">
                            <button onclick='abrirModalEditarEmpleado(<?php echo json_encode($emp, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)' 
                                    style="background:none; border:none; color:#00f5ff; cursor:pointer; margin-right: 12px;" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="confirmarEliminarEmpleado(<?php echo (int)$emp['id_empleado']; ?>)" 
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

<div id="modalEmpleado" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.95); align-items:center; justify-content:center; backdrop-filter: blur(12px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.08), rgba(168, 85, 247, 0.04)); backdrop-filter: blur(25px); padding:50px; border-radius:40px; width:620px; border: 1px solid rgba(0, 245, 255, 0.25); box-shadow: 0 30px 60px rgba(0,0,0,0.9);">
        <div style="text-align: center; margin-bottom: 35px;">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #00f5ff, #a855f7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.3);">
                <i class="fas fa-user-tie" style="font-size: 28px; color: #030308;"></i>
            </div>
            <h2 id="emp_modal_titulo" style="color: #ffffff; margin: 0 0 8px 0; font-weight: 800; font-size: 1.8rem; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Registrar Empleado</h2>
            <p style="color: #9ca3af; margin: 0; font-size: 0.95rem;">Complete la información del personal</p>
        </div>
        
        <form method="POST" action="empleados" id="formEmpleado">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_empleado" id="emp_edit_id">
            
            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-user" style="margin-right: 8px;"></i>Nombre(s)
                </label>
                <input type="text" name="nombre" id="emp_nombre" required maxlength="50" pattern="[A-Za-zÁéíóúÁÉÍÓÚñÑ ]+" title="Solo letras y espacios" placeholder="Ej: Juan Carlos" style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-size: 1rem; font-weight: 500; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-user-tag" style="margin-right: 8px;"></i>Apellido(s)
                </label>
                <input type="text" name="apellido" id="emp_apellido" required maxlength="50" pattern="[A-Za-zÁéíóúÁÉÍÓÚñÑ ]+" title="Solo letras y espacios" placeholder="Ej: Pérez García" style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-size: 1rem; font-weight: 500; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-id-card" style="margin-right: 8px;"></i>Identidad (DNI Honduras)
                </label>
                <input type="text" name="identidad" id="emp_identidad" required placeholder="0000-0000-00000" pattern="\d{4}-\d{4}-\d{5}" maxlength="15" title="Formato requerido: 0000-0000-00000" style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-family: monospace; font-size: 1rem; font-weight: 600; letter-spacing: 1px; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 35px;">
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                        <i class="fas fa-briefcase" style="margin-right: 8px;"></i>Cargo / Puesto
                    </label>
                    <select name="id_puesto" id="emp_cargo" required style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-size: 1rem; font-weight: 500; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
                        <option value="" disabled selected>Seleccione puesto</option>
                        <?php foreach($listaPuestos as $p): ?>
                            <option value="<?php echo (int)$p['id_puesto']; ?>"><?php echo htmlspecialchars($p['nombre_puesto']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                        <i class="fas fa-toggle-on" style="margin-right: 8px;"></i>Estado
                    </label>
                    <select name="id_estado" id="emp_estado" required style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-size: 1rem; font-weight: 500; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
                        <?php foreach($listaEstados as $e): ?>
                            <option value="<?php echo (int)$e['id_estado']; ?>"><?php echo htmlspecialchars($e['nombre_estado']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:18px; margin-top: 40px;">
                <button type="submit" name="btn_guardar_emp" id="emp_btn_submit" style="flex:2; background:linear-gradient(135deg, #00f5ff, #a855f7); color:#030308; border:none; padding:18px 24px; border-radius:16px; font-weight:900; cursor:pointer; transition: 0.3s; font-size: 1rem; letter-spacing: 0.5px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.3);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(0, 245, 255, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 245, 255, 0.3)'">
                    <i class="fas fa-save" style="margin-right: 10px;"></i>GUARDAR INFORMACIÓN
                </button>
                <button type="button" onclick="cerrarModalEmpleado()" style="flex:1; background:rgba(236, 72, 153, 0.15); color:#ffffff; border:2px solid rgba(236, 72, 153, 0.3); padding:18px; border-radius:16px; cursor:pointer; font-weight: 700; transition: 0.3s; font-size: 1rem;" onmouseover="this.style.background='rgba(236, 72, 153, 0.25)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='rgba(236, 72, 153, 0.15)'; this.style.transform='translateY(0)'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// VALIDACIÓN: Auto-formateo de identidad DNI Honduras (0000-0000-00000)
document.getElementById('emp_identidad').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, ''); // Solo números
    let formatted = "";
    if (value.length > 0) formatted += value.substr(0, 4);
    if (value.length > 4) formatted += '-' + value.substr(4, 4);
    if (value.length > 8) formatted += '-' + value.substr(8, 5);
    e.target.value = formatted;
});

function abrirModalEmpleado() {
    document.getElementById('emp_modal_titulo').innerText = "Registrar Nuevo Empleado";
    document.getElementById('emp_btn_submit').name = "btn_guardar_emp";
    document.getElementById('emp_edit_id').value = "";
    document.getElementById('formEmpleado').reset();
    document.getElementById('emp_estado').value = "1"; // Activo por defecto
    document.getElementById('modalEmpleado').style.display = 'flex';
}

function abrirModalEditarEmpleado(emp) {
    document.getElementById('emp_modal_titulo').innerText = "Actualizar Información de " + emp.nombre;
    document.getElementById('emp_btn_submit').name = "btn_editar_emp";
    document.getElementById('emp_edit_id').value = emp.id_empleado;
    document.getElementById('emp_nombre').value = emp.nombre;
    document.getElementById('emp_apellido').value = emp.apellido;
    document.getElementById('emp_identidad').value = emp.identidad;
    document.getElementById('emp_cargo').value = emp.id_puesto;
    document.getElementById('emp_estado').value = emp.id_estado;
    document.getElementById('modalEmpleado').style.display = 'flex';
}

function cerrarModalEmpleado() { 
    document.getElementById('modalEmpleado').style.display = 'none'; 
}

function confirmarEliminarEmpleado(id) {
    if (confirm("¿Estás seguro de eliminar este registro? Esta acción no se puede deshacer.")) {
        window.location.href = "empleados?eliminar=" + id;
    }
}
</script>