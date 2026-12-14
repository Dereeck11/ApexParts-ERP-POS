<?php
/**
 * View: views/configuracion/index.php
 * Formulario para editar los datos de empresa y datos fiscales SAR
 * que aparecen en cada factura.
 * Variables disponibles: $conf (array), $errores (array), $exito (bool)
 */
?>

<link rel="stylesheet" href="../assets/css/animations.css">
<div style="margin-left: 280px; padding: 40px; width: calc(100% - 280px); box-sizing: border-box; color: white; min-height: 100vh; background: #030308; font-family: 'Inter', sans-serif; position: relative; overflow: hidden;">
    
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

    <!-- Encabezado -->
    <div style="margin-bottom: 40px;">
        <h1 style="margin: 0; font-size: 2.5rem; color: #fff; font-weight: 800; letter-spacing: -1px;">
            <i class="fas fa-cogs" style="color: #38bdf8; margin-right: 15px;"></i>Configuración
        </h1>
        <p style="margin: 10px 0 0 0; color: #94a3b8; font-size: 1.1rem; font-weight: 500;">
            Administra la identidad de tu empresa y los parámetros fiscales del SAR.
        </p>
    </div>

    <?php if ($exito): ?>
    <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e;
                color: #4ade80; padding: 20px; border-radius: 16px; margin-bottom: 30px;
                display: flex; align-items: center; gap: 15px; animation: slideIn 0.5s ease-out;">
        <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
        <span style="font-weight: 600;">Los cambios han sido guardados exitosamente.</span>
    </div>
    <?php endif; ?>

    <div style="background: #1e293b; padding: 45px; border-radius: 24px;
                border: 1px solid #334155; max-width: 1000px;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">

        <form method="POST" action="configuracion" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <!-- ==================== DATOS GENERALES ==================== -->
            <div style="margin-bottom: 45px;">
                <h3 style="color: #38bdf8; margin: 0 0 25px 0; font-size: 1.3rem; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-building"></i> Identidad Corporativa
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                    <div>
                        <label style="display: block; color: #94a3b8; font-size: 0.85rem; font-weight: 700;
                                      margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                            Nombre Legal de la Empresa
                        </label>
                        <input type="text" name="nombre_empresa"
                               value="<?php echo htmlspecialchars($conf['nombre_empresa'] ?? ''); ?>"
                               required
                               style="width: 100%; background: #0f172a; border: 1px solid <?php echo in_array('nombre_empresa', $errores) ? '#ef4444' : '#334155'; ?>;
                                      color: #fff; padding: 15px; border-radius: 12px;
                                      font-size: 1rem; box-sizing: border-box; outline: none; transition: 0.3s;"
                               onfocus="this.style.borderColor='#38bdf8'; this.style.boxShadow='0 0 0 4px rgba(56, 189, 248, 0.1)'"
                               onblur="this.style.borderColor='#334155'; this.style.boxShadow='none'">
                    </div>

                    <div>
                        <label style="display: block; color: #94a3b8; font-size: 0.85rem; font-weight: 700;
                                      margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                            RTN (Registro Tributario)
                        </label>
                        <input type="text" name="rtn"
                               value="<?php echo htmlspecialchars($conf['rtn'] ?? ''); ?>"
                               required
                               style="width: 100%; background: #0f172a; border: 1px solid <?php echo in_array('rtn', $errores) ? '#ef4444' : '#334155'; ?>;
                                      color: #fff; padding: 15px; border-radius: 12px;
                                      font-size: 1rem; box-sizing: border-box; outline: none; transition: 0.3s;"
                               onfocus="this.style.borderColor='#38bdf8'; this.style.boxShadow='0 0 0 4px rgba(56, 189, 248, 0.1)'"
                               onblur="this.style.borderColor='#334155'; this.style.boxShadow='none'">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                    <div>
                        <label style="display: block; color: #94a3b8; font-size: 0.85rem; font-weight: 700;
                                      margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                            Dirección Principal
                        </label>
                        <input type="text" name="direccion"
                               value="<?php echo htmlspecialchars($conf['direccion'] ?? ''); ?>"
                               required
                               style="width: 100%; background: #0f172a; border: 1px solid <?php echo in_array('direccion', $errores) ? '#ef4444' : '#334155'; ?>;
                                      color: #fff; padding: 15px; border-radius: 12px;
                                      font-size: 1rem; box-sizing: border-box; outline: none; transition: 0.3s;"
                               onfocus="this.style.borderColor='#38bdf8'; this.style.boxShadow='0 0 0 4px rgba(56, 189, 248, 0.1)'"
                               onblur="this.style.borderColor='#334155'; this.style.boxShadow='none'">
                    </div>

                    <div>
                        <label style="display: block; color: #94a3b8; font-size: 0.85rem; font-weight: 700;
                                      margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                            Teléfono / Contacto
                        </label>
                        <input type="text" name="telefono"
                               value="<?php echo htmlspecialchars($conf['telefono'] ?? ''); ?>"
                               style="width: 100%; background: #0f172a; border: 1px solid #334155;
                                      color: #fff; padding: 15px; border-radius: 12px;
                                      font-size: 1rem; box-sizing: border-box; outline: none; transition: 0.3s;"
                               onfocus="this.style.borderColor='#38bdf8'; this.style.boxShadow='0 0 0 4px rgba(56, 189, 248, 0.1)'"
                               onblur="this.style.borderColor='#334155'; this.style.boxShadow='none'">
                    </div>
                </div>
            </div>

            <!-- ==================== DATOS SAR ==================== -->
            <div style="margin-bottom: 45px;">
                <h3 style="color: #4ade80; margin: 0 0 25px 0; font-size: 1.3rem; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-file-invoice-dollar"></i> Parámetros Fiscales (SAR)
                </h3>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; color: #94a3b8; font-size: 0.85rem; font-weight: 700;
                                  margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                        CAI (Clave de Autorización de Impresión)
                    </label>
                    <input type="text" name="cai"
                           value="<?php echo htmlspecialchars($conf['cai'] ?? ''); ?>"
                           required
                           style="width: 100%; background: #0f172a; border: 1px solid <?php echo in_array('cai', $errores) ? '#ef4444' : '#334155'; ?>;
                                  color: #4ade80; padding: 15px; border-radius: 12px; font-family: 'Monaco', 'Consolas', monospace;
                                  font-size: 1rem; box-sizing: border-box; outline: none; transition: 0.3s;"
                               onfocus="this.style.borderColor='#4ade80'; this.style.boxShadow='0 0 0 4px rgba(74, 222, 128, 0.1)'"
                               onblur="this.style.borderColor='#334155'; this.style.boxShadow='none'">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 25px;">
                    <div>
                        <label style="display: block; color: #94a3b8; font-size: 0.85rem; font-weight: 700;
                                      margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                            Rango Inicial
                        </label>
                        <input type="text" name="rango_inicial"
                               value="<?php echo htmlspecialchars($conf['rango_inicial'] ?? ''); ?>"
                               required
                               placeholder="000-001-01-00000001"
                               style="width: 100%; background: #0f172a; border: 1px solid <?php echo in_array('rango_inicial', $errores) ? '#ef4444' : '#334155'; ?>;
                                      color: #fff; padding: 15px; border-radius: 12px;
                                      font-size: 0.95rem; box-sizing: border-box; outline: none;">
                    </div>

                    <div>
                        <label style="display: block; color: #94a3b8; font-size: 0.85rem; font-weight: 700;
                                      margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                            Rango Final
                        </label>
                        <input type="text" name="rango_final"
                               value="<?php echo htmlspecialchars($conf['rango_final'] ?? ''); ?>"
                               required
                               placeholder="000-001-01-00999999"
                               style="width: 100%; background: #0f172a; border: 1px solid <?php echo in_array('rango_final', $errores) ? '#ef4444' : '#334155'; ?>;
                                      color: #fff; padding: 15px; border-radius: 12px;
                                      font-size: 0.95rem; box-sizing: border-box; outline: none;">
                    </div>

                    <div>
                        <label style="display: block; color: #94a3b8; font-size: 0.85rem; font-weight: 700;
                                      margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                            Fecha Límite
                        </label>
                        <input type="date" name="fecha_limite"
                               value="<?php echo htmlspecialchars($conf['fecha_limite'] ?? ''); ?>"
                               required
                               style="width: 100%; background: #0f172a; border: 1px solid <?php echo in_array('fecha_limite', $errores) ? '#ef4444' : '#334155'; ?>;
                                      color: #fff; padding: 14px; border-radius: 12px;
                                      font-size: 1rem; box-sizing: border-box; outline: none;">
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 20px; padding-top: 20px; border-top: 1px solid #334155;">
                <button type="submit"
                        style="flex: 1; background: #38bdf8; color: #0f172a; border: none;
                               padding: 18px; border-radius: 16px; font-size: 1.1rem; font-weight: 800;
                               cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px;
                               box-shadow: 0 10px 15px -3px rgba(56, 189, 248, 0.3);">
                    <i class="fas fa-save"></i> GUARDAR CONFIGURACIÓN
                </button>
                <a href="dashboard"
                   style="padding: 18px 30px; background: #334155; color: #fff; text-decoration: none;
                          border-radius: 16px; font-weight: 700; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                    CANCELAR
                </a>
            </div>

        </form>

    </div>

    <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(56, 189, 248, 0.4) !important;
        }
        button:active {
            transform: translateY(0);
        }
    </style>

</div>
