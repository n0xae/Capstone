<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8 bg-gray-100">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">
            Categories
        </h1>

        <a href="{{ route('categories.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Add Category
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">

        <table class="w-full">

            <thead class="bg-gray-200">

                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Description</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>

            </thead>

            <tbody>

                @foreach($categories as $category)

                <tr class="border-b">

                    <td class="p-3">
                        {{ $category->id }}
                    </td>

                    <td class="p-3">
                        {{ $category->name }}
                    </td>

                    <td class="p-3">
                        {{ $category->description }}
                    </td>

                    <td class="p-3">

                        <a href="{{ route('categories.edit', $category->id) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form
                            action="{{ route('categories.destroy', $category->id) }}"
                            method="POST"
                            class="inline">

                            @csrf
                            @method('DELETE')

                            <button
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