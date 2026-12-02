<?php

namespace App\Models\Geri\Actores;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActorCliente extends Model
{
    use HasFactory;

    protected $fillable=[
        'iva_id',
        'condicioniva_id',
        'actor_id',
    ];

    public function datos_cliente()
    {
        //return $this->belongsTo(User::class, 'cliente_id');
        return $this->belongsTo(Actor::class, 'actor_id');
    }
}
