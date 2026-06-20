<!DOCTYPE html>
<html>
<head>
    <title>Edit Assignment</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-3xl font-bold mb-6">
        Edit Assignment
    </h1>

    <form method="POST"
          action="{{ route('assignments.update', $assignment->id) }}">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label>Course</label>

            <select name="course_id"
                    class="w-full border p-2 rounded">

                @foreach($courses as $course)

                <option value="{{ $course->id }}"
                    {{ $assignment->course_id == $course->id ? 'selected' : '' }}>

                    {{ $course->title }}

                </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label>Title</label>

            <input type="text"
                   name="title"
                   value="{{ $assignment->title }}"
                   class="w-full border p-2 rounded">

        </div>

        <div class="mb-4">

            <label>Description</label>

            <textarea name="description"
                      class="w-full border p-2 rounded">{{ $assignment->description }}</textarea>

        </div>

        <div class="mb-4">

            <label>Deadline</label>

            <input type="date"
                   name="deadline"
                   value="{{ $assignment->deadline }}"
                   class="w-full border p-2 rounded">

        </div>

        <button class="bg-blue-500 text-white px-6 py-2 rounded">

            Update Assignment

        </button>

    </form>

</div>

</body>
</html>