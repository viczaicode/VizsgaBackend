<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use app\Models\Kategoria;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            KategoriaSeeder::Class,
            EsemenySeeder::Class
        ]);

        Kategoria::table('kategoriak')->insert([
            ['id'=>0,'kategoria_nev'=>'zene'],
            ['id'=>1,'kategoria_nev'=>'tánc'],
            ['id'=>2,'kategoria_nev'=>'oktatás'],
            ['id'=>3,'kategoria_nev'=>'kultúra'],
            ['id'=>4,'kategoria_nev'=>'mozgás'],
            ['id'=>5,'kategoria_nev'=>'kirándulás']
        ]);
    }
}
