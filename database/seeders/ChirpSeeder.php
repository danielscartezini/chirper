<?php

namespace Database\Seeders;

use App\Models\Chirp;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChirpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::query()->take(3)->get();

        if ($users->count() < 3) {
            $users = $users->concat(
                User::factory()->count(3 - $users->count())->create()
            );
        }

        $chirps = [
            'Hello, world!',
            'This is a test chirp.',
            'Laravel is awesome!',
            'Just another chirp.',
            'I love coding!',
            'PHP is great!',
        ];

        foreach ($chirps as $message) {
            Chirp::create([
                'message' => $message,
                'user_id' => $users->random()->id,
                'created_at' => now()->subMinutes(rand(5, 1440)),
            ]);
        }
    }
}
