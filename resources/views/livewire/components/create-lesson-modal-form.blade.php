<x-modal :modalTitle="$titleModal" :eventName="$eventModal" :modalType="'add'" :modalSize="'modal-xl'">
    <div x-data="{ openType: $wire.entangle('lesson_type_lesson').live }">
        <div class="row mb-3">
            <label for="learner_accessibility_lesson" class="form-label">Disponibilité</label>
            <div class="col-md mb-md-0 mb-2">
                <div class="form-check custom-option custom-option-basic">
                    <label class="form-check-label custom-option-content" for="learner_accessibility_lesson_1">
                        <input wire:model.blur="learner_accessibility_lesson" class="form-check-input @error('learner_accessibility_lesson') is-invalid state-invalid @enderror" type="radio" value="FREE" id="learner_accessibility_lesson_1">
                        <span style="padding: 0" class="custom-option-header"><span class="h6 mb-0">Libre</span><span class="text-muted"></span></span><span class="custom-option-body"><small></small> </span>
                    </label>
                </div>
            </div>
            <div class="col-md">
                <div class="form-check custom-option custom-option-basic">
                    <label class="form-check-label custom-option-content" for="learner_accessibility_lesson_2">
                        <input wire:model.blur="learner_accessibility_lesson" class="form-check-input @error('learner_accessibility_lesson') is-invalid state-invalid @enderror" type="radio" value="PAID" id="learner_accessibility_lesson_2">
                        <span class="custom-option-header"><span class="h6 mb-0">Sur abbonnement</span><span class="text-muted"></span></span><span class="custom-option-body"><small></small> </span>
                    </label>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <x-forms.input-text label="Titre" name="title_lesson" placeholder="Entrez le titre" wire:model.blur="title_lesson" />
        </div>

        <div class="row mb-3">
            <label for="lesson_type_lesson" class="form-label">Type de lesson</label>
            @foreach($types as $keyType => $type)
                <div class="col-md mb-md-0 mb-2">
                    <div class="form-check custom-option custom-option-basic">
                        <label class="form-check-label custom-option-content" for="{{$keyType}}">
                            <input wire:model.blur="lesson_type_lesson" class="form-check-input @error('lesson_type_lesson') is-invalid state-invalid @enderror" type="radio" value="{{$keyType}}" id="{{$keyType}}">
                            <span class="custom-option-header"><span class="h6 mb-0">{{$type}}</span><span class="text-muted"></span></span><span class="custom-option-body"><small></small> </span>
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="col-md-12 mb-3" x-show="openType === 'TEXT'">
            <div class="form-group @error('content_lesson') textarea-is-invalid @enderror" wire:ignore>
                <x-forms.textarea
                    label="Contenu de la lesson"
                    id="content_lesson"
                    name="content_lesson"
                    placeholder="Lesson"
                    content=""
                    id="content_lesson"
                    wire:model.blur="content_lesson"
                />
            </div>
            @error('content_lesson') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
        </div>
    </div>

</x-modal>
@push('scripts')
    <!-- Inclure Sortable.js -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create( document.querySelector( '#content_lesson' ))
            .then(editor => {
                window.content_lesson = editor;
                editor.model.document.on('change:data', () => {
                    @this.set('content_lesson', editor.getData());
                });
            })
            .catch( error => {
                console.error( error );
            } );

        document.addEventListener('livewire:init', () => {
            Livewire.on('refreshParent', function () {
                if (window.content_lesson) {
                    //window.editor.destroy();
                    content_lesson.setData('');
                }
            });
        });
    </script>
@endpush
