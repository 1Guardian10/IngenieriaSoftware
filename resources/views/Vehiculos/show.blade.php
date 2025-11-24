<x-navbar />

<div style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('vehiculos.index') }}" style="text-decoration: none; color: #007bff;">&larr; Volver a la lista</a>
    </div>

    @if($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <h1 style="margin-top: 0;">{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h1>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <p><strong>Placa:</strong> {{ $vehiculo->placa }}</p>
                <p><strong>Capacidad:</strong> {{ $vehiculo->capacidad }} pasajeros</p>
                <p><strong>Estado:</strong> {{ ucfirst($vehiculo->estado) }}</p>
                
                @if($viaje)
                    <p><strong>Ruta:</strong> {{ $viaje->ruta->origen }} → {{ $viaje->ruta->destino }}</p>
                    <p><strong>Fecha de Salida:</strong> {{ \Carbon\Carbon::parse($viaje->fecha_salida)->format('d/m/Y') }} a las {{ \Carbon\Carbon::parse($viaje->hora_salida)->format('H:i') }}</p>
                    <p><strong>Precio por Asiento:</strong> ${{ number_format($precio, 2) }}</p>
                @else
                    <p style="color: #dc3545;"><strong>No hay viajes activos disponibles</strong></p>
                @endif
            </div>
            <div>
                <h3 style="margin-top: 0;">Conductor</h3>
                @if($vehiculo->chofer && $vehiculo->chofer->persona)
                    <p><strong>Nombre:</strong> {{ $vehiculo->chofer->persona->nombre }} {{ $vehiculo->chofer->persona->apellido }}</p>
                    <p><strong>Teléfono:</strong> {{ $vehiculo->chofer->persona->telefono }}</p>
                @else
                    <p style="color: #999;">Sin conductor asignado</p>
                @endif
            </div>
        </div>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h2 style="margin-top: 0;">Reserva de Asientos</h2>
        
        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 20px; height: 20px; background-color: #28a745; border-radius: 4px;"></div>
                <span>Disponible</span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 20px; height: 20px; background-color: #007bff; border-radius: 4px;"></div>
                <span>Seleccionado</span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 20px; height: 20px; background-color: #dc3545; border-radius: 4px;"></div>
                <span>Reservado</span>
            </div>
        </div>

        <form action="{{ route('reservas.store', $vehiculo) }}" method="POST" id="reservaForm">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; max-width: 400px; margin: 0 auto 20px;">
                @for ($i = 1; $i <= $vehiculo->capacidad; $i++)
                    @php
                        // Verificar si el asiento está reservado PARA ESTE VIAJE ESPECÍFICO
                        $isReserved = false;
                        if ($viaje) {
                            // Buscamos en las reservas ACTIVAS de este viaje si alguna incluye este asiento
                            $isReserved = $viaje->reservas
                                ->where('estado', '!=', 'cancelada')
                                ->flatMap(fn($r) => $r->asientos)
                                ->contains('numero', $i);
                        }
                        
                        $color = $isReserved ? '#dc3545' : '#28a745';
                        $cursor = $isReserved ? 'not-allowed' : 'pointer';
                        $disabled = $isReserved || !$viaje; // Deshabilitar si está reservado O si no hay viaje
                    @endphp
                    
                    <div 
                        class="asiento {{ $isReserved ? 'reservado' : 'disponible' }}"
                        data-numero="{{ $i }}"
                        style="
                            background-color: {{ $disabled && !$isReserved ? '#ccc' : $color }}; 
                            color: white; 
                            padding: 15px; 
                            text-align: center; 
                            border-radius: 8px; 
                            font-weight: bold;
                            cursor: {{ $disabled ? 'not-allowed' : 'pointer' }};
                            user-select: none;
                        "
                    >
                        {{ $i }}
                    </div>
                    <input type="checkbox" name="asientos[]" value="{{ $i }}" id="check-{{ $i }}" style="display: none;" {{ $disabled ? 'disabled' : '' }}>
                @endfor
            </div>

            <div style="border-top: 1px solid #eee; padding-top: 20px;">
                <div style="margin-bottom: 15px;">
                    <label for="id_metodo_pago">Método de Pago:</label>
                    <select name="id_metodo_pago" id="id_metodo_pago" required style="width: 100%; padding: 8px; margin-top: 5px;">
                        <option value="">Seleccione un método...</option>
                        @foreach($metodosPago as $metodo)
                            <option value="{{ $metodo->id }}">{{ $metodo->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0;">Total: $<span id="totalPrecio">0.00</span></h3>
                    <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">Confirmar Reserva</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const precioUnitario = {{ $precio }};
    const maxAsientos = {{ $vehiculo->capacidad }};
    const asientos = document.querySelectorAll('.asiento.disponible');
    const totalSpan = document.getElementById('totalPrecio');

    asientos.forEach(asiento => {
        asiento.addEventListener('click', () => {
            const numero = asiento.dataset.numero;
            const checkbox = document.getElementById('check-' + numero);
            const selectedCount = document.querySelectorAll('input[name="asientos[]"]:checked').length;

            if (checkbox.checked) {
                checkbox.checked = false;
                asiento.style.backgroundColor = '#28a745';
            } else {
                if (selectedCount >= maxAsientos) {
                    alert('Solo puedes seleccionar un máximo de ' + maxAsientos + ' asientos.');
                    return;
                }
                checkbox.checked = true;
                asiento.style.backgroundColor = '#007bff';
            }
            
            updateTotal();
        });
    });

    function updateTotal() {
        const selectedCount = document.querySelectorAll('input[name="asientos[]"]:checked').length;
        const total = selectedCount * precioUnitario;
        totalSpan.textContent = total.toFixed(2);
    }
</script>
