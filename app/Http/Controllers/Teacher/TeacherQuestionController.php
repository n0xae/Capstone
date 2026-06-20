<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;

class TeacherQuestionController extends Controller
{
    private function authorizeAccess(Course $course, Quiz $quiz)
    {
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }
        if ($quiz->course_id !== $course->id) {
            abort(404);
        }
    }

    public function index(Course $course, Quiz $quiz)
    {
        $this->authorizeAccess($course, $quiz);
        $questions = $quiz->questions()->get();
        return view('teacher.questions.index', compact('course', 'quiz', 'questions'));
    }

    public function create(Course $course, Quiz $quiz)
    {
        $this->authorizeAccess($course, $quiz);
        return view('teacher.questions.create', compact('course', 'quiz'));
    }

    public function store(Request $request, Course $course, Quiz $quiz)
    {
        $this->authorizeAccess($course, $quiz);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:multiple_choice,true_false,short_answer',
            'options' => 'required_if:question_type,multiple_choice|array|min:2',
            'options.*' => 'required_if:question_type,multiple_choice|string',
            'correct_answer' => 'required|string',
            'points' => 'required|integer|min:1|max:100',
        ]);

        if ($validated['question_type'] === 'multiple_choice') {
            $validated['options'] = json_encode($validated['options']);
        } else {
            $validated['options'] = null;
        }

        $quiz->questions()->create($validated);

        return redirect()
            ->route('teacher.quizzes.questions.index', [$course, $quiz])
            ->with('success', 'Question added successfully.');
    }

    public function edit(Course $course, Quiz $quiz, Question $question)
    {
        $this->authorizeAccess($course, $quiz);
        return view('teacher.questions.edit', compact('course', 'quiz', 'question'));
    }

    public function update(Request $request, Course $course, Quiz $quiz, Question $question)
    {
        $this->authorizeAccess($course, $quiz);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:multiple_choice,true_false,short_answer',
            'options' => 'required_if:question_type,multiple_choice|array|min:2',
            'options.*' => 'required_if:question_type,multiple_choice|string',
            'correct_answer' => 'required|string',
            'points' => 'required|integer|min:1|max:100',
        ]);

        if ($validated['question_type'] === 'multiple_choice') {
            $validated['options'] = json_encode($validated['options']);
        } else {
            $validated['options'] = null;
        }

        $question->update($validated);

        return redirect()
            ->route('teacher.quizzes.questions.index', [$course, $quiz])
            ->with('success', 'Question updated successfully.');
    }

    public function destroy(Course $course, Quiz $quiz, Question $question)
    {
        $this->authorizeAccess($course, $quiz);
        $question->delete();

        return redirect()
            ->route('teacher.quizzes.questions.index', [$course, $quiz])
            ->with('success', 'Question deleted successfully.');
    }
}