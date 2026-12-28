<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public const NAMES = ['Skincare', 'Makeup', 'Fragrance', 'Haircare', 'Bath and body', 'Beauty tools', 'Face care', 'Eye care', 'Lip care', 'Sunscreen', 'Organic beauty', 'Luxury beauty', "Men's grooming"];

    public function run(): void
    {
        foreach (self::NAMES as $index => $name) {
            Category::firstOrCreate(['name' => $name, 'parent_id' => null], ['sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}
