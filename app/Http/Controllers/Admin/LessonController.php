<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Certificate;

class LessonController extends Controller
{
    public function openCourse(Course $course)
    {
        $this->authorizeEnrollment($course);

        $course->load(['lessons' => function ($q) {
            $q->orderBy('order_number');
        }]);

       $completedLessons = LessonProgress::where('user_id', auth()->id())
    ->whereIn('lesson_id', $course->lessons->pluck('id'))
    ->pluck('lesson_id')
    ->toArray();
        $totalLessons = $course->lessons->count();
        $progress = $totalLessons > 0
            ? round((count($completedLessons) / $totalLessons) * 100)
            : 0;

        return view('student.open-course', compact('course', 'completedLessons', 'progress'));
    }

    public function show(Lesson $lesson)
    {
        $course = $lesson->course;

        $this->authorizeEnrollment($course);

        $isCompleted = LessonProgress::where('user_id', auth()->id())
            ->where('lesson_id', $lesson->id)
            ->exists();

        return view('student.lesson', compact('lesson', 'course', 'isCompleted'));
    }

    public function complete(Lesson $lesson)
    {
        $course = $lesson->course;

        $this->authorizeEnrollment($course);

        LessonProgress::firstOrCreate([
            'user_id' => auth()->id(),
            'lesson_id' => $lesson->id,
        ], [
            'completed_at' => now(),
        ]);

        $this->checkCertificate($course);

        return back()->with('success', 'Lesson marked as complete.');
    }

    private function checkCertificate(Course $course)
    {
        $totalLessons = $course->lessons()->count();
        $lessonIds = $course->lessons->pluck('id');
        $completedCount = LessonProgress::where('user_id', auth()->id())
            ->whereIn('lesson_id', $lessonIds)
            ->count();

        if ($completedCount >= $totalLessons && $totalLessons > 0) {
            Certificate::firstOrCreate([
                'user_id' => auth()->id(),
                'course_id' => $course->id,
            ], [
                'issued_at' => now(),
                'certificate_number' => 'CERT-' . strtoupper(uniqid()),
            ]);
        }
    }

    private function authorizeEnrollment(Course $course)
    {
        $isEnrolled = auth()->user()->enrollments()
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'You are not enrolled in this course.');
        }
    }
}