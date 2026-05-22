<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\DB;

class EsemenySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('esemenyek')->insert([
            ['id'=>0,'kategoria_id'=>'1','esemeny_nev'=>'táncoktatás','leiras'=>'tancoktatas fiataloknak', 'resztvevok'=>2,'ar'=>3000]
        ]);
    }
}
