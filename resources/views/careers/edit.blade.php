@extends('layouts.app')
@section('title','Editar carrera')
@section('content')
  <h1 class="text-2xl font-bold mb-4">Editar carrera</h1>

  <form action="{{ route('careers.update',$career) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf @method('PUT')
    <div class="mb-4">
      <label class="block mb-2 font-medium">Nombre de la carrera</label>
      <input type="text" name="nombre" value="{{ old('nombre',$career->nombre) }}" class="w-full border rounded px-3 py-2" required>
      @error('nombre')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="flex gap-2">
      <a href="{{ route('careers.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancelar</a>
      <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Actualizar</button>
    </div>
  </form>
@endsection
