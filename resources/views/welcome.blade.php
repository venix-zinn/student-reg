<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Our Website</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="font-sans antialiased m-0 p-0">

    <div class="relative min-h-screen bg-cover bg-center bg-no-repeat"
        style="background-image: url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=1920&auto=format&fit=crop');">

        <div class="absolute inset-0 bg-black/45 z-0"></div>

        <nav
            class="relative z-10 w-full px-6 py-5 flex justify-between items-center bg-gradient-to-b from-black/60 to-transparent">
            <div class="text-white text-2xl font-bold tracking-wide pl-4 sm:pl-8">

            </div>

            <div class="flex items-center gap-6 text-white font-medium pr-4 sm:pr-8">
                <a href="#" class="hover:text-gray-300 transition-colors hidden md:inline">Home</a>
                <a href="#" class="hover:text-gray-300 transition-colors hidden md:inline">About</a>
                <a href="#" class="hover:text-gray-300 transition-colors hidden md:inline">Services</a>

                @if (Route::has('login'))
                    <div class="flex items-center gap-4 border-l border-white/20 pl-4">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="bg-white/20 hover:bg-white/30 text-white text-sm font-semibold px-4 py-2 rounded-md transition-all">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="hover:text-gray-300 text-sm transition-colors">Log in</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="bg-white text-black hover:bg-gray-200 text-sm font-semibold px-4 py-2 rounded-md transition-all">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </nav>

        <div class="relative z-10 flex flex-col items-center justify-center text-center px-4 min-h-[calc(100vh-85px)]">

            <h3 class="text-xl sm:text-xl md:text-3xl font-bold text-white tracking-tight mb-4 uppercase">
                Welcome to our website
            </h3>

            <p class="text-base sm:text-lg md:text-xl text-gray-200 font-light max-w-2xl mb-8">
                Discover amazing experience and create lasting memories
            </p>

            <a href="{{ route('login') }}"
                class="bg-[#ff4d4d] hover:bg-[#e64040] text-white font-semibold tracking-wide px-8 py-3.5 rounded-md text-sm sm:text-base shadow-lg transition-all transform hover:scale-105 duration-200">
                Get Started
            </a>
        </div>

    </div>

</body>

</html>
