<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'unit')->latest()->get();
        $categories = Category::all();
        $units = Unit::all();
        return view('products.index', compact('products', 'categories', 'units'));
    }

    public function create()
    {

    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'code' => 'required|unique:products',
        'category_id' => 'required',
        'unit_id' => 'required',
        'sale_price' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
    }

    Product::create([
        'name' => $request->name,
        'code' => $request->code,
        'category_id' => $request->category_id,
        'unit_id' => $request->unit_id,
        'sale_price' => $request->sale_price,
        'image' => $imagePath
    ]);

    return redirect()->back()->with('success', 'Product Added Successfully');
}


    public function edit(Product $product)
    {
        $categories = Category::all();
        $units = Unit::all();
        return view('products.edit', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, Product $product)
{
    $product->update([
        'name' => $request->name,
        'code' => $request->code,
        'category_id' => $request->category_id,
        'unit_id' => $request->unit_id,
        'sale_price' => $request->sale_price,
    ]);

    if ($request->hasFile('image')) {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->image = $request->file('image')->store('products', 'public');
        $product->save();
    }

    return redirect()->route('products.index')->with('success', 'Updated!');
}


    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted!');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:add,reduce'
        ]);

        if ($request->type === 'add') {
            $product->increment('stock', $request->quantity);
        } else {
            if ($product->stock < $request->quantity) {
                return back()->withErrors('Not enough stock to reduce!');
            }
            $product->decrement('stock', $request->quantity);
        }

        return back()->with('success', 'Stock updated!');
    }
}
