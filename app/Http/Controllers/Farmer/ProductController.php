<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $farmer = $request->user()->farmerProfile;

        $products = $farmer->products()
            ->with('primaryImage', 'category')
            ->latest()
            ->paginate(10);

        return view('farmer.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('farmer.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $farmer = $request->user()->farmerProfile;

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'gt:0'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'active'])],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if (
            $validated['status'] === 'active' &&
            $farmer->verification_status !== 'verified'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => 'Akun toko harus terverifikasi untuk menerbitkan produk.',
                ]);
        }

        $images = $request->file('images', []);

        DB::transaction(function () use ($validated, $farmer, $images) {
            $product = $farmer->products()->create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $this->generateSlug($validated['name']),
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'unit' => $validated['unit'],
                'stock' => $validated['stock'],
                'status' => $validated['status'],
            ]);

            foreach ($images as $index => $image) {
                $path = $image->store('products', 'public');

                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        });

        return redirect()
            ->route('farmer.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Product $product)
    {
        $this->authorizeProduct($request, $product);

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $product->load('images');

        return view('farmer.products.edit', compact(
            'product',
            'categories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($request, $product);

        $farmer = $request->user()->farmerProfile;

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'gt:0'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'active'])],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if (
            $validated['status'] === 'active' &&
            $farmer->verification_status !== 'verified'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => 'Akun toko harus terverifikasi untuk menerbitkan produk.',
                ]);
        }

        $images = $request->file('images', []);

        DB::transaction(function () use ($validated, $product, $images) {
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $this->generateSlug(
                    $validated['name'],
                    $product->id
                ),
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'unit' => $validated['unit'],
                'stock' => $validated['stock'],
                'status' => $validated['status'],
            ]);

            $lastSortOrder = $product->images()->max('sort_order') ?? -1;

            foreach ($images as $index => $image) {
                $path = $image->store('products', 'public');

                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $product->images()->count() === 0,
                    'sort_order' => $lastSortOrder + $index + 1,
                ]);
            }
        });

        return redirect()
            ->route('farmer.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product)
    {
        $this->authorizeProduct($request, $product);

        $product->delete();

        return redirect()
            ->route('farmer.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function authorizeProduct(Request $request, Product $product): void
    {
        abort_unless(
            $product->farmer_id === $request->user()->farmerProfile?->id,
            403,
            'Kamu tidak memiliki akses ke produk ini.'
        );
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
