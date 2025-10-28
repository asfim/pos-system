<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
  public function index()
{
    $customers = Customer::with('sales')->get();
    return view('customers.index', compact('customers'));
}


    public function store(Request $request)
{
    $request->validate(['name' => 'required']);

    $customer = Customer::create($request->only(['name', 'phone', 'email']));

    // POS থেকে AJAX কল হলে JSON রিটার্ন করবে
    if ($request->expectsJson()) {
        return response()->json($customer);
    }

    return redirect()->back()->with('success', 'Customer added!');
}
}
