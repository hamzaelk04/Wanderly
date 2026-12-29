<?php

namespace Database\Seeders;

use App\Models\Role;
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

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        foreach (['admin', 'organizer', 'client'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Demo dataset: categories, monuments, events, demo users and
        // orders. Idempotent; see DEMO.md. MonumentSeeder is kept for
        // reference but no longer used.
        $this->call(DemoSeeder::class);
    }
}
