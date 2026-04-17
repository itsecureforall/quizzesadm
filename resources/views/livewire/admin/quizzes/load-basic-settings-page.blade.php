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
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mt-3">
            <li class="breadcrumb-item">
                <a href="{{route('admin.home')}}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{route('admin.quizzes.index')}}">Liste des tests</a>
            </li>
            <li class="breadcrumb-item active">
                {{$quiz->title}}

                @if($quiz->status === 1)
                    <span class="badge bg-label-success mx-2">Published</span>
                @elseif($quiz->status === 2)
                    <span class="badge bg-label-primary mx-2">Review</span>
                @elseif($quiz->status === 3)
                    <span class="badge bg-label-secondary mx-2">Old</span>
                @elseif($quiz->status === 4)
                    <span class="badge bg-label-warning mx-2">SETUP IN PROGRESS</span>
                @elseif($quiz->status === 5)
                    <span class="badge bg-label-dark mx-2">Unpublished</span>
                @else
                    <span class="badge bg-label-info mx-2">EN ATTENTE DE VALIDATION</span>
                @endif
            </li>
        </ol>
    </nav>

    <div class="row mt-4 pt-2">
        <!-- Navigation -->
        <div class="col-lg-3 col-md-4 col-12 mb-md-0 mb-3">
            <h4 class="mb-2">
                <span class="align-middle">Configuration des tests</span>
            </h4>
            <div class="d-flex justify-content-between flex-column mb-2 mb-md-0">
                <ul class="nav nav-align-left nav-pills flex-column" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="{{route('admin.quizzes.basic.settings', ['uuid'=> $quiz->id])}}" class="nav-link active">
                            <i class="ti ti-settings me-1 ti-sm"></i>
                            <span class="align-middle fw-medium">Paramètres de base</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="{{route('admin.quizzes.manage.questions', ['uuid'=> $quiz->id])}}" class="nav-link">
                            <i class="ti ti-list me-1 ti-sm"></i>
                            <span class="align-middle fw-medium">Gestionnaire de questions</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="{{route('admin.quizzes.variants', ['uuid'=> $quiz->id])}}" class="nav-link">
                            <i class="ti ti-rotate-clockwise-2 me-1 ti-sm"></i>
                            <span class="align-middle fw-medium">Variants de tests</span>
                        </a>
                    </li>
                </ul>
            </div>
            <button type="button" class="btn btn-success waves-effect waves-light w-100 mt-3">Activer le test</button>
            <hr>
            <h4 class="mb-2">
                <span class="align-middle">Résultats des tests</span>
            </h4>
            <div class="d-flex justify-content-between flex-column mb-2 mb-md-0">
                <ul class="nav nav-align-left nav-pills flex-column" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="{{route('admin.quizzes.results', ['uuid'=> $quiz->id])}}" class="nav-link">
                            <i class="ti ti-briefcase me-1 ti-sm"></i>
                            <span class="align-middle fw-medium">Tableau des résultats</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- /Navigation -->

        <!-- FAQ's -->
        <div class="col-lg-9 col-md-9 col-12">
            <div class="card mb-4">
                <h5 class="card-header">Paramètres initiaux</h5>
                <div class="card-body">
                    <form wire:submit="saveParams" novalidate="novalidate">
                        <div class="row">
                            <div class="col-12 mt-3">
                                <div class="row">
                                    <label class="form-label" for="visibility">Visibilité du quiz</label>
                                    <div class="col-md mb-md-0 mb-2">
                                        <div class="form-check custom-option custom-option-basic">
                                            <label class="form-check-label custom-option-content" for="customRadioTemp1">
                                                <input wire:model.live.debounce.150ms="visibility" name="customRadioTemp" class="form-check-input" type="radio" value="PUBLIC" id="customRadioTemp1">
                                                <span class="custom-option-header">
                                                        <span class="h6 mb-0">PUBLIC</span>
                                                      </span>
                                                <span class="custom-option-body">
                                                        <small>Test gratuit</small>
                                                      </span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md">
                                        <div class="form-check custom-option custom-option-basic">
                                            <label class="form-check-label custom-option-content" for="customRadioTemp2">
                                                <input wire:model.live.debounce.150ms="visibility" name="customRadioTemp" class="form-check-input" type="radio" value="PRIVATE" id="customRadioTemp2">
                                                <span class="custom-option-header">
                                                        <span class="h6 mb-0">PRIVATE</span>
                                                      </span>
                                                <span class="custom-option-body">
                                                        <small>Test accessible en privé</small>
                                                      </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-4 mt-3">
                                <label for="type" class="form-label">Niveau</label>
                                <select wire:model.live.debounce.150ms="level" id="level" class="form-select">
                                    <option value="">Selectionnez un niveau</option>
                                    <option value="EASY">EASY</option>
                                    <option value="MEDIUM">MEDIUM</option>
                                    <option value="DIFFICULT">DIFFICULT</option>
                                    <option value="EXPERT">EXPERT</option>
                                    <option value="MIXTE">MIXTE</option>
                                </select>
                                @error('level') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>

                            <div class="col-4 mt-3">
                                <label for="type" class="form-label">Type de quiz</label>
                                <select wire:model.live.debounce.150ms="type" id="type" class="form-select">
                                    <option value="">Selectionnez un type de quiz</option>
                                    <option value="TEST">TEST</option>
                                    <option value="EVALUATION">EVALUATION</option>
                                    <option value="EXAM">EXAM</option>
                                </select>
                                @error('type') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>

                            <div class="col-4 mt-3">
                                <label for="config" class="form-label">Type de configuration </label>
                                <select wire:model.live.debounce.150ms="config" id="config" class="form-select">
                                    <option value="">Selectionnez une configuration</option>
                                    <option value="RANDOM">RANDOM</option>
                                    <option value="FIXED">FIXED</option>
                                    <option value="MANUAL">MANUAL</option>
                                </select>
                                @error('config') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>

                            <div class="col-12 mt-3">
                                <label for="course" class="form-label">Cours</label>
                                <select wire:model.live.debounce.150ms="course" id="course" class="form-select">
                                    <option value="">Selectionnez un cours</option>
                                    @foreach($courses as $key => $course)
                                        <option value="{{$course->id}}">{{$course->title}}</option>
                                    @endforeach
                                </select>
                                @error('course') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>

                            @if($type === 'EVALUATION')
                            <div class="col-12 mt-3">
                                <label for="section" class="form-label">Section</label>
                                <select wire:model.blur="section" id="section" class="form-select">
                                    <option value="">Selectionnez une section</option>
                                    @foreach($sections as $key => $section)
                                        <option value="{{$section->id}}">{{$section->title}}</option>
                                    @endforeach
                                </select>
                                @error('section') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>
                            @endif

                            <div class="col-12 mt-3">
                                <x-forms.input-text label="Titre" name="title" placeholder="Entrez le titre" wire:model.blur="title" />
                            </div>

                            <div class="col-12 mt-3">
                                <div class="form-group @error('description') textarea-is-invalid @enderror">
                                    <div wire:ignore>
                                        <x-forms.textarea
                                            label="Courte description"
                                            id="description"
                                            name="description"
                                            placeholder="Courte description"
                                            content="{!! $description !!}"
                                            wire:model.blur="description"
                                        />
                                    </div>
                                    @error('description') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <div class="row">
                                    <div class="col-4">
                                        <x-forms.input-text label="Score maximum possible" name="max_grade" placeholder="Entrez le score maximum possible" wire:model.blur="max_grade" />
                                    </div>
                                    <div class="col-4">
                                        <x-forms.input-text label="Taux de validation" name="passing_grade" placeholder="Entrez le taux de validation" wire:model.blur="passing_grade" />
                                    </div>
                                    <div class="col-4">
                                        <x-forms.input-text label="Nombre maximum de question" name="max_number_questions" placeholder="Entrez un nombre maximum de question" wire:model.blur="max_number_questions" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="row">
                                    <div class="col-6">
                                        <x-forms.input-time label="Durée" name="length_of_quiz" placeholder="Entrez la durée" wire:model.blur="length_of_quiz" />
                                    </div>
                                    <div class="col-6">
                                        <label for="unit" class="form-label">Unité </label>
                                        <select wire:model.blur="unit" id="unit" class="form-select">
                                            <option value="">Selectionnez une unité</option>
                                            <option value="POINT">POINT</option>
                                            <option value="PERCENT">PERCENT</option>
                                        </select>
                                        @error('unit') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div>
                <button type="submit" class="btn btn-primary waves-effect waves-light" wire:click="saveParams">Enregistrer</button>
            </div>
        </div>
        <!-- /FAQ's -->
    </div>
</div>
@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>

    <script>
        ClassicEditor
            .create( document.querySelector( '#description' ))
            .then(editor => {
                editor.model.document.on('change:data', () => {
                @this.set('description', editor.getData());
                })
            })
            .catch( error => {
                console.error( error );
            } );
    </script>
@endpush
