<!DOCTYPE html>

<html>
<head>
    <title>Create Question</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">


<a href="{{ route('questions.index') }}"
   class="bg-gray-500 text-white px-4 py-2 rounded">
    ← Back
</a>

<h1 class="text-3xl font-bold mt-6 mb-6">
    Create Question
</h1>

<form method="POST" action="{{ route('questions.store') }}">

    @csrf

    <div class="mb-4">
        <label>Quiz</label>

        <select
            name="quiz_id"
            class="border w-full p-2"
            required>

            @foreach($quizzes as $quiz)

                <option value="{{ $quiz->id }}">
                    {{ $quiz->title }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-4">
        <label>Question</label>

        <textarea
            name="question"
            class="border w-full p-2"
            required></textarea>
    </div>

    <div class="mb-4">
        <label>Option A</label>

        <input
            type="text"
            name="option_a"
            class="border w-full p-2"
            required>
    </div>

    <div class="mb-4">
        <label>Option B</label>

        <input
            type="text"
            name="option_b"
            class="border w-full p-2"
            required>
    </div>

    <div class="mb-4">
        <label>Option C</label>

        <input
            type="text"
            name="option_c"
            class="border w-full p-2"
            required>
    </div>

    <div class="mb-4">
        <label>Option D</label>

        <input
            type="text"
            name="option_d"
            class="border w-full p-2"
            required>
    </div>

    <div class="mb-4">
        <label>Correct Answer</label>

        <select
            name="correct_answer"
            class="border w-full p-2"
            required>

            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>

        </select>
    </div>

    <button
        type="submit"
        class="bg-blue-500 text-white px-4 py-2 rounded">

        Save Question

    </button>

</form>


</div>

</body>
</html>
