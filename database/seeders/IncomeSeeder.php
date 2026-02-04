<?php
namespace Database\Seeders;

use App\Models\Income;
use App\Models\Provider;
use Illuminate\Database\Seeder;

class IncomeSeeder extends Seeder
{
    public function run(): void
    {
        $providers = Provider::all();

        foreach ($providers as $provider) {
            Income::factory()->count(6)->create([
                'provider_id' => $provider->id
            ]);
        }
    }
}
