@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Proveedores</h1>
    <a href="{{ route('providers.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        Nuevo proveedor
    </a>
</div>

<form method="GET" class="mb-4">
    <input type="text" name="search" placeholder="Buscar proveedor"
        value="{{ request('search') }}"
        class="border rounded px-3 py-2 w-full md:w-1/3">
</form>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Nombre</th>
                <th class="px-4 py-2 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($providers as $provider)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $provider->name }}</td>
                    <td class="px-4 py-2 text-right space-x-2">
                        <a href="{{ route('providers.edit', $provider) }}"
                           class="text-blue-600">Editar</a>

                        <form action="{{ route('providers.destroy', $provider) }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('¿Eliminar proveedor?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach

            @if ($providers->isEmpty())
                <tr>
                    <td colspan="2" class="px-4 py-6 text-center text-gray-500">
                        No hay proveedores
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $providers->links() }}
</div>

@endsection
