<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string $type
 * @property array $answer
 */
class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public const TYPE_FILL_IN_SHORT = 'fill_in_short';

    public const TYPE_FILL_IN_LONG = 'fill_in_long';

    public const TYPE_FILL_IN_ADVANCE = 'fill_in_advance';

    public const TYPE_CHOICE_MULTIPLE = 'choice_multiple';

    public const TYPE_DRAG_AND_DROP = 'drag_and_drop';

    public const TYPE_SCRIPTING = 'scripting';

    public const TYPES = [
        self::TYPE_FILL_IN_SHORT => 'Fill-in short',
        self::TYPE_FILL_IN_LONG => 'Fill-in long',
        self::TYPE_FILL_IN_ADVANCE => 'Fill-in advance',
        self::TYPE_CHOICE_MULTIPLE => 'Multiple choice',
        self::TYPE_DRAG_AND_DROP => 'Drag&Drop',
        self::TYPE_SCRIPTING => 'Scripting',
    ];

    protected $casts = [
        'answer' => 'array',
    ];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function getPositionForHumanAttribute(): int
    {
        return $this->lesson
                ->questions()
                ->where('pos', '<=', $this->pos)
                ->where('id', '!=', $this->id)
                ->count() + 1;
    }

    public function isFillIn(): bool
    {
        return in_array($this->type, [
            \App\Models\Question::TYPE_FILL_IN_SHORT,
            \App\Models\Question::TYPE_FILL_IN_LONG,
            \App\Models\Question::TYPE_FILL_IN_ADVANCE,
        ]);
    }
}
