<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherLessonController extends Controller
{
    public function index(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $lessons = $course->lessons()->orderBy('order_number')->get();
        return view('teacher.lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        return view('teacher.lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'order_number' => 'required|integer|min:1',
        ]);

        $course->lessons()->create($validated);

        return redirect()
            ->route('teacher.lessons.index', $course)
            ->with('success', 'Lesson created successfully.');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        return view('teacher.lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'order_number' => 'required|integer|min:1',
        ]);

        $lesson->update($validated);

        return redirect()
            ->route('teacher.lessons.index', $course)
            ->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        if ($course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $lesson->delete();

        return redirect()
            ->route('teacher.lessons.index', $course)
            ->with('success', 'Lesson deleted successfully.');
    }
}