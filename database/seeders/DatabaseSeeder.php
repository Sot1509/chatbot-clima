<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Si quieres seguir generando usuarios de prueba con Factory:
        // \App\Models\User::factory(10)->create();

        // Usuario base para login (creado en ChatSeeder)
        $this->call(ChatSeeder::class);
    }
}
