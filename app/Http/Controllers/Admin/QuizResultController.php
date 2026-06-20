<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizResultController extends Controller
{
    public function index()
    {
        $results = QuizResult::with(['user', 'quiz'])->latest()->paginate(10);
        return view('admin.quiz-results.index', compact('results'));
    }

    public function destroy(QuizResult $quizResult)
    {
        $quizResult->delete();
        return redirect()->route('admin.quiz-results.index')
            ->with('success', 'Quiz result deleted successfully.');
    }
}