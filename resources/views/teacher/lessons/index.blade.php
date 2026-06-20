@extends('layouts.app')

@section('title', $course->title . ' - Lessons')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Lessons: {{ $course->title }}</h1>
        <div class="space-x-2">
            <a href="{{ route('teacher.quizzes.index', $course) }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                Quizzes
            </a>
            <a href="{{ route('teacher.lessons.create', $course) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                + Add Lesson
            </a>
        </div>
    </div>

    @if($lessons->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-700">Order</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Title</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lessons as $lesson)
                        <tr class="border-b">
                            <td class="px-6 py-4">{{ $lesson->order_number }}</td>
                            <td class="px-6 py-4">{{ $lesson->title }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('teacher.lessons.edit', [$course, $lesson]) }}" 
                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('teacher.lessons.destroy', [$course, $lesson]) }}" method="POST" 
                                        onsubmit="return confirm('Delete this lesson?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <p class="text-gray-500">No lessons yet. <a href="{{ route('teacher.lessons.create', $course) }}" class="text-indigo-600 hover:underline">Add your first lesson</a>.</p>
        </div>
    @endif
</div>
@endsection