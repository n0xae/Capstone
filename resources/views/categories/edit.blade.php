<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8">

<h1 class="text-3xl font-bold mb-4">
    Edit Category
</h1>

<form
    method="POST"
    action="{{ route('categories.update', $category->id) }}">

    @csrf
    @method('PUT')

    <div class="mb-4">

        <label>Name</label>

        <input
            type="text"
            name="name"
            value="{{ $category->name }}"
            class="border p-2 w-full">

    </div>

    <div class="mb-4">

        <label>Description</label>

        <textarea
            name="description"
            class="border p-2 w-full">{{ $category->description }}</textarea>

    </div>

    <button
        class="bg-green-500 text-white px-4 py-2 rounded">

        Update

    </button>

</form>

</body>
</html>