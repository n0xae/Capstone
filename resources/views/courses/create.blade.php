<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">

        <div class="flex justify-between items-center mb-6">

            <a href="{{ route('courses.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                ← Back to Courses
            </a>

        </div>

        <h1 class="text-3xl font-bold mb-6">
            Create Course
        </h1>

        <form method="POST" action="{{ route('courses.store') }}">

            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Category
                </label>

                <select
                    name="category_id"
                    class="border w-full p-2 rounded"
                    required>

                    <option value="">
                        Select Category
                    </option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Course Title
                </label>

                <input
                    type="text"
                    name="title"
                    class="border w-full p-2 rounded"
                    placeholder="Enter course title"
                    required>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="5"
                    class="border w-full p-2 rounded"
                    placeholder="Enter course description"
                    required></textarea>
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold">
                    Price (₱)
                </label>

                <input
                    type="number"
                    name="price"
                    class="border w-full p-2 rounded"
                    placeholder="0.00"
                    required>
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                💾 Save Course
            </button>

        </form>

    </div>

</body>
</html>