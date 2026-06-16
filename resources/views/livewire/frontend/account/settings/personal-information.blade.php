<div>
    <form action="#" wire:submit.prevent="save" class="card card--base">
        <div class="card-header">
            <h6 class="card-header__heading">{{__('pages.settings.personal_information')}}</h6>
        </div>
        <div class="card-body">
            <label class="form-label mb-4">{{__('pages.settings.profile_image')}}</label>
            <div class="row gy-5">
                <div class="col-md-4 col-lg-5 col-xxl-6">
                    <div class="form-check mb-3">
                        <input wire:model.live="photoType" value="default" class="form-check-input" type="radio"
                               name="profile-img"
                               id="profile-img-1">
                        <label class="form-check-label"
                               for="profile-img-1">{{__('pages.settings.default_image')}}</label>
                    </div>
                    <div class="form-check mb-3">
                        <input wire:model.live="photoType" value="uploaded" class="form-check-input" type="radio"
                               name="profile-img"
                               id="profile-img-2" checked>
                        <label class="form-check-label"
                               for="profile-img-2">{{__('pages.settings.uploaded_image')}}</label>
                    </div>
                    <div class="form-check">
                        <input wire:model.live="photoType" value="gravatar" class="form-check-input" type="radio"
                               name="profile-img"
                               id="profile-img-3">
                        <label class="form-check-label"
                               for="profile-img-3">{{__('pages.settings.gravatar_image')}}</label>
                    </div>
                </div>
                <div class="col-md-8 col-lg-7 col-xxl-6">
                    <div class="avatar-form-file">
                        @php($user = auth()->user())
                        @php( $imageUrl = $photo && $photoType === "uploaded" ? $photo->temporaryUrl() : $photoUrl )
                        @php( $height = 136 )
                        @php( $width = 124 )
                        @php( $border = 7 )
                        @php( $margin = 17 )

                        <div class="user-avatar big no-outline" style="width: {{$width}}px; height: {{$height}}px">
                            <div class="user-avatar-content"
                                 style="left: {{ $margin / 1.4 }}px; top: {{ $margin / 1.4 }}px;">
                                <div class="user-hexagon-image-big" data-width="{{ $width - $border - $margin }}"
                                     data-height="{{ $height - $border - $margin }}" data-src="{{$imageUrl}}"></div>
                            </div>

                            <div class="user-avatar-progress">
                                @php($hexagonId = uniqid($user->id))
                                <div data-height="{{ $height }}" data-width="{{ $width }}" data-radius="4"
                                     data-border="{{ $border }}"
                                     class="user-hexagon-progress-big user-hexagon-{{$hexagonId}}"
                                     data-progress="{{$user->pointsToNextLevelProgress / 100}}"
                                     data-hexagon=".user-hexagon-{{$hexagonId}}">
                                </div>
                            </div>

                            <div class="user-avatar-progress-border">
                                <div class="user-hexagon-border-big"
                                     style="width: {{$width}}px; height: {{$height}}px"></div>
                            </div>

                            <div class="user-avatar-badge big">
                                <div class="user-avatar-badge-content">
                                    <div class="user-hexagon-badge-dark big"></div>
                                </div>

                                <p class="user-avatar-badge-text">{{$user->level}}</p>
                            </div>
                        </div>
                        @if($photoType === 'uploaded')
                            <div>
                                <input wire:model="photo" class="@error('photo') is-invalid @enderror form-control"
                                       type="file" id="info-img-file"
                                       placeholder="Change Avatar">
                                <div class="text-xs mt-2">{{__('1MB max. JPG, GIF, WebP or PNG')}}</div>
                                <div class="text-danger text-xs">
                                    @error('photo') <span class="error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="row gx-3 gy-4">
                        <div class="col-lg-6">
                            <div>
                                <label for="info-first-name"
                                       class="form-label">{{__('pages.settings.first_name')}}</label>
                                <input wire:model="firstName"
                                       class=" @error('firstName') is-invalid @enderror form-control" type="text"
                                       id="info-first-name"/>
                                <div class="text-danger text-xs mt-1">
                                    @error('firstName') <span class="error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="info-last-name"
                                       class="form-label">{{__('pages.settings.last_name')}}</label>
                                <input wire:model="lastName"
                                       class="@error('lastName') is-invalid @enderror form-control" type="text"
                                       id="info-last-name"/>
                                <div class="text-danger text-xs mt-1">
                                    @error('lastName') <span class="error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="info-username" class="form-label">{{__('pages.settings.username')}}</label>
                                <div class="input-group @error('username') is-invalid @enderror ">
                                    <span class="input-group-text text-lowercase" id="info-username-label">
                                        {{config('app.name')}}.com/usuario/
                                    </span>
                                    <input wire:model="username" type="text" class="form-control" id="info-username"
                                           aria-describedby="info-username-label info-username">
                                </div>
                                <div class="text-danger text-xs mt-1">
                                    @error('username') <span class="error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="info-email" class="form-label">{{__('pages.settings.email')}}</label>
                                <input wire:model.blur="email" class="@error('email') is-invalid @enderror form-control"
                                       type="email" id="info-email"/>
                                <div class="text-danger text-xs mt-1">
                                    @error('email') <span class="error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer py-3 d-flex justify-content-between">
            <div class="w-75">
            </div>
            <div class="w-25 text-end" style="line-height: 56px">
                <button type="submit" class="btn btn-accent">{{__('pages.settings.save_changes')}}</button>
            </div>
        </div>
    </form>
</div>
