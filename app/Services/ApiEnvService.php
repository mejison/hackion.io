<?php

namespace App\Services;

use Dotenv\Dotenv;
use Illuminate\Config\Repository;
use Illuminate\Contracts\Config\Repository as RepositoryContract;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Finder\Finder;

final class ApiEnvService
{
    private const API_ENV_NAME = '.env.api';

    private array $configMapping = [
        'MAIL_MAILER' => 'mail.default',
        'MAIL_HOST' => 'mail.mailers.smtp.host',
        'MAIL_PORT' => 'mail.mailers.smtp.port',
        'MAIL_USERNAME' => 'mail.mailers.smtp.username',
        'MAIL_PASSWORD' => 'mail.mailers.smtp.password',
        'MAIL_ENCRYPTION' => 'mail.mailers.smtp.encryption',

        'LABORATORY_SERVICE_BASE_URL' => 'services.laboratory.base_url',
        'LABORATORY_SERVICE_API_KEY' => 'services.laboratory.api_key',

        'STRIPE_PUBLISHABLE_KEY' => 'services.stripe.publishable_key',
        'STRIPE_SECRET_KEY' => 'services.stripe.secret_key',

        'STRIPE_ANNUALLY_PRICE' => 'services.stripe.annually_price',
        'STRIPE_MONTHLY_PRICE' => 'services.stripe.monthly_price',
        'STRIPE_ANNUALLY_PRICE_ID' => 'services.stripe.annually_price_id',
        'STRIPE_MONTHLY_PRICE_ID' => 'services.stripe.monthly_price_id',

        'JUDGE_HOST' => 'services.judge.host',
        'JUDGE_API_KEY' => 'services.judge.api_key',
        'JUDGE_LANGUAGE_ID' => 'services.judge.language_id',
    ];

    public function processApiEnv(): void
    {
        $vars = $this->loadEnvVariables();

        foreach ($vars as $name => $value) {
            $config = $this->configMapping[$name];
            config()->set($config, $value);
        }
    }

    private function loadEnvVariables(): array
    {
        return Dotenv::createMutable(base_path(), ApiEnvService::API_ENV_NAME)->load();
    }
}
