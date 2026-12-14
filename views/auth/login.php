<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApexParts - Acceso al Sistema</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-deep: #030308;
            --bg-card: #0f0f16;
            --bg-input: #181820;
            --accent-cyan: #00f5ff;
            --accent-purple: #a855f7;
            --accent-pink: #ec4899;
            --accent-orange: #f97316;
            --text-white: #ffffff;
            --text-gray: #9ca3af;
            --border-glow: rgba(0, 245, 255, 0.3);
            --ease-elastic: cubic-bezier(0.68, -0.55, 0.265, 1.55);
            --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-deep);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Premium Animated Background */
        .scene {
            position: fixed;
            inset: 0;
            z-index: 0;
            perspective: 1000px;
            overflow: hidden;
        }

        .grid-floor {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60%;
            background: 
                linear-gradient(transparent 0%, var(--bg-deep) 100%),
                repeating-linear-gradient(
                    0deg,
                    transparent,
                    transparent 2px,
                    rgba(0, 245, 255, 0.03) 2px,
                    rgba(0, 245, 255, 0.03) 4px
                );
            background-size: 100% 100%, 100% 40px;
            transform: perspective(500px) rotateX(60deg);
            transform-origin: bottom;
            animation: gridScroll 20s linear infinite;
        }

        @keyframes gridScroll {
            0% { background-position: 0 0, 0 0; }
            100% { background-position: 0 0, 0 40px; }
        }

        .nebula {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.4;
            animation: nebulaFloat 25s ease-in-out infinite;
        }

        .nebula-1 {
            width: 600px;
            height: 600px;
            background: var(--accent-cyan);
            top: -200px;
            left: -200px;
            animation-delay: 0s;
        }

        .nebula-2 {
            width: 500px;
            height: 500px;
            background: var(--accent-purple);
            bottom: -150px;
            right: -150px;
            animation-delay: -8s;
        }

        .nebula-3 {
            width: 400px;
            height: 400px;
            background: var(--accent-pink);
            top: 30%;
            right: 30%;
            animation-delay: -15s;
        }

        @keyframes nebulaFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -20px) scale(1.1); }
            66% { transform: translate(-20px, 30px) scale(0.95); }
        }

        /* Geometric Figures */
        .geometric-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .geo-figure {
            position: absolute;
            opacity: 0.15;
            animation: geoFloat 30s ease-in-out infinite;
        }

        .hexagon {
            width: 200px;
            height: 200px;
            background: var(--accent-cyan);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .triangle {
            width: 0;
            height: 0;
            border-left: 100px solid transparent;
            border-right: 100px solid transparent;
            border-bottom: 173px solid var(--accent-purple);
            top: 20%;
            right: 10%;
            animation-delay: -10s;
        }

        .circle {
            width: 150px;
            height: 150px;
            border: 3px solid var(--accent-pink);
            border-radius: 50%;
            bottom: 15%;
            left: 15%;
            animation-delay: -20s;
        }

        .diamond {
            width: 120px;
            height: 120px;
            background: var(--accent-orange);
            transform: rotate(45deg);
            top: 60%;
            right: 25%;
            animation-delay: -5s;
        }

        @keyframes geoFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-30px) rotate(5deg); }
            50% { transform: translateY(0) rotate(0deg); }
            75% { transform: translateY(30px) rotate(-5deg); }
        }

        /* Floating Particles */
        .particles-container {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: var(--accent-cyan);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--accent-cyan);
            animation: particleRise 20s linear infinite;
        }

        @keyframes particleRise {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            10% { opacity: 0.6; transform: translateY(90vh) scale(1); }
            90% { opacity: 0.6; transform: translateY(10vh) scale(1); }
            100% { transform: translateY(0) scale(0); opacity: 0; }
        }

        /* Premium Login Card */
        .login-wrapper {
            position: relative;
            z-index: 100;
            perspective: 1500px;
        }

        .login-card {
            background: var(--bg-card);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid var(--border-glow);
            border-radius: 40px;
            padding: 60px 50px;
            width: 100%;
            max-width: 500px;
            box-shadow: 
                0 0 0 1px rgba(0, 245, 255, 0.1),
                0 40px 80px -20px rgba(0, 0, 0, 0.95),
                0 0 120px rgba(0, 245, 255, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
            animation: cardEntrance 1.2s var(--ease-elastic) forwards;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, 
                transparent, 
                var(--accent-cyan), 
                var(--accent-purple), 
                var(--accent-pink), 
                transparent);
            animation: borderGlow 3s linear infinite;
        }

        @keyframes borderGlow {
            0% { opacity: 0.5; }
            50% { opacity: 1; }
            100% { opacity: 0.5; }
        }

        @keyframes cardEntrance {
            0% {
                opacity: 0;
                transform: translateY(60px) rotateX(15deg) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translateY(0) rotateX(0deg) scale(1);
            }
        }

        /* Premium Header */
        .header {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .logo-wrapper {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 25px;
        }

        .logo-orbit {
            position: absolute;
            inset: -15px;
            border: 2px solid var(--accent-cyan);
            border-radius: 50%;
            border-top-color: transparent;
            border-right-color: transparent;
            animation: orbit 8s linear infinite;
        }

        .logo-orbit-2 {
            position: absolute;
            inset: -25px;
            border: 1px solid var(--accent-purple);
            border-radius: 50%;
            border-bottom-color: transparent;
            border-left-color: transparent;
            animation: orbit 12s linear infinite reverse;
        }

        @keyframes orbit {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .logo-core {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 0 30px rgba(0, 245, 255, 0.5),
                0 0 60px rgba(168, 85, 247, 0.3),
                inset 0 0 20px rgba(255, 255, 255, 0.2);
            animation: corePulse 3s ease-in-out infinite;
        }

        @keyframes corePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .logo-core i {
            color: #030308;
            font-size: 2.5rem;
            animation: iconFloat 4s ease-in-out infinite;
        }

        @keyframes iconFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-5px) rotate(10deg); }
        }

        .brand-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff 0%, var(--accent-cyan) 50%, var(--accent-purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            letter-spacing: -2px;
            text-shadow: 0 0 40px rgba(0, 245, 255, 0.3);
        }

        .brand-subtitle {
            color: var(--text-gray);
            font-size: 0.95rem;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Premium Form */
        .form-group {
            margin-bottom: 28px;
            position: relative;
        }

        .form-group label {
            position: absolute;
            left: 60px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-gray);
            font-size: 1rem;
            font-weight: 500;
            pointer-events: none;
            transition: all 0.4s var(--ease-smooth);
            z-index: 5;
            background: var(--bg-card);
            padding: 0 8px;
        }

        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -10px;
            left: 20px;
            font-size: 0.75rem;
            color: var(--accent-cyan);
            z-index: 15;
        }

        .form-group input {
            width: 100%;
            background: var(--bg-input);
            border: 2px solid var(--border-glow);
            border-radius: 18px;
            padding: 22px 24px 22px 60px;
            color: var(--text-white);
            font-size: 1rem;
            font-weight: 500;
            outline: none;
            transition: all 0.4s var(--ease-smooth);
            position: relative;
            z-index: 10;
        }

        .form-group input:focus {
            border-color: var(--accent-cyan);
            box-shadow: 0 0 0 4px rgba(0, 245, 255, 0.15), 0 0 20px rgba(0, 245, 255, 0.2);
            background: var(--bg-input);
        }

        .form-group input::placeholder {
            color: transparent;
        }

        .input-icon {
            position: absolute;
            left: 24px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-gray);
            font-size: 1.2rem;
            transition: all 0.4s var(--ease-smooth);
            z-index: 20;
        }

        .form-group:focus-within .input-icon {
            color: var(--accent-cyan);
            transform: translateY(-50%) scale(1.15);
        }

        /* Premium Button */
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
            color: #030308;
            border: none;
            padding: 20px;
            border-radius: 18px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            transition: all 0.4s var(--ease-smooth);
            margin-top: 15px;
            box-shadow: 
                0 10px 30px rgba(0, 245, 255, 0.3),
                0 0 50px rgba(0, 245, 255, 0.2);
            position: relative;
            z-index: 10;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-cyan));
            opacity: 0;
            transition: opacity 0.4s var(--ease-smooth);
        }

        .btn-submit:hover::before {
            opacity: 1;
        }

        .btn-submit:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 20px 50px rgba(0, 245, 255, 0.4),
                0 0 80px rgba(0, 245, 255, 0.3);
        }

        .btn-submit:active {
            transform: translateY(-2px) scale(0.98);
        }

        .btn-submit span {
            position: relative;
            z-index: 1;
        }

        .btn-submit i {
            position: relative;
            z-index: 1;
            transition: transform 0.4s var(--ease-elastic);
        }

        .btn-submit:hover i {
            transform: translateX(8px);
        }

        /* Error Alert */
        .error-alert {
            background: rgba(236, 72, 153, 0.1);
            border: 1px solid rgba(236, 72, 153, 0.3);
            color: #fda4af;
            padding: 18px 24px;
            border-radius: 18px;
            margin-bottom: 35px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 14px;
            animation: errorSlide 0.6s var(--ease-elastic);
            backdrop-filter: blur(10px);
        }

        @keyframes errorSlide {
            0% { opacity: 0; transform: translateX(-30px); }
            100% { opacity: 1; transform: translateX(0); }
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-glow);
        }

        .footer-text {
            color: var(--text-gray);
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .footer-text span {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Loading State */
        .btn-submit.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-submit.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .login-card {
                padding: 50px 40px;
                border-radius: 32px;
                max-width: 90%;
            }

            .brand-title {
                font-size: 2.4rem;
            }

            .logo-wrapper {
                width: 85px;
                height: 85px;
            }

            .logo-core i {
                font-size: 2.2rem;
            }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }

            .grid-floor,
            .nebula,
            .geo-figure,
            .particles-container {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="scene">
        <div class="grid-floor"></div>
        <div class="nebula nebula-1"></div>
        <div class="nebula nebula-2"></div>
        <div class="nebula nebula-3"></div>
        <div class="geometric-layer">
            <div class="geo-figure hexagon"></div>
            <div class="geo-figure triangle"></div>
            <div class="geo-figure circle"></div>
            <div class="geo-figure diamond"></div>
        </div>
        <div class="particles-container" id="particles"></div>
    </div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="header">
                <div class="logo-wrapper">
                    <div class="logo-orbit"></div>
                    <div class="logo-orbit-2"></div>
                    <div class="logo-core">
                        <i class="fas fa-bolt"></i>
                    </div>
                </div>
                <h1 class="brand-title">APEXPARTS</h1>
                <p class="brand-subtitle">Sistemas de Gestión de Alta Gama</p>
            </div>

            <?php if(isset($error)): ?>
                <div class="error-alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            <?php endif; ?>

            <form action="login" method="POST" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <div class="form-group">
                    <i class="fas fa-user-astronaut input-icon"></i>
                    <input type="text" 
                           name="username" 
                           id="username"
                           placeholder="Usuario" 
                           required 
                           maxlength="50"
                           autocomplete="off">
                    <label for="username">Usuario</label>
                </div>

                <div class="form-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" 
                           name="password" 
                           id="password"
                           placeholder="Contraseña" 
                           required 
                           maxlength="100">
                    <label for="password">Contraseña</label>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <span>Iniciar Sesión</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="footer">
                <p class="footer-text">Powered by <span>ApexParts</span> Technology</p>
            </div>
        </div>
    </div>

    <script>
        // Generate premium particles
        const particlesContainer = document.getElementById('particles');
        const particleCount = 40;

        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 20 + 's';
            particle.style.animationDuration = (18 + Math.random() * 12) + 's';
            particle.style.width = (4 + Math.random() * 6) + 'px';
            particle.style.height = particle.style.width;
            
            // Random colors
            const colors = ['var(--accent-cyan)', 'var(--accent-purple)', 'var(--accent-pink)'];
            particle.style.background = colors[Math.floor(Math.random() * colors.length)];
            particle.style.boxShadow = `0 0 10px ${particle.style.background}`;
            
            particlesContainer.appendChild(particle);
        }

        // Form submission
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.classList.add('loading');
            btn.innerHTML = '<i class="fas fa-circle-notch"></i> <span>Autenticando...</span>';
        });
    </script>
</body>
</html>