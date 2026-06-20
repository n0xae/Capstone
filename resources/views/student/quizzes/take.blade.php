@extends('layouts.student')

@section('title', 'Taking: ' . $quiz->title)

@section('content')
<div class="container mx-auto px-4 py-6 max-w-4xl">
    {{-- Timer Bar --}}
    <div class="sticky top-0 z-50 bg-white shadow-md rounded-lg p-4 mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-bold">{{ $quiz->title }}</h2>
            <p class="text-sm text-gray-600">Question <span id="currentQuestion">1</span> of {{ $questions->count() }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-600">Time Remaining</p>
            <p id="timer" class="text-2xl font-bold {{ $remainingTime < 60 ? 'text-red-600' : 'text-blue-600' }}">
                {{ floor($remainingTime / 60) }}:{{ str_pad($remainingTime % 60, 2, '0', STR_PAD_LEFT) }}
            </p>
        </div>
    </div>

    <form id="quizForm" action="{{ route('student.quiz.submit', $quiz) }}" method="POST">
        @csrf

        <div class="space-y-6">
            @foreach ($questions as $index => $question)
            <div class="question-card bg-white rounded-lg shadow-md p-6 {{ $index > 0 ? 'hidden' : '' }}" data-index="{{ $index }}">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold">Question {{ $index + 1 }}</h3>
                    <span class="text-sm text-gray-500">{{ $question->points }} pts</span>
                </div>

                <p class="text-gray-800 mb-6 text-lg">{{ $question->question_text }}</p>

                @if ($question->question_type === 'multiple_choice')
                    @php $options = json_decode($question->options, true); @endphp
                    <div class="space-y-3">
                        @foreach ($options as $key => $option)
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $key }}" class="w-4 h-4 text-blue-600">
                            <span class="ml-3 font-medium">{{ $key }}.</span>
                            <span class="ml-2">{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>

                @elseif ($question->question_type === 'true_false')
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                            <input type="radio" name="answers[{{ $question->id }}]" value="true" class="w-4 h-4 text-blue-600">
                            <span class="ml-3">True</span>
                        </label>
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition">
                            <input type="radio" name="answers[{{ $question->id }}]" value="false" class="w-4 h-4 text-blue-600">
                            <span class="ml-3">False</span>
                        </label>
                    </div>

                @else {{-- short_answer --}}
                    <textarea name="answers[{{ $question->id }}]" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="Type your answer here..."></textarea>
                @endif
            </div>
            @endforeach
        </div>

        {{-- Navigation --}}
        <div class="flex justify-between mt-6">
            <button type="button" id="prevBtn" onclick="changeQuestion(-1)" class="px-6 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 hidden">
                ← Previous
            </button>
            <button type="button" id="nextBtn" onclick="changeQuestion(1)" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Next →
            </button>
            <button type="submit" id="submitBtn" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 hidden">
                Submit Quiz
            </button>
        </div>
    </form>
</div>

<script>
let currentIndex = 0;
const totalQuestions = {{ $questions->count() }};
let remainingTime = {{ $remainingTime }};

function changeQuestion(direction) {
    const cards = document.querySelectorAll('.question-card');
    cards[currentIndex].classList.add('hidden');
    currentIndex += direction;
    cards[currentIndex].classList.remove('hidden');

    updateButtons();
    document.getElementById('currentQuestion').textContent = currentIndex + 1;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function updateButtons() {
    document.getElementById('prevBtn').classList.toggle('hidden', currentIndex === 0);
    document.getElementById('nextBtn').classList.toggle('hidden', currentIndex === totalQuestions - 1);
    document.getElementById('submitBtn').classList.toggle('hidden', currentIndex !== totalQuestions - 1);
}

// Timer
const timerInterval = setInterval(() => {
    remainingTime--;
    
    const minutes = Math.floor(remainingTime / 60);
    const seconds = remainingTime % 60;
    document.getElementById('timer').textContent = 
        `${minutes}:${seconds.toString().padStart(2, '0')}`;

    if (remainingTime <= 60) {
        document.getElementById('timer').classList.add('text-red-600');
        document.getElementById('timer').classList.remove('text-blue-600');
    }

    if (remainingTime <= 0) {
        clearInterval(timerInterval);
        document.getElementById('quizForm').submit();
    }
}, 1000);

// Auto-submit on page hide/close (prevents cheating)
document.addEventListener('visibilitychange', () => {
    if (document.hidden && remainingTime > 0) {
        // Optional: you can auto-submit here if you want strict anti-cheat
        // document.getElementById('quizForm').submit();
    }
});

updateButtons();
</script>
@endsection