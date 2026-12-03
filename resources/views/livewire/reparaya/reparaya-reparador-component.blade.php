<div>
<head>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>       

        /* Contenedor principal de la tarjeta */
        .confetti-card {
            position: relative;
            /* width: 340px; */
            padding: 40px 25px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            text-align: center;
            overflow: hidden; /* Evita que el confeti se salga de la tarjeta */
        }

        /* Capa del confeti en el fondo */
        .confetti-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none; /* Permite hacer clic a través del confeti */
            z-index: 1;
        }

        /* Contenido de la tarjeta por encima del confeti */
        .card-content {
            position: relative;
            z-index: 2;
        }

        .icon {
            font-size: 50px;
            margin-bottom: 15px;
            display: inline-block;
        }

        h2 {
            color: #222;
            font-size: 24px;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            font-size: 15px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, #ff5e62, #ff9966);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 94, 98, 0.4);
        }

        /* Estilo y animación de cada pieza de confeti */
        .confetti {
            position: absolute;
            top: -20px;
            width: 10px;
            height: 10px;
            opacity: 0.85;
            animation: fall linear infinite;
        }

        @keyframes fall {
            0% {
            transform: translateY(-20px) rotate(0deg);
            opacity: 1;
            }
            100% {
            transform: translateY(420px) rotate(720deg);
            opacity: 0;
            }
        }
    </style>
    
</head>
    <main class="p-4 max-w-3xl mx-auto space-y-4">
        <!-- Filtros -->
        <div class="bg-white rounded-xl p-3 shadow-sm flex gap-2 overflow-x-auto">
            <button class="px-3 py-1 bg-emerald-600 text-white rounded-full text-sm whitespace-nowrap">Todas</button>
            <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm whitespace-nowrap">Plomería</button>
            <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm whitespace-nowrap">Electricidad</button>
            <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm whitespace-nowrap">Pintura</button>
            <a href="{{route('reparador-calendario')}}" class="px-3 py-1 bg-orange-400 text-gray-700 rounded-full text-sm whitespace-nowrap">Calendario</a>
            <a href="{{route('reparador-dashboard')}}" class="px-3 py-1 bg-red-400 text-gray-700 rounded-full text-sm whitespace-nowrap">Dashboard</a>
        </div>

        <!-- Solicitudes disponibles -->
        <h2 class="font-semibold text-gray-700">Solicitudes disponibles</h2>

    @foreach($solicitudes as $solicitud)
    <div wire:key="solicitud-{{ $solicitud->id }}" class="bg-white rounded-xl p-4 shadow-sm {{ $solicitud->estado_del_presupuesto?->estado == 'aceptado' ? ' confetti-card' : '' }}">
        <div class="flex justify-between items-start">
            @if($solicitud->estado_del_presupuesto?->estado == 'aceptado')
                <div class="confetti-container" id="confetti-container"></div>
            @endif
            <div>
                <h3 class="font-semibold text-gray-800">{{ $solicitud->titulo }}</h3>
                <p class="text-sm text-gray-500">
                    {{ ucfirst($solicitud->especialidad->nombrecategoria) }} · {{ $solicitud->localidad }} · {{ $solicitud->direccion }}
                </p>
                <span class="text-xs px-2 py-1 rounded-full font-medium bg-green-100 text-green-700">{{ ucfirst($solicitud->estado) }}</span>
                
                @php
                    $estadoPresupuesto = $solicitud->estado_del_presupuesto?->estado;
                    $claseBadge = match($estadoPresupuesto) {
                        'aceptado', 'enviado' => 'bg-green-100 text-green-700',
                        'creado' => 'bg-yellow-100 text-yellow-700',
                        'rechazado' => 'bg-red-100 text-red-700',
                        default => 'bg-gray-100 text-gray-600',
                    };
                @endphp
    
                <span class="text-xs text-center px-2 py-1 rounded-full font-medium {{ $claseBadge }}">
                    Estado del Presupuesto: {{ $estadoPresupuesto ?? 'Sin presupuesto' }}
                </span>
            </div>
                <span class="text-xs text-center px-2 py-1 rounded-full font-medium
                    {{ $solicitud->urgencia=='normal' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}
                    {{ $solicitud->urgencia=='urgente' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}
                    {{ $solicitud->urgencia=='muy urgente' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">
                    Prioridad <br>{{ $solicitud->urgencia }}
                </span>
                



                

                {{-- <div class="confetti-card">
                    <!-- Contenedor donde se generará el confeti -->
                    <div class="confetti-container" id="confetti-container"></div>
                
                    <!-- Contenido principal -->
                    <div class="card-content">
                      <div class="icon">🎉</div>
                      <h2>¡Felicidades!</h2>
                      <p>Has desbloqueado un nuevo logro. ¡Disfruta de tu recompensa especial!</p>
                      <button class="btn" onclick="lanzarMasConfeti()">¡Celebrar!</button>
                    </div>
                  </div> --}}
                
                 











            </div>
            <p class="text-sm text-gray-600 mt-2">{{ $solicitud->descripcion }}</p>
            {{-- <p class="text-sm text-gray-600 mt-2">Estado del Presupuesto:{{ $solicitud->estado_del_presupuesto?->estado ?? ' Sin presupuesto' }}</p> --}}
            <div class="flex flex-col sm:flex-row gap-2 mt-3">
                <button wire:click="MostrarModalEnviarPresupuesto({{ $solicitud->id }})" onclick="document.getElementById('modal-presupuesto').classList.remove('hidden'); setTimeout(inicializarMapa, 100)" class="flex-1 bg-emerald-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-emerald-700">
                    Enviar presupuesto
                </button>
                <button onclick="document.getElementById('modal-detalle').classList.remove('hidden');" class="flex-1 border border-gray-300 text-gray-700 py-2 rounded-lg text-sm font-medium hover:bg-gray-50" wire:click="cargaritems({{ $solicitud->id }})" >
                    Ver detalle
                </button>
            </div>
        </div>
    @endforeach
</main>

    <!-- Modal presupuesto -->
    <div id="modal-presupuesto" class="{{ $mostrarEnviarPresupuesto ? 'fixed inset-0 bg-black/50 flex items-center justify-center z-50' : 'hidden' }}">
        <div class="bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl p-5 space-y-4">
            @if (session()->has('message'))
                    <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3"
                        role="alert">
                        <div class="flex">
                            <div>
                                <p class="text-xm bg-lightgreen">{{ session('message') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg">Enviar presupuesto</h3>
                
                <button wire:click="MostrarModalEnviarPresupuesto({{ $solicitud->id }})"  class="text-gray-400 text-xl">✕</button>
                {{-- <button onclick="document.getElementById('modal-presupuesto').classList.add('hidden')" class="text-gray-400 text-xl">✕</button> --}}
            </div>
            <!-- Mapa de ubicación del cliente -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ubicación aproximada del cliente</label>
                <div id="mapa-cliente" class="w-full h-48 rounded-lg border border-gray-300"></div>
                <p class="text-xs text-gray-400 mt-1">El círculo representa el área del domicilio (radio aprox. 500m)</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Monto *</label>
                <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none" placeholder="$ 0" wire:model="montototal" disabled>
                @error('montototal') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Plazo estimado</label>
                <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none" wire:model="plazo_dias">
                    <option value="0">Seleccione una opción</option>
                    <option value="1">1 día</option>
                    <option value="3">2-3 días</option>
                    <option value="7">1 semana</option>
                    <option value="15">Más de 1 semana</option>
                </select>
                @error('plazo_dias') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Garantía en meses</label>
                <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none" wire:model="garantia_meses">
                    <option value="0">Seleccione una opción</option>
                    <option value="1">1 mes</option>
                    <option value="2">2 meses</option>
                    <option value="3">3 meses</option>
                    <option value="4">6 meses</option>
                    <option value="12">12 meses</option>
                </select>
                @error('garantia_meses') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Comentario</label>
                <textarea rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none" placeholder="Detalles del presupuesto..." wire:model="comentario"></textarea>
                @error('comentario') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <button class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700" wire:click="preguntar_cambiar_estado_presupuesto()" x-data
            :disabled="!$wire.modificable"  >Enviar presupuesto</button>
        </div>
    </div>

    <!-- Modal detalle -->
    <div id="modal-detalle" class="{{ $mostrarDetalle ? 'fixed inset-0 bg-black/50 flex items-center justify-center z-50' : 'hidden' }}">
        <div class="bg-white w-full sm:max-w-xl rounded-t-2xl sm:rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg">Detalles</h3>
                <span class="text-md px-2 py-1 rounded-full font-large bg-green-100 text-green-700">Presupuesto: {{ $estado_presupuesto }}</span>
                <button wire:click="$set('mostrarDetalle', false)" class="text-gray-400 text-xl">✕</button>
                {{-- <button onclick="document.getElementById('modal-detalle').classList.add('hidden')" class="text-gray-400 text-xl">✕</button> --}}
            </div>

            <div>
                @if(count($solicitud->fotos))
                    <div class="flex flex-wrap">
                        @foreach ($solicitud->fotos as $foto)
                            {{-- <img src="{{ asset('reparaya/'.$foto-  >path) }}" width="100px" height="100px" style="border: 2px solid gray; border-radius: 10px;" class="mx-1 p-2 my-1"> --}}
                            <img src="{{ asset('reparaya/'.$foto->path) }}" 
                            width="100px" height="100px" 
                            style="border: 2px solid gray; border-radius: 10px;" 
                            class="mx-1 p-2 my-1 cursor-pointer hover:opacity-80 transition-opacity"
                            onclick="abrirModalImagen(this.src)">
                        @endforeach
                    </div>
                @else
                    No hay fotos cargadas
                    <img src="{{ asset('images/sin_imagen.jpg')}}">

                @endif
                @if (session()->has('message'))
                    <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3"
                        role="alert">
                        <div class="flex">
                            <div>
                                <p class="text-xm bg-lightgreen">{{ session('message') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                @if (session()->has('messageerror'))
                    <div class="bg-red-100 border-t-4 border-red-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3"
                        role="alert">
                        <div class="flex">
                            <div>
                                <p class="text-xm bg-lightgreen">{{ session('messageerror') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="flex">
                    <button type="button" wire:click="crearPresupuesto({{ $solicitud->id }})"  class="col-6 h-10 mt-auto flex-1 inline-flex items-center justify-center gap-1.5 bg-blue-600 text-white py-2 px-4 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        <svg xmlns="http://w3.org" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        <span>Crear Presupuesto</span>
                    </button>
                    <div class="col-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Monto</label>
                        <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none" placeholder="$ 0" wire:model="montototal" disabled>
                    </div>
                </div>
                @if($items)
                @else
                    No hay detalles Cargados aún
                @endif

                {{-- @if($presu_solicitud_id)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 mt-3">Descripción del procedimiento</label>
                        <textarea rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none" placeholder="Detalles del presupuesto..."></textarea>
                    </div>
                @endif --}}
                <table class="mt-2">
                    <thead class="bg-blue-400 text-white">
                    <tr>
                        <th class="px-4 text-left font-semibold align-items-center">Descripción</th>
                        <th class="px-4 text-left font-semibold align-items-center">Monto</th>
                        <th class="px-4 text-left font-semibold align-items-center">
                            <div class="d-flex align-items-center" style="justify-content: space-evenly;">
                                <p>Acciones</p>
                                <button wire:click="edit(0)" class=" bg-emerald-300 hover:bg-eerald-400 text-black-900 font-bold py-1 px-1 mt-0 ml-1 rounded-md">+ Agregar
                                    {{-- <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg> --}}
                                </button>
                                {{-- <button class="bg-emerald-600 text-white p-2 rounded-lg hover:bg-emerald-700" wire:click="edit(0)">+ Agregar</button> --}}
                            </flex>
                        </th>
                    </tr>
                    </thead>
                    @if($items)
                        @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->concepto}}</td>
                            <td class="text-right">{{ $item->monto}}</td>
                            <td>
                                <div class="flex justify-center">
                                    <button wire:click="edit({{ $item->id }})" class=" bg-blue-300 hover:bg-blue-400 text-black-900 font-bold py-1 px-1 mt-1 ml-1 rounded">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </button>
                                    <button wire:click="delete({{ $item->id }})" class=" flex bg-red-300 hover:bg-red-400 text-black-900 font-bold py-1 px-1 rounded mt-1 ml-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                    {{-- <x-editar id="{{ $item->id }}"></x-editar> --}}
                                    {{-- <x-eliminar id="{{ $item->id }}"></x-eliminar> --}}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </table>
            </div>
            <button class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700" wire:click="preguntar_cambiar_estado()">Dejar Preparado el presupuesto</button>
        </div>
    </div>

    <!-- MODAL (Oculto por defecto) -->
    <div id="modalImagen" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-75 p-4" onclick="cerrarModalImagen()">
    <!-- Botón de cerrar (X) -->
    <button class="absolute top-4 right-4 text-white text-3xl font-bold hover:text-red-500 transition-colors" onclick="cerrarModalImagen()">&times;</button>
    
    <!-- Imagen en detalle -->
    <!-- stopPropagation evita que al hacer clic en la imagen se cierre el modal -->
    <img id="imagenDetalle" src="" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl object-contain" onclick="event.stopPropagation()">
    </div>

    <!-- Modal mostrarNuevoItem -->
    <div id="modal-mostrarNuevoItem" class="{{ $mostrarNuevoItem ? 'fixed inset-0 bg-black/50 flex items-center justify-center z-50' : 'hidden' }}">
        <div class="bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg">Agregar/Modificar Items</h3>
                <button onclick="document.getElementById('modal-mostrarNuevoItem').classList.add('hidden')" class="text-gray-400 text-xl">✕</button>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none" placeholder="Descripción" wire:model="concepto">
                @error('concepto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Monto</label>
                <input type="text" inputmode="decimal" wire:model="monto" x-mask:dynamic="$money($input, '.', '', 2)" placeholder="0.00" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                {{-- <input type="number" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none" placeholder="$ 0" wire:model="monto"> --}}
            </div>
            <button class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700" wire:click="save()">Guardar Item</button>
        </div>
    </div>

    <!-- Modal PreguntarCambiarEstado -->
    <div id="modal-PreguntarCambiarEstado" class="{{ $PreguntarCambiarEstado ? 'fixed inset-0 bg-black/50 flex items-center justify-center z-50' : 'hidden' }}">
        <div class="bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg">Dejar Presupuesto Preparado</h3>
                <button wire:click="$set('PreguntarCambiarEstado', false)" class="text-gray-400 text-xl">✕</button>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Está seguro de cambiar el estado de creado a preparado? Una vez realizada esta acción ya no podrá modificar los items!</label>
            </div>
            <button class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700"  wire:click="CambiarEstado('preparado')">Preparar presupuesto</button>
        </div>
    </div>

    <!-- Modal PreguntarCambiarEstadoPresupuesto -->
    <div id="modal-PreguntarCambiarEstadoPresupuesto" class="{{ $PreguntarCambiarEstadoPresupuesto ? 'fixed inset-0 bg-black/50 flex items-center justify-center z-50' : 'hidden' }}">
        <div class="bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl p-5 space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg">Enviar Presupuesto Preparado</h3>
                <button wire:click="$set('PreguntarCambiarEstadoPresupuesto', false)" class="text-gray-400 text-xl">✕</button>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Está seguro de enviar al cliente el presupuesto? Una vez realizada esta acción ya no podrá modificar el mismo!</label>
            </div>
            <button class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700"  wire:click="CambiarEstado('enviado')">Enviar presupuesto</button>
        </div>
    </div>

    <script>
        let mapCliente = null;

        function inicializarMapa() {
        if (mapCliente) return; // evitar reinicialización
        // Coordenadas de ejemplo: Belgrano, CABA
        const lat = -34.5627;
        const lng = -58.4569;

        mapCliente = L.map('mapa-cliente').setView([lat, lng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(mapCliente);

        // Círculo de área del domicilio (radio en metros)
        L.circle([lat, lng], {
            radius: 500,
            color: 'var(--repair-primary)',  // o '#008C45'
            fillColor: 'var(--repair-primary)',
            fillOpacity: 0.2,
            weight: 2
        }).addTo(mapCliente);

        // Marcador central
        L.marker([lat, lng]).addTo(mapCliente);
            }

        // Llamar al abrir el modal
        // Modificar el botón que abre el modal para que ejecute inicializarMapa()

        function abrirModalImagen(src) {
        const modal = document.getElementById('modalImagen');
        const imagen = document.getElementById('imagenDetalle');
        
        // Asignamos la ruta de la imagen clickeada
        imagen.src = src;
        
        // Mostramos el modal (quitando 'hidden' y añadiendo 'flex')
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Opcional: Evitar que el fondo haga scroll al abrir el modal
        document.body.style.overflow = 'hidden';
    }

    function cerrarModalImagen() {
        const modal = document.getElementById('modalImagen');
        
        // Ocultamos el modal
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        
        // Restauramos el scroll
        document.body.style.overflow = 'auto';
    }

    // Opcional: Cerrar el modal con la tecla Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            cerrarModalImagen();
        }
    });


    const container = document.getElementById('confetti-container');
    const colors = ['#ff5e62', '#ff9966', '#f9d423', '#4facfe', '#00f2fe', '#a18cd1', '#43e97b'];

    function crearConfeti(cantidad) {
        for (let i = 0; i < cantidad; i++) {
        const confetti = document.createElement('div');
        confetti.classList.add('confetti');

        // Posición horizontal aleatoria
        confetti.style.left = Math.random() * 100 + '%';
        
        // Color aleatorio
        confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        
        // Tamaño y forma aleatoria (cuadrados, rectángulos o círculos)
        const size = Math.random() * 8 + 6 + 'px';
        confetti.style.width = size;
        confetti.style.height = Math.random() > 0.5 ? size : (parseFloat(size) * 0.6) + 'px';
        if (Math.random() > 0.7) confetti.style.borderRadius = '50%';

        // Duración y retraso aleatorio para que caigan de forma natural
        confetti.style.animationDuration = (Math.random() * 2 + 2.5) + 's';
        confetti.style.animationDelay = (Math.random() * 3) + 's';

        container.appendChild(confetti);
        }
    }

    // Función extra al hacer clic en el botón
    function lanzarMasConfeti() {
        container.innerHTML = ''; // Reinicia el confeti
        crearConfeti(45);
    }

    // Iniciar con 35 piezas de confeti
    crearConfeti(35);

    </script>

</div>
