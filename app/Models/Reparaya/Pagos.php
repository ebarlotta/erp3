<?php

namespace App\Models\Reparaya;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagos extends Model {

    use HasFactory;

    protected $table = 'repa_pagos';

    protected $fillable = [
        'reparador_id',
        'solicitud_id',
        'monto',
        'estado',       // pendiente, pagado, cancelado
        'metodo_pago',
        'fecha_pago',
        'referencia',
    ];

    protected $casts = [
        'monto'      => 'decimal:2',
        'fecha_pago' => 'datetime',
    ];

    public function reparador()
    {
        return $this->belongsTo(Reparador::class);
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function scopePagados($query)
    {
        return $query->where('estado', 'pagado');
    }
}
