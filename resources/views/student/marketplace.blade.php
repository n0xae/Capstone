@extends('layouts.app')

@section('title', 'Marketplace')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Course Marketplace</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($courses as $course)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($course->thumbnail)
                    <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">No Image</div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-1">{{ $course->title }}</h3>
                    <p class="text-sm text-gray-600 mb-2">{{ $course->category->name }}</p>
                    <p class="text-sm text-gray-500 mb-3">By {{ $course->teacher->name }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-indigo-600">${{ number_format($course->price, 2) }}</span>
                        <a href="{{ route('student.course.details', $course) }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection