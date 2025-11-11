<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','CRUD')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">
  <nav class="bg-white shadow mb-6">
    <div class="max-w-5xl mx-auto px-4 py-4 flex gap-6">
      <a href="{{ url('/students') }}">Estudiantes</a>
      <a href="{{ url('/careers') }}">Carreras</a>
    </div>
  </nav>
  <main class="max-w-5xl mx-auto p-4">
    @yield('content')
  </main>
</body>
</html>
