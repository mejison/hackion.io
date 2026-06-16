<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaticPage extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function findBySlugOrFail(string $slug): ?StaticPage
    {
        return static::query()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public static function findBySlug(string $slug): ?StaticPage
    {
        return static::query()
            ->where('slug', $slug)
            ->first();
    }
}
