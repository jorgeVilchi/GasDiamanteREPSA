<?php
namespace Database\Seeders;

use App\Models\Provider;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providers = [
            'Proveedor A',
            'Proveedor B',
            'Proveedor C',
            'Proveedor D',
            'Proveedor E',
        ];

        foreach ($providers as $name) {
            Provider::create([
                'name' => $name
            ]);
        }
    }
}
