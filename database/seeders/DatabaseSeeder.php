<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        // Admin user — change email/password before deploying to production
        User::firstOrCreate(
            ['email' => 'admin@blackstar.com'],
            [
                'name'     => 'Admin',
                'password' => bcrypt('admin1234'),
            ]
        );

        $this->call([
            ArtistSeeder::class,
        ]);
    }
}
