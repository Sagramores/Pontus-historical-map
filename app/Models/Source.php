<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    protected $guarded = [];

    public function label(): string
    {
        return trim(($this->author ? $this->author.' — ' : '').$this->title.($this->year ? ' ('.$this->year.')' : ''));
    }
}
