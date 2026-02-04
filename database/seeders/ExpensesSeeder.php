<?php
namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Provider;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $providers = Provider::all();

        foreach ($providers as $provider) {
            Expense::factory()->count(6)->create([
                'provider_id' => $provider->id
            ]);
        }
    }
}
