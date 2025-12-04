<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class File extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['alt'];

    protected $fillable = [
        'fileable_type',
        'fileable_id',
        'type',
        'path',
        'file_url',
        'alt',
        'disk',
        'original_name',
        'uploaded_by',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    /**
     * Get the parent fileable model (morphTo).
     */
    public function fileable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user who uploaded the file
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the full URL of the file
     */
    public function getUrlAttribute(): string
    {
        $disk = $this->disk ?: 'public';
        return \Storage::disk($disk)->url($this->path);
    }

    /**
     * Get the full path of the file
     */
    public function getFullPathAttribute(): string
    {
        $disk = $this->disk ?: 'public';
        return \Storage::disk($disk)->path($this->path);
    }
}
