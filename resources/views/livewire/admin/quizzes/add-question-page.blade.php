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

    <div class="row">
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

        <div class="col-lg-9 col-md-9 col-12">
            <div class="card">
                <h5 class="card-header">Question {{$position}}</h5>
                <div class="card-body">
                    <form wire:submit="addQuestion" novalidate="novalidate" x-data="{ type_answer: @entangle('type_answer') }">

                        <div class="mb-3">
                            <div class="form-group @error('question') textarea-is-invalid @enderror">
                                <div wire:ignore>
                                    <x-forms.textarea
                                        label="Question *"
                                        id="question"
                                        name="question"
                                        placeholder="Question"
                                        content=""
                                        wire:model.blur="question"
                                        class="d-none" x-ref="question" x-init='initializeQuestion($refs.question)'
                                    />
                                </div>
                                @error('question') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>
                        </div>

                        @if($quiz->course->sections()->count())
                            <div class="mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="section">Spécifiez un chapitre</label>
                                    <select
                                        @if($quiz->course_section_id) disabled @endif
                                        class="form-select @error('section') is-invalid state-invalid @enderror"
                                        wire:model.live.debounce.150ms="section">
                                        <option value="">Selectionnez le type de réponse</option>
                                        @foreach($quiz->course->sections()->get() as $section)
                                            <option value="{{$section->id}}">Chapter {{$section->position}} : {{$section->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('section') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>

                            @if($quiz->course->lessons()->count())
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label class="form-label" for="lesson">Spécifiez un cours spécifique</label>
                                        <select
                                            @if($quiz->course_lesson_id) disabled @endif
                                        class="form-select @error('lesson') is-invalid state-invalid @enderror"
                                            wire:model.live.debounce.150ms="lesson">
                                            <option value="">Selectionnez le type de réponse</option>
                                            @foreach($lessons as $lesson)
                                                <option value="{{$lesson->id}}">Chapter {{$lesson->position}} : {{$lesson->title}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('lesson') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>
                            @endif

                        @endif


                        <div class="mb-3">
                            <div class="form-group">
                                <label class="form-label" for="type_answer">Type du réponse</label>
                                <select
                                    class="form-select @error('type_answer') is-invalid state-invalid @enderror"
                                    x-model="type_answer">
                                    <option value="">Selectionnez le type de réponse</option>
                                    {{--<option value="SHORT_ANSWER">SHORT ANSWER</option>--}}
                                    {{--<option value="TRUE_FALSE">TRUE/FALSE</option>--}}
                                    {{--<option value="PARAGRAPH">PARAGRAPH</option>--}}
                                    <option value="MULTIPLE_CHOICE">Multiple choice</option>
                                    <option value="CHECK_BOX">Check box</option>
                                </select>
                            </div>
                            @error('type_answer') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                        </div>

                        <div class="my-3" style="display: inline-grid;">
                            <span class="text- fw-bold fs-6">Réponses</span>
                            <small class="text-light fw-medium ">Après avoir fourni les réponses possibles, sélectionnez la bonne.</small>
                            @error('answerBody') <span class="error">{{ $message }}</span> @enderror
                            @error('answerCorrect') <span class="error">{{ $message }}</span> @enderror
                        </div>

                        @foreach($answerBody as $key => $value)
                            <div class="row gy-2" id="answer_{{$key}}">
                                <div class="col-1">
                                    <div class="form-check form-check-inline mt-3" x-show="type_answer === 'CHECK_BOX'">
                                        <input
                                            wire:model.live.debounce.150ms="singleAnswer.{{$key}}"
                                            class="form-check-input"
                                            type="checkbox"
                                            id="singleAnswer.{{$key}}"
                                        >
                                        <label class="form-check-label" for="singleAnswer.{{$key}}"></label>
                                        @error('singleAnswer.'.$key) <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                    </div>
                                    <div class="form-check form-check-inline mt-3" x-show="type_answer === 'MULTIPLE_CHOICE'">
                                        <input
                                            wire:model.live.debounce.150ms="answerCorrect"
                                            class="form-check-input"
                                            type="radio"
                                            value="{{$key}}"
                                            id="answerCorrect.{{$key}}"
                                        >
                                        <label class="form-check-label" for="answerCorrect.{{$key}}"></label>
                                    </div>
                                </div>

                                <div class="col-10 mb-3">
                                    <div wire:ignore>
                                        <textarea class="d-none" x-ref='response{{$key}}' wire:model.blur="answerBody.{{$key}}" x-init='initializeResponse($refs.response{{$key}}, "{{$key}}")'></textarea>
                                    </div>
                                    @error('answerBody.'.$key) <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                                </div>

                                <div class="col-1">
                                    <button type="button" class="btn btn-icon btn-label-secondary waves-effect" wire:click='removeResponse("{{$key}}")'>
                                        <i class="tf-icons ti ti-trash"></i>
                                    </button>
                                </div>

                            </div>
                        @endforeach

                        <div class="mb-3">
                            <button wire:target="addResponse" wire:click="addResponse" type="button" class="btn btn-outline-dark waves-effect">Ajouter réponse</button>
                        </div>

                        <div class="my-3">
                            <small class="fw-bold fs-6">Justification</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-group @error('justifications') textarea-is-invalid @enderror">
                                <div wire:ignore>
                                    <x-forms.textarea
                                        label="Justifications *"
                                        id="justifications"
                                        name="justifications"
                                        placeholder="Justification"
                                        content=""
                                        wire:model.blur="justifications"
                                        class="d-none" x-ref="justifications" x-init='initializeQuestion($refs.justifications)'
                                    />
                                </div>
                                @error('justifications') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>
                        </div>

                        <div class="my-3">
                            <small class="fw-bold fs-6">Paramètres de partition</small>
                        </div>


                        <div class="alert alert-secondary d-flex align-items-center my-3">
                            <span class="alert-icon text-secondary me-2">
                              <i class="ti ti-bell ti-xs"></i>
                            </span>
                            Définissez le score pour une réponse correcte.
                        </div>

                        <div class="row gy-2">
                            <div class="col-6">
                                <x-forms.input-number label="Point prévu" name="point" placeholder="Entrez le prix de l'examen" wire:model.blur="point" />
                            </div>

                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label" for="level">Niveau de difficulté</label>
                                    <select
                                        class="form-select @error('level') is-invalid state-invalid @enderror"
                                        wire:model.live.debounce.150ms="level">
                                        <option value="">Non spécifié</option>
                                        <option value="EASY">EASY</option>
                                        <option value="MEDIUM">MEDIUM</option>
                                        <option value="DIFFICULT">DIFFICULT</option>
                                        <option value="EXPERT">EXPERT</option>
                                    </select>
                                </div>
                                @error('level') <div style="display: block" class="invalid-feedback"> {{$message}}</div> @enderror
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center my-3">
                <div class="d-flex align-content-center flex-wrap gap-3">
                    <div class="d-flex gap-3">
                        <div x-data="{ redirectTo(url) { if (confirm('Êtes-vous sûr de vouloir annuler ?')) window.location = url; } }">
                            <button class="btn btn-danger waves-effect" @click="redirectTo('{{ route('admin.quizzes.manage.questions',['uuid'=>$quiz->id]) }}')">Annuler</button>
                        </div>
                        <button class="btn btn-primary waves-effect" wire:click="addQuestion('addNew')">Enregistrer et ajouter</button>
                    </div>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" wire:click="addQuestion('save')">Enregistrer</button>
                </div>
            </div>

        </div>
        <!-- /FAQ's -->
    </div>

</div>
@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/super-build/ckeditor.js"></script>
    <script>
        window.contentAnswer = window.contentAnswer || [];

        function initializeResponse(responseElement, responseId) {
            CKEDITOR.ClassicEditor
                .create(responseElement,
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
                    window.contentAnswer[responseId] = 'answer_'+responseId;
                    //console.log(window.contentAnswer[responseId])
                    editor.model.document.on('change:data', () => {
                        //console.log(`${value} Updating Livewire model at index ${responseId} with data:`, editor.getData());
                        @this.set(`answerBody.${responseId}`, editor.getData());
                    });
                })
                .catch(error => console.error("Error creating response:", error));
        }
        function initializeQuestion(responseElement) {
            CKEDITOR.ClassicEditor
                .create(responseElement,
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
                    //console.log(responseElement.id);
                    editor.model.document.on('change:data', () => {
                        @this.set(responseElement.id, editor.getData());
                    });
                })
                .catch(error => console.error("Error creating response:", error));
        }

        window.addEventListener('name-updated', event => {
            document.getElementById(window.contentAnswer[event.detail.id]).remove()
        })

        // Step 2: Define a function to delete the element
        function deleteElement() {
            // Ensure the element still exists when the function is called
            if (cen) {
                cen.remove();
                cen = null; // Clear the variable after deletion to clean up references
            }
        }
    </script>

@endpush
