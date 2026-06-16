<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaboratoryReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'rating',
        'body',
    ];

    protected $with = ['laboratory'];

    public static function boot()
    {
        parent::boot();

        static::created(function (self $review) {
            $review->laboratory->reCalculateRatingAndVotes();
        });

        static::deleted(function (self $review) {
            $review->laboratory->reCalculateRatingAndVotes();
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function laboratory(): BelongsTo
    {
        return $this->belongsTo(Laboratory::class);
    }

    public function scopeForList(Builder $builder): Builder
    {
        return $builder
            ->with('author')
            ->orderBy('id', 'desc');
    }
}
