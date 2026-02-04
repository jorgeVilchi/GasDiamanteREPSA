@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-6">Utilidad Bruta</h1>


<form method="GET" class="bg-white p-4 rounded shadow mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Proveedor</label>
        <select name="provider_id" class="w-full border rounded px-3 py-2">
            <option value="">Todos</option>
            @foreach ($providers as $provider)
                <option value="{{ $provider->id }}"
                    {{ request('provider_id') == $provider->id ? 'selected' : '' }}>
                    {{ $provider->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Desde</label>
        <input type="date" name="from" value="{{ request('from') }}"
            class="w-full border rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Hasta</label>
        <input type="date" name="to" value="{{ request('to') }}"
            class="w-full border rounded px-3 py-2">
    </div>

    <div class="flex items-end">
        <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Filtrar
        </button>
    </div>
</form>


<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-4 rounded shadow">
        <p class="text-sm text-gray-500">Total Ingresos</p>
        <p class="text-xl font-bold text-green-600">
            ${{ number_format($totalIncomes, 2) }}
        </p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-sm text-gray-500">Total Gastos</p>
        <p class="text-xl font-bold text-red-600">
            ${{ number_format($totalExpenses, 2) }}
        </p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-sm text-gray-500">Utilidad Bruta</p>
        <p class="text-xl font-bold {{ $totalUtility >= 0 ? 'text-green-600' : 'text-red-600' }}">
            ${{ number_format($totalUtility, 2) }}
        </p>
    </div>
</div>


<div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Proveedor</th>
                <th class="px-4 py-2 text-right">Ingresos</th>
                <th class="px-4 py-2 text-right">Gastos</th>
                <th class="px-4 py-2 text-right">Utilidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($providersData as $provider)
                <tr class="border-t">
                    <td class="px-4 py-2 font-medium">
                        {{ $provider->name }}
                    </td>
                    <td class="px-4 py-2 text-right text-green-600">
                        ${{ number_format($provider->income_total, 2) }}
                    </td>
                    <td class="px-4 py-2 text-right text-red-600">
                        ${{ number_format($provider->expense_total, 2) }}
                    </td>
                    <td class="px-4 py-2 text-right font-semibold
                        {{ $provider->utility >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        ${{ number_format($provider->utility, 2) }}
                    </td>
                </tr>
            @endforeach

            @if ($providersData->isEmpty())
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                        No hay datos para los filtros seleccionados
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

@endsection
