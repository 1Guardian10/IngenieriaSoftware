<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Card</title>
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
            --text-dark: #333333;
            --text-light: #666666;
            --text-muted: #999999;
            --bg-card: rgba(255, 255, 255, 0.85);
            --border-color: rgba(255, 255, 255, 0.3);
            --shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            --border-radius: 16px;
        }
        
        .vehicle-card {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .vehicle-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
        }
        
        .vehicle-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
        }
        
        .vehicle-header {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }
        
        .vehicle-title {
            color: var(--text-dark);
            font-weight: 600;
            font-size: 20px;
            margin: 0;
            line-height: 1.3;
        }
        
        .vehicle-icon {
            font-size: 32px;
            opacity: 0.8;
            flex-shrink: 0;
        }
        
        .vehicle-details {
            margin-bottom: 20px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            color: var(--text-light);
        }
        
        .detail-icon {
            width: 20px;
            text-align: center;
            color: var(--primary-color);
            flex-shrink: 0;
        }
        
        .detail-label {
            font-weight: 500;
            min-width: 80px;
            color: var(--text-dark);
        }
        
        .detail-value {
            flex: 1;
        }
        
        .driver-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .section-title {
            color: var(--text-dark);
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .section-title::before {
            content: '👨‍💼';
            font-size: 18px;
        }
        
        .driver-info {
            background: rgba(100, 181, 246, 0.05);
            padding: 15px;
            border-radius: 12px;
            border-left: 3px solid var(--primary-color);
        }
        
        .driver-detail {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            color: var(--text-light);
        }
        
        .driver-detail:last-child {
            margin-bottom: 0;
        }
        
        .no-driver {
            text-align: center;
            color: var(--text-muted);
            padding: 20px;
            background: rgba(0, 0, 0, 0.02);
            border-radius: 8px;
            font-style: italic;
        }
        
        .card-footer {
            margin-top: 20px;
            text-align: right;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .details-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .details-button:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(100, 181, 246, 0.3);
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .status-badge::before {
            content: '●';
            font-size: 8px;
        }
        
        /* Estados del vehículo */
        .vehicle-status-active {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        
        .vehicle-status-maintenance {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }
        
        .vehicle-status-inactive {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .vehicle-card {
                padding: 20px;
            }
            
            .vehicle-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .vehicle-icon {
                align-self: flex-start;
            }
            
            .detail-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .detail-label {
                min-width: auto;
            }
        }
        
        @media (max-width: 480px) {
            .vehicle-card {
                padding: 15px;
            }
            
            .vehicle-title {
                font-size: 18px;
            }
            
            .details-button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    @props(['vehiculo'])

    <div class="vehicle-card">
        <!-- Header con título e ícono -->
        <div class="vehicle-header">
            <div>
                <h3 class="vehicle-title">{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h3>
                <!-- Estado del vehículo (opcional) -->
                @if(isset($vehiculo->estado))
                    <div class="status-badge vehicle-status-{{ $vehiculo->estado }}">
                        {{ ucfirst($vehiculo->estado) }}
                    </div>
                @endif
            </div>
            <div class="vehicle-icon">🚗</div>
        </div>
        
        <!-- Detalles principales del vehículo -->
        <div class="vehicle-details">
            <div class="detail-item">
                <span class="detail-icon">🔢</span>
                <span class="detail-label">Placa:</span>
                <span class="detail-value">{{ $vehiculo->placa }}</span>
            </div>
            
            <div class="detail-item">
                <span class="detail-icon">👥</span>
                <span class="detail-label">Capacidad:</span>
                <span class="detail-value">{{ $vehiculo->capacidad }} pasajeros</span>
            </div>
            
            <!-- Información adicional que puedas tener -->
            @if(isset($vehiculo->año))
            <div class="detail-item">
                <span class="detail-icon">📅</span>
                <span class="detail-label">Año:</span>
                <span class="detail-value">{{ $vehiculo->año }}</span>
            </div>
            @endif
        </div>
        
        <!-- Sección del conductor -->
        <div class="driver-section">
            <h4 class="section-title">Conductor</h4>
            
            @if($vehiculo->chofer && $vehiculo->chofer->persona)
                <div class="driver-info">
                    <div class="driver-detail">
                        <span class="detail-icon">👤</span>
                        <strong>Nombre:</strong> 
                        {{ $vehiculo->chofer->persona->nombre }} {{ $vehiculo->chofer->persona->apellido }}
                    </div>
                    
                    <div class="driver-detail">
                        <span class="detail-icon">📞</span>
                        <strong>Teléfono:</strong> 
                        {{ $vehiculo->chofer->persona->telefono }}
                    </div>
                    
                    <!-- Información adicional del conductor -->
                    @if(isset($vehiculo->chofer->licencia))
                    <div class="driver-detail">
                        <span class="detail-icon">📄</span>
                        <strong>Licencia:</strong> 
                        {{ $vehiculo->chofer->licencia }}
                    </div>
                    @endif
                </div>
            @else
                <div class="no-driver">
                    <span class="detail-icon">❌</span>
                    Sin conductor asignado
                </div>
            @endif
        </div>
        
        <!-- Footer con botón de acción -->
        <div class="card-footer">
            <a href="{{ route('vehiculos.show', $vehiculo) }}" class="details-button">
                <span>👁️</span>
                Ver Detalles
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Efectos interactivos adicionales
            const vehicleCards = document.querySelectorAll('.vehicle-card');
            
            vehicleCards.forEach(card => {
                // Efecto de brillo al hacer hover
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(-5px) scale(1)';
                });
                
                // Efecto de click
                card.addEventListener('click', function(e) {
                    if (!e.target.closest('.details-button')) {
                        const detailsLink = this.querySelector('.details-button');
                        if (detailsLink) {
                            detailsLink.style.transform = 'scale(0.95)';
                            setTimeout(() => {
                                detailsLink.style.transform = '';
                            }, 150);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>