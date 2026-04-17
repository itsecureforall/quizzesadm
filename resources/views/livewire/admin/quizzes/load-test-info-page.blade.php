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
                <span class="align-middle">Configuration du test</span>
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
            <div class="card">
                <div class="card-header d-flex justify-content-between py-3">
                    <h5 class="card-title mb-0">Statistics</h5>
                    <small class="text-muted">Updated 1 month ago</small>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="badge rounded-pill bg-label-primary me-3 p-2">
                            <i class="ti ti-chart-pie-2 ti-sm"></i>
                        </div>
                        <div class="card-info">
                            <h5 class="mb-0">230k</h5>
                            <small>Sales</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between">
                    <div class="card-title mb-0">
                        <h5 class="mb-0">Résumé de la configuration</h5>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                        <li class="mb-1 pb-1 d-flex justify-content-between align-items-center">
                            <div class="badge bg-label-success rounded p-2"><i class="ti ti-check ti-sm"></i></div>
                            <div class="d-flex justify-content-between w-100 flex-wrap">
                                <h6 class="mb-0 ms-3">Emails</h6>
                            </div>
                        </li>
                        <li class="mb-1 pb-1 d-flex justify-content-between align-items-center">
                            @if($quiz->questions()->count() >= $quiz->max_number_questions)
                                <div class="badge bg-label-success rounded p-2"><i class="ti ti-check ti-sm"></i></div>
                                <div class="d-flex justify-content-between w-100 flex-wrap">
                                    <h6 class="mb-0 ms-3">{{$quiz->questions()->count()}} questions ont été créées. </h6>
                                </div>
                            @else
                                <div class="badge bg-label-danger rounded p-2"><i class="ti ti-loader ti-sm"></i></div>
                                <div class="d-flex justify-content-between w-100 flex-wrap">
                                    <h6 class="mb-0 ms-3">Il faut au minimum {{$quiz->max_number_questions}} questions pour activer le quiz</h6>
                                </div>
                            @endif
                        </li>
                        <li class="mb-1 pb-1 d-flex justify-content-between align-items-center">
                            @if($quiz->config === 'FIXED')
                                @if($quiz->questions()->count() >= $quiz->max_number_questions)
                                    <div class="badge bg-label-success rounded p-2"><i class="ti ti-check ti-sm"></i></div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap">
                                        <h6 class="mb-0 ms-3">Ordre fixe des questions et réponses activé.</h6>
                                    </div>
                                @else
                                    <div class="badge bg-label-danger rounded p-2"><i class="ti ti-loader ti-sm"></i></div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap">
                                        <h6 class="mb-0 ms-3">Il faut au minimum {{$quiz->max_number_questions}} questions pour activer le quiz</h6>
                                    </div>
                                @endif

                            @elseif($quiz->config === 'RANDOM')
                                @if($quiz->configs_random()->count())
                                    @if($quiz->questions_random()->count())
                                    @else
                                    @endif
                                @else
                                    <div class="badge bg-label-danger rounded p-2"><i class="ti ti-loader ti-sm"></i></div>
                                    <div class="d-flex justify-content-between w-100 flex-wrap">
                                        <h6 class="mb-0 ms-3">Créez au moins un ensemble de tests ou désactivez la configuration fixe. </h6>
                                    </div>
                                @endif
                            @else
                                @if($quiz->configs_manual()->count())
                                --
                                @else
                                @endif
                            @endif
                        </li>
                        <li class="mb-1 pb-1 d-flex justify-content-between align-items-center">
                            <div class="badge bg-label-success rounded p-2"><i class="ti ti-check ti-sm"></i></div>
                            <div class="d-flex justify-content-between w-100 flex-wrap">
                                <h6 class="mb-0 ms-3">Note de réussite au test : 50 %.</h6>
                            </div>
                        </li>
                        <li class="mb-1 pb-1 d-flex justify-content-between align-items-center">
                            <div class="badge bg-label-success rounded p-2"><i class="ti ti-check ti-sm"></i></div>
                            <div class="d-flex justify-content-between w-100 flex-wrap">
                                <h6 class="mb-0 ms-3">Le test est en mode d'accès "Lien public".</h6>
                            </div>
                        </li>
                        <li class="mb-1 pb-1 d-flex justify-content-between align-items-center">
                            <div class="badge bg-label-success rounded p-2"><i class="ti ti-check ti-sm"></i></div>
                            <div class="d-flex justify-content-between w-100 flex-wrap">
                                <h6 class="mb-0 ms-3">terminer l’intégralité du test : 30 min.</h6>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /FAQ's -->
    </div>
</div>
