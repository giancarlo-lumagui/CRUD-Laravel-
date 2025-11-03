<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;


class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::all();
        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Products::findOrFail(($id));
        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }   


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required',
            'quantity' => 'required|integer'
        ]);

        $product = Products::findOrFail($id);
        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Products::destroy($id);
        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }
}
