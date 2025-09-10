<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Conversation;
use OpenAI\Laravel\Facades\OpenAI;

Route::post('/chat', function (Request $request) {
    $user = Auth::user();
    $message = $request->input('message');

    // Si hay usuario autenticado, guardar conversación
    if ($user) {
        $conversation = Conversation::firstOrCreate(
            ['user_id' => $user->id],
            ['title' => 'Conversación principal']
        );

        $conversation->messages()->create([
            'sender' => 'user',
            'content' => $message,
        ]);
    }

    try {
        $result = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'Eres un asistente especializado en responder sobre el clima.'],
                ['role' => 'user', 'content' => $message],
            ],
        ]);

        $reply = $result->choices[0]->message->content ?? "Lo siento, no pude generar una respuesta.";
    } catch (\OpenAI\Exceptions\RateLimitException $e) {
        // ⚠️ Aquí se maneja el caso de que no tengas billing o excedas el límite
        $reply = "⚠️ Necesitas activar la facturación en OpenAI para seguir usando el asistente.";
    } catch (\Exception $e) {
        $reply = "⚠️ Error inesperado: " . $e->getMessage();
    }

    if ($user) {
        $conversation->messages()->create([
            'sender' => 'bot',
            'content' => $reply,
        ]);
    }

    return response()->json(['reply' => $reply]);
});
# cGFuZ29saW4=