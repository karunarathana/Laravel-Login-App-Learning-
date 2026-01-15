<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product List</title>
    @vite('resources/js/app.js')
</head>
<body class="bg-gray-100 p-10">

<h2 class="text-2xl font-bold mb-4">Product List</h2>

<a href="/"
   class="mb-6 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
   Add Product
</a>

<div class="flex flex-wrap gap-6 justify-center mt-2">
    @foreach ($products as $product)
        <div class="bg-white rounded shadow-md p-4 flex flex-col items-center w-[20%] h-56">
            <h3 class="text-xl font-semibold mb-2">{{ $product->name }}</h3>
            <p class="text-gray-700">Price: ${{ $product->price }}</p>
            <button class='bg-green-500 text-white px-4 py-2 rounded hover:bg-blue-600'><a href="/products/edit/{{ $product->id }}">Edit</a></button>
            <button class='bg-red-500 text-white px-4 py-2 rounded hover:bg-red-200'><a href="/products/delete/{{ $product->id }}">Delete</a></button>
        </div>
    @endforeach
</div>

</body>
</html>
