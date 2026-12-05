<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SupplierController extends Controller
{
    /**
     * Supplier profile page with their product catalog, reviews and policies.
     */
    public function show(Request $request, $id)
    {
        $supplier = Supplier::where('id', $id)
            ->where('onboarding_status', 'approved')
            ->whereNull('deleted_at')
            ->firstOrFail();

        $products = Product::where('status', 'active')
            ->whereNull('deleted_at')
            ->where('supplier_id', $supplier->id)
            ->latest()
            ->paginate(12)
            ->withQueryString()
            ->through(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name_en,
                'sku' => $p->sku,
                'price' => (float) $p->price,
                'stock_qty' => (int) $p->stock_qty,
                'unit_of_measure' => $p->unit_of_measure,
            ]);

        return Inertia::render('Suppliers/Show', [
            'supplier' => [
                'id' => $supplier->id,
                'name' => $supplier->supplier_name,
                'email' => $supplier->email,
                'phone' => $supplier->phone,
                'address' => $supplier->address,
                'city' => $supplier->city,
                'region' => $supplier->region,
                'vat_number' => $supplier->vat_number,
                'cr_number' => $supplier->cr_number,
                'onboarding_status' => $supplier->onboarding_status,
                'status' => $supplier->status,
                'logo_url' => $supplier->logo_url,
                'website_url' => $supplier->website_url,
            ],
            'products' => $products,
            'reviews' => [], // No reviews table in shared schema; placeholder for future.
            'policies' => [
                'returns' => '14-day return policy for unused items.',
                'shipping' => 'Standard shipping within 3 business days.',
                'warranty' => 'Supplier warranty terms apply per product.',
            ],
        ]);
    }
}
