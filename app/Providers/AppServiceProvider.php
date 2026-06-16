<?php

namespace App\Providers;

use App\Models\LaboratoryInstance;
use App\Models\Level;
use App\Services\JudgeService;
use App\Services\LaboratoryService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Stripe\StripeClient;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading();

        $this->app->singleton(LaboratoryService::class, function ($app) {
            return new LaboratoryService(
                baseUrl: config('services.laboratory.base_url'),
                region: config('services.laboratory.region'),
                apiKey: config('services.laboratory.api_key'),
            );
        });

        $this->app->bind(StripeClient::class, function () {
            return new StripeClient([
                'api_key' => config('services.stripe.secret_key'),
                'stripe_version' => config('services.stripe.version'),
            ]);
        });

        $this->app->singleton(JudgeService::class, function ($app) {
            return new JudgeService(
                host: config('services.judge.host'),
                apiKey: config('services.judge.api_key'),
                defaultLanguage: config('services.judge.language_id')
            );
        });

        $this->app->singleton('appConfig', function () {
            return [
                'stripe' => [
                    'key' => config('services.stripe.publishable_key'),
                    'setupReturnUrl' => route('account.card-setup'),
                    'paymentReturnUrl' => route('account.payment-confirm'),
                ],
                'favouritesToggleUrl' => route('account.favorites.toggle'),
                'levels' => Level::get()->map(function (Level $level) {
                    return Str::slug($level->name);
                }),
                'messages' => [
                    'lesson_time_expired' => __('pages.lesson_time_expired'),
                ],
            ];
        });

        Builder::macro('orderByRelation', function (string $searchColumn, string $dir) {
            if (str_contains($searchColumn, '.')) {
                [$relation, $column] = explode('.', $searchColumn);
                $relation_table = $this->getRelation($relation)->getModel()->getTable();
                $unique = str()->random(3);
                $relation_foreign_key = $this->getRelation($relation)->getForeignKeyName();
                $query_table = $this->getModel()->getTable();
                $this->select($query_table.'.*')
                    ->join($relation_table.' as '.$unique, $query_table.'.'.$relation_foreign_key, '=', $unique.'.id')
                    ->orderBy($unique.'.'.$column, $dir);
            } else {
                $this->orderBy($searchColumn, $dir);
            }

            return $this;
        });

        $currentLaboratoryInstance = null;
        if (auth()->user()) {
            $currentLaboratoryInstance = LaboratoryInstance::firstActiveForUser(auth()->user());
        }
        view()->share('currentLaboratoryInstance', $currentLaboratoryInstance);

        $unreadNotifications = [];
        if (auth()->user()) {
            $unreadNotifications = auth()->user()->unreadNotifications()->get();
        }
        view()->share('unreadNotifications', $unreadNotifications);
    }
}
