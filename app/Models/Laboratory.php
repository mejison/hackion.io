<?php

namespace App\Models;

use App\Contracts\Favoriteable as FavoriteableContract;
use App\Contracts\Reviewable;
use App\Services\ImageService;
use App\Traits\HasActiveFlag;
use App\Traits\HasReviews;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Overtrue\LaravelFavorite\Traits\Favoriteable;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\HasTranslatableSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * @property ?string $challenge_id
 */
class Laboratory extends Model implements FavoriteableContract, Reviewable
{
    use Favoriteable, HasActiveFlag, HasFactory, HasReviews, HasReviews, HasSlug;

    protected $guarded = [];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public static function findBySlugOrFail(string $slug, array $columns = ['*']): Laboratory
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

    public function reviews(): HasMany
    {
        return $this->hasMany(LaboratoryReview::class)->where('is_approved', 1);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(LaboratoryQuestion::class);
    }

    public static function getListFavouritedByUser(User $user): Collection
    {
        return static::query()
            ->active()
            ->with([
                'category' => function ($query) {
                    return $query->select('id', 'name');
                },
            ])
            ->whereHas('favoriters', function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            })
            ->get();
    }

    public function getThumbPictureAttribute(): string
    {
        return resolve(ImageService::class)->getUrl(
            path: base_path($this->picture),
            width: 278,
            height: 266
        );
    }

    public function getBigPictureAttribute(): string
    {
        return resolve(ImageService::class)->getUrl(
            path: base_path($this->picture),
            width: 440
        );
    }

    public function getDifficultyClassAttribute(): string
    {
        switch ($this->difficulty) {
            case 3:
                return 'progress-bars__bar--warning';
            case 4:
                return 'progress-bars__bar--danger';
            case 1:
            case 2:
            default:
                return 'progress-bars__bar--primary';
        }
    }

    public function reCalculateRatingAndVotes(): void
    {
        $this->rating = LaboratoryReview::select(DB::raw('AVG(rating) as rating'))
            ->where('laboratory_id', $this->id)
            ->where('is_approved', 1)
            ->first()
            ->rating;
        $this->votes = LaboratoryReview::query()
            ->where('laboratory_id', $this->id)
            ->where('is_approved', 1)
            ->count();

        $this->save();
    }

    public function instances(): HasMany
    {
        return $this->hasMany(LaboratoryInstance::class);
    }

    public function solved(User $user): bool
    {
        return $this->instances()
            ->where('user_id', $user->id)
            ->where('root_flag_solved', true)
            ->where('user_flag_solved', true)
            ->exists();
    }
}
