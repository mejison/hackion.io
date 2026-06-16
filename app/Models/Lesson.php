<?php

namespace App\Models;

use App\Contracts\Commentable;
use App\Services\ImageService;
use App\Traits\HasActiveFlag;
use BeyondCode\Comments\Traits\HasComments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Overtrue\LaravelFavorite\Traits\Favoriteable;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\HasTranslatableSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * @property Module $module
 */
class Lesson extends Model implements \App\Contracts\Favoriteable, Commentable
{
    use Favoriteable, HasActiveFlag, HasComments, HasFactory, HasSlug, SoftDeletes;

    protected $guarded = [];

    public static function boot()
    {
        parent::boot();

        static::created(function (self $lesson) {
            $lesson->section->reCalculateDuration();
            $lesson->module->reCalculateDuration();
        });

        static::deleted(function (self $lesson) {
            $lesson->section->reCalculateDuration();
            $lesson->module->reCalculateDuration();
        });
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public static function findBySlugOrFail(string $slug, array $columns = ['*']): Lesson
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

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function isText(): bool
    {
        return $this->type === 'text';
    }

    public function isQuiz(): bool
    {
        return $this->type === 'quiz';
    }

    public function getDurationForHumansAttribute(): string
    {
        $hours = floor($this->duration_minutes / 60);

        return $hours.' hrs '.($this->duration_minutes - $hours * 60).' min';
    }

    public function getThumbPictureAttribute(): string
    {
        return $this->picture ? resolve(ImageService::class)->getUrl(
            path: base_path($this->picture),
            width: 600,
            height: 400
        ) : '';
    }

    public function getPreviousLesson(): ?Lesson
    {
        return Lesson::query()
            ->select([
                'id',
                'slug',
                'pos',
                'section_pos' => Section::select('pos')->whereColumn('id', 'section_id')->take(1),
            ])
            ->where('module_id', $this->module_id)
            ->where('pos', '<=', $this->pos)
            ->where('id', '!=', $this->id)
            ->orderBy('section_pos')
            ->orderBy('pos', 'desc')
            ->first();
    }

    public function getNextLesson(): ?Lesson
    {
        return Lesson::query()
            ->select([
                'id',
                'slug',
                'pos',
                'section_pos' => Section::select('pos')->whereColumn('id', 'section_id')->take(1),
            ])
            ->where('module_id', $this->module_id)
            ->where('pos', '>=', $this->pos)
            ->where('id', '!=', $this->id)
            ->orderBy('section_pos')
            ->orderBy('pos')
            ->first();
    }

    public function getLastLesson(): ?Lesson
    {
        return Lesson::query()
            ->select([
                'id',
                'pos',
                'section_pos' => Section::select('pos')->whereColumn('id', 'section_id')->take(1),
            ])
            ->where('module_id', $this->module_id)
            ->orderBy('pos', 'desc')
            ->first();
    }

    public function secondsDuration(User $user): int
    {
        return session()->get(
            'lesson_remaining_seconds:'.$this->id,
            60 * $this->duration_minutes
        );
    }
}
