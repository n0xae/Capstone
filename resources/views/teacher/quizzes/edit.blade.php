@extends('layouts.app')

@section('title', 'Edit Quiz')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Quiz: {{ $quiz->title }}</h1>

        <form action="{{ route('teacher.quizzes.update', [$course, $quiz]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $quiz->title) }}" class="w-full border rounded-lg px-4 py-2 @error('title') border-red-500 @enderror" required>
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" id="description" rows="3" class="w-full border rounded-lg px-4 py-2 @error('description') border-red-500 @enderror">{{ old('description', $quiz->description) }}</textarea>
                @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label for="time_limit" class="block text-sm font-medium text-gray-700 mb-1">Time Limit (minutes, optional)</label>
                <input type="number" name="time_limit" id="time_limit" value="{{ old('time_limit', $quiz->time_limit) }}" min="1" class="w-full border rounded-lg px-4 py-2 @error('time_limit') border-red-500 @enderror">
                @error('time_limit')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-6">
                <label for="passing_score" class="block text-sm font-medium text-gray-700 mb-1">Passing Score (%)</label>
                <input type="number" name="passing_score" id="passing_score" value="{{ old('passing_score', $quiz->passing_score) }}" min="0" max="100" class="w-full border rounded-lg px-4 py-2 @error('passing_score') border-red-500 @enderror" required>
                @error('passing_score')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex space-x-3">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Update Quiz</button>
                <a href="{{ route('teacher.quizzes.index', $course) }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection