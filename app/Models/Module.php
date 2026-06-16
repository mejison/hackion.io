<?php

namespace App\Models;

use App\Contracts\Favoriteable as FavoriteableContract;
use App\Services\ImageService;
use App\Traits\HasActiveFlag;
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

/**
 * @property Course $course
 */
class Module extends Model implements FavoriteableContract
{
    use Favoriteable, HasActiveFlag, HasFactory, HasSlug, SoftDeletes;

    protected $guarded = [];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public static function findBySlugOrFail(string $slug, array $columns = ['*']): Module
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

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')->withTrashed();
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)
            ->orderBy('pos');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function activeLessons(): HasMany
    {
        return $this->lessons();
    }

    public function progress(): HasMany
    {
        return $this->hasMany(ModuleProgress::class);
    }

    public function scopeQueryForList(Builder $builder): Builder
    {
        return $builder
            ->select([
                'id',
                'slug',
                'title',
                'short_description',
                'category_id',
                'category_name' => Category::select('name')->whereColumn('id', 'category_id')->take(1),
                'level_id',
                'level_name' => Level::select('name')->whereColumn('id', 'level_id')->take(1),
                'picture',
                'duration_minutes',
            ])
            ->withCount('lessons')
            ->active();
    }

    public static function getList(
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
            ->when(!empty($sortBy[0]), function ($query) use ($sortBy) {
                return $query->orderBy($sortBy[0], $sortBy[1] ?? 'asc');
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
            ->paginate(12);
    }

    public static function getListForCourse(Course $course): Collection
    {
        return static::queryForList()
            ->with('lessons')
            ->where('course_id', $course->id)
            ->orderBy('level_id')
            ->get()
            ->groupBy('level_id');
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
            width: 600,
            height: 400
        );
    }

    public function getBigPictureAttribute(): string
    {
        return resolve(ImageService::class)->getUrl(
            path: base_path($this->picture),
            width: 440
        );
    }

    public function getDurationInHoursAttribute(): int
    {
        return round($this->duration_minutes / 60);
    }

    public function getDurationForHumansAttribute(): string
    {
        $hours = floor($this->duration_minutes / 60);

        return $hours.' hrs '.($this->duration_minutes - $hours * 60).' min';
    }

    public function reCalculateDuration(): void
    {
        $this->duration_minutes = Lesson::select(DB::raw('SUM(duration_minutes) as duration_minutes'))
            ->where('module_id', $this->id)
            ->first()
            ->duration_minutes;

        $this->save();
    }

    public function reCalculateProgressProperties(): void
    {
        $usersIds = $this->progress()->get()->pluck('user_id');
        $module = $this;

        $usersIds->each(function ($userId) use ($module) {
            $user = User::find($userId);
            if ($user) {
                $user->reCalculateModuleProgress($module);
            }
        });
    }
}
