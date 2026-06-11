<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('especialidad_id')->constrained('especialidades')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('slug')->unique();
            $table->text('descripcion')->nullable();
            $table->unsignedSmallInteger('duracion_minutos')->nullable();
            $table->decimal('precio', 8, 2)->nullable();
            $table->boolean('activo')->default(true);
            $table->string('imagen')->nullable();
            $table->string('imagen_mime')->nullable();
            $table->unsignedInteger('imagen_size')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};
