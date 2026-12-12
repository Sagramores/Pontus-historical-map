<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Region extends Model
{
    protected $guarded = [];

    protected $casts = ['name' => 'array', 'lat' => 'float', 'lng' => 'float'];

    public function parent(): BelongsTo { return $this->belongsTo(Region::class, 'parent_id'); }

    public function t(): string
    {
        return $this->name[app()->getLocale()] ?? $this->name['el'] ?? $this->slug;
    }
}
