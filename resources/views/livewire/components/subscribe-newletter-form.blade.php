<div class="tp-contact-lucation-area bg-position-default pt-105 pb-80" style="background: #f3f3f3">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-40">
                <div class="tp-contact-lucation-wrapper wow fadeInUp" data-wow-delay=".3s" data-wow-duration="1s">
                    <h3 class="tp-contact-lucation-title">Cotonou Bénin</h3>
                    <div class="tp-contact-lucation-content d-flex">
                        <div class="tp-contact-lucation-inner">
                            <span><i style="font-size: 14px;margin-right: 10px;color: #35639c" class="fas fa-phone-flip"></i> <a href="tel:+22997346464">+229 97 34 64 64</a></span>
                            <span><i style="font-size: 14px;margin-right: 10px;color: #35639c" class="fas fa-envelope"></i><a href="mailto:contact@admsecur.com">contact@admsecur.com</a></span>
                            <span><i style="font-size: 14px;margin-right: 10px;color: #35639c" class="fas fa-map-location"></i><a href="https://maps.app.goo.gl/Cc3Dk7J6PKLBbQL6A" target="_blank">Immeuble ATIOGBE A. Estelle sise à Jéricho C/661, Rue ESGIS derrière la banque BIIC ex BIBE, Cotonou BP: 01 BP 3009 Cotonou BENIN</a></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-40">
                <div class="tp-contact-lucation-wrapper  wow fadeInUp" data-wow-delay=".5s" data-wow-duration="1s">
                    <h3 class="tp-contact-lucation-title">S'inscrire au Newletter</h3>
                    <div class="tp-contact-lucation-content">
                        <p class="tp-footer-email-bus m-10">Recevez nos mises à jour directement dans votre boîte de réception.</p>
                        <div class="tp-contact-lucation-inner" style="position: relative">
                            <div class="d-flex">
                                <input
                                    style="background: none;border: 1px solid #3d354b;width: 100%;height: 48px;border-radius: 15px;padding: 0 10px;color: var(--tp-common-white);padding-right: 50px;"
                                    class="@error('email') is-invalid state-invalid @enderror"
                                    wire:model.lazy="email"
                                    type="email"
                                    name="email"
                                    id="email"
                                    placeholder="Entrer l'adresse e-mail">
                                <button
                                    style="position: absolute;width: 48px;height: 48px;background: var(--tp-blue-2);border-radius: 15px;text-align: center;line-height: 51px;right: 0;top: 0;"
                                    class=""
                                    wire:click.prevent="subscribe()"
                                    type="submit">
                                    <i class="flaticon-up-right-arrow text-white"></i>
                                </button>
                            </div>
                            @error('email') <span style="color: #e23930;">{{$message}}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
