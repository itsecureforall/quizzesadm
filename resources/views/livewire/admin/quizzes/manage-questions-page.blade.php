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
        <div class="col-lg-3 col-md-3 col-12 mb-md-0 mb-3">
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
                        <a href="{{route('admin.quizzes.manage.questions', ['uuid'=> $quiz->id])}}" class="nav-link active">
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
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                <div class="d-flex flex-column justify-content-center">
                    <h4 class="mb-1 mt-3">Gestionnaire de questions</h4>
                    <p class="text-muted">{{$quiz->title}}</p>
                </div>
                <div class="d-flex align-content-center flex-wrap gap-3">
                    <div class="d-flex gap-3">
                        <button class="btn btn-warning waves-effect" wire:click="">
                            <span style="display: none;" wire:loading wire:target=""><i class="fa fa-spinner fa-spin"></i></span>
                            Changer position question
                        </button>
                    </div>
                    <a href="{{route('admin.quizzes.add.question', ['uuid'=> $quiz->id])}}" type="submit" class="btn btn-primary waves-effect waves-light" wire:click="createQuiz('save')">Ajouter question</a>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-3 bg-white px-4 py-2" style="background: #ffffff;">
                <div class="d-flex align-items-center">
                    Total questions
                </div>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <div class="dropdown d-none d-sm-flex me-3">
                        <button type="button" class="btn dropdown-toggle px-0 show" data-bs-toggle="dropdown" aria-expanded="true">
                            <i class="ti ti-calendar"></i> Catégorie
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end" style="position: absolute; inset: auto 0px 0px auto; margin: 0px; transform: translate3d(0px, -38.5965px, 0px);">
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Today</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Yesterday</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last 7 Days</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last 30 Days</a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Current Month</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last Month</a>
                            </li>
                        </ul>
                    </div>
                    <div class="search-box position-relative me-3">
                        <input wire:model.live.debounce.150ms="search" type="text" class="form-control shadow-none text-dark rounded-0 border-0" placeholder="Search quiz">
                        <button type="submit" class="bg-transparent text-primary border-0" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%);">
                            <i class="flaticon-search-interface-symbol"></i>
                        </button>
                    </div>
                    <button class="btn btn-link p-0" type="button">
                        <i class="flaticon-dots"></i>
                    </button>
                </div>
            </div>
            <style>
                .question-container .question_essence, .question-container .answer_container, .question-container .rich-text-answer-area--disabled {
                    word-break: break-word;
                    font-family: Aktiv Grotesk , sans-serif;
                    -moz-osx-font-smoothing: grayscale;
                    -webkit-font-smoothing: antialiased;
                    font-size: 1rem;
                    line-height: 1.5rem;
                    font-weight: 400;
                    letter-spacing: 0;
                    text-decoration: inherit;
                    text-transform: inherit;
                    max-width: 1024px;
                }
                .question-container .question_essence {
                    max-width: 684px;
                    margin-top: 14px;
                    margin-bottom: 12px;
                    font-weight: 400;
                }
                .question-container .question_essence p {
                    font-weight: 400 !important;
                    margin-top: 8px;
                    margin-bottom: 8px;
                }
                .question-container .answer_container.correct-answer-container {
                    /*background-color: #f0fdf8;*/
                    border-radius: 6px;
                    padding-right: 15px;
                }
                .question-container .answer_container {
                    max-width: 850px;
                    margin-bottom: 5px;
                    display: flex;
                    flex-direction: row;
                    flex-wrap: nowrap;
                    align-items: flex-start;
                    padding-left: 8px;
                }
                .answer_container p{
                    margin-top: 5px;
                    margin-bottom: 5px;
                }
            </style>

            <div class="questions-management-list-container">
                @foreach($quiz->questions()->get() as $key => $question)
                    <div id="question_{{$key}}">
                        <div class="questions-management-list card mb-3">
                            <div class="card-body h-100 p-3">
                                <div class="question-header-container d-flex justify-content-between">
                                    <h6 class="fw-normal mb-2">
                                        Q.{{ $loop->iteration }}
                                    </h6>
                                    <div class="d-flex">
                                        @if($question->section)
                                            <div class="me-3">
                                                <span class="badge bg-label-{{getColorInArray($loop->iteration)}}">Chapitre {{$question->section->position}}</span>
                                            </div>
                                        @endif

                                        <div class="me-3">
                                        <span>Type
                                            <strong>
                                                @if($question->type_answer === 'MULTIPLE_CHOICE')
                                                    Multiple choice
                                                @elseif($question->type_answer === 'CHECK_BOX')
                                                    Check box
                                                @else

                                                @endif
                                            </strong>
                                        </span>
                                        </div>

                                        <div class="me-3">
                                            <span>Point <strong>{{$question->point}}</strong> </span>
                                        </div>

                                        <div class="me-3" class="dropdown">
                                            <button class="btn p-0" type="button" id="teamMemberList" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ti ti-dots-vertical ti-sm text-muted"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="teamMemberList">
                                                <a class="dropdown-item" href="{{route('admin.quizzes.edit.question',['uuid'=>$question->id])}}">Modifier</a>
                                                <a class="dropdown-item" href="javascript:void(0);">Copier dans</a>
                                                <a class="dropdown-item" href="javascript:void(0);">Supprimer</a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="question-management-content-wrapper">
                                    <div class="question-container">
                                        <div class="question_essence">
                                            {!! $question->question !!}
                                        </div>
                                        <div class="question_answers">
                                            <ul class="answer-with-marker">
                                                @foreach($question->options()->get() as $keyOption => $option)
                                                    <li class="answer_container answer-preview-container p-2 mb-2 @if($option->correct) bg-label-success text-dark correct-answer-container @endif">
                                                        <div class="mb-0"> {!! $option->option !!}</div>
                                                    </li>
                                                @endforeach
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @endforeach
            </div>
        </div>
        <!-- /FAQ's -->
    </div>
</div>
