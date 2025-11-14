<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Apply auth middleware
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of products
     */
    public function index()
    {
        $product_list = Product::orderBy('id', 'DESC')->paginate(10);
        return view('products.index', ['product_list' => $product_list]);
    }

    /**
     * Show form for creating a new product
     */
    public function create()
    {
        return view('products.index');
    }

    /**
     * Store a newly created product in database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required',
            'name_kh' => 'required',
            'category_id' => 'required|integer',
            'qty' => 'required|integer',
            'unit_price' => 'required|numeric',
            'discount' => 'nullable|numeric',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                        ->with('success', 'Product created successfully.');
    }

    /**
     * Show form for editing a product
     */
    public function edit($id)
    {
        $oneItem = Product::findOrFail($id);
        return view('products.edit', ['oneItem' => $oneItem]);
    }

    /**
     * Update a product in database
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name_en' => 'required',
            'name_kh' => 'required',
            'category_id' => 'required|integer',
            'qty' => 'required|integer',
            'unit_price' => 'required|numeric',
            'discount' => 'nullable|numeric',
        ]);

        $oneItem = Product::findOrFail($id);
        $oneItem->update($request->all());

        return redirect()->route('products.index', $id)
                        ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete a product
     */
    public function destroy($id)
    {
        DB::table('products')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Product deleted successfully.');
    }
}
