<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Utilidades</title>
    @vite('resources/js/app.js')

</head>
<body class="bg-gray-100 min-h-screen">

   <nav class="bg-white shadow mb-6">
    <div class="max-w-7xl mx-auto px-4 py-4 flex gap-6">
        <a href="{{ route('utilities.index') }}">Utilidades</a>
        <a href="/proveedores">Proveedores</a>
        <a href="/dashboard">Dashboard</a>
    </div>
</nav>

    <main class="max-w-7xl mx-auto px-4">
        @yield('content')
    </main>

</body>
</html>
