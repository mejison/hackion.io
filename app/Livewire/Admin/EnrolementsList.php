<?php

namespace App\Livewire\Admin;

use App\Actions\Billing\Stripe\MarkSubscriptionAsCanceled;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class EnrolementsList extends Component
{
    use WithPagination;

    public $monthlyPrice;

    public $yearlyPrice;

    public $selectAll;

    public $selectedIds = [];

    public $search = '';

    public $subscription_type = null;

    public function mount()
    {
        $this->monthlyPrice = config('services.stripe.monthly_price');
        $this->yearlyPrice = config('services.stripe.annually_price');
    }

    public function updatedSelectedIds()
    {
        $this->selectedIds = array_filter($this->selectedIds, function ($value) {
            return $value;
        });
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $ids = User::query()
                ->withTrashed()
                ->pluck('id')
                ->toArray();
            $this->selectedIds = [];
            foreach ($ids as $id) {
                $this->selectedIds[$id] = true;
            }
        } else {
            $this->selectedIds = [];
        }
    }

    public function bulkSuspend()
    {
        collect($this->selectedIds)->each(function ($key, $userId) {
            $user = User::find($userId);
            if ($user->subscription_id) {
                $user->subscription_id = null;
                $user->save();
            }
        });

        $this->selectedIds = [];
    }

    public function suspend($userId)
    {
        $user = User::find($userId);
        $user->subscription_id = null;
        $user->save();
    }

    public function setSubscriptionType($type = null)
    {
        $this->subscription_type = $type;
    }

    public function render()
    {
        $users = User::withoutRole('admin')
            ->when(!is_null($this->subscription_type), function ($query) {
                if (!$this->subscription_type) {
                    $query->where('subscription_id', null);
                } else {
                    $query->where('subscription_id', '!=', null);
                }
            })
            ->when(!empty($this->search), function ($query) {
                return $query->where(function ($query) {
                    return $query
                        ->where('first_name', 'like', $this->search.'%')
                        ->orWhere('last_name', 'like', $this->search.'%')
                        ->orWhere('username', 'like', $this->search.'%')
                        ->orWhere('email', 'like', $this->search.'%');
                });
            })
            ->paginate(5);
        return view('livewire.admin.enrolements-list', compact('users'));
    }
}
