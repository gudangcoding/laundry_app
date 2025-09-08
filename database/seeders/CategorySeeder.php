<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kiloan', 'description' => 'Cuci kiloan'],
            ['name' => 'Satuan', 'description' => 'Cuci satuan (baju, jas, dll)'],
            ['name' => 'Setrika', 'description' => 'Jasa setrika'],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(['name' => $data['name']], $data);
        }
    }
}


