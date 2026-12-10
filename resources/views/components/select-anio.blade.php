@props([
    'desde' => 2013,
    'hasta' => 2027,   // date('Y'),
    'todos' => false,
    'clase' => "",
    'style' => "",
])

<select {{ $attributes->merge(['class' => $clase, 'style' => $style ]) }}>
    @if ($todos)
        <option value="Todos">Todos</option>
    @endif

    @for ($anio = $hasta; $anio >= $desde; $anio--)
        <option value="{{ $anio }}">{{ $anio }}</option>
    @endfor
</select>
