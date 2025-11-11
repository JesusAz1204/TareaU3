@extends('layouts.app')
@section('title','Carreras')
@section('content')
  <h1 class="text-2xl font-bold mb-4">Carreras</h1>

  <a href="{{ route('careers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded mb-4 inline-block">Nueva carrera</a>

  <div class="bg-white rounded shadow p-4">
    @if($careers->count())
      <table class="min-w-full text-sm">
        <thead>
          <tr class="border-b">
            <th class="text-left p-2">Nombre</th>
            <th class="text-right p-2">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($careers as $c)
            <tr class="border-b">
              <td class="p-2">{{ $c->nombre }}</td>
              <td class="p-2 text-right">
                <a href="{{ route('careers.edit',$c) }}" class="text-yellow-600 font-semibold mr-2">Editar</a>
                <form action="{{ route('careers.destroy',$c) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar carrera?')">
                  @csrf @method('DELETE')
                  <button class="text-red-600 font-semibold">Eliminar</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <div class="mt-4">{{ $careers->links() }}</div>
    @else
      <p class="text-gray-600">No hay carreras registradas.</p>
    @endif
  </div>
@endsection
