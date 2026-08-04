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
                'name' => 'Responsable Projet',
                'email' => 'responsable@example.com',
            ],
            [
                'name' => 'Chercheur Senior',
                'email' => 'chercheur@example.com',
            ],
            [
                'name' => 'Etudiant Assistant',
                'email' => 'assistant@example.com',
            ],
        ]);
    }
}
