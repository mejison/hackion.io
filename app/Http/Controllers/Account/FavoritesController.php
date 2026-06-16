<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\Account\ToggleFavoriteRequest;

class FavoritesController extends Controller
{
    public function index()
    {
        return view('frontend.account.favorites');
    }

    public function toggle(ToggleFavoriteRequest $request)
    {
        $parentClass = $request->input('parent');
        $parent = $parentClass::findOrFail($request->input('id'));

        auth()->user()->toggleFavorite($parent);

        return response('');
    }
}
