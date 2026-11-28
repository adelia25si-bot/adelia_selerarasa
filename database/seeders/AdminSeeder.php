<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@selerarasa.com'],
            [
                'name' => 'Admin Selera Rasa',
                'password' => 'Admin12345',
                'role' => 'admin',
            ]
        );
    }
}
