<div class="wow fadeInUp" data-wow-delay=".4s" data-wow-duration="1s">
    <div class="row">
        <div class="col-lg-6 col-sm-6">
            <div class="tp-contact-single-input mb-3">
                <input wire:model.lazy="lastname" type="text" name="lastname" id="lastname" class="form-control @error('lastname') is-invalid @enderror" required placeholder="Nom *">
                @error('lastname')<span style="display: initial" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-lg-6 col-sm-6">
            <div class="tp-contact-single-input mb-3">
                <input wire:model.lazy="firstname" type="text" name="firstname" id="firstname" class="form-control @error('firstname') is-invalid @enderror" required placeholder="Prénom *">
                @error('firstname')<span style="display: initial" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-lg-6 col-sm-6">
            <div class="tp-contact-single-input mb-3">
                <input wire:model.lazy="email" type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" required placeholder="Courriel (professionnel recommandé) *">
                @error('email')<span style="display: initial" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-lg-6 col-sm-6">
            <div class="tp-contact-single-input mb-3">
                <input wire:model.lazy="phone_number" type="text" name="phone_number" id="phone_number" required class="form-control @error('phone_number') is-invalid @enderror" placeholder="Numéro de téléphone *">
                @error('phone_number')<span style="display: initial" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-lg-6 col-sm-6">
            <div class="tp-contact-single-input mb-3">
                <input wire:model.lazy="job" type="text" name="job" id="job" required class="form-control @error('job') is-invalid @enderror" placeholder="Poste (facultatif)">
                @error('job')<span style="display: initial" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-lg-6 col-sm-6">
            <div class="tp-contact-single-input mb-3">
                <input wire:model.lazy="company" type="text" name="company" id="company" class="form-control @error('company') is-invalid @enderror" required placeholder="Société (facultatif)">
                @error('company')<span style="display: initial" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="col-lg-12 col-sm-12">
            <div class="tp-contact-single-input mb-3">
                <select style="height: 60px;border-radius: 15px;background-color: var(--tp-grey-4);border: 1px solid transparent;padding-left: 26px;padding-right: 26px;" wire:model.lazy="country" name="country" class="@error('country') is-invalid @enderror">
                    <option value="" data-name-en="">Selectionnez votre pays</option>
                    @foreach(all_country() as $key =>  $country)
                        <option value="{{$key}}" data-name-en="{{$country['name']}}">{{$country['name']}}</option>
                    @endforeach
                </select>
                @error('country') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
            </div>
        </div>
        <div class="col-lg-12 col-sm-12">
            <div class="tp-contact-single-input mb-3">
                <input wire:model.lazy="msg_subject" type="text" name="msg_subject" id="msg_subject" class="form-control @error('msg_subject') is-invalid @enderror" required placeholder="Sujet du message *">
                @error('msg_subject')<span style="display: initial" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-lg-12 col-md-12">
            <div class="tp-contact-single-textarea mb-3">
                <textarea wire:model.lazy="msg" name="msg" class="form-control @error('msg') is-invalid @enderror" id="msg" cols="30" rows="8" required placeholder="De quoi voulez-vous discuter avec nous ?"></textarea>
                @error('msg')<span style="display: initial" class="invalid-feedback" role="alert">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-lg-12 col-sm-12">
            <div class="form-check mb-3">
                <label class="form-check-label" for="flexCheckDefault">
                    <input wire:model.lazy="checked" type="checkbox" id="flexCheckDefault">
                    Oui, j'autorise ADMSECUR à utiliser mes données à des fins marketing et commerciales.
                </label>
            </div>
        </div>
        <div class="col-lg-12 col-sm-12">
            <p style="font-size: 14px;">Vous pouvez vous désabonner de ces communications à tout moment. Consultez notre <a href="https://www.admsecur.com/politique-de-confidentialite/" target="_blank" rel="noopener">Politique de confidentialité</a> pour en savoir plus.</p>
            <strong style="font-size: 14px;">En cliquant sur « Envoyer » ci-dessous, vous autorisez ADMSECUR à stocker et traiter les données personnelles soumises ci-dessus afin de prendre contact avec vous.</strong>
        </div>
        <div class="tp-contact-btn-2">
            <button wire:loading.attr="disabled"
                    wire:target="contactMessage"
                    wire:click.prevent="contactMessage" type="submit" class="tp-btn" >
                <span wire:loading wire:target="contactMessage" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Envoyer</button>
            <p class="ajax-response"></p>
        </div>
    </div>
</div>
