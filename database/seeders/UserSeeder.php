<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->createMany([
            [
                'name' => 'Dr. Claire Martin',
                'email' => 'responsable@example.com',
            ],
            [
                'name' => 'Dr. Karim Bennani',
                'email' => 'chercheur@example.com',
            ],
            [
                'name' => 'Yassine El Amrani',
                'email' => 'assistant@example.com',
            ],
            [
                'name' => 'Dr. Sarah Alami',
                'email' => 'chercheur2@example.com',
            ],
            [
                'name' => 'Sofia Mansouri',
                'email' => 'assistant2@example.com',
            ],
        ]);
    }
}
