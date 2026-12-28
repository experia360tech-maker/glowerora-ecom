<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GloworaCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_preview_and_repeat_import_preserve_stock_and_galleries(): void
    {
        config(['shop.currency' => 'USD']);
        $this->artisan('catalog:glowora')->assertSuccessful();
        $this->assertDatabaseCount('categories', 0);
        $vendor = User::factory()->create(['email' => 'vendor@glowerora.test', 'role' => 'vendor', 'is_active' => true]);
        $vendor->vendorProfile()->create(['business_name' => 'GLOWORA', 'status' => 'approved']);
        $this->artisan('catalog:glowora --apply')->assertSuccessful();
        $this->assertDatabaseHas('products', ['sku' => 'GLOWORA-p1', 'stock' => 48, 'price' => 94]);
        Product::where('sku', 'GLOWORA-p1')->update(['stock' => 3]);
        $this->artisan('catalog:glowora --apply')->assertSuccessful();
        $this->assertDatabaseHas('products', ['sku' => 'GLOWORA-p1', 'stock' => 3]);
        $this->assertDatabaseCount('products', 10);
        $this->assertDatabaseHas('products', ['sku' => 'GLOWORA-dj1', 'name' => 'Essence Mascara Lash Princess', 'price' => 9.99, 'stock' => 100]);
        $this->assertDatabaseCount('product_images', 18);
        $this->getJson('/api/v1/categories')->assertOk()->assertJsonCount(7, 'data');
        $this->assertDatabaseCount('categories', 17);
        $this->getJson('/api/v1/products?category=face-care')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/products?category=bath-and-body')->assertOk()->assertJsonCount(2, 'data');
        $this->getJson('/api/v1/products?category=skincare')->assertOk()->assertJsonCount(2, 'data');
        $this->getJson('/api/v1/products?category=footwear')->assertOk()->assertJsonCount(0, 'data');
    }
}
