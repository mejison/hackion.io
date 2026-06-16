<?php

namespace App\Actions\Billing\Stripe;

use App\Models\User;
use Stripe\Customer;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

class CreateCustomer
{
    /**
     * Create stripe customer
     *
     * @throws ApiErrorException
     */
    public function __invoke(User $user): Customer
    {
        $customer = resolve(StripeClient::class)->customers->create([
            'name' => $user->first_name.' '.$user->last_name,
            'email' => $user->email,
        ]);

        $user->update(['stripe_customer_id' => $customer->id]);

        return $customer;
    }
}
