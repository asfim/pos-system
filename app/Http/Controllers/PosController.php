<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index()
    {
        $customers = Customer::all();


        $recentSales = Sale::whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        $salesCount = $recentSales->count();

        return view('pos.index', compact('customers', 'recentSales', 'salesCount'));
    }

    public function search(Request $request)
    {
        $query = $request->q;
        $products = Product::where('name', 'LIKE', "%$query%")
            ->orWhere('code', 'LIKE', "%$query%")
            ->select('id', 'name', 'code', 'sale_price', 'stock')
            ->get();
        return response()->json($products);
    }
    public function store(Request $request)
{
    $request->validate(['name' => 'required']);
    $customer = Customer::create($request->only(['name', 'phone', 'email']));

    // POS থেকে AJAX কল হলে JSON রিটার্ন করবে
    if ($request->expectsJson()) {
        return response()->json($customer);
    }

    return redirect()->back();
}
}
