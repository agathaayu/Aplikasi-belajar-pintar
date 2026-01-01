<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
      
        $user = Auth::user();

        $target = 120;          
        $belajarHariIni = 45;   

        $persen = 0;
        if ($target > 0) {
            $persen = intval(($belajarHariIni / $target) * 100);
        }

        if ($persen > 100) {
            $persen = 100;
        }

        return view('dashboard', [
            'target' => $target,
            'belajarHariIni' => $belajarHariIni,
            'persen' => $persen
        ]);
    }
}
