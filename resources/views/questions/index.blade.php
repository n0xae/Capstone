<!DOCTYPE html>

<html>
<head>
    <title>Questions</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-7xl mx-auto">


<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Questions
    </h1>

    <a
        href="{{ route('questions.create') }}"
        class="bg-green-500 text-white px-4 py-2 rounded">

        Add Question

    </a>

</div>

<table class="w-full bg-white shadow rounded">

    <thead>

        <tr class="bg-gray-200">

            <th class="p-3">Quiz</th>
            <th class="p-3">Question</th>
            <th class="p-3">Correct Answer</th>
            <th class="p-3">Actions</th>

        </tr>

    </thead>

    <tbody>

        @foreach($questions as $question)

        <tr class="border-b">

            <td class="p-3">
                {{ $question->quiz->title }}
            </td>

            <td class="p-3">
                {{ $question->question }}
            </td>

            <td class="p-3">
                {{ $question->correct_answer }}
            </td>

            <td class="p-3 flex gap-2">

                <a
                    href="{{ route('questions.edit', $question->id) }}"
                    class="bg-yellow-500 text-white px-3 py-1 rounded">

                    Edit

                </a>

                <form
                    action="{{ route('questions.destroy', $question->id) }}"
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
