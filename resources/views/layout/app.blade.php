<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Blog Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

    <nav class="bg-indigo-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="" class="text-xl font-bold">
                My Blog
            </a>

            <div class="flex items-center gap-4">

                @auth
                    {{-- <span class="text-sm">
                        Hello, {{ auth()->user()->name }}
                    </span> --}}

                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-200">
                        Dashboard
                    </a>

                    <a href="{{ route('posts.index') }}" class="hover:text-indigo-200">
                        Posts
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="bg-white text-indigo-700 px-4 py-2 rounded-lg hover:bg-gray-100">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-200">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-white text-indigo-700 px-4 py-2 rounded-lg hover:bg-gray-100">
                        Sign Up
                    </a>
                @endauth

            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-100 border border-green-300 text-green-800 p-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-lg bg-red-100 border border-red-300 text-red-800 p-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>

</html>
