<?php

namespace App\Actions\Billing\Stripe;

use App\Models\User;
use Stripe\StripeClient;
use Stripe\Subscription;

class CreateTrialSubscription
{
    public function __invoke(User $user, string $paymentFrequency, $trialEnd = 30): Subscription
    {
        $priceId = $paymentFrequency === 'monthly'
            ? config('services.stripe.monthly_price_id')
            : config('services.stripe.annually_price_id');

        return resolve(StripeClient::class)->subscriptions->create([
            'customer' => $user->stripe_customer_id,
            'items' => [
                [
                    'price' => $priceId,
                ]
            ],
            'trial_end' => now()->addDays($trialEnd)->timestamp,
            'trial_settings' => [
                'end_behavior' => [
                    'missing_payment_method' => 'cancel',
                ],
            ],
        ]);
    }
}
