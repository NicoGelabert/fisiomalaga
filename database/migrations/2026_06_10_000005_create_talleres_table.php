<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talleres', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('slug')->unique()->nullable();
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha');
            $table->string('lugar')->nullable();
            $table->unsignedSmallInteger('capacidad_maxima')->nullable();
            $table->string('url_inscripcion')->nullable();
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
        Schema::dropIfExists('talleres');
    }
};
