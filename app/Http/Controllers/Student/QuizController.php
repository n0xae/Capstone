<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentQuizController extends Controller
{
    /**
     * Show quiz page (start screen or take quiz)
     */
    public function show(Quiz $quiz)
    {
        $user = Auth::user();

        // Check if quiz is published
        if (!$quiz->is_published) {
            abort(404, 'Quiz not available.');
        }

        $lesson = $quiz->lesson;
        $course = $lesson->course;

        // Check if student is enrolled
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()->route('student.marketplace')
                ->with('error', 'You must enroll in this course first.');
        }

        // Check previous attempts
        $attempts = QuizResult::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->count();

        if ($attempts >= $quiz->max_attempts) {
            return redirect()->route('student.quiz.results')
                ->with('error', 'You have reached the maximum number of attempts.');
        }

        // Check if there's an in-progress attempt
        $inProgress = QuizResult::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->first();

        if ($inProgress) {
            // Resume quiz
            return redirect()->route('student.quiz.take', $quiz);
        }

        // Show start page
        $bestScore = QuizResult::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->max('score');

        return view('student.quizzes.show', compact('quiz', 'course', 'lesson', 'attempts', 'bestScore'));
    }

    /**
     * Start the quiz - create a new attempt
     */
    public function start(Quiz $quiz)
    {
        $user = Auth::user();

        // Double check enrollment
        $lesson = $quiz->lesson;
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $lesson->course_id)
            ->first();

        if (!$enrollment) {
            abort(403);
        }

        // Check attempts
        $attempts = QuizResult::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->count();

        if ($attempts >= $quiz->max_attempts) {
            return redirect()->route('student.quiz.results')
                ->with('error', 'Maximum attempts reached.');
        }

        // Create new attempt
        $result = QuizResult::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'started_at' => now(),
            'status' => 'in_progress',
            'score' => 0,
        ]);

        return redirect()->route('student.quiz.take', $quiz);
    }

    /**
     * Show quiz questions (taking the quiz)
     */
    public function take(Quiz $quiz)
    {
        $user = Auth::user();

        $result = QuizResult::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $questions = $quiz->questions()
            ->orderBy('order_number')
            ->get();

        // Calculate remaining time
        $elapsed = now()->diffInSeconds($result->started_at);
        $totalTime = $quiz->time_limit_minutes * 60;
        $remainingTime = max(0, $totalTime - $elapsed);

        if ($remainingTime <= 0) {
            // Auto-submit if time expired
            return $this->autoSubmit($quiz, $result);
        }

        return view('student.quizzes.take', compact('quiz', 'questions', 'result', 'remainingTime'));
    }

    /**
     * Submit quiz answers
     */
    public function submit(Request $request, Quiz $quiz)
    {
        $user = Auth::user();

        $result = QuizResult::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $answers = $request->input('answers', []);

        // Auto-grade
        $totalPoints = 0;
        $earnedPoints = 0;
        $gradedAnswers = [];

        foreach ($quiz->questions as $question) {
            $totalPoints += $question->points;
            $studentAnswer = $answers[$question->id] ?? null;
            $isCorrect = false;

            if ($studentAnswer !== null) {
                // Normalize answers for comparison
                $correctAnswer = strtolower(trim($question->correct_answer));
                $studentAnswerClean = strtolower(trim($studentAnswer));

                if ($question->question_type === 'short_answer') {
                    // For short answer, allow partial matching or exact
                    // You can make this smarter with Levenshtein distance if needed
                    $isCorrect = $studentAnswerClean === $correctAnswer;
                } else {
                    $isCorrect = $studentAnswerClean === $correctAnswer;
                }
            }

            if ($isCorrect) {
                $earnedPoints += $question->points;
            }

            $gradedAnswers[$question->id] = [
                'question_id' => $question->id,
                'student_answer' => $studentAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct' => $isCorrect,
                'points_earned' => $isCorrect ? $question->points : 0,
                'points_possible' => $question->points,
            ];
        }

        // Calculate percentage score
        $scorePercentage = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
        $passed = $scorePercentage >= $quiz->passing_score;

        // Update result
        $result->update([
            'answers' => json_encode($gradedAnswers),
            'score' => $scorePercentage,
            'total_points' => $totalPoints,
            'earned_points' => $earnedPoints,
            'status' => 'completed',
            'completed_at' => now(),
            'passed' => $passed,
        ]);

        return redirect()
            ->route('student.quiz.result', $result)
            ->with('success', $passed ? 'Congratulations! You passed!' : 'Quiz completed. Review your answers.');
    }

    /**
     * Auto-submit when time expires
     */
    private function autoSubmit(Quiz $quiz, QuizResult $result)
    {
        $result->update([
            'answers' => json_encode([]),
            'score' => 0,
            'total_points' => $quiz->questions->sum('points'),
            'earned_points' => 0,
            'status' => 'completed',
            'completed_at' => now(),
            'passed' => false,
            'time_expired' => true,
        ]);

        return redirect()
            ->route('student.quiz.result', $result)
            ->with('error', 'Time expired! Quiz auto-submitted.');
    }

    /**
     * Show quiz result
     */
    public function result(QuizResult $result)
    {
        // Ensure student owns this result
        if ($result->user_id !== Auth::id()) {
            abort(403);
        }

        $quiz = $result->quiz->load('lesson.course');
        $answers = json_decode($result->answers, true) ?? [];

        return view('student.quizzes.result', compact('result', 'quiz', 'answers'));
    }

    /**
     * List all quiz results for student
     */
    public function results()
    {
        $results = QuizResult::where('user_id', Auth::id())
            ->with(['quiz.lesson.course'])
            ->orderBy('completed_at', 'desc')
            ->get();

        return view('student.quizzes.results', compact('results'));
    }
}