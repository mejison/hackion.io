<?php

namespace App\Actions\Billing\Stripe;

use App\Models\User;
use Stripe\StripeClient;
use Stripe\Subscription;

class CancelSubscription
{
    /**
     * Cancel user stripe subscription and create record in DB with user cancelled subscriptions
     *
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function __invoke(User $user, $subscriptionId): void
    {
        $stripeClient = resolve(StripeClient::class);

        $stripeClient->subscriptions->cancel($subscriptionId);

        $user->subscription_id = null;
        $user->save();

        $user->canceledSubscriptions()->create([
            'payment_method' => 'stripe',
            'subscription_id' => $subscriptionId,
        ]);
    }
}
