@extends('layouts.default')

@section('content')
    {{-- VM Title --}}
    <div class="vm-title effect-duotone effect-duotone--base">
        <div class="vm-title__container container">
            <div class="row gy-4">
                <div class="col-lg-4" style="margin-top: 60px; margin-right: 50px">
                    <div class="vm-title__figure-wrapper">
                        <figure class="vm-title__figure">
                            <img src="{{$laboratory->bigPicture}}" style="max-width: 100%"/>
                        </figure>
                    </div>
                </div>
                <div class="col-lg-8 col-xl-7">
                    <div class="vm-title__content">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex gap-2">
                                @if($laboratory->category)
                                    <span
                                        class="badge badge--lg border border-1 m-0">{{ $laboratory->category?->name }}</span>
                                @endif
                            </div>
                            <h1 class="vm-title__heading mb-0">{{$laboratory->title}}</h1>
                            <ul class="vm-title__info list-unstyled">
                                <li class="vm-title__info-item">
                                    <svg role="img">
                                        <use xlink:href="/images/icons.svg#sparkles-outline"></use>
                                    </svg>
                                    <span
                                        class="vm-title__info-item-label">{{$laboratory->points}} {{__('pages.points')}}</span>
                                </li>
                                <li class="vm-title__info-item">
                                    <svg role="img">
                                        <use xlink:href="/images/icons.svg#users-outline"></use>
                                    </svg>
                                    <span
                                        class="vm-title__info-item-label">{{$laboratory->resolutions}} {{__('pages.laboratory.resolutions')}}</span>
                                </li>
                                <li class="vm-title__info-item">
                                    <svg role="img" class="svg-fill">
                                        <use xlink:href="/images/icons.svg#freebsd"></use>
                                    </svg>
                                    <span class="vm-title__info-item-label">{{$laboratory->os}}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="vm-title__excerpt">
                            {{$laboratory->short_description}}
                        </div>

                        <div class="course-title__rating-wrapper">
                            <div class="rating-static rating-static--lg">
                                <x-frontend.partials.rating :rating="$laboratory->rating"
                                                            :votes="(int) $laboratory->votes"/>
                            </div>
                        </div>

                        <div class="vm-title__cta d-flex align-items-baseline">
                            <div class="ms-auto">
                                @auth()
                                    <x-frontend.favourite-button
                                        :active="$favorited"
                                        :btn-default-class="'btn-outline-secondary'"
                                        :btn-classes="'btn btn-lg btn-icon btn-icon-stroke-2 mb-0'"
                                        :parent="$laboratory"
                                    />
                                @endauth
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        {{-- Duotone Effect --}}
        <div class="effect-duotone__layer">
            <div class="effect-duotone__layer-inner"></div>
        </div>
        <div class="effect-duotone__overlay"></div>
        <div class="effect-duotone__dots"></div>
        {{-- Duotone Effect / End --}}
    </div>
    {{-- VM Title / End --}}

    <div class="flex flex-grow-1">
        <div class="content-wrapper">
            <div class="container">
                <div class="row gy-5">
                    <div class="col-lg-4">

                        {{-- File Information --}}
                        <div class="card card--base card--base-primary mb-4">
                            <div class="card-body prose">
                                <div class="progress-bars  progress-bars--lg ">
                                    <div class="progress-bars__value">{{__('pages.laboratory.difficulty')}}</div>
                                    <div class="progress-bars__holder">
                                        @for ($i = 1; $i <= 4; $i++)
                                            <div
                                                class="progress-bars__bar {{ $laboratory->difficulty >= $i ? $laboratory->difficultyClass : '' }}"></div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- File Information / End --}}

                        <div class="card card--base card--base-primary mb-4">
                            <div class="card-header">
                                <h6 class="card-header__heading">{{__('pages.general_information')}}</h6>
                            </div>
                            <div class="card-body prose">
                                {!! $laboratory->full_description !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <livewire:frontend.laboratories.laboratory-instance :laboratory="$laboratory"/>
                    </div>

                    {{-- Section: Reviews --}}
                    <livewire:frontend.reviews.reviews-list :parent="$laboratory"/>
                    {{-- Section: Reviews / End --}}

                </div>
            </div>
        </div>

        {{-- Modal: VM Review --}}
        <x-frontend.partials.reviews.create-review :parent="$laboratory"/>
        {{-- Modal: VM Review / End --}}

        {{-- Modal: VM Solve --}}
        <div class="modal fade" id="modalVmSolve" tabindex="-1" aria-labelledby="modalVmSolveLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-header effect-duotone effect-duotone--accent">
                        <h3 class="modal-title h2" id="modalVmSolveLabel">Estado del laboratorio</h3>
                        {{-- Duotone Effect --}}
                        <div class="effect-duotone__layer">
                            <div class="effect-duotone__layer-inner"></div>
                        </div>
                        <div class="effect-duotone__overlay"></div>
                        <div class="effect-duotone__dots"></div>
                        {{-- Duotone Effect / End --}}
                    </div>
                    <div class="modal-body">
                        <form action="#">
                            <div class="mb-3">
                                <div class="rating rating-dynamic js-rating" data-animation="on">
                                    <label class="form-label" for="rating1">Puntuación</label>

                                    <div class="rating__select">
                                        <select name="rating1" id="rating1">
                                            <option value="1">1 out of 5</option>
                                            <option value="2">2 out of 5</option>
                                            <option value="3">3 out of 5</option>
                                            <option value="4">4 out of 5</option>
                                            <option value="5">5 out of 5</option>
                                        </select>
                                    </div>

                                    <div class="rating__control rating__control--is-hidden js-rating__control">
                                        <svg width="20" height="20" viewBox="0 0 20 20">
                                            <path
                                                d="M8.97595 2.7761C9.29878 1.7413 10.7009 1.7413 11.0227 2.7761L12.1741 6.47485C12.2445 6.70011 12.3812 6.89639 12.5648 7.03562C12.7485 7.17486 12.9695 7.24993 13.1964 7.2501H16.9219C17.9647 7.2501 18.3973 8.64332 17.5547 9.28374L14.5416 11.5691C14.3576 11.7084 14.2206 11.905 14.1502 12.1307C14.0799 12.3563 14.0797 12.5995 14.1499 12.8252L15.3013 16.5239C15.6241 17.5587 14.4888 18.4205 13.6441 17.7801L10.631 15.4948C10.4472 15.3555 10.2259 15.2804 9.99879 15.2804C9.77167 15.2804 9.55037 15.3555 9.36657 15.4948L6.35347 17.7801C5.5098 18.4205 4.37558 17.5587 4.69734 16.5239L5.84877 12.8252C5.91891 12.5995 5.91878 12.3563 5.84842 12.1307C5.77805 11.905 5.64105 11.7084 5.45707 11.5691L2.44504 9.28487C1.60245 8.64444 2.03612 7.25123 3.0778 7.25123H6.80221C7.02932 7.25129 7.25062 7.17633 7.43445 7.03708C7.61827 6.89782 7.75518 6.70142 7.82559 6.47597L8.97702 2.77722L8.97595 2.7761Z"
                                                fill="currentColor"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-5">
                                <label for="VmReviewTextarea" class="form-label">Valoración</label>
                                <textarea class="form-control" id="VmReviewTextarea" rows="10"
                                          placeholder="Cuéntanos que te ha parecido..."></textarea>
                            </div>
                            <div class="mb-4">
                                <button type="submit" class="btn btn-accent btn-lg mb-0 w-100">
                                    Enviar
                                </button>
                            </div>
                            <div class="text-sm text-center">
                                Phasellus pretium nibh in tortor ultricies lacinia. Morbi efficitur semper sollicitudin.
                                Nullam arcu risus, aliquam in quam id, <a href="#">semper sagittis</a> augue.
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        {{-- Modal: Solve VM / End --}}
    </div>
@endsection

@push('js')
    <script>
        // VM Solution Switch
        if (document.querySelector('.radio-switch-vm')) {
            const vmSwitch = document.querySelector('.radio-switch-vm');
            const vmSwitchStandard = document.getElementById('radio-1');
            const vmSwitchGuided = document.getElementById('radio-2');
            const vmStandard = document.querySelector('.vm-solution-standard');
            const vmGuided = document.querySelector('.vm-solution-guided');

            vmSwitch.onclick = () => {
                if (vmSwitchStandard.checked) {
                    if (vmGuided) {
                        vmGuided.classList.add('d-none');
                    }

                    if (vmStandard) {
                        vmStandard.classList.remove('d-none');
                    }
                }

                if (vmSwitchGuided.checked) {
                    if (vmStandard) {
                        vmStandard.classList.add('d-none');
                    }

                    if (vmGuided) {
                        vmGuided.classList.remove('d-none');
                    }
                }
            }
        }
    </script>
@endpush
