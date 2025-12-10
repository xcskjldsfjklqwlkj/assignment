<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'search_url', 'embedding'];

    protected $casts = [
        'embedding' => 'array',
    ];

    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }

    public function searchJobs(): HasMany
    {
        return $this->hasMany(SearchJob::class);
    }
}
