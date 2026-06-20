@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $course->title }}</h1>

            <div class="mb-6">
                <div class="flex justify-between text-sm mb-1">
                    <span>Progress</span>
                    <span>{{ $progress }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $progress }}%"></div>
                </div>
            </div>

            <h2 class="text-lg font-semibold mb-4">Lessons</h2>
            <div class="space-y-2">
                @foreach($course->lessons as $lesson)
                    <div class="flex items-center justify-between p-4 border rounded-lg {{ in_array($lesson->id, $completedLessons) ? 'bg-green-50 border-green-200' : 'bg-white' }}">
                        <div class="flex items-center">
                            @if(in_array($lesson->id, $completedLessons))
                                <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="w-5 h-5 rounded-full border-2 border-gray-300 mr-3"></span>
                            @endif
                            <span>{{ $lesson->order }}. {{ $lesson->title }}</span>
                        </div>
                        <a href="{{ route('student.lesson', $lesson) }}" class="text-indigo-600 hover:underline text-sm">
                            {{ in_array($lesson->id, $completedLessons) ? 'Review' : 'Start' }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold mb-4">Course Info</h3>
            <p class="text-sm text-gray-600 mb-2">Instructor: {{ $course->teacher->name }}</p>
            <p class="text-sm text-gray-600">Total Lessons: {{ $course->lessons->count() }}</p>
        </div>
    </div>
</div>
@endsection