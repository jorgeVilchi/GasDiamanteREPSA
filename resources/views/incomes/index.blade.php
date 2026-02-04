
@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Ingresos</h1>
    <a href="{{ route('incomes.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        Nuevo ingreso
    </a>
</div>


<form method="GET" class="bg-white p-4 rounded shadow mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <select name="provider_id" class="border rounded px-3 py-2">
        <option value="">Todos los proveedores</option>
        @foreach ($providers as $provider)
            <option value="{{ $provider->id }}"
                {{ $providerId == $provider->id ? 'selected' : '' }}>
                {{ $provider->name }}
            </option>
        @endforeach
    </select>

    <input type="date" name="from" value="{{ $from }}" class="border rounded px-3 py-2">
    <input type="date" name="to" value="{{ $to }}" class="border rounded px-3 py-2">

    <button class="bg-blue-600 text-white rounded px-4 py-2">
        Filtrar
    </button>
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
                <th class="px-4 py-2">Fecha</th>
                <th class="px-4 py-2">Proveedor</th>
                <th class="px-4 py-2 text-right">Monto</th>
                <th class="px-4 py-2">Concepto</th>
                <th class="px-4 py-2 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($incomes as $income)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $income->date->format('d/m/Y') }}</td>
                    <td class="px-4 py-2">{{ $income->provider->name }}</td>
                    <td class="px-4 py-2 text-right text-green-600">
                        ${{ number_format($income->amount, 2) }}
                    </td>
                    <td class="px-4 py-2">{{ $income->concept }}</td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('incomes.edit', $income) }}"
                           class="text-blue-600 mr-2">Editar</a>

                        <form action="{{ route('incomes.destroy', $income) }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('¿Eliminar ingreso?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach

            @if ($incomes->isEmpty())
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        No hay ingresos
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $incomes->links() }}
</div>

@endsection
