<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            'name' => 'Teclado Mecânico Gamer Sem Fio Logitech G915 X LIGHTSPEED com Design TKL - Preto',
            'price' => 1299.90,
            'description' => 'RGB LIGHTSYNC, USB ou Bluetooth, Teclas Programáveis, Switch de Perfil Baixo GL Tactile e Bateria Recarregável'
        ]);

        DB::table('products')->insert([
            'name' => 'Mouse Gamer Sem Fio Logitech G903 LIGHTSPEED',
            'price' => 899.90,
            'description' => 'RGB LIGHTSYNC, Design Ambidestro Personalizável, Sensor HERO 25K e Bateria Recarregável - Compatível com POWERPLAY'
        ]);

            DB::table('products')->insert([
            'name' => 'Headset Gamer Logitech G335 - Preto',
            'price' => 499.90,
            'description' => 'Almofadas com Espuma de Memória, Design Leve e Conexão 3,5mm para PC, PlayStation, Xbox, Nintendo Switch e Mobile'
        ]);
    }
}
