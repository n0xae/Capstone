@extends('layouts.app')

@section('title', $student->name . ' - Progress')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Progress: {{ $student->name }}</h1>
        <a href="{{ route('teacher.courses.students', $course) }}" class="text-gray-600 hover:text-gray-900">Back to Students</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">{{ $course->title }}</h2>

        <div class="mb-6">
            <div class="flex justify-between text-sm mb-1">
                <span>Overall Progress</span>
                <span>{{ $progressPercentage }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $progressPercentage }}%"></div>
            </div>
        </div>

        <h3 class="font-semibold mb-3">Completed Lessons</h3>
        @if($completedLessons->count() > 0)
            <ul class="space-y-2">
                @foreach($completedLessons as $progress)
                    <li class="flex items-center p-3 bg-green-50 rounded-lg">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>{{ $progress->lesson->title }}</span>
                        <span class="ml-auto text-sm text-gray-500">{{ $progress->completed_at->format('M d, Y') }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500">No lessons completed yet.</p>
        @endif
    </div>
</div>
@endsection