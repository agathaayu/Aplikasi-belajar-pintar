<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Soal;

class SoalSeeder extends Seeder
{
    public function run(): void
    {
        Soal::create([
            'mapel' => 'bindo',
            'level' => 'easy',
            'file'  => 'bindo_easy.pdf',
        ]);

        Soal::create([
            'mapel' => 'inggris',
            'level' => 'easy',
            'file'  => 'inggris_easy.pdf',
        ]);

        Soal::create([
            'mapel' => 'mtk',
            'level' => 'easy',
            'file'  => 'mtk_easy.pdf',
        ]);
    }
}
