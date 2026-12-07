<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminProductController extends Controller
{
    public function create(): View
    {
        return view('admin.products.form', [
            'categories' => Category::orderBy('name')->get(),
            'product' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedProductData($request);
        $data['image_path'] = $request->file('image')->store('products', 'public');

        $product = Product::create($data);
        $this->recordActivity($request, $product, 'product.created', 'Produk ditambahkan.');

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'categories' => Category::orderBy('name')->get(),
            'product' => $product,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedProductData($request, $product);
        $image = $request->file('image');
        $oldImagePath = $product->image_path;

        if ($image) {
            $data['image_path'] = $image->store('products', 'public');
        }

        $product->update($data);

        if ($image && $oldImagePath && ! str_starts_with($oldImagePath, 'image/')) {
            Storage::disk('public')->delete($oldImagePath);
        }

        $this->recordActivity($request, $product, 'product.updated', 'Produk diperbarui.');

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->recordActivity($request, $product, 'product.deleted', 'Produk dihapus.');
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil dihapus.');
    }

    private function validatedProductData(Request $request, ?Product $product = null): array
    {
        $skuRule = Rule::unique('products', 'sku');
        if ($product) {
            $skuRule->ignore($product->id);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:255', $skuRule],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'motif' => ['required', 'string', 'max:255'],
            'origin' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'material' => ['required', 'string', 'max:1000'],
            'fit' => ['required', 'string', 'max:255'],
            'care' => ['required', 'string', 'max:2000'],
            'sizes' => ['required'],
            'colorways' => ['required', 'string', 'max:2000'],
            'tags' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'image' => $product
                ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']
                : ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $rawSizes = $validated['sizes'];
        $sizes = is_array($rawSizes)
            ? array_values(array_unique(array_filter(array_map('trim', $rawSizes))))
            : array_values(array_unique(array_filter(array_map(
                'trim',
                preg_split('/[,;\r\n]+/', (string) $rawSizes)
            ))));

        if ($sizes === []) {
            throw ValidationException::withMessages([
                'sizes' => 'Masukkan minimal satu ukuran, misalnya S, M, L.',
            ]);
        }

        $existingColorways = collect($product?->colorways ?? [])
            ->keyBy(fn ($colorway) => mb_strtolower($colorway['name']));
        $colorways = [];
        $colorwayLines = array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', $validated['colorways'])
        ));

        foreach ($colorwayLines as $line) {
            $parts = array_map('trim', explode('|', $line, 2));
            $name = $parts[0];
            $hex = $parts[1] ?? $existingColorways->get(mb_strtolower($name))['hex'] ?? $this->colorHexForName($name);

            if ($name === '' || (isset($parts[1]) && ! preg_match('/^#[0-9a-fA-F]{6}$/', $parts[1]))) {
                throw ValidationException::withMessages([
                    'colorways' => 'Masukkan satu nama warna per baris.',
                ]);
            }

            $colorways[] = ['name' => $name, 'hex' => $hex];
        }

        if ($colorways === []) {
            throw ValidationException::withMessages([
                'colorways' => 'Masukkan minimal satu pilihan warna.',
            ]);
        }

        $category = Category::findOrFail($validated['category_id']);
        $tags = array_values(array_unique(array_filter(array_map(
            'trim',
            explode(',', $validated['tags'] ?? '')
        ))));
        $tags = array_values(array_unique(array_filter(array_merge([$category->name], $tags))));

        return [
            'category_id' => $category->id,
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name'], $product),
            'sku' => $validated['sku'] ?: null,
            'subtitle' => $validated['subtitle'] ?? null,
            'motif' => $validated['motif'],
            'origin' => $validated['origin'],
            'description' => $validated['description'],
            'material' => $validated['material'],
            'fit' => $validated['fit'],
            'care' => $validated['care'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'low_stock_threshold' => $validated['low_stock_threshold'],
            'tags' => $tags,
            'colorways' => $colorways,
            'sizes' => $sizes,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function colorHexForName(string $name): string
    {
        $name = mb_strtolower($name);
        $colorMap = [
            'hitam' => '#262322',
            'arang' => '#262322',
            'malam' => '#181818',
            'sogan' => '#8A5A36',
            'cokelat' => '#8A5A36',
            'tanah' => '#8A5A36',
            'terakota' => '#A64B2A',
            'indigo' => '#1B2E4B',
            'nila' => '#1F3A52',
            'biru' => '#1F3A52',
            'putih' => '#D8CFC2',
            'gading' => '#D8CFC2',
            'krem' => '#D8CFC2',
            'pasir' => '#C9B79C',
            'merah' => '#CC3344',
            'hijau' => '#2F6B4F',
            'kuning' => '#E0B323',
            'abu' => '#808080',
        ];

        foreach ($colorMap as $keyword => $hex) {
            if (str_contains($name, $keyword)) {
                return $hex;
            }
        }

        return '#8A5A36';
    }

    private function uniqueSlug(string $name, ?Product $product): string
    {
        $baseSlug = Str::slug($name) ?: 'produk';
        $slug = $baseSlug;
        $suffix = 2;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($product, fn ($query) => $query->where('id', '!=', $product->id))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return $slug;
    }

    private function recordActivity(Request $request, Product $product, string $action, string $description): void
    {
        AuditLog::create([
            'action' => $action,
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'description' => $description.' '.$product->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
