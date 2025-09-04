<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'idade' => 30,
            'is_admin' => true,
        ]);
        User::create([
            'name' => 'Candidato Exemplo',
            'email' => 'candidato1@example.com',
            'password' => Hash::make('senha123'),
            'idade' => 20,
            'is_admin' => false,
        ]);
        User::create([
            'name' => 'Candidato Jovem',
            'email' => 'candidato2@example.com',
            'password' => Hash::make('senha123'),
            'idade' => 18,
            'is_admin' => false,
        ]);
    }
}
