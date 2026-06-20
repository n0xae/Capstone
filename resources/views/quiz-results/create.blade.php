<!DOCTYPE html>

<html>
<head>
    <title>Create Quiz Result</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">


<a href="{{ route('quiz-results.index') }}"
   class="bg-gray-500 text-white px-4 py-2 rounded">
    ← Back
</a>

<h1 class="text-3xl font-bold mt-6 mb-6">
    Create Quiz Result
</h1>

<form method="POST" action="{{ route('quiz-results.store') }}">

    @csrf

    <div class="mb-4">
        <label>Student</label>

        <select name="user_id" class="border w-full p-2" required>

            @foreach($users as $user)

                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-4">
        <label>Quiz</label>

        <select name="quiz_id" class="border w-full p-2" required>

            @foreach($quizzes as $quiz)

                <option value="{{ $quiz->id }}">
                    {{ $quiz->title }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-4">
        <label>Score</label>

        <input
            type="number"
            name="score"
            class="border w-full p-2"
            required>
    </div>

    <div class="mb-4">
        <label>Passed</label>

        <select
            name="passed"
            class="border w-full p-2">

            <option value="1">Yes</option>
            <option value="0">No</option>

        </select>
    </div>

    <button
        type="submit"
        class="bg-blue-500 text-white px-4 py-2 rounded">

        Save Result

    </button>

</form>


</div>

</body>
</html>
