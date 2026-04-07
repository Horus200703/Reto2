<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Gestión')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="text-2xl font-bold">Sistema de Cursos</a>
                <div class="flex space-x-6">
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-200">Dashboard</a>
                    <a href="{{ route('cursos.index') }}" class="hover:text-indigo-200">Cursos</a>
                    <a href="{{ route('estudiantes.index') }}" class="hover:text-indigo-200">Estudiantes</a>
                    <a href="{{ route('profesores.index') }}" class="hover:text-indigo-200">Profesores</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>