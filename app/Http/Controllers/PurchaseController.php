<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $purchases = PurchaseItem::with('product', 'purchase')
                    ->latest()
                    ->paginate(10); // Pagination, 10 per page

    $suppliers = Supplier::all();

    return view('purchase.create', compact('purchases', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'items' => 'required|array',
        'supplier_id' => 'nullable|exists:suppliers,id'
    ]);

    DB::beginTransaction();
    try {
        $purchase = Purchase::create([
            'supplier_id' => $request['supplier_id'] ?? null,
            'total_amount' => collect($request->items)->sum('total')
        ]);

        foreach ($request->items as $item) {
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $item['id'],
                'quantity' => $item['qty'],
                'price' => $item['price'],
                'total' => $item['qty'] * $item['price']
            ]);

            // Stock increase
            $product = Product::find($item['id']);
            $product->increment('stock', $item['qty']);
        }

        DB::commit();
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 400);
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        //
    }
}
