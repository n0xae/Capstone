<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $this->checkRole('student');

        $stats = [
            'enrolled_courses' => Enrollment::where('user_id', auth()->id())->count(),
            'completed_courses' => Enrollment::where('user_id', auth()->id())
                ->where('status', 'completed')
                ->count(),
            'recent_courses' => Enrollment::with('course')
                ->where('user_id', auth()->id())
                ->latest()
                ->take(3)
                ->get(),
        ];

        return view('student.dashboard', compact('stats'));
    }
}