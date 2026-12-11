<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">
    <main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 sm:py-10">
        @if (session('success'))
            <div role="status"
                 class="mb-6 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                <i class="fa-solid fa-circle-check mt-0.5" aria-hidden="true"></i>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
