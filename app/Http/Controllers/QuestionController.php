<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;    

class QuestionController extends Controller
{
    function index() {
    $questions = Question::all();
    return view('questions.index', compact('questions'));
}

public function store(Request $r) {
    Question::create($r->all());
    return redirect()->route('questions.index');
}

  
    public function create()
    {
        //
    }

    public function show(string $id)
    {
        //
    }

   
    public function edit(string $id)
    {
        //
    }

  
    public function update(Request $request, string $id)
    {
        //
    }

   
    public function destroy(string $id)
    {
        //
    }
}
