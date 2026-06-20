<!DOCTYPE html>
<html>
<head>
    <title>Create Assignment</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-3xl font-bold mb-6">
        Create Assignment
    </h1>

    <form method="POST" action="{{ route('assignments.store') }}">

        @csrf

        <div class="mb-4">

            <label>Course</label>

            <select name="course_id"
                    class="w-full border p-2 rounded">

                @foreach($courses as $course)

                <option value="{{ $course->id }}">
                    {{ $course->title }}
                </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label>Title</label>

            <input type="text"
                   name="title"
                   class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>Description</label>

            <textarea name="description"
                      class="w-full border p-2 rounded"></textarea>

        </div>

        <div class="mb-4">

            <label>Deadline</label>

            <input type="date"
                   name="deadline"
                   class="w-full border p-2 rounded">

        </div>

        <button class="bg-green-500 text-white px-6 py-2 rounded">

            Save Assignment

        </button>

    </form>

</div>

</body>
</html>