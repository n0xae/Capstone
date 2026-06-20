<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get users
$teacher = App\Models\User::where('role', 'teacher')->first();
$student = App\Models\User::where('role', 'student')->first();

if (!$teacher || !$student) {
    echo "Error: Missing teacher or student user\n";
    exit;
}

// Create category
$category = App\Models\Category::firstOrCreate(
    ['name' => 'Web Development'],
    ['description' => 'Learn web dev']
);

// Create or get course
$course = App\Models\Course::where('title', 'Laravel for Beginners')->first();

if (!$course) {
    $course = App\Models\Course::create([
        'title' => 'Laravel for Beginners',
        'description' => 'Learn Laravel from scratch',
        'teacher_id' => $teacher->id,
        'category_id' => $category->id,
        'is_published' => true,
    ]);
}

echo "Course ID: " . $course->id . "\n";
echo "Course Title: " . $course->title . "\n";

// Create lessons
$lesson1 = App\Models\Lesson::where('course_id', $course->id)->where('title', 'Introduction to Laravel')->first();
if (!$lesson1) {
    App\Models\Lesson::create([
        'course_id' => $course->id,
        'title' => 'Introduction to Laravel',
        'content' => 'Laravel is a PHP framework...',
        'order_number' => 1,
    ]);
    echo "Lesson 1 created\n";
}

$lesson2 = App\Models\Lesson::where('course_id', $course->id)->where('title', 'Routing & Controllers')->first();
if (!$lesson2) {
    App\Models\Lesson::create([
        'course_id' => $course->id,
        'title' => 'Routing & Controllers',
        'content' => 'Routes define URLs...',
        'order_number' => 2,
    ]);
    echo "Lesson 2 created\n";
}

// Create quiz - DIRECT CREATE, NO CHECK
echo "Creating quiz with course_id: " . $course->id . "\n";

try {
    $quiz = App\Models\Quiz::create([
        'course_id' => $course->id,
        'title' => 'Routing Quiz',
        'passing_score' => 70,
    ]);
    echo "Quiz created! ID: " . $quiz->id . "\n";
} catch (\Exception $e) {
    echo "Quiz error: " . $e->getMessage() . "\n";
}

// Add question
try {
    App\Models\Question::create([
        'quiz_id' => $quiz->id,
        'question_text' => 'What file defines routes?',
        'question_type' => 'multiple_choice',
        'options' => json_encode(['A'=>'routes/web.php','B'=>'config/app.php','C'=>'app/Http/Kernel.php','D'=>'public/index.php']),
        'correct_answer' => 'A',
        'points' => 10,
        'order_number' => 1,
    ]);
    echo "Question created\n";
} catch (\Exception $e) {
    echo "Question error: " . $e->getMessage() . "\n";
}

// Enroll student
$enrollment = App\Models\Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->first();
if (!$enrollment) {
    App\Models\Enrollment::create([
        'user_id' => $student->id,
        'course_id' => $course->id,
        'status' => 'active',
        'progress_percentage' => 0,
    ]);
    echo "Enrollment created\n";
}

echo "✅ Done!\n";