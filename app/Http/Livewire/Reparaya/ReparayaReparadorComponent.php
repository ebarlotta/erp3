<?php

namespace App\Http\Livewire\Reparaya;

use Livewire\Component;
use App\Models\Reparaya\Reparadores;
use App\Models\Reparaya\Solicitud;
use App\Models\Reparaya\SolicitudFoto;
use App\Models\Reparaya\PresupuestoItem;
use App\Models\Reparaya\Presupuesto;
class ReparayaReparadorComponent extends Component {
    public $solicitudes;
    public $solicitud_id;
    public $mostrarDetalle=false, $mostrarNuevoItem=false, $PreguntarCambiarEstado=false, $mostrarEnviarPresupuesto=false, $PreguntarCambiarEstadoPresupuesto=false;
    public $items, $item_id;
    public $presupuesto_id;
    public $concepto, $monto, $montototal;
    public $presupuesto;
    public $estado_presupuesto;
    public $modificable;
    public $plazo_dias, $garantia_meses, $comentario;
    public $fotos = [];

    public function dashboard() {
        $reparador = auth()->user()->reparador;
        $datos     = $reparador->datosDashboard();
        return view('reparador-dashboard', compact('reparador', 'datos'));
    }

    public function panel() {
        $reparador   = auth()->user()->reparador;
        $solicitudes = $reparador->solicitudesDisponibles()->get();
        return view('reparador-panel', compact('reparador', 'solicitudes'));
    }

    public function perfil(Reparador $reparador) {
        $reparador->load(['especialidades', 'resenas' => fn ($q) => $q->latest()->limit(3)]);
        return view('reparador-perfil', compact('reparador'));
    }

    public function render() {
        $reparador = Reparadores::where('id',5)->get();
        $this->solicitudes = Solicitud::where('estado','<>','finalizada')
            ->where('estado','<>','cancelada')
            ->orderByDesc('created_at')
            ->get();
        return view('livewire.reparaya.reparaya-reparador-component')->extends('layouts.reparaya-reparador');
    }

    public function crearPresupuesto() {
        $presupuesto = Presupuesto::firstOrCreate(
            [
                'solicitud_id' => $this->solicitud_id,
                'reparador_id' => 5, // O auth()->id()
            ], 
            [
                'solicitud_id' => $this->solicitud_id,
                'moneda_id'  => 1,
                'monto'      => 0,
                'plazo_dias' => 1,
                'estado'     => 'creado',
            ]
        );
        $this->presupuesto_id = $presupuesto->id;
    }

    public function cargaritems($solicitud_id) {
        $presupuesto = null;
        $this->mostrarDetalle = true ;
        $this->solicitud_id = $solicitud_id;
        $presupuesto = Presupuesto::where('solicitud_id', $this->solicitud_id)
            ->where('reparador_id', 5)
            ->first();
        if($presupuesto) {
            $this->presupuesto_id = $presupuesto->id;
            $this->ActualizarItems();
            $this->estado_presupuesto = $this->getEstadoPresupuesto();
            $this->modificable = $this->getModificable();
            $this->mostrarNuevoItem = false ;
            $this->fotos = SolicitudFoto::where('solicitud_id',$this->solicitud_id)->get('path');
        }
    }

    public function getModificable(): bool {    
        return in_array($this->getEstadoPresupuesto(), ['creado', 'preparado','No generado aún']);
    }

    public function getEstadoPresupuesto() {
        $this->presupuesto = Presupuesto::where('solicitud_id',$this->solicitud_id)
        ->where('reparador_id',5)
        ->first();
        if(isset($this->presupuesto['estado'])) {
            $this->estado_presupuesto = $this->presupuesto['estado'];
        } else {
            $this->estado_presupuesto = 'No generado aún';
        }
        return $this->estado_presupuesto;  
    }

    public function edit($id) {
        $this->mostrarNuevoItem = true;
        if($id) {
            $this->item_id = $id;   // Carga el id del item con el que está trabajando
            $item = PresupuestoItem::find($id);
            $this->concepto = $item->concepto;
            $this->monto = $item->monto;
        } else {    
            $this->concepto = '';
            $this->monto = '';
        }
    }

    public function delete($id) {
        if($this->getModificable()) {
            $item = PresupuestoItem::find($id);
            $item->delete();
            $this->ActualizarItems();
            $this->mostrarNuevoItem = false ;
        } else {    
            session()->flash('messageerror', 'El presupuesto no se puede modificar.');
        }
    }

    public function save() {
        $this->mostrarNuevoItem = false ;
        if($this->getEstadoPresupuesto()=='No generado aún') { $this->crearPresupuesto(); }
        if($this->getModificable()) {
            $this->validate([
                'concepto'     => 'required|string|min:0', // Usa numeric si lleva decimales (ej. 1500.50) o integer si es entero
                'monto'     => 'required|numeric|min:0',
            ]);
            $item = PresupuestoItem::updateOrCreate(
                ['id' => $this->item_id], // Si $this->item_id es null, crea uno nuevo; si tiene ID, lo actualiza
                [
                    'presupuesto_id' => $this->presupuesto_id,
                    'concepto'       => $this->concepto,
                    'monto'          => $this->monto,
                ]
            );
            // Limpia las propiedades del formulario después de guardar
            $this->ActualizarItems();
            $this->reset(['item_id', 'concepto', 'monto']);
        } else {    
            session()->flash('messageerror', 'El presupuesto no se puede modificar.');
        }
    }

    public function ActualizarItems() {
        $this->items = PresupuestoItem::where('presupuesto_id' , $this->presupuesto_id)->get();
        $this->montototal = number_format($this->items->sum('monto'),2,'.','');
        $presupuesto = Presupuesto::where('solicitud_id', $this->solicitud_id)
            ->where('reparador_id', 5)
            ->update(['monto' => $this->montototal, ]
        );
    }

    public function CambiarEstado($NuevoEstado) {
        if($this->getModificable()) {
            // dd( $this->montototal,);
            if($NuevoEstado==='preparado') {
                Presupuesto::where('solicitud_id',$this->solicitud_id)
                ->where('reparador_id',5)
                ->update([
                    'estado' => $NuevoEstado,
                ]);
            } else {
                Presupuesto::where('solicitud_id',$this->solicitud_id)
                    ->where('reparador_id',5)
                    ->update([
                        'estado' => $NuevoEstado,
                        'comentario' => $this->comentario,
                        'monto'=> $this->montototal,
                        'plazo_dias' => $this->plazo_dias,
                        'garantia_meses' => $this->garantia_meses
                    ]);
                }
                session()->flash('message', 'Estado Actualizado.');
        } else {    
            session()->flash('messageerror', 'El presupuesto no se puede modificar.');
        }
        $this->PreguntarCambiarEstado = false ;
        $this->PreguntarCambiarEstadoPresupuesto = false;
    }

    public function preguntar_cambiar_estado() { $this->PreguntarCambiarEstado = true ; }
    
    public function preguntar_cambiar_estado_presupuesto() { 
        $validatedData = $this->validate([
            'montototal'     => 'required|string|min:0', // Usa numeric si lleva decimales (ej. 1500.50) o integer si es entero
            'plazo_dias'     => 'required|integer|min:1',
            'garantia_meses' => 'required|integer|min:1',
            'comentario'     => 'nullable|string|max:1000', // Cambia 'nullable' por 'required' si es obligatorio
        ]);
        
        $this->PreguntarCambiarEstadoPresupuesto = true ; 
    }

    public function MostrarModalEnviarPresupuesto($solicitud_id) {
        $this->solicitud_id = $solicitud_id;
        $montoAux = Presupuesto::where('solicitud_id',$this->solicitud_id)
        ->where('reparador_id',5)
        ->first();
        //dd($montoAux);
        $this->montototal = $montoAux->monto;
        // $this->montototal = number_format($montoAux[0]['monto'],2,',','.');
        $this->mostrarEnviarPresupuesto = !$this->mostrarEnviarPresupuesto;
        $this->modificable = $this->getModificable();
    }
}
