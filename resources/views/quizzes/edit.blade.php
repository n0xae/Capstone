<!DOCTYPE html>

<html>
<head>
    <title>Edit Quiz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">


<a href="{{ route('quizzes.index') }}"
   class="bg-gray-500 text-white px-4 py-2 rounded">
    ← Back
</a>

<h1 class="text-3xl font-bold mt-6 mb-6">
    Edit Quiz
</h1>

<form method="POST" action="{{ route('quizzes.update', $quiz->id) }}">

    @csrf
    @method('PUT')

    <div class="mb-4">
        <label>Course</label>

        <select
            name="course_id"
            class="border w-full p-2">

            @foreach($courses as $course)

                <option
                    value="{{ $course->id }}"
                    {{ $quiz->course_id == $course->id ? 'selected' : '' }}>

                    {{ $course->title }}

                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-4">
        <label>Quiz Title</label>

        <input
            type="text"
            name="title"
            value="{{ $quiz->title }}"
            class="border w-full p-2">
    </div>

    <div class="mb-4">
        <label>Passing Score</label>

        <input
            type="number"
            name="passing_score"
            value="{{ $quiz->passing_score }}"
            class="border w-full p-2">
    </div>

    <button
        type="submit"
        class="bg-blue-500 text-white px-4 py-2 rounded">

        Update Quiz

    </button>

</form>


</div>

</body>
</html>
