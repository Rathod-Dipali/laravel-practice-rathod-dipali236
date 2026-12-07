<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tailwind Test</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="max-w-3xl mx-auto mt-10 p-6">

        <div class="bg-white rounded-xl shadow-lg p-8">

            <h1 class="text-3xl font-bold text-blue-600 mb-4">
                Laravel 12 + Tailwind CSS
            </h1>

            <p class="text-gray-600 mb-6">
                Tailwind CSS is working successfully!
            </p>

            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                Submit
            </button>

        </div>

    </div>

</body>

</html>
