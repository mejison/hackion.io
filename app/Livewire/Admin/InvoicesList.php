<?php

namespace App\Livewire\Admin;

use App\Actions\Billing\Stripe\MarkSubscriptionAsCanceled;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;
use Stripe\StripeClient;

class InvoicesList extends Component
{
    use WithPagination;

    public $selectAll;

    public $selectedIds = [];

    public $search = '';

    public $period = null;

    public function updatedSelectedIds()
    {
        $this->selectedIds = array_filter($this->selectedIds, function ($value) {
            return $value;
        });
    }

    public function setPeriod($period = null)
    {
        $this->period = $period;
    }

    public function paginate($items, $perPage = 15, $page = null, $baseUrl = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);

        $items = $items instanceof Collection ?
            $items : Collection::make($items);

        $lap = new LengthAwarePaginator($items->forPage($page, $perPage),
            $items->count(),
            $perPage, $page, $options);

        if ($baseUrl) {
            $lap->setPath($baseUrl);
        }

        return $lap;
    }

    public function render()
    {
        $users = User::query()
            ->when(!empty($this->search), function ($query) {
                return $query->where(function ($query) {
                    return $query
                        ->where('first_name', 'like', $this->search.'%')
                        ->orWhere('last_name', 'like', $this->search.'%')
                        ->orWhere('username', 'like', $this->search.'%')
                        ->orWhere('email', 'like', $this->search.'%');
                });
            })
            ->get();
        $invoices = collect();
        $stripeClient = resolve(StripeClient::class);

        $users = $users->map(function ($user) use (&$invoices, $stripeClient) {
            if ($user->stripe_customer_id) {
                $data = collect(($stripeClient->invoices->all([
                    'customer' => $user->stripe_customer_id,
                ])->data) ?? []);

                $data = $data->map(function ($item) use ($user) {
                    $item->user = $user;
                    return $item;
                })->filter(function ($invoice) {
                    if ($this->period) {
                        return $invoice->lines->data[0]->plan->interval == $this->period;
                    }
                    return true;
                });

                $invoices = $invoices->merge($data);
            }
        });

        $invoices = $invoices->sortByDesc('date');
        $invoices = $this->paginate($invoices, 10);

        return view('livewire.admin.invoices-list', compact('invoices'));
    }
}
