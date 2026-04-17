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
            <li class="breadcrumb-item active">Liste des quiz</li>
        </ol>
    </nav>

    <h5 class="card-header my-3">.........</h5>


    <div class="row">
        <div class="col-12 col-lg-2">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Filters</h5>
                </div>
                <div class="card-body">
                    <small class="text-light fw-medium">Type de quiz</small>
                    <div class="form-check form-check-primary mt-3">
                        <input wire:model.live.debounce.150ms="filterByTypeQuiz" class="form-check-input" type="checkbox" value="TEST" id="type1">
                        <label class="form-check-label text-info" for="TEST"> TEST </label>
                    </div>
                    <div class="form-check form-check-warning mt-3">
                        <input wire:model.live.debounce.150ms="filterByTypeQuiz" class="form-check-input" type="checkbox" value="EVALUATION" id="type3">
                        <label class="form-check-label text-warning" for="type3"> EVALUATION </label>
                    </div>
                    <div class="form-check form-check-danger mt-3">
                        <input wire:model.live.debounce.150ms="filterByTypeQuiz" class="form-check-input" type="checkbox" value="EXAM" id="type4">
                        <label class="form-check-label text-danger" for="type4"> EXAM </label>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body">
                    <small class="text-light fw-medium">Vendor</small>
                    @foreach($vendors as $key => $vendor)
                        <div class="form-check mt-3">
                            <input wire:model.live.debounce.150ms="filterByVendor" class="form-check-input" type="checkbox" value="{{$vendor->id}}" id="vendor_{{$key}}">
                            <label class="form-check-label" for="vendor_{{$key}}"> {{$vendor->name_vendor}} </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
       <div class="col-12 col-lg-10">
           <div class="d-flex align-items-center justify-content-between mb-3">
               <div class="d-flex align-items-center">
                   <div class="card-buttons" x-data="{ tab: $wire.entangle('filterByStatus').live }">
                       <button :class="{ 'btn-primary': tab === null }" type="button" x-on:click="$wire.clickSelectTab({{false}})" class="btn btn-sm m-2" style="margin-right: 0 !important;">All Quizzes</button>
                       <button :class="{ 'btn-primary': tab === {{0}} }" type="button" x-on:click="$wire.clickSelectTab({{0}})" class="btn btn-sm m-2" style="margin-right: 0 !important;">Paiding</button>
                       <button :class="{ 'btn-primary': tab === {{1}} }" type="button" x-on:click="$wire.clickSelectTab({{1}})" class="btn btn-sm m-2" style="margin-right: 0 !important;">Published</button>
                       <button :class="{ 'btn-primary': tab === {{2}} }" type="button" x-on:click="$wire.clickSelectTab({{2}})" class="btn btn-sm m-2" style="margin-right: 0 !important;">Waiting for review</button>
                       <button :class="{ 'btn-primary': tab === {{4}} }" type="button" x-on:click="$wire.clickSelectTab({{4}})" class="btn btn-sm m-2" style="margin-right: 0 !important;">Draft</button>
                       <button :class="{ 'btn-primary': tab === {{5}} }" type="button" x-on:click="$wire.clickSelectTab({{5}})" class="btn btn-sm m-2" style="margin-right: 0 !important;">Unpublished</button>
                       <button :class="{ 'btn-primary': tab === {{3}} }" type="button" x-on:click="$wire.clickSelectTab({{3}})" class="btn btn-sm m-2" style="margin-right: 0 !important;">Old</button>
                   </div>
               </div>
               <div class="d-flex align-items-center mt-3 mt-lg-0">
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
           <div class="row mb-5">
               @foreach($quizzes as $keyQuiz => $quiz)
                   <div class="col-xl-6 col-lg-6 col-md-6">
                       <div class="card mb-3">
                           <div class="card-body h-100 p-3">
                               <div class="d-flex justify-content-between">
                                   <h6 class="fw-normal mb-2">{{$quiz->vendor->name_vendor}} {{$quiz->course->acronym}}</h6>
                                   <div>
                                       @if($quiz->type === 'TEST')
                                           <span class="badge bg-label-primary">TEST</span>
                                       @elseif($quiz->type === 'EVALUATION')
                                           <span class="badge bg-label-warning">EVALUATION</span>
                                       @else
                                           <span class="badge bg-label-danger">EXAM</span>
                                       @endif

                                       @if($quiz->status === 1)
                                           <span class="badge bg-label-success">Published</span>
                                       @elseif($quiz->status === 2)
                                           <span class="badge bg-label-primary">Review</span>
                                       @elseif($quiz->status === 3)
                                           <span class="badge bg-label-secondary">Old</span>
                                       @elseif($quiz->status === 4)
                                           <span class="badge bg-label-warning">Draft</span>
                                       @elseif($quiz->status === 5)
                                           <span class="badge bg-label-dark">Unpublished</span>
                                       @else
                                           <span class="badge bg-label-info">Paiding</span>
                                       @endif

                                       @if($quiz->language === 'EN')
                                           <span class="badge bg-primary">EN</span>
                                       @else
                                           <span class="badge bg-primary">FR</span>
                                       @endif
                                   </div>

                               </div>
                               <div class="d-flex justify-content-between align-items-end mt-1">
                                   <div class="role-heading">
                                       <h4 class="mb-1 fs-5 @if($quiz->type === 'TEST') text-info @elseif($quiz->type === 'EVALUATION') text-warning @else text-danger @endif">{{$quiz->title}}</h4>
                                       <a href="{{route('admin.quizzes.info', ['uuid'=>$quiz->id])}}"><span>Gérer quiz</span></a>
                                   </div>
                                   <a href="javascript:void(0);" class="text-muted"><i class="ti ti-copy ti-md"></i></a>
                               </div>
                           </div>
                       </div>
                   </div>
               @endforeach
                   <div class="col-xl-6 col-lg-6 col-md-6">
                       <div class="card mb-3">
                           <div class="row h-100">
                               <div class="col-sm-5">
                                   <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-3">
                                       <img src="{{asset('auth/img/illustrations/boy-with-laptop-light.png')}}" class="img-fluid mt-sm-4 mt-md-0" alt="add-new-roles" width="83">
                                   </div>
                               </div>
                               <div class="col-sm-7">
                                   <div class="card-body text-sm-end text-center ps-sm-0 p-3">
                                       <a href="{{route('admin.quizzes.add.quiz')}}" class="btn btn-primary mb-2 text-nowrap add-new-role waves-effect waves-light">
                                           Ajouter quiz
                                       </a>
                                       <p class="mb-0 mt-1">Add quiz, if it does not exist</p>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
           </div>
       </div>
    </div>
</div>
