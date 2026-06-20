<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;

class TeacherCourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')
            ->where('teacher_id', auth()->id())
            ->latest()
            ->get();

        return view('teacher.courses.index', compact('courses'));
    }

    public function students(Course $course)
    {
        $this->authorizeCourse($course);

        $students = $course->enrollments()
            ->with('user')
            ->latest()
            ->get();

        return view('teacher.courses.students', compact('course', 'students'));
    }

    private function authorizeCourse(Course $course)
    {
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }
    }
}