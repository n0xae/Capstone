    <!DOCTYPE html>

<html>
<head>
    <title>Quizzes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-7xl mx-auto">


<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Quizzes
    </h1>

    <a
        href="{{ route('quizzes.create') }}"
        class="bg-green-500 text-white px-4 py-2 rounded">

        Add Quiz

    </a>

</div>

<table class="w-full bg-white shadow rounded">

    <thead>

        <tr class="bg-gray-200">

            <th class="p-3">Course</th>
            <th class="p-3">Quiz Title</th>
            <th class="p-3">Passing Score</th>
            <th class="p-3">Actions</th>

        </tr>

    </thead>

    <tbody>

        @foreach($quizzes as $quiz)

        <tr class="border-b">

            <td class="p-3">
                {{ $quiz->course->title }}
            </td>

            <td class="p-3">
                {{ $quiz->title }}
            </td>

            <td class="p-3">
                {{ $quiz->passing_score }}%
            </td>

            <td class="p-3 flex gap-2">

                <a
                    href="{{ route('quizzes.edit', $quiz->id) }}"
                    class="bg-yellow-500 text-white px-3 py-1 rounded">

                    Edit

                </a>

                <form
                    action="{{ route('quizzes.destroy', $quiz->id) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="bg-red-500 text-white px-3 py-1 rounded">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>


</div>

</body>
</html>
