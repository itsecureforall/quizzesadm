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
    <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">Gestion des cours /</span><span class="fw-medium"> Modifier cours</span>
    </h4>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
        <div class="d-flex flex-column justify-content-center">
            <h4 class="mb-1 mt-3">Modifier un cours</h4>
            <p class="text-muted"></p>
        </div>
        <div class="d-flex align-content-center flex-wrap gap-3">
            <div class="d-flex gap-3">
                <button class="btn btn-danger waves-effect" wire:click="editCourse('cancel')" wire:confirm="Vous etes sur de vouloir annuler ?">Annuler</button>
            </div>
            <button type="submit" class="btn btn-warning waves-effect waves-light" wire:click="editCourse('save')">Modifier</button>
        </div>
    </div>

    <div class="row mt-3" x-data="{ showExamInputs: $wire.entangle('type').live }">
        <!-- First etape-->
        <form wire:submit="editCourse" novalidate="novalidate">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Informations de base -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Informations de base</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md mb-md-0 mb-2">
                                    <div class="form-check custom-option custom-option-basic">
                                        <label class="form-check-label custom-option-content" for="customRadioTemp1">
                                            <input wire:model.blur="learner_accessibility" class="form-check-input @error('learner_accessibility') is-invalid state-invalid @enderror" type="radio" value="FREE" id="customRadioTemp1">
                                            <span class="custom-option-header">
                                                <span class="h6 mb-0">Gratuit</span>
                                                <span class="text-muted"></span>
                                                </span>
                                            <span class="custom-option-body">
                                                    <small></small>
                                                </span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-check custom-option custom-option-basic">
                                        <label class="form-check-label custom-option-content" for="customRadioTemp2">
                                            <input wire:model.blur="learner_accessibility" class="form-check-input @error('learner_accessibility') is-invalid state-invalid @enderror" type="radio" value="PAID" id="customRadioTemp2">
                                            <span class="custom-option-header">
                                                <span class="h6 mb-0">Payant</span>
                                                <span class="text-muted"></span>
                                                </span>
                                            <span class="custom-option-body">
                                                    <small></small>
                                                </span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="form-label" for="type">Type du cours</label>
                                        <select
                                            class="form-select @error('type') is-invalid state-invalid @enderror"
                                            wire:model.blur="type">
                                            <option value="">Selectionnez le type de cours</option>
                                            <option value="CERTIFICATE">PRÉPARATION À LA CERTIFICATION</option>
                                            <option value="CURSUS">CURSUS</option>
                                            <option value="COURS">COURS</option>
                                        </select>
                                    </div>
                                    @error('type') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="form-label" for="difficulty_level">Niveau de difficulté</label>
                                        <select
                                            class="form-control @error('difficulty_level') is-invalid state-invalid @enderror"
                                            wire:model.blur="difficulty_level">
                                            <option value="">Selectionnez le niveau de difficulté</option>
                                            <option value="BEGINNER">INITIATION</option>
                                            <option value="ADVANCED">AVANCÉ</option>
                                            <option value="INTERMEDIATE">INTERMÉDIAIRE</option>
                                            <option value="CONFIRMED">CONFIRMÉ</option>
                                            <option value="EXPERT">EXPERTISE</option>
                                        </select>
                                    </div>
                                    @error('difficulty_level') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>

                                <div class="col-sm-4">
                                    <x-forms.input-text label="Version" name="version" placeholder="Entrez la version" wire:model.blur="version" />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="form-label" for="vendor">Organisme</label>
                                        <select
                                            class="form-control @error('vendor') is-invalid state-invalid @enderror"
                                            wire:model.blur="vendor"
                                            id="vendor">
                                            <option value="">Selectionnez un organisme de formation</option>
                                            @foreach($vendors as $vendor)
                                                <option value="{{$vendor->id}}" >{{$vendor->name_vendor}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('vendor') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="form-label" for="category">Catégorie du cours</label>
                                        <select
                                            class="form-control @error('category') is-invalid state-invalid @enderror"
                                            id="category"
                                            wire:model.blur="category">
                                            <option value="">Selectionnez une catégorie</option>
                                            @foreach($categories as $category)
                                                <option value="{{$category->id}}">{{$category->name_category}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('category') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="col-sm-4">
                                    <x-forms.input-text label="Référence" name="reference" placeholder="Entrez une reference" wire:model.blur="reference" />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-8">
                                    <x-forms.input-text label="Titre" name="title" placeholder="Entrez le titre" wire:model.blur="title" />
                                </div>
                                <div class="col-sm-4">
                                    <x-forms.input-text label="Acronym" name="acronym" placeholder="Entrez un acronym" wire:model.blur="acronym" />
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <x-forms.input-text label="Sous-titre" name="subtitle" placeholder="Entrez le sous-titre" wire:model.blur="subtitle" />
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-group @error('short_description') textarea-is-invalid @enderror" wire:ignore>
                                    <x-forms.textarea
                                        label="Brève description*"
                                        id="short_description"
                                        name="short_description"
                                        placeholder="Brève description"
                                        content="{!! $short_description!!}"
                                        id="short_description"
                                        wire:model.blur="short_description"
                                    />
                                </div>
                                @error('short_description') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-group @error('description') textarea-is-invalid @enderror">
                                    <div wire:ignore>
                                        <x-forms.textarea
                                            label="Description du cours*"
                                            id="description"
                                            name="description"
                                            placeholder="Entrez une description du cours"
                                            content="{!! $description !!}"
                                            id="description"
                                            wire:model.blur="description"
                                        />
                                    </div>
                                    @error('description') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <x-forms.input-text label="Durée du cours en jour" name="duration_days" placeholder="Entrez la durée en jour" wire:model.blur="duration_days" />
                                </div>
                                <div class="col-sm-6">
                                    <x-forms.input-text label="Durée du cours en heure" name="duration_hours" placeholder="Entrez la durée en heure" wire:model.blur="duration_hours" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Informations de base-->

                    <!-- Détails du contenu -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Détails du contenu</h5>
                        </div>
                        <div class="card-body">
                            <div class="row gy-2">

                                <div class="form-group @error('operational_objectives') textarea-is-invalid @enderror">
                                    <div wire:ignore>
                                        <x-forms.textarea
                                            label="Objectifs Opérationnels*"
                                            id="operational_objectives"
                                            name="operational_objectives"
                                            placeholder="Entrez les objectifs opérationnels du cours"
                                            content="{!! $operational_objectives !!}"
                                            wire:model.blur="operational_objectives"
                                        />
                                    </div>
                                    @error('operational_objectives') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>

                                <div class="form-group @error('learning_objectives') textarea-is-invalid @enderror">
                                    <div wire:ignore>
                                        <x-forms.textarea
                                            label="Objectifs Pédagogiques*"
                                            id="learning_objectives"
                                            name="learning_objectives"
                                            placeholder="Entrez les objectifs pédagogiques du cours"
                                            content="{!! $learning_objectives !!}"
                                            wire:model.blur="learning_objectives"
                                        />
                                    </div>
                                    @error('learning_objectives') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>

                                <div class="form-group @error('target_audience') textarea-is-invalid @enderror">
                                    <div wire:ignore>
                                        <x-forms.textarea
                                            label="Public visé*"
                                            id="target_audience"
                                            name="target_audience"
                                            placeholder="Précisez le public visé  du cours"
                                            content="{!! $target_audience !!}"
                                            wire:model.blur="target_audience"
                                        />
                                    </div>
                                    @error('target_audience') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="form-group @error('requirement') textarea-is-invalid @enderror">
                                    <div wire:ignore>
                                        <x-forms.textarea
                                            label="Prérequis*"
                                            id="requirement"
                                            name="requirement"
                                            placeholder="Précisez les prérequis du cours"
                                            content="{!! $requirement !!}"
                                            wire:model.blur="requirement"
                                        />
                                    </div>
                                    @error('requirement') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                                <div class="form-group @error('course_content') textarea-is-invalid @enderror">
                                    <div wire:ignore>
                                        <x-forms.textarea
                                            label="Programme du cours*"
                                            id="course_content"
                                            name="course_content"
                                            placeholder="Précisez le contenu du programme du cours"
                                            content="{!! $course_content !!}"
                                            wire:model.blur="course_content"
                                        />
                                    </div>
                                    @error('course_content') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Détails du contenu -->

                    <!-- Détails de l'examen -->
                    <div class="card mb-4" x-show="showExamInputs === 'CERTIFICATE'">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Détails de l'examen</h5>
                        </div>
                        <div class="card-body">
                            <div class="row gy-2">
                                <div class="col-md-8">
                                    <x-forms.input-text label="Nom examen" name="exam_name" placeholder="Entrez le nom de l'examen" wire:model.blur="exam_name" />
                                </div>
                                <div class="col-md-4">
                                    <x-forms.input-text label="Code examen" name="exam_code" placeholder="Entrez le code de l'examen" wire:model.blur="exam_code" />
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group @error('requirement') textarea-is-invalid @enderror">
                                        <div wire:ignore>
                                            <x-forms.textarea
                                                label="Description examen*"
                                                id="exam_description"
                                                name="exam_description"
                                                placeholder="Décrire le contenu de l'examen"
                                                content="{{$exam_description}}"
                                                wire:model.blur="exam_description"
                                            />
                                        </div>
                                        @error('exam_description') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <x-forms.input-text label="Prix examen" name="exam_price" placeholder="Entrez le prix de l'examen" wire:model.blur="exam_price" />
                                </div>
                                <div class="col-md-4">
                                    <x-forms.input-text label="Nombres de questions" name="exam_number_question" placeholder="Entrez le nombre de question de l'examen" wire:model.blur="exam_number_question" />
                                </div>
                                <div class="col-md-4">
                                    <x-forms.input-text label="Durée examen" name="exam_duration" placeholder="Entrez la durée examen" wire:model.blur="exam_duration" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Détails de l'examen -->

                    <!-- Accessibilité du cours -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Accessibilité du cours</h5>
                        </div>
                        <div class="card-body">
                            <div class="border-top py-3">
                                <div class="d-flex justify-content-between align-items-center ">
                                    <h6 class="mb-0">Accessibilité en salle de classe à distance </h6>
                                    <div class="w-25 d-flex justify-content-end">
                                        <x-forms.input-checkbox-switch name="accessibility_remote_classroom" wire:model.blur="accessibility_remote_classroom" value="{{ $accessibility_remote_classroom }}"/>
                                    </div>
                                </div>
                                <small class="option-text">Ce cours sera t-il disponible en distanciel ?</small>
                            </div>
                            <div class="border-top py-3">
                                <div class="d-flex justify-content-between align-items-center ">
                                    <h6 class="mb-0">Accessibilité en salle de classe en présentiel</h6>
                                    <div class="w-25 d-flex justify-content-end">
                                        <x-forms.input-checkbox-switch name="accessibility_classroom" wire:model.blur="accessibility_classroom" />
                                    </div>
                                </div>
                                <small class="option-text">Ce cours sera t-il disponible en présentiel ?</small>
                            </div>
                            <div class="border-top py-3">
                                <div class="d-flex justify-content-between align-items-center ">
                                    <h6 class="mb-0">Accessibilité dans les locaux de l'entreprise</h6>
                                    <div class="w-25 d-flex justify-content-end">
                                        <x-forms.input-checkbox-switch name="accessibility_on_company_premises" wire:model.blur="accessibility_on_company_premises" />
                                    </div>
                                </div>
                                <small class="option-text">Ce cours sera t-il disponible en présentiel dans les locaux du demandeur ?</small>
                            </div>
                            <div class="border-top py-3">
                                <div class="d-flex justify-content-between align-items-center ">
                                    <h6 class="mb-0">Accessibilité en apprentissage en ligne</h6>
                                    <div class="w-25 d-flex justify-content-end">
                                        <x-forms.input-checkbox-switch name="accessibility_e_learning" wire:model.blur="accessibility_e_learning" />
                                    </div>
                                </div>
                                <small class="option-text">Ce cours sera t-il disponible en e-learning ?</small>
                            </div>
                            <div class="border-top py-3">
                                <div class="d-flex justify-content-between align-items-center ">
                                    <h6 class="mb-0">Prix de l'examen</h6>
                                    <div class="w-25 d-flex justify-content-end">
                                        <x-forms.input-checkbox-switch name="price_with_exam" wire:model.blur="price_with_exam" />
                                    </div>
                                </div>
                                <small class="option-text">Le coût de l'examen sera t-il inclus dans le coût de la formation ?</small>
                            </div>
                            <div class="border-top py-3">
                                <div class="d-flex justify-content-between align-items-center ">
                                    <h6 class="mb-0">Affichage du prix</h6>
                                    <div class="w-25 d-flex justify-content-end">
                                        <x-forms.input-checkbox-switch name="show_price" wire:model.blur="show_price" />
                                    </div>
                                </div>
                                <small class="option-text">Le coût de la formation, sera-t-il affiché sur le site (sans le volet e-learning) ?</small>
                            </div>
                        </div>
                    </div>
                    <!-- /Accessibilité du cours -->

                    <!-- Visibilité et prix du cours -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Prix du cours </h5>
                        </div>
                        <div class="card-body">
                            <div class="row pt-3">
                                <div class="col">
                                    <x-forms.input-text label="Prix de la formation (salle de classe)" name="price_classroom" placeholder="Entrez le prix de la formation" wire:model.blur="price_classroom" />
                                </div>
                                <div class="col">
                                    <x-forms.input-text label="Ancien prix de la formation (salle de classe)" name="old_price_classroom" placeholder="Entrez l'ancien prix" wire:model.blur="old_price_classroom" />
                                </div>
                            </div>
                            <div class="row pt-3">
                                <div class="col">
                                    <x-forms.input-text label="Prix de la formation (e-learning)" name="price_e_learning" placeholder="Entrez le prix de la formation" wire:model.blur="price_e_learning" />
                                </div>
                                <div class="col">
                                    <x-forms.input-text label="Ancien prix de la formation (e-learning)" name="old_price_e_learning" placeholder="Entrez l'ancien prix" wire:model.blur="old_price_e_learning" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Visibilité et prix du cours -->
                </div>

                <div class="col-lg-4">
                    <!-- Meta données -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Meta données</h5>
                        </div>
                        <div class="card-body">
                            <div class="row gy-2">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="tagging">Tags </label>
                                        <div class="form-control-wrap">
                                            <div class="form-control-select" wire:ignore>
                                                <select
                                                    wire:model.blur="tagging"
                                                    multiple
                                                    class="form-select js-select2 @error('tagging') is-invalid state-invalid @enderror"
                                                    id="tagging">
                                                    @foreach($tags as $tag)
                                                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('tagging') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <x-forms.input-text label="Meta titre" name="meta_title" placeholder="Entrez le meta title" wire:model.blur="meta_title" />
                                </div>
                                <div class="col-md-12">
                                    <x-forms.input-text label="Meta keywords" name="meta_keywords" placeholder="keyword1,keyword2,keyword3" wire:model.blur="meta_keywords" />
                                </div>
                                <div class="col-md-12" style="">
                                    <div class="form-group">
                                        <label class="form-label" for="meta_description">Meta description du cours*</label>
                                        <textarea
                                            rows="3"
                                            wire:model.lazy="meta_description"
                                            class="form-control form-control-sm"
                                            id="meta_description"
                                            placeholder="Description*"></textarea>
                                    </div>
                                    @error('meta_description') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Meta données-->

                    <!-- Thumbnail -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Thumbnail</h5>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="width: 100%;" for="Thumbnail" class="form-label">Thumbnail File Upload</label>
                                    <input wire:model.lazy="thumbnail" id="Thumbnail" type="file" class="form-control">
                                </div>
                                <p class="font-14 color-gray">Size: 575px X 450px (1MB), File Support: JPG, JPEG, PNG</p>
                                @error('new_image') <div class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>

                            @if ($thumbnail)
                                <div style="box-shadow: 0 0.25rem 1.125rem rgba(75, 70, 92, 0.1);">
                                    <img class="img-fluid" src="{{ $thumbnail->temporaryUrl() }}">
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- /Thumbnail-->

                    <!-- Cover -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Cover</h5>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="width: 100%;" for="cover" class="form-label">Cover</label>
                                    <input wire:model.lazy="cover" id="cover" type="file" class="form-control">
                                </div>
                                <p class="font-14 color-gray">Size: 1200px x 627px (1MB), File Support: JPG, JPEG, PNG</p>
                                @error('new_image') <div class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>

                            @if ($cover)
                                <div style="box-shadow: 0 0.25rem 1.125rem rgba(75, 70, 92, 0.1);">
                                    <img class="img-fluid" src="{{ $cover->temporaryUrl() }}">
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- /Cover-->
                </div>
            </div>
        </form>
        <!-- /First etape -->
    </div>
</div>
@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/super-build/ckeditor.js"></script>
    <script>
        CKEDITOR.ClassicEditor
            .create(document.getElementById("exam_description"),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'link', 'uploadImage',  'codeBlock', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'fr',
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                        supportAllValues: true
                    },
                    htmlSupport: {
                        allow: [
                            {
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }
                        ]
                    },
                    htmlEmbed: {
                        showPreviews: true
                    },
                    link: {
                        decorators: {
                            addTargetToExternalLinks: true,
                            defaultProtocol: 'https://',
                            toggleDownloadable: {
                                mode: 'manual',
                                label: 'Downloadable',
                                attributes: {
                                    download: 'file'
                                }
                            }
                        }
                    },
                    mention: {
                        feeds: [
                            {
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }
                        ]
                    },
                    removePlugins: [
                        // These two are commercial, but you can try them out without registering to a trial.
                        'ExportPdf',
                        'ExportWord',
                        'AIAssistant',
                        'CKBox',
                        'CKFinder',
                        'EasyImage',
                        // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                        // Storing images as Base64 is usually a very bad idea.
                        // Replace it on production website with other solutions:
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                        // 'Base64UploadAdapter',
                        'MultiLevelList',
                        'RealTimeCollaborativeComments',
                        'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory',
                        'PresenceList',
                        'Comments',
                        'TrackChanges',
                        'TrackChangesData',
                        'RevisionHistory',
                        'Pagination',
                        'WProofreader',
                        // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                        // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                        'MathType',
                        // The following features are part of the Productivity Pack and require additional license.
                        'SlashCommand',
                        'Template',
                        'DocumentOutline',
                        'FormatPainter',
                        'TableOfContents',
                        'PasteFromOfficeEnhanced',
                        'CaseChange'
                    ]})
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('exam_description', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
        CKEDITOR.ClassicEditor
            .create(document.getElementById("short_description"),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'link', 'uploadImage',  'codeBlock', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'fr',
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                        supportAllValues: true
                    },
                    htmlSupport: {
                        allow: [
                            {
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }
                        ]
                    },
                    htmlEmbed: {
                        showPreviews: true
                    },
                    link: {
                        decorators: {
                            addTargetToExternalLinks: true,
                            defaultProtocol: 'https://',
                            toggleDownloadable: {
                                mode: 'manual',
                                label: 'Downloadable',
                                attributes: {
                                    download: 'file'
                                }
                            }
                        }
                    },
                    mention: {
                        feeds: [
                            {
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }
                        ]
                    },
                    removePlugins: [
                        // These two are commercial, but you can try them out without registering to a trial.
                        'ExportPdf',
                        'ExportWord',
                        'AIAssistant',
                        'CKBox',
                        'CKFinder',
                        'EasyImage',
                        // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                        // Storing images as Base64 is usually a very bad idea.
                        // Replace it on production website with other solutions:
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                        // 'Base64UploadAdapter',
                        'MultiLevelList',
                        'RealTimeCollaborativeComments',
                        'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory',
                        'PresenceList',
                        'Comments',
                        'TrackChanges',
                        'TrackChangesData',
                        'RevisionHistory',
                        'Pagination',
                        'WProofreader',
                        // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                        // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                        'MathType',
                        // The following features are part of the Productivity Pack and require additional license.
                        'SlashCommand',
                        'Template',
                        'DocumentOutline',
                        'FormatPainter',
                        'TableOfContents',
                        'PasteFromOfficeEnhanced',
                        'CaseChange'
                    ]})
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('short_description', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
        CKEDITOR.ClassicEditor
            .create(document.getElementById("description"),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'link', 'uploadImage',  'codeBlock', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'fr',
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                        supportAllValues: true
                    },
                    htmlSupport: {
                        allow: [
                            {
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }
                        ]
                    },
                    htmlEmbed: {
                        showPreviews: true
                    },
                    link: {
                        decorators: {
                            addTargetToExternalLinks: true,
                            defaultProtocol: 'https://',
                            toggleDownloadable: {
                                mode: 'manual',
                                label: 'Downloadable',
                                attributes: {
                                    download: 'file'
                                }
                            }
                        }
                    },
                    mention: {
                        feeds: [
                            {
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }
                        ]
                    },
                    removePlugins: [
                        // These two are commercial, but you can try them out without registering to a trial.
                        'ExportPdf',
                        'ExportWord',
                        'AIAssistant',
                        'CKBox',
                        'CKFinder',
                        'EasyImage',
                        // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                        // Storing images as Base64 is usually a very bad idea.
                        // Replace it on production website with other solutions:
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                        // 'Base64UploadAdapter',
                        'MultiLevelList',
                        'RealTimeCollaborativeComments',
                        'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory',
                        'PresenceList',
                        'Comments',
                        'TrackChanges',
                        'TrackChangesData',
                        'RevisionHistory',
                        'Pagination',
                        'WProofreader',
                        // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                        // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                        'MathType',
                        // The following features are part of the Productivity Pack and require additional license.
                        'SlashCommand',
                        'Template',
                        'DocumentOutline',
                        'FormatPainter',
                        'TableOfContents',
                        'PasteFromOfficeEnhanced',
                        'CaseChange'
                    ]})
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('description', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
        CKEDITOR.ClassicEditor
            .create(document.getElementById("operational_objectives"),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'link', 'uploadImage',  'codeBlock', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'fr',
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                        supportAllValues: true
                    },
                    htmlSupport: {
                        allow: [
                            {
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }
                        ]
                    },
                    htmlEmbed: {
                        showPreviews: true
                    },
                    link: {
                        decorators: {
                            addTargetToExternalLinks: true,
                            defaultProtocol: 'https://',
                            toggleDownloadable: {
                                mode: 'manual',
                                label: 'Downloadable',
                                attributes: {
                                    download: 'file'
                                }
                            }
                        }
                    },
                    mention: {
                        feeds: [
                            {
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }
                        ]
                    },
                    removePlugins: [
                        // These two are commercial, but you can try them out without registering to a trial.
                        'ExportPdf',
                        'ExportWord',
                        'AIAssistant',
                        'CKBox',
                        'CKFinder',
                        'EasyImage',
                        // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                        // Storing images as Base64 is usually a very bad idea.
                        // Replace it on production website with other solutions:
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                        // 'Base64UploadAdapter',
                        'MultiLevelList',
                        'RealTimeCollaborativeComments',
                        'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory',
                        'PresenceList',
                        'Comments',
                        'TrackChanges',
                        'TrackChangesData',
                        'RevisionHistory',
                        'Pagination',
                        'WProofreader',
                        // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                        // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                        'MathType',
                        // The following features are part of the Productivity Pack and require additional license.
                        'SlashCommand',
                        'Template',
                        'DocumentOutline',
                        'FormatPainter',
                        'TableOfContents',
                        'PasteFromOfficeEnhanced',
                        'CaseChange'
                    ]})
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('operational_objectives', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
        CKEDITOR.ClassicEditor
            .create(document.getElementById("learning_objectives"),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'link', 'uploadImage',  'codeBlock', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'fr',
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                        supportAllValues: true
                    },
                    htmlSupport: {
                        allow: [
                            {
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }
                        ]
                    },
                    htmlEmbed: {
                        showPreviews: true
                    },
                    link: {
                        decorators: {
                            addTargetToExternalLinks: true,
                            defaultProtocol: 'https://',
                            toggleDownloadable: {
                                mode: 'manual',
                                label: 'Downloadable',
                                attributes: {
                                    download: 'file'
                                }
                            }
                        }
                    },
                    mention: {
                        feeds: [
                            {
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }
                        ]
                    },
                    removePlugins: [
                        // These two are commercial, but you can try them out without registering to a trial.
                        'ExportPdf',
                        'ExportWord',
                        'AIAssistant',
                        'CKBox',
                        'CKFinder',
                        'EasyImage',
                        // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                        // Storing images as Base64 is usually a very bad idea.
                        // Replace it on production website with other solutions:
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                        // 'Base64UploadAdapter',
                        'MultiLevelList',
                        'RealTimeCollaborativeComments',
                        'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory',
                        'PresenceList',
                        'Comments',
                        'TrackChanges',
                        'TrackChangesData',
                        'RevisionHistory',
                        'Pagination',
                        'WProofreader',
                        // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                        // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                        'MathType',
                        // The following features are part of the Productivity Pack and require additional license.
                        'SlashCommand',
                        'Template',
                        'DocumentOutline',
                        'FormatPainter',
                        'TableOfContents',
                        'PasteFromOfficeEnhanced',
                        'CaseChange'
                    ]})
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('learning_objectives', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
        CKEDITOR.ClassicEditor
            .create(document.getElementById("target_audience"),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'link', 'uploadImage',  'codeBlock', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'fr',
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                        supportAllValues: true
                    },
                    htmlSupport: {
                        allow: [
                            {
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }
                        ]
                    },
                    htmlEmbed: {
                        showPreviews: true
                    },
                    link: {
                        decorators: {
                            addTargetToExternalLinks: true,
                            defaultProtocol: 'https://',
                            toggleDownloadable: {
                                mode: 'manual',
                                label: 'Downloadable',
                                attributes: {
                                    download: 'file'
                                }
                            }
                        }
                    },
                    mention: {
                        feeds: [
                            {
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }
                        ]
                    },
                    removePlugins: [
                        // These two are commercial, but you can try them out without registering to a trial.
                        'ExportPdf',
                        'ExportWord',
                        'AIAssistant',
                        'CKBox',
                        'CKFinder',
                        'EasyImage',
                        // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                        // Storing images as Base64 is usually a very bad idea.
                        // Replace it on production website with other solutions:
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                        // 'Base64UploadAdapter',
                        'MultiLevelList',
                        'RealTimeCollaborativeComments',
                        'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory',
                        'PresenceList',
                        'Comments',
                        'TrackChanges',
                        'TrackChangesData',
                        'RevisionHistory',
                        'Pagination',
                        'WProofreader',
                        // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                        // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                        'MathType',
                        // The following features are part of the Productivity Pack and require additional license.
                        'SlashCommand',
                        'Template',
                        'DocumentOutline',
                        'FormatPainter',
                        'TableOfContents',
                        'PasteFromOfficeEnhanced',
                        'CaseChange'
                    ]})
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('target_audience', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
        CKEDITOR.ClassicEditor
            .create(document.getElementById("requirement"),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'link', 'uploadImage',  'codeBlock', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'fr',
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                        supportAllValues: true
                    },
                    htmlSupport: {
                        allow: [
                            {
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }
                        ]
                    },
                    htmlEmbed: {
                        showPreviews: true
                    },
                    link: {
                        decorators: {
                            addTargetToExternalLinks: true,
                            defaultProtocol: 'https://',
                            toggleDownloadable: {
                                mode: 'manual',
                                label: 'Downloadable',
                                attributes: {
                                    download: 'file'
                                }
                            }
                        }
                    },
                    mention: {
                        feeds: [
                            {
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }
                        ]
                    },
                    removePlugins: [
                        // These two are commercial, but you can try them out without registering to a trial.
                        'ExportPdf',
                        'ExportWord',
                        'AIAssistant',
                        'CKBox',
                        'CKFinder',
                        'EasyImage',
                        // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                        // Storing images as Base64 is usually a very bad idea.
                        // Replace it on production website with other solutions:
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                        // 'Base64UploadAdapter',
                        'MultiLevelList',
                        'RealTimeCollaborativeComments',
                        'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory',
                        'PresenceList',
                        'Comments',
                        'TrackChanges',
                        'TrackChangesData',
                        'RevisionHistory',
                        'Pagination',
                        'WProofreader',
                        // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                        // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                        'MathType',
                        // The following features are part of the Productivity Pack and require additional license.
                        'SlashCommand',
                        'Template',
                        'DocumentOutline',
                        'FormatPainter',
                        'TableOfContents',
                        'PasteFromOfficeEnhanced',
                        'CaseChange'
                    ]})
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('requirement', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
        CKEDITOR.ClassicEditor
            .create(document.getElementById("course_content"),
                {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'subscript', 'superscript', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'outdent', 'indent', '|',
                            'alignment', '|',
                            'link', 'uploadImage',  'codeBlock', '|',
                            'sourceEditing'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    language: 'fr',
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                            { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                            { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                        ]
                    },
                    placeholder: '',
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                        supportAllValues: true
                    },
                    htmlSupport: {
                        allow: [
                            {
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }
                        ]
                    },
                    htmlEmbed: {
                        showPreviews: true
                    },
                    link: {
                        decorators: {
                            addTargetToExternalLinks: true,
                            defaultProtocol: 'https://',
                            toggleDownloadable: {
                                mode: 'manual',
                                label: 'Downloadable',
                                attributes: {
                                    download: 'file'
                                }
                            }
                        }
                    },
                    mention: {
                        feeds: [
                            {
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }
                        ]
                    },
                    removePlugins: [
                        // These two are commercial, but you can try them out without registering to a trial.
                        'ExportPdf',
                        'ExportWord',
                        'AIAssistant',
                        'CKBox',
                        'CKFinder',
                        'EasyImage',
                        // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                        // Storing images as Base64 is usually a very bad idea.
                        // Replace it on production website with other solutions:
                        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                        // 'Base64UploadAdapter',
                        'MultiLevelList',
                        'RealTimeCollaborativeComments',
                        'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory',
                        'PresenceList',
                        'Comments',
                        'TrackChanges',
                        'TrackChangesData',
                        'RevisionHistory',
                        'Pagination',
                        'WProofreader',
                        // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                        // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                        'MathType',
                        // The following features are part of the Productivity Pack and require additional license.
                        'SlashCommand',
                        'Template',
                        'DocumentOutline',
                        'FormatPainter',
                        'TableOfContents',
                        'PasteFromOfficeEnhanced',
                        'CaseChange'
                    ]})
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('course_content', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser Select2
            $('#tagging').select2({
                placeholder: "Selectionnez un tag",
                allowClear: true,
                multiple:true
            }).on('change', function () {
                // Cela déclenche une mise à jour de la propriété dans Livewire
                var selectedValue = $(this).val(); // Récupérer la valeur sélectionnée
            @this.set('tagging', selectedValue);
            });

            // Réinitialiser Select2 en cas de mise à jour Livewire
            Livewire.hook('element.updated', function (el, component) {
                alert("o");
                if (el.querySelector('#tagging')) {
                    $('#tagging').select2({
                        placeholder: "Selectionnez un tag",
                        allowClear: true,
                        ultiple:true
                    });
                }
            });

            // let choiseTags = document.querySelector('#choiseTags');
            // choiseTags.addEventListener('change', () => {
            //     let data = choiseTags.value;
            //     @this.set('choiseTags', data);
            // });


        });
    </script>
@endpush

