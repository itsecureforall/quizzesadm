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
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
        <div class="d-flex flex-column justify-content-center gap-2 gap-sm-0">
            <h4 class="py-3 mb-2"><span class="text-muted fw-light">Gestion des étudiants /</span> Ajouter un discount code</h4>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-2"></div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div id="sticky-wrapper" class="sticky-wrapper" style="height: 85.8004px;">
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                        <h5 class="card-title mb-sm-0 me-2">Discount code</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="row g-3">
                                <div class="col-6">
                                    <label for="coupon_code_name" class="form-label">coupon_code_name</label>
                                    <div class="input-group" x-data="discountForm()">
                                        <input wire:model="discountCode" x-model="discountCode" type="text" id="coupon_code_name" class="form-control" placeholder="Entrez le coupon_code_name" aria-label="Recipient's username" aria-describedby="button-addon2">
                                        <button class="btn btn-outline-primary waves-effect" type="button" id="button-addon2" @click="generateCode()">Générer</button>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label for="coupon_type" class="form-label">Type</label>
                                    <select wire:model.blur="coupon_type" id="coupon_type" class="form-select">
                                        <option value="">Selectionnez un type</option>
                                        <option value="Global">Global</option>
                                        <option value="Course">Course</option>
                                        <option value="Test">Test</option>
                                    </select>
                                    @error('coupon_type') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="col-6">
                                    <x-forms.input-text label="Période de validité (en jour)" name="period_validity" placeholder="Entrez une période de validité (en jour)" wire:model.blur="period_validity" />
                                </div>
                                <div class="col-6">
                                    <x-forms.input-number label="Discount" name="percentage" placeholder="Entrez le discount" wire:model.blur="percentage" />
                                </div>
                                <div class="col-6">
                                    <x-forms.input-text label="minimum_amount" name="minimum_amount" placeholder="Entrez le minimum_amount" wire:model.blur="minimum_amount" />
                                </div>
                                <div class="col-6">
                                    <x-forms.input-number label="Nombre maximum d'utilisation" name="maximum_use_limit" placeholder="Entrez le nombre maximum d'utilisation" wire:model.blur="maximum_use_limit" />
                                </div>
                            </div>
                            <div class="pt-4">
                                <button wire:click.prevent="storeOrUpdate" type="submit" class="btn btn-primary me-sm-3 me-1 waves-effect waves-light">
                                    <span style="display: none;" wire:loading wire:target="storeOrUpdate"><i class="fa fa-spinner fa-spin"></i></span>
                                    <span style="display: none;" wire:loading wire:target="new_image"><i class="fa fa-spinner fa-spin"></i></span>
                                    Submit</button>
                                <button type="reset" class="btn btn-label-secondary waves-effect">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<script>
    function discountForm() {
        return {
            discountCode: '',
            generateCode() {
                this.discountCode = 'DISCOUNT' + Math.random().toString(36).substr(2, 9).toUpperCase();
            }
        }
    }
</script>
