<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Driver;
use App\Models\Branch;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::pluck('id','code');
        if ($branches->isEmpty()) {
            return;
        }

        Driver::updateOrCreate(['name' => 'Driver 1 - Pusat'], [
            'branch_id' => $branches['CBG-001'] ?? $branches->first(),
            'phone' => '0811111111',
            'is_active' => true,
        ]);

        Driver::updateOrCreate(['name' => 'Driver 2 - Selatan'], [
            'branch_id' => $branches['CBG-002'] ?? $branches->first(),
            'phone' => '0822222222',
            'is_active' => true,
        ]);
    }
}


