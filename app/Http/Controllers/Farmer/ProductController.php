<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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

        $this->normalizeImageUrls($request);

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
            'image_urls' => ['nullable', 'array', 'max:5'],
            'image_urls.*' => ['url:http,https', 'max:2048'],
        ]);

        $this->ensureImageLimit($request);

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
        $imageUrls = $validated['image_urls'] ?? [];

        DB::transaction(function () use ($validated, $farmer, $images, $imageUrls) {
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

            $this->attachImages($product, $images, $imageUrls);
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

        $this->normalizeImageUrls($request);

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
            'image_urls' => ['nullable', 'array', 'max:5'],
            'image_urls.*' => ['url:http,https', 'max:2048'],
        ]);

        $this->ensureImageLimit($request);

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
        $imageUrls = $validated['image_urls'] ?? [];

        DB::transaction(function () use ($validated, $product, $images, $imageUrls) {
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

            $this->attachImages($product, $images, $imageUrls);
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

    /**
     * Turn the "one URL per line" textarea into an array of URLs.
     */
    private function normalizeImageUrls(Request $request): void
    {
        $rawUrls = $request->input('image_urls');

        if (! is_string($rawUrls)) {
            return;
        }

        $request->merge([
            'image_urls' => collect(preg_split('/\r\n|\r|\n/', $rawUrls))
                ->map(fn (string $url): string => trim($url))
                ->filter()
                ->values()
                ->all(),
        ]);
    }

    private function ensureImageLimit(Request $request): void
    {
        $totalImages = count($request->file('images', [])) + count($request->input('image_urls', []));

        if ($totalImages > 5) {
            throw ValidationException::withMessages([
                'images' => 'Total gambar (file dan URL) maksimal 5 per penyimpanan.',
            ]);
        }
    }

    /**
     * Store uploaded files and external image URLs as product images.
     *
     * @param  array<int, UploadedFile>  $files
     * @param  array<int, string>  $urls
     */
    private function attachImages(Product $product, array $files, array $urls): void
    {
        $imagePaths = array_merge(
            array_map(fn (UploadedFile $file): string => $file->store('products', 'public'), $files),
            $urls,
        );

        $hasPrimaryImage = $product->images()->where('is_primary', true)->exists();
        $nextSortOrder = ($product->images()->max('sort_order') ?? -1) + 1;

        foreach ($imagePaths as $index => $imagePath) {
            $product->images()->create([
                'image_path' => $imagePath,
                'is_primary' => ! $hasPrimaryImage && $index === 0,
                'sort_order' => $nextSortOrder + $index,
            ]);
        }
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
            $slug = $baseSlug.'-'.$counter++;
        }

        return $slug;
    }
}
