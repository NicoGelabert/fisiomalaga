<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('franja_turno_id')->constrained('franja_turnos')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('email');
            $table->string('telefono', 30);
            $table->text('notas')->nullable();
            $table->string('estado')->default('pendiente');
            $table->timestamp('confirmada_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
