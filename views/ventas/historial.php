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
                <h1 style="margin: 0; font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Auditoría de Ventas</h1>
                <p style="color: #9ca3af; margin: 5px 0 0 0; font-size: 1rem;">Historial centralizado y control de estados de facturación.</p>
            </div>
            <div style="background: rgba(0, 245, 255, 0.1); color: #00f5ff; padding: 15px 25px; border-radius: 12px; border: 1px solid rgba(0, 245, 255, 0.2); display: flex; align-items: center; gap: 12px;">
                <div style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; width: 35px; height: 35px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.8;">Registros Totales</div>
                    <div style="font-size: 1.2rem; font-weight: 800;"><?php echo count($listaFacturas); ?> Documentos</div>
                </div>
            </div>
        </div>

        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 25px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <form action="ventas" method="GET" style="display: flex; gap: 15px;">
                <div style="flex: 1; position: relative; display: flex; align-items: center;">
                    <i class="fas fa-search" style="position: absolute; left: 15px; color: #00f5ff;"></i>
                    <input type="text" name="buscar" placeholder="N° Factura, Nombre de Cliente o Usuario Vendedor..." 
                           value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>"
                           style="width: 100%; padding: 14px 14px 14px 45px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none; transition: 0.3s;" 
                           onfocus="this.style.borderColor='#00f5ff'">
                </div>
                <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;">BUSCAR</button>
                <?php if(isset($_GET['buscar'])): ?>
                    <a href="ventas" style="color: #9ca3af; text-decoration: none; align-self: center; font-weight: 600; font-size: 0.9rem; border-bottom: 1px solid rgba(0, 245, 255, 0.3);">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>

        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15);">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px;">
                        <th style="padding: 20px;">Emisión</th>
                        <th style="padding: 20px;">Documento</th>
                        <th style="padding: 20px;">Cliente / Razón Social</th>
                        <th style="padding: 20px;">Vendedor</th>
                        <th style="padding: 20px;">Monto Total</th>
                        <th style="padding: 20px; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($listaFacturas)): ?>
                    <tr><td colspan="6" style="padding: 60px; text-align: center; color: #9ca3af;">No se encontraron facturas en el sistema.</td></tr>
                <?php else: ?>
                    <?php foreach($listaFacturas as $f): 
                        $esAnulada = ($f['estado'] ?? 'ACTIVA') == 'ANULADA';
                        $estiloRow = $esAnulada ? 'opacity: 0.6;' : '';
                    ?>
                    <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s; <?php echo $estiloRow; ?>" 
                        onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" 
                        onmouseout="this.style.background='transparent'">
                        
                        <td style="padding: 20px;">
                            <div style="font-weight: 600; color: #ffffff;"><?php echo date('d/m/Y', strtotime($f['fecha'])); ?></div>
                            <div style="font-size: 0.75rem; color: #9ca3af;"><?php echo date('H:i A', strtotime($f['fecha'])); ?></div>
                        </td>

                        <td style="padding: 20px;">
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <span style="background: #0a0a0f; color: <?php echo $esAnulada ? '#ec4899' : '#00f5ff'; ?>; padding: 4px 10px; border-radius: 6px; font-family: 'JetBrains Mono', monospace; border: 1px solid <?php echo $esAnulada ? 'rgba(236, 72, 153, 0.2)' : 'rgba(0, 245, 255, 0.2)'; ?>; font-size: 0.9rem; width: fit-content; <?php echo $esAnulada ? 'text-decoration: line-through;' : ''; ?>">
                                    #<?php echo $f['num_factura']; ?>
                                </span>
                                <?php if($esAnulada): ?>
                                    <span style="font-size: 0.65rem; color: #ec4899; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;"><i class="fas fa-ban"></i> ANULADA</span>
                                <?php else: ?>
                                    <span style="font-size: 0.65rem; color: #00f5ff; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;"><i class="fas fa-check-circle"></i> VÁLIDA</span>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td style="padding: 20px;">
                            <div style="color: #e2e8f0; font-weight: 600; <?php echo $esAnulada ? 'text-decoration: line-through;' : ''; ?>">
                                <?php echo htmlspecialchars($f['nombre_cliente'] ?? 'CONSUMIDOR FINAL'); ?>
                            </div>
                        </td>

                        <td style="padding: 20px; color: #9ca3af;">
                            <div style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem;">
                                <i class="fas fa-user-circle" style="color: #00f5ff;"></i>
                                <?php echo htmlspecialchars($f['vendedor']); ?>
                            </div>
                        </td>

                        <td style="padding: 20px;">
                            <div style="color: <?php echo $esAnulada ? '#ec4899' : '#00f5ff'; ?>; font-weight: 800; font-size: 1.1rem; <?php echo $esAnulada ? 'text-decoration: line-through;' : ''; ?>">
                                L. <?php echo number_format($f['total'], 2); ?>
                            </div>
                        </td>


                        <td style="padding: 20px; text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 12px;">
                                <button onclick="window.open('index.php?url=ticket/ver&id=<?php echo $f['id_venta']; ?>','_blank','width=420,height=720')"
                                        style="display:inline-flex;align-items:center;gap:6px;padding:8px 12px;
                                                background:rgba(0,245,255,0.1);color:#00f5ff;border:1px solid rgba(0, 245, 255, 0.2);
                                                border-radius:8px;font-size:0.8rem;font-weight:600;cursor:pointer;">

                                    <i class="fas fa-search-plus"></i>
                                </button>

                                <button onclick="window.open('index.php?url=factura/ver&id=<?php echo $f['id_venta']; ?>','_blank','width=900,height=700')"
                                        style="display:inline-flex;align-items:center;gap:6px;padding:8px 12px;
                                                background:rgba(0,245,255,0.1);color:#00f5ff;border:1px solid rgba(0, 245, 255, 0.2);
                                                border-radius:8px;font-size:0.8rem;font-weight:600;cursor:pointer;" 
                                        title="Ver Factura Formal A4">
                                    📄
                                </button>

                                <?php if(!$esAnulada): ?>
                                <button onclick="confirmarAnulacion('<?php echo $f['id_venta']; ?>', '<?php echo $f['num_factura']; ?>')"
                                        style="background: rgba(236, 72, 153, 0.1); border: 1px solid rgba(236, 72, 153, 0.2); color: #ec4899; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: 0.2s;" 
                                        title="Anular Operación">
                                    <i class="fas fa-trash-restore"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalDetalle" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.85); align-items:center; justify-content:center; backdrop-filter: blur(10px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(20px); padding:40px; border-radius:32px; width:700px; border: 1px solid rgba(0, 245, 255, 0.2); max-height: 85vh; display: flex; flex-direction: column; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8); animation: zoomIn 0.2s ease-out;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid rgba(0, 245, 255, 0.1); padding-bottom: 20px;">
            <div>
                <h2 style="color: #ffffff; margin: 0; font-size: 1.6rem; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Detalle de Venta</h2>
                <span style="color: #00f5ff; font-family: monospace; font-size: 1.1rem;" id="txt_num_factura"></span>
            </div>
            <button onclick="cerrarModalDetalle()" style="background: rgba(0, 245, 255, 0.1); border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div id="contenedorDetalles" style="overflow-y: auto; flex: 1; padding-right: 10px; min-height: 200px;">
            </div>

        <div style="margin-top: 30px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid rgba(0, 245, 255, 0.1); padding-top: 20px;">
            <button onclick="window.print()" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 28px; border-radius: 12px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-print"></i> RE-IMPRIMIR
            </button>
            <button onclick="cerrarModalDetalle()" style="background: rgba(0, 245, 255, 0.1); color: #ffffff; border: 1px solid rgba(0, 245, 255, 0.2); padding: 14px 28px; border-radius: 12px; font-weight: 700; cursor: pointer;">CERRAR</button>
        </div>
    </div>
</div>

<script>
function verDetalleFactura(idVenta, numFactura) {
    document.getElementById('txt_num_factura').innerText = "#" + numFactura;
    document.getElementById('contenedorDetalles').innerHTML = `
        <div style="text-align: center; padding: 50px;">
            <i class="fas fa-spinner fa-spin fa-3x" style="color: #38bdf8; margin-bottom: 15px;"></i>
            <p style="color: #94a3b8; font-weight: 600;">Sincronizando base de datos...</p>
        </div>`;
    document.getElementById('modalDetalle').style.display = 'flex';

    fetch('obtener-detalle-venta?id=' + idVenta)
        .then(response => response.text())
        .then(html => {
            document.getElementById('contenedorDetalles').innerHTML = html;
        })
        .catch(err => {
            document.getElementById('contenedorDetalles').innerHTML = `
                <div style="background: rgba(248, 113, 113, 0.1); border: 1px solid #f87171; padding: 20px; border-radius: 12px; text-align: center; color: #f87171;">
                    <i class="fas fa-exclamation-triangle"></i> Error al recuperar los datos. Verifique su conexión.
                </div>`;
        });
}

function confirmarAnulacion(id, num) {
    if(confirm('🚨 ADVERTENCIA DE SEGURIDAD 🚨\n\n¿Realmente desea ANULAR la factura ' + num + '?\n\nEsta operación:\n1. Invalidará el comprobante.\n2. Retornará automáticamente los productos al stock.\n3. Afectará el reporte de caja diario.')) {
        window.location.href = 'anular-factura?id=' + id;
    }
}

function cerrarModalDetalle() {
    document.getElementById('modalDetalle').style.display = 'none';
}

window.addEventListener('keydown', (e) => { if (e.key === "Escape") cerrarModalDetalle(); });
window.onclick = function(event) {
    let modal = document.getElementById('modalDetalle');
    if (event.target == modal) cerrarModalDetalle();
}
</script>

<style>
@keyframes zoomIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}
/* Estilo para el scrollbar del detalle */
#contenedorDetalles::-webkit-scrollbar { width: 6px; }
#contenedorDetalles::-webkit-scrollbar-track { background: transparent; }
#contenedorDetalles::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
#contenedorDetalles::-webkit-scrollbar-thumb:hover { background: #38bdf8; }
</style>