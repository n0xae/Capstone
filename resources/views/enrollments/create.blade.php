<!DOCTYPE html>
<html>
<head>
    <title>Create Enrollment</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <a href="{{ route('enrollments.index') }}"
       class="bg-gray-500 text-white px-4 py-2 rounded">
        ← Back
    </a>

    <h1 class="text-3xl font-bold mt-6 mb-6">
        Create Enrollment
    </h1>

    <form method="POST" action="{{ route('enrollments.store') }}">

        @csrf

        <div class="mb-4">
            <label>Student</label>

            <select name="user_id" class="border w-full p-2" required>

                @foreach($students as $student)

                    <option value="{{ $student->id }}">
                        {{ $student->name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="mb-4">
            <label>Course</label>

            <select name="course_id" class="border w-full p-2" required>

                @foreach($courses as $course)

                    <option value="{{ $course->id }}">
                        {{ $course->title }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="mb-4">
            <label>Status</label>

            <select name="status" class="border w-full p-2">

                <option value="active">Active</option>
                <option value="completed">Completed</option>
                <option value="dropped">Dropped</option>

            </select>
        </div>

        <button
            type="submit"
            class="bg-blue-500 text-white px-4 py-2 rounded">

            Save Enrollment

        </button>

    </form>

</div>

</body>
</html>