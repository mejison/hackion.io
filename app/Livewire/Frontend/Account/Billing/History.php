<?php

namespace App\Livewire\Frontend\Account\Billing;

use Livewire\Component;
use Stripe\StripeClient;

class History extends Component
{
    public function render(StripeClient $stripeClient)
    {
        $currentUser = auth()->user();

        $invoices = [];
        if (!empty($currentUser->stripe_customer_id)) {
            $invoices = $stripeClient->invoices->all([
                'customer' => $currentUser->stripe_customer_id,
            ])->data;
        }

        $planName = __(config('services.stripe.plan_name'));

        return view('livewire.frontend.account.billing.history', compact('invoices', 'planName'));
    }
}
