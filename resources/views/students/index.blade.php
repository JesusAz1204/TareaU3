@extends('layouts.app')
@section('title','Estudiantes')
@section('content')
  <h1 class="text-2xl font-bold mb-4">Estudiantes</h1>

  <a href="{{ route('students.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded mb-4 inline-block">Nuevo estudiante</a>

  <div class="bg-white rounded shadow p-4">
    @if($students->count())
      <table class="min-w-full text-sm">
        <thead>
          <tr class="border-b">
            <th class="text-left p-2">Nombre</th>
            <th class="text-left p-2">Correo</th>
            <th class="text-left p-2">Carrera</th>
            <th class="text-left p-2">Semestre</th>
            <th class="text-right p-2">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($students as $s)
            <tr class="border-b">
              <td class="p-2">{{ $s->nombre }}</td>
              <td class="p-2">{{ $s->correo }}</td>
              <td class="p-2">{{ $s->career?->nombre }}</td>
              <td class="p-2">{{ $s->semestre }}</td>
              <td class="p-2 text-right">
                <a href="{{ route('students.edit',$s) }}" class="text-yellow-600 font-semibold mr-2">Editar</a>
                <form action="{{ route('students.destroy',$s) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar estudiante?')">
                  @csrf @method('DELETE')
                  <button class="text-red-600 font-semibold">Eliminar</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="text-gray-600">No hay estudiantes registrados.</p>
    @endif
  </div>
@endsection
