<?php

namespace App\Livewire\Admin\Users;

use App\Actions\Billing\Stripe\CreateCustomer;
use App\Actions\Billing\Stripe\CreateTrialSubscription;
use Carbon\Carbon;
use Livewire\Component;
use Stripe\StripeClient;

class Subscription extends Component
{
    private $stripeClient;

    public $user;

    public $selectedPlan = 'monthly';

    public $plans = ['monthly', 'annually'];

    public $frequency;

    public $totalDays;

    public $daysLeft;

    public $manualTime = 1;

    public $manualTimeType = '+';

    public function mount(StripeClient $stripeClient)
    {
        $this->stripeClient = $stripeClient;
        $this->readSubscription($stripeClient);
    }

    public function readSubscription($stripeClient)
    {
        $subscription = null;

        if ($this->user->subscription_id) {
            $subscription = $stripeClient->subscriptions->retrieve($this->user->subscription_id);
            if ($subscription->status != 'canceled') {
                $this->frequency = $subscription->plan->interval == 'year' ? 'Annually' : 'Monthly';
                $this->daysLeft = ceil(now()->diffInDays(Carbon::parse($subscription->current_period_end)));
            }
        }

        return $subscription;
    }

    public function changeManualTime(StripeClient $stripeClient)
    {
        $subscription = null;

        if ($this->user->subscription_id) {
            $subscription = $stripeClient->subscriptions->retrieve($this->user->subscription_id);
            $currentPeriodEnd = Carbon::parse($subscription->current_period_end);
            $newPeriodEnd = $currentPeriodEnd->copy()->{($this->manualTimeType == '+' ? 'add' : 'sub').'Days'}((int) $this->manualTime);

            if ($newPeriodEnd->lt(now())) {
                $newPeriodEnd = now()->addSeconds(5);
            }

            $stripeClient->subscriptions->update(
                $this->user->subscription_id,
                [
                    'trial_end' => $newPeriodEnd->timestamp,
                ]
            );
        }
    }

    public function subscribe()
    {
        if (empty($this->user->stripe_customer_id)) {
            (new CreateCustomer())($this->user);
            $this->user->fresh();
        }

        $subscription = (new CreateTrialSubscription())($this->user, $this->selectedPlan,
            $this->selectedPlan == 'monthly' ? 30 : 365);
        $this->user->subscription_id = $subscription->id;
        $this->user->update();
        $this->user->refresh();
    }

    public function render(StripeClient $stripeClient)
    {
        $subscription = $this->readSubscription($stripeClient);

        return view('livewire.admin.users.subscription', compact('subscription'));
    }

    public function cancelSubscription(StripeClient $stripeClient)
    {
        $stripeClient->subscriptions->cancel($this->user->subscription_id, []);

        $this->user->subscription_id = null;
        $this->user->save();
        $this->user->refresh();
    }
}
