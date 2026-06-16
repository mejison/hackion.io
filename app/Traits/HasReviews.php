<?php

namespace App\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

trait HasReviews
{
    public function groupedReviews(): Collection
    {
        $initial = collect()->range(1, 5)->combine([0, 0, 0, 0, 0]);
        $reviews = $this->reviews()
            ->select('rating', DB::raw('count(*) as cnt'))
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->pluck('cnt', 'rating');

        return $reviews->union($initial->diffKeys($reviews))->sortKeysDesc();
    }
}
