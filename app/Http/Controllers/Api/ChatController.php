<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Chat\ChatContextBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function __construct(private ChatContextBuilder $contextBuilder) {}

    public function __invoke(Request $request)
    {
        $mensaje = $request->input('mensaje');
        $historial = $request->input('historial', []);

        if (! is_string($mensaje) || trim($mensaje) === '') {
            return response()->json(['respuesta' => 'Escribí tu consulta y te ayudo.'], 422);
        }

        $contexto = $this->contextBuilder->build($mensaje, $historial);
        $systemPrompt = $this->buildSystemPrompt($contexto);

        $messages = [['role' => 'system', 'content' => $systemPrompt]];

        foreach ($historial as $msg) {
            $messages[] = [
                'role' => $msg['rol'] === 'usuario' ? 'user' : 'assistant',
                'content' => $msg['contenido'],
            ];
        }

        $messages[] = ['role' => 'user', 'content' => $mensaje];

        $apiKey = config('services.groq.key');
        if (! $apiKey) {
            Log::error('GROQ_API_KEY no configurada');

            return response()->json(['respuesta' => 'El asistente no está configurado. Contactá al administrador.'], 503);
        }

        $response = Http::withToken($apiKey)
            ->timeout(30)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => $messages,
                'max_tokens' => 500,
                'temperature' => 0.5,
            ]);

        if (! $response->successful()) {
            Log::error('Error en Groq API', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json(['respuesta' => 'No pude procesar tu consulta, intentá de nuevo.'], 502);
        }

        $respuesta = $response->json('choices.0.message.content')
            ?? 'No pude procesar tu consulta, intentá de nuevo.';

        return response()->json(['respuesta' => $respuesta]);
    }

    private function buildSystemPrompt(string $contexto): string
    {
        $prompt = <<<'PROMPT'
Sos el asistente virtual de una clínica de fisioterapia en Málaga, España.

Reglas:
- Respondé en español, cálido y profesional.
- Para servicios, talleres, artículos y turnos, usá EXCLUSIVAMENTE la información del contexto.
- NUNCA recomiendes un tratamiento o taller que no figure en el contexto.
- Si no hay datos en el contexto, decilo con honestidad. No inventes precios, fechas ni descripciones.
- Podés dar consejos generales de salud y bienestar solo cuando no haya datos específicos en el contexto.
- No diagnosticás ni reemplazás una consulta médica presencial.
- Respuestas concisas y útiles.
PROMPT;

        if ($contexto !== '') {
            $prompt .= "\n\n{$contexto}";
        }

        return $prompt;
    }
}
