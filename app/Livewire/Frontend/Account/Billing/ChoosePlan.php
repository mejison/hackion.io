<?php

namespace App\Livewire\Frontend\Account\Billing;

use App\Actions\Billing\Stripe\CreateCustomer;
use App\Actions\Billing\Stripe\CreateSubscription;
use Livewire\Component;
use Stripe\StripeClient;

class ChoosePlan extends Component
{
    public $annuallyPrice;

    public $monthlyPrice;

    public $clientSecret;

    public $currentPrice;

    public $billingPage = false;

    public function mount()
    {
        $this->annuallyPrice = config('services.stripe.annually_price');
        $this->monthlyPrice = config('services.stripe.monthly_price');
    }

    public function subscribe($paymentFrequency, StripeClient $stripeClient)
    {
        $user = auth()->user();

        $this->currentPrice = $paymentFrequency === 'monthly' ? $this->monthlyPrice : $this->annuallyPrice;

        if (empty($user->stripe_customer_id)) {
            (new CreateCustomer())($user);
            $user->fresh();
        }

        $subscription = (new CreateSubscription())($user, $paymentFrequency);

        $this->clientSecret = $subscription->latest_invoice->payment_intent->client_secret;
        $this->dispatch('plan-selected', ['clientSecret' => $this->clientSecret]);
    }

    public function render()
    {
        return view('livewire.frontend.account.billing.choose-plan');
    }
}
