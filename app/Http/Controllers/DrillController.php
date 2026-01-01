<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soal;
use App\Models\Score;
use Illuminate\Support\Facades\Auth;

class DrillController extends Controller
{

    public function index()
    {
        
        $mapels = collect([
            (object)['mapel' => 'mtk', 'nama' => 'Matematika'],
            (object)['mapel' => 'bindo', 'nama' => 'Bahasa Indonesia'],
            (object)['mapel' => 'inggris', 'nama' => 'Bahasa Inggris'],
        ]);

        return view('drill.index', compact('mapels'));
    }

  
    public function soal($mapel)
    {
      
        $soals = Soal::all(); 

        if ($soals->isEmpty()) {
            return redirect()->route('drill.index')->with('error', 'Soal belum tersedia.');
        }

        return view('drill.soal', compact('soals', 'mapel'));
    }

  
    public function pilih($mapel)
    {
        return $this->soal($mapel);
    }

    public function mulai($mapel)
    {
        return view('drill.mulai', compact('mapel'));
    }

  
  public function submit(Request $request)
{
    $jawabanUser = $request->jawaban ?? [];
    $soals = \App\Models\Soal::all(); //

    $jumlahBenar = 0;
    $totalSoal = $soals->count(); //

    foreach ($soals as $soal) {
        if (isset($jawabanUser[$soal->id]) && $jawabanUser[$soal->id] == $soal->jawaban) {
            $jumlahBenar++;
        }
    } //

    $nilaiHasil = ($totalSoal > 0) ? round(($jumlahBenar / $totalSoal) * 100) : 0; //
    $jumlahSalah = $totalSoal - $jumlahBenar; //

   
  \App\Models\Score::create([
    'user_id' => Auth::id(), 
    'nilai'   => $nilaiHasil,
    'mapel'   => $request->mapel ?? 'Umum',
]); 

   return view('drill.hasil', [
        'nilai' => $nilaiHasil,
        'jumlahBenar' => $jumlahBenar,
        'jumlahSalah' => $jumlahSalah,
        'totalSoal' => $totalSoal
    ]);
}
}
