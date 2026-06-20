@extends('layouts.app')

@section('title', 'My Courses')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">My Courses</h1>

    @if($courses->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-lg mb-2">{{ $course->title }}</h3>
                    <p class="text-sm text-gray-600 mb-1">Category: {{ $course->category->name }}</p>
                    <p class="text-sm text-gray-600 mb-4">Status: <span class="capitalize">{{ $course->status }}</span></p>
                    <div class="flex space-x-3">
                        <a href="{{ route('teacher.lessons.index', $course) }}" class="text-indigo-600 hover:underline text-sm">Lessons</a>
                        <a href="{{ route('teacher.courses.students', $course) }}" class="text-green-600 hover:underline text-sm">Students</a>
                        <a href="{{ route('teacher.quizzes.index', $course) }}" class="text-purple-600 hover:underline text-sm">Quizzes</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500">No courses assigned to you yet.</p>
        </div>
    @endif
</div>
@endsection