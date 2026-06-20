<!DOCTYPE html>
<html>
<head>
    <title>Edit Lesson</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Edit Lesson
        </h1>

        <a href="{{ route('lessons.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded">
            Back
        </a>

    </div>

    <form method="POST" action="{{ route('lessons.update', $lesson->id) }}">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Course
            </label>

            <select
                name="course_id"
                class="border w-full p-2 rounded"
                required>

                @foreach($courses as $course)

                    <option
                        value="{{ $course->id }}"
                        {{ $lesson->course_id == $course->id ? 'selected' : '' }}>

                        {{ $course->title }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Lesson Title
            </label>

            <input
                type="text"
                name="title"
                value="{{ $lesson->title }}"
                class="border w-full p-2 rounded"
                required>

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Content
            </label>

            <textarea
                name="content"
                rows="8"
                class="border w-full p-2 rounded"
                required>{{ $lesson->content }}</textarea>

        </div>

        <div class="mb-6">

            <label class="block mb-2 font-semibold">
                Order Number
            </label>

            <input
                type="number"
                name="order_number"
                value="{{ $lesson->order_number }}"
                class="border w-full p-2 rounded"
                required>

        </div>

        <button
            type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded">

            Update Lesson

        </button>

    </form>

</div>

</body>
</html>