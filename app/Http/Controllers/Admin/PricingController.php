<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationSettings;
use App\Models\Doctor;
use App\Models\DoctorPricingOverride;
use App\Models\PricingDiscount;
use App\Models\PricingHistory;
use App\Models\ServicePackage;
use App\Models\ServicePricing;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PricingController extends Controller
{
    /**
     * Display pricing management dashboard
     */
    public function index(Request $request): Response
    {
        $settings = ApplicationSettings::current();

        $services = QueryBuilder::for(ServicePricing::class)
            ->with(['doctorOverrides', 'appointmentTypes'])
            ->withCount('pricingHistory')
            ->allowedFilters([
                AllowedFilter::partial('search', 'service_name'),
                AllowedFilter::exact('service_category'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('requires_room'),
                AllowedFilter::exact('requires_anesthesia'),
            ])
            ->allowedSorts(['service_name', 'base_price', 'service_category', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate($request->get('per_page', 20))
            ->withQueryString();

        $packages = ServicePackage::active()->get();
        $discounts = PricingDiscount::active()->get();

        $stats = [
            'total_services' => ServicePricing::count(),
            'active_services' => ServicePricing::active()->count(),
            'total_packages' => ServicePackage::count(),
            'active_discounts' => PricingDiscount::available()->count(),
            'doctor_overrides' => DoctorPricingOverride::active()->count(),
        ];

        return Inertia::render('Admin/Pricing/Index', [
            'services' => $services,
            'packages' => $packages,
            'discounts' => $discounts,
            'stats' => $stats,
            'settings' => $settings,
            'filters' => $request->only(['filter', 'sort', 'per_page']),
        ]);
    }

    /**
     * Show create service pricing form
     */
    public function create(): Response
    {
        $settings = ApplicationSettings::current();

        return Inertia::render('Admin/Pricing/Create', [
            'settings' => $settings,
            'categories' => $this->getServiceCategories(),
        ]);
    }

    /**
     * Store new service pricing
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_code' => 'required|string|max:50|unique:service_pricing,service_code',
            'service_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'service_category' => 'required|in:consultation,procedure,surgery,delivery,emergency,hospitalization,imaging,laboratory,other',
            'base_price' => 'required|numeric|min:0',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'currency' => 'required|string|size:3',
            'duration_minutes' => 'nullable|integer|min:1',
            'requires_room' => 'boolean',
            'requires_anesthesia' => 'boolean',
            'included_items' => 'nullable|array',
            'insurance_reimbursement_rate' => 'nullable|numeric|min:0|max:100',
            'goe_code' => 'nullable|string|max:50',
            'ebm_code' => 'nullable|string|max:50',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
            'notes' => 'nullable|string',
        ]);

        $validated['is_active'] = true;

        $service = ServicePricing::create($validated);

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Service créé avec succès');
    }

    /**
     * Show edit service pricing form
     */
    public function edit(ServicePricing $pricing): Response
    {
        $pricing->load(['doctorOverrides.doctor', 'appointmentTypes', 'pricingHistory.changedBy']);

        return Inertia::render('Admin/Pricing/Edit', [
            'service' => $pricing,
            'categories' => $this->getServiceCategories(),
            'settings' => ApplicationSettings::current(),
        ]);
    }

    /**
     * Update service pricing
     */
    public function update(Request $request, ServicePricing $pricing)
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'service_category' => 'required|in:consultation,procedure,surgery,delivery,emergency,hospitalization,imaging,laboratory,other',
            'base_price' => 'required|numeric|min:0',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'duration_minutes' => 'nullable|integer|min:1',
            'requires_room' => 'boolean',
            'requires_anesthesia' => 'boolean',
            'included_items' => 'nullable|array',
            'insurance_reimbursement_rate' => 'nullable|numeric|min:0|max:100',
            'goe_code' => 'nullable|string|max:50',
            'ebm_code' => 'nullable|string|max:50',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
            'change_reason' => 'nullable|string',
        ]);

        // Log price change if price changed
        if ($pricing->base_price != $validated['base_price']) {
            $pricing->updatePrice(
                $validated['base_price'],
                auth()->user(),
                $validated['change_reason'] ?? 'Modification manuelle'
            );
        } else {
            $pricing->update($validated);
        }

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Service mis à jour avec succès');
    }

    /**
     * Delete service pricing
     */
    public function destroy(ServicePricing $pricing)
    {
        $pricing->delete();

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Service supprimé avec succès');
    }

    /**
     * Manage doctor pricing overrides
     */
    public function doctorOverrides(): Response
    {
        $overrides = DoctorPricingOverride::with(['doctor.user', 'servicePricing'])
            ->latest()
            ->paginate(20);

        $doctors = Doctor::with('user')->get();
        $services = ServicePricing::active()->get();

        return Inertia::render('Admin/Pricing/DoctorOverrides', [
            'overrides' => $overrides,
            'doctors' => $doctors,
            'services' => $services,
        ]);
    }

    /**
     * Store doctor pricing override
     */
    public function storeDoctorOverride(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'service_pricing_id' => 'required|exists:service_pricing,id',
            'custom_price' => 'required|numeric|min:0',
            'custom_vat_rate' => 'nullable|numeric|min:0|max:100',
            'reason' => 'nullable|string',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
        ]);

        DoctorPricingOverride::create($validated);

        return back()->with('success', 'Tarif personnalisé créé avec succès');
    }

    /**
     * Manage discounts
     */
    public function discounts(): Response
    {
        $discounts = PricingDiscount::latest()->paginate(20);

        return Inertia::render('Admin/Pricing/Discounts', [
            'discounts' => $discounts,
        ]);
    }

    /**
     * Store discount
     */
    public function storeDiscount(Request $request)
    {
        $validated = $request->validate([
            'discount_code' => 'required|string|max:50|unique:pricing_discounts,discount_code',
            'discount_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed_amount,buy_x_get_y',
            'discount_value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'applicable_services' => 'nullable|array',
            'applicable_categories' => 'nullable|array',
        ]);

        PricingDiscount::create($validated);

        return back()->with('success', 'Remise créée avec succès');
    }

    /**
     * Manage packages
     */
    public function packages(): Response
    {
        $packages = ServicePackage::latest()->paginate(20);
        $services = ServicePricing::active()->get();

        return Inertia::render('Admin/Pricing/Packages', [
            'packages' => $packages,
            'services' => $services,
        ]);
    }

    /**
     * Store package
     */
    public function storePackage(Request $request)
    {
        $validated = $request->validate([
            'package_code' => 'required|string|max:50|unique:service_packages,package_code',
            'package_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'package_type' => 'required|in:checkup,maternity,surgery,subscription,other',
            'total_price' => 'required|numeric|min:0',
            'vat_rate' => 'required|numeric|min:0|max:100',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'validity_days' => 'nullable|integer|min:1',
            'included_services' => 'required|array',
        ]);

        ServicePackage::create($validated);

        return back()->with('success', 'Package créé avec succès');
    }

    /**
     * Get pricing history
     */
    public function history(): Response
    {
        $history = PricingHistory::with(['servicePricing', 'changedBy'])
            ->latest('changed_at')
            ->paginate(50);

        return Inertia::render('Admin/Pricing/History', [
            'history' => $history,
        ]);
    }

    /**
     * Get service categories
     */
    private function getServiceCategories(): array
    {
        return [
            ['value' => 'consultation', 'label' => 'Consultation'],
            ['value' => 'procedure', 'label' => 'Procédure/Acte'],
            ['value' => 'surgery', 'label' => 'Chirurgie'],
            ['value' => 'delivery', 'label' => 'Accouchement'],
            ['value' => 'emergency', 'label' => 'Urgence'],
            ['value' => 'hospitalization', 'label' => 'Hospitalisation'],
            ['value' => 'imaging', 'label' => 'Imagerie'],
            ['value' => 'laboratory', 'label' => 'Laboratoire'],
            ['value' => 'other', 'label' => 'Autre'],
        ];
    }
}
