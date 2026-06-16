<?php

namespace App\Actions\Billing\Stripe;

use App\Models\User;
use Stripe\PaymentIntent;

class ConfirmPayment
{
    /**
     * Update user subscription_id when invoice paid
     */
    public function __invoke(User $user, PaymentIntent $paymentIntent): void
    {
        if ($user->stripe_customer_id !== $paymentIntent->customer) {
            return;
        }

        if ($paymentIntent->invoice->status === 'paid') {
            $user->update(['subscription_id' => $paymentIntent->invoice->subscription->id]);
        }
    }
}
