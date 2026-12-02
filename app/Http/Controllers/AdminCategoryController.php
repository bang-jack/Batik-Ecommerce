<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedCategoryData($request);
        $category = Category::create($data);
        $this->recordActivity($request, $category, 'category.created', 'Kategori ditambahkan.');

        return redirect()->route('admin.categories.index')->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validatedCategoryData($request, $category);
        $category->update($data);
        $this->recordActivity($request, $category, 'category.updated', 'Kategori diperbarui.');

        return redirect()->route('admin.categories.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $this->recordActivity($request, $category, 'category.deleted', 'Kategori dihapus.');
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Kategori berhasil dihapus.');
    }

    private function validatedCategoryData(Request $request, ?Category $category = null): array
    {
        $nameRule = Rule::unique('categories', 'name');
        if ($category) {
            $nameRule->ignore($category->id);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', $nameRule],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'kategori';
        $slug = $baseSlug;
        $suffix = 2;

        while (
            Category::query()
                ->where('slug', $slug)
                ->when($category, fn ($query) => $query->where('id', '!=', $category->id))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return [
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ];
    }

    private function recordActivity(Request $request, Category $category, string $action, string $description): void
    {
        AuditLog::create([
            'action' => $action,
            'subject_type' => Category::class,
            'subject_id' => $category->id,
            'description' => $description.' '.$category->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
