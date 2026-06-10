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

        User::factory()->create([
            'name' => 'budi',
            'email' => 'budi@gmail.com',
            'password' => bcrypt('12345')
        ]);

        User::factory()->create([
            'name' => 'ani',
            'email' => 'ani@gmail.com',
            'password' => bcrypt('ani123')
        ]);

    }

}
