<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ExamController extends Controller
{

    public function index(){


        $Exam = Exam::latest()->paginate(10);
        return view('Exam.index');
    }

    // Anu buat kriyet
    public function create(){
        return view ('exam.create');
    }


    // Simpan anu soal ujian
    public function store(Request $request){

        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'duration' => 'required|integer|min:1',
        ]);

        Exam::create($validated);

        return redirect()->route('exam.index')->with(['success' => 'Ujian berhasil dibuat']);
    }


}
