<?php

namespace App\Livewire\Frontend\Account\Billing;

use App\Actions\Billing\Stripe\CancelSubscription;
use Carbon\Carbon;
use Livewire\Component;
use Stripe\StripeClient;

class SubscriptionInfo extends Component
{
    public function cancelSubscription(StripeClient $stripeClient)
    {
        (new CancelSubscription())(auth()->user(), auth()->user()->subscription_id);

        $this->redirect(route('account.billing'));
    }

    public function render(StripeClient $stripeClient)
    {
        $subscription = $stripeClient->subscriptions->retrieve(auth()->user()->subscription_id);
        $frequency = $subscription->plan->interval == 'year' ? 'Plan anual' : 'Plan mensual';
        $daysLeft = ceil(now()->diffInDays(Carbon::parse($subscription->current_period_end)));

        $totalDays = $subscription->plan->interval == 'year' ? 365 : 30;

        return view('livewire.frontend.account.billing.subscription-info', compact(
            'subscription',
            'frequency',
            'daysLeft',
            'totalDays'
        ));
    }
}
