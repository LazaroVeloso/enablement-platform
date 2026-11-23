<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tipos;
use App\Models\User;

class UsuariosDesenvolvimentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $gestor = Tipos::firstOrCreate(['nome' => 'gestor']);
        $associdado = Tipos::firstOrCreate(['nome' => 'associado']);
    }
}
