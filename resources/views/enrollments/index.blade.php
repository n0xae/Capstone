<!DOCTYPE html>
<html>
<head>
    <title>Enrollments</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Enrollments
        </h1>

        <a href="{{ route('enrollments.create') }}"
           class="bg-green-500 text-white px-4 py-2 rounded">
            Add Enrollment
        </a>

    </div>

    <table class="w-full bg-white shadow rounded">

        <thead class="bg-gray-200">

            <tr>
                <th class="p-3">Student</th>
                <th class="p-3">Course</th>
                <th class="p-3">Status</th>
            </tr>

        </thead>

        <tbody>

            @foreach($enrollments as $enrollment)

            <tr class="border-b">

                <td class="p-3">
                    {{ $enrollment->user->name }}
                </td>

                <td class="p-3">
                    {{ $enrollment->course->title }}
                </td>

                <td class="p-3">
                    {{ $enrollment->status }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

</body>
</html>