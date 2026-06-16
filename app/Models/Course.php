<?php

namespace App\Models;

use App\Contracts\Favoriteable as FavoriteableContract;
use App\Contracts\Reviewable;
use App\Services\ImageService;
use App\Traits\HasActiveFlag;
use App\Traits\HasReviews;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Overtrue\LaravelFavorite\Traits\Favoriteable;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\HasTranslatableSlug;
use Spatie\Sluggable\SlugOptions;

class Course extends Model implements FavoriteableContract, Reviewable
{
    use Favoriteable, HasActiveFlag, HasFactory, HasReviews, HasSlug, SoftDeletes;

    protected $guarded = [];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public static function findBySlugOrFail(string $slug, array $columns = ['*']): Course
    {
        $modelInstance = new static();
        $field = $modelInstance->getSlugOptions()->slugField;

        $field = in_array(HasTranslatableSlug::class, class_uses_recursive(static::class))
            ? "{$field}->{$modelInstance->getLocale()}"
            : $field;

        return static::where($field, $slug)->active()->firstOrFail($columns);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')->withTrashed();
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function activeModules(): HasMany
    {
        return $this->modules()->active();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CourseReview::class)->where('is_approved', 1);
    }

    public function features(): HasMany
    {
        return $this->hasMany(CourseFeature::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(CourseProgress::class);
    }

    public function scopeQueryForList(Builder $builder): Builder
    {
        return $builder
            ->select([
                'id',
                'slug',
                'title',
                'category_id',
                'category_name' => Category::select('name')->whereColumn('id', 'category_id')->take(1),
                'level_id',
                'level_name' => Level::select('name')->whereColumn('id', 'level_id')->take(1),
                'points',
                'picture',
                'rating',
                'votes',
            ])
            ->withCount('activeModules')
            ->with([
                'favoriters' => function ($query) {
                    return $query->where('user_id', auth()->id());
                }
            ])
            ->active();
    }

    public static function getForList(
        ?int $categoryId = null,
        ?array $levels = [],
        ?string $status = 'all',
        ?array $sortBy = ['']
    ): LengthAwarePaginator {
        return static::queryForList()
            ->when(!empty($categoryId), function ($query) use ($categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->when(!empty($levels), function ($query) use ($levels) {
                return $query->whereIn('level_id', $levels);
            })
            ->when(!empty($status) && $status !== 'all', function ($query) use ($status) {
                return $query->where(function ($query) use ($status) {
                    return $query
                        ->when($status == 'unfinished', function ($query) {
                            return $query->whereDoesntHave('progress', function ($query) {
                                return $query->where('user_id', auth()->id());
                            });
                        })
                        ->when($status == 'in_progress', function ($query) {
                            return $query->orWhereHas('progress', function ($query) {
                                return $query
                                    ->where('user_id', auth()->id())
                                    ->where('progress', '<', 100);
                            });
                        })
                        ->when($status == 'completed', function ($query) {
                            return $query->orWhereHas('progress', function ($query) {
                                return $query
                                    ->where('user_id', auth()->id())
                                    ->where('progress', 100);
                            });
                        });
                });
            })
            ->when(!empty($sortBy[0]), function ($query) use ($sortBy) {
                return $query->orderBy($sortBy[0], $sortBy[1] ?? 'asc');
            })
            ->paginate(12);
    }

    public function unfinishedModule(): Collection
    {
        return $this->modules()
            ->active()
            ->whereHas('progress', function ($q) {
                $q->where('progress', '!=', 100);
            })
            ->get();
    }

    public function activeModulesWithoutProgress(): Collection
    {
        return $this->modules()
            ->active()
            ->doesntHave('progress')
            ->orderBy('level_id')
            ->get();
    }

    public static function getListFavouritedByUser(User $user): Collection
    {
        return static::queryForList()
            ->whereHas('favoriters', function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            })
            ->get();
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

    public function reCalculateRatingAndVotes(): void
    {
        $this->rating = CourseReview::select(DB::raw('AVG(rating) as rating'))
            ->where('course_id', $this->id)
            ->where('is_approved', 1)
            ->first()
            ->rating;
        $this->votes = CourseReview::query()
            ->where('course_id', $this->id)
            ->where('is_approved', 1)
            ->count();

        $this->save();
    }

    public function scopeForHome(Builder $builder): Builder
    {
        return $builder
            ->with(['category', 'level'])
            ->active()
            ->orderByDesc('created_at')
            ->limit(4);
    }
}
