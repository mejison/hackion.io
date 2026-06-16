<?php

namespace App\Livewire\Frontend\Account\Billing;

use App\Actions\Billing\Stripe\CreateCustomer;
use Livewire\Component;
use Stripe\StripeClient;

class AddCreditCard extends Component
{
    public $showForm;

    public $listeners = [
        'add-credit-card' => 'addCreditCardListener',
    ];

    public function addCreditCardListener(StripeClient $stripeClient)
    {
        $this->showForm = true;

        $setupIntent = $stripeClient->setupIntents->create([
            'customer' => $this->stripeCustomer(),
        ]);

        $this->dispatch('add-credit-card-stripe', ['clientSecret' => $setupIntent->client_secret]);
    }

    public function closeForm()
    {
        $this->showForm = false;
    }

    public function render()
    {
        return view('livewire.frontend.account.billing.add-credit-card');
    }

    private function stripeCustomer(): string
    {
        $user = auth()->user();
        if (!empty($user->stripe_customer_id)) {
            return $user->stripe_customer_id;
        }

        return (new CreateCustomer())($user)->id;
    }
}
