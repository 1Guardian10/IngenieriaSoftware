{{-- resources/views/components/dynamic-table.blade.php --}}

@props(['items', 'headers'])

@if ($items->isEmpty())
    <p class="">No hay datos para mostrar.</p>
@else
    <table class="">
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th class="">{{ $header }}</th>
                @endforeach
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr class="">
                    {{-- Aquí se hace la lógica dinámica para mostrar las celdas --}}
                    @foreach (array_keys($headers) as $key)
                        <td class="">
                            {{ $item[$key] ?? '' }}
                        </td>
                    @endforeach
                    
                    {{-- Espacio para botones de Editar/Eliminar/Ver --}}
                    <td class="">
                        <a href="#" class="">Ver</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif