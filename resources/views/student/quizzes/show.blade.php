@extends('layouts.student')

@section('title', $quiz->title)

@section('content')
<div class="container mx-auto px-4 py-6 max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('student.open-course', $course) }}" class="text-blue-600 hover:underline">← Back to Course</a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold mb-2">{{ $quiz->title }}</h1>
        <p class="text-gray-600 mb-6">{{ $quiz->description }}</p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-blue-600">{{ $quiz->questions->count() }}</p>
                <p class="text-sm text-gray-600">Questions</p>
            </div>
            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-yellow-600">{{ $quiz->time_limit_minutes }}</p>
                <p class="text-sm text-gray-600">Minutes</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-green-600">{{ $quiz->passing_score }}%</p>
                <p class="text-sm text-gray-600">Passing Score</p>
            </div>
            <div class="bg-purple-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-purple-600">{{ $attempts }}/{{ $quiz->max_attempts }}</p>
                <p class="text-sm text-gray-600">Attempts Used</p>
            </div>
        </div>

        @if ($bestScore !== null)
            <div class="bg-gray-50 rounded-lg p-4 mb-6 text-center">
                <p class="text-gray-600">Your Best Score:</p>
                <p class="text-3xl font-bold {{ $bestScore >= $quiz->passing_score ? 'text-green-600' : 'text-red-600' }}">
                    {{ $bestScore }}%
                </p>
            </div>
        @endif

        @if ($attempts < $quiz->max_attempts)
            <form action="{{ route('student.quiz.start', $quiz) }}" method="POST" class="text-center">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-blue-700 transition">
                    Start Quiz
                </button>
                <p class="text-sm text-gray-500 mt-2">Attempt {{ $attempts + 1 }} of {{ $quiz->max_attempts }}</p>
            </form>
        @else
            <div class="text-center text-red-600 font-semibold">
                You have used all {{ $quiz->max_attempts }} attempts.
            </div>
        @endif
    </div>
</div>
@endsection