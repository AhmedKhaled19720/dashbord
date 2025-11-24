<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterData extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'parent_id',
        'key',
        'value',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the parent master data
     */
    public function parent()
    {
        return $this->belongsTo(MasterData::class, 'parent_id');
    }

    /**
     * Get child master data
     */
    public function children()
    {
        return $this->hasMany(MasterData::class, 'parent_id');
    }

    /**
     * Get all files for this master data
     */
    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * Get or set a master data value by key
     */
    public static function get($key, $default = null)
    {
        $data = self::where('key', $key)->where('is_active', true)->first();
        return $data ? $data->value : $default;
    }

    /**
     * Set a master data value by key
     */
    public static function set($key, $value, $name = null, $description = null, $parentId = null)
    {
        $data = self::updateOrCreate(
            ['key' => $key],
            [
                'name' => $name ?? $key,
                'value' => $value,
                'description' => $description,
                'parent_id' => $parentId,
                'is_active' => true,
            ]
        );
        return $data;
    }
}

