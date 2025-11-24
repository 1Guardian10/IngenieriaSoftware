<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Vehículos</title>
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
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Estilo mejorado para la alerta de éxito */
        .success-alert {
            background: rgba(212, 237, 218, 0.9);
            backdrop-filter: blur(10px);
            color: #155724;
            padding: 16px 20px;
            margin: 20px 0;
            border-radius: 12px;
            border-left: 4px solid #28a745;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            opacity: 1;
            transition: all 0.5s ease-out;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .success-alert::before {
            content: "✓";
            background: #28a745;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }
        
        .success-alert.fade-out {
            opacity: 0;
            transform: translateY(-10px);
        }
        
        /* Grid de vehículos mejorado */
        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
            padding: 20px 0;
        }
        
        /* Mensaje cuando no hay vehículos */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .empty-state p {
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .vehicles-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 16px;
                padding: 10px 0;
            }
            
            .success-alert {
                margin: 15px;
                padding: 14px 16px;
            }
        }
        
        @media (max-width: 480px) {
            .vehicles-grid {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="container">
        {{-- Mensaje de éxito mejorado --}}
        @if(session('success'))
            <div 
                id="success-alert" 
                class="success-alert"
            >
                {{ session('success') }}
            </div>
        @endif

        <div class="vehicles-grid">
            @forelse ($items as $vehiculo)
                <x-vehicle-card :vehiculo="$vehiculo" />
            @empty
                <div class="empty-state">
                    <div class="empty-state-icon">🚗</div>
                    <p>No hay vehículos disponibles en este momento</p>
                    <p style="font-size: 14px; opacity: 0.7;">Prueba a ajustar tus filtros de búsqueda</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        // Script mejorado para la alerta de éxito
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.getElementById('success-alert');
            
            if (successAlert) {
                // Esperar 3 segundos antes de iniciar la animación de desvanecimiento
                setTimeout(() => {
                    // Añadir clase para animación de salida
                    successAlert.classList.add('fade-out');
                    
                    // Eliminar completamente después de que termine la animación
                    setTimeout(() => {
                        successAlert.remove();
                    }, 500);
                    
                }, 3000);
            }
            
            // Efecto adicional: Cierre manual al hacer clic
            if (successAlert) {
                successAlert.addEventListener('click', function() {
                    this.classList.add('fade-out');
                    setTimeout(() => {
                        this.remove();
                    }, 500);
                });
            }
        });
    </script>
</body>
</html>