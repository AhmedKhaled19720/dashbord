<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class ServiceOutput extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['title', 'description'];

    protected $fillable = [
        'service_id',
        'title',
        'description',
        'number',
    ];

    /**
     * Get the service that owns the service output.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
