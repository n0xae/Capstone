<!DOCTYPE html>
<html>
<head>
    <title>Create Category</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-8">

<h1 class="text-3xl font-bold mb-4">
    Create Category
</h1>

<form method="POST" action="{{ route('categories.store') }}">

    @csrf

    <div class="mb-4">
        <label>Name</label>

        <input
            type="text"
            name="name"
            class="border w-full p-2">
    </div>

    <div class="mb-4">
        <label>Description</label>

        <textarea
            name="description"
            class="border w-full p-2">
        </textarea>
    </div>

    <button
        class="bg-green-500 text-white px-4 py-2 rounded">
        Save
    </button>

</form>

</body>
</html>