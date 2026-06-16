<div>
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Invoices</h3>
                <div class="nk-block-des text-soft">
                    <p>You have total {{$invoices->count()}} Invoices.</p>
                </div>
            </div><!-- .nk-block-head-content -->
            <div class="nk-block-head-content">
                <div class="toggle-wrap nk-block-tools-toggle">
                    <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu">
                        <em class="icon ni ni-menu-alt-r"></em>
                    </a>
                    <div class="toggle-expand-content" data-content="pageMenu">
                        <ul class="nk-block-tools g-3">
                            <li>
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-search"></em>
                                    </div>
                                    <input type="text" wire:model.live.debounce="search" class="form-control"
                                           id="default-04" placeholder="Quick search">
                                </div>
                            </li>
                            <li>
                                <div class="drodown">
                                    <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                       data-bs-toggle="dropdown">
                                        <em class="d-none d-sm-inline icon ni ni-filter-alt"></em>
                                        <span>Filtered By</span>
                                        <em class="dd-indc icon ni ni-chevron-right"></em>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <ul class="link-list-opt no-bdr">
                                            <li>
                                                <a href="#" wire:click.prevent="setPeriod()"><span>All</span></a>
                                            </li>
                                            <li>
                                                <a href="#" wire:click.prevent="setPeriod('month')"><span>Monthly</span></a>
                                            </li>
                                            <li>
                                                <a href="#" wire:click.prevent="setPeriod('year')"><span>Annually</span></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="nk-block-tools-opt d-none d-sm-block" data-bs-toggle="modal"
                                data-bs-target="#modalCreate">
                            </li>
                            <li class="nk-block-tools-opt d-block d-sm-none" data-bs-toggle="modal"
                                data-bs-target="#modalCreate">
                                <a href="#" class="btn btn-icon btn-primary"><em class="icon ni ni-plus"></em></a>
                            </li>
                        </ul>
                    </div>
                </div><!-- .toggle-wrap -->
            </div><!-- .nk-block-head-content -->
        </div><!-- .nk-block-between -->
    </div><!-- .nk-block-head -->
    <div class="nk-block">
        <div class="card card-stretch">
            <div class="card-inner-group">
                <div class="card-inner p-0">
                    <table class="nk-tb-list nk-tb-ulist">
                        <thead>
                        <tr class="nk-tb-item nk-tb-head">
                            <th class="nk-tb-col"><span class="sub-text">User</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Date</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Description</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Invoice Id</span></th>
                            <th class="nk-tb-col"><span class="sub-text">Amount</span></th>
                            <th class="nk-tb-col"><span class="sub-text"></span></th>
                        </tr><!-- .nk-tb-item -->
                        </thead>
                        <tbody>
                        @foreach($invoices as $invoice)
                            <tr class="nk-tb-item">
                                <td class="nk-tb-col">
                                    <a href="{{route('admin.user.show', $invoice->user)}}" class="project-title">
                                        <div class="user-avatar sq bg-purple">
                                            <img src="{{ $invoice->user->getSmallAvatarAttribute() }}" alt="">
                                        </div>
                                        <div class="project-info">
                                            <h6 class="title">{{ $invoice->user->username }}</h6>
                                        </div>
                                    </a>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
                                    <span class="text-highlight">
                                        {{ now()->parse($invoice->date)->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
									<span class="text-nowrap">
                                       {{ $invoice->lines?->data[0]?->plan?->name }} - {{ $invoice?->lines?->data[0]?->plan?->interval == 'year' ? "Annually" : "Monthly" }} {{ __('pages.settings.billing')}}
                                    </span>
                                </td>
                                <td class="nk-tb-col tb-col-lg">
                                    <span>#{{ $invoice->number }}</span>
                                </td>
                                <td class="nk-tb-col tb-col-md">
                                    <span class="text-highlight">
                                        €{{number_format($invoice->amount_paid / 100, 2)}}
                                    </span>
                                </td>
                                <td class="nk-tb-col tb-col">
                                    <a href="{{$invoice->invoice_pdf}}" target="_blank">
                                        <strong class="text-nowrap">Ver factura</strong>
                                    </a>
                                </td>
                            </tr><!-- .nk-tb-item -->
                        @endforeach
                        </tbody>
                    </table><!-- .nk-tb-list -->
                </div>
                <div class="card-inner">
                    <div class="nk-block-between-md g-3">
                        <div class="g">
                            {{ $invoices->links('vendor.livewire.admin') }}
                        </div>
                    </div><!-- .nk-block-between -->
                </div><!-- .card-inner -->
            </div>
        </div><!-- .card -->
    </div><!-- .nk-block -->
</div>
