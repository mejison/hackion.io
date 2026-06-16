<?php

namespace App\Livewire\Frontend\Account\Billing;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Stripe\StripeClient;

class PaymentMethod extends Component
{
    public $paypalEnabled;

    public $creditCards;

    public $defaultCreditCard;

    public function mount(StripeClient $stripeClient)
    {
        $user = auth()->user();

        if (!empty($user->stripe_customer_id)) {
            $customer = $stripeClient->customers->retrieve($user->stripe_customer_id);
            $this->defaultCreditCard = $customer->default_source;
            $this->creditCards = $stripeClient->paymentMethods->all([
                'customer' => $user->stripe_customer_id, 'type' => 'card'
            ])->toArray()['data'];
        }
    }

    public function updatedDefaultCreditCard($value, StripeClient $stripeClient)
    {
        $user = auth()->user();

        $stripeClient->customers->update($user->stripe_customer_id, [
            'default_source' => $value,
        ]);
        $stripeClient->subscriptions->update($user->subscription_id, [
            'default_payment_method' => $value,
        ]);
        $this->defaultCreditCard = $value;
    }

    public function addCreditCard()
    {
        $this->dispatch('add-credit-card');
    }

    public function setAsDefault($id, StripeClient $stripeClient)
    {
        $user = auth()->user();

        $stripeClient->customers->update($user->stripe_customer_id, [
            'default_source' => $id,
        ]);
        $stripeClient->subscriptions->update($user->subscription_id, [
            'default_payment_method' => $id,
        ]);
        $this->defaultCreditCard = $id;
    }

    public function deleteCreditCard($id, StripeClient $stripeClient)
    {
        $user = Auth::user();
        $card = $stripeClient->paymentMethods->retrieve($id);

        abort_if($card->customer !== $user->stripe_customer_id, Response::HTTP_FORBIDDEN);

        $stripeClient->paymentMethods->detach($id);

        $this->creditCards = $stripeClient->paymentMethods->all([
            'customer' => $user->stripe_customer_id, 'type' => 'card'
        ])->toArray()['data'];
    }

    public function render()
    {
        return view('livewire.frontend.account.billing.payment-method');
    }
}
