<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function daily()
    {
        $date = request('date', today()->toDateString());
        $sales = Sale::with('customer')
            ->whereDate('created_at', $date)
            ->latest()
            ->get();

        $totalSales = $sales->sum('total_amount');
        $totalDiscount = $sales->sum('discount');
        $totalTax = $sales->sum('tax');
        $totaldue = Sale::sum('due');

        return view('reports.daily', compact('sales', 'totalSales', 'totalDiscount', 'totalTax', 'date','totaldue'));
    }

    public function stock()
    {
        $lowStockThreshold = 10; // কম স্টকের লিমিট

        $products = Product::with('category', 'unit')
            ->when(request('low_stock'), function ($query) use ($lowStockThreshold) {
                return $query->where('stock', '<', $lowStockThreshold);
            })
            ->orderBy('stock', 'asc')
            ->get();

        return view('reports.stock', compact('products', 'lowStockThreshold'));
    }

    public function productRank()
    {
        $startDate = request('start_date', now()->subDays(30)->toDateString());
        $endDate = request('end_date', today()->toDateString());

        $products = Product::withSum([
            'saleItems as total_sold' => 'quantity'
        ], 'quantity')
        ->withSum([
            'saleItems as total_revenue' => 'total'
        ], 'total')
        ->orderBy('total_sold', 'desc')
        ->limit(20)
        ->get();

        return view('reports.product_rank', compact('products', 'startDate', 'endDate'));
    }
}
