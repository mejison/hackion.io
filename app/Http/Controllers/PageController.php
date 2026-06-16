<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Laboratory;
use App\Models\Module;
use App\Models\StaticPage;
use App\Models\User;

class PageController extends Controller
{
    public function home()
    {
        $faqs = Faq::forHome()->get();
        $latestCourses = Course::forHome()->get();
        $categories = Category::forHome()->get();

        $count = [
            'modules' => Module::query()->active()->count(),
            'courses' => Course::query()->active()->count(),
            'labs' => Laboratory::query()->active()->count(),
        ];

        return view('frontend.pages.home', compact(
            'faqs',
            'latestCourses',
            'categories',
            'count'));
    }

    public function faq()
    {
        $faqArticles = Faq::with('category')
            ->get()
            ->groupBy('category.name')
            ->sort();

        return view('frontend.pages.faq', compact('faqArticles'));
    }

    public function legal()
    {
        $page = StaticPage::findBySlugOrFail('legal');

        return view('frontend.pages.static', compact('page'));
    }

    public function privacy()
    {
        $page = StaticPage::findBySlugOrFail('privacy');

        return view('frontend.pages.static', compact('page'));
    }

    public function ranking()
    {
        $users = User::forRanking()->get();

        $authUserRanking = auth()->user();

        if ($authUserRanking) {
            $userPos = array_search($authUserRanking->id, array_column($users->toArray(), 'id'));
            $authUserRanking = $users[$userPos];
            $authUserRanking->setAttribute('position', $userPos + 1);

            if ($authUserRanking->position <= config('constants.ranking_number')) {
                $authUserRanking = null;
            }
        }

        $records = $users->take(config('constants.ranking_number'));

        return view('frontend.pages.ranking', compact('records', 'authUserRanking'));
    }

    public function pricing()
    {
        $monthlyPrice = config('services.stripe.monthly_price');
        $annuallyPrice = config('services.stripe.annually_price');

        $faqs = Faq::forPricing()->get();

        return view('frontend.pages.pricing', compact('faqs', 'monthlyPrice', 'annuallyPrice'));
    }
}
