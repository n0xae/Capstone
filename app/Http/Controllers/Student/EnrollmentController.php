<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with('course')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.my-courses', compact('enrollments'));
    }

    public function store(Course $course)
    {
        $existing = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return redirect()->route('student.mycourses')
                ->with('info', 'You are already enrolled in this course.');
        }

        Enrollment::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        return redirect()->route('student.mycourses')
            ->with('success', 'Successfully enrolled in ' . $course->title);
    }
}