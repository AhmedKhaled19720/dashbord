<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['title', 'description'];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'parent_id',
    ];

    /**
     * Get all projects for the service.
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Get all blogs for the service.
     */
    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }

    /**
     * Get all FAQs for the service.
     */
    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    /**
     * Get all service outputs for the service.
     */
    public function serviceOutputs(): HasMany
    {
        return $this->hasMany(ServiceOutput::class);
    }

    /**
     * Get all service methodology steps for the service.
     */
    public function serviceMethodology(): HasMany
    {
        return $this->hasMany(ServiceMethodology::class);
    }

    /**
     * Get all files for the service.
     */
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * Get the parent service.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'parent_id');
    }

    /**
     * Get all subservices.
     */
    public function subservices(): HasMany
    {
        return $this->hasMany(Service::class, 'parent_id');
    }

    /**
     * Check if service is a main service (has no parent).
     */
    public function isMainService(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Check if service is a subservice (has a parent).
     */
    public function isSubservice(): bool
    {
        return !is_null($this->parent_id);
    }
}
