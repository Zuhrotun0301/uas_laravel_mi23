<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['name'=>'Laptop','description'=>'Laptop gaming high end'],
            ['name'=>'Kaos','description'=>'Kaos cotton nyaman dipakai'],
            ['name'=>'Snack','description'=>'Cemilan manis dan gurih'],
        ];
        foreach ($items as $item) {
            Product::create($item);
        }
    }
}
