<?php

namespace App\Services\Chat;

use App\Models\Articulo;
use App\Models\FranjaTurno;
use App\Models\Servicio;
use App\Models\Taller;

class ChatContextBuilder
{
    private const MAX_RESULTS = 5;

    private const MAX_TEXT_LENGTH = 300;

    private const STOP_WORDS = [
        'el', 'la', 'los', 'las', 'un', 'una', 'de', 'del', 'al', 'a', 'en', 'y', 'o',
        'que', 'como', 'cómo', 'por', 'para', 'con', 'sin', 'sobre', 'es', 'son', 'está', 'esta',
        'hay', 'me', 'te', 'se', 'lo', 'le', 'mi', 'tu', 'su', 'nos', 'vos', 'les', 'más', 'mas',
        'muy', 'ya', 'si', 'sí', 'no', 'ni', 'pero', 'también', 'tambien', 'todo', 'toda',
        'qué', 'que', 'cuál', 'cual', 'dónde', 'donde', 'cuándo', 'cuando', 'quién', 'quien',
        'necesito', 'quiero', 'busco', 'mostrá', 'mostra', 'mostrar', 'decime', 'contame',
        'ayuda', 'ayudar', 'hola', 'buenas', 'gracias', 'porfa', 'favor', 'malaga', 'málaga',
    ];

    private const INTENT_KEYWORDS = [
        'talleres' => [
            'taller', 'talleres', 'clase', 'clases', 'grupo', 'grupos', 'pilates', 'yoga',
            'estiramiento', 'workshop', 'actividad', 'actividades', 'inscripcion', 'inscripción',
        ],
        'servicios' => [
            'servicio', 'servicios', 'tratamiento', 'tratamientos', 'sesion', 'sesión', 'sesiones',
            'fisioterapia', 'rehabilitacion', 'rehabilitación', 'masaje', 'terapia', 'precio',
            'duracion', 'duración', 'especialidad', 'lesion', 'lesión', 'dolor', 'espalda', 'rodilla',
        ],
        'articulos' => [
            'articulo', 'artículo', 'articulos', 'artículos', 'consejo', 'consejos', 'prevencion',
            'prevención', 'ejercicio', 'ejercicios', 'postura', 'estiramiento', 'recuperacion',
            'recuperación', 'bienestar', 'salud',
        ],
        'turnos' => [
            'turno', 'turnos', 'cita', 'citas', 'reserva', 'reservar', 'agenda', 'horario', 'horarios',
            'disponible', 'disponibilidad', 'consulta', 'visita',
        ],
    ];

    public function build(string $mensaje, array $historial = []): string
    {
        $textoCompleto = $this->combineText($mensaje, $historial);
        $intents = $this->detectIntents($textoCompleto);
        $terms = $this->extractSearchTerms($mensaje, $historial);

        $sections = [];

        $searchAll = $intents === [] && $terms !== [];
        $searchTalleres = $searchAll || in_array('talleres', $intents, true);
        $searchServicios = $searchAll || in_array('servicios', $intents, true);
        $searchArticulos = $searchAll || in_array('articulos', $intents, true);
        $searchTurnos = $searchAll || in_array('turnos', $intents, true);

        if ($searchTurnos) {
            $section = $this->buildTurnosSection(
                $terms === [] && in_array('turnos', $intents, true)
            );
            if ($section !== '') {
                $sections[] = $section;
            }
        }

        if ($searchTalleres) {
            $section = $this->buildTalleresSection(
                $terms,
                $terms === [] && in_array('talleres', $intents, true)
            );
            if ($section !== '') {
                $sections[] = $section;
            }
        }

        if ($searchServicios) {
            $section = $this->buildServiciosSection(
                $terms,
                $terms === [] && in_array('servicios', $intents, true)
            );
            if ($section !== '') {
                $sections[] = $section;
            }
        }

        if ($searchArticulos) {
            $section = $this->buildArticulosSection(
                $terms,
                $terms === [] && in_array('articulos', $intents, true)
            );
            if ($section !== '') {
                $sections[] = $section;
            }
        }

        if ($sections === []) {
            return '';
        }

        return "DATOS DE LA CLÍNICA (usá solo esta información para respuestas concretas):\n\n"
            . implode("\n\n", $sections);
    }

    private function combineText(string $mensaje, array $historial): string
    {
        $partes = [$mensaje];

        foreach (array_slice($historial, -4) as $msg) {
            if (($msg['rol'] ?? '') === 'usuario' && ! empty($msg['contenido'])) {
                $partes[] = $msg['contenido'];
            }
        }

        return strtolower(implode(' ', $partes));
    }

    private function detectIntents(string $texto): array
    {
        $intents = [];

        foreach (self::INTENT_KEYWORDS as $intent => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($texto, $keyword)) {
                    $intents[] = $intent;
                    break;
                }
            }
        }

        return array_values(array_unique($intents));
    }

    private function extractSearchTerms(string $mensaje, array $historial): array
    {
        $texto = $mensaje;

        foreach (array_slice($historial, -2) as $msg) {
            if (($msg['rol'] ?? '') === 'usuario' && ! empty($msg['contenido'])) {
                $texto .= ' ' . $msg['contenido'];
            }
        }

        $texto = mb_strtolower($texto);
        $texto = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $texto) ?? $texto;
        $words = preg_split('/\s+/', trim($texto)) ?: [];

        $terms = [];
        foreach ($words as $word) {
            if (mb_strlen($word) < 3 || in_array($word, self::STOP_WORDS, true)) {
                continue;
            }
            $terms[] = $word;
        }

        return array_values(array_unique($terms));
    }

    private function buildTalleresSection(array $terms, bool $broadSearch): string
    {
        $query = Taller::query()
            ->where('activo', true)
            ->where('fecha', '>=', now());

        if ($terms !== []) {
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->orWhere('nombre', 'like', "%{$term}%")
                        ->orWhere('descripcion', 'like', "%{$term}%")
                        ->orWhere('lugar', 'like', "%{$term}%");
                }
            });
        } elseif (! $broadSearch) {
            return '';
        }

        $talleres = $query->orderBy('fecha')->take(self::MAX_RESULTS)->get();

        if ($talleres->isEmpty()) {
            return '';
        }

        $lines = ['TALLERES Y CLASES:'];
        foreach ($talleres as $taller) {
            $line = "- {$taller->nombre} | {$taller->fecha->format('d/m/Y H:i')} | {$taller->lugar}";
            if ($taller->capacidad_maxima) {
                $line .= " | Cupo: {$taller->capacidad_maxima}";
            }
            if ($taller->precio) {
                $line .= " | Precio: {$taller->precio}€";
            }
            if ($taller->descripcion) {
                $line .= ' | ' . $this->truncate($taller->descripcion);
            }
            if ($taller->url_inscripcion) {
                $line .= " | Inscripción: {$taller->url_inscripcion}";
            }
            $lines[] = $line;
        }

        return implode("\n", $lines);
    }

    private function buildServiciosSection(array $terms, bool $broadSearch): string
    {
        $query = Servicio::query()
            ->where('activo', true)
            ->with('especialidad');

        if ($terms !== []) {
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->orWhere('nombre', 'like', "%{$term}%")
                        ->orWhere('descripcion', 'like', "%{$term}%")
                        ->orWhereHas('especialidad', function ($eq) use ($term) {
                            $eq->where('nombre', 'like', "%{$term}%");
                        });
                }
            });
        } elseif (! $broadSearch) {
            return '';
        }

        $servicios = $query->take(self::MAX_RESULTS)->get();

        if ($servicios->isEmpty()) {
            return '';
        }

        $lines = ['SERVICIOS Y TRATAMIENTOS:'];
        foreach ($servicios as $servicio) {
            $especialidad = $servicio->especialidad?->nombre ?? 'General';
            $line = "- {$servicio->nombre} | {$especialidad}";

            if ($servicio->duracion_minutos) {
                $line .= " | {$servicio->duracion_minutos} min";
            }
            if ($servicio->precio) {
                $line .= " | {$servicio->precio}€";
            }
            if ($servicio->descripcion) {
                $line .= ' | ' . $this->truncate($servicio->descripcion);
            }
            $lines[] = $line;
        }

        return implode("\n", $lines);
    }

    private function buildArticulosSection(array $terms, bool $broadSearch): string
    {
        $query = Articulo::query()->where('activo', true);

        if ($terms !== []) {
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->orWhere('titulo', 'like', "%{$term}%")
                        ->orWhere('contenido', 'like', "%{$term}%")
                        ->orWhere('area', 'like', "%{$term}%");
                }
            });
        } elseif (! $broadSearch) {
            return '';
        }

        $articulos = $query->orderBy('orden')->take(self::MAX_RESULTS)->get();

        if ($articulos->isEmpty()) {
            return '';
        }

        $lines = ['ARTÍCULOS Y CONSEJOS:'];
        foreach ($articulos as $articulo) {
            $line = "- {$articulo->titulo} ({$articulo->area})";
            if ($articulo->contenido) {
                $line .= ' | ' . $this->truncate($articulo->contenido);
            }
            $lines[] = $line;
        }

        return implode("\n", $lines);
    }

    private function buildTurnosSection(bool $broadSearch): string
    {
        $franjas = FranjaTurno::query()
            ->disponibles()
            ->with('servicio')
            ->orderBy('inicio')
            ->take(self::MAX_RESULTS)
            ->get();

        if ($franjas->isEmpty()) {
            return $broadSearch ? '' : '';
        }

        $lines = ['TURNOS DISPONIBLES (1 hora cada uno):'];
        foreach ($franjas as $franja) {
            $line = "- {$franja->inicio->format('d/m/Y H:i')} – {$franja->fin->format('H:i')}";
            if ($franja->servicio) {
                $line .= " | {$franja->servicio->nombre}";
            }
            $lines[] = $line;
        }

        $lines[] = 'Para reservar, el paciente debe completar el formulario en /turnos del sitio web.';

        return implode("\n", $lines);
    }

    private function truncate(string $text): string
    {
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', trim($text)) ?? $text;

        if (mb_strlen($text) <= self::MAX_TEXT_LENGTH) {
            return $text;
        }

        return mb_substr($text, 0, self::MAX_TEXT_LENGTH) . '...';
    }
}
