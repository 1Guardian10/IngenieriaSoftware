<x-navbar />

<div style="padding: 20px; max-width: 1200px; margin: 0 auto;">
    <h1 style="margin-bottom: 20px;">Mis Reservas</h1>

    @if(session('success'))
        <div id="success-alert" style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px; opacity: 1; transition: opacity 0.5s ease-out;">
            {{ session('success') }}
        </div>
    @endif

    @if($reservas->isEmpty())
        <div style="text-align: center; padding: 60px 20px; background-color: #f8f9fa; border-radius: 8px;">
            <p style="font-size: 18px; color: #6c757d; margin-bottom: 20px;">No tienes reservas aún</p>
            <a href="{{ route('vehiculos.index') }}" style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;">
                Ver Vehículos Disponibles
            </a>
        </div>
    @else
        <div style="display: grid; gap: 20px;">
            @foreach($reservas as $reserva)
                @php
                    $vehiculo = $reserva->asientos->first()?->vehiculo;
                    $detallePago = $reserva->detallePagos->first();
                    $asientosNumeros = $reserva->asientos->pluck('numero')->sort()->implode(', ');
                @endphp
                
                <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 4px solid {{ $reserva->estado == 'confirmada' ? '#28a745' : '#ffc107' }};">
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
                        <div>
                            <h3 style="margin-top: 0; color: #333;">
                                Reserva #{{ $reserva->id }}
                                <span style="font-size: 14px; padding: 4px 8px; background-color: {{ $reserva->estado == 'confirmada' ? '#28a745' : '#ffc107' }}; color: white; border-radius: 4px; margin-left: 10px;">
                                    {{ ucfirst($reserva->estado) }}
                                </span>
                            </h3>
                            
                            @if($vehiculo)
                                <p style="margin: 5px 0;"><strong>Vehículo:</strong> {{ $vehiculo->marca }} {{ $vehiculo->modelo }} ({{ $vehiculo->placa }})</p>
                                
                                @php
                                    $viaje = $vehiculo->viajes()->where('estado', '!=', 'cancelado')->orderBy('fecha_salida', 'asc')->with('ruta')->first();
                                @endphp
                                
                                @if($viaje)
                                    <p style="margin: 5px 0;"><strong>Ruta:</strong> {{ $viaje->ruta->origen }} → {{ $viaje->ruta->destino }}</p>
                                    <p style="margin: 5px 0;"><strong>Fecha de Salida:</strong> {{ \Carbon\Carbon::parse($viaje->fecha_salida)->format('d/m/Y') }} a las {{ \Carbon\Carbon::parse($viaje->hora_salida)->format('H:i') }}</p>
                                @endif
                            @endif
                            
                            <p style="margin: 5px 0;"><strong>Asientos:</strong> {{ $asientosNumeros }}</p>
                            <p style="margin: 5px 0; font-size: 12px; color: #6c757d;">Reservado el {{ $reserva->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        
                        <div style="text-align: right;">
                            <p style="font-size: 24px; font-weight: bold; color: #007bff; margin: 0;">
                                ${{ number_format($reserva->precio_final, 2) }}
                            </p>
                            
                            @if($detallePago)
                                <p style="margin: 10px 0 0; font-size: 14px; color: #6c757d;">
                                    Pagado con {{ $detallePago->metodoPago->nombre ?? 'N/A' }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.opacity = '0';
            setTimeout(() => {
                successAlert.remove();
            }, 500);
        }, 3000);
    }
</script>
