<?php

namespace Database\Seeders;

use App\Models\ServiceCost;
use Illuminate\Database\Seeder;

class ServiceCostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serviceCosts = [
            ['name' => 'Egyéni tanácsadás (50 perc)', 'price' => 21_000],
            ['name' => 'Egyéni családállítás (1,5 óra)', 'price' => 25_000],
            ['name' => 'Családállítás', 'price' => 20_000],
            ['name' => 'Segítői részvétel', 'price' => 8_000],
        ];

        foreach ($serviceCosts as $serviceCost) {
            ServiceCost::query()->updateOrCreate(
                ['name' => $serviceCost['name']],
                ['price' => $serviceCost['price']],
            );
        }
    }
}
