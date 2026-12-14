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
    
    <!-- Encabezado Dinámico -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px; animation: fadeInDown 0.8s ease-out;">
        <div>
            <h1 style="margin: 0; font-size: 3.2rem; font-weight: 800; letter-spacing: -2px; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Panel de Control</h1>
            <p style="color: #9ca3af; margin: 10px 0 0 0; font-size: 1.1rem; font-weight: 500;">
                Bienvenido de nuevo, <span style="color: #00f5ff; font-weight: 700;"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Patron', ENT_QUOTES, 'UTF-8'); ?></span> 👋
            </p>
        </div>
        <div style="background: rgba(0, 245, 255, 0.1); padding: 12px 24px; border-radius: 20px; border: 1px solid rgba(0, 245, 255, 0.2); backdrop-filter: blur(10px); display: flex; align-items: center; gap: 12px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.2);">
            <div style="width: 12px; height: 12px; background: #00f5ff; border-radius: 50%; box-shadow: 0 0 15px #00f5ff; animation: pulse 2s infinite;"></div>
            <span style="font-size: 0.9rem; color: #ffffff; font-weight: 700; letter-spacing: 1px;">SISTEMA EN LÍNEA</span>
        </div>
    </div>

    <!-- Malla de Tarjetas (KPIs) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 50px;">
        
        <!-- Tarjeta de Ingresos -->
        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(10px); padding: 35px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); position: relative; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); animation: fadeInUp 0.8s ease-out 0.1s both;" class="kpi-card">
            <div style="position: absolute; right: -20px; top: -20px; opacity: 0.05; font-size: 8rem; color: #00f5ff; transform: rotate(15deg);">
                <i class="fas fa-coins"></i>
            </div>
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <div style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.2), rgba(0, 245, 255, 0.05)); padding: 15px; border-radius: 18px; border: 1px solid rgba(0, 245, 255, 0.2);">
                    <i class="fas fa-chart-line" style="color: #00f5ff; font-size: 1.4rem;"></i>
                </div>
                <span style="color: #9ca3af; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px;">Ventas de Hoy</span>
            </div>
            <h2 style="margin: 0; font-size: 2.6rem; font-weight: 800; color: #ffffff; letter-spacing: -1px;">L. <?php echo number_format((float)($metricas['ventas_hoy'] ?? 0), 2); ?></h2>
            <div style="margin-top: 20px; color: #00f5ff; font-weight: 700; font-size: 0.8rem; display: flex; align-items: center; gap: 6px;">
                <i class="fas fa-circle-check"></i> Datos en tiempo real
            </div>
        </div>

        <!-- Tarjeta de Stock -->
        <div style="background: linear-gradient(145deg, rgba(168, 85, 247, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(10px); padding: 35px; border-radius: 32px; border: 1px solid rgba(168, 85, 247, 0.15); position: relative; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); animation: fadeInUp 0.8s ease-out 0.2s both;" class="kpi-card">
            <div style="position: absolute; right: -20px; top: -20px; opacity: 0.05; font-size: 8rem; color: #a855f7; transform: rotate(15deg);">
                <i class="fas fa-box-open"></i>
            </div>
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <div style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(168, 85, 247, 0.05)); padding: 15px; border-radius: 18px; border: 1px solid rgba(168, 85, 247, 0.2);">
                    <i class="fas fa-triangle-exclamation" style="color: #a855f7; font-size: 1.4rem;"></i>
                </div>
                <span style="color: #9ca3af; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px;">Alertas de Stock</span>
            </div>
            <h2 style="margin: 0; font-size: 2.6rem; font-weight: 800; color: #ffffff; letter-spacing: -1px;"><?php echo (int)($metricas['stock_bajo'] ?? 0); ?></h2>
            <div style="margin-top: 20px; color: #a855f7; font-weight: 700; font-size: 0.8rem;">Repuestos bajo el mínimo</div>
        </div>

        <!-- Tarjeta de Inventario -->
        <div style="background: linear-gradient(145deg, rgba(168, 85, 247, 0.1), rgba(168, 85, 247, 0.05)); backdrop-filter: blur(10px); padding: 35px; border-radius: 32px; border: 1px solid rgba(168, 85, 247, 0.15); position: relative; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); animation: fadeInUp 0.8s ease-out 0.3s both;" class="kpi-card">
            <div style="position: absolute; right: -20px; top: -20px; opacity: 0.05; font-size: 8rem; color: #a855f7; transform: rotate(15deg);">
                <i class="fas fa-warehouse"></i>
            </div>
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <div style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(168, 85, 247, 0.05)); padding: 15px; border-radius: 18px; border: 1px solid rgba(168, 85, 247, 0.2);">
                    <i class="fas fa-boxes-stacked" style="color: #a855f7; font-size: 1.4rem;"></i>
                </div>
                <span style="color: #9ca3af; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px;">Inventario Total</span>
            </div>
            <h2 style="margin: 0; font-size: 2.6rem; font-weight: 800; color: #ffffff; letter-spacing: -1px;"><?php echo (int)($metricas['total_productos'] ?? 0); ?></h2>
            <div style="margin-top: 20px; color: #a855f7; font-weight: 700; font-size: 0.8rem;">Repuestos registrados</div>
        </div>

        <!-- Tarjeta de Clientes -->
        <div style="background: linear-gradient(145deg, rgba(249, 115, 22, 0.1), rgba(249, 115, 22, 0.05)); backdrop-filter: blur(10px); padding: 35px; border-radius: 32px; border: 1px solid rgba(249, 115, 22, 0.15); position: relative; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); animation: fadeInUp 0.8s ease-out 0.4s both;" class="kpi-card">
            <div style="position: absolute; right: -20px; top: -20px; opacity: 0.05; font-size: 8rem; color: #f97316; transform: rotate(15deg);">
                <i class="fas fa-users"></i>
            </div>
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <div style="background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(249, 115, 22, 0.05)); padding: 15px; border-radius: 18px; border: 1px solid rgba(249, 115, 22, 0.2);">
                    <i class="fas fa-user-group" style="color: #f97316; font-size: 1.4rem;"></i>
                </div>
                <span style="color: #9ca3af; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px;">Clientes Activos</span>
            </div>
            <h2 style="margin: 0; font-size: 2.6rem; font-weight: 800; color: #ffffff; letter-spacing: -1px;"><?php echo (int)($metricas['total_clientes'] ?? 0); ?></h2>
            <div style="margin-top: 20px; color: #f97316; font-weight: 700; font-size: 0.8rem;">Base de clientes</div>
        </div>
    </div>

    <!-- Sección de Gráfica y Tops -->
    <div class="dashboard-grid">
        
        <!-- Gráfica Principal -->
        <div style="background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(15px); padding: 40px; border-radius: 40px; border: 1px solid rgba(255, 255, 255, 0.05); box-shadow: 0 30px 60px -12px rgba(0,0,0,0.5);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <div>
                    <h3 style="margin: 0; font-size: 1.5rem; font-weight: 800; display: flex; align-items: center; gap: 12px; color: #fff;">
                        <i class="fas fa-chart-bar" style="color: #38bdf8;"></i> Rendimiento Semanal
                    </h3>
                    <p style="color: #64748b; margin: 5px 0 0 0; font-size: 0.9rem;">Movimiento de ingresos los últimos 7 días</p>
                </div>
                <div style="text-align: right; background: rgba(15, 23, 42, 0.4); padding: 10px 20px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.05);">
                    <div style="font-size: 0.75rem; color: #94a3b8; font-weight: 700; letter-spacing: 1px;">VS MES ANTERIOR</div>
                    <div style="color: <?= $comparativa['porcentaje'] >= 0 ? '#10b981' : '#ef4444' ?>; font-weight: 800; font-size: 1.2rem;">
                        <?= $comparativa['porcentaje'] >= 0 ? '<i class="fas fa-caret-up"></i>' : '<i class="fas fa-caret-down"></i>' ?>
                        <?= abs($comparativa['porcentaje']) ?>%
                    </div>
                </div>
            </div>
            <div style="height: 350px;">
                <canvas id="ventasSemanalChart"></canvas>
            </div>
        </div>

        <!-- Top 5 Productos -->
        <div style="background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(15px); padding: 40px; border-radius: 40px; border: 1px solid rgba(255, 255, 255, 0.05);">
            <h3 style="margin: 0 0 30px 0; font-size: 1.5rem; font-weight: 800; color: #fff; display: flex; align-items: center; gap: 12px;">
                <i class="fas fa-fire" style="color: #f59e0b;"></i> Top Productos
            </h3>
            <div style="display: flex; flex-direction: column; gap: 22px;">
                <?php if(empty($topProductos)): ?>
                    <p style="color: #64748b; text-align: center; padding: 20px;">Sin datos este mes</p>
                <?php else: ?>
                    <?php foreach($topProductos as $idx => $prod): ?>
                        <div style="display: flex; align-items: center; gap: 15px;" class="top-item">
                            <div style="width: 38px; height: 38px; background: rgba(245, 158, 11, 0.1); color: #f59e0b; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.95rem; border: 1px solid rgba(245, 158, 11, 0.2);">
                                <?= $idx + 1 ?>
                            </div>
                            <div style="flex: 1;">
                                <div style="color: #f8fafc; font-weight: 700; font-size: 0.95rem;"><?= htmlspecialchars($prod['nombre']) ?></div>
                                <div style="color: #64748b; font-size: 0.8rem; font-weight: 600;"><?= $prod['total_vendido'] ?> vendidos</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Top Clientes y Comparativa -->
    <div class="dashboard-grid-small">
        <!-- Top Clientes -->
        <div style="background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(15px); padding: 35px; border-radius: 35px; border: 1px solid rgba(255, 255, 255, 0.05);">
            <h3 style="margin: 0 0 25px 0; font-size: 1.4rem; font-weight: 800; color: #fff; display: flex; align-items: center; gap: 12px;">
                <i class="fas fa-crown" style="color: #38bdf8;"></i> Clientes VIP
            </h3>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <?php foreach($topClientes as $cli): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(15, 23, 42, 0.4); border-radius: 18px; border: 1px solid rgba(255,255,255,0.02); transition: 0.3s;" class="client-card">
                        <span style="color: #f8fafc; font-weight: 600;"><?= htmlspecialchars($cli['nombre_cliente']) ?></span>
                        <span style="color: #38bdf8; font-weight: 800; font-size: 1.1rem;">L. <?= number_format($cli['total_gastado'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Card de Comparativa -->
        <div style="background: linear-gradient(135deg, rgba(56, 189, 248, 0.15), rgba(30, 41, 59, 0.4)); backdrop-filter: blur(15px); padding: 35px; border-radius: 35px; border: 1px solid rgba(56, 189, 248, 0.2); display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -20px; bottom: -20px; opacity: 0.1; font-size: 10rem; color: #fff;">
                <i class="fas fa-rocket"></i>
            </div>
            <div style="font-size: 0.9rem; color: #94a3b8; font-weight: 700; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 2px;">Ventas del Mes</div>
            <div style="font-size: 3rem; font-weight: 900; color: #fff; margin-bottom: 15px; letter-spacing: -1px;">L. <?= number_format($comparativa['actual'], 2) ?></div>
            <div style="background: <?= $comparativa['porcentaje'] >= 0 ? 'rgba(16, 185, 129, 0.15)' : 'rgba(239, 68, 68, 0.15)' ?>; color: <?= $comparativa['porcentaje'] >= 0 ? '#10b981' : '#f87171' ?>; padding: 12px 25px; border-radius: 20px; font-weight: 800; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; border: 1px solid rgba(255,255,255,0.05);">
                <i class="fas fa-arrow-<?= $comparativa['porcentaje'] >= 0 ? 'trend-up' : 'trend-down' ?>"></i>
                <?= abs($comparativa['porcentaje']) ?>% vs mes previo
            </div>
        </div>
    </div>

    <style>
        .kpi-card {
            transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.35s ease, background 0.35s ease, box-shadow 0.45s ease !important;
        }
        .kpi-card:hover {
            transform: translateY(-10px);
            border-color: rgba(56, 189, 248, 0.2);
            background: rgba(30, 41, 59, 0.65) !important;
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(56, 189, 248, 0.08);
        }
        .top-item {
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
        }
        .top-item:hover { transform: translateX(10px); }
        .client-card {
            transition: background 0.35s ease, transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.35s ease, box-shadow 0.35s ease !important;
        }
        .client-card:hover {
            background: rgba(15, 23, 42, 0.85) !important;
            transform: scale(1.02);
            border-color: rgba(56, 189, 248, 0.25);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
        }
        
        @media (max-width: 1200px) {
            .dashboard-grid, .dashboard-grid-small { grid-template-columns: 1fr !important; }
        }
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; animation: fadeInUp 0.8s ease-out 0.4s both; }
        .dashboard-grid-small { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px; animation: fadeInUp 0.8s ease-out 0.5s both; }
        
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-22px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0% { transform: scale(0.96); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55); } 70% { transform: scale(1); box-shadow: 0 0 0 12px rgba(16, 185, 129, 0); } 100% { transform: scale(0.96); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55); } }

        @media (prefers-reduced-motion: reduce) {
            .kpi-card,
            .dashboard-grid,
            .dashboard-grid-small,
            [style*="fadeInDown"],
            [style*="fadeInUp"] {
                animation: none !important;
            }
            .kpi-card, .top-item, .client-card {
                transition-duration: 0.01ms !important;
            }
            .kpi-card:hover, .top-item:hover, .client-card:hover {
                transform: none !important;
            }
        }
    </style>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function initVentasSemanalChart() {
    const canvas = document.getElementById('ventasSemanalChart');
    if (!canvas || typeof Chart === 'undefined') return;
    const prev = Chart.getChart ? Chart.getChart(canvas) : null;
    if (prev) prev.destroy();
    const ctx = canvas.getContext('2d');
    
    // Gradiente para las barras
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(56, 189, 248, 0.4)');
    gradient.addColorStop(1, 'rgba(56, 189, 248, 0.05)');

    const etiquetas = <?php echo json_encode(array_column($graficaVentas ?? [], 'dia')) ?: '["Lun", "Mar", "Mie", "Jue", "Vie", "Sab", "Dom"]'; ?>;
    const montos = <?php echo json_encode(array_map('floatval', array_column($graficaVentas ?? [], 'total'))) ?: '[0, 0, 0, 0, 0, 0, 0]'; ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: etiquetas,
            datasets: [{
                label: 'Ventas (L.)',
                data: montos,
                backgroundColor: gradient,
                borderColor: '#38bdf8',
                borderWidth: 2,
                borderRadius: 10,
                hoverBackgroundColor: '#38bdf8',
                barPercentage: 0.6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 900,
                easing: 'easeOutCubic'
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#38bdf8',
                    bodyColor: '#fff',
                    padding: 15,
                    cornerRadius: 10,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Total: L. ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
                    ticks: { color: '#64748b', font: { family: 'Inter', size: 12 }, callback: (v) => 'L. ' + v.toLocaleString() }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#64748b', font: { family: 'Inter', size: 12, weight: '600' } }
                }
            }
        }
    });
})();
</script>