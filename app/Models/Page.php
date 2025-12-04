<?php

namespace App\Models;

use App\Enums\PageType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_type',
        'reference_id',
    ];

    protected $casts = [
        'page_type' => PageType::class,
    ];

    /**
     * Get all page sections for the page.
     */
    public function pageSections(): HasMany
    {
        return $this->hasMany(PageSection::class);
    }
}
