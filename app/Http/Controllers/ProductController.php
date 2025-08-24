<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Show main page
    public function index()
    {
        $products = Product::orderByDate()->get();
        $totalSum = $products->sum('total_value');
        
        return view('products.index', compact('products', 'totalSum'));
    }

    // Store new product (Ajax)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ]);

        $product = Product::create([
            'name' => $request->name,
            'quantity' => $request->quantity,
            'price' => $request->price
        ]);

        // Save to JSON file as well
        $this->saveToJson();

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully!',
            'product' => $product->load(''),
            'total_value' => $product->total_value
        ]);
    }

    // Get all products (Ajax)
    public function getProducts()
    {
        $products = Product::orderByDate()->get();
        $totalSum = $products->sum('total_value');

        return response()->json([
            'products' => $products,
            'total_sum' => $totalSum
        ]);
    }

    // Update product (Ajax)
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ]);

        $product->update([
            'name' => $request->name,
            'quantity' => $request->quantity,
            'price' => $request->price
        ]);

        // Save to JSON file as well
        $this->saveToJson();

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
            'product' => $product->fresh(),
            'total_value' => $product->total_value
        ]);
    }

    // Delete product (Ajax)
    public function destroy(Product $product)
    {
        $product->delete();
        
        // Save to JSON file as well
        $this->saveToJson();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully!'
        ]);
    }

    // Save all products to JSON file
    private function saveToJson()
    {
        $products = Product::orderByDate()->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'quantity' => $product->quantity,
                'price' => (float) $product->price,
                'total_value' => (float) $product->total_value,
                'created_at' => $product->created_at->toISOString(),
                'updated_at' => $product->updated_at->toISOString()
            ];
        });

        Storage::put('products/products.json', json_encode($products, JSON_PRETTY_PRINT));
    }
}