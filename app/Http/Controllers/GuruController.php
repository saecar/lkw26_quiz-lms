<?php

namespace App\Http\Controllers;

use App\Models\questions;
use App\Models\quizzes;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function index()
    {
        $quizzes = quizzes::all();
        return view('quiz.dashbord', compact('quizzes'));
    }

    public function create()
    {
        return view('quiz.create');
    }

    public function storequizzes(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        quizzes::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('quiz.dashboard');
    }

    public function edit($id)
    {
        return view('quiz.edit', compact('id'));
    }

    public function updatequizzes(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        quizzes::update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('quiz.dashboard');

    }

    public function destroyquizzes($id)
    {
        $quizzes = quizzes::findOrFail($id);
        $quizzes->delete();
    }

    public function show($id)
    {
        return view('quiz.show', compact('id'));
    }  

    public function createquestions($quizId)
    {
        return view('question.create', compact('quizId'));
    }

    public function storequestions(Request $request, $quizId)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
        ]);

        questions::create([
            'quiz_id' => $quizId,
            'question_text' => $request->question_text,
        ]);
    }

    public function editquestions($quizId, $questionId)
    {
        return view('question.edit', compact('quizId', 'questionId'));
    }

    public function updatequestions(Request $request, $quizId, $questionId)
    {
        // Logic to update a specific question for a specific quiz
    }

    public function destroyquestions($quizId, $questionId)
    {
        // Logic to delete a specific question for a specific quiz
    }

}
