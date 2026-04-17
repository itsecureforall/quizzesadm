@section('meta')
    <meta name="keywords" content="">
    <meta name="description" content="" />
    <meta name="abstract" content="" />
    <meta property="og:site_name" content="" />
    <meta property="og:description" content="" />
    <meta property="og:type" content="" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta property="og:title" content="" />
@endsection
<div class="container-xxl flex-grow-1 container-p-y" x-data="{ tab: @entangle('showDropdown') }">
    <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">Gestion de compte</span><span class="fw-medium"> </span>
    </h4>

    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-md-row mb-4">
                <li class="nav-item">
                    <a class="nav-link @if($tab == "profile") active @endif" wire:click='setTab("profile")' href="javascript:void(0)"><i class="ti-xs ti ti-users me-1"></i> Mon profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if($tab == "password") active @endif" wire:click='setTab("security")' href="javascript:void(0);"><i class="ti-xs ti ti-lock me-1"></i> Sécurité</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if($tab == "notification") active @endif" wire:click='setTab("notification")' href="javascript:void(0);"><i class="ti-xs ti ti-bell me-1"></i> Notification</a>
                </li>
            </ul>


            @if($tab == "profile")

            <div class="card mb-4">
                <h5 class="card-header">Mon Profil</h5>
                <span class="fs-13 color-light fw-400 mx-4">Configurez vos informations personnelles informations</span>
                <!-- Account -->
                <hr class="my-0">
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-md-6 fv-plugins-icon-container">
                            <label for="lastname">Nom de famille</label>
                            <input wire:model.lazy="lastname" type="text" class="form-control  @error('lastname') is-invalid @enderror" id="lastname" placeholder="Nom de famille">
                            @error('lastname')<span style="display: block" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
                        </div>
                        <div class="mb-3 col-md-6 fv-plugins-icon-container">
                            <label for="firstname">Prénom(s)</label>
                            <input wire:model.lazy="firstname" type="text" class="form-control  @error('firstname') is-invalid @enderror" id="firstname" placeholder="Prénom(s)">
                            @error('firstname')<span style="display: block" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
                        </div>
                        <div class="mb-3 col-md-6 fv-plugins-icon-container">
                            <label for="poste">Poste</label>
                            <input wire:model.lazy="poste" type="text" class="form-control  @error('poste') is-invalid @enderror" id="poste" placeholder="Poste">
                            @error('poste')<span style="display: block" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="organization" class="form-label">Organization</label>
                            <input type="text" class="form-control" id="organization" name="organization" value="Pixinvent">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="phoneNumber">Phone Number</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text">US (+1)</span>
                                <input type="text" id="phoneNumber" name="phoneNumber" class="form-control" placeholder="202 555 0111">
                            </div>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" placeholder="Address">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="state" class="form-label">State</label>
                            <input class="form-control" type="text" id="state" name="state" placeholder="California">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="zipCode" class="form-label">Zip Code</label>
                            <input type="text" class="form-control" id="zipCode" name="zipCode" placeholder="231465" maxlength="6">
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" wire:click.prevent="updateProfile" class="btn btn-primary me-2 waves-effect waves-light">
                            <span style="display: none;" wire:loading wire:target="updateProfile">Traitement en cours...</span>
                            <span wire:loading.remove wire:target="updateProfile">Sauvegarder</span>
                        </button>
                    </div>

                </div>
                <!-- /Account -->
            </div>

            @elseif($tab == "activity")

            @elseif($tab == "notification")

            @elseif($tab == "security")
                <!-- Change Password -->
                <div class="card mb-4">
                    <h5 class="card-header">Changement de mot de passe</h5>
                    <div class="card-body">
                        <div class="row">
                            <div class="mb-3 col-md-6 form-password-toggle fv-plugins-icon-container">
                                <label class="form-label" for="currentPassword">Ancien mot de passe</label>
                                <div class="input-group input-group-merge has-validation">
                                    <input wire:model.lazy="old_password" id="old_password" type="old_password" class="form-control @error('old_password') is-invalid @enderror" name="old_password" placeholder="Ancien mot de passe">
                                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                </div>
                                @error('old_password')<span style="display: block" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-6 form-password-toggle fv-plugins-icon-container">
                                <label class="form-label" for="newPassword">New Password</label>
                                <div class="input-group input-group-merge has-validation">
                                    <input wire:model.lazy="new_password" id="new_password" type="password" class="form-control @error('new_password') is-invalid @enderror" name="new_password" placeholder="Nouveau mot de passe">
                                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                </div>
                                @error('new_password')<span style="display: block" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-3 col-md-6 form-password-toggle fv-plugins-icon-container">
                                <label class="form-label" for="confirmPassword">Confirm New Password</label>
                                <div class="input-group input-group-merge has-validation">
                                    <input wire:model.lazy="confirm_password" id="confirm_password" type="password" class="form-control @error('confirm_password') is-invalid @enderror" name="confirm_password" placeholder="Confirmation du mot de passe">
                                    <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                </div>
                                @error('confirm_password')<span style="display: block" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-12 mb-4">
                                <h6>Password Requirements:</h6>
                                <ul class="ps-3 mb-0">
                                    <li class="mb-1">Minimum 8 characters long - the more, the better</li>
                                    <li class="mb-1">At least one lowercase character</li>
                                    <li>At least one number, symbol, or whitespace character</li>
                                </ul>
                            </div>
                            <div>
                                <button type="submit" wire:click.prevent="changePassword" class="btn btn-primary me-2 waves-effect waves-light">
                                    <span style="display: none;" wire:loading wire:target="changePassword">Traitement en cours...</span>
                                    <span wire:loading.remove wire:target="changePassword">Sauvegarder</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ Change Password -->
            @endif
        </div>
    </div>
</div>

@push('scripts')

@endpush
