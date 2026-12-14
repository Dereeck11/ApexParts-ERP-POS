<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 40px; width: calc(100% - 280px); box-sizing: border-box; color: white; font-family: 'Inter', sans-serif; background: #030308; min-height: 100vh; position: relative; overflow: visible;">
    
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
                <h1 style="margin: 0; font-size: 2rem; color: #fff; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Control de Inventario</h1>
                <p style="color: #9ca3af; margin: 5px 0 0 0;">Supervisión de stock y niveles de existencia en ApexParts.</p>
            </div>
            <button onclick="window.print()" style="background: rgba(0, 245, 255, 0.1); border: 1px solid rgba(0, 245, 255, 0.2); color: #00f5ff; padding: 12px 24px; border-radius: 12px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.3s;" title="Imprimir listado actual">
                <i class="fas fa-file-pdf"></i> Generar Reporte
            </button>
        </div>

        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 20px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 25px;">
            <form action="inventario" method="GET" style="display: flex; gap: 15px;">
                <div style="flex: 1; position: relative; display: flex; align-items: center;">
                    <i class="fas fa-search" style="position: absolute; left: 15px; color: #00f5ff;"></i>
                    <input type="text" name="buscar" placeholder="Buscar por nombre de repuesto o código..." 
                           maxlength="100"
                           value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                           style="width: 100%; padding: 12px 12px 12px 45px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none; transition: border 0.3s;"
                           onfocus="this.style.borderColor='#00f5ff'">
                </div>
                <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 12px 25px; border-radius: 12px; font-weight: bold; cursor: pointer; transition: 0.3s;">BUSCAR</button>
                <?php if(isset($_GET['buscar']) && $_GET['buscar'] !== ''): ?>
                    <a href="inventario" style="color: #9ca3af; text-decoration: none; align-self: center; font-size: 0.9rem; border-bottom: 1px solid rgba(0, 245, 255, 0.3);">Limpiar filtros</a>
                <?php endif; ?>
            </form>
        </div>

        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.2);">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">
                        <th style="padding: 20px;">Repuesto / Detalle</th>
                        <th style="padding: 20px;">Precio Unit.</th>
                        <th style="padding: 20px;">Existencia</th>
                        <th style="padding: 20px;">Estado Stock</th>
                        <th style="padding: 20px; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($inventario)): ?>
                    <tr><td colspan="5" style="padding: 60px; text-align: center; color: #9ca3af;">No hay registros que coincidan con la búsqueda.</td></tr>
                <?php else: ?>
                    <?php foreach($inventario as $i): 
                        // Lógica de Semáforo de Inventario CORREGIDA
                        $stock = (int)$i['stock'];
                        
                        if($stock <= 0) { 
                            // Rojo para agotados
                            $color = "#ec4899"; $bg = "rgba(236, 72, 153, 0.1)"; $txt = "AGOTADO"; 
                        } elseif($stock < 5) { 
                            // Amarillo SOLO si es MENOR que 5 (4, 3, 2, 1)
                            $color = "#f97316"; $bg = "rgba(249, 115, 22, 0.1)"; $txt = "BAJO STOCK"; 
                        } else { 
                            // Verde para 5 unidades o más
                            $color = "#00f5ff"; $bg = "rgba(0, 245, 255, 0.1)"; $txt = "SUFICIENTE"; 
                        }
                    ?>
                    <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 20px;">
                            <div style="font-weight: 700; color: #ffffff;"><?php echo htmlspecialchars($i['nombre_producto'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div style="font-size: 0.8rem; color: #9ca3af; font-family: monospace;">SKU: AP-00<?php echo (int)$i['id_producto']; ?></div>
                        </td>
                        <td style="padding: 20px; color: #9ca3af;">L. <?php echo number_format($i['precio'], 2); ?></td>
                        <td style="padding: 20px; color: #ffffff; font-weight: bold; font-size: 1.1rem;"><?php echo $stock; ?></td>
                        <td style="padding: 20px;">
                            <span style="background: <?php echo $bg; ?>; color: <?php echo $color; ?>; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; border: 1px solid <?php echo $color; ?>44; display: inline-block;">
                                <i class="fas fa-circle" style="font-size: 0.5rem; vertical-align: middle; margin-right: 5px;"></i>
                                <?php echo $txt; ?>
                            </span>
                        </td>
                        <td style="padding: 20px; text-align: center;">
                            <button onclick='abrirModalAjuste(<?php echo json_encode($i, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)' 
                                    style="background:none; border:none; color:#00f5ff; cursor:pointer; font-size: 1.2rem; transition: transform 0.2s;" 
                                    onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'"
                                    title="Ajustar Stock Manualmente">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalAjuste" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.9); align-items:center; justify-content:center; backdrop-filter: blur(8px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(20px); padding:35px; border-radius:32px; width:400px; border: 1px solid rgba(0, 245, 255, 0.2); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8);">
        <h2 style="color: #ffffff; margin-bottom: 5px; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Ajustar Stock</h2>
        <p id="adj_nombre" style="color: #00f5ff; font-weight: bold; margin-bottom: 25px; font-size: 0.9rem; text-transform: uppercase;"></p>
        
        <form method="POST" action="inventario">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_producto" id="adj_id">
            <div style="margin-bottom:25px;">
                <label style="color:#00f5ff; font-size:0.85rem; display: block; margin-bottom: 10px;">Nueva cantidad disponible:</label>
                <input type="number" name="nuevo_stock" id="adj_stock" min="0" required 
                       style="width:100%; padding:15px; background:#0a0a0f; border:1px solid rgba(0, 245, 255, 0.2); color:#ffffff; border-radius:12px; font-size: 1.8rem; text-align: center; outline: none; font-weight: 800; font-family: monospace;">
                <small style="color: #9ca3af; margin-top: 8px; display: block;">* Ingrese la cantidad física real en estantería.</small>
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" name="btn_ajustar" style="flex:2; background:linear-gradient(135deg, #00f5ff, #a855f7); color:#030308; border:none; padding:16px; border-radius:12px; font-weight:800; cursor:pointer; transition: 0.3s;">
                    ACTUALIZAR STOCK
                </button>
                <button type="button" onclick="cerrarModalAjuste()" style="flex:1; background:rgba(0, 245, 255, 0.1); color:#ffffff; border:1px solid rgba(0, 245, 255, 0.2); padding:16px; border-radius:12px; font-weight: 600; cursor:pointer;">
                    CANCELAR
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalAjuste(p) {
    document.getElementById('adj_id').value = parseInt(p.id_producto);
    document.getElementById('adj_nombre').innerText = p.nombre_producto;
    document.getElementById('adj_stock').value = parseInt(p.stock);
    document.getElementById('modalAjuste').style.display = 'flex';
    setTimeout(() => document.getElementById('adj_stock').select(), 100);
}

function cerrarModalAjuste() {
    document.getElementById('modalAjuste').style.display = 'none';
}

window.onclick = function(e) {
    if (e.target === document.getElementById('modalAjuste')) cerrarModalAjuste();
}

document.addEventListener('keydown', (e) => {
    if (e.key === "Escape") cerrarModalAjuste();
});
</script>

<style>
@media print {
    body * { visibility: hidden; }
    div[style*="margin-left: 280px"], div[style*="margin-left: 280px"] * { visibility: visible; }
    div[style*="margin-left: 280px"] { position: absolute; left: 0; top: 0; width: 100% !important; margin-left: 0 !important; padding: 0 !important; }
    button, form, .fas, a { display: none !important; }
    table { width: 100% !important; border: 1px solid #000 !important; }
    th, td { color: black !important; border-bottom: 1px solid #ddd !important; }
}
</style>