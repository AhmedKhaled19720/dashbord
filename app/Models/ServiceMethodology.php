<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class ServiceMethodology extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['title', 'description'];

    protected $fillable = [
        'service_id',
        'title',
        'description',
        'step_number',
    ];

    /**
     * Get the service that owns the service methodology.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
