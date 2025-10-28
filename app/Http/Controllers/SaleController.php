<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SaleController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        //
    }

    public function sale(Request $request)
{
    $request->validate([
        'items' => 'required|array',
        'customer_id' => 'nullable|exists:customers,id',
        'discount' => 'nullable|numeric|min:0',
        'tax' => 'nullable|numeric|min:0',
        'payment_method' => 'required|in:cash,card,mixed',
        'paid' => 'required|numeric|min:0'
    ]);

    DB::beginTransaction();
    try {
        $subtotal = collect($request->items)->sum(fn($i) => $i['qty'] * $i['price']);
        $discount = $request->discount ?? 0;
        $tax = $request->tax ?? 0;
        $total = $subtotal - $discount + $tax;

        $sale = Sale::create([
            'customer_id' => $request->customer_id,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total_amount' => $total,
            'paid' => $request->paid,
            'due' => $total - $request->paid,
            'payment_method' => $request->payment_method
        ]);
        

        foreach ($request->items as $item) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['id'],
                'quantity' => $item['qty'],
                'price' => $item['price'],
                'total' => $item['qty'] * $item['price']
            ]);

            Product::find($item['id'])->decrement('stock', $item['qty']);
        }

        DB::commit();
        return response()->json(['success' => true, 'invoice_id' => $sale->id]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 400);
    }
}


}
