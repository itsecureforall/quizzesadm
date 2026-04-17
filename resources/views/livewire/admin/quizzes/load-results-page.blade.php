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
            <li class="breadcrumb-item active">{{$quiz->title}}</li>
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
                        <a href="{{route('admin.quizzes.variants', ['uuid'=> $quiz->id])}}" class="nav-link">
                            <i class="ti ti-rotate-clockwise-2 me-1 ti-sm"></i>
                            <span class="align-middle fw-medium">Variants de tests</span>
                        </a>
                    </li>
                </ul>
            </div>
            <hr>
            <h4 class="mb-2">
                <span class="align-middle">Résultats des tests</span>
            </h4>
            <div class="d-flex justify-content-between flex-column mb-2 mb-md-0">
                <ul class="nav nav-align-left nav-pills flex-column" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="{{route('admin.quizzes.results', ['uuid'=> $quiz->id])}}" class="nav-link active">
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
                <!-- Billing Address -->
                <h5 class="card-header">Paramètres initiaux</h5>
                <div class="card-body">
                    <form id="formAccountSettings" onsubmit="return false" class="fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate">
                        <div class="row">
                            <div class="mb-3 col-sm-6 fv-plugins-icon-container">
                                <label for="companyName" class="form-label">Company Name</label>
                                <input type="text" id="companyName" name="companyName" class="form-control" placeholder="Pixinvent">
                                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div></div>
                            <div class="mb-3 col-sm-6 fv-plugins-icon-container">
                                <label for="billingEmail" class="form-label">Billing Email</label>
                                <input class="form-control" type="text" id="billingEmail" name="billingEmail" placeholder="john.doe@example.com">
                                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div></div>
                            <div class="mb-3 col-sm-6">
                                <label for="taxId" class="form-label">Tax ID</label>
                                <input type="text" id="taxId" name="taxId" class="form-control" placeholder="Enter Tax ID">
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="vatNumber" class="form-label">VAT Number</label>
                                <input class="form-control" type="text" id="vatNumber" name="vatNumber" placeholder="Enter VAT Number">
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="mobileNumber" class="form-label">Mobile</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text">US (+1)</span>
                                    <input class="form-control mobile-number" type="text" id="mobileNumber" name="mobileNumber" placeholder="202 555 0111">
                                </div>
                            </div>
                            <div class="mb-3 col-12">
                                <label for="billingAddress" class="form-label">Billing Address</label>
                                <input type="text" class="form-control" id="billingAddress" name="billingAddress" placeholder="Billing Address">
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="state" class="form-label">State</label>
                                <input class="form-control" type="text" id="state" name="state" placeholder="California">
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="zipCode" class="form-label">Zip Code</label>
                                <input type="text" class="form-control zip-code" id="zipCode" name="zipCode" placeholder="231465" maxlength="6">
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">Save changes</button>
                            <button type="reset" class="btn btn-label-secondary waves-effect">Discard</button>
                        </div>
                        <input type="hidden"></form>
                </div>
                <!-- /Billing Address -->
            </div>
        </div>
        <!-- /FAQ's -->
    </div>
</div>
