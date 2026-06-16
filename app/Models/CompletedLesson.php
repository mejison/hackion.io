<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read User $user
 * @property-read Lesson $lesson
 */
class CompletedLesson extends Model
{
    protected $fillable = ['lesson_id', 'answer'];

    protected $casts = ['answer' => 'array'];

    public static function boot()
    {
        parent::boot();

        static::created(function (CompletedLesson $model) {
            $model->user->reCalculateModuleProgress($model->lesson->module);
            $model->user->reCalculateCourseProgress($model->lesson->module->course);
        });

        static::deleted(function (CompletedLesson $model) {
            $model->user->reCalculateModuleProgress($model->lesson->module);
            $model->user->reCalculateCourseProgress($model->lesson->module->course);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
