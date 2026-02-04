@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Editar Gasto</h1>

<form method="POST" action="{{ route('expenses.update', $expense) }}"
      class="bg-white p-6 rounded shadow max-w-lg">
    @csrf
    @method('PUT')

    @include('expenses.partials.form')

    <div class="flex justify-end">
        <button class="bg-red-600 text-white px-4 py-2 rounded">
            Actualizar
        </button>
    </div>
</form>

@endsection
