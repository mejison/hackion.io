<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'rating',
        'body',
    ];

    protected $with = ['course'];

    public static function boot()
    {
        parent::boot();

        static::created(function (self $review) {
            $review->course->reCalculateRatingAndVotes();
        });

        static::deleted(function (self $review) {
            $review->course->reCalculateRatingAndVotes();
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')
            ->withTrashed();
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function scopeForList(Builder $builder): Builder
    {
        return $builder
            ->with('author')
            ->orderBy('id', 'desc');
    }
}
