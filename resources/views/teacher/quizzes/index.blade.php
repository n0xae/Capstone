@extends('layouts.app')

@section('title', $course->title . ' - Quizzes')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Quizzes: {{ $course->title }}</h1>
        <a href="{{ route('teacher.quizzes.create', $course) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Create Quiz
        </a>
    </div>

    @if($quizzes->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-700">Title</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Questions</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Passing Score</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quizzes as $quiz)
                        <tr class="border-b">
                            <td class="px-6 py-4">{{ $quiz->title }}</td>
                            <td class="px-6 py-4">{{ $quiz->questions_count }}</td>
                            <td class="px-6 py-4">{{ $quiz->passing_score }}%</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('teacher.quizzes.questions.index', [$course, $quiz]) }}" class="text-green-600 hover:text-green-800 font-medium">
                                        Questions
                                    </a>
                                    <a href="{{ route('teacher.quizzes.edit', [$course, $quiz]) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                        Edit
                                    </a>
                                    <form action="{{ route('teacher.quizzes.destroy', [$course, $quiz]) }}" method="POST" onsubmit="return confirm('Delete this quiz?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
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
            <p class="text-gray-500">No quizzes yet. <a href="{{ route('teacher.quizzes.create', $course) }}" class="text-indigo-600 hover:underline">Create your first quiz</a>.</p>
        </div>
    @endif
</div>
@endsection