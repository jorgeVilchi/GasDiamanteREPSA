<?php
namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;

class UtilityController extends Controller
{
    public function index(Request $request)
    {
        // Filtros
        $providerId = $request->input('provider_id');
        $from = $request->input('from');
        $to = $request->input('to');

        // Proveedores (para el select)
        $providers = Provider::orderBy('name')->get();

        // Query base con relaciones y filtros
        $providersData = Provider::with([
            'incomes' => function ($query) use ($from, $to) {
                if ($from) {
                    $query->whereDate('date', '>=', $from);
                }
                if ($to) {
                    $query->whereDate('date', '<=', $to);
                }
            },
            'expenses' => function ($query) use ($from, $to) {
                if ($from) {
                    $query->whereDate('date', '>=', $from);
                }
                if ($to) {
                    $query->whereDate('date', '<=', $to);
                }
            }
        ])
        ->when($providerId, function ($query) use ($providerId) {
            $query->where('id', $providerId);
        })
        ->get();

        // Totales globales
        $totalIncomes = 0;
        $totalExpenses = 0;

        $providersData->each(function ($provider) use (&$totalIncomes, &$totalExpenses) {
            $provider->income_total = $provider->incomes->sum('amount');
            $provider->expense_total = $provider->expenses->sum('amount');
            $provider->utility = $provider->income_total - $provider->expense_total;

            $totalIncomes += $provider->income_total;
            $totalExpenses += $provider->expense_total;
        });

        $totalUtility = $totalIncomes - $totalExpenses;

        return view('utilities.index', compact(
            'providersData',
            'providers',
            'totalIncomes',
            'totalExpenses',
            'totalUtility'
        ));
    }
}
