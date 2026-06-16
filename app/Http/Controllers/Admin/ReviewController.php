<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewUpdateRequest;

class ReviewController extends Controller
{
    public $type = 'course';

    public function __construct()
    {
        $type = collect(explode('-', request()->segment(1) ?? ''))->pop();
        $this->type = $type ?? $this->type;
    }

    private function getModel()
    {
        return app('App\\Models\\'.ucfirst($this->type).'Review');
    }

    public function index()
    {
        return view('admin.review.index');
    }

    public function edit($id)
    {
        $review = $this->getModel()->find($id);

        return view('admin.review.edit', [
            ...compact(
                'review'
            ),
            'type' => $this->type
        ]);
    }

    public function update(ReviewUpdateRequest $request, $id)
    {
        $validated = $request->validated();

        $review = $this->getModel()->find($id);

        $review->withoutTimestamps(function () use ($review, $validated) {
            $review->update($validated);
        });

        return redirect()->to(route('admin.review-'.$this->type.'.index'))
            ->with('success', 'Review updated successfully');
    }

    public function show($id)
    {
        return redirect()->to(route('admin.review.edit', $id))
            ->with('success', 'Review successfully created');
    }
}
