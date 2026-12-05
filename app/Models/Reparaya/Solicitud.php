<?php

namespace App\Models\Reparaya;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Reparaya\Categorias;
use App\Models\User;

class Solicitud extends Model
{
    use SoftDeletes;

    protected $table = 'repa_solicitudes';

    protected $fillable = [
        'cliente_id', 
        
        'titulo', 
        'descripcion',
        
        'localidad', 
        'direccion', 
        'categoria_id', 
        'latitud', 
        'longitud',
        'urgencia', 
        'presupuesto_estimado', 
        'estado',       // 'abierta', 'con presupuestos', 'adjudicada', 'en curso', 'finalizada', 'cancelada',
    ];

    protected $casts = [
        'latitud'              => 'decimal:7',
        'longitud'             => 'decimal:7',
        'presupuesto_estimado' => 'decimal:2',
    ];

    /* ---------- Relaciones ---------- */

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }
    
    public function especialidad() {
        return $this->belongsTo(Categorias::class, 'categoria_id');
    }

    public function categoria() {
        return $this->belongsTo(Categorias::class, 'categoria_id');
    }

    public function fotos() {
        return $this->hasMany(SolicitudFoto::class, 'solicitud_id');
    }

    public function presupuestos() {
        return $this->hasMany(Presupuesto::class, 'solicitud_id');
    }

    public function presupuestorelacionado() {
        return $this->hasOne(Presupuesto::class, 'solicitud_id')->first('id');
    }

    public function estado_del_presupuesto() {
        return $this->hasOne(Presupuesto::class, 'solicitud_id');
    }

    public function cita() {
        return $this->hasOne(Cita::class, 'solicitud_id');
    }

    /* ---------- Scopes ---------- */

    public function scopeAbiertas($query)
    {
        return $query->where('estado', 'abierta');
    }

    public function scopeDisponiblesPara($query, int $reparadorId)
    {
        return $query->whereIn('estado', ['abierta', 'con presupuestos'])
            ->whereDoesntHave('presupuestos', function ($q) use ($reparadorId) {
                $q->where('reparador_id', $reparadorId);
            });
    }
}