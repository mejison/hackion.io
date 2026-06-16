<div>
    <div class="card card--base">
        <div class="card-header">
            <h6 class="card-header__heading">{{__('pages.settings.billing_history')}}</h6>
        </div>
        <div class="card-body">
            @if(empty($invoices))
                <div class="text-md">{{__('pages.settings.no_invoices_has_been_found')}}</div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th scope="col">{{__('pages.settings.date')}}</th>
                            <th scope="col">{{__('pages.settings.description')}}</th>
                            <th scope="col">{{__('pages.settings.invoice_id')}}</th>
                            <th scope="col" class="text-end">{{__('pages.settings.amount')}}</th>
                            <th scope="col"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($invoices as $invoice)
                            <tr>
                                <th>
                                    <span class="text-highlight">
                                        {{\Carbon\Carbon::createFromTimestamp($invoice->created)->format('d/m/Y')}}
                                    </span>
                                </th>
                                <td>
                                    <span class="text-nowrap">
                                        {{$planName}} - {{$invoice->lines->data[0]->plan->interval == 'year' ? __('pages.settings.annually') : __('pages.settings.monthly')}} {{__('pages.settings.billing')}}
									</span>
                                </td>
                                <td>#{{$invoice->number}}</td>
                                <td class="text-end">
                                    <span class="text-highlight">
                                        €{{number_format($invoice->amount_paid/100, 2)}}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{$invoice->invoice_pdf}}" target="_blank">
                                        <strong class="text-nowrap">Ver factura</strong>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
