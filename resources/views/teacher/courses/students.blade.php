@extends('layouts.app')

@section('title', $course->title . ' - Students')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Students: {{ $course->title }}</h1>
        <a href="{{ route('teacher.courses.index') }}" class="text-gray-600 hover:text-gray-900">Back to Courses</a>
    </div>

    @if($students->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-700">Name</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Enrolled</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $enrollment)
                        <tr class="border-b">
                            <td class="px-6 py-4">{{ $enrollment->user->name }}</td>
                            <td class="px-6 py-4">{{ $enrollment->user->email }}</td>
                            <td class="px-6 py-4">{{ $enrollment->enrolled_at?->format('M d, Y') ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('teacher.students.progress', [$course, $enrollment->user]) }}" class="text-indigo-600 hover:underline text-sm">View Progress</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500">No students enrolled yet.</p>
        </div>
    @endif
</div>
@endsection