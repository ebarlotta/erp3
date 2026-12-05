<div>
    <!-- Título y Filtros -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Gestión de Citas</h2>
            <p class="text-sm text-gray-500">
                {{ $esReparador ? 'Administra tus citas agendadas con clientes.' : 'Revisa y gestiona tus citas de servicio.' }}
            </p>
        </div>
        
        <div class="flex gap-2">
            <select wire:model.live="filtroEstado" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-500">
                <option value="">Todas las citas</option>
                <option value="confirmada">Confirmadas</option>
                <option value="cancelada">Canceladas</option>
                <option value="finalizada">Finalizadas</option>
            </select>
        </div>
    </div>

    <!-- Tabla / Lista de Citas -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        @if($citas->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500">No hay citas que coincidan con el filtro.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Fecha y Hora</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Solicitud</th>
                            {{-- <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">
                                {{ $esReparador ? 'Cliente' : 'Reparador' }}
                            </th> --}}
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($citas as $cita)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($cita->fecha_hora)->format('d/m/Y') }}</p>
                                    <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($cita->fecha_hora)->format('H:i') }} hs ({{ $cita->duracion_min }} min)</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-800">{{ $cita->solicitud->titulo }}</p>
                                    <p class="text-xs text-gray-500">{{ Str::limit($cita->solicitud->descripcion, 40) }}</p>
                                </td>
                                {{-- <td class="px-6 py-4">
                                    @if($esReparador)
                                        <p class="text-sm text-gray-800">{{ $cita->cliente->name }}</p>
                                    @else
                                        <p class="text-sm text-gray-800">{{ $cita->reparador->nombre_completo }}</p>
                                    @endif
                                </td> --}}
                                <td class="px-6 py-4">
                                    <span class="text-xs px-2 py-1 rounded-full font-medium
                                        {{ $cita->estado === 'confirmada' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $cita->estado === 'propuesta' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $cita->estado === 'cancelada' ? 'bg-red-100 text-red-700' : '' }}
                                        {{ $cita->estado === 'finalizada' ? 'bg-blue-100 text-blue-700' : '' }}">
                                        {{ ucfirst($cita->estado) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        @if($esCliente && $cita->estado === 'confirmada')
                                            <!-- El cliente puede cancelar -->
                                            <button wire:click="abrirModalCancelar({{ $cita->id }})" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                Cancelar
                                            </button>
                                        @endif
                                        @if($esReparador)
                                            <!-- El reparador puede ver detalles o marcar finalizada (extensible) -->
                                            {{-- <a href="#" class="text-teal-600 hover:text-teal-800 text-sm font-medium">Detalles</a> --}}
                                            <span class="text-xs px-2 py-1 rounded-full font-medium bg-green-100 text-green-700">
                                                <button wire:click="abrirModalAceptar({{ $cita->id }})" class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                                                    Aceptar
                                                </button>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        @if($mensajeError)
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm flex justify-between items-center">
                    <span>{{ $mensajeError }}</span>
                <button wire:click="$set('mensajeError', null)" type="button" class="font-bold">✕</button>
            </div>
        @endif
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- ========================================== -->
    <!-- MODAL PARA CREAR CITA (Generalmente llamado desde la vista de Presupuestos) -->
    <!-- ========================================== -->
    @if($modalCrearAbierto)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Agendar Cita</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Fecha y Hora *</label>
                        <input type="datetime-local" wire:model="fecha_hora" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500">
                        @error('fecha_hora') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Duración Estimada</label>
                        <select wire:model="duracion_min" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500">
                            <option value="30">30 minutos</option>
                            <option value="60">1 hora</option>
                            <option value="120">2 horas</option>
                        </select>
                        @error('duracion_min') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button wire:click="cerrarModalCrear" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancelar</button>
                    <button wire:click="guardarCita" wire:loading.attr="disabled" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">
                        <span wire:loading.remove wire:target="guardarCita">Confirmar Cita</span>
                        <span wire:loading wire:target="guardarCita">Guardando...</span>
                    </button>
                </div>
                
            </div>
        </div>
    @endif

    <!-- ========================================== -->
    <!-- MODAL PARA CANCELAR CITA -->
    <!-- ========================================== -->
    @if($modalCancelarAbierto)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl shadow-lg w-full max-w-sm p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">¿Cancelar Cita?</h3>
                <p class="text-sm text-gray-500 mb-6">Esta acción notificará al reparador y la solicitud volverá a estado "Adjudicada". No se puede deshacer.</p>
                
                <div class="flex justify-center gap-3">
                    <button wire:click="cerrarModalCancelar" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Volver</button>
                    <button wire:click="cancelarCita" wire:loading.attr="disabled" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <span wire:loading.remove wire:target="cancelarCita">Sí, cancelar</span>
                        <span wire:loading wire:target="cancelarCita">Cancelando...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- ========================================== -->
    <!-- MODAL PARA ACEPTAR LA CITA -->
    <!-- ========================================== -->
    @if($modalAceptarCita)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl shadow-lg w-full max-w-sm p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 15l2 2 4-4" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Aceptar la Cita?</h3>
                <p class="text-sm text-gray-500 mb-6">Esta acción notificará al cliente y la solicitud cambiará al estado "Confirmada". No se puede deshacer.</p>
                
                <div class="flex justify-center gap-3">
                    <button wire:click="cerrarModalAceptar" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Volver</button>
                    <button wire:click="aceptarCita" wire:loading.attr="disabled" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <span wire:loading.remove wire:target="aceptarCita">Sí, Confirmar</span>
                        <span wire:loading wire:target="aceptarCita">Confirmando...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        // Escuchar eventos de Livewire para mostrar alertas (opcional, con SweetAlert)
        document.addEventListener('livewire:init', () => {
            Livewire.on('alerta', (data) => {
                // Si usas SweetAlert, lo llamarías aquí.
                alert(data[0].mensaje);
            });
        });
    </script>
@endpush