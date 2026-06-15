<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Student Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-slate-800 bg-slate-50">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <div class="h-screen bg-green flex flex-col overflow-hidden">

        @include('layouts.navigation')

        @if (isset($header))
            <header class="bg-white shadow-sm z-10 border-b border-purple-100 flex-shrink-0">
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <div class="flex flex-1 overflow-hidden items-stretch">

            <aside
                class="w-64 text-slate-900 bg-green-100 border-r border-purple-100 p-4 flex-shrink-0 overflow-y-auto">
                <nav class="space-y-1.5">

                    @auth
                        @if (auth()->user()->role_id == 1)
                            <a href="{{ route('users.index') }}"
                                class="text-slate-900 flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 font-bold text-md {{ request()->routeIs('users.index') || request()->routeIs('dashboard') ? 'bg-purple-50 text-purple-700 shadow-sm' : 'text-slate-500 hover:bg-purple-50/50 hover:text-purple-700' }}">
                                <i
                                    class="fas fa-users text-slate-900 text-base w-5 text-center {{ request()->routeIs('users.index') || request()->routeIs('dashboard') ? 'text-purple-600' : 'text-slate-400' }}"></i>
                                <span>User List</span>
                            </a>
                        @endif
                    @endauth

                    <a href="{{ route('teachers.index') }}"
                        class="text-slate-900 flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 font-bold text-md {{ request()->routeIs('teachers.index') ? 'bg-purple-50 text-slate-900 shadow-sm' : 'text-slate-500 hover:bg-purple-50/50 hover:text-purple-700' }}">
                        <i
                            class="fas fa-chalkboard-teacher text-slate-900 text-base w-5 text-center {{ request()->routeIs('teachers.index') ? 'text-purple-600' : 'text-slate-400' }}"></i>
                        <span>Teacher List</span>
                    </a>

                    <a href="{{ route('courses.index') }}"
                        class="text-slate-900 flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 font-bold text-md {{ request()->routeIs('courses.index') ? 'bg-purple-50 text-slate-900 shadow-sm' : 'text-slate-500 hover:bg-purple-50/50 hover:text-purple-700' }}">
                        <i
                            class="fas fa-book text-slate-900 text-base w-5 text-center {{ request()->routeIs('courses.index') ? 'text-purple-600' : 'text-slate-400' }}"></i>
                        <span>Course List</span>
                    </a>

                    <a href="{{ route('students.index') }}"
                        class="text-slate-900 flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 font-bold text-md {{ request()->routeIs('students.index') ? 'bg-purple-50 text-slate-900 shadow-sm' : 'text-slate-500 hover:bg-purple-50/50 hover:text-purple-700' }}">
                        <i
                            class="fas fa-user-graduate text-slate-900 text-base w-5 text-center {{ request()->routeIs('students.index') ? 'text-purple-600' : 'text-slate-400' }}"></i>
                        <span>Student List</span>
                    </a>

                </nav>
            </aside>

            <main class="flex-1 p-8 overflow-y-auto bg-purple-50/20">
                @yield('content')
                {{ $slot ?? '' }}
            </main>

        </div>
    </div>
</body>

</html>
