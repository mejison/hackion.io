<?php

namespace App\Actions\Billing\Stripe;

use App\Models\User;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;
use Stripe\Subscription;

class CreateSubscription
{
    /**
     * Create stripe subscription
     *
     * @throws ApiErrorException
     */
    public function __invoke(User $user, string $paymentFrequency): Subscription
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
            'payment_behavior' => 'default_incomplete',
            'proration_behavior' => 'none',
            'payment_settings' => ['save_default_payment_method' => 'on_subscription'],
            'expand' => ['latest_invoice.payment_intent'],
        ]);
    }
}
