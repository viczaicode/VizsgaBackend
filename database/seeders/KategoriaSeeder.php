<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategoria;

class KategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategoria::create('kategoriak')->insert([
        ['id'=>0,'kategoria_nev'=>'zene'],
        ['id'=>1,'kategoria_nev'=>'tánc'],
        ['id'=>2,'kategoria_nev'=>'oktatás'],
        ['id'=>3,'kategoria_nev'=>'kultúra'],
        ['id'=>4,'kategoria_nev'=>'mozgás'],
        ['id'=>5,'kategoria_nev'=>'kirándulás']
    ]);
    }

    
}
