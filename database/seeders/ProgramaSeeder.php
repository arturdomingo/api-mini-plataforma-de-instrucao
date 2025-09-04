<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Programa;

class ProgramaSeeder extends Seeder
{
    public function run(): void
    {
        Programa::create([
            'nome' => 'Programa Jovem Aprendiz',
            'descricao' => 'Voltado para jovens em início de carreira.',
            'data_inicio' => now()->subDays(10),
            'data_final' => now()->addDays(20),
            'estado' => true,
        ]);
        Programa::create([
            'nome' => 'Programa de Bolsas',
            'descricao' => 'Bolsas para universitários.',
            'data_inicio' => now()->subDays(5),
            'data_final' => now()->addDays(30),
            'estado' => true,
        ]);
    }
}
