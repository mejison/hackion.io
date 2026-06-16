<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    use HasFactory;

    const SLUG_GENERAL = 'general';

    const SLUG_BILLING = 'facturacion';

    protected $guarded;

    public function scopeForHome(Builder $builder): Builder
    {
        return $builder
            ->whereHas('category', function ($query) {
                $query->where('slug', Faq::SLUG_GENERAL)
                    ->where('type', Category::TYPE_FAQ);
            })
            ->orderBy('pos');
    }

    public function scopeForPricing(Builder $builder): Builder
    {
        return $builder
            ->with('category')
            ->whereHas('category', function ($query) {
                $query->where('slug', Faq::SLUG_BILLING)
                    ->where('type', Category::TYPE_FAQ);
            })
            ->orderBy('pos');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
