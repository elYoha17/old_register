<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="container mx-auto h-screen px-8 bg-white">
        <main >
            {{ $slot }}
        </main>
    </div>
</body>
</html>