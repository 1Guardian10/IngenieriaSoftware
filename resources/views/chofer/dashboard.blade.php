<x-navbar />

<div style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <h1>Panel de Chofer</h1>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    @if($vehiculo)
        <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px;">
            <h2>Mi Vehículo</h2>
            <p><strong>Placa:</strong> {{ $vehiculo->placa }}</p>
            <p><strong>Marca/Modelo:</strong> {{ $vehiculo->marca }} {{ $vehiculo->modelo }}</p>
            <p><strong>Capacidad:</strong> {{ $vehiculo->capacidad }} pasajeros</p>
            
            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

            <h3>Estado Actual</h3>
            <form action="{{ route('chofer.update-status', $vehiculo->id) }}" method="POST" style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom: 15px;">
                    <label for="estado" style="display: block; margin-bottom: 5px; font-weight: bold;">Cambiar Estado:</label>
                    <select name="estado" id="estado" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="listo" {{ $vehiculo->estado == 'listo' ? 'selected' : '' }}>Listo</option>
                        <option value="no disponible" {{ $vehiculo->estado == 'no disponible' ? 'selected' : '' }}>No Disponible</option>
                        <option value="completado" {{ $vehiculo->estado == 'completado' ? 'selected' : '' }}>Completado</option>
                    </select>
                </div>

                <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    Actualizar Estado
                </button>
            </form>
        </div>

        @if($vehiculo->viajes->isNotEmpty())
            <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px;">
                <h3>Último Viaje Asignado</h3>
                @php $viaje = $vehiculo->viajes->first(); @endphp
                <p><strong>Ruta:</strong> {{ $viaje->ruta->origen }} - {{ $viaje->ruta->destino }}</p>
                <p><strong>Fecha Salida:</strong> {{ $viaje->fecha_salida->format('d/m/Y') }}</p>
                <p><strong>Hora Salida:</strong> {{ $viaje->hora_salida->format('H:i') }}</p>
                <p><strong>Estado Viaje:</strong> {{ ucfirst($viaje->estado) }}</p>
            </div>
        @else
            <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px;">
                <p>No tienes viajes activos asignados.</p>
            </div>
        @endif

    @else
        <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px;">
            <p>No tienes un vehículo asignado actualmente.</p>
        </div>
    @endif
</div>
