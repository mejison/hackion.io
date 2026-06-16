<?php

namespace App\Models;

use App\Traits\HasActiveFlag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\HasTranslatableSlug;
use Spatie\Sluggable\SlugOptions;

class Category extends Model
{
    use HasActiveFlag, HasSlug, SoftDeletes;

    const TYPE_BLOG = 'blog';

    const TYPE_FAQ = 'faq';

    const TYPE_LABS = 'labs';

    const TYPE_CONTENT = 'content';

    const TYPES = [self::TYPE_BLOG, self::TYPE_FAQ, self::TYPE_LABS, self::TYPE_CONTENT];

    protected $guarded = [];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public static function findBySlugOrFail(string $slug, array $columns = ['*']): ?self
    {
        $modelInstance = new static();
        $field = $modelInstance->getSlugOptions()->slugField;

        $field = in_array(HasTranslatableSlug::class, class_uses_recursive(static::class))
            ? "{$field}->{$modelInstance->getLocale()}"
            : $field;

        return static::where($field, $slug)->active()->firstOrFail($columns);
    }

    public static function forFilter(): Collection
    {
        return static::query()
            ->select('id', 'name', 'slug')
            ->active()
            ->get();
    }

    public function scopeForBlog(Builder $query): Builder
    {
        return $query->forType('blog');
    }

    public function scopeForFaq(Builder $query): Builder
    {
        return $query->forType('faq');
    }

    public function scopeForLabs(Builder $query): Builder
    {
        return $query->forType('labs');
    }

    public function scopeForContent(Builder $query): Builder
    {
        return $query->forType('content');
    }

    public function scopeForType(Builder $query, string $type): Builder
    {
        return $query
            ->active()
            ->where('type', $type);
    }

    public function scopeForHome(Builder $builder): Builder
    {
        return $builder
            ->forContent()
            ->withCount([
                'modules' => function ($query) {
                    return $query->active();
                },
            ]);
    }

    public function laboratories(): HasMany
    {
        return $this->hasMany(Laboratory::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }
}
