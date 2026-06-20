<!DOCTYPE html>
<html>
<head>
    <title>Lessons</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Lessons
        </h1>

        <a
            href="{{ route('lessons.create') }}"
            class="bg-green-500 text-white px-4 py-2 rounded">

            Add Lesson

        </a>

    </div>

    <table class="w-full bg-white shadow rounded">

        <thead>

            <tr class="bg-gray-200">

                <th class="p-3">Course</th>
                <th class="p-3">Title</th>
                <th class="p-3">Order</th>
                <th class="p-3">Actions</th>

            </tr>

        </thead>

        <tbody>

            @foreach($lessons as $lesson)

            <tr class="border-b">

                <td class="p-3">
                    {{ $lesson->course->title }}
                </td>

                <td class="p-3">
                    {{ $lesson->title }}
                </td>

                <td class="p-3">
                    {{ $lesson->order_number }}
                </td>

                <td class="p-3">

                    <div class="flex gap-2">

                        <a
                            href="{{ route('lessons.edit', $lesson->id) }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded">

                            Edit

                        </a>

                        <form
                            action="{{ route('lessons.destroy', $lesson->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded"
                                onclick="return confirm('Delete this lesson?')">

                                Delete

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

</body>
</html>