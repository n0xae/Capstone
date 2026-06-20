@extends('layouts.app')

@section('title', 'Add Question')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Add Question to {{ $quiz->title }}</h1>

        <form action="{{ route('teacher.quizzes.questions.store', [$course, $quiz]) }}" method="POST" id="questionForm">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Question Text</label>
                <textarea name="question_text" rows="3" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500">{{ old('question_text') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Question Type</label>
                    <select name="question_type" id="questionType" required onchange="toggleQuestionType()"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500">
                        <option value="multiple_choice" {{ old('question_type') === 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                        <option value="true_false" {{ old('question_type') === 'true_false' ? 'selected' : '' }}>True / False</option>
                        <option value="short_answer" {{ old('question_type') === 'short_answer' ? 'selected' : '' }}>Short Answer</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Points</label>
                    <input type="number" name="points" value="{{ old('points', 1) }}" required min="1" max="100"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div id="multipleChoiceSection" class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Options</label>
                <div class="space-y-2">
                    @foreach (['A', 'B', 'C', 'D'] as $key)
                    <div class="flex items-center gap-2">
                        <span class="font-medium w-8">{{ $key }}.</span>
                        <input type="text" name="options[{{ $key }}]" value="{{ old('options.' . $key) }}"
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 option-input">
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Correct Answer</label>
                
                <div id="multipleChoiceAnswer">
                    <select name="correct_answer" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500">
                        <option value="A" {{ old('correct_answer') === 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('correct_answer') === 'B' ? 'selected' : '' }}>B</option>
                        <option value="C" {{ old('correct_answer') === 'C' ? 'selected' : '' }}>C</option>
                        <option value="D" {{ old('correct_answer') === 'D' ? 'selected' : '' }}>D</option>
                    </select>
                </div>

                <div id="trueFalseAnswer" class="hidden">
                    <select name="correct_answer" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500">
                        <option value="true" {{ old('correct_answer') === 'true' ? 'selected' : '' }}>True</option>
                        <option value="false" {{ old('correct_answer') === 'false' ? 'selected' : '' }}>False</option>
                    </select>
                </div>

                <div id="shortAnswerInput" class="hidden">
                    <input type="text" name="correct_answer" value="{{ old('correct_answer') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500"
                        placeholder="Enter the correct answer">
                </div>
            </div>

            <div class="flex justify-between">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                    Add Question
                </button>
                <a href="{{ route('teacher.quizzes.questions.index', [$course, $quiz]) }}" class="text-gray-600 hover:text-gray-800 px-4 py-2">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function toggleQuestionType() {
    const type = document.getElementById('questionType').value;
    
    document.getElementById('multipleChoiceSection').classList.toggle('hidden', type !== 'multiple_choice');
    document.getElementById('multipleChoiceAnswer').classList.toggle('hidden', type !== 'multiple_choice');
    document.getElementById('trueFalseAnswer').classList.toggle('hidden', type !== 'true_false');
    document.getElementById('shortAnswerInput').classList.toggle('hidden', type !== 'short_answer');
}

toggleQuestionType();
</script>
@endsection