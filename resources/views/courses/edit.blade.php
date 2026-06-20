{{ dd($course, $categories) }}
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">

        <a href="{{ route('courses.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            ← Back to Courses
        </a>

        <h1 class="text-3xl font-bold mt-6 mb-6">
            Edit Course
        </h1>

        <form method="POST" action="{{ route('courses.update', $course->id) }}">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Category
                </label>

                <select
                    name="category_id"
                    class="border w-full p-2 rounded"
                    required>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ $course->category_id == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Course Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ $course->title }}"
                    class="border w-full p-2 rounded"
                    required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="5"
                    class="border w-full p-2 rounded"
                    required>{{ $course->description }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Price
                </label>

                <input
                    type="number"
                    name="price"
                    value="{{ $course->price }}"
                    class="border w-full p-2 rounded"
                    required>
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">

                Update Course

            </button>

        </form>

    </div>

</body>
</html>