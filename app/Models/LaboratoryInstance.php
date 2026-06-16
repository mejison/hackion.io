<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * @property ?string $stack_name
 * @property ?Laboratory $laboratory
 * @property ?User $user
 */
class LaboratoryInstance extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'guided_answers' => 'array',
    ];

    public function laboratory(): BelongsTo
    {
        return $this->belongsTo(Laboratory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function solved(): bool
    {
        return $this->user_flag_solved && $this->root_flag_solved;
    }

    public function scopeActive(Builder $builder): Builder
    {
        return $builder
            ->where(function ($query) {
                return $query->whereNull('vm_stopped')->orWhere('vm_stopped', false);
            })
            ->where('deadline_at', '>=', now());
    }

    public static function firstActiveForUser(User $user): ?LaboratoryInstance
    {
        return static::query()
            ->where('user_id', $user->id)
            ->active()
            ->first();
    }

    /**
     * Get ids of completed laboratories by user
     *
     * @param  array  $ids
     */
    public static function completedForUser(User $user, Collection $ids): array
    {
        return static::query()
            ->where('user_id', $user->id)
            ->whereIn('laboratory_id', $ids)
            ->where('user_flag_solved', 1)
            ->where('root_flag_solved', 1)
            ->pluck('laboratory_id')
            ->toArray();
    }
}
