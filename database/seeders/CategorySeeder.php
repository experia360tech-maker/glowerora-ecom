<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public const TREE = [
        'Skincare' => ['Face care', 'Eye care'],
        'Makeup' => ['Lip care', 'Mascara'],
        'Haircare' => ['Hair oils'],
        'Fragrance' => ['Unisex fragrance'],
        'Bath and body' => ['Body wash', "Men's grooming"],
        'Beauty tools' => ['Facial massage'],
        'Sunscreen' => ['Facial SPF'],
    ];

    public function run(): void
    {
        $this->seedTree();
    }

    /** @return array<string, int> */
    public function seedTree(): array
    {
        $ids = [];
        $order = 1;
        foreach (self::TREE as $name => $children) {
            $parent = Category::firstOrCreate(['name' => $name, 'parent_id' => null], ['sort_order' => $order++, 'is_active' => true]);
            foreach ($children as $index => $child) {
                $ids[$child] = Category::firstOrCreate(['name' => $child, 'parent_id' => $parent->id], ['sort_order' => $index + 1, 'is_active' => true])->id;
            }
        }

        return $ids;
    }
}
