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
        <span class="text-muted fw-light">Gestion des cours / </span><span class="fw-medium"> liste des cours</span>
    </h4>

    <div class="row">
        <div class="col-12 col-lg-2">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Filters</h5>
                </div>
                <div class="card-body">
                    <small class="text-light fw-medium">Type de quiz</small>
                    <div class="form-check form-check-primary mt-3">
                        <input class="form-check-input" type="checkbox" value="TEST" id="type1">
                        <label class="form-check-label text-primary" for="TEST"> TEST </label>
                    </div>
                    <div class="form-check form-check-info mt-3">
                        <input class="form-check-input" type="checkbox" value="FREE TEST" id="type2">
                        <label class="form-check-label text-info" for="type2"> FREE TEST </label>
                    </div>
                    <div class="form-check form-check-warning mt-3">
                        <input class="form-check-input" type="checkbox" value="EVALUATION" id="type3">
                        <label class="form-check-label text-warning" for="type3"> EVALUATION </label>
                    </div>
                    <div class="form-check form-check-danger mt-3">
                        <input class="form-check-input" type="checkbox" value="EXAM" id="type4">
                        <label class="form-check-label text-danger" for="type4"> EXAM </label>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-12 col-lg-10">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                <div class="d-flex flex-column justify-content-center gap-2 gap-sm-0">
                </div>
                <div class="d-flex align-content-center flex-wrap gap-2">
                    <a href="{{route('admin.courses.add.course')}}" class="btn btn-label-primary waves-effect">Ajouter un cours</a>
                </div>
            </div>
            <div class="shadow d-flex align-items-center justify-content-between mb-3" style="background-color: #ffffff">
                <div class="d-flex align-items-center">
                    <div class="card-buttons">
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary m-2 active" style="margin-right: 0 !important;">All Courses</a>
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary m-2" style="margin-right: 0 !important;">Paiding</a>
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary m-2" style="margin-right: 0 !important;">Published</a>
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary m-2" style="margin-right: 0 !important;">Waiting for review</a>
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary m-2" style="margin-right: 0 !important;">Draft</a>
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary m-2" style="margin-right: 0 !important;">Unpublished</a>
                        <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary m-2" style="margin-right: 0 !important;">Old</a>
                    </div>
                </div>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <div class="search-box position-relative me-3">
                        <input type="text" class="form-control shadow-none text-dark rounded-0 border-0" placeholder="Search course">
                        <button type="submit" class="bg-transparent text-primary border-0" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%);">
                            <i class="flaticon-search-interface-symbol"></i>
                        </button>
                    </div>
                    <button class="btn btn-link p-0" type="button">
                        <i class="flaticon-dots"></i>
                    </button>
                </div>
            </div>
            <div class="mb-5">
                <div class="card">
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Project</th>
                                <th>Etat</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                            @foreach($courses as $key => $course)
                            <tr>
                                <td>
                                    <a href="{{route('admin.courses.show.course',['uuid'=>$course->id])}}">
                                        <div class="ti ti ti-lg text-danger me-3">
                                            <img  style="width: 60px;
                                          justify-content: center;
                                          align-items: center;
                                          letter-spacing: 0.06em;
                                          margin-right: 1rem;" src="{{$course->thumbnail  ? pictures($course->thumbnail->file_name,$course->thumbnail->collection_name,$course->thumbnail->base_path, 50, 50) : asset('favicon-96x96.png')}}" alt="" class="">
                                        </div>
                                    <span class="fw-medium">{{$course->title}}</span>
                                    </a>
                                </td>
                                <td>
                                    @if($course->status === 0)
                                        <span class="badge rounded-pill bg-info">Pending</span>
                                    @elseif($course->status === 1)
                                        <span class="badge rounded-pill bg-success">Published</span>
                                    @elseif($course->status === 2)
                                        <span class="badge rounded-pill bg-success">For review</span>
                                    @elseif($course->status === 3)
                                        <span class="badge rounded-pill bg-danger">Hold</span>
                                    @elseif($course->status === 4)
                                        <span class="badge rounded-pill bg-warning">Draft</span>
                                    @else
                                        <span class="badge rounded-pill bg-dark">Unpublished</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @if($course->status === 4)
                                                <a class="dropdown-item" href="{{route('admin.courses.edit.course',['uuid'=>$course->id])}}"><em class="icon ni ni-edit"></em><span>Edit draft course</span></a>
                                            @elseif($course->status === 0 || $course->status === 2)
                                                <a class="dropdown-item" href="#"><em class="icon ni ni-edit"></em><span>Edit course</span></a>
                                            @endif
                                            <a class="dropdown-item" href="{{route('admin.courses.show.course',['uuid'=>$course->id])}}"><em class="icon ni ni-eye"></em><span>View course</span></a>
                                            <a class="dropdown-item" href="{{route('admin.courses.show.course',['uuid'=>$course->id])}}"><em class="icon ni ni-activity-round"></em><span>Publish course</span></a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')

@endpush
