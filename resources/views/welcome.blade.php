<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SMP Ma\'had Islam Semarang')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
    <header class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-bold text-brand-700">
                SMP Ma'had Islam <span class="font-light text-gray-600">Semarang</span>
            </a>
            <nav class="flex gap-6 text-sm font-semibold text-gray-700">
                <a href="{{ route('home') }}" class="hover:text-brand-700">Beranda</a>
                <a href="{{ route('posts.index') }}" class="hover:text-brand-700">Berita</a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-10">
        @yield('content')
    </main>

    <footer class="border-t bg-white py-6 text-center text-sm text-gray-500">
        © {{ date('Y') }} SMP Ma'had Islam Semarang
    </footer>
</body>
</html>