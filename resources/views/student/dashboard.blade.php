@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Student Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700">Enrolled Courses</h3>
            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['enrolled_courses'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700">Completed</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['completed_courses'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Recent Courses</h2>
        @if($stats['recent_courses']->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($stats['recent_courses'] as $enrollment)
                    <div class="border rounded-lg p-4">
                        <h4 class="font-semibold">{{ $enrollment->course->title }}</h4>
                        <a href="{{ route('student.open-course', $enrollment->course) }}" class="text-indigo-600 hover:underline text-sm">Continue Learning</a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No courses yet. <a href="{{ route('student.marketplace') }}" class="text-indigo-600 hover:underline">Browse Marketplace</a></p>
        @endif
    </div>
</div>
@endsection