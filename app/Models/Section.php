<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Section extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)
            ->orderBy('pos');
    }

    public function activeLessons(): HasMany
    {
        return $this->lessons();
    }

    public function reCalculateDuration(): void
    {
        $this->duration_minutes = Lesson::select(DB::raw('SUM(duration_minutes) as duration_minutes'))
            ->where('section_id', $this->id)
            ->first()
            ->duration_minutes;

        $this->save();
    }

    public function getDurationInHoursAttribute(): int
    {
        return round($this->duration_minutes / 60);
    }
}
