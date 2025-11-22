<x-navbar />

{{-- Mensaje de éxito visible --}}
@if(session('success'))
    <div 
        id="success-alert" 
        style="
            background-color: #d4edda; 
            color: #155724; 
            padding: 15px; 
            margin-bottom: 20px; 
            border-radius: 4px; 
            opacity: 1; /* <-- Aseguramos que inicie visible */
            transition: opacity 0.5s ease-out; /* <-- CRÍTICO: Habilita el fade-out suave */
        "
    >
        {{ session('success') }}
    </div>
@endif

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; padding: 20px;">
    @forelse ($items as $vehiculo)
        <x-vehicle-card :vehiculo="$vehiculo" />
    @empty
        <p>No hay vehículos listos para mostrar.</p>
    @endforelse
</div>

<script>
    // 1. Obtener el elemento por su ID
    const successAlert = document.getElementById('success-alert');

    // 2. Verificar si el elemento existe (solo existirá si hay mensaje de éxito)
    if (successAlert) {
        // 3. Configurar un temporizador (timeout) para 3 segundos (3000 ms)
        setTimeout(() => {
            // Ocultar el elemento suavemente cambiando la opacidad (CSS)
            successAlert.style.opacity = '0'; 

            // 4. Eliminar el elemento del DOM completamente después de que termine la transición (0.5s)
            setTimeout(() => {
                successAlert.remove();
            }, 500); 

        }, 3000); // <-- Redirigido a 3 segundos de visualización
    }
</script>