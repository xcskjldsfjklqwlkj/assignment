<?php

namespace App\Jobs;

use App\Models\Price;
use App\Models\Product;
use App\Models\SearchJob;
use Illuminate\Support\Str;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class FetchPriceFromSite implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected int $productId,
        protected string $site,
        protected int $searchJobId,
    ) {
    }

    /**
     * Execute the job - simulate fetching price from a marketplace.
     */
    public function handle(): void
    {
        $product = Product::find($this->productId);
        $searchJob = SearchJob::find($this->searchJobId);

        if (!$product || !$searchJob) {
            return;
        }

        try {
            $priceData = $this->fetchPriceFromMarketplace($this->site, $product);

            if ($priceData) {
                Price::create([
                    'product_id' => $this->productId,
                    'source' => $this->site,
                    'price' => $priceData['price'],
                    'availability' => $priceData['availability'],
                    'condition' => $priceData['condition'],
                    'product_url' => $priceData['url'],
                ]);
            }

            $searchJob->increment('completed_sites');

            if ($searchJob->completed_sites >= $searchJob->total_sites) {
                $searchJob->update(['status' => 'completed']);
            }
        } catch (\Exception $e) {
            $searchJob->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Simulate fetching price data from a marketplace.
     * In a real app, this would scrape or call APIs.
     */
    private function fetchPriceFromMarketplace(string $site, Product $product): ?array
    {
        $sites = [
            'amazon' => ['availability' => 'In Stock', 'condition' => 'New'],
            'ebay' => ['availability' => 'Available', 'condition' => 'New/Used'],
            'facebook' => ['availability' => 'Available', 'condition' => 'Used'],
            'temu' => ['availability' => 'In Stock', 'condition' => 'New'],
        ];

        if (!isset($sites[$site])) {
            return null;
        }

        // Deterministic price based on product name + site (stable across runs)
        $hash = crc32(Str::lower($product->name . '|' . $site));
        $base = 20 + ($hash % 400); // $20 - $419
        $price = round($base + (($hash % 37) / 100), 2); // slight cents variation

        $targetUrl = $product->search_url
            ? $product->search_url
            : "https://{$site}.com/s?k=" . urlencode($product->name);

        return [
            'price' => $price,
            'availability' => $sites[$site]['availability'],
            'condition' => $sites[$site]['condition'],
            'url' => $targetUrl,
        ];
    }
}
