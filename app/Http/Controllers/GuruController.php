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
        $quiz = quizzes::find($id);
        return view('quiz.edit', compact( 'quiz', 'id'));
    }

    public function updatequizzes(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        quizzes::find($id)->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('quiz.dashboard');

    }

    public function destroyquizzes($id)
    {
        $quizzes = quizzes::findOrFail($id);
        $quizzes->delete();

        return redirect()->back();
    }

    public function show($id)
    {
        $quiz = quizzes::find($id);
        return view('quiz.show', compact('id', 'quiz'));
    }  

// ---------------------------------------------------------------------------------------------------------------------------------------------

    public function createquestions($quizId)
    {
        $quiz = quizzes::find($quizId);
        return view('question.create', compact('quiz'));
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

        return redirect()->back()->with('success', 'soal berhasil di buat');
    }

    public function editquestions($id)
    {
        $quiz = quizzes::find($id);
        $question = questions::find($id);
        return view('question.edit', compact('id','quiz', 'question'));
    }

    public function updatequestions(Request $request, $quizId, $id)
    {
        $validated = $request->validate([
            'question_text' => 'required|string'
        ]);

        questions::find($id)->update([
            'quiz_id' => $quizId,
            'question_text' => $request->question_text,
        ]);

        return redirect()->back()->with('success', 'quiz berhasil di edit');
    }

    public function destroyquestions($quizId, $questionId)
    {
        $quiz = questions::findOrFail($questionId);
        $quiz->delete();

        return redirect()->back()->with('success', 'quiz berhasil di hapus');
    }

    public function showquestions($id)
    {
        $quiz = quizzes::find($id);
        return view('question.show', compact('id', 'quiz'));
    }

    public function listquestions($quizId)
    {
        $questions = questions::where('quiz_id', $quizId)->get();
        return view('question.index', compact('quizId', 'questions'));
    }

    public function indexquestions($id){
        $quiz = quizzes::find($id);
        $questions = questions::where('quiz_id', $id)->get();
        return view('question.index', compact('quiz', 'questions'));
    }

    // public function showquestions(){
    //     $quiz = quizzes::find($id)->first();
    //     ret
    // }

}
