<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Reservas</title>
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
        
        /* Header */
        .page-header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .page-header h1 {
            color: #333;
            font-weight: 600;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        /* Alerta de éxito */
        .success-alert {
            background: rgba(212, 237, 218, 0.9);
            backdrop-filter: blur(10px);
            color: #155724;
            padding: 16px 20px;
            margin-bottom: 30px;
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
        
        /* Estado vacío */
        .empty-state {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 60px 40px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .empty-state p {
            color: #666;
            font-size: 18px;
            margin-bottom: 25px;
        }
        
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            background-color: #64b5f6;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            background-color: #90caf9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        /* Grid de reservas */
        .reservas-grid {
            display: grid;
            gap: 20px;
        }
        
        /* Tarjeta de reserva */
        .reserva-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-left: 6px solid;
            transition: all 0.3s ease;
        }
        
        .reserva-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }
        
        .reserva-card.confirmada {
            border-left-color: #28a745;
        }
        
        .reserva-card.pendiente {
            border-left-color: #ffc107;
        }
        
        .reserva-card.cancelada {
            border-left-color: #dc3545;
        }
        
        .reserva-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            align-items: start;
        }
        
        .reserva-info h3 {
            color: #333;
            font-weight: 600;
            font-size: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-confirmada {
            background-color: #28a745;
            color: white;
        }
        
        .status-pendiente {
            background-color: #ffc107;
            color: #333;
        }
        
        .status-cancelada {
            background-color: #dc3545;
            color: white;
        }
        
        .info-list {
            list-style: none;
        }
        
        .info-list li {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
        }
        
        .info-list strong {
            color: #333;
            min-width: 100px;
        }
        
        .info-list .icon {
            width: 16px;
            text-align: center;
            color: #64b5f6;
        }
        
        .reserva-meta {
            font-size: 12px;
            color: #999;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        
        /* Resumen de pago */
        .payment-summary {
            text-align: right;
        }
        
        .payment-amount {
            font-size: 28px;
            font-weight: 700;
            color: #64b5f6;
            margin-bottom: 10px;
        }
        
        .payment-method {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .payment-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background-color: #f8f9fa;
            border-radius: 6px;
            font-size: 12px;
            color: #666;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .reserva-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .payment-summary {
                text-align: left;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .page-header h1 {
                font-size: 28px;
            }
            
            .empty-state {
                padding: 40px 20px;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }
            
            .reserva-card {
                padding: 20px;
            }
            
            .payment-summary {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .empty-state-icon {
                font-size: 48px;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1>Mis Reservas</h1>
        </div>

        <!-- Alerta de éxito -->
        @if(session('success'))
            <div id="success-alert" class="success-alert">
                {{ session('success') }}
            </div>
        @endif

        @if($reservas->isEmpty())
            <!-- Estado vacío -->
            <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <p>No tienes reservas aún</p>
                <a href="{{ route('vehiculos.index') }}" class="cta-button">
                    <span>🚗</span> Ver Vehículos Disponibles
                </a>
            </div>
        @else
            <!-- Grid de reservas -->
            <div class="reservas-grid">
                @foreach($reservas as $reserva)
                    @php
                        $vehiculo = $reserva->asientos->first()?->vehiculo;
                        $detallePago = $reserva->detallePagos->first();
                        $asientosNumeros = $reserva->asientos->pluck('numero')->sort()->implode(', ');
                        
                        // Determinar clase de estado
                        $statusClass = 'pendiente';
                        $statusText = ucfirst($reserva->estado);
                        if ($reserva->estado == 'confirmada') {
                            $statusClass = 'confirmada';
                        } elseif ($reserva->estado == 'cancelada') {
                            $statusClass = 'cancelada';
                        }
                    @endphp
                    
                    <div class="reserva-card {{ $statusClass }}">
                        <div class="reserva-content">
                            <div class="reserva-info">
                                <h3>
                                    Reserva #{{ $reserva->id }}
                                    <span class="status-badge status-{{ $statusClass }}">
                                        {{ $statusText }}
                                    </span>
                                </h3>
                                
                                <ul class="info-list">
                                    @if($vehiculo)
                                        <li>
                                            <span class="icon">🚗</span>
                                            <strong>Vehículo:</strong>
                                            <span>{{ $vehiculo->marca }} {{ $vehiculo->modelo }} ({{ $vehiculo->placa }})</span>
                                        </li>
                                        
                                        @php
                                            $viaje = $vehiculo->viajes()->where('estado', '!=', 'cancelado')->orderBy('fecha_salida', 'asc')->with('ruta')->first();
                                        @endphp
                                        
                                        @if($viaje)
                                            <li>
                                                <span class="icon">🛣️</span>
                                                <strong>Ruta:</strong>
                                                <span>{{ $viaje->ruta->origen }} → {{ $viaje->ruta->destino }}</span>
                                            </li>
                                            <li>
                                                <span class="icon">📅</span>
                                                <strong>Salida:</strong>
                                                <span>{{ \Carbon\Carbon::parse($viaje->fecha_salida)->format('d/m/Y') }} a las {{ \Carbon\Carbon::parse($viaje->hora_salida)->format('H:i') }}</span>
                                            </li>
                                        @endif
                                    @endif
                                    
                                    <li>
                                        <span class="icon">💺</span>
                                        <strong>Asientos:</strong>
                                        <span>{{ $asientosNumeros }}</span>
                                    </li>
                                </ul>
                                
                                <div class="reserva-meta">
                                    Reservado el {{ $reserva->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                            
                            <div class="payment-summary">
                                <div class="payment-amount">
                                    ${{ number_format($reserva->precio_final, 2) }}
                                </div>
                                
                                @if($detallePago)
                                    <div class="payment-method">
                                        Pagado con {{ $detallePago->metodoPago->nombre ?? 'N/A' }}
                                    </div>
                                @endif
                                
                                <div class="payment-status">
                                    <span>💰</span>
                                    {{ $detallePago ? 'Pago procesado' : 'Pago pendiente' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.getElementById('success-alert');
            
            if (successAlert) {
                // Esperar 3 segundos antes de iniciar la animación
                setTimeout(() => {
                    successAlert.classList.add('fade-out');
                    
                    // Eliminar completamente después de la animación
                    setTimeout(() => {
                        successAlert.remove();
                    }, 500);
                    
                }, 3000);
                
                // Cierre manual al hacer clic
                successAlert.addEventListener('click', function() {
                    this.classList.add('fade-out');
                    setTimeout(() => {
                        this.remove();
                    }, 500);
                });
            }
            
            // Efecto hover mejorado para tarjetas
            const reservaCards = document.querySelectorAll('.reserva-card');
            reservaCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(-2px)';
                });
            });
        });
    </script>
</body>
</html>