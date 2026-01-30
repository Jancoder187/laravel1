<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Falls du Test-User behalten willst, kannst du ihn hier lassen:
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // ReckerthSeeder aufrufen
        $this->call([
            ReckerthSeeder::class,
        ]);
    }
}
