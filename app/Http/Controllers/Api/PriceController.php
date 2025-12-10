<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Price;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    /**
     * Display all prices, optionally filtered by product.
     */
    public function index(Request $request)
    {
        $query = Price::with('product');

        if ($request->has('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->has('source')) {
            $query->where('source', $request->source);
        }

        $prices = $query->latest('created_at')->get();
        return response()->json($prices);
    }

    /**
     * Store a new price record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'source' => 'required|in:amazon,ebay,facebook,temu',
            'price' => 'required|numeric|min:0',
            'availability' => 'sometimes|string',
            'condition' => 'sometimes|string',
            'product_url' => 'sometimes|nullable|url',
        ]);

        $price = Price::create($validated);
        return response()->json($price, 201);
    }

    /**
     * Display a specific price record.
     */
    public function show(string $id)
    {
        $price = Price::with('product')->findOrFail($id);
        return response()->json($price);
    }

    /**
     * Update a price record.
     */
    public function update(Request $request, string $id)
    {
        $price = Price::findOrFail($id);

        $validated = $request->validate([
            'price' => 'sometimes|numeric|min:0',
            'availability' => 'sometimes|string',
            'condition' => 'sometimes|string',
            'product_url' => 'sometimes|nullable|url',
        ]);

        $price->update($validated);
        return response()->json($price);
    }

    /**
     * Remove a price record.
     */
    public function destroy(string $id)
    {
        $price = Price::findOrFail($id);
        $price->delete();
        return response()->json(null, 204);
    }
}
