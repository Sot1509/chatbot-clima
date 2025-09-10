<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Hash;

class ChatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🚀 Crear un usuario de prueba
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Usuario de Prueba',
                'password' => Hash::make('password123'), // login con esta clave
            ]
        );

        // 🚀 Crear una conversación asociada a ese usuario
        $conversation = Conversation::firstOrCreate(
            ['user_id' => $user->id],
            ['title' => 'Conversación inicial']
        );

        // 🚀 Crear mensajes de ejemplo
        Message::firstOrCreate([
            'conversation_id' => $conversation->id,
            'sender' => 'bot',
            'content' => '¡Hola! Soy tu asistente del clima 🌤️',
        ]);

        Message::firstOrCreate([
            'conversation_id' => $conversation->id,
            'sender' => 'user',
            'content' => '¿Cómo estará el clima mañana?',
        ]);

        Message::firstOrCreate([
            'conversation_id' => $conversation->id,
            'sender' => 'bot',
            'content' => 'Mañana se espera un clima fresco con posibilidad de lluvias.',
        ]);
    }
}
# cGFuZ29saW4=