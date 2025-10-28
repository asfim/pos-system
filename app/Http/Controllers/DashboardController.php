<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'productCount' => Product::count(),
            'totalSales' => Sale::sum('total_amount'),
            'customerCount' => Customer::count(),
            'supplierCount' => Supplier::count(),
            'totaldue' => Sale::sum('due')
        ]);
    }
}
