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
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h1 style="font-size: 2.5rem; font-weight: 800; margin: 0; letter-spacing: -1px; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 50%, #a855f7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Catálogo de Repuestos</h1>
                <p style="color: #9ca3af; margin: 8px 0 0 0; font-size: 1rem;">Gestión completa del inventario de autopartes.</p>
            </div>
            <button onclick="abrirModalProd()" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; padding: 14px 28px; border: none; border-radius: 12px; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 8px 20px rgba(0, 245, 255, 0.3);">
                <i class="fas fa-plus"></i> Nuevo Repuesto
            </button>
        </div>

        <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); padding: 25px; border-radius: 32px; border: 1px solid rgba(0, 245, 255, 0.15); margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <form action="productos" method="GET" style="display: flex; gap: 15px;">
                <div style="flex: 1; position: relative; display: flex; align-items: center;">
                    <i class="fas fa-search" style="position: absolute; left: 15px; color: #00f5ff;"></i>
                    <input type="text" name="buscar" placeholder="Buscar por nombre " 
                           value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>"
                           style="width: 100%; padding: 14px 14px 14px 45px; background: #0a0a0f; border: 1px solid rgba(0, 245, 255, 0.2); color: #ffffff; border-radius: 12px; outline: none; transition: 0.3s;"
                           onfocus="this.style.borderColor='#00f5ff'">
                </div>
                <button type="submit" style="background: linear-gradient(135deg, #00f5ff, #a855f7); color: #030308; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;" onmouseover="this.style.transform='translateY(-2px)'">FILTRAR</button>
                <?php if(isset($_GET['buscar'])): ?>
                    <a href="productos" style="color: #9ca3af; text-decoration: none; align-self: center; font-weight: 600; font-size: 0.9rem; border-bottom: 1px solid rgba(0, 245, 255, 0.3);">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>

    <div style="background: linear-gradient(145deg, rgba(0, 245, 255, 0.05), rgba(168, 85, 247, 0.03)); border-radius: 32px; overflow: hidden; border: 1px solid rgba(0, 245, 255, 0.15);">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: rgba(0, 245, 255, 0.08); color: #00f5ff; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px;">
                    <th style="padding: 20px;">Cod.</th>
                    <th style="padding: 20px;">Información del Repuesto</th>
                    <th style="padding: 20px;">Precio Unitario</th>
                    <th style="padding: 20px;">Disponibilidad</th>
                    <th style="padding: 20px; text-align: center;">Acciones Rapidas</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($listaProductos)): ?>
                    <tr><td colspan="5" style="padding: 60px; text-align: center; color: #9ca3af;">No hay productos registrados que coincidan con la búsqueda.</td></tr>
                <?php else: ?>
                    <?php foreach($listaProductos as $p): ?>
                    <tr style="border-bottom: 1px solid rgba(0, 245, 255, 0.1); transition: 0.2s; margin-bottom: 8px;" onmouseover="this.style.background='rgba(0, 245, 255, 0.05)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 25px; color: #9ca3af; font-family: monospace;">#<?php echo str_pad($p['id_producto'], 4, "0", STR_PAD_LEFT); ?></td>
                        <td style="padding: 25px;">
                            <div style="font-weight: 700; font-size: 1rem; color: #ffffff;"><?php echo htmlspecialchars($p['nombre_producto']); ?></div>
                            <div style="font-size: 0.8rem; color: #9ca3af; margin-top: 2px;"><?php echo htmlspecialchars($p['descripcion']); ?></div>
                        </td>
                        <td style="padding: 25px;">
                            <span style="color: #00f5ff; font-weight: 800; font-size: 1.1rem;">L. <?php echo number_format($p['precio'], 2); ?></span>
                        </td>
                        <td style="padding: 25px;">
                            <?php 
                                // MODIFICACIÓN: Ahora solo es crítico si es MENOR que 5
                                $esCritico = ($p['stock'] < 5); 
                                $colorStock = $esCritico ? '#ec4899' : '#00f5ff';
                                $bgStock = $esCritico ? 'rgba(236, 72, 153, 0.1)' : 'rgba(0, 245, 255, 0.1)';
                            ?>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="background: <?php echo $bgStock; ?>; color: <?php echo $colorStock; ?>; padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 800; border: 1px solid <?php echo $colorStock; ?>33;">
                                    <?php echo $p['stock']; ?> UNIDADES
                                </span>
                                <?php if($esCritico): ?>
                                    <i class="fas fa-exclamation-triangle" style="color: #f97316;" title="Stock Bajo"></i>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td style="padding: 25px; text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 10px;">
                                <button onclick='agregarAFactura(<?php echo json_encode($p); ?>)' 
                                        style="background:rgba(0, 245, 255, 0.1); border:1px solid rgba(0, 245, 255, 0.2); color:#00f5ff; padding: 8px 12px; border-radius: 8px; cursor:pointer; transition: 0.2s;" 
                                        title="Añadir a Venta" onmouseover="this.style.background='#00f5ff'; this.style.color='#030308'">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button onclick='abrirModalEditar(<?php echo json_encode($p); ?>)' 
                                        style="background:rgba(168, 85, 247, 0.1); border:1px solid rgba(168, 85, 247, 0.2); color:#a855f7; padding: 8px 12px; border-radius: 8px; cursor:pointer;" 
                                        title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="confirmarEliminar(<?php echo $p['id_producto']; ?>)" 
                                        style="background:rgba(236, 72, 153, 0.1); border:1px solid rgba(236, 72, 153, 0.2); color:#ec4899; padding: 8px 12px; border-radius: 8px; cursor:pointer;" 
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
</div>

<div id="modalProd" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(3, 3, 8, 0.95); align-items:center; justify-content:center; backdrop-filter: blur(12px);">
    <div style="background:linear-gradient(145deg, rgba(0, 245, 255, 0.08), rgba(168, 85, 247, 0.04)); backdrop-filter: blur(25px); padding:50px; border-radius:40px; width:620px; border: 1px solid rgba(0, 245, 255, 0.25); box-shadow: 0 30px 60px rgba(0,0,0,0.9);">
        <div style="text-align: center; margin-bottom: 35px;">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #00f5ff, #a855f7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.3);">
                <i class="fas fa-box-open" style="font-size: 28px; color: #030308;"></i>
            </div>
            <h2 id="modal_titulo" style="color: #ffffff; margin: 0 0 8px 0; font-weight: 800; font-size: 1.8rem; background: linear-gradient(135deg, #ffffff 0%, #00f5ff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Nuevo Repuesto</h2>
            <p style="color: #9ca3af; margin: 0; font-size: 0.95rem;">Complete los datos del producto para actualizar el catálogo</p>
        </div>
        
        <form method="POST" action="productos">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id_producto" id="p_id">
            
            <div style="margin-bottom:28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-tag" style="margin-right: 8px;"></i>Nombre Comercial
                </label>
                <input type="text" name="nombre" id="p_nombre" required placeholder="Ej: Filtro de Aceite" style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-size: 1rem; font-weight: 500; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-dollar-sign" style="margin-right: 8px;"></i>Precio Venta (L)
                </label>
                <input type="number" step="0.01" name="precio" id="p_precio" required placeholder="0.00" style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-family: monospace; font-size: 1rem; font-weight: 600; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="margin-bottom: 28px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-cubes" style="margin-right: 8px;"></i>Stock Inicial
                </label>
                <input type="number" name="stock" id="p_stock" required placeholder="0" style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; outline:none; font-family: monospace; font-size: 1rem; font-weight: 600; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'">
            </div>

            <div style="margin-bottom:35px;">
                <label style="color:#00f5ff; font-size:0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display:block; margin-bottom: 10px;">
                    <i class="fas fa-align-left" style="margin-right: 8px;"></i>Descripción Técnica / Notas
                </label>
                <textarea name="description" id="p_desc" placeholder="Detalles adicionales del producto..." style="width:100%; padding:16px 18px; background:rgba(10, 10, 15, 0.8); border:2px solid rgba(0, 245, 255, 0.15); color:#ffffff; border-radius:16px; height:100px; resize:none; font-size: 1rem; font-weight: 500; transition: 0.3s;" onfocus="this.style.borderColor='#00f5ff'; this.style.boxShadow='0 0 20px rgba(0, 245, 255, 0.2)'" onblur="this.style.borderColor='rgba(0, 245, 255, 0.15)'; this.style.boxShadow='none'"></textarea>
            </div>

            <div style="display:flex; gap:18px; margin-top: 40px;">
                <button type="submit" name="btn_guardar" id="btn_submit" style="flex:2; background:linear-gradient(135deg, #00f5ff, #a855f7); color:#030308; border:none; padding:18px 24px; border-radius:16px; font-weight:900; cursor:pointer; transition: 0.3s; font-size: 1rem; letter-spacing: 0.5px; box-shadow: 0 10px 30px rgba(0, 245, 255, 0.3);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(0, 245, 255, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 245, 255, 0.3)'">
                    <i class="fas fa-save" style="margin-right: 10px;"></i>PROCESAR PRODUCTO
                </button>
                <button type="button" onclick="cerrarModalProd()" style="flex:1; background:rgba(236, 72, 153, 0.15); color:#ffffff; border:2px solid rgba(236, 72, 153, 0.3); padding:18px; border-radius:16px; cursor:pointer; font-weight: 700; transition: 0.3s; font-size: 1rem;" onmouseover="this.style.background='rgba(236, 72, 153, 0.25)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='rgba(236, 72, 153, 0.15)'; this.style.transform='translateY(0)'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function actualizarContadorMenu() {
    let car = JSON.parse(localStorage.getItem('carrito')) || [];
    let badge = document.getElementById('cart-count') || (window.parent ? window.parent.document.getElementById('cart-count') : null);
    
    if(badge) {
        if(car.length > 0) {
            badge.innerText = car.length;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    }
}

function agregarAFactura(producto) {
    let car = JSON.parse(localStorage.getItem('carrito')) || [];
    const existe = car.findIndex(item => item.id_producto === producto.id_producto);
    
    if (existe !== -1) {
        car[existe].cantidad++;
    } else {
        car.push({
            id_producto: producto.id_producto,
            nombre_producto: producto.nombre_producto,
            precio: parseFloat(producto.precio),
            cantidad: 1
        });
    }
    
    localStorage.setItem('carrito', JSON.stringify(car));
    actualizarContadorMenu();
    console.log(`${producto.nombre_producto} añadido.`);
}

function abrirModalProd() {
    document.getElementById('modal_titulo').innerText = "Nuevo Repuesto";
    document.getElementById('btn_submit').name = "btn_guardar";
    document.getElementById('p_id').value = "";
    document.getElementById('p_nombre').value = "";
    document.getElementById('p_precio').value = "";
    document.getElementById('p_stock').value = "";
    document.getElementById('p_desc').value = "";
    document.getElementById('modalProd').style.display = 'flex';
}

function abrirModalEditar(p) {
    document.getElementById('modal_titulo').innerText = "Editar Repuesto";
    document.getElementById('btn_submit').name = "btn_actualizar";
    document.getElementById('p_id').value = p.id_producto;
    document.getElementById('p_nombre').value = p.nombre_producto;
    document.getElementById('p_precio').value = p.precio;
    document.getElementById('p_stock').value = p.stock;
    document.getElementById('p_desc').value = p.descripcion;
    document.getElementById('modalProd').style.display = 'flex';
}

function cerrarModalProd() { document.getElementById('modalProd').style.display = 'none'; }

function confirmarEliminar(id) {
    Swal.fire({
        title: '¿Eliminar producto?',
        text: "Esta acción no se puede deshacer y afectará el catálogo.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        background: '#1e293b',
        color: '#fff'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'productos?eliminar=' + id;
        }
    });
}

function agregarAFactura(producto) {
    let car = JSON.parse(localStorage.getItem('carrito')) || [];
    const existe = car.findIndex(item => item.id_producto === producto.id_producto);
    
    if (existe !== -1) {
        car[existe].cantidad++;
    } else {
        car.push({
            id_producto: producto.id_producto,
            nombre_producto: producto.nombre_producto,
            precio: parseFloat(producto.precio),
            cantidad: 1
        });
    }
    
    localStorage.setItem('carrito', JSON.stringify(car));
    actualizarContadorMenu();
    
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Producto añadido',
        showConfirmButton: false,
        timer: 1500,
        background: '#1e293b',
        color: '#fff'
    });
}

// Notificaciones automáticas (compatible con navegación SPA)
(function productosPageBoot() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('msj')) {
        Swal.fire({
            title: '¡Éxito!',
            text: 'Catálogo actualizado correctamente.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false,
            background: '#1e293b',
            color: '#fff'
        });
    }
    if (urlParams.has('error')) {
        Swal.fire({
            title: 'Error',
            text: 'No se pudo procesar la solicitud.',
            icon: 'error',
            background: '#1e293b',
            color: '#fff'
        });
    }
    actualizarContadorMenu();
})();
</script>