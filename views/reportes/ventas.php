<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 40px; width: calc(100% - 280px); box-sizing: border-box; color: white; min-height: 100vh; background: #030308; font-family: 'Inter', sans-serif; position: relative; overflow: visible;">
    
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
            <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; letter-spacing: -1px; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Reporte de Ventas</h1>
            <p style="color: #9ca3af; margin: 8px 0 0 0; font-size: 1rem;">Análisis de ventas por periodo y por vendedor.</p>
        </div>
        <button onclick="window.print()" class="no-print" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 28px; border-radius: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.3s; box-shadow: 0 8px 20px rgba(0, 245, 255, 0.3);">
            <i class="fas fa-print"></i> Imprimir Reporte
        </button>
    </div>

    <div class="no-print" style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); backdrop-filter: blur(10px); padding: 25px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
        <form action="reporte-ventas" method="GET" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
            
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="color: #00f5ff; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">Fecha Inicio</label>
                <input type="date" name="fecha_inicio" value="<?php echo htmlspecialchars($fecha_inicio); ?>" 
                       style="padding: 12px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: white; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'">
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="color: #00f5ff; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">Fecha Fin</label>
                <input type="date" name="fecha_fin" value="<?php echo htmlspecialchars($fecha_fin); ?>" 
                       style="padding: 12px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: white; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'">
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="color: #00f5ff; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">Seleccionar Vendedor</label>
                <select name="id_usuario" style="padding: 12px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: white; border-radius: 12px; outline: none; min-width: 200px; cursor: pointer;">
                    <option value="">-- Todos los vendedores --</option>
                    <?php foreach($listaVendedores as $vendedor): ?>
                        <option value="<?php echo $vendedor['id_usuario']; ?>" <?php echo ($id_usuario == $vendedor['id_usuario']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($vendedor['nombre_completo']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; align-self: flex-end; transition: 0.3s;">GENERAR REPORTE</button>
        </form>
    </div>

    <!-- Resumen por Vendedor -->
    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); backdrop-filter: blur(10px); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 30px;">
        <div style="background: rgba(0, 245, 255, 0.08); padding: 22px; border-bottom: 1px solid rgba(0, 245, 255, 0.15);">
            <h2 style="margin: 0; color: #00f5ff; font-size: 1.3rem; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Resumen por Vendedor y Comisiones</h2>
        </div>
        <div style="padding: 25px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;">
                <?php foreach($resumen as $vendedor): ?>
                    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.08), rgba(168, 85, 247, 0.05)); padding: 25px; border-radius: 20px; border: 1px solid rgba(0, 245, 255, 0.2); position: relative; overflow: hidden; backdrop-filter: blur(10px);">
                        <!-- Badge de Comisión -->
                        <?php if($vendedor['comision_porcentaje'] > 0): ?>
                            <div style="position: absolute; top: 0; right: 0; background: linear-gradient(135deg, #4ade80, #22c55e); color: #030308; padding: 8px 18px; font-size: 0.75rem; font-weight: 900; border-bottom-left-radius: 16px;">
                                <?php echo $vendedor['comision_porcentaje']; ?>% COMISIÓN
                            </div>
                        <?php endif; ?>

                        <h3 style="margin: 0 0 18px 0; color: #ffffff; font-size: 1.2rem; font-weight: 800;"><?php echo htmlspecialchars($vendedor['nombre_completo']); ?></h3>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="color: #9ca3af; font-size: 0.9rem; font-weight: 600;">Total Facturas:</span>
                            <span style="color: #00f5ff; font-weight: 700; font-size: 1.1rem;"><?php echo (int)$vendedor['total_facturas']; ?></span>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 18px; border-bottom: 1px dashed rgba(0, 245, 255, 0.2);">
                            <span style="color: #9ca3af; font-size: 0.9rem; font-weight: 600;">Monto Vendido:</span>
                            <span style="color: #ffffff; font-weight: 800; font-size: 1.2rem;">L. <?php echo number_format($vendedor['monto_total'] ?: 0, 2); ?></span>
                        </div>

                        <!-- Sección de Comisión -->
                        <div style="background: linear-gradient(145deg, rgba(74, 222, 128, 0.1), rgba(34, 197, 94, 0.05)); padding: 15px; border-radius: 12px; border: 1px solid rgba(74, 222, 128, 0.2);">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #4ade80; font-size: 0.85rem; font-weight: 700;">COMISIÓN A PAGAR:</span>
                                <span style="color: #4ade80; font-weight: 900; font-size: 1.3rem;">L. <?php echo number_format($vendedor['comision_monto'] ?: 0, 2); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Detalle de Ventas -->
    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); backdrop-filter: blur(10px); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15);">
        <div style="background: rgba(0, 245, 255, 0.08); padding: 22px; border-bottom: 1px solid rgba(0, 245, 255, 0.15); display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin: 0; color: #00f5ff; font-size: 1.3rem; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Detalle Cronológico de Ventas</h2>
            <span style="color: #9ca3af; font-size: 0.85rem; font-weight: 600;">Periodo: <?php echo date('d/m/Y', strtotime($fecha_inicio)); ?> - <?php echo date('d/m/Y', strtotime($fecha_fin)); ?></span>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 900px;">
                <thead>
                    <tr style="color: #00f5ff; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; border-bottom: 1px solid rgba(0, 245, 255, 0.15); background: rgba(0, 245, 255, 0.08);">
                        <th style="padding: 20px;">ID Venta</th>
                        <th style="padding: 20px;">Fecha / Hora</th>
                        <th style="padding: 20px;">Vendedor</th>
                        <th style="padding: 20px;">Cliente / RTN</th>
                        <th style="padding: 20px; text-align: center;">Artículos</th>
                        <th style="padding: 20px; text-align: right;">Total Facturado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($ventas)): ?>
                        <tr>
                            <td colspan="6" style="padding: 60px; text-align: center; color: #9ca3af;">
                                <i class="fas fa-search" style="font-size: 2rem; display: block; margin-bottom: 15px; color: #00f5ff; opacity: 0.3;"></i>
                                No se encontraron ventas registradas para este periodo.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($ventas as $venta): ?>
                            <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 20px; color: #9ca3af; font-family: monospace; font-weight: bold;">
                                    #<?php echo str_pad((int)$venta['id_venta'], 5, "0", STR_PAD_LEFT); ?>
                                </td>
                                <td style="padding: 20px; color: #cbd5e1; font-size: 0.9rem;">
                                    <i class="far fa-calendar-alt" style="margin-right: 5px; color: #00f5ff;"></i>
                                    <?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="color: #ffffff; font-weight: 700;"><?php echo htmlspecialchars($venta['vendedor']); ?></div>
                                    <div style="font-size: 0.75rem; color: #9ca3af; text-transform: uppercase;">Vendedor Autorizado</div>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="color: #ffffff; font-weight: 600;"><?php echo htmlspecialchars($venta['cliente'] ?: 'Consumidor Final'); ?></div>
                                    <div style="font-size: 0.8rem; color: #9ca3af; font-family: monospace;">
                                        <i class="fas fa-id-card" style="font-size: 0.7rem; margin-right: 4px; color: #00f5ff;"></i>
                                        <?php echo htmlspecialchars($venta['rtn_cliente'] ?: '0000-0000-00000'); ?>
                                    </div>
                                </td>
                                <td style="padding: 20px; text-align: center;">
                                    <span style="background: rgba(0, 245, 255, 0.1); color: #00f5ff; padding: 6px 14px; border-radius: 10px; font-size: 0.85rem; font-weight: 700; border: 1px solid rgba(0, 245, 255, 0.2);">
                                        <?php echo (int)$venta['cantidad_productos']; ?> ítems
                                    </span>
                                </td>
                                <td style="padding: 20px; text-align: right;">
                                    <span style="color: #4ade80; font-weight: 800; font-size: 1.2rem;">L. <?php echo number_format($venta['total'], 2); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <!-- Pie de Tabla con Totales Reales -->
                        <tr style="background: rgba(0, 245, 255, 0.08); border-top: 2px solid rgba(0, 245, 255, 0.2);">
                            <td colspan="5" style="padding: 25px; color: #ffffff; text-align: right; font-size: 1.2rem; font-weight: 800;">
                                TOTAL NETO DEL PERIODO:
                            </td>
                            <td style="padding: 25px; text-align: right; color: #4ade80; font-size: 1.6rem; font-weight: 900; text-shadow: 0 0 15px rgba(74, 222, 128, 0.3);">
                                L. <?php echo number_format(array_sum(array_column($ventas, 'total')), 2); ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Estilos para impresión -->
    <style media="print">
        @media print {
            body { 
                background: white !important; 
                color: black !important; 
                margin: 0 !important; 
                padding: 0 !important; 
            }
            .no-print, .sidebar, #sidebar, nav, .btn-logout, .logout-section { 
                display: none !important; 
            }
            div[style*="margin-left: 280px"] { 
                margin-left: 0 !important; 
                padding: 0 !important; 
                width: 100% !important; 
            }
            div, h1, h2, h3, p, span, table, th, td { 
                background: white !important; 
                color: black !important; 
                border-color: #ddd !important;
                box-shadow: none !important;
            }
            table { 
                width: 100% !important; 
                border-collapse: collapse !important;
                border: 1px solid #000 !important;
            }
            th, td { 
                border: 1px solid #000 !important; 
                padding: 8px !important;
            }
            h1 { font-size: 24pt !important; text-align: center; margin-bottom: 20px !important; }
            h2 { font-size: 18pt !important; margin-top: 20px !important; }
            .badge-comision { border: 1px solid black !important; }
            
            /* Asegurar que el total resalte en blanco y negro */
            tr[style*="background: #0f172a"] {
                background: #eee !important;
                border-top: 2px solid black !important;
            }
        }
    </style>
    </div>
</div>
