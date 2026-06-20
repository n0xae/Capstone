<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;

class MarketplaceController extends Controller
{
    public function index()
    {
        $courses = Course::with(['category', 'teacher'])
            ->where('status', 'published')
            ->latest()
            ->get();

        return view('student.marketplace', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->load(['category', 'teacher', 'lessons']);

        $isEnrolled = auth()->user()->enrollments()
            ->where('course_id', $course->id)
            ->exists();

        return view('student.course-details', compact('course', 'isEnrolled'));
    }
}