<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SearchJob extends Model
{
    protected $fillable = ['product_id', 'status', 'total_sites', 'completed_sites', 'error_message'];

    protected $table = 'search_jobs';

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
