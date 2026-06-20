<!DOCTYPE html>
<html>
<head>
    <title>Quiz Results</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between mb-6">

        <h1 class="text-3xl font-bold">
            Quiz Results
        </h1>

        <a href="{{ route('quiz-results.create') }}"
           class="bg-green-500 text-white px-4 py-2 rounded">
            Add Result
        </a>

    </div>

    <table class="w-full bg-white rounded shadow">

        <thead class="bg-gray-200">

        <tr>
            <th class="p-3">Student</th>
            <th class="p-3">Quiz</th>
            <th class="p-3">Score</th>
            <th class="p-3">Passed</th>
        </tr>

        </thead>

        <tbody>

        @foreach($results as $result)

        <tr class="border-b">

            <td class="p-3">
                {{ $result->user->name }}
            </td>

            <td class="p-3">
                {{ $result->quiz->title }}
            </td>

            <td class="p-3">
                {{ $result->score }}
            </td>

            <td class="p-3">
                {{ $result->passed ? 'Yes' : 'No' }}
            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

</body>
</html>