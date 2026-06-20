{{-- Replace the @if above with this --}}
@if ($isCompleted && $lesson->quiz && $lesson->quiz->is_published)
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
        ...
    </div>
@elseif ($lesson->quiz && $lesson->quiz->is_published)
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 text-center text-gray-500">
        Complete this lesson to unlock the quiz.
    </div>
@endif