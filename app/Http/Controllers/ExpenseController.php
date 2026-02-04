<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Provider;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $providerId = $request->input('provider_id');
        $from = $request->input('from');
        $to = $request->input('to');

        $providers = Provider::orderBy('name')->get();

        $expenses = Expense::with('provider')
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

        return view('expenses.index', compact(
            'expenses',
            'providers',
            'providerId',
            'from',
            'to'
        ));
    }

    public function create()
    {
        $providers = Provider::orderBy('name')->get();
        return view('expenses.create', compact('providers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'amount' => 'required|numeric|min:0',
            'concept' => 'required|string',
            'date' => 'required|date',
        ]);

        Expense::create($request->all());

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Gasto registrado correctamente');
    }

    public function edit(Expense $expense)
    {
        $providers = Provider::orderBy('name')->get();
        return view('expenses.edit', compact('expense', 'providers'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'amount' => 'required|numeric|min:0',
            'concept' => 'required|string',
            'date' => 'required|date',
        ]);

        $expense->update($request->all());

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Gasto actualizado correctamente');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Gasto eliminado correctamente');
    }
}
