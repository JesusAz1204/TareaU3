<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','CRUD Estudiantes')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- Tailwind vía CDN para desarrollo/práctica --}}
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">
  <nav class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center gap-4">
      <a href="{{ route('students.index') }}" class="font-semibold hover:text-blue-600">Estudiantes</a>
      <a href="{{ route('careers.index') }}" class="font-semibold hover:text-blue-600">Carreras</a>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto p-4">
    {{-- Mensajes flash --}}
    @if(session('success'))
      <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-3">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-3">
        {{ session('error') }}
      </div>
    @endif

    {{-- Errores de validación --}}
    @if ($errors->any())
      <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-3">
        <ul class="list-disc pl-6">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>
</body>
</html>
