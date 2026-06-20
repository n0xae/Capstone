@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        @if($course->thumbnail)
            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-64 object-cover rounded-lg mb-6">
        @endif

        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $course->title }}</h1>
        <p class="text-gray-600 mb-4">{{ $course->description }}</p>

        <div class="flex items-center space-x-4 text-sm text-gray-500 mb-6">
            <span>Category: {{ $course->category->name }}</span>
            <span>Instructor: {{ $course->teacher->name }}</span>
            <span>Price: ${{ number_format($course->price, 2) }}</span>
        </div>

        <h2 class="text-xl font-semibold mb-4">Lessons ({{ $course->lessons->count() }})</h2>
        <ul class="space-y-2 mb-6">
            @foreach($course->lessons as $lesson)
                <li class="flex items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-400 mr-3">{{ $lesson->order }}.</span>
                    <span>{{ $lesson->title }}</span>
                </li>
            @endforeach
        </ul>

        @if($isEnrolled)
            <a href="{{ route('student.open-course', $course) }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">Continue Learning</a>
        @else
            <form action="{{ route('student.enroll', $course) }}" method="POST">
                @csrf
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">Enroll Now</button>
            </form>
        @endif
    </div>
</div>
@endsection