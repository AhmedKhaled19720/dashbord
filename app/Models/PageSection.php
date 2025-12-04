<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'section_key',
        'data',
        'order',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    /**
     * Get the page that owns the page section.
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
