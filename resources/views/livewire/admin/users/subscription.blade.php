<div>
    @if( ! $user->subscription_id)
        <div class="mb-3">
            The user is not subscribed to the Stripe plan
        </div>
        <div class="row">
            <div class="col-6">
                <select wire:model.live="selectedPlan" class="form-control w-100">
                    @foreach ($plans as $plan)
                        <option value="{{ $plan }}">{{ ucfirst($plan) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6">
                <button class="btn btn-primary btn-small" wire:click.prevent="subscribe">
                    Subscribe
                </button>
            </div>
        </div>
    @else
        <div class="card card--base">
            <div class="card-body">
                <div class="hgroup">
                    <span class="hgroup__eyebrow">{{__($frequency)}}</span>
                    <h3 class="hgroup__heading">{{__(config('services.stripe.plan_name'))}}</h3>
                </div>
                @if($subscription && $subscription->id)
                    <div class="d-flex gap-2 mb-2">
                        <div class="text-sm ">{{ $daysLeft }} Days Remaining</div>
                    </div>
                @endif
            </div>
            <div class="card-footer py-4 text-lg-end d-flex justify-content-between align-items-center">
                <div class="d-flex gap-2 align-items-center">
                    <div>
                        <select class="form-control" wire:model.live="manualTimeType">
                            <option value="+">Add</option>
                            <option value="-">Remove</option>
                        </select>
                    </div>
                    <div>
                        <select class="form-control" wire:model.live="manualTime">
                            @foreach(collect()->range(1, 31) as $day)
                                <option value="{{ $day }}">{{ $manualTimeType }}{{$day }}
                                    day{{ $day > 1 ? 's' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button class="btn btn-primary" wire:loading.attr="disabled"
                                wire:click.prevent="changeManualTime">{{ $manualTimeType == "+" ? 'Add' : 'Remove' }}
                            Manual Time
                        </button>
                    </div>
                </div>
                <button wire:confirm="Do you want to cancel the subscription?"
                        wire:click="cancelSubscription" type="button"
                        class="btn btn-link text-danger">Cencel
                </button>
            </div>
        </div>
    @endif
</div>
