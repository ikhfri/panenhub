<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with([
            'category',
            'farmer.user',
            'primaryImage',
        ])->withCount('reviews');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('farmer', function ($farmerQuery) use ($search) {
                        $farmerQuery->whereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        $stats = [
            'total' => Product::count(),
            'active' => Product::where('status', 'active')->count(),
            'draft' => Product::where('status', 'draft')->count(),
        ];

        return view('admin.products.index', compact(
            'products',
            'categories',
            'stats'
        ));
    }

    public function show(Product $product)
    {
        $product->load([
            'category',
            'farmer.user',
            'images',
            'reviews.buyer',
        ]);

        return view('admin.products.show', compact('product'));
    }

    public function activate(Product $product)
    {
        if ($product->trashed()) {
            return back()->with('error', 'Produk sudah dihapus.');
        }

        if (!$product->farmer || $product->farmer->verification_status !== 'verified') {
            return back()->with(
                'error',
                'Produk tidak dapat diaktifkan karena petani belum terverifikasi.'
            );
        }

        if ($product->status === 'active') {
            return back()->with(
                'error',
                'Produk sudah dalam status aktif.'
            );
        }

        DB::transaction(function () use ($product) {
            $oldValues = [
                'status' => $product->status,
            ];

            $product->update([
                'status' => 'active',
            ]);

            AuditLogService::record(
                'product.activated',
                $product,
                $oldValues,
                [
                    'status' => $product->status,
                ]
            );
        });

        return back()->with(
            'success',
            'Produk berhasil diaktifkan.'
        );
    }

    public function deactivate(Product $product)
    {
        if ($product->trashed()) {
            return back()->with('error', 'Produk sudah dihapus.');
        }

        if ($product->status === 'draft') {
            return back()->with(
                'error',
                'Produk sudah dalam status nonaktif.'
            );
        }

        DB::transaction(function () use ($product) {
            $oldValues = [
                'status' => $product->status,
            ];

            $product->update([
                'status' => 'draft',
            ]);

            AuditLogService::record(
                'product.deactivated',
                $product,
                $oldValues,
                [
                    'status' => $product->status,
                ]
            );
        });

        return back()->with(
            'success',
            'Produk berhasil dinonaktifkan.'
        );
    }
}
