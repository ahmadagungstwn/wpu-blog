<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <title>{{ $title }}</title>
    </head>
    <body class="px-4 sm:px-6 pb-12 w-full antialiased bg-white">
        <div class="mx-auto max-w-7xl">
            <x-home.navbar />

            <main class="container mx-auto max-w-7xl px-4 sm:px-6 md:px-2 lg:px-0">
                {{ $slot }}
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    </body>
</html>
