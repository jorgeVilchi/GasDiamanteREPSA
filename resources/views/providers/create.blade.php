@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Nuevo Proveedor</h1>

<form method="POST" action="{{ route('providers.store') }}"
      class="bg-white p-6 rounded shadow max-w-md">
    @csrf

    <label class="block mb-2 font-medium">Nombre</label>
    <input type="text" name="name"
        class="w-full border rounded px-3 py-2 mb-2"
        value="{{ old('name') }}">

    @error('name')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
    @enderror

    <div class="flex justify-end space-x-2">
        <a href="{{ route('providers.index') }}" class="px-4 py-2">Cancelar</a>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Guardar
        </button>
    </div>
</form>

@endsection
