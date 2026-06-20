@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $quiz->title }}</h1>
        <p class="text-gray-600 mb-6">{{ $quiz->description }}</p>

        <form action="{{ route('student.quiz.submit', $quiz) }}" method="POST">
            @csrf

            @foreach($quiz->questions as $index => $question)
                <div class="mb-6 p-4 border rounded-lg">
                    <p class="font-semibold mb-3">{{ $index + 1 }}. {{ $question->question_text }}</p>

                    @if($question->question_type === 'multiple_choice')
                        @foreach($question->options as $option)
                            <label class="flex items-center mb-2">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" class="mr-2" required>
                                <span>{{ $option }}</span>
                            </label>
                        @endforeach
                    @elseif($question->question_type === 'true_false')
                        <label class="flex items-center mb-2">
                            <input type="radio" name="answers[{{ $question->id }}]" value="true" class="mr-2" required>
                            <span>True</span>
                        </label>
                        <label class="flex items-center mb-2">
                            <input type="radio" name="answers[{{ $question->id }}]" value="false" class="mr-2" required>
                            <span>False</span>
                        </label>
                    @else
                        <textarea name="answers[{{ $question->id }}]" rows="3" class="w-full border rounded-lg px-4 py-2" placeholder="Your answer..." required></textarea>
                    @endif
                </div>
            @endforeach

            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">Submit Quiz</button>
        </form>
    </div>
</div>
@endsection