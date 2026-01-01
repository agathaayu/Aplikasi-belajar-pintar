<?php

namespace App\Http\Controllers;


use App\Models\Soal; 
use App\Models\User; 
use App\Models\Score;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 

class GuruController extends Controller
{
    
    public function index()
    {
    
        $totalSiswa = User::where('role', 'siswa')->count();
        
      
        $totalSoal = Soal::count();
      
        $scores = Score::with('user')->latest()->get(); 
        
        
        $totalPercobaan = $scores->count();

        return view('guru.dashboard', compact('totalSiswa', 'totalSoal', 'totalPercobaan', 'scores'));
    }

  
    public function createSoal()
    {
        
        $mapels = collect([
            (object)['id' => 1, 'nama' => 'Matematika'],
            (object)['id' => 2, 'nama' => 'Bahasa Indonesia'],
            (object)['id' => 3, 'nama' => 'Bahasa Inggris'],
        ]);

        return view('guru.upload', compact('mapels'));
    }

    
    public function storeSoal(Request $request)
    {
       
        $request->validate([
            'pertanyaan' => 'required',
            'pilihan'    => 'required|array|min:4',
            'jawaban'    => 'required',
        ]);

      
        Soal::create([
            'pertanyaan' => $request->pertanyaan,
            'opsi_a'     => $request->pilihan[0],
            'opsi_b'     => $request->pilihan[1],
            'opsi_c'     => $request->pilihan[2],
            'opsi_d'     => $request->pilihan[3],
            'jawaban'    => $request->jawaban,
            'waktu'      => $request->waktu ?? 60,
           
        ]);

        return redirect()->route('guru.dashboard')->with('success', 'Soal berhasil disimpan!');
    }
}