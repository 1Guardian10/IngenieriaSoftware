<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transporte Seguro - Viaja con Confianza</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            min-height: 100vh;
        }
        
        /* Banner Hero */
        .hero-banner {
            height: 60vh;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.3)), 
                        url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }
        
        .hero-content {
            max-width: 800px;
            padding: 0 20px;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 30px;
            opacity: 0.9;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        /* Botones */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 35px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: #64b5f6;
            color: white;
        }
        
        .btn-primary:hover {
            background: #90caf9;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(100, 181, 246, 0.4);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.2);
        }
        
        /* Sección Misión y Visión */
        .mission-vision {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }
        
        .mission-card, .vision-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .mission-card:hover, .vision-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        
        .card-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        
        .card-title {
            color: #333;
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .card-content {
            color: #666;
            line-height: 1.7;
            font-size: 1.1rem;
        }
        
        /* Características */
        .features {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        
        .feature-title {
            color: #333;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .feature-description {
            color: #666;
            line-height: 1.6;
        }
        
        /* Footer */
        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 40px 20px;
            margin-top: 80px;
        }
        
        /* Responsive */
        @media (max-width: 968px) {
            .mission-vision {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .hero-title {
                font-size: 2.8rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-banner {
                height: 50vh;
                background-attachment: scroll;
            }
            
            .hero-title {
                font-size: 2.2rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
            
            .mission-card, .vision-card {
                padding: 30px 25px;
            }
        }
        
        @media (max-width: 480px) {
            .hero-title {
                font-size: 1.8rem;
            }
            
            .card-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Banner Hero -->
    <section class="hero-banner">
        <div class="hero-content">
            <h1 class="hero-title">ASOCIACION DE TRANSPORTE RIO SAN JUAN DEL ORO</h1>
            <p class="hero-subtitle">Conectamos ciudades con seguridad, confianza y comodidad. Tu viaje interprovincial perfecto comienza aquí.</p>
            <div class="cta-buttons">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    <span>🔐</span> Iniciar Sesión
                </a>
                <a href="{{ route('register') }}" class="btn btn-secondary">
                    <span>👤</span> Registrarse
                </a>
            </div>
        </div>
    </section>

    <!-- Misión y Visión -->
    <section class="mission-vision">
        <div class="mission-card">
            <div class="card-icon">🎯</div>
            <h2 class="card-title">Nuestra Misión</h2>
            <p class="card-content">
                Proporcionar un servicio de transporte interprovincial seguro, confiable y accesible que conecte 
                a las personas con sus destinos. Nos comprometemos a ofrecer experiencias de viaje excepcionales 
                mediante vehículos modernos, conductores profesionales y un servicio al cliente de primera calidad, 
                contribuyendo al desarrollo y conectividad de nuestras comunidades.
            </p>
        </div>
        
        <div class="vision-card">
            <div class="card-icon">🚀</div>
            <h2 class="card-title">Nuestra Visión</h2>
            <p class="card-content">
                Ser la empresa líder en transporte interprovincial reconocida por nuestra excelencia en servicio, 
                innovación tecnológica y compromiso con la seguridad. Aspiramos a expandir nuestras rutas a nivel 
                nacional, implementando flotas ecológicas y sistemas de reserva digital que transformen la experiencia 
                de viaje para todos nuestros pasajeros.
            </p>
        </div>
    </section>

    <!-- Características -->
    <section class="features">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h3 class="feature-title">Seguridad Garantizada</h3>
                <p class="feature-description">Vehículos modernos con mantenimiento constante y conductores certificados para tu tranquilidad.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">⏰</div>
                <h3 class="feature-title">Puntualidad</h3>
                <p class="feature-description">Cumplimos con los horarios establecidos para que llegues a tu destino a tiempo.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">💺</div>
                <h3 class="feature-title">Comodidad</h3>
                <p class="feature-description">Asientos ergonómicos, aire acondicionado y espacio suficiente para un viaje placentero.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3 class="feature-title">Precios Justos</h3>
                <p class="feature-description">Tarifas competitivas con diferentes opciones de pago para todos los bolsillos.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3 class="feature-title">Cobertura Nacional</h3>
                <p class="feature-description">Rutas que conectan las principales ciudades y provincias del país.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3 class="feature-title">Reserva Online</h3>
                <p class="feature-description">Sistema moderno de reservas desde cualquier dispositivo con confirmación inmediata.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 Transporte Seguro. Todos los derechos reservados.</p>
        <p style="margin-top: 10px; opacity: 0.8;">Sistema de Reservas Interprovinciales</p>
    </footer>
</body>
</html>