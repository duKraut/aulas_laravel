<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contacts')->insert([
            'nome' => 'Eduardo Krautchuk',
            'email' => 'edukrautchuk@gmail.com',
            'telefone' => '(99) 99999-9999',
            'data_nascimento' => '2004-05-14'
        ]);
    }
}
