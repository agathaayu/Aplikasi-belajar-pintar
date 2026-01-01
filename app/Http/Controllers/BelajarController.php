<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soal;

class BelajarController extends Controller
{
   public function pomodoro()
{
   
    return view('belajar.podomoro'); 
}

    public function kodomoro()
    {
        return view('belajar.kodomoro');
    }

    public function bebas()
    {
        return view('belajar.bebas');
    }
       public function mulai($mapel)
    {
       
        $soals = Soal::where('mapel', $mapel)->get();

        return view('belajar.mulai', compact('soals', 'mapel'));
    }


}
