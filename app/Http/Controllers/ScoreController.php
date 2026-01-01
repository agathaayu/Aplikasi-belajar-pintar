<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Score;

class ScoreController extends Controller
{
    public function myScores(Request $request)
    {
        $scores = Score::where('user_id', $request->user()->id)->latest()->get();
        return view('nilai.saya', compact('scores'));
    }
}
