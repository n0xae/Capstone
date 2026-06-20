<!DOCTYPE html>
<html>
<head>
    <title>PATHWISE - Course Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">

            <div class="flex gap-3">

                <a href="/admin/dashboard"
                   class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    ← Dashboard
                </a>

            </div>

            <a href="{{ route('courses.create') }}"
               class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                + Add Course
            </a>

        </div>

        <div class="bg-white shadow rounded-lg p-6">

            <h1 class="text-3xl font-bold mb-6">
                Course Management
            </h1>

            <table class="w-full border border-gray-300">

                <thead>

                    <tr class="bg-gray-200">

                        <th class="p-3 border">Title</th>
                        <th class="p-3 border">Category</th>
                        <th class="p-3 border">Description</th>
                        <th class="p-3 border">Price</th>
                        <th class="p-3 border">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($courses as $course)

                        <tr>

                            <td class="p-3 border">
                                {{ $course->title }}
                            </td>

                            <td class="p-3 border">
                                {{ $course->category->name }}
                            </td>

                            <td class="p-3 border">
                                {{ \Illuminate\Support\Str::limit($course->description, 50) }}
                            </td>

                            <td class="p-3 border">
                                ₱{{ number_format($course->price, 2) }}
                            </td>

                            <td class="p-3 border">

                                <a href="{{ route('courses.edit', $course->id) }}"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course->id) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Are you sure you want to delete this course?')"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center p-4 text-gray-500">

                                No courses found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>