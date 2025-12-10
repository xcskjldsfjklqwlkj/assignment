<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Jobs\FetchPriceFromSite;
use App\Models\SearchJob;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of all products with their latest prices.
     */
    public function index()
    {
        $products = Product::with([
            'prices' => function ($query) {
                $query->latest('created_at')->limit(1);
            },
            'searchJobs'
        ])->get();

        return response()->json($products);
    }

    /**
     * Store a newly created product and queue price fetching jobs.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'search_url' => 'nullable|url',
        ]);

        $product = Product::create($validated);

        // Create a search job for tracking
        $searchJob = SearchJob::create([
            'product_id' => $product->id,
            'status' => 'processing',
            'total_sites' => 4,
        ]);

        // Queue jobs for each marketplace
        $sites = ['amazon', 'ebay', 'facebook', 'temu'];
        foreach ($sites as $site) {
            FetchPriceFromSite::dispatch($product->id, $site, $searchJob->id);
        }

        return response()->json([
            'product' => $product,
            'search_job' => $searchJob,
        ], 201);
    }

    /**
     * Display a specific product with all its price history.
     */
    public function show(string $id)
    {
        $product = Product::with(['prices', 'searchJobs'])->findOrFail($id);
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'search_url' => 'sometimes|nullable|url',
        ]);

        $product->update($validated);
        return response()->json($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(null, 204);
    }
}
