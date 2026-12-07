<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_products_seed_once_and_render_in_customer_catalog(): void
    {
        $this->seed(ProductSeeder::class);
        $this->seed(ProductSeeder::class);

        $this->assertSame(6, Product::count());
        $this->assertSame(2, Category::count());
        $this->get(route('index'))->assertSee('Kemeja Camp Parang Hitam');
    }

    public function test_created_product_appears_in_customer_catalog(): void
    {
        Storage::fake('public');
        $category = Category::create([
            'name' => 'Aksesori',
            'slug' => 'aksesori',
        ]);

        $this->post(route('admin.products.store'), $this->productData($category, [
            'name' => 'Tas Batik Modern',
            'slug' => 'tas-batik-modern',
            'image' => UploadedFile::fake()->image('tas-batik.jpg'),
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Tas Batik Modern')->firstOrFail();
        Storage::disk('public')->assertExists($product->image_path);

        $this->get(route('index'))
            ->assertOk()
            ->assertSee('Tas Batik Modern')
            ->assertSee('Kawung');
    }

    public function test_product_colorways_can_be_entered_as_names_without_hex_codes(): void
    {
        $this->actingAs(User::factory()->create(), 'admin');
        Storage::fake('public');
        $this->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Masukkan satu nama warna per baris.')
            ->assertDontSee('#RRGGBB');

        $category = Category::create([
            'name' => 'Aksesori',
            'slug' => 'aksesori',
        ]);

        $this->post(route('admin.products.store'), $this->productData($category, [
            'colorways' => "Hitam Sogan\nBiru Nila",
            'image' => UploadedFile::fake()->image('produk.jpg'),
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Produk Batik Uji')->firstOrFail();
        $this->assertSame([
            ['name' => 'Hitam Sogan', 'hex' => '#262322'],
            ['name' => 'Biru Nila', 'hex' => '#1F3A52'],
        ], $product->colorways);
    }

    public function test_uploaded_product_image_url_uses_the_application_base_path(): void
    {
        $this->app['url']->forceRootUrl('http://localhost/lomba2/public');

        $product = new Product(['image_path' => 'products/example.png']);

        $this->assertSame(
            'http://localhost/lomba2/public/storage/products/example.png',
            $product->image_url
        );
    }

    public function test_product_can_be_updated_and_removed_from_customer_catalog(): void
    {
        $category = Category::create([
            'name' => 'Pakaian',
            'slug' => 'pakaian',
        ]);
        $product = Product::create($this->productData($category, [
            'slug' => 'produk-batik-uji',
            'image_path' => 'image/5.webp',
        ]));

        $this->put(route('admin.products.update', $product), $this->productData($category, [
            'name' => 'Kemeja Kawung Baru',
            'image_path' => 'image/5.webp',
        ]))->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('Kemeja Kawung Baru', $product->name);
        $this->get(route('index'))->assertSee('Kemeja Kawung Baru');

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        $this->get(route('index'))->assertDontSee('Kemeja Kawung Baru');
    }

    private function productData(Category $category, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Produk Batik Uji',
            'subtitle' => 'Produk batik untuk uji katalog.',
            'sku' => 'TEST-BATIK-01',
            'category_id' => $category->id,
            'motif' => 'Kawung',
            'origin' => 'SOLO, INDONESIA',
            'price' => 125000,
            'stock' => 8,
            'low_stock_threshold' => 2,
            'description' => 'Deskripsi produk batik uji.',
            'material' => 'Katun',
            'fit' => 'Regular fit',
            'care' => 'Cuci lembut.',
            'sizes' => 'S, M, L',
            'colorways' => "Hitam|#262626\nSogan|#8A5A36",
            'tags' => 'Koleksi Baru',
            'is_active' => '1',
        ], $overrides);
    }
}
