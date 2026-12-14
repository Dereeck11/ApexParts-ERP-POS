<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="assets/css/animations.css">
    <style>
        :root {
            --bg-deep: #030308;
            --bg-sidebar: #0a0a0f;
            --bg-active: linear-gradient(135deg, rgba(0, 245, 255, 0.15) 0%, rgba(168, 85, 247, 0.1) 100%);
            --text-main: #9ca3af;
            --text-active: #00f5ff;
            --accent-cyan: #00f5ff;
            --accent-purple: #a855f7;
            --accent-pink: #ec4899;
            --accent-orange: #f97316;
            --danger: #f87171;
            --glass-border: rgba(0, 245, 255, 0.15);
            --sidebar-width: 280px;
            --ease-elastic: cubic-bezier(0.68, -0.55, 0.265, 1.55);
            --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
            --motion-duration: 0.45s;
        }

        body {
            margin: 0;
            background-color: var(--bg-deep);
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            min-height: 100vh;
            color: #ffffff;
        }

        ::selection {
            background: rgba(0, 245, 255, 0.35);
            color: #ffffff;
        }

        /* Scrollbar Personalizado */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0, 245, 255, 0.2); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(0, 245, 255, 0.4); }

        /* Header Móvil Mejorado */
        .mobile-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            background: rgba(10, 10, 15, 0.9);
            backdrop-filter: blur(20px);
            z-index: 1100;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            border-bottom: 1px solid var(--glass-border);
            box-sizing: border-box;
        }

        .menu-toggle {
            background: rgba(0, 245, 255, 0.1);
            border: 1px solid rgba(0, 245, 255, 0.2);
            color: var(--accent-cyan);
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: transform 0.25s var(--ease-elastic), background 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .menu-toggle:hover {
            background: rgba(0, 245, 255, 0.18);
            border-color: rgba(0, 245, 255, 0.35);
            box-shadow: 0 0 24px rgba(0, 245, 255, 0.2);
        }

        .menu-toggle:active {
            transform: scale(0.94);
        }

        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--bg-sidebar) 0%, rgba(10, 10, 15, 0.95) 100%);
            height: 100vh;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--glass-border);
            position: fixed;
            z-index: 1000;
            transition: transform 0.45s var(--ease-elastic), box-shadow 0.45s ease;
            box-shadow: 0 0 60px rgba(0, 0, 0, 0.5);
        }

        .sidebar.active {
            transition: transform 0.5s var(--ease-elastic), box-shadow 0.5s ease;
        }

        .brand {
            padding: 40px 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            animation: navItemIn 0.5s var(--ease-out-expo) both;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #030308;
            font-size: 1.4rem;
            box-shadow: 0 8px 20px rgba(0, 245, 255, 0.4);
            position: relative;
            transition: transform 0.35s var(--ease-elastic), box-shadow 0.35s ease;
        }

        .brand:hover .brand-logo {
            transform: scale(1.08) rotate(-5deg);
            box-shadow: 0 12px 30px rgba(0, 245, 255, 0.5), 0 0 50px rgba(168, 85, 247, 0.3);
        }

        .brand-logo::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 14px;
            border: 2px solid rgba(0, 245, 255, 0.3);
            animation: pulse-border 2s infinite;
        }

        .brand-text {
            color: #ffffff;
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #ffffff 0%, var(--accent-cyan) 50%, var(--accent-purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu {
            list-style: none;
            padding: 0 15px;
            margin: 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-item {
            margin-bottom: 4px;
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            text-decoration: none;
            color: var(--text-main);
            font-size: 0.92rem;
            font-weight: 600;
            border-radius: 12px;
            transition: color 0.28s var(--ease-elastic), background 0.28s var(--ease-smooth), border-color 0.28s ease, transform 0.28s var(--ease-elastic), box-shadow 0.28s ease;
            gap: 14px;
            border: 1px solid transparent;
        }

        .nav-link i {
            width: 24px;
            font-size: 1.1rem;
            text-align: center;
            transition: 0.3s;
            opacity: 0.7;
        }

        .nav-item.active .nav-link {
            background: var(--bg-active);
            color: var(--text-active);
            border: 1px solid rgba(0, 245, 255, 0.2);
            box-shadow: 0 0 20px rgba(0, 245, 255, 0.15);
        }

        .nav-item.active .nav-link i {
            opacity: 1;
            transform: scale(1.15);
            color: var(--text-active);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: -15px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: var(--text-active);
            border-radius: 0 4px 4px 0;
            box-shadow: 4px 0 12px var(--text-active);
        }

        .nav-link:hover {
            color: #ffffff;
            background: rgba(0, 245, 255, 0.08);
            transform: translateX(8px);
            box-shadow: 0 0 0 1px rgba(0, 245, 255, 0.1);
        }

        .nav-link:hover i {
            opacity: 1;
            color: var(--accent-cyan);
        }

        .badge-cart {
            background: linear-gradient(135deg, var(--danger), #ef4444);
            color: white;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 20px;
            margin-left: auto;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
            transition: transform 0.25s var(--ease-spring), box-shadow 0.25s ease;
        }

        .nav-item.active .badge-cart {
            box-shadow: 0 0 16px rgba(248, 113, 113, 0.45);
        }

        .user-profile-section {
            padding: 20px;
            margin: 15px;
            background: rgba(0, 245, 255, 0.05);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
            animation: profileReveal 0.55s var(--ease-elastic) 0.2s both;
        }

        .user-profile-section:hover {
            border-color: rgba(0, 245, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 245, 255, 0.15);
            background: rgba(0, 245, 255, 0.08);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #030308;
            font-weight: 800;
            border: 1px solid rgba(0, 245, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 245, 255, 0.3);
        }

        .user-info {
            flex: 1;
            overflow: hidden;
        }

        .user-name {
            display: block;
            color: #fff;
            font-size: 0.85rem;
            font-weight: 700;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .user-role {
            display: block;
            color: var(--text-main);
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .logout-link {
            color: var(--text-main);
            transition: 0.3s;
            cursor: pointer;
        }

        .logout-link:hover {
            color: var(--danger);
            transform: scale(1.1);
        }

        @keyframes pulse-border {
            0% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.05); opacity: 0.2; }
            100% { transform: scale(1); opacity: 0.5; }
        }

        @keyframes profileReveal {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes navItemIn {
            from { opacity: 0; transform: translateX(-12px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes appMainIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes mobileBarIn {
            from { opacity: 0; transform: translateY(-100%); }
            to { opacity: 1; transform: translateY(0); }
        }

        .nav-menu .nav-item {
            animation: navItemIn 0.42s var(--ease-out-expo) backwards;
        }

        .nav-menu .nav-item:nth-child(1) { animation-delay: 0.02s; }
        .nav-menu .nav-item:nth-child(2) { animation-delay: 0.05s; }
        .nav-menu .nav-item:nth-child(3) { animation-delay: 0.08s; }
        .nav-menu .nav-item:nth-child(4) { animation-delay: 0.11s; }
        .nav-menu .nav-item:nth-child(5) { animation-delay: 0.14s; }
        .nav-menu .nav-item:nth-child(6) { animation-delay: 0.17s; }
        .nav-menu .nav-item:nth-child(7) { animation-delay: 0.2s; }
        .nav-menu .nav-item:nth-child(8) { animation-delay: 0.23s; }
        .nav-menu .nav-item:nth-child(9) { animation-delay: 0.26s; }
        .nav-menu .nav-item:nth-child(10) { animation-delay: 0.29s; }
        .nav-menu .nav-item:nth-child(11) { animation-delay: 0.32s; }
        .nav-menu .nav-item:nth-child(12) { animation-delay: 0.35s; }
        .nav-menu .nav-item:nth-child(13) { animation-delay: 0.38s; }
        .nav-menu .nav-item:nth-child(14) { animation-delay: 0.41s; }

        /* Área principal (vistas con barra lateral): entrada suave y micro-interacciones */
        div[style*="margin-left: 280px"],
        div[style*="margin-left:280px"] {
            animation: appMainIn var(--motion-duration) var(--ease-out-expo) both;
        }

        div[style*="margin-left: 280px"] button,
        div[style*="margin-left:280px"] button,
        div[style*="margin-left: 280px"] input,
        div[style*="margin-left:280px"] input,
        div[style*="margin-left: 280px"] select,
        div[style*="margin-left:280px"] select,
        div[style*="margin-left: 280px"] textarea,
        div[style*="margin-left:280px"] textarea {
            transition: border-color 0.28s ease, background-color 0.28s ease, color 0.28s ease, box-shadow 0.28s ease, transform 0.22s var(--ease-out-expo), filter 0.22s ease !important;
        }

        div[style*="margin-left: 280px"] button:active,
        div[style*="margin-left:280px"] button:active {
            transform: scale(0.97);
        }

        div[style*="margin-left: 280px"] tbody tr,
        div[style*="margin-left:280px"] tbody tr {
            transition: background-color 0.28s ease, box-shadow 0.28s ease !important;
        }

        div[style*="margin-left: 280px"] table,
        div[style*="margin-left:280px"] table {
            transition: box-shadow 0.35s ease;
        }

        @media (max-width: 1024px) {
            .mobile-header {
                animation: mobileBarIn 0.5s var(--ease-out-expo) both;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .nav-menu .nav-item,
            .brand,
            .user-profile-section,
            div[style*="margin-left: 280px"],
            div[style*="margin-left:280px"],
            .mobile-header {
                animation: none !important;
            }

            .nav-link,
            .menu-toggle,
            .sidebar,
            .brand-logo::after {
                transition-duration: 0.01ms !important;
            }
        }

        /* Responsividad Móvil Mejorada */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                background: rgba(2, 6, 23, 0.95);
                backdrop-filter: blur(20px);
            }
            .sidebar.active {
                transform: translateX(0);
                box-shadow: 20px 0 50px rgba(0,0,0,0.5);
            }
            .mobile-header {
                display: flex;
            }
            div[style*="margin-left: 280px"], 
            div[style*="margin-left:280px"] {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 100px 20px 40px 20px !important;
            }
        }

        /* Shell SPA: área principal y cortina de carga (el margen lo llevan las vistas internas) */
        #apex-main.apex-spa-main {
            flex: 1;
            min-height: 100vh;
            min-width: 0;
            transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            view-transition-name: apex-main;
        }

        #apex-main.apex-spa-main--out {
            opacity: 0;
            transform: translateX(-30px);
        }

        #apex-main.apex-spa-main--loading {
            pointer-events: none;
        }

        .apex-spa-curtain {
            position: fixed;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(2, 6, 23, 0.3) 50%, transparent 100%);
            opacity: 0;
            pointer-events: none;
            z-index: 900;
            transition: opacity 0.3s ease;
        }

        .apex-spa-curtain--on {
            opacity: 1;
            pointer-events: auto;
        }

        @media (prefers-reduced-motion: reduce) {
            #apex-main.apex-spa-main,
            .apex-spa-curtain {
                transition-duration: 0.01ms !important;
            }
            #apex-main.apex-spa-main--out {
                filter: none;
                transform: none;
            }
        }

        @media (max-width: 1024px) {
            .apex-spa-curtain {
                z-index: 1150;
            }
        }

        ::view-transition-old(apex-main),
        ::view-transition-new(apex-main) {
            animation-duration: 0.42s;
            animation-timing-function: cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
</head>
<body>
    <!-- Header Móvil -->
    <div class="mobile-header no-print">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 35px; height: 35px; background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #020617; font-size: 1rem;">
                <i class="fas fa-bolt"></i>
            </div>
            <span style="color: #fff; font-weight: 800; font-size: 1rem; letter-spacing: -0.5px;">APEXPARTS</span>
        </div>
        <button class="menu-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="sidebar">
        <div class="brand">
            <div class="brand-logo">
                <i class="fas fa-bolt"></i>
            </div>
            <span class="brand-text">APEXPARTS</span>
            <button class="menu-toggle no-print" onclick="toggleSidebar()" style="margin-left: auto; display: none; background: none; border: none; color: #64748b;">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <ul class="nav-menu">
            <?php 
                $menu_items = [
                    ['url' => 'dashboard','icon' => 'fa-th-large','label' => 'Inicio'],
                    ['url' => 'usuarios','icon' => 'fa-users-cog','label' => 'Usuarios'],
                    ['url' => 'empleados','icon' => 'fa-id-card','label' => 'Empleados'],
                    ['url' => 'clientes','icon' => 'fa-user-friends','label' => 'Clientes'],
                    ['url' => 'proveedores','icon' => 'fa-truck-fast','label' => 'Proveedores'],
                    ['url' => 'inventario','icon' => 'fa-clipboard-list','label' => 'Inventario'],
                    ['url' => 'productos','icon' => 'fa-box','label' => 'Catálogo'],
                    ['url' => 'factura','icon' => 'fa-shopping-cart','label' => 'Punto de Venta'],
                    ['url' => 'reporte-ventas','icon' => 'fa-chart-bar','label' => 'Reportes'],
                    ['url' => 'cuadrar-caja','icon' => 'fa-cash-register','label' => 'Caja'],
                    ['url' => 'movimientos','icon' => 'fa-exchange-alt','label' => 'Movimientos'],
                    ['url' => 'ventas','icon' => 'fa-history','label' => 'Historial'],
                    ['url' => 'configuracion', 'icon' => 'fa-cogs', 'label' => 'Ajustes'],
                ];

                foreach ($menu_items as $item): 
                    $active_class = (isset($_GET['url']) && $_GET['url'] == $item['url']) ? 'active' : '';
            ?>
                <li class="nav-item <?= $active_class ?>">
                    <a href="<?= $item['url'] ?>" class="nav-link" data-apex-route="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>">
                        <i class="fas <?= $item['icon'] ?>"></i>
                        <span><?= $item['label'] ?></span>
                        
                        <?php if($item['url'] == 'factura'): ?>
                            <span id="cart-count" class="badge-cart" style="display:none">0</span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Perfil de Usuario en Sidebar -->
        <div class="user-profile-section">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="user-info">
                <span class="user-name"><?= htmlspecialchars($_SESSION['username'] ?? 'Usuario') ?></span>
                <span class="user-role"><?= $_SESSION['rol'] == 1 ? 'Administrador' : 'Cajero' ?></span>
            </div>
            <a href="logout" class="logout-link" title="Cerrar Sesión">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>

    <main id="apex-main" class="apex-spa-main" tabindex="-1">