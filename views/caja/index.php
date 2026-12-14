<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 60px; width: calc(100% - 280px); color: white; background: #030308; min-height: 100vh; font-family: 'Inter', sans-serif; box-sizing: border-box; position: relative; overflow: hidden;">
    
    <!-- Geometric Background Elements -->
    <div style="position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(0, 245, 255, 0.15) 0%, transparent 70%); border-radius: 50%; filter: blur(40px); animation: float 8s ease-in-out infinite;"></div>
    <div style="position: absolute; bottom: -150px; left: -150px; width: 500px; height: 500px; background: radial-gradient(circle, rgba(168, 85, 247, 0.15) 0%, transparent 70%); border-radius: 50%; filter: blur(40px); animation: float 10s ease-in-out infinite reverse;"></div>
    <div style="position: absolute; top: 50%; right: 10%; width: 200px; height: 200px; border: 2px solid rgba(0, 245, 255, 0.1); border-radius: 50%; animation: pulse 6s ease-in-out infinite;"></div>
    <div style="position: absolute; bottom: 20%; left: 5%; width: 150px; height: 150px; border: 2px solid rgba(168, 85, 247, 0.1); border-radius: 50%; animation: pulse 8s ease-in-out infinite reverse;"></div>
    <div style="position: absolute; top: 20%; left: 20%; width: 100px; height: 100px; background: linear-gradient(45deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.1)); transform: rotate(45deg); animation: rotate 20s linear infinite;"></div>
    <div style="position: absolute; top: 60%; right: 20%; width: 80px; height: 80px; background: linear-gradient(45deg, rgba(236, 72, 153, 0.1), rgba(249, 115, 22, 0.1)); transform: rotate(45deg); animation: rotate 15s linear infinite reverse;"></div>
    
    <!-- Circuit Lines - AI Style -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; opacity: 0.3;">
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

    <header style="margin-bottom: 40px;" class="animate-fade-in">
        <div>
            <h1 style="font-size: 2.5rem; font-weight: bold; margin: 0; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Cuadrar Caja</h1>
            <p style="color: #9ca3af; font-size: 1.1rem;">Cierre de caja diario y auditoría de ventas.</p>
        </div>
    </header>

    <?php if(isset($error)): ?>
        <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #f87171; padding: 15px; border-radius: 12px; margin-bottom: 30px;">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if($exito): ?>
        <div style="background: rgba(74, 222, 128, 0.2); border: 1px solid #22c55e; color: #4ade80; padding: 15px; border-radius: 12px; margin-bottom: 30px;">
            <i class="fas fa-check-circle"></i> <strong>¡Cierre de caja exitoso!</strong> El arqueo ha sido guardado correctamente.
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; box-sizing: border-box;">
        
        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(10px); padding: 35px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); position: relative; overflow: hidden; box-sizing: border-box;">
            <div style="position: absolute; top: 0; right: 0; width: 100px; height: 100px; background: linear-gradient(135deg, transparent 50%, rgba(0, 245, 255, 0.1) 100%);"></div>
            
            <h3 style="color: #00f5ff; text-transform: uppercase; letter-spacing: 2px; font-size: 0.85rem; margin-bottom: 25px; font-weight: 700;">Ventas registradas hoy</h3>
            
            <div style="margin-bottom: 30px;">
                <span style="color: #9ca3af; display: block; margin-bottom: 5px; font-size: 0.9rem;">Total Facturado:</span>
                <span style="font-size: 4rem; font-weight: 800; color: #00f5ff; display: block; line-height: 1;">
                    L. <?php echo number_format((float)($resumen['total_ventas'] ?? 0), 2); ?>
                </span>
            </div>

            <div style="display: flex; gap: 20px; align-items: center; padding-top: 20px; border-top: 1px solid rgba(0, 245, 255, 0.15);">
                <div style="background: rgba(0, 245, 255, 0.1); padding: 10px 20px; border-radius: 12px; border: 1px solid rgba(0, 245, 255, 0.2);">
                    <span style="color: #9ca3af; font-size: 0.8rem; display: block;">Transacciones</span>
                    <strong style="font-size: 1.2rem; color: #ffffff;"><?php echo (int)($resumen['num_ventas'] ?? 0); ?></strong>
                </div>
            </div>
        </div>

        <div style="background: linear-gradient(145deg, rgba(168, 85, 247, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(10px); padding: 35px; border-radius: 32px; border: 1px solid rgba(168, 85, 247, 0.15); box-sizing: border-box;">
            <h3 style="color: #a855f7; text-transform: uppercase; letter-spacing: 2px; font-size: 0.85rem; margin-bottom: 25px; font-weight: 700;">Verificación de Efectivo</h3>
            
            <form action="index.php?url=caja/cerrar" method="POST" id="formArqueo" style="box-sizing: border-box;">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div style="margin-bottom: 25px; box-sizing: border-box;">
                    <label style="display: block; color: #9ca3af; margin-bottom: 12px; font-size: 0.95rem;">Monto total contado en físico:</label>
                    <div style="position: relative; width: 100%; box-sizing: border-box;">
                        <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #a855f7; font-weight: bold; font-size: 1.2rem; pointer-events: none;">L.</span>
                        
                        <input type="number" step="0.01" min="0" name="monto_real" id="monto_real" placeholder="0.00" required
                               style="width: 100%; padding: 18px 18px 18px 45px; background: #0a0a0f; border: 2px solid rgba(168, 85, 247, 0.2); border-radius: 12px; color: #ffffff; font-size: 1.5rem; font-weight: 700; outline: none; transition: 0.3s; box-sizing: border-box; display: block;">
                    </div>
                </div>

                <div id="mensajeDiferencia" style="padding: 20px; border-radius: 12px; margin-bottom: 25px; display: none; font-size: 1rem; text-align: center; box-sizing: border-box;">
                </div>
                
                <button type="submit" id="btnCerrar" style="width: 100%; padding: 20px; background: linear-gradient(135deg, #00f5ff, #a855f7); border: none; color: #030308; font-weight: 800; border-radius: 12px; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; font-size: 1rem; box-sizing: border-box;">
                    Finalizar Arqueo y Cerrar Caja
                </button>
            </form>
        </div>
    </div>

    <!-- Historial de Arqueos -->
    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); backdrop-filter: blur(10px); padding: 35px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-top: 30px;">
        <h3 style="color: #00f5ff; text-transform: uppercase; letter-spacing: 2px; font-size: 0.85rem; margin-bottom: 25px; font-weight: 700;">Historial de Arqueos de Caja</h3>

        <?php if(empty($arqueos)): ?>
            <div style="background: rgba(0, 10, 15, 0.5); padding: 40px; border-radius: 12px; text-align: center; color: #9ca3af; border: 1px solid rgba(0, 245, 255, 0.1);">
                <i class="fas fa-history" style="font-size: 2rem; margin-bottom: 15px; display: block; color: #00f5ff;"></i>
                <p>No hay arqueos registrados aún.</p>
                <p style="font-size: 0.8rem; margin-top: 10px;">Cierra la caja por primera vez para ver el historial aquí.</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px;">
                            <th style="padding: 15px;">Fecha</th>
                            <th style="padding: 15px;">Usuario</th>
                            <th style="padding: 15px; text-align: right;">Monto Sistema</th>
                            <th style="padding: 15px; text-align: right;">Monto Real</th>
                            <th style="padding: 15px; text-align: right;">Diferencia</th>
                            <th style="padding: 15px; text-align: center;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($arqueos as $arqueo): ?>
                            <?php
                                $diferencia = floatval($arqueo['diferencia']);
                                $estado = 'CUADRADA';
                                $estado_color = '#00f5ff';
                                $estado_bg = 'rgba(0, 245, 255, 0.1)';

                                if ($diferencia < -0.01) {
                                    $estado = 'FALTANTE';
                                    $estado_color = '#ec4899';
                                    $estado_bg = 'rgba(236, 72, 153, 0.1)';
                                } elseif ($diferencia > 0.01) {
                                    $estado = 'SOBRANTE';
                                    $estado_color = '#a855f7';
                                    $estado_bg = 'rgba(168, 85, 247, 0.1)';
                                }
                            ?>
                            <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 15px;">
                                    <div style="color: #ffffff; font-weight: 700; font-size: 0.9rem;">
                                        <?php echo date('d/m/Y', strtotime($arqueo['fecha_arqueo'])); ?>
                                    </div>
                                    <div style="font-size: 0.75rem; color: #9ca3af;">
                                        <?php echo isset($arqueo['hora_arqueo']) ? $arqueo['hora_arqueo'] : '00:00:00'; ?>
                                    </div>
                                </td>
                                <td style="padding: 15px; color: #cbd5e1; font-weight: 600; font-size: 0.9rem;">
                                    <?php echo htmlspecialchars($arqueo['nombre_usuario'] ?? 'Desconocido'); ?>
                                </td>
                                <td style="padding: 15px; text-align: right; color: #9ca3af; font-family: monospace; font-size: 0.9rem;">
                                    L. <?php echo number_format(floatval($arqueo['monto_sistema']), 2); ?>
                                </td>
                                <td style="padding: 15px; text-align: right; color: #cbd5e1; font-family: monospace; font-size: 0.9rem; font-weight: 600;">
                                    L. <?php echo number_format(floatval($arqueo['monto_real']), 2); ?>
                                </td>
                                <td style="padding: 15px; text-align: right;">
                                    <span style="color: <?php echo $estado_color; ?>; font-family: monospace; font-size: 0.95rem; font-weight: 700;">
                                        <?php echo $diferencia >= 0 ? '+' : ''; ?><?php echo number_format($diferencia, 2); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <span style="background: <?php echo $estado_bg; ?>; color: <?php echo $estado_color; ?>; padding: 4px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; border: 1px solid <?php echo $estado_color; ?>33;">
                                        <?php echo $estado; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('monto_real').addEventListener('input', function() {
    const esperado = parseFloat("<?php echo $resumen['total_ventas'] ?? 0; ?>");
    const real = parseFloat(this.value) || 0;
    const diferencia = real - esperado;
    const divMensaje = document.getElementById('mensajeDiferencia');

    if (this.value === "") {
        divMensaje.style.display = 'none';
        return;
    }

    divMensaje.style.display = 'block';

    if (diferencia < -0.01) {
        divMensaje.style.background = 'rgba(239, 68, 68, 0.15)';
        divMensaje.style.color = '#f87171';
        divMensaje.style.border = '1px solid #ef4444';
        divMensaje.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ¡FALTANTE! <strong>L. ${Math.abs(diferencia).toLocaleString('en-US', {minimumFractionDigits: 2})}</strong>`;
    } else if (diferencia > 0.01) {
        divMensaje.style.background = 'rgba(56, 189, 248, 0.15)';
        divMensaje.style.color = '#38bdf8';
        divMensaje.style.border = '1px solid #38bdf8';
        divMensaje.innerHTML = `<i class="fas fa-info-circle"></i> SOBRANTE: <strong>L. ${diferencia.toLocaleString('en-US', {minimumFractionDigits: 2})}</strong>`;
    } else {
        divMensaje.style.background = 'rgba(74, 222, 128, 0.15)';
        divMensaje.style.color = '#4ade80';
        divMensaje.style.border = '1px solid #22c55e';
        divMensaje.innerHTML = `<i class="fas fa-check-circle"></i> CAJA CUADRADA`;
    }
});

document.getElementById('formArqueo').addEventListener('submit', function(e) {
    const realInput = document.getElementById('monto_real');
    const real = parseFloat(realInput.value) || 0;

    if (realInput.value === "" || real < 0) {
        alert("Por favor, ingresa un monto válido antes de cerrar.");
        e.preventDefault();
        return;
    }

    const confirmacion = confirm(`VAS A CERRAR LA CAJA:\n- Monto ingresado: L. ${real.toFixed(2)}\n\n¿Los datos son correctos?`);

    if (!confirmacion) {
        e.preventDefault();
    } else {
        document.getElementById('btnCerrar').disabled = true;
        document.getElementById('btnCerrar').innerText = "PROCESANDO CIERRE...";
    }
});
</script>