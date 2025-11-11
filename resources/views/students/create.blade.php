@extends('layouts.app')
@section('title','Nuevo estudiante')
@section('content')
  <h1 class="text-2xl font-bold mb-4">Registrar nuevo estudiante</h1>

  <form action="{{ route('students.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-2xl">
    @csrf

    <div class="grid md:grid-cols-2 gap-4">
      <div>
        <label class="block mb-2 font-medium">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border rounded px-3 py-2" required>
        @error('nombre')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block mb-2 font-medium">Correo</label>
        <input type="email" name="correo" value="{{ old('correo') }}" class="w-full border rounded px-3 py-2" required>
        @error('correo')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block mb-2 font-medium">Carrera</label>
        <select name="career_id" class="w-full border rounded px-3 py-2" required>
          <option value="">-- Selecciona una carrera --</option>
          @foreach($careers as $c)
            <option value="{{ $c->id }}" @selected(old('career_id') == $c->id)>{{ $c->nombre }}</option>
          @endforeach
        </select>
        @error('career_id')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block mb-2 font-medium">Semestre</label>
        <input type="number" name="semestre" min="1" max="12" value="{{ old('semestre') }}" class="w-full border rounded px-3 py-2" required>
        @error('semestre')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>
    </div>

    <div class="flex gap-2 mt-4">
      <a href="{{ route('students.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancelar</a>
      <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Guardar</button>
    </div>
  </form>
@endsection
