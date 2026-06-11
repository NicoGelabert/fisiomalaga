<?php

namespace Database\Seeders;

use App\Models\Especialidad;
use Illuminate\Database\Seeder;

class EspecialidadSeeder extends Seeder
{
    public function run(): void
    {
        $especialidades = [
            ['nombre' => 'Fisioterapia deportiva', 'slug' => 'fisioterapia-deportiva', 'icono' => 'deporte'],
            ['nombre' => 'Rehabilitación', 'slug' => 'rehabilitacion', 'icono' => 'rehabilitacion'],
            ['nombre' => 'Terapia manual', 'slug' => 'terapia-manual', 'icono' => 'manual'],
            ['nombre' => 'Pilates terapéutico', 'slug' => 'pilates-terapeutico', 'icono' => 'pilates'],
            ['nombre' => 'Pediatría', 'slug' => 'pediatria', 'icono' => 'pediatria'],
            ['nombre' => 'Dolor crónico', 'slug' => 'dolor-cronico', 'icono' => 'dolor'],
            ['nombre' => 'Postoperatorio', 'slug' => 'postoperatorio', 'icono' => 'postoperatorio'],
            ['nombre' => 'Otros', 'slug' => 'otros', 'icono' => 'otros'],
        ];

        foreach ($especialidades as $especialidad) {
            Especialidad::updateOrCreate(['slug' => $especialidad['slug']], $especialidad);
        }
    }
}
