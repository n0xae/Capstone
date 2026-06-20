<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\{
    AdminDashboardController,
    CategoryController,
    CourseController,
    LessonController,
    QuizController,
    QuestionController,
    QuizResultController,
    EnrollmentController,
    AssignmentController,
    SubmissionController
};

// Teacher Controllers
use App\Http\Controllers\Teacher\{
    TeacherDashboardController,
    TeacherCourseController,
    TeacherLessonController,
    TeacherStudentController,
    TeacherQuizController,
    TeacherQuestionController
};

// Student Controllers
use App\Http\Controllers\Student\{
    StudentDashboardController,
    MarketplaceController,
    EnrollmentController as StudentEnrollmentController,
    LessonController as StudentLessonController,
    QuizController as StudentQuizController,
    CertificateController
};

// Public
Route::view('/', 'welcome')->name('home');

// Auth + Verified
Route::middleware(['auth', 'verified'])->group(function () {

    // Role-based dashboard redirect
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    })->name('dashboard');

    // ==================== ADMIN ====================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class);
        Route::resource('courses', CourseController::class);
        Route::resource('lessons', LessonController::class);
        Route::resource('quizzes', QuizController::class);
        Route::resource('questions', QuestionController::class);
        Route::resource('quiz-results', QuizResultController::class);
        Route::resource('enrollments', EnrollmentController::class);
        Route::resource('assignments', AssignmentController::class);
        Route::resource('submissions', SubmissionController::class);
    });

    // ==================== TEACHER ====================
    Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

        // My Courses
        Route::get('/my-courses', [TeacherCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/{course}/students', [TeacherCourseController::class, 'students'])->name('courses.students');

        // Lessons
        Route::get('/courses/{course}/lessons', [TeacherLessonController::class, 'index'])->name('lessons.index');
        Route::get('/courses/{course}/lessons/create', [TeacherLessonController::class, 'create'])->name('lessons.create');
        Route::post('/courses/{course}/lessons', [TeacherLessonController::class, 'store'])->name('lessons.store');
        Route::get('/courses/{course}/lessons/{lesson}/edit', [TeacherLessonController::class, 'edit'])->name('lessons.edit');
        Route::put('/courses/{course}/lessons/{lesson}', [TeacherLessonController::class, 'update'])->name('lessons.update');
        Route::delete('/courses/{course}/lessons/{lesson}', [TeacherLessonController::class, 'destroy'])->name('lessons.destroy');

        // Student Progress
        Route::get('/courses/{course}/students/{student}/progress', [TeacherStudentController::class, 'progress'])->name('students.progress');

        // Quizzes - SIMPLIFIED
        Route::get('/courses/{course}/quizzes', [TeacherQuizController::class, 'index'])->name('quizzes.index');
        Route::get('/courses/{course}/quizzes/create', [TeacherQuizController::class, 'create'])->name('quizzes.create');
        Route::post('/courses/{course}/quizzes', [TeacherQuizController::class, 'store'])->name('quizzes.store');
        Route::get('/courses/{course}/quizzes/{quiz}/edit', [TeacherQuizController::class, 'edit'])->name('quizzes.edit');
        Route::put('/courses/{course}/quizzes/{quiz}', [TeacherQuizController::class, 'update'])->name('quizzes.update');
        Route::delete('/courses/{course}/quizzes/{quiz}', [TeacherQuizController::class, 'destroy'])->name('quizzes.destroy');

        // Quiz Questions - SIMPLIFIED
        Route::get('/courses/{course}/quizzes/{quiz}/questions', [TeacherQuestionController::class, 'index'])->name('quizzes.questions.index');
        Route::get('/courses/{course}/quizzes/{quiz}/questions/create', [TeacherQuestionController::class, 'create'])->name('quizzes.questions.create');
        Route::post('/courses/{course}/quizzes/{quiz}/questions', [TeacherQuestionController::class, 'store'])->name('quizzes.questions.store');
        Route::get('/courses/{course}/quizzes/{quiz}/questions/{question}/edit', [TeacherQuestionController::class, 'edit'])->name('quizzes.questions.edit');
        Route::put('/courses/{course}/quizzes/{quiz}/questions/{question}', [TeacherQuestionController::class, 'update'])->name('quizzes.questions.update');
        Route::delete('/courses/{course}/quizzes/{quiz}/questions/{question}', [TeacherQuestionController::class, 'destroy'])->name('quizzes.questions.destroy');
    });

    // ==================== STUDENT ====================
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

        // Marketplace
        Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace');
        Route::get('/courses/{course}', [MarketplaceController::class, 'show'])->name('course.details');

        // Enrollment
        Route::post('/enroll/{course}', [StudentEnrollmentController::class, 'store'])->name('enroll');
        Route::get('/my-courses', [StudentEnrollmentController::class, 'index'])->name('mycourses');

        // Course Learning
        Route::get('/open-course/{course}', [StudentLessonController::class, 'openCourse'])->name('open-course');
        Route::get('/lesson/{lesson}', [StudentLessonController::class, 'show'])->name('lesson');
        Route::post('/lesson/{lesson}/complete', [StudentLessonController::class, 'complete'])->name('lesson.complete');

        // Quizzes
        Route::get('/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quiz.show');
        Route::post('/quizzes/{quiz}/start', [StudentQuizController::class, 'start'])->name('quiz.start');
        Route::get('/quizzes/{quiz}/take', [StudentQuizController::class, 'take'])->name('quiz.take');
        Route::post('/quizzes/{quiz}/submit', [StudentQuizController::class, 'submit'])->name('quiz.submit');
        Route::get('/quiz-results/{result}', [StudentQuizController::class, 'result'])->name('quiz.result');
        Route::get('/quiz-results', [StudentQuizController::class, 'results'])->name('quiz.results');

        // Certificates
        Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates');
        Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificate.show');
        Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificate.download');
    });
});

require __DIR__.'/settings.php';