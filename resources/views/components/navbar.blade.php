<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReservaPasaje</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        :root {
            --primary-color: #64b5f6;
            --primary-hover: #90caf9;
            --primary-dark: #1e88e5;
            --text-light: #ffffff;
            --text-dark: #333333;
            --bg-light: rgba(255, 255, 255, 0.1);
            --bg-hover: rgba(255, 255, 255, 0.2);
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            padding: 0;
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 30px;
        }
        
        .nav-brand {
            color: var(--text-light);
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .nav-brand:hover {
            transform: translateY(-2px);
        }
        
        .nav-brand-icon {
            font-size: 28px;
        }
        
        .nav-links {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .nav-link {
            color: var(--text-light);
            text-decoration: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .nav-link:hover::before {
            left: 100%;
        }
        
        .nav-link:hover {
            background-color: var(--bg-hover);
            transform: translateY(-2px);
        }
        
        .nav-link.active {
            background-color: var(--bg-hover);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        
        .nav-user {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .user-info {
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: var(--bg-light);
            border-radius: var(--border-radius);
            font-weight: 500;
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        
        .logout-btn {
            background-color: rgba(220, 53, 69, 0.9);
            color: var(--text-light);
            border: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logout-btn:hover {
            background-color: #dc3545;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        .auth-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        
        .login-btn {
            color: var(--text-light);
            text-decoration: none;
            padding: 10px 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: var(--border-radius);
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .login-btn:hover {
            background-color: var(--bg-hover);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }
        
        .register-btn {
            background-color: var(--text-light);
            color: var(--primary-dark);
            text-decoration: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .register-btn:hover {
            background-color: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        /* Mobile menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--text-light);
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
        }
        
        /* Responsive */
        @media (max-width: 968px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
                flex-direction: column;
                padding: 20px;
                gap: 10px;
                box-shadow: var(--shadow);
                z-index: 1000;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .nav-container {
                padding: 12px 20px;
            }
        }
        
        @media (max-width: 480px) {
            .nav-user {
                flex-direction: column;
                gap: 10px;
                align-items: flex-end;
            }
            
            .user-info {
                font-size: 14px;
            }
            
            .auth-buttons {
                flex-direction: column;
                width: 100%;
            }
            
            .login-btn,
            .register-btn {
                text-align: center;
                width: 100%;
            }
        }
        
        /* Animaciones */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .nav-link {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <!-- Logo y marca -->
            <a href="{{ route('vehiculos.index') }}" class="nav-brand">
                <span class="nav-brand-icon">🚌</span>
                ReservaPasaje
            </a>
            
            <!-- Botón menú móvil -->
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                ☰
            </button>
            
            <!-- Navegación principal -->
            <div class="nav-links" id="navLinks">
                @auth
                    @if(Auth::user()->rol->nombre === 'Administrador')
                        <a href="{{ route('admin.vehiculos.index') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                            <span>⚙️</span>
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('vehiculos.index') }}" class="nav-link {{ request()->routeIs('vehiculos.*') ? 'active' : '' }}">
                            <span>🚗</span>
                            Vehículos
                        </a>
                        <a href="{{ route('reservas.index') }}" class="nav-link {{ request()->routeIs('reservas.*') ? 'active' : '' }}">
                            <span>📋</span>
                            Mis Reservas
                        </a>
                        @if(Auth::user()->rol->nombre === 'Chofer')
                            <a href="{{ route('chofer.dashboard') }}" class="nav-link {{ request()->routeIs('chofer.*') ? 'active' : '' }}">
                                <span>👨‍💼</span>
                                Panel Chofer
                            </a>
                        @endif
                    @endif
                @endauth
            </div>
            
            <!-- Usuario y autenticación -->
            <div class="nav-user">
                @auth
                    <div class="user-info">
                        <div class="user-avatar">
                            👤
                        </div>
                        {{ Auth::user()->name }}
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <span>🚪</span>
                            Cerrar Sesión
                        </button>
                    </form>
                @else
                    <div class="auth-buttons">
                        <a href="{{ route('login') }}" class="login-btn">
                            Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="register-btn">
                            Registrarse
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const navLinks = document.getElementById('navLinks');
            
            // Toggle menu móvil
            if (mobileMenuBtn && navLinks) {
                mobileMenuBtn.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                    
                    // Cambiar ícono del botón
                    if (navLinks.classList.contains('active')) {
                        this.innerHTML = '✕';
                    } else {
                        this.innerHTML = '☰';
                    }
                });
            }
            
            // Cerrar menú móvil al hacer clic en un enlace
            const navLinksItems = document.querySelectorAll('.nav-link');
            navLinksItems.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 968) {
                        navLinks.classList.remove('active');
                        mobileMenuBtn.innerHTML = '☰';
                    }
                });
            });
            
            // Cerrar menú móvil al redimensionar la ventana
            window.addEventListener('resize', function() {
                if (window.innerWidth > 968) {
                    navLinks.classList.remove('active');
                    if (mobileMenuBtn) {
                        mobileMenuBtn.innerHTML = '☰';
                    }
                }
            });
            
            // Efecto de carga suave para los enlaces
            navLinksItems.forEach((link, index) => {
                link.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>