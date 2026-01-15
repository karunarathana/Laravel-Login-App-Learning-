<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 class="text-center bg-amber-500">Welcome to Our Application</h1>
    <p>This is the welcome page.</p>
    <h2>Hi</h2>
    <form method="POST" action='/product/store'>
        @csrf
        <input name="name" placeholder='name'><br>
        <input name="price" placeholder='price'><br><br><br>
        <button type='submit'>Save</button>
    </form>
</body>
</html>