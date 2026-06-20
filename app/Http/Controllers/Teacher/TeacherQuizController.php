<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherQuizController extends Controller
{
    public function index(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $quizzes = $course->quizzes()->withCount('questions')->get();
        return view('teacher.quizzes.index', compact('course', 'quizzes'));
    }

    public function create(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        return view('teacher.quizzes.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'passing_score' => 'required|integer|min:0|max:100',
        ]);

        $quiz = $course->quizzes()->create($validated);

        return redirect()
            ->route('teacher.quizzes.questions.index', [$course, $quiz])
            ->with('success', 'Quiz created! Now add questions.');
    }

    public function edit(Course $course, Quiz $quiz)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        return view('teacher.quizzes.edit', compact('course', 'quiz'));
    }

    public function update(Request $request, Course $course, Quiz $quiz)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'passing_score' => 'required|integer|min:0|max:100',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published', false);

        $quiz->update($validated);

        return redirect()
            ->route('teacher.quizzes.index', $course)
            ->with('success', 'Quiz updated successfully.');
    }

    public function destroy(Course $course, Quiz $quiz)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $quiz->questions()->delete();
        $quiz->results()->delete();
        $quiz->delete();

        return redirect()
            ->route('teacher.quizzes.index', $course)
            ->with('success', 'Quiz deleted successfully.');
    }
}