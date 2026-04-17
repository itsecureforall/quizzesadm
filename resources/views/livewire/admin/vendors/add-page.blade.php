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
            <h4 class="py-3 mb-2"><span class="text-muted fw-light">eCommerce /</span> Order List</h4>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-2">
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div id="sticky-wrapper" class="sticky-wrapper" style="height: 85.8004px;">
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                        <h5 class="card-title mb-sm-0 me-2">Sticky Action Bar</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <!-- 1. Delivery Address -->
                            <h5 class="mb-4">1. Delivery Address</h5>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="name_vendor" class="form-label">Nom vendor</label>
                                    <input wire:model.lazy="name_vendor" type="text" class="form-control" id="name_vendor" placeholder="">
                                    @error('name_vendor') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="url_vendor" class="form-label">Site editeur</label>
                                    <input wire:model.lazy="url_vendor" type="text" class="form-control" id="url_vendor" placeholder="">
                                    @error('url_vendor') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="col-12" wire:ignore>
                                    <label for="type_partnership_vendor" class="form-label">Type partenariat</label>
                                    <select wire:model.debounce.500ms="type_partnership_vendor" id="type_partnership_vendor" class="select2 form-select form-select-lg">
                                        <option value="Formation">Formation</option>
                                        <option value="Solution">Solutions de sécurité</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="short_description_vendor" class="form-label">Courte description</label>
                                    <textarea wire:model="short_description_vendor" id="short_description_vendor" class="form-control" id="editor" rows="5"></textarea>
                                    @error('short_description_vendor') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="col-12" wire:ignore>
                                    <label for="description_vendor" class="form-label">Description</label>
                                    <textarea wire:model.lazy="description_vendor" class="form-control" id="description_vendor" rows="8"></textarea>
                                    @error('description_vendor') <div class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label style="width: 100%;" for="new_image_name_label" class="form-label">Image</label>
                                    <input wire:model.lazy="new_image" id="new_image" type="file" class="form-control">
                                    @error('new_image') <div class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>

                                @if ($new_image)
                                    <div class="col-md-6">
                                        <img class="img-fluid" src="{{ $new_image->temporaryUrl() }}">
                                    </div>
                                @endif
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

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>

    <script>
        ClassicEditor
            .create( document.querySelector( '#description_vendor' ))
            .then(editor => {
                editor.model.document.on('change:data', () => {
                    @this.set('description_vendor', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser Select2
            $('#type_partnership_vendor').select2({
                placeholder: "Select a user",
                allowClear: true
            }).on('change', function () {
                // Cela déclenche une mise à jour de la propriété dans Livewire
                var selectedValue = $(this).val(); // Récupérer la valeur sélectionnée
                @this.set('type_partnership_vendor', selectedValue);
            });

            // Réinitialiser Select2 en cas de mise à jour Livewire
            Livewire.hook('element.updated', function (el, component) {
                alert("o");
                if (el.querySelector('#type_partnership_vendor')) {
                    $('#type_partnership_vendor').select2({
                        placeholder: "Select a user",
                        allowClear: true
                    });
                }
            });

            window.livewire.on('data_change_event',()=>{
                alert("o");
            });
        });
    </script>

@endpush
