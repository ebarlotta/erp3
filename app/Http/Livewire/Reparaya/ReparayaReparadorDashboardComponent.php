<?php

namespace App\Http\Livewire\Reparaya;

use Livewire\Component;
use App\Models\Reparaya\Reparadores;
use App\Models\Reparaya\Solicitud;


class ReparayaReparadorDashboardComponent extends Component
{
    public function render()
    {
        $reparador = Reparadores::where('id',5)->get();
        $this->solicitudes = Solicitud::where('estado','<>','finalizada')
            ->where('estado','<>','cancelada')
            ->orderByDesc('created_at')
            ->get();
        return view('livewire.reparaya.reparaya-reparador-dashboard-component')->extends('layouts.reparaya-reparador');
    }
}
