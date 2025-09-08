<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::updateOrCreate(
            ['code' => 'CBG-001'],
            [
                'name' => 'Cabang Pusat',
                'phone' => '0800000001',
                'email' => 'pusat@example.com',
                'address' => 'Jl. Utama No. 1',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '10000',
                'is_active' => true,
            ]
        );

        Branch::updateOrCreate(
            ['code' => 'CBG-002'],
            [
                'name' => 'Cabang Selatan',
                'phone' => '0800000002',
                'email' => 'selatan@example.com',
                'address' => 'Jl. Selatan No. 2',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40100',
                'is_active' => true,
            ]
        );
    }
}


