<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class Faq extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['question', 'answer'];

    protected $fillable = [
        'service_id',
        'question',
        'answer',
    ];

    /**
     * Get the service that owns the FAQ.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
