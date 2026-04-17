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
                        <a href="{{route('admin.quizzes.basic.settings', ['uuid'=> $quiz->id])}}" class="nav-link">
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
                        <a href="{{route('admin.quizzes.variants', ['uuid'=> $quiz->id])}}" class="nav-link active">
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
        <div class="col-lg-9 col-md-9 col-12" x-data="{ config: @entangle('config').live }">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                <div class="d-flex flex-column justify-content-center">
                    <h4 class="mb-1 mt-3">Gestionnaire des variants</h4>
                    <p class="text-muted">{{$quiz->title}}</p>
                </div>

                <div class="d-flex align-content-center flex-wrap gap-3">
                    @if($config === "MANUAL")
                        <button wire:click="selectConfigManual()" type="button" class="btn btn-secondary waves-effect waves-light">
                            <i class="ti ti-arrow-back me-1"></i> Désactiver la configuration manuel
                        </button>
                    @else
                        <button wire:click="selectConfigManual()" type="button" class="btn btn-secondary waves-effect waves-light">
                            Configurer manuellement
                        </button>
                    @endif
                </div>
            </div>
            <div class="card mb-4">
                <!-- Billing Address -->
                <h5 class="card-header">
                    @if($config === "MANUAL")
                        Configurateur d'ensembles de tests
                    @else
                        Ordre des questions
                    @endif
                </h5>
                <div class="card-body">
                    <form wire:submit="configVariants" novalidate="novalidate">
                        <div class="mt-0" x-show="config !== 'MANUAL'">
                            <div class="mt-2 mb-3">
                                <div class="form-labe">Sélectionnez l'une des options :</div>
                                <div class="form-elements form-elements--horizontal">
                                    <div class="form-element form-check mt-3">
                                        <input x-model="config" name="default-radio-1" class="form-check-input" type="radio" value="FIXED" id="config1">
                                        <label class="form-check-label" for="config1"> Ordre fixe des questions et réponses tel que défini dans le gestionnaire de questions </label>
                                    </div>
                                    <div class="form-element form-check mt-3">
                                        <input x-model="config" name="default-radio-1" class="form-check-input" type="radio" value="RANDOM" id="config2">
                                        <label class="form-check-label" for="config2"> Ordre aléatoire des questions et réponses </label>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-5" x-show="config === 'RANDOM'">
                                <div class="col-lg-8">
                                    @if($genericNumber)
                                        <div class="mb-3">
                                            <div class="d-flex">
                                                <div class="col">
                                                    <span class="badge bg-label-primary">Generic</span>
                                                </div>
                                                <div class="col mx-2">
                                                    <input wire:model="min_number_generic" class="form-control" type="number">
                                                    @error('min_number_generic') <div style="display: block"  class="invalid-feedback"> {{$message}}</div> @enderror
                                                </div>
                                                <div class="col">
                                                    questions sur {{$genericNumber}}.
                                                </div>
                                            </div>
                                        </div>

                                    @endif

                                    @foreach($sections as $key => $section)
                                        @if($quiz->questions()->where('course_section_id',$section->id)->count())
                                            <div class="mb-3">
                                                <div class="d-flex">
                                                    <div class="col">
                                                        <span class="badge bg-label-{{getColorInArray($loop->iteration)}}">Chapitre {{$section->position}}</span>
                                                    </div>
                                                    <div class="col mx-2">
                                                        <input wire:model="randoms.{{$key}}" class="form-control" type="text">
                                                        @error('randoms.'.$key) <div style="display: block"  class="invalid-feedback"> {{$message}}</div> @enderror
                                                    </div>
                                                    <div class="col">
                                                        questions sur {{$quiz->questions()->where('course_section_id',$section->id)->count() }}.
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                    @error('randoms') <div style="display: block"  class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mt-0" x-show="config === 'MANUAL'">
                            @if(!$quiz->configs_manual()->count())
                                <div class="alert alert-dark d-flex align-items-baseline" role="alert">
                                <span class="alert-icon alert-icon-lg text-secondary me-2">
                                  <i class="ti ti-help ti-sm"></i>
                                </span>
                                    <div class="d-flex flex-column ps-1">
                                        <h5 class="alert-heading mb-2">Aucun ensemble de tests n'a été créé.</h5>
                                        <p class="mb-0">
                                            Créez au moins un ensemble de tests ou désactivez la configuration manuelle des ensembles de tests.
                                        </p>
                                    </div>
                                </div>
                            @endif

                            <div class="col-12">
                                <button type="button" class="btn btn-primary me-sm-3 me-1 waves-effect waves-light">Créer une nouvelle série</button>
                                <button @click="$dispatch('variants-generator-modal', { uuid: '{{$quiz->id}}' } )" type="button" class="btn btn-label-dark waves-effect" data-bs-dismiss="modal" aria-label="Close">
                                    Générer automatiquement
                                </button>
                            </div>
                            @if($quiz->configs_manual()->count())
                                    <div class="mt-3">
                                        <div class="table-responsive text-nowrap">
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th>
                                                        <div class="form-check mt-3">
                                                            <input class="form-check-input" type="checkbox" value="selectAll" id="selectAll" wire:model="selectAll">
                                                            <label class="form-check-label" for="selectAll">Total des tests ({{$quiz->configs_manual()->count()}})</label>
                                                        </div>
                                                    </th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                                </thead>
                                                <tbody class="table-border-bottom-0">
                                                @foreach($quiz->configs_manual()->orderBy('title')->get() as $key => $config)
                                                    <tr>
                                                        <td>
                                                            <div class="form-check mt-3">
                                                                <input wire:model="toDeleteVIDs" class="form-check-input" type="checkbox" value="{{$config->id}}" id="defaultCheck_{{$key}}">
                                                                <label class="form-check-label" for="defaultCheck_{{$key}}"> {{$config->title}} </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            Number of questions: {{$config->details()->count()}}
                                                        </td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                    <i class="ti ti-dots-vertical"></i>
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                                    <a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-eye me-1"></i> Preview</a>
                                                                    <a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-trash me-1"></i> Delete</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                            @endif
                        </div>
                    </form>
                </div>
                <!-- /Billing Address -->
            </div>

            <div x-show="config !== 'MANUAL'">
                <button type="submit" class="btn btn-primary waves-effect waves-light" wire:click="configVariants">Enregistrer</button>
            </div>

        </div>
        <!-- /FAQ's -->
    </div>
    <livewire:components.variants-generator-form @saved="close" />
</div>
