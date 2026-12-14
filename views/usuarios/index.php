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
            <path d="M0,100 L150,100 L200,150 L200,300 L150,350 L50,350 L0,400" stroke="rgba(0, 245, 255, 0.15)" stroke-width="1" fill="none" stroke-dasharray="5,5">
                <animate attributeName="stroke-dashoffset" from="100" to="0" dur="20s" repeatCount="indefinite"/>
            </path>
            <path d="M1000,200 L850,200 L800,250 L800,400 L850,450 L950,450 L1000,500" stroke="rgba(168, 85, 247, 0.15)" stroke-width="1" fill="none" stroke-dasharray="5,5">
                <animate attributeName="stroke-dashoffset" from="0" to="100" dur="25s" repeatCount="indefinite"/>
            </path>
            <path d="M0,600 L200,600 L250,550 L400,550 L450,500 L600,500 L650,550 L800,550 L850,600 L1000,600" stroke="rgba(0, 245, 255, 0.1)" stroke-width="1" fill="none" stroke-dasharray="10,10">
                <animate attributeName="stroke-dashoffset" from="200" to="0" dur="30s" repeatCount="indefinite"/>
            </path>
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
                <h1 style="font-size: 2.5rem; font-weight: 800; margin: 0; letter-spacing: -1px; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Gestión de Usuarios</h1>
                <p style="color: #9ca3af; margin: 8px 0 0 0; font-size: 1rem;">Control de accesos y roles del sistema.</p>
            </div>
            <button onclick="abrirModal()" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; padding: 14px 28px; border: none; border-radius: 12px; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 8px 20px rgba(0, 245, 255, 0.3);">
                <i class="fas fa-user-plus"></i> Nuevo Usuario
            </button>
        </div>
        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 25px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <form action="usuarios" method="GET" style="display: flex; gap: 15px;">
                <div style="flex: 1; position: relative; display: flex; align-items: center;">
                    <i class="fas fa-search" style="position: absolute; left: 15px; color: #00f5ff;"></i>
                    <input type="text" name="buscar" placeholder="Buscar por nombre real o nombre de usuario..." 
                           value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>"
                           style="width: 100%; padding: 14px 14px 14px 45px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none; transition: 0.3s;"
                           onfocus="this.style.borderColor='#00f5ff'">
                </div>
                <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;" onmouseover="this.style.transform='translateY(-2px)'">FILTRAR</button>
                <?php if(isset($_GET['buscar'])): ?>
                    <a href="usuarios" style="color: #9ca3af; text-decoration: none; align-self: center; font-weight: 600; font-size: 0.9rem; border-bottom: 1px solid rgba(0, 245, 255, 0.3);">Limpiar Filtros</a>
                <?php endif; ?>
            </form>
        </div>

    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15);">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px;">
                    <th style="padding: 20px;">ID</th>
                    <th style="padding: 20px;">Colaborador</th>
                    <th style="padding: 20px;">Login ID</th>
                    <th style="padding: 20px;">Nivel de Acceso</th>
                    <th style="padding: 20px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($listaUsuarios)): ?>
                    <tr><td colspan="5" style="padding: 60px; text-align: center; color: #9ca3af;">No existen usuarios registrados bajo este criterio.</td></tr>
                <?php else: ?>
                    <?php foreach($listaUsuarios as $user): ?>
                    <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s; margin-bottom: 8px;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 25px; color: #9ca3af; font-family: monospace;">#<?php echo str_pad($user['id_usuario'], 3, "0", STR_PAD_LEFT); ?></td>
                        <td style="padding: 25px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 38px; height: 38px; background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 2px solid rgba(0, 245, 255, 0.3);">
                                    <?php echo strtoupper(substr($user['nombre_completo'], 0, 1)); ?>
                                </div>
                                <div style="font-weight: 700; color: #ffffff; font-size: 1rem;"><?php echo htmlspecialchars($user['nombre_completo']); ?></div>
                            </div>
                        </td>
                        <td style="padding: 25px; color: #00f5ff; font-weight: 600;">@<?php echo htmlspecialchars($user['username']); ?></td>
                        <td style="padding: 25px;">
                            <?php 
                                $isAdmin = ($user['nombre_rol'] == 'Administrador');
                                $colorRol = $isAdmin ? '#00f5ff' : '#a855f7';
                                $bgRol = $isAdmin ? 'rgba(0, 245, 255, 0.1)' : 'rgba(168, 85, 247, 0.1)';
                            ?>
                            <span style="background: <?php echo $bgRol; ?>; color: <?php echo $colorRol; ?>; padding: 6px 14px; border-radius: 10px; font-size: 0.8rem; font-weight: 800; border: 1px solid <?php echo $colorRol; ?>33;">
                                <i class="fas <?php echo $isAdmin ? 'fa-shield-alt' : 'fa-cash-register'; ?>" style="margin-right: 5px;"></i>
                                <?php echo strtoupper($user['nombre_rol']); ?>
                            </span>
                        </td>
                        <td style="padding: 25px; text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 10px;">
                                <button onclick='abrirModalEditar(<?php echo json_encode($user); ?>)' 
                                        style="background: rgba(0, 245, 255, 0.1); border: 1px solid rgba(0, 245, 255, 0.2); color: #00f5ff; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: 0.2s;" 
                                        title="Modificar Datos">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="confirmarEliminar(<?php echo $user['id_usuario']; ?>)" 
                                        style="background: rgba(236, 72, 153, 0.1); border: 1px solid rgba(236, 72, 153, 0.2); color: #ec4899; padding: 8px 12px; border-radius: 8px; cursor: pointer;" 
                                        title="Revocar Acceso">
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

<div id="modalUsuario" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.9); align-items:center; justify-content:center; backdrop-filter: blur(10px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(20px); padding:40px; border-radius:32px; width:480px; border: 1px solid rgba(0, 245, 255, 0.2); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8); animation: slideUp 0.3s ease-out;">
        <h2 id="modal_titulo" style="color: #ffffff; margin-top: 0; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Nuevo Usuario</h2>
        <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 25px;">Defina las credenciales y el nivel de privilegio del colaborador.</p>
        
        <form id="formUsuario" method="POST" action="usuarios">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_usuario" id="edit_id">
            
            <div style="margin-bottom:18px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Nombre Completo</label>
                <input type="text" name="nombre" id="in_nombre" required 
                       pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$"
                       title="Solo se permiten letras y espacios"
                       oninput="validarSoloLetras(this)"
                       placeholder="Ej: Juan Pérez"
                       style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; outline: none; font-weight: 600;">
            </div>

            <div style="margin-bottom:18px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">ID de Acceso (Username)</label>
                <input type="text" name="username" id="in_username" required 
                       style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; outline: none; font-family: monospace;">
            </div>

            <div style="margin-bottom:18px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Clave de Seguridad</label>
                <input type="password" name="password" id="in_password" 
                       style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; outline: none;">
                <p id="pass_help" style="color: #9ca3af; display:none; font-size: 0.75rem; margin-top: 8px; font-style: italic;">
                    <i class="fas fa-info-circle"></i> Deje este campo vacío para conservar la contraseña actual.
                </p>
            </div>

            <div style="margin-bottom:30px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Perfil de Usuario</label>
                <select name="rol" id="in_rol" style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; outline: none; cursor: pointer; appearance: none; font-weight: 600;">
                    <option value="1"> Administrador </option>
                    <option value="2"> Cajero </option>
                </select>
            </div>

            <div style="display:flex; gap:15px;">
                <button type="submit" name="btn_guardar" id="btn_submit" style="flex:2; background:linear-gradient(135deg, #00f5ff, #a855f7); color:#030308; border:none; padding:18px; border-radius:14px; font-weight:900; cursor:pointer; letter-spacing: 0.5px;">ESTABLECER CREDENCIALES</button>
                <button type="button" onclick="cerrarModal()" style="flex:1; background:rgba(0, 245, 255, 0.1); color:#ffffff; border:1px solid rgba(0, 245, 255, 0.2); padding:18px; border-radius:14px; font-weight: 600; cursor:pointer;">CANCELAR</button>
            </div>
        </form>
    </div>
</div>

<script>
function validarSoloLetras(input) {
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
}

function abrirModal() {
    document.getElementById('modal_titulo').innerText = "Nuevo Usuario";
    document.getElementById('btn_submit').name = "btn_guardar";
    document.getElementById('formUsuario').reset();
    document.getElementById('edit_id').value = "";
    document.getElementById('in_password').required = true;
    document.getElementById('pass_help').style.display = "none";
    document.getElementById('modalUsuario').style.display = 'flex';
}

function abrirModalEditar(user) {
    document.getElementById('modal_titulo').innerText = "Editar Usuario";
    document.getElementById('btn_submit').name = "btn_editar";
    document.getElementById('edit_id').value = user.id_usuario;
    document.getElementById('in_nombre').value = user.nombre_completo;
    document.getElementById('in_username').value = user.username;
    document.getElementById('in_rol').value = user.id_rol;
    document.getElementById('in_password').required = false;
    document.getElementById('pass_help').style.display = "block";
    document.getElementById('modalUsuario').style.display = 'flex';
}

function cerrarModal() { document.getElementById('modalUsuario').style.display = 'none'; }

function confirmarEliminar(id) {
    if (confirm("¿Está seguro de que desea revocar el acceso a este usuario? No podrá volver a ingresar al sistema.")) {
        window.location.href = "usuarios?eliminar=" + id;
    }
}

window.addEventListener('keydown', (e) => { if (e.key === "Escape") cerrarModal(); });
window.onclick = function(event) {
    let modal = document.getElementById('modalUsuario');
    if (event.target == modal) cerrarModal();
}
</script>

<style>
@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

#in_nombre:invalid:not(:placeholder-shown) {
    border-color: #f87171 !important;
}
</style>