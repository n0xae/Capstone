<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class PathwiseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS =====
        $admin = User::firstOrCreate(
            ['email' => 'admin@pathwise.com'],
            ['name' => 'Admin', 'password' => bcrypt('admin123'), 'role' => 'admin']
        );

        // In your PathwiseSeeder or future seeders
User::create([
    'name' => 'Student',
    'email' => 'student@pathwise.com',
    'password' => bcrypt('password'),
    'role' => 'student', // ⬅️ required!
]);

        // ===== CATEGORY =====
        $category = Category::firstOrCreate(
            ['name' => 'Web Development'],
            ['description' => 'Learn web dev']
        );

        // ===== COURSE =====
        $course = Course::firstOrCreate(
            ['title' => 'Laravel for Beginners'],
            [
                'description' => 'Learn Laravel from scratch',
                'teacher_id' => $teacher->id,
                'category_id' => $category->id,
                'is_published' => true,
            ]
        );

        // ===== LESSONS =====
        $lesson1 = Lesson::create([
            'course_id' => $course->id,
            'title' => 'Introduction to Laravel',
            'content' => "Laravel is a PHP framework.\n\nIt makes web development easy and fun.\n\nLet's get started!",
            'video_url' => 'https://www.youtube.com/embed/ImtZ5yENzgE',
            'order_number' => 1,
            'duration_minutes' => 15,
            'is_published' => true,
        ]);

        $lesson2 = Lesson::create([
            'course_id' => $course->id,
            'title' => 'Routing & Controllers',
            'content' => "Routes define URLs.\nControllers handle logic.\n\nExample:\nRoute::get('/', [HomeController::class, 'index']);",
            'video_url' => 'https://www.youtube.com/embed/ImtZ5yENzgE',
            'order_number' => 2,
            'duration_minutes' => 20,
            'is_published' => true,
        ]);

        $lesson3 = Lesson::create([
            'course_id' => $course->id,
            'title' => 'Blade Templates',
            'content' => "Blade is Laravel's templating engine.\n\nUse @extends, @section, @yield.",
            'order_number' => 3,
            'duration_minutes' => 25,
            'is_published' => true,
        ]);

        // ===== QUIZ FOR LESSON 2 =====
        $quiz = Quiz::create([
            'lesson_id' => $lesson2->id,
            'title' => 'Routing & Controllers Quiz',
            'description' => 'Test your knowledge',
            'time_limit_minutes' => 10,
            'passing_score' => 70,
            'max_attempts' => 3,
            'is_published' => true,
        ]);

        // Questions
        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'What file defines routes in Laravel?',
            'question_type' => 'multiple_choice',
            'options' => json_encode([
                'A' => 'routes/web.php',
                'B' => 'config/app.php',
                'C' => 'app/Http/Kernel.php',
                'D' => 'public/index.php'
            ]),
            'correct_answer' => 'A',
            'points' => 10,
            'order_number' => 1,
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Controllers are stored in app/Http/Controllers?',
            'question_type' => 'true_false',
            'options' => null,
            'correct_answer' => 'true',
            'points' => 10,
            'order_number' => 2,
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'What command creates a controller?',
            'question_type' => 'short_answer',
            'options' => null,
            'correct_answer' => 'php artisan make:controller',
            'points' => 10,
            'order_number' => 3,
        ]);

        // ===== ENROLL STUDENT =====
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'active',
            'progress_percentage' => 0,
        ]);

        echo "✅ Done!\n";
        echo "Admin: admin@pathwise.com / password\n";
        echo "Teacher: teacher@pathwise.com / password\n";
        echo "Student: student@pathwise.com / password\n";
    }
}