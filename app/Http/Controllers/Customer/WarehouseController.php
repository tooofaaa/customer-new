<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\WarehouseBooking;
use App\Models\WarehouseZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class WarehouseController extends Controller
{
    /**
     * Available zones + the customer's bookings.
     */
    public function index(Request $request)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $zones = WarehouseZone::active()->orderBy('name')->get()->map(fn ($z) => [
            'id' => $z->id,
            'name' => $z->name,
            'location' => $z->location,
            'total_capacity_m2' => (int) $z->total_capacity_m2,
            'available_capacity_m2' => (int) $z->available_capacity_m2,
            'rate_per_m2_day' => (float) $z->rate_per_m2_day,
            'min_size_m2' => (int) $z->min_size_m2,
            'features' => $z->features_json ?? [],
            'is_active' => (bool) $z->is_active,
        ]);

        $bookings = WarehouseBooking::forCustomer($customer->id)
            ->with('zone')
            ->latest()
            ->get()
            ->map(fn ($b) => [
                'id' => $b->id,
                'zone_name' => $b->zone->name ?? null,
                'size_m2' => (int) $b->size_m2,
                'start_date' => $b->start_date,
                'end_date' => $b->end_date,
                'status' => $b->status,
                'total_cost' => (float) $b->total_cost,
                'requirements' => $b->requirements_json ?? [],
                'created_at' => $b->created_at,
            ]);

        return Inertia::render('Warehouse/Index', [
            'zones' => $zones,
            'bookings' => $bookings,
        ]);
    }

    /**
     * Submit a warehouse booking (status = pending).
     */
    public function book(Request $request)
    {
        $validated = $request->validate([
            'zone_id' => 'required|integer|exists:warehouse_zones,id',
            'size_m2' => 'required|numeric|min:1',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after:start_date',
            'requirements' => 'sometimes|array',
        ]);

        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $zone = WarehouseZone::where('id', $validated['zone_id'])
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->firstOrFail();

        $sizeM2 = (float) $validated['size_m2'];

        if ($sizeM2 < (float) $zone->min_size_m2) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum booking size is '.(float) $zone->min_size_m2.' m².',
            ], 422);
        }

        if ($sizeM2 > (float) $zone->available_capacity_m2) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough capacity in this zone.',
            ], 422);
        }

        $days = (float) max(1, strtotime($validated['end_date']) - strtotime($validated['start_date'])) / 86400;
        $totalCost = bcdiv(bcmul((string) $sizeM2, (string) $zone->rate_per_m2_day, 4), '1', 2);
        $totalCost = (float) $totalCost; // simplified: rate * size (per day booking model)

        $booking = WarehouseBooking::create([
            'zone_id' => (int) $zone->id,
            'requester_type' => 'customer',
            'customer_id' => $customer->id,
            'size_m2' => (int) $sizeM2,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'pending',
            'total_cost' => $totalCost,
            'requirements_json' => $validated['requirements'] ?? [],
            'admin_notes' => null,
            'confirmed_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Warehouse booking submitted.',
            'booking_id' => $booking->id,
            'status' => 'pending',
        ]);
    }
}
