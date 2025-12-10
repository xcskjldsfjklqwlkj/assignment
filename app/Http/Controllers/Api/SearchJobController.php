<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SearchJob;
use Illuminate\Http\Request;

class SearchJobController extends Controller
{
    /**
     * Display all search jobs.
     */
    public function index(Request $request)
    {
        $query = SearchJob::with('product');

        if ($request->has('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $jobs = $query->latest('created_at')->get();
        return response()->json($jobs);
    }

    /**
     * Display a specific search job with progress.
     */
    public function show(string $id)
    {
        $job = SearchJob::with(['product', 'product.prices'])->findOrFail($id);
        return response()->json($job);
    }

    /**
     * Get progress percentage for a search job.
     */
    public function progress(string $id)
    {
        $job = SearchJob::findOrFail($id);
        $progress = $job->total_sites > 0
            ? round(($job->completed_sites / $job->total_sites) * 100, 2)
            : 0;

        return response()->json([
            'job_id' => $job->id,
            'status' => $job->status,
            'completed_sites' => $job->completed_sites,
            'total_sites' => $job->total_sites,
            'progress_percentage' => $progress,
        ]);
    }
}
