<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 40px; width: calc(100% - 280px); box-sizing: border-box; color: white; font-family: 'Inter', sans-serif; position: relative; overflow: visible;">
    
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
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="margin: 0; font-size: 2.2rem; font-weight: 800; letter-spacing: -0.5px; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Historial de Movimientos</h1>
                <p style="color: #9ca3af; margin: 5px 0 0 0; font-size: 1rem;">Kardex detallado de entradas y salidas de ApexParts.</p>
            </div>
            <button onclick="document.getElementById('modalMov').style.display='flex'" 
                    style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 28px; border-radius: 12px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.3s; box-shadow: 0 4px 14px 0 rgba(0, 245, 255, 0.39);"
                    onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-plus-circle"></i> NUEVO MOVIMIENTO
            </button>
        </div>

    <?php if (isset($_GET['msj'])): ?>
        <?php 
            $esExito = ($_GET['msj'] == 'exito');
            $colorMsj = $esExito ? '#00f5ff' : '#ec4899';
            $bgMsj = $esExito ? 'rgba(0, 245, 255, 0.1)' : 'rgba(236, 72, 153, 0.1)';
            $bordeMsj = $esExito ? 'rgba(0, 245, 255, 0.2)' : 'rgba(236, 72, 153, 0.2)';
            $texto = ($esExito) ? "El movimiento se ha registrado correctamente." : htmlspecialchars($_GET['msj']);
        ?>
        <div style="background: <?php echo $bgMsj; ?>; color: <?php echo $colorMsj; ?>; border: 1px solid <?php echo $bordeMsj; ?>; padding: 18px; border-radius: 15px; margin-bottom: 30px; display: flex; align-items: center; gap: 12px; animation: slideDown 0.4s ease-out;">
            <i class="fas <?php echo $esExito ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>" style="font-size: 1.2rem;"></i> 
            <span style="font-weight: 600;"><?php echo $texto; ?></span>
        </div>
    <?php endif; ?>

    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 25px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
        <form action="movimientos" method="GET" style="display: flex; gap: 15px; align-items: center;">
            <div style="flex: 1; position: relative; display: flex; align-items: center;">
                <i class="fas fa-search" style="position: absolute; left: 15px; color: #00f5ff;"></i>
                <input type="text" name="buscar" placeholder="Filtrar historial..." 
                       value="<?php echo htmlspecialchars($_GET['buscar'] ?? ''); ?>" 
                       style="width: 100%; padding: 14px 14px 14px 45px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none;">
            </div>
            <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; cursor: pointer;">BUSCAR</button>
        </form>
    </div>

    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15);">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 1px;">
                    <th style="padding: 20px;">Fecha y Hora</th>
                    <th style="padding: 20px;">Producto</th>
                    <th style="padding: 20px;">Tipo Operación</th>
                    <th style="padding: 20px; text-align: center;">Cant.</th>
                    <th style="padding: 20px;">Responsable</th>
                    <th style="padding: 20px;">Motivo / Concepto</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($listaMovimientos)): ?>
                    <tr><td colspan="6" style="padding: 60px; text-align: center; color: #9ca3af;">No hay registros.</td></tr>
                <?php else: ?>
                    <?php foreach($listaMovimientos as $m): ?>
                    <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 20px; font-size: 0.8rem; color: #9ca3af;">
                            <?php echo date("d/m/Y", strtotime($m['fecha_movimiento'])); ?><br>
                            <span style="color: #6b7280;"><?php echo date("H:i:s", strtotime($m['fecha_movimiento'])); ?></span>
                        </td>
                        <td style="padding: 20px;">
                            <div style="font-weight: 700; color: #ffffff;"><?php echo htmlspecialchars($m['nombre_producto']); ?></div>
                            <div style="font-size: 0.75rem; color: #9ca3af;">Ref: #<?php echo $m['id_producto']; ?></div>
                        </td>
                        <td style="padding: 20px;">
                            <?php 
                                $esEntrada = (strtolower($m['nombre_tipo']) == 'entrada');
                                $color = $esEntrada ? '#00f5ff' : '#ec4899';
                                $bg = $esEntrada ? 'rgba(0, 245, 255, 0.1)' : 'rgba(236, 72, 153, 0.1)';
                            ?>
                            <span style="padding: 6px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 900; background: <?php echo $bg; ?>; color: <?php echo $color; ?>; border: 1px solid <?php echo $color; ?>33;">
                                <?php echo strtoupper($m['nombre_tipo']); ?>
                            </span>
                        </td>
                        <td style="padding: 20px; text-align: center; font-weight: 800;"><?php echo $m['cantidad']; ?></td>
                        <td style="padding: 20px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 30px; height: 30px; background: linear-gradient(135deg, #00f5ff, #a855f7); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: #030308; font-weight: bold;">
                                    <?php echo substr($m['nombre_empleado'], 0, 1) . substr($m['apellido_empleado'], 0, 1); ?>
                                </div>
                                <span style="font-size: 0.9rem; color: #cbd5e1;"><?php echo htmlspecialchars($m['nombre_empleado']); ?></span>
                            </div>
                        </td>
                        <td style="padding: 20px;">
                            <div style="color: #cbd5e1; font-weight: 600; font-size: 0.85rem;"><?php echo htmlspecialchars($m['descripcion_motivo']); ?></div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </div>
</div>

<div id="modalMov" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.95); align-items:center; justify-content:center; backdrop-filter: blur(10px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(20px); padding:40px; border-radius:32px; width:550px; border: 1px solid rgba(0, 245, 255, 0.2); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.8);">
        <h2 style="color:#ffffff; margin: 0 0 10px 0; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Registrar Movimiento</h2>
        <p style="color: #9ca3af; font-size: 0.9rem; margin-bottom: 30px;">Filtre el producto para una selección más rápida.</p>
        
        <form method="POST" action="movimientos" id="formMovimiento">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <div style="margin-bottom: 20px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Producto Seleccionado</label>
                <div style="position: relative; margin-top: 8px;">
                    <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #00f5ff;"></i>
                    <input type="text" id="buscador_prod" placeholder="Escriba nombre del producto..." 
                           style="width:100%; padding: 12px 12px 12px 45px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#00f5ff; border-radius: 12px; font-weight: 600; outline: none; margin-bottom: 8px; box-sizing: border-box;"
                           onkeyup="filtrarProductos()">
                </div>
                <select name="id_producto" id="select_prod" required style="width:100%; padding:14px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; font-weight: 600;">
                    <option value="">-- Resultados del filtro --</option>
                    <?php foreach($productos as $p): ?>
                        <option value="<?php echo $p['id_producto']; ?>" data-stock="<?php echo $p['stock']; ?>">
                            <?php echo htmlspecialchars($p['nombre_producto']); ?> (Stock: <?php echo $p['stock']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Operación</label>
                    <select name="id_tipo" id="select_tipo" required style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px;">
                        <?php foreach($tipos as $t): ?>
                            <option value="<?php echo $t['id_tipo']; ?>"><?php echo $t['nombre_tipo']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Cantidad</label>
                    <input type="number" name="cantidad" id="input_cant" min="1" required 
                           style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Responsable</label>
                    <select name="id_empleado" required style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px;">
                        <?php foreach($empleados as $e): ?>
                            <option value="<?php echo $e['id_empleado']; ?>"><?php echo htmlspecialchars($e['nombre'].' '.$e['apellido']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Motivo</label>
                    <select name="id_motivo" required style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px;">
                        <?php foreach($motivos as $mo): ?>
                            <option value="<?php echo $mo['id_motivo']; ?>"><?php echo htmlspecialchars($mo['descripcion_motivo']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:30px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 800; text-transform: uppercase;">Observaciones</label>
                <textarea name="observacion" rows="2" style="width:100%; padding:14px; margin-top:8px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; resize: none;"></textarea>
            </div>

            <div style="display:flex; gap:15px;">
                <button type="submit" name="btn_guardar_mov" style="flex:2; background:linear-gradient(135deg, #00f5ff, #a855f7); color:#030308; border:none; padding:18px; border-radius:14px; font-weight:800; cursor:pointer;">PROCESAR REGISTRO</button>
                <button type="button" onclick="cerrarModal()" style="flex:1; background:rgba(0, 245, 255, 0.1); color:#ffffff; border:1px solid rgba(0, 245, 255, 0.2); padding:18px; border-radius:14px; cursor:pointer;">CERRAR</button>
            </div>
        </form>
    </div>
</div>

<script>
// Función para filtrar el SELECT dinámicamente
function filtrarProductos() {
    const input = document.getElementById('buscador_prod');
    const filter = input.value.toLowerCase();
    const select = document.getElementById('select_prod');
    const options = select.options;

    for (let i = 1; i < options.length; i++) {
        const text = options[i].text.toLowerCase();
        options[i].style.display = text.includes(filter) ? "" : "none";
    }
}

function cerrarModal() {
    document.getElementById('modalMov').style.display = 'none';
    document.getElementById('buscador_prod').value = ''; // Limpiar buscador
    filtrarProductos(); // Resetear opciones
}

// Validación de Stock al enviar
document.getElementById('formMovimiento').addEventListener('submit', function(e) {
    const selectProd = document.getElementById('select_prod');
    const selectTipo = document.getElementById('select_tipo');
    const inputCant = document.getElementById('input_cant');
    
    const stock = parseInt(selectProd.options[selectProd.selectedIndex].getAttribute('data-stock')) || 0;
    const cant = parseInt(inputCant.value);
    const tipo = selectTipo.options[selectTipo.selectedIndex].text.toLowerCase();

    if (tipo !== 'entrada' && cant > stock) {
        alert(`Stock insuficiente. Solo hay ${stock} unidades.`);
        e.preventDefault();
    }
});
</script>