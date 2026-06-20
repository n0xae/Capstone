<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Quiz;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $this->checkRole('teacher');

        $courses = Course::where('teacher_id', auth()->id())->pluck('id');

        $stats = [
            'total_courses' => Course::where('teacher_id', auth()->id())->count(),
            'total_students' => Enrollment::whereIn('course_id', $courses)->count(),
            'total_lessons' => Lesson::whereIn('course_id', $courses)->count(),
            'total_quizzes' => Quiz::whereIn('course_id', $courses)->count(),
            'recent_enrollments' => Enrollment::whereIn('course_id', $courses)
                ->with('user', 'course')
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('teacher.dashboard', compact('stats'));
    }
}