<!DOCTYPE html>
<html>
<head>
    <title>Assignments</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between mb-6">

        <h1 class="text-4xl font-bold">
            Assignments
        </h1>

        <a href="{{ route('assignments.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">

            Add Assignment

        </a>

    </div>

    <div class="bg-white rounded shadow">

        <table class="w-full">

            <thead>
                <tr class="border-b">
                    <th class="p-4 text-left">Course</th>
                    <th class="p-4 text-left">Title</th>
                    <th class="p-4 text-left">Deadline</th>
                    <th class="p-4 text-left">Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach($assignments as $assignment)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $assignment->course->title ?? 'N/A' }}
                    </td>

                    <td class="p-4">
                        {{ $assignment->title }}
                    </td>

                    <td class="p-4">
                        {{ $assignment->deadline }}
                    </td>

                    <td class="p-4">

                        <a href="{{ route('assignments.edit', $assignment->id) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded">

                            Edit

                        </a>

                        <form method="POST"
                              action="{{ route('assignments.destroy', $assignment->id) }}"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 text-white px-3 py-1 rounded">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>
</html>