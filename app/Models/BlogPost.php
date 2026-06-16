<?php

namespace App\Models;

use App\Services\ImageService;
use App\Traits\HasActiveFlag;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class BlogPost extends Model
{
    use HasActiveFlag, HasFactory, HasSlug, SoftDeletes;

    protected $guarded = [];

    public static function findByCategoryAndSlug(string $categorySlug, string $postSlug): ?BlogPost
    {
        return static::query()
            ->whereHas('category', function ($query) use ($categorySlug) {
                return $query->where('slug', $categorySlug);
            })
            ->active()->where('slug', $postSlug)
            ->firstOrFail();
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getThumbPictureAttribute(): string
    {
        return resolve(ImageService::class)->getUrl(
            path: base_path($this->picture),
            width: 128,
            height: 136
        );
    }

    public function getBigPictureAttribute(): string
    {
        return resolve(ImageService::class)->getUrl(
            path: base_path($this->picture),
            width: 440
        );
    }
}
