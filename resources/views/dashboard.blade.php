<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto py-10">
        <div class="bg-white p-8 rounded-lg shadow-lg max-w-xl mx-auto">
            <h1 class="text-3xl font-bold mb-4 text-center text-blue-700">Welcome to the Dashboard</h1>
            <p class="text-lg text-gray-700 text-center mb-6">You are logged in!</p>
            <div class="flex justify-center">
                <a href="/logout" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
