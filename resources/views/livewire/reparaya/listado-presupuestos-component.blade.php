
<div>
    <header class="bg-client text-white px-4 py-3 flex items-center gap-3 sticky top-0 z-10">
        <a href="{{ route('reparaya.reparaya.cliente') }}" class="text-xl">←</a>
        <h1 class="font-bold">Presupuestos recibidos</h1>
    </header>

    <main class="p-4 max-w-2xl mx-auto space-y-4 pb-24">

        <!-- Resumen de la solicitud -->
        <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-blue-500">
            @if($solicitud)
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="font-semibold text-gray-800">{{ $solicitud->titulo ? '':'' }}</h2>
                    <p class="text-sm text-gray-500">{{ $solicitud->categoria->nombrecategoria }} -- {{ 'Direccion:' . $solicitud->direccion }} , {{ 'Localidad:' . $solicitud->localidad }} -- {{ 'Fecha Inicial:' . $solicitud->created_at->format('d-m-Y') }}</p>
                </div>
                <span class="col-3 text-center text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full font-medium">{{ $solicitud->presupuestos->count() }} presupuestos</span>
            </div>
            <p class="text-sm text-gray-600 mt-2">{{ $solicitud->descripcion }}</p>
            {{-- <button class="mt-2 text-sm text-blue-600 font-medium">Ver detalle completo →</button> --}}
            @endif
        </div>

        <!-- Ordenar -->
        <div class="flex items-center justify-between">
            <h3 class="font-semibold text-gray-700">Comparar presupuestos</h3>
            <select class="text-sm border border-gray-300 rounded-lg px-2 py-1 bg-white focus:outline-none">
                <option>Menor precio</option>
                <option>Mejor calificación</option>
                <option>Más rápido</option>
            </select>
        </div>

        @if($presupuestos)
            @foreach($presupuestos as $presupuesto)
                <div class="bg-white rounded-xl shadow-sm p-4 {{ $loop->first ? 'border-2 border-green-500 relative' : '' }}">
                    <span class="absolute -top-2 left-4 bg-green-500 text-white text-xs px-2 py-0.5 rounded-full font-medium">Mejor precio</span>
                    <div class="flex items-start gap-3 mt-2">
                    <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-700 font-bold text-lg shrink-0">{{ $presupuesto->reparador->iniciales }}</div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-semibold text-gray-800"> {{ $presupuesto->reparador->nombre }}</h4>
                                <p class="text-xs text-gray-500">
                                    @foreach($presupuesto->reparador->especialidades as $especialidad)
                                        <label for="">{{ $especialidad->nombre}}</label>
                                    @endforeach
                                    · {{ $presupuesto->reparador->experiencia_anios }} años exp.</p>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-green-600 text-right pr-1">${{ number_format($presupuesto->monto, 2, ',', '.') }}</p>
                                @if($presupuesto->estado=='aceptado')
                                    <button class="flex-1 bg-green-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-green-700 px-3">ACEPTADO</button>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="text-yellow-500 text-sm">{{ $presupuesto->reparador?->estrellas_texto }}</span>
                            <span class="text-xs text-gray-500">({{ $presupuesto->reparador->total_resenas }} reseñas)</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">{{ $presupuesto->comentario }}. Plazo: {{ $presupuesto->plazo_dias }} día. Garantía {{ $presupuesto->garantia_meses }} meses.</p>
                        <div class="flex items-center gap-2 mt-2 text-xs text-gray-500">
                            <span class="bg-gray-100 px-2 py-0.5 rounded-full">⏱ {{ $presupuesto->plazo_dias }} día/s</span>
                            <span class="bg-gray-100 px-2 py-0.5 rounded-full">🛡 Garantía {{ $presupuesto->garantia_meses }} meses</span>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-2 mt-3">
                            @if($presupuesto->estado<>'aceptado')
                                <button onclick="abrirModal('{{ $presupuesto->reparador->apellido . ', ' . $presupuesto->reparador->nombre }}', '{{ $presupuesto->monto }}')" class="flex-1  {{ $loop->first ? 'bg-green-600' : 'bg-client bg-client:hover' }}  text-white py-2 rounded-lg text-sm font-medium hover:bg-green-700">Aceptar presupuesto</button>
                            @else
                                <button wire:click="$dispatch('abrir-modal-crear-cita', { presupuestoId: {{ $presupuesto->id }} })" class="bg-teal-600 text-white px-4 py-2 rounded-lg">
                                    Agendar Cita
                                </button>
                            @endif
                            <button wire:click="Mostrar_modal_ver_detalle({{ $presupuesto->id }})" class="flex-1 text-center border border-gray-300 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-50">Ver Detalle</button>
                            {{-- <a href="{{ route('cliente-detalle-presupuesto') }}" class="flex-1 text-center border border-gray-300 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-50">Ver detalle</a> --}}
                            <button wire:click="Mostrar_modal_ver_perfil()" class="flex-1  {{ $loop->first ? 'bg-green-600' : 'bg-client bg-client:hover' }}  bg-yellow-100 flex-1 text-center border border-gray-300 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-50">Ver Perfil Reparador</button>
                        </div>
                    </div>
                    </div>
                </div>                
            @endforeach
        @endif

        @livewire('reparaya.gestion-citas-component', ['rol' => 'cliente'])

    </main>

{{-- Modal Ver Detalle --}}
<div id="modal-ver-perfil" class="{{ $modal_ver_detalle ? 'fixed inset-0 bg-black/50 flex items-center justify-center z-50' : 'hidden' }}">
    <div class="bg-white w-4/5 max-w-4xl max-h-[90vh] flex flex-col rounded-2xl p-5 shadow-xl">
        <div class="flex justify-between items-center pb-3 border-b border-gray-100 shrink-0">
            <h3 class="font-bold text-lg">Confirmar presupuesto</h3>
            <button wire:click="Mostrar_modal_ver_detalle({{$presupuesto->id}})" class="text-gray-400 text-xl">✕</button>
        </div>
        <main class="overflow-y-auto flex-1 pr-2 mt-4 space-y-4 pb-4">

            @if($presupuestos)
                <!-- Encabezado -->
                <div class="bg-white rounded-xl shadow-sm p-2">
                    <div class="flex items-start gap-3">
                        <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-700 font-bold text-lg shrink-0">{{ $presupuesto->reparador->iniciales}}</div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <div class="mr-4">
                                    <h2 class="font-semibold text-gray-800">{{ $presupuesto->reparador->apellido . ', ' . $presupuesto->reparador->nombre }}</h2>
                                    <p class="text-sm text-gray-500">
                                        @foreach($presupuesto->reparador->especialidades as $especialidad)
                                            <label for="">{{ $especialidad->nombre}}</label>
                                        @endforeach
                                        {{ $presupuesto->reparador->domicilio }}
                                    </p>
                                </div>
                                <p class="text-xl font-bold text-red-600 pr-2">$ {{ $montototal }}</p>
                            </div>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="text-yellow-500">{{ $presupuesto->reparador?->estrellas_texto }}</span>
                                <span class="text-xs text-gray-500">({{ $presupuesto->reparador->total_resenas }} reseñas)</span>
                            </div>
                        </div>
                    </div>
                </div>
        
                <!-- Trabajo asociado -->
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <h3 class="font-semibold text-gray-700 mb-2">Solicitud asociada</h3>
                    <p class="text-sm font-medium text-gray-800">{{ $presupuesto->solicitud->descripcion}}</p>
                    <p class="text-sm font-medium text-gray-800">{{ $solicitud->direccion }} - {{ $solicitud->localidad }} - {{ date('d/m/Y', strtotime($solicitud->created_at))}}</p>
                    {{-- <p class="text-xs text-gray-500">Plomería · Belgrano, CABA · 15/10/2026</p> --}}
                    <a href="cliente-detalle-solicitud.html" class="text-sm text-red-600 font-medium mt-2 inline-block">Ver solicitud →</a>
                </div>
        
                <!-- Desglose -->
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <h3 class="font-semibold text-gray-700 mb-3">Desglose del presupuesto</h3>
                    <div class="space-y-2 text-sm">

                        @if($items)
                            @foreach ($items as $item)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ $item->concepto}}</span>
                                    <span class="text-gray-800 font-medium">${{ $item->monto}}</span>
                                </div>
                            @endforeach
                        @endif
                        <div class="flex justify-between border-t border-gray-200 pt-2 mt-2">
                            <span class="font-semibold text-gray-800">Total</span>
                            <span class="font-bold text-green-600 text-base">{{ $montototal }}</span>
                        </div>
                    </div>
                </div>
        
                <!-- Condiciones -->
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <h3 class="font-semibold text-red-700 mb-2">Condiciones</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>⏱ Plazo estimado: <strong>{{ $presupuesto->plazo_dias }} día/s</strong></li>
                        <li>🛡 Garantía: <strong>{{ $presupuesto->garantia_meses }} meses</strong></li>
                        <li>💳 Forma de pago: efectivo o transferencia</li>
                        <li>📅 Disponibilidad: a partir del 18/10/2026</li>
                    </ul>
                </div>
        
                <!-- Notas del reparador -->
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <h3 class="font-semibold text-gray-700 mb-2">Notas del reparador</h3>
                    <p class="text-sm text-gray-600">{{ $presupuesto->comentario }}</p>
                </div>
        
                <!-- Acciones -->
                <div class="flex flex-col sm:flex-row gap-2">
                    {{-- <a href="{{ route('reparador-perfil') }}" class="bg-yellow-100 flex-1 text-center border border-gray-300 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-50">Ver Perfil</a> --}}
                    <button wire:click="Mostrar_modal_ver_detalle({{$presupuesto->id}})" class="bg-yellow-100 flex-1 text-center border border-gray-300 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-50">Cerrar</button>
                    <button onclick="abrirModal('{{ $presupuesto->reparador->apellido . ', ' . $presupuesto->reparador->nombre }}', '{{ $presupuesto->monto }}')" class="flex-1 bg-green-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-green-700">Aceptar presupuesto</button>
                    {{-- <button onclick="document.getElementById('modal-aceptar').classList.remove('hidden')" class="flex-1 bg-green-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-green-700">Aceptar presupuesto</button> --}}
                </div>
            @endif
        </main>
    </div>
    </div>        

    {{-- Modal Presupuestos --}}
    <div id="modal-ver-perfil" class="{{ $modal_ver_perfil ? 'fixed inset-0 bg-black/50 flex items-center justify-center z-50' : 'hidden' }}">
        <div class="bg-white max-h-[80vh] overflow-y-auto mx-auto rounded-2xl p-5 space-y-4">
                
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg">Ver Perfil del Reparador</h3>
                <button wire:click="$set('modal_ver_perfil', false)" class="text-gray-400 text-xl">✕</button>
            </div>

            @if($presupuestos)

                <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                    <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-700 font-bold text-2xl mx-auto">{{ $presupuesto->reparador->iniciales}}</div>
                    <h2 class="font-bold text-lg mt-3 text-gray-800">{{ $presupuesto->reparador->apellido . ', ' . $presupuesto->reparador->nombre }}</h2>

                    <p class="text-sm text-gray-500">
                        @foreach($presupuesto->reparador->especialidades as $especialidad)
                            <label for="">{{ $especialidad->nombre}}</label>
                        @endforeach
                        {{ $presupuesto->reparador->domicilio }}
                    </p>
                    <div class="flex items-center justify-center gap-1 mt-1">
                        <span class="text-yellow-500">{{ $presupuesto->reparador?->estrellas_texto }}</span>
                        <span class="text-xs text-gray-500">({{ $presupuesto->reparador->total_resenas }} reseñas)</span>
                    </div>
                    <div class="flex justify-center gap-2 mt-3 text-xs">
                        {!! $presupuesto->reparador->verificado ? '<span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full font-medium">✓ Verificado</span>' : '<span class="bg-emerald-100 text-red-300 px-2 py-1 rounded-full font-medium">x No Verificado</span>' !!}
                        <span class="bg-blue-100 bg-client px-2 py-1 rounded-full font-medium">{{ $presupuesto->reparador->experiencia_anios }} años exp.</span>
                    </div>
                </div>

                <!-- Métricas -->
                @php
                    $promedios = array_filter($presupuesto->reparador->calificacionUltimosMeses()['promedios']);
                    $totales = count(array_filter($presupuesto->reparador->calificacionUltimosMeses()['totales']));


                    $promedioGeneral = count($promedios) > 0 ? array_sum($promedios) / count($promedios) : 0;
                    $porcentaje = round(($promedioGeneral / 5) * 100);                    
                @endphp
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-white rounded-xl p-3 text-center shadow-sm">
                        @php
                            if($totales <= 0) { echo '<span class="bg-emerald-100 text-blue-400 px-2 py-1 rounded-full font-medium"> Sin Datos aún</span>'; } else { echo '<span class="bg-emerald-100 text-green-300 px-2 py-1 rounded-full font-medium">'.$totales.' </span>'; }
                        @endphp    
                        <p class="text-xs text-gray-500">Trabajos</p>
                    </div>
                    <div class="bg-white rounded-xl p-3 text-center shadow-sm">
                        @php
                            if($porcentaje <= 0) { echo '<span class="bg-emerald-100 text-blue-400 px-2 py-1 rounded-full font-medium"> Sin Datos aún</span>'; } else { echo '<span class="bg-emerald-100 text-green-300 px-2 py-1 rounded-full font-medium">'.$porcentaje.' %</span>'; }
                        @endphp
                        <p class="text-xs text-gray-500">Recomendación</p>
                    </div>
                    <div class="bg-white rounded-xl p-3 text-center shadow-sm">
                        <p class="text-2xl font-bold text-emerald-600">{{ $presupuesto->reparador->getTiempoRespuestaFormateadoAttribute() }}</p>
                        <p class="text-xs text-gray-500">Resp. prom.</p>
                    </div>
                </div>

                <!-- Sobre mí -->
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <h3 class="font-semibold text-gray-700 mb-2">Sobre mí</h3>
                    <p class="text-sm text-gray-600">{{ $presupuesto->reparador->sobre_mi }}</p>
                </div>

                <!-- Especialidades -->
                <div class="bg-white rounded-xl shadow-sm p-4">
                    <h3 class="font-semibold text-gray-700 mb-2">Especialidades</h3>
                    <div class="flex flex-wrap gap-2">
                        
                        @foreach($presupuesto->reparador->especialidades as $especialidad)
                            <span class="bg-gray-100 text-gray-700 text-md px-2 py-1 rounded-full">{{ $especialidad->nombre}}</span>
                            {{-- <label for="">{{ $especialidad->nombre}}</label> --}}
                        @endforeach
                        
                    </div>
                </div>

                <!-- Reseñas -->
                <div class="bg-white rounded-xl shadow-sm p-4 space-y-3">
                    <h3 class="font-semibold text-gray-700">Últimas reseñas</h3>
                    @foreach ($presupuesto->reparador->resenas as $resena)
                        <div class="border-b border-gray-100 pb-3">
                            <div class="flex justify-between items-start">
                                <p class="text-sm font-medium text-gray-800">{{ $resena->cliente->datos_cliente->nombre }}</p>
                                <span class="text-yellow-500 text-2xl">{{ $resena->getEstrellasAttribute() }}</span>
                            </div>
                            <p class="text-xs text-gray-500">{{ ucfirst($resena->getTiempoRelativoAttribute()) }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $resena->comentario }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- CTA -->
                <div class="flex flex-col sm:flex-row gap-2 mt-3">
                    <button  wire:click="$set('modal_ver_perfil', false)" class="bg-yellow-100 flex-1 text-center border border-gray-300 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-50">Cerrar</button>
                </div>
                {{-- <a wire:click="Mostrar_modal_ver_perfil()"  class="block w-full bg-client text-white text-center py-3 rounded-xl font-medium bg-client:hover transition"> 
                    Volver a presupuestos
                </a>--}}
            @endif
        </div>
    </div>

    <!-- Modal confirmar aceptación -->
    <div id="modal-aceptar" class="hidden fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center p-0 sm:p-4 z-50">
        <div class="bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg">Confirmar presupuesto</h3>
                <button onclick="cerrarModal()" class="text-gray-400 text-xl">✕</button>
            </div>
            <p class="text-sm text-gray-600">Vas a aceptar el presupuesto de <strong id="modal-nombre">-</strong> por un monto de $ <strong id="modal-monto" class="text-green-600">-</strong>.</p>
            <p class="text-xs text-gray-500">Al aceptar, se notificará al reparador y se habilitará el chat para coordinar.</p>
            <div class="flex flex-col sm:flex-row gap-2 pt-2">
                <button onclick="cerrarModal()" class="flex-1 border border-gray-300 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-50">Cancelar</button>
                <a wire:click="AceptarPresupuesto()" onclick="cerrarModal()" class="text-center flex-1 bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700">Aceptar</a>
            </div>
        </div>
    </div>

     <!-- Modal Solicitud prublicada correctamente -->
     
    <div id="modal_solicitud_agregada" class="{{ $modal_solicitud_agregada ? 'fixed inset-0 bg-black/50 flex items-center justify-center z-50' : 'hidden' }}">
    {{-- <div id="modal-aceptar" class="hidden fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center p-0 sm:p-4 z-50"> --}}
        <div class="bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg">Solicitud Publicada Correctamente</h3>
                <button onclick="cerrarModal()" class="text-gray-400 text-xl">✕</button>
                <button wire:click="$set('modal_solicitud_agregada', false)" class="text-gray-400 text-xl">✕</button>
            </div>
            {{-- <p class="text-sm text-gray-600">Vas a aceptar el presupuesto de <strong id="modal-nombre">-</strong> por <strong id="modal-monto" class="text-green-600">-</strong>.</p> --}}
            <p class="text-xs text-gray-500">La Solicitud se publicó correctamente.</p>
            <div class="flex flex-col sm:flex-row gap-2 pt-2">
                <button wire:click="$set('modal_solicitud_agregada', false)" class="flex-1 border border-gray-300 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-50">Cerrar</button>
                {{-- <a href="{{ route('cliente-dashboard') }}" class="text-center flex-1 bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700">Cerrar</a> --}}
            </div>
        </div>
    </div>



    <script>
        function abrirModal(nombre, monto) {
            document.getElementById('modal-nombre').textContent = nombre;
            document.getElementById('modal-monto').textContent = monto;
            document.getElementById('modal-aceptar').classList.remove('hidden');
        }
        function cerrarModal() {
            document.getElementById('modal-aceptar').classList.add('hidden');
        }

    </script>
</div>