<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StaticPageCreateRequest;
use App\Http\Requests\Admin\StaticPageUpdateRequest;
use App\Models\StaticPage;

class StaticPageController extends Controller
{
    public function index()
    {
        $staticPages = StaticPage::paginate();

        return view('admin.static-page.index', compact('staticPages'));
    }

    public function create()
    {
        $staticPage = new StaticPage();

        return view('admin.static-page.create', compact(
            'staticPage',
        ));
    }

    public function store(StaticPageCreateRequest $request)
    {
        $staticPage = StaticPage::create($request->validated());

        return redirect()->to(route('admin.static-page.edit', $staticPage))
            ->with('success', 'Static page successfully created');
    }

    public function show(StaticPage $staticPage)
    {
        return redirect()->route('admin.static-page.edit', $staticPage);
    }

    public function edit(StaticPage $staticPage)
    {
        return view('admin.static-page.edit', compact(
            'staticPage',
        ));
    }

    public function update(StaticPageUpdateRequest $request, StaticPage $staticPage)
    {
        $staticPage->update([...$request->validated(), 'updated_at' => now()]);

        return redirect()->to(route('admin.static-page.index'))
            ->with('success', 'Static page updated successfully');
    }

    public function destroy(StaticPage $staticPage)
    {
        $staticPage->delete();

        return redirect()->route('admin.static-page.index')
            ->with('success', 'Static page deleted successfully');
    }
}
