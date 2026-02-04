<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Provider;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $providerId = $request->input('provider_id');
        $from = $request->input('from');
        $to = $request->input('to');

        $providers = Provider::orderBy('name')->get();

        $incomes = Income::with('provider')
            ->when($providerId, fn ($q) =>
                $q->where('provider_id', $providerId)
            )
            ->when($from, fn ($q) =>
                $q->whereDate('date', '>=', $from)
            )
            ->when($to, fn ($q) =>
                $q->whereDate('date', '<=', $to)
            )
            ->orderBy('date', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('incomes.index', compact(
            'incomes',
            'providers',
            'providerId',
            'from',
            'to'
        ));
    }

    public function create()
    {
        $providers = Provider::orderBy('name')->get();
        return view('incomes.create', compact('providers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'amount' => 'required|numeric|min:0',
            'concept' => 'required|string',
            'date' => 'required|date',
        ]);

        Income::create($request->all());

        return redirect()
            ->route('incomes.index')
            ->with('success', 'Ingreso registrado correctamente');
    }

    public function edit(Income $income)
    {
        $providers = Provider::orderBy('name')->get();
        return view('incomes.edit', compact('income', 'providers'));
    }

    public function update(Request $request, Income $income)
    {
        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'amount' => 'required|numeric|min:0',
            'concept' => 'required|string',
            'date' => 'required|date',
        ]);

        $income->update($request->all());

        return redirect()
            ->route('incomes.index')
            ->with('success', 'Ingreso actualizado correctamente');
    }

    public function destroy(Income $income)
    {
        $income->delete();

        return redirect()
            ->route('incomes.index')
            ->with('success', 'Ingreso eliminado correctamente');
    }
}
