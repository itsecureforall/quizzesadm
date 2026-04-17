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
<div class="container-xxl flex-grow-1 container-p-y"
     x-data="{
     tab: window.location.hash ? window.location.hash : 'tab1',
     ifCertificate:open ,
     editing: $wire.entangle('showFormEditSection').live,
     showForm: $wire.entangle('showFormAddSection').live,
     showLessons: $wire.entangle('showListLessons').live
     }"
    x-init="console.log(showLessons)">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mt-3">
            <li class="breadcrumb-item">
                <a href="{{route('admin.home')}}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{route('admin.home')}}">{{$course->vendor->name_vendor}}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{route('admin.courses.show.course', ['uuid'=>$course->id])}}">{{$course->title}}</a>
            </li>
            <li class="breadcrumb-item active">Contenu cours</li>
        </ol>
    </nav>

    <h5 class="card-header my-3">Contenu cours</h5>

    <livewire:components.create-lesson-modal-form @saved="close" />

    <div id="accordionSection" wire:sortable="updateSortable">
        @foreach($course->sections()->get() as $keySection => $section)
            <div x-show="editing !== '{{$section->id}}'" draggable="true" class="card my-3" wire:key="card-{{ $section->id }}" wire:sortable.item="{{ $section->id }}">
                <div class="card-header d-flex justify-content-between">
                    <div class="card-title m-0 me-2 cursor-move">
                        <h5 wire:sortable.handle class="m-0 me-2">
                            <span class="badge badge-center bg-primary bg-glow">#{{ $section->position }}</span> {{$section->title}}
                        </h5>
                        <small class="text-muted">Total lessons {{$section->lessons()->count()}}</small>
                    </div>
                    <div class="dropdown">
                        <button @click="$dispatch('create-lesson-modal', { uuid: '{{$section->id}}' } )" type="button" class="btn btn-icon btn-success waves-effect">
                            <i class="ti ti-plus me-1"></i>
                        </button>
                        <button class="btn btn-icon btn-outline-info waves-effect" @click="open = !open"  x-on:click="$wire.clickShowLessons('{{$section->position}}')">
                            <i :class="{'ti-eye': showLessons === '{{$section->position}}','ti-eye-off': showLessons !== '{{$section->position}}' }" class="ti me-1"></i>
                        </button>
                        <button class="btn btn-icon btn-outline-primary waves-effect" type="button" id="popularProduct" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical ti-sm text-muted"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="popularProduct" style="">
                            <a class="dropdown-item" href="javascript:void(0);" x-on:click="$wire.clickEditSection('{{$section->id}}')">Modifier section</a>
                            <a class="dropdown-item" href="javascript:void(0);">Supprimer section</a>
                        </div>
                    </div>
                </div>

                <div class="card-body" x-show="showLessons === '{{$section->position}}'" x-cloak>
                    <ul class="p-0 m-0">
                        @foreach($section->lessons()->get() as $keyLesson => $lesson)
                            <li class="d-flex">
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="d-flex me-2 align-items-center">
                                        <div class="avatar flex-shrink-0 me-3">
                                            @if($lesson->lesson_type === 'UPLOAD_VIDEO')
                                                <span class="avatar-initial rounded bg-label-primary"><i class="ti ti-video ti-md"></i></span>
                                            @elseif($lesson->lesson_type === 'YOUTUBE')
                                                <span class="avatar-initial rounded bg-label-primary"><i class="ti ti-brand-youtube ti-md"></i></span>
                                            @elseif($lesson->lesson_type === 'PDF')
                                                <span class="avatar-initial rounded bg-label-primary"><i class="ti ti-pdf ti-md"></i></span>
                                            @elseif($lesson->lesson_type === 'RESSOURCE')
                                                <span class="avatar-initial rounded bg-label-primary"><i class="ti ti-file ti-md"></i></span>
                                            @elseif($lesson->lesson_type === 'AUDIO')
                                                <span class="avatar-initial rounded bg-label-primary"><i class="ti ti-headphones ti-md"></i></span>
                                            @else
                                                <span class="avatar-initial rounded bg-label-primary"><i class="ti ti-book ti-md"></i></span>
                                            @endif
                                        </div>
                                        <div style="display: block">
                                            <h6 class="mb-0">Lesson {{$lesson->section->position}}.{{$lesson->position}} : {{$lesson->title}}</h6>
                                            <small class="text-muted d-block">Time : </small>
                                        </div>

                                    </div>
                                    <div class="user-progress d-flex align-items-center gap-1">
                                        <button type="button" class="btn btn-icon btn-label-linkedin waves-effect">
                                            <i class="tf-icons ti ti-brand-linkedin"></i>
                                        </button>
                                        <button type="button" class="btn btn-icon btn-label-linkedin waves-effect">
                                            <i class="tf-icons ti ti-brand-linkedin"></i>
                                        </button>
                                        <button type="button" class="btn btn-icon btn-label-linkedin waves-effect">
                                            <i class="tf-icons ti ti-brand-linkedin"></i>
                                        </button>
                                    </div>
                                </div>
                            </li>
                            <hr>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Formulaire -->
            <form wire:submit.prevent="editSection('{{$section->id}}')" x-show="editing === '{{$section->id}}'" class="border border-warning my-3" style="box-shadow: 0 0.25rem 1.125rem rgb(255 241 227);">
                <div class="col-12">
                    <div class="card">
                        <h5 class="card-header">Modifier la section : {{$section->title}}</h5>
                        <div class="card-body">
                            <div class="col mb-3">
                                <x-forms.input-text label="Titre" name="title_section" placeholder="Entrez le titre de la section" wire:model.blur="title_section" />
                            </div>
                            <div class="col mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="short_description_section">Description</label>
                                    <textarea
                                        rows="3"
                                        wire:model.lazy="short_description_section"
                                        class="form-control form-control-sm @error('short_description_section') is-invalid state-invalid @enderror"
                                        id="short_description_section"
                                        placeholder="Entrez une petite description de son contenu*"></textarea>
                                </div>
                                @error('short_description_section') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>
                            <div class="col mb-3">
                                <x-forms.input-number label="Moyenne de validation" name="average_weight_section" placeholder="Entrez le % de validation de la section" wire:model.blur="average_weight_section" />
                            </div>
                            <div class="mb-0">
                                <button type="submit" class="btn btn-warning waves-effect waves-light">
                                    <i class="ti ti-plus me-1"></i>
                                    <span class="align-middle">Modifier</span>
                                </button>

                                <button class="btn btn-danger waves-effect waves-light"  x-on:click="$wire.clickCancelEditSection">
                                    <i class="ti ti-plus me-1"></i>
                                    <span class="align-middle">Annuler</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endforeach
    </div>

    <div>
        <div class="d-inline-flex">
            <div x-show="!showForm" class="mx-auto gap-3 me-2">
                <button @click="showForm = true" class="btn btn-primary waves-effect waves-light"><i class="ti ti-plus me-1"></i> Ajouter section</button>
            </div>
            <div class="mx-auto gap-3">
                <a href="{{route('admin.courses.show.course', ['uuid'=>$course->id])}}" class="btn btn-primary waves-effect waves-light"><i class="ti ti-chess-king me-1"></i> Valider</a>
            </div>
        </div>

        <!-- Formulaire -->
        <form wire:submit.prevent="addSection" x-show="showForm && !editing">
            <div class="col-12 mt-3">
                <div class="card">
                    <h5 class="card-header">Enregistrer une section</h5>
                    <div class="card-body">
                        <div class="col mb-3">
                            <x-forms.input-text label="Titre" name="title_section" placeholder="Entrez le titre de la section" wire:model.blur="title_section" />
                        </div>
                        <div class="col mb-3">
                            <div class="form-group">
                                <label class="form-label" for="short_description_section">Description</label>
                                <textarea
                                    rows="3"
                                    wire:model.lazy="short_description_section"
                                    class="form-control form-control-sm @error('short_description_section') is-invalid state-invalid @enderror"
                                    id="short_description_section"
                                    placeholder="Entrez une petite description de son contenu*"></textarea>
                            </div>
                            @error('short_description_section') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                        </div>
                        <div class="col mb-3">
                            <x-forms.input-number label="Moyenne de validation" name="average_weight_section" placeholder="Entrez le % de validation de la section" wire:model.blur="average_weight_section" />
                        </div>
                        <div class="mb-0">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">
                                <i class="ti ti-plus me-1"></i>
                                <span class="align-middle">Ajouter</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>

@push('scripts')
    <!-- Inclure Sortable.js -->
    <script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js"></script>
@endpush
