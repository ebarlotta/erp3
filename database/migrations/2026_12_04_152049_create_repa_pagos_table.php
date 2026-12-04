<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Class CreateRepaPagosTable extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create('repa_pagos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reparador_id');
            $table->unsignedBigInteger('solicitud_id')->nullable();
            $table->decimal('monto', 10, 2);
            $table->enum('estado', ['pendiente', 'pagado', 'cancelado'])->default('pendiente');
            $table->string('metodo_pago')->nullable();
            $table->timestamp('fecha_pago')->nullable();
            $table->string('referencia')->nullable();
            $table->timestamps();
            
            $table->foreign('reparador_id')->references('id')->on('actor_reparador')->onDelete('cascade');
            $table->foreign('solicitud_id')->references('id')->on('repa_solicitudes')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('repa_pagos');
    }
};
