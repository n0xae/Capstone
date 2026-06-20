@extends('layouts.app')

@section('title', $quiz->title . ' - Questions')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Questions: {{ $quiz->title }}</h1>
        <a href="{{ route('teacher.quizzes.questions.create', [$course, $quiz]) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add Question
        </a>
    </div>

    @if($questions->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-700">#</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Question</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Type</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Points</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($questions as $index => $question)
                        <tr class="border-b">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">{{ $question->question_text }}</td>
                            <td class="px-6 py-4">{{ str_replace('_', ' ', ucfirst($question->question_type)) }}</td>
                            <td class="px-6 py-4">{{ $question->points }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('teacher.quizzes.questions.edit', [$course, $quiz, $question]) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                        Edit
                                    </a>
                                    <form action="{{ route('teacher.quizzes.questions.destroy', [$course, $quiz, $question]) }}" method="POST" onsubmit="return confirm('Delete this question?');">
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
            <p class="text-gray-500">No questions yet. <a href="{{ route('teacher.quizzes.questions.create', [$course, $quiz]) }}" class="text-indigo-600 hover:underline">Add your first question</a>.</p>
        </div>
    @endif
</div>
@endsection