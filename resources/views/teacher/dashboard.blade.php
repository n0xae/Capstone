@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Teacher Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- My Courses -->
        <a href="{{ route('teacher.courses.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-semibold text-gray-700">My Courses</h3>
            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['total_courses'] }}</p>
            <p class="text-sm text-gray-500 mt-1">View your courses</p>
        </a>

        <!-- Students -->
        <a href="{{ route('teacher.courses.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-semibold text-gray-700">Students</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['total_students'] }}</p>
            <p class="text-sm text-gray-500 mt-1">View in My Courses</p>
        </a>

        <!-- Lessons -->
        <a href="{{ route('teacher.courses.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-semibold text-gray-700">Lessons</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total_lessons'] ?? 0 }}</p>
            <p class="text-sm text-gray-500 mt-1">Manage in My Courses</p>
        </a>

        <!-- Quizzes -->
        <a href="{{ route('teacher.courses.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-semibold text-gray-700">Quizzes</h3>
            <p class="text-3xl font-bold text-purple-600 mt-2">{{ $stats['total_quizzes'] ?? 0 }}</p>
            <p class="text-sm text-gray-500 mt-1">Manage in My Courses</p>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Recent Enrollments</h2>
        @if($stats['recent_enrollments']->count() > 0)
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Student</th>
                        <th class="py-2">Course</th>
                        <th class="py-2">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats['recent_enrollments'] as $enrollment)
                        <tr class="border-b">
                            <td class="py-2">{{ $enrollment->user->name }}</td>
                            <td class="py-2">{{ $enrollment->course->title }}</td>
                           <td class="py-2">{{ $enrollment->enrolled_at?->format('M d, Y') ?? 'N/A' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">No recent enrollments.</p>
        @endif
    </div>
</div>
@endsection