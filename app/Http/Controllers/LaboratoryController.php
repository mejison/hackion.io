<?php

namespace App\Http\Controllers;

use App\Models\Laboratory;
use Illuminate\Http\Response;

class LaboratoryController extends Controller
{
    public function index()
    {
        return view('frontend.laboratories.index');
    }

    public function show($slug)
    {
        $laboratory = Laboratory::query()->active()->where('slug', $slug)->first();

        abort_if(!$laboratory, Response::HTTP_NOT_FOUND);

        $instance = null;
        $favorited = false;
        if (auth()->id()) {
            $instance = $laboratory->instances()
                ->where('user_id', auth()->id())
                ->first();
            $favorited = $laboratory->hasBeenFavoritedBy(auth()->user());
        }

        return view('frontend.laboratories.show', compact('laboratory', 'instance', 'favorited'));
    }
}
