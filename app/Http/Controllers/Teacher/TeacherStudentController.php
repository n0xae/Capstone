<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\LessonProgress;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function progress($courseId, $studentId)
    {
        $course = Course::where('teacher_id', auth()->id())
            ->findOrFail($courseId);

        $enrollment = $course->enrollments()
            ->where('user_id', $studentId)
            ->firstOrFail();

        $completedLessons = LessonProgress::where('user_id', $studentId)
            ->where('course_id', $courseId)
            ->with('lesson')
            ->get();

        $totalLessons = $course->lessons()->count();
        $completedCount = $completedLessons->count();
        $progressPercentage = $totalLessons > 0
            ? round(($completedCount / $totalLessons) * 100)
            : 0;

        return view('teacher.student-progress', compact(
            'course',
            'enrollment',
            'completedLessons',
            'progressPercentage'
        ));
    }
}