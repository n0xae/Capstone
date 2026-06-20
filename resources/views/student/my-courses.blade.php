@extends('layouts.app')

@section('title', 'My Courses')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">My Courses</h1>

    @if($enrollments->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($enrollments as $enrollment)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-lg mb-2">{{ $enrollment->course->title }}</h3>
                    <p class="text-sm text-gray-600 mb-4">Status: <span class="capitalize">{{ $enrollment->status }}</span></p>
                    <a href="{{ route('student.open-course', $enrollment->course) }}" class="text-indigo-600 hover:underline">Open Course</a>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500">You haven't enrolled in any courses yet.</p>
            <a href="{{ route('student.marketplace') }}" class="text-indigo-600 hover:underline mt-2 inline-block">Browse Marketplace</a>
        </div>
    @endif
</div>
@endsection