<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OnboardingController extends Controller
{
    /**
     * Show the onboarding wizard.
     */
    public function index(Request $request)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->first();

        return Inertia::render('Onboarding/Wizard', [
            'customer' => $customer,
            'onboarding_status' => $customer?->onboarding_status ?? 'incomplete',
            'steps' => [
                ['id' => 1, 'name' => 'Company Details'],
                ['id' => 2, 'name' => 'Contact Information'],
                ['id' => 3, 'name' => 'Documents'],
                ['id' => 4, 'name' => 'Review & Submit'],
            ],
        ]);
    }

    /**
     * Save a single onboarding step to the customers table.
     */
    public function saveStep(Request $request, $step)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $step = (int) $step;

        $validated = $request->validate([
            'company_name' => 'sometimes|string|max:255',
            'tax_number' => 'sometimes|string|max:255',
            'vat_number' => 'sometimes|string|max:255',
            'address' => 'sometimes|string|max:1000',
            'city' => 'sometimes|string|max:255',
            'region' => 'sometimes|string|max:255',
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
        ]);

        $update = match ($step) {
            1 => array_intersect_key($validated, array_flip([
                'company_name', 'tax_number', 'vat_number', 'address', 'city', 'region',
            ])),
            2 => array_intersect_key($validated, array_flip([
                'name', 'phone', 'email',
            ])),
            // Step 3 — Document uploads
            3 => $request->validate([
                'documents' => 'sometimes|array|max:5',
                'documents.*' => 'file|mimes:pdf|max:10240',
            ]) ?? [],
            default => [],
        };

        // Store uploaded document files
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store("customer-docs/{$customer->id}", 'local');
                DB::table('customer_documents')->updateOrInsert(
                    ['customer_id' => $customer->id, 'document_type' => $file->getClientOriginalName()],
                    [
                        'file_path'     => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'uploaded_at'   => now(),
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]
                );
            }
        }

        if ($update) {
            $customer->update($update);
        }

        return response()->json([
            'success' => true,
            'step' => $step,
            'saved' => $update,
        ]);
    }

    /**
     * Submit the onboarding wizard.
     * Transitions onboarding_status from 'incomplete' to 'submitted'
     * (pending admin approval before it becomes 'approved').
     */
    public function submit(Request $request)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        if ($customer->onboarding_status !== 'incomplete') {
            return response()->json([
                'success' => false,
                'message' => 'Onboarding has already been submitted.',
            ], 422);
        }

        $customer->update(['onboarding_status' => 'submitted']);

        return response()->json([
            'success' => true,
            'message' => 'Onboarding submitted for review.',
            'onboarding_status' => 'submitted',
        ]);
    }
}
