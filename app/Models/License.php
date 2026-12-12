<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    protected $guarded = [];

    protected $casts = ['name' => 'array', 'is_open' => 'boolean'];

    public function t(string $f = 'name'): string
    {
        $v = $this->{$f};

        return $v[app()->getLocale()] ?? $v['el'] ?? $this->code;
    }
}
