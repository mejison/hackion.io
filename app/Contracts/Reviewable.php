<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Relations\HasMany;

interface Reviewable
{
    public function reviews(): HasMany;

    public function groupedReviews();
}
