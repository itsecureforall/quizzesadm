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
<div class="container-xxl flex-grow-1 container-p-y" x-data="{ tab: window.location.hash ? window.location.hash : $wire.entangle('selectedTab').live, ifCertificate:open }">
    <h4 class="py-3 mb-0">
        <span class="text-muted fw-light" style="font-size: 15px">Cours /</span><span class="fw-medium">{{$course->title}}</span>
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="course-header-banner position-relative">
                    <img src="{{asset('auth/img/course-banner.png')}}" alt="Banner image" class="rounded-top">
                    <div class="position-absolute" style="top: 10px; right: 20px;">
                        <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                            <li class="list-inline-item d-flex gap-1">
                                @if($course->status === 0)
                                    <span class="badge bg-info">Pending</span>
                                @elseif($course->status === 1)
                                    <span class="badge bg-success">Published</span>
                                @elseif($course->status === 2)
                                    <span class="badge bg-success">For review</span>
                                @elseif($course->status === 3)
                                    <span class="badge bg-danger">Hold</span>
                                @elseif($course->status === 4)
                                    <span class="badge bg-warning">Draft</span>
                                @else
                                    <span class="badge bg-dark">Unpublished</span>
                                @endif
                            </li>
                            <li class="list-inline-item d-flex gap-1"><span class="badge bg-warning">{{$course->learner_accessibility}}</span></li>
                        </ul>
                    </div>
                </div>
                <div class="course-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto mt-3 mt-sm-5 position-relative">
                        <img src="{{$course->thumbnail  ? pictures($course->thumbnail->file_name,$course->thumbnail->collection_name,$course->thumbnail->base_path, 50, 50) : asset('favicon-96x96.png')}}" alt="user image" class="d-block h-auto ms-0 ms-sm-4 rounded course-img">
                    </div>
                    <div class="flex-grow-1 mt-3 mt-sm-5">
                        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                            <div class="course-info">
                                <h4>{{$course->title}}</h4>
                                <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                    <li class="list-inline-item d-flex gap-1">
                                        <i class="ti ti-calendar"></i> Joined April 2021 {{$course->date_created}}
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <a href="{{route('admin.courses.add.lesson', ['uuid'=>$course->id])}}" class="btn btn-primary waves-effect waves-light">
                                    <i class="ti ti-plus me-1"></i>Ajouter lesson
                                </a>
                                <a href="{{route('admin.courses.edit.course', ['uuid'=>$course->id])}}" class="btn btn-warning waves-effect waves-light">
                                    <i class="ti ti-edit me-1"></i> Modifier
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                <li class="nav-item">
                    <a :class="{ 'active': tab === 'overview' }" x-on:click="$wire.clickSelectTab('overview')" class="nav-link active" href="javascript:void(0);"><i class="ti-xs ti ti-user-check me-1"></i> Aperçu</a>
                </li>
                <li class="nav-item">
                    <a :class="{ 'active': tab === 'curriculum' }" x-on:click="$wire.clickSelectTab('curriculum')" class="nav-link" href="javascript:void(0);"><i class="ti-xs ti ti-users me-1"></i> Programme d'études </a>
                </li>
                <li class="nav-item">
                    <a :class="{ 'active': tab === 'quiz' }" x-on:click="$wire.clickSelectTab('quiz')" class="nav-link" href="javascript:void(0);"><i class="ti-xs ti ti-layout-grid me-1"></i> Quiz</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5">
            <!-- About User -->
            <div class="card mb-4">
                <div class="card-body">
                    <small class="card-text text-uppercase">Aperçu</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-user text-heading"></i><span class="fw-medium mx-2 text-heading">Auteur:</span> <span>John Doe</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-check text-heading"></i><span class="fw-medium mx-2 text-heading">difficulty_level:</span> <span>Active</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-crown text-heading"></i><span class="fw-medium mx-2 text-heading">duration_days:</span> <span>Developer</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-flag text-heading"></i><span class="fw-medium mx-2 text-heading">type:</span> <span>USA</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-file-description text-heading"></i><span class="fw-medium mx-2 text-heading">Languages:</span> <span>English</span>
                        </li>
                    </ul>
                    <small class="card-text text-uppercase">Contacts</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-phone-call"></i><span class="fw-medium mx-2 text-heading">Contact:</span>
                            <span>(123) 456-7890</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-brand-skype"></i><span class="fw-medium mx-2 text-heading">Skype:</span>
                            <span>john.doe</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-mail"></i><span class="fw-medium mx-2 text-heading">Email:</span>
                            <span>john.doe@example.com</span>
                        </li>
                    </ul>
                    <small class="card-text text-uppercase">Teams</small>
                    <ul class="list-unstyled mb-0 mt-3">
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-brand-angular text-danger me-2"></i>
                            <div class="d-flex flex-wrap">
                                <span class="fw-medium me-2 text-heading">Backend Developer</span><span>(126 Members)</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="ti ti-brand-react-native text-info me-2"></i>
                            <div class="d-flex flex-wrap">
                                <span class="fw-medium me-2 text-heading">React Developer</span><span>(98 Members)</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <!--/ About User -->

            <!-- Profile Overview -->
            <div class="card mb-4">
                <div class="card-body">
                    <p class="card-text text-uppercase">Overview</p>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-check"></i><span class="fw-medium mx-2">Task Compiled:</span>
                            <span>13.5k</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-layout-grid"></i><span class="fw-medium mx-2">Projects Compiled:</span>
                            <span>146</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="ti ti-users"></i><span class="fw-medium mx-2">Connections:</span> <span>897</span>
                        </li>
                    </ul>
                </div>
            </div>
            <!--/ Profile Overview -->

            @if($course->type === 'CERTIFICATE')
            <!-- Profile Overview -->
            <div class="card mb-4">
                <div class="card-body">
                    <p class="card-text text-uppercase">Détails exam</p>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-check"></i><span class="fw-medium mx-2">Task Compiled:</span>
                            <span>13.5k</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="ti ti-layout-grid"></i><span class="fw-medium mx-2">Projects Compiled:</span>
                            <span>146</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="ti ti-users"></i><span class="fw-medium mx-2">Connections:</span> <span>897</span>
                        </li>
                    </ul>
                </div>
            </div>
            <!--/ Profile Overview -->
            @endif
        </div>
        <div class="col-xl-8 col-lg-7 col-md-7">
            <!--  -->
            <div class="card card-action mb-4" x-show="tab == 'overview'" x-cloak>
                <div class="card-body pb-0">
                    <div class="tp-service-details-content mb-530" >
                        <h3 class="tp-service-details-title mb-15">Description du cours</h3>
                        <div class="tp-service-details-list-3">
                            {!! $course->description !!}
                        </div>
                    </div>
                    <div class="tp-service-details-content mb-30" >
                        <h3 class="tp-service-details-title mb-15">Objectifs</h3>
                        <p><strong style="font-weight: 800">Objectif opérationnel :&nbsp;</strong></p>
                        <div class="tp-service-details-list-3">
                            {!! $course->operational_objectives !!}
                        </div>

                        <p><strong style="font-weight: 800">Objectifs pédagogiques :&nbsp;</strong></p>
                        <div class="tp-service-details-list-3">
                            {!! $course->learning_objectives !!}
                        </div>

                    </div>
                    <div class="tp-service-details-content mb-30" >
                        <h3 class="tp-service-details-title mb-15">Public</h3>
                        <div class="tp-service-details-list-3">
                            {!! $course->target_audience !!}
                        </div>

                    </div>
                    <div class="tp-service-details-content mb-30" >
                        <h3 class="tp-service-details-title mb-15">Prérequis</h3>
                        {!! $course->requirement !!}
                    </div>
                    <div class="tp-service-details-content mb-30" >
                        <h3 class="tp-service-details-title mb-15">Plan de cours</h3>
                        <div class="tp-service-details-list-3">
                            <div class="tp-faq-wrapper">
                                {!! $course->course_content !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/  -->

            <div x-show="tab == 'curriculum'" x-cloak>
                @if($course->sections()->count())
                    <div class="accordion" id="courseSections">
                        @foreach($course->sections()->get() as $keySection => $section)
                            <div class="card accordion-item">
                                <h2 class="accordion-header d-flex align-items-center">
                                    <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#showSection-{{$keySection}}" aria-expanded="false">
                                        {{$section->title}}
                                    </button>
                                </h2>

                                <div id="showSection-{{$keySection}}" class="accordion-collapse collapse" style="">
                                    <div class="card-body">
                                        <ul class="p-0 m-0">
                                            @foreach($section->lessons()->get() as $keyLesson => $lesson)
                                                <li class="d-flex mb-4 pb-1">
                                                    <div class="me-3">
                                                    </div>
                                                    <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                                        <div class="me-2">
                                                            <h6 class="mb-0">Apple iPhone 13</h6>
                                                            <small class="text-muted d-block">Item: #FXZ-4567</small>
                                                        </div>
                                                        <div class="user-progress d-flex align-items-center gap-1">
                                                            <p class="mb-0 fw-medium">$999.29</p>
                                                        </div>
                                                    </div>
                                                </li>
                                                <hr>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="card card-action mb-4">
                        <div class="card-body text-center">
                            <span class="mb-1 card-title">Aucun enregistrement</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

@push('scripts')
 <style>
     .course-info h4{
         padding-top: 10px !important;
     }
 </style>
@endpush
