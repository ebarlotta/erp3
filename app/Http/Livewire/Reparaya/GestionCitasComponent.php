<?php

namespace App\Http\Livewire\Reparaya;

use Livewire\Component;

use App\Models\Reparaya\Cita;
use App\Models\Reparaya\Presupuesto;
use Illuminate\Support\Facades\Auth;

use Livewire\Attributes\On;

class GestionCitasComponent extends Component{

    public $rol = 'cliente'; // Valor por defecto opcional

    public function mount($rol = 'cliente')
    {
        $this->rol = $rol;
    }

    protected $listeners = ['abrir-modal-crear-cita' => 'abrirModalCrear'];
    
    // Propiedades para la vista y filtros
    public $filtroEstado = '';

    public $mensajeError = null;

    // Propiedades para los modales
    public $modalCrearAbierto = false;
    public $modalCancelarAbierto = false;

    public $modalAceptarCita=false; 
    public $modalAceptarAbierto=false;

    // Propiedades para el formulario de creación
    public $presupuesto_id;
    public $fecha_hora;
    public $duracion_min = 60;
    
    // Propiedad para la cita seleccionada (para cancelar)
    public $citaSeleccionadaId;
    
    public function render() {
        // Determinar el rol (puedes adaptarlo a cómo manejes roles)
        // $esReparador = $user->hasRole('reparador');
        // $esCliente   = $user->hasRole('cliente');

        if ($this->rol === 'reparador') {
            // Lógica para el reparador...
            $user = Auth::user();
            $citas = Cita::query()
            ->with(['solicitud', 'cliente', 'reparador'])
            ->where('reparador_id', 5)
            ->when($this->filtroEstado, fn($q) => $q->where('estado', $this->filtroEstado))
            ->orderBy('fecha_hora', 'asc')
            ->get();
            $esReparador = true;
            $esCliente = false;
        } else {
            // Lógica para el cliente...
            $user = Auth::user();
            $citas = Cita::query()
            ->with(['solicitud', 'cliente', 'reparador'])
            ->where('cliente_id', $user->id)
            ->when($this->filtroEstado, fn($q) => $q->where('estado', $this->filtroEstado))
            ->orderBy('fecha_hora', 'asc')
            ->get();
            $esReparador = false;
            $esCliente = true;
        }

        

        // Consultar las citas según el rol
        // $citas = Cita::query()
        //     ->with(['solicitud', 'cliente', 'reparador'])
        //     ->when($esReparador, fn($q) => $q->where('reparador_id', $user->reparador->id))
        //     ->when($esCliente, fn($q) => $q->where('cliente_id', $user->id))
        //     ->when($this->filtroEstado, fn($q) => $q->where('estado', $this->filtroEstado))
        //     ->orderBy('fecha_hora', 'asc')
        //     ->get();
// dd($user);
        // $citas = Cita::query()
        //     ->with(['solicitud', 'cliente', 'reparador'])
        //     ->where('cliente_id', $user->id)
        //     ->when($this->filtroEstado, fn($q) => $q->where('estado', $this->filtroEstado))
        //     ->orderBy('fecha_hora', 'asc')
        //     ->get();

        return view('livewire.reparaya.gestion-citas-component', [
            'citas' => $citas,
            'esReparador' => $esReparador,
            'esCliente' => $esCliente,
        ]);
    }

    // Reglas de validación dinámicas para el modal de creación
    protected function rules()
    {
        return [
            'presupuesto_id' => 'required|exists:repa_presupuestos,id',
            'fecha_hora'     => 'required|date|after:now',
            'duracion_min'   => 'required|integer|min:15|max:480',
        ];
    }

    /**
     * Abre el modal para crear una cita.
     * Se le pasa el ID del presupuesto desde la vista.
     */
    #[On('abrir-modal-crear-cita')]
    public function abrirModalCrear($presupuestoId)
    {

        $this->mensajeError = null; // Limpia errores anteriores

        //$this->resetValidation();
        $this->presupuesto_id = $presupuestoId;
        
        // Validación de seguridad: el presupuesto debe existir y pertenecer al cliente
        $presupuesto = Presupuesto::findOrFail($presupuestoId);
        //$this->authorize('crearCita', $presupuesto); // Usa tus Policies

        // Verificar que no tenga cita previa
        if ($presupuesto->cita()->exists()) {
            $this->mensajeError = 'Este presupuesto ya tiene una cita agendada.';
            return;
            $this->addError('presupuesto_id', 'Este presupuesto ya tiene una cita agendada.');
            return;
        }

        $this->modalCrearAbierto = true;
    }

    /**
     * Guarda la nueva cita desde el modal.
     */
    public function guardarCita()
    {
        $this->validate();

        $presupuesto = Presupuesto::findOrFail($this->presupuesto_id);

        // Crear la cita
        $cita = Cita::create([
            'solicitud_id'   => $presupuesto->solicitud_id,
            'presupuesto_id' => $presupuesto->id,
            'cliente_id'     => $presupuesto->solicitud->cliente_id,
            'reparador_id'   => $presupuesto->reparador_id,
            'fecha_hora'     => $this->fecha_hora,
            'duracion_min'   => $this->duracion_min,
            'estado'         => 'confirmada',
        ]);

        // Actualizar estado de la solicitud
        $presupuesto->solicitud->update(['estado' => 'propuesta']);

        // Cerrar modal y limpiar
        $this->cerrarModalCrear();
        
        // Emitir alerta
        $this->dispatch('alerta', ['mensaje' => 'Cita confirmada con éxito', 'tipo' => 'success']);
    }

    public function cerrarModalCrear()
    {
        $this->modalCrearAbierto = false;
        $this->reset(['presupuesto_id', 'fecha_hora', 'duracion_min']);
        $this->resetValidation();
    }

    /**
     * Cancela la cita seleccionada.
     */
    public function cancelarCita()
    {
        $cita = Cita::findOrFail($this->citaSeleccionadaId);
        
        //$this->authorize('cancelar', $cita); // Usa tus Policies

        $cita->update(['estado' => 'cancelada']);
        // $cita->solicitud->update(['estado' => 'adjudicada']);

        $this->cerrarModalCancelar();
        
        $this->dispatch('alerta', ['mensaje' => 'Cita cancelada correctamente', 'tipo' => 'success']);
    }

    public function aceptarCita()
    {
        $cita = Cita::findOrFail($this->citaSeleccionadaId);
        
        //$this->authorize('cancelar', $cita); // Usa tus Policies

        $cita->update(['estado' => 'confirmada']);
        // $cita->solicitud->update(['estado' => 'adjudicada']);

        $this->cerrarModalAceptar();
        
        $this->dispatch('alerta', ['mensaje' => 'Cita aceptada correctamente', 'tipo' => 'success']);
    }

     /**
     * Prepara el modal para cancelar una cita.
     */
    public function abrirModalCancelar($citaId) { $this->citaSeleccionadaId = $citaId; $this->modalCancelarAbierto = true; }
    public function abrirModalAceptar ($citaId) { $this->citaSeleccionadaId = $citaId; $this->modalAceptarCita = true; }
    
    public function cerrarModalCancelar() { $this->modalCancelarAbierto = false; $this->reset(['citaSeleccionadaId']); }
    public function cerrarModalAceptar() { $this->modalAceptarCita = false; $this->reset(['citaSeleccionadaId']); }

}