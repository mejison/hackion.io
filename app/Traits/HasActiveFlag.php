<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasActiveFlag
{
    public function scopeActive(Builder $builder): Builder
    {
        return $builder->where('active', 1);
    }
}
