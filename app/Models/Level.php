<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Level extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'active'];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public static function forCourseFilter(?int $categoryId = null): Collection
    {
        return static::query()
            ->withCount([
                'courses' => function ($query) use ($categoryId) {
                    return $query
                        ->active()
                        ->when(!empty($categoryId), function ($query) use ($categoryId) {
                            return $query->where('category_id', $categoryId);
                        });
                }
            ])
            ->get();
    }

    public static function forModulesFilter(?int $categoryId = null): Collection
    {
        return static::query()
            ->withCount([
                'modules' => function ($query) use ($categoryId) {
                    return $query
                        ->active()
                        ->when(!empty($categoryId), function ($query) use ($categoryId) {
                            return $query->where('category_id', $categoryId);
                        });
                }
            ])
            ->get();
    }
}
