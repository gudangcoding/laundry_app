<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Branch;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $kiloan = Category::firstOrCreate(['name' => 'Kiloan']);
        $satuan = Category::firstOrCreate(['name' => 'Satuan']);

        $products = [
            ['name' => 'Cuci Kiloan', 'unit' => 'kg', 'base_price' => 7000, 'category_id' => $kiloan->id],
            ['name' => 'Cuci + Setrika', 'unit' => 'kg', 'base_price' => 9000, 'category_id' => $kiloan->id],
            ['name' => 'Jas', 'unit' => 'pcs', 'base_price' => 25000, 'category_id' => $satuan->id],
        ];

        $branches = Branch::all();

        foreach ($products as $data) {
            $product = Product::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
            foreach ($branches as $branch) {
                $price = $data['base_price'];
                if ($branch->code === 'CBG-002') {
                    $price = $price + 1000;
                }
                $product->branches()->syncWithoutDetaching([
                    $branch->id => ['price' => $price, 'is_active' => true]
                ]);
            }
        }
    }
}


