<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Paginated product catalog.
     * Only active products from verified (onboarded) suppliers are shown.
     */
    public function index(Request $request)
    {
        $query = Product::where('status', 'active')
            ->whereNull('deleted_at')
            ->whereHas('supplier', function ($q) {
                $q->where('onboarding_status', 'approved')
                    ->whereNull('deleted_at');
            })
            ->with('supplier');

        // Search by name or SKU.
        if ($search = $request->string('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', '%'.$search.'%')
                    ->orWhere('name_ar', 'like', '%'.$search.'%')
                    ->orWhere('sku', 'like', '%'.$search.'%');
            });
        }

        // Filter by supplier.
        if ($supplierId = $request->integer('supplier_id')) {
            $query->where('supplier_id', $supplierId);
        }

        // Price range filter.
        if ($minPrice = $request->input('min_price')) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice = $request->input('max_price')) {
            $query->where('price', '<=', $maxPrice);
        }

        $products = $query->latest()->paginate(15)
            ->withQueryString()
            ->through(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name_en,
                'name_ar' => $p->name_ar,
                'description' => $p->description_en,
                'sku' => $p->sku,
                'price' => (float) $p->price,
                'stock_qty' => (int) $p->stock_qty,
                'unit_of_measure' => $p->unit_of_measure,
                'brand' => $p->brand,
                'status' => $p->status,
                'supplier' => $p->supplier ? [
                    'id' => $p->supplier->id,
                    'name' => $p->supplier->supplier_name,
                    'rating' => null,
                ] : null,
            ]);

        $suppliers = Supplier::where('onboarding_status', 'approved')
            ->whereNull('deleted_at')
            ->orderBy('supplier_name')
            ->get(['id', 'supplier_name']);

        return Inertia::render('Products/Index', [
            'products' => $products,
            'suppliers' => $suppliers,
            'filters' => $request->only(['search', 'supplier_id', 'min_price', 'max_price']),
        ]);
    }

    /**
     * Product detail page with variants.
     */
    public function show($id)
    {
        $product = Product::where('status', 'active')
            ->whereNull('deleted_at')
            ->where('id', $id)
            ->whereHas('supplier', function ($q) {
                $q->where('onboarding_status', 'approved')
                    ->whereNull('deleted_at');
            })
            ->with(['supplier', 'variants'])
            ->firstOrFail();

        return Inertia::render('Products/Show', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name_en,
                'name_ar' => $product->name_ar,
                'description' => $product->description_en,
                'description_ar' => $product->description_ar,
                'sku' => $product->sku,
                'barcode' => $product->barcode,
                'price' => (float) $product->price,
                'cost_price' => $product->cost_price ? (float) $product->cost_price : null,
                'stock_qty' => (int) $product->stock_qty,
                'unit_of_measure' => $product->unit_of_measure,
                'tax_class' => $product->tax_class,
                'brand' => $product->brand,
                'tags' => $product->tags,
                'status' => $product->status,
                'supplier' => $product->supplier ? [
                    'id' => $product->supplier->id,
                    'name' => $product->supplier->supplier_name,
                    'email' => $product->supplier->email,
                ] : null,
                'variants' => $product->variants->map(fn ($v) => [
                    'id' => $v->id,
                    'sku' => $v->sku,
                    'price_adjustment' => (float) $v->price_adjustment,
                    'stock_qty' => (int) $v->stock_qty,
                    'attributes' => $v->attributes_json,
                ]),
            ],
        ]);
    }
}
