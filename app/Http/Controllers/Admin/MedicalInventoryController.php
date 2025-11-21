<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryTransaction;
use App\Models\MedicalInventoryItem;
use App\Models\Supplier;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MedicalInventoryController extends Controller
{
    public function index(Request $request)
    {
        $items = QueryBuilder::for(MedicalInventoryItem::class)
            ->with('supplier')
            ->allowedFilters([
                AllowedFilter::custom('search', new SearchFilter(['name', 'reference_code', 'batch_number'])),
                AllowedFilter::exact('category'),
                AllowedFilter::exact('status'),
                AllowedFilter::exact('supplier_id'),
                AllowedFilter::scope('low_stock', 'lowStock'),
                AllowedFilter::scope('expiring_soon', 'expiringSoon'),
                AllowedFilter::scope('expired'),
            ])
            ->allowedSorts(['name', 'quantity', 'unit_price', 'expiration_date', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate($request->get('per_page', 20))
            ->withQueryString();

        $stats = [
            'total_items' => MedicalInventoryItem::count(),
            'low_stock_count' => MedicalInventoryItem::lowStock()->count(),
            'expired_count' => MedicalInventoryItem::expired()->count(),
            'expiring_soon_count' => MedicalInventoryItem::expiringSoon(30)->count(),
            'total_value' => MedicalInventoryItem::sum(DB::raw('quantity * unit_price')),
        ];

        return Inertia::render('Admin/Inventory/Index', [
            'items' => $items,
            'stats' => $stats,
            'filters' => $request->only(['filter', 'sort', 'per_page']),
        ]);
    }

    public function create()
    {
        $suppliers = Supplier::active()->orderBy('name')->get();

        $categories = [
            'medication' => 'Médicaments',
            'medical_equipment' => 'Équipements Médicaux',
            'consumables' => 'Consommables',
            'office_supplies' => 'Fournitures de Bureau',
            'other' => 'Autre',
        ];

        return Inertia::render('Admin/Inventory/Create', [
            'suppliers' => $suppliers,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'reference_code' => 'required|string|unique:medical_inventory_items,reference_code',
            'category' => 'required|in:medication,medical_equipment,consumables,office_supplies,other',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'expiration_date' => 'nullable|date|after:today',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'storage_location' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
        ]);

        $item = MedicalInventoryItem::create($validated);

        // Create initial transaction
        if ($validated['quantity'] > 0) {
            InventoryTransaction::createTransaction(
                $item->id,
                'in',
                $validated['quantity'],
                'Initial stock',
                null,
                $validated['unit_price']
            );
        }

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Article ajouté avec succès.');
    }

    public function show(MedicalInventoryItem $inventory)
    {
        $inventory->load(['supplier', 'transactions.user']);

        $recentTransactions = $inventory->transactions()
            ->with('user')
            ->latest()
            ->limit(20)
            ->get();

        return Inertia::render('Admin/Inventory/Show', [
            'item' => $inventory,
            'transactions' => $recentTransactions,
        ]);
    }

    public function edit(MedicalInventoryItem $inventory)
    {
        $suppliers = Supplier::active()->orderBy('name')->get();

        $categories = [
            'medication' => 'Médicaments',
            'medical_equipment' => 'Équipements Médicaux',
            'consumables' => 'Consommables',
            'office_supplies' => 'Fournitures de Bureau',
            'other' => 'Autre',
        ];

        return Inertia::render('Admin/Inventory/Edit', [
            'item' => $inventory,
            'suppliers' => $suppliers,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, MedicalInventoryItem $inventory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'reference_code' => 'required|string|unique:medical_inventory_items,reference_code,'.$inventory->id,
            'category' => 'required|in:medication,medical_equipment,consumables,office_supplies,other',
            'description' => 'nullable|string',
            'minimum_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'expiration_date' => 'nullable|date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'storage_location' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
        ]);

        $inventory->update($validated);

        return redirect()->route('admin.inventory.show', $inventory)
            ->with('success', 'Article mis à jour avec succès.');
    }

    public function destroy(MedicalInventoryItem $inventory)
    {
        $inventory->delete();

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Article supprimé avec succès.');
    }

    // Stock adjustment
    public function adjust(Request $request, MedicalInventoryItem $inventory)
    {
        $validated = $request->validate([
            'type' => 'required|in:in,out,adjustment,expired,return',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string',
            'reference' => 'nullable|string',
            'unit_price' => 'nullable|numeric|min:0',
        ]);

        InventoryTransaction::createTransaction(
            $inventory->id,
            $validated['type'],
            $validated['quantity'],
            $validated['reason'],
            $validated['reference'] ?? null,
            $validated['unit_price'] ?? $inventory->unit_price
        );

        return back()->with('success', 'Stock ajusté avec succès.');
    }

    // Alerts
    public function alerts()
    {
        $lowStockItems = MedicalInventoryItem::with('supplier')
            ->lowStock()
            ->get();

        $expiredItems = MedicalInventoryItem::with('supplier')
            ->expired()
            ->get();

        $expiringSoonItems = MedicalInventoryItem::with('supplier')
            ->expiringSoon(30)
            ->get();

        return Inertia::render('Admin/Inventory/Alerts', [
            'lowStockItems' => $lowStockItems,
            'expiredItems' => $expiredItems,
            'expiringSoonItems' => $expiringSoonItems,
        ]);
    }

    // Reports
    public function reports(Request $request)
    {
        $startDate = $request->start_date ?? now()->subMonth();
        $endDate = $request->end_date ?? now();

        // Stock movement report
        $transactions = InventoryTransaction::with(['inventoryItem', 'user'])
            ->betweenDates($startDate, $endDate)
            ->latest()
            ->get();

        // Inventory value by category
        $valueByCategory = MedicalInventoryItem::select(
            'category',
            DB::raw('COUNT(*) as item_count'),
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(quantity * unit_price) as total_value')
        )
            ->groupBy('category')
            ->get();

        return Inertia::render('Admin/Inventory/Reports', [
            'transactions' => $transactions,
            'valueByCategory' => $valueByCategory,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
