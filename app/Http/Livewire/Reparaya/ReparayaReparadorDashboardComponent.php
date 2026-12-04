<?php

namespace App\Http\Livewire\Reparaya;

use Livewire\Component;
use App\Models\Reparaya\Reparadores;
use App\Models\Reparaya\Solicitud;


class ReparayaReparadorDashboardComponent extends Component
{

    public $repapador;
    public $datos = [];
    public $solicitudes = [];
    public $solicitudesDisponibles = [];

    public function mount()
    {
        $this->reparador = Reparadores::find(5);

        if ($this->reparador) {
            // 2. Equivalente al método perfil() del controlador (carga relaciones)
            $this->reparador->load([
                'especialidades',
                'resenas' => fn ($q) => $q->latest()->limit(3),
            ]);

            // 3. Equivalente al método dashboard() del controlador
            $this->datos = $this->reparador->datosDashboard();

            // dd($this->datos);
            // 4. Equivalente al método panel() del controlador

            //dd($this->reparador->solicitudesPorZona());
            // $this->solicitudesDisponibles = $this->reparador->solicitudesDisponibles()->get();
        }
    }

    public function render()
    {
        $this->solicitudes = Solicitud::whereNotIn('estado', ['finalizada', 'cancelada'])
            ->orderByDesc('created_at')
            ->get();

        // $this->repapador = Reparadores::where('id', 5)->first();

        // $this->reparador = Reparadores::find(5);
        // $kpis = $this->reparador->kpisDashboard();
        // dd($kpis);

        // $this->reparador = Reparadores::kpisDashboard()->where('id', auth()->user()->id)->first();
        // dd($this->reparador);
        return view('livewire.reparaya.reparaya-reparador-dashboard-component')->extends('layouts.reparaya-reparador');
    }
}
