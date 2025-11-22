@props(['vehiculo'])

<div style="border: 1px solid #ddd; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); background-color: #fff;">
    <h3 style="margin-top: 0; color: #333;">{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h3>
    <p><strong>Placa:</strong> {{ $vehiculo->placa }}</p>
    <p><strong>Capacidad:</strong> {{ $vehiculo->capacidad }} pasajeros</p>
    
    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee;">
        <h4 style="margin: 0 0 10px; color: #666;">Conductor</h4>
        @if($vehiculo->chofer && $vehiculo->chofer->persona)
            <p style="margin: 5px 0;"><strong>Nombre:</strong> {{ $vehiculo->chofer->persona->nombre }} {{ $vehiculo->chofer->persona->apellido }}</p>
            <p style="margin: 5px 0;"><strong>Teléfono:</strong> {{ $vehiculo->chofer->persona->telefono }}</p>
        @else
            <p style="color: #999;">Sin conductor asignado</p>
        @endif
    </div>
    
    <div style="margin-top: 15px; text-align: right;">
        <a href="{{ route('vehiculos.show', $vehiculo) }}" style="display: inline-block; padding: 8px 16px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;">Ver Detalles</a>
    </div>
</div>
