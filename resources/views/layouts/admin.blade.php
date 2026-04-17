<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light-style layout-navbar-fixed layout-compact layout-menu-fixed">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="index, follow" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @yield('meta')

    <title>{{ $title ?? 'ADMSECUR' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{asset('auth/vendor/fonts/fontawesome.css')}}" />
    <link rel="stylesheet" href="{{asset('auth/vendor/fonts/tabler-icons.css')}}" />
    <link rel="stylesheet" href="{{asset('auth/vendor/fonts/flag-icons.css')}}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{asset('auth/vendor/css/core.css')}}" />
    <link rel="stylesheet" href="{{asset('auth/vendor/css/theme-default.css')}}" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Helpers -->
    <script src="{{asset('auth/vendor/js/helpers.js')}}"></script>

    <script src="{{asset('auth/js/config.js')}}"></script>

    <link href=" https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css " rel="stylesheet">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('favicon.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('favicon.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('favicon.png')}}">
    <link rel="icon" type="image/png" href="{{asset('favicon.png')}}">
    @yield('styles')
    <!-- Add  library -->


    @livewireStyles
    @stack('styles')
</head>


<body>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand" style="height: 64px;">
                    <a href="{{route('admin.home')}}" class="app-brand-link">
                        <img style="width: 200px" class="logo-light logo-img" src="{{ asset('logo.png') }}" srcset="{{ asset('logo.png') }} 2x" alt="logo">
                    </a>
                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
                        <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
                      </a>
                </div>

                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">

                    <li class="menu-item {{setOpenMenuItem('learners') ? 'active open' : ''}}">
                        <a href="javascript:void(0)" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons ti ti-smart-home"></i>
                            <div>Gestion des étudiants</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item {{setActiveMenuItem('admin.learners.enroll.student') ? "active" : ''}}">
                                <a href="{{route('admin.learners.enroll.student')}}" class="menu-link">
                                    <div>Enroller un étudiant</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.learners.index') ? "active" : ''}}">
                                <a href="{{route('admin.learners.index')}}" class="menu-link">
                                    <div>Liste étudiants enrollés</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.learners.manage.codes') ? "active" : ''}}">
                                <a href="{{route('admin.learners.manage.codes')}}" class="menu-link">
                                    <div>Liste des codes</div>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-item {{setOpenMenuItem('vendors') ? 'active open' : ''}}">
                        <a href="javascript:void(0)" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons ti ti-smart-home"></i>
                            <div>Gestion des vendors</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item {{setActiveMenuItem('admin.vendors.index') ? "active" : ''}}">
                                <a href="{{route('admin.vendors.index')}}" class="menu-link">
                                    <div>Vendors</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.vendors.add') ? "active" : ''}}">
                                <a href="{{route('admin.vendors.add')}}" class="menu-link">
                                    <div>Add vendor</div>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-item {{setOpenMenuItem('courses') ? 'active open' : ''}}">
                        <a href="javascript:void(0)" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons ti ti-smart-home"></i>
                            <div>Gestion des cours</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item {{setActiveMenuItem('admin.courses.index') ? "active" : ''}}">
                                <a href="{{route('admin.courses.index')}}" class="menu-link">
                                    <div>Tous les cours</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.courses.add.course') ? "active" : ''}}">
                                <a href="{{route('admin.courses.add.course')}}" class="menu-link">
                                    <div>Review pading</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.courses.add.course') ? "active" : ''}}">
                                <a href="{{route('admin.courses.add.course')}}" class="menu-link">
                                    <div>Hold</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.courses.add.course') ? "active" : ''}}">
                                <a href="{{route('admin.courses.add.course')}}" class="menu-link">
                                    <div>Approved</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.courses.add.course') ? "active" : ''}}">
                                <a href="{{route('admin.courses.add.course')}}" class="menu-link">
                                    <div>Upcoming</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.courses.add.course') ? "active" : ''}}">
                                <a href="{{route('admin.courses.add.course')}}" class="menu-link">
                                    <div>Enroll in course</div>
                                </a>
                            </li>
                            <li class="menu-item {{setActiveMenuItem('admin.courses.add.course') ? "active" : ''}}">
                                <a href="{{route('admin.courses.add.course')}}" class="menu-link">
                                    <div>Add course</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="menu-header small">
                        <span class="menu-header-text">Paramètres</span>
                    </li>
                    <li class="menu-item" {{setActiveMenuItem('admin.manage.users.index') ? "active" : ''}}">
                        <a href="{{route('admin.manage.users.index')}}" class="menu-link">
                            <svg class="menu-icon" height="18" viewBox="0 -40 512 512" width="18" xmlns="http://www.w3.org/2000/svg"><path d="m366.210938 206.464844c0 13.300781-8 24.082031-17.863282 24.082031-9.867187 0-15.597656-12.382813-15.597656-25.683594s5.730469-22.484375 15.597656-22.484375c9.863282 0 17.863282 10.78125 17.863282 24.085938zm0 0" fill="#e8916f"></path><path d="m478.539062 206.464844c0 13.300781 8 24.082031 17.863282 24.082031 9.867187 0 15.597656-12.382813 15.597656-25.683594s-5.730469-22.484375-15.597656-22.484375c-9.867188 0-17.863282 10.78125-17.863282 24.085938zm0 0" fill="#d98868"></path><path d="m404.15625 281.125h36.433594v58.382812h-36.433594zm0 0" fill="#d98868"></path><path d="m356.792969 228.730469v-49.238281c0-34.15625 27.6875-61.84375 61.84375-61.84375h7.476562c34.152344 0 61.839844 27.6875 61.839844 61.84375v49.238281c0 36.191406-29.339844 65.53125-65.527344 65.53125h-.105469c-36.1875 0-65.527343-29.339844-65.527343-65.53125zm0 0" fill="#ebad88"></path><path d="m426.066406 117.648438h-7.382812c-2.449219 0-4.863282.160156-7.238282.4375 30.765626 3.59375 54.648438 29.769531 54.648438 61.550781v48.941406c0 32.546875-23.632812 59.558594-54.648438 64.769531 3.554688.597656 7.203126.914063 10.929688.914063 36.21875 0 65.578125-29.410157 65.578125-65.683594v-48.945313c0-34.230468-27.707031-61.984374-61.886719-61.984374zm0 0" fill="#e8916f"></path><path d="m507.628906 382.640625v8.332031c0 2.210938-1.792968 4-4 4h-162.507812c-2.210938 0-4-1.789062-4-4v-8.332031c0-35.863281 25.21875-64.9375 56.328125-64.9375h57.851562c31.109375 0 56.328125 29.074219 56.328125 64.9375zm0 0" fill="#47d5e6"></path><path d="m451.300781 317.703125h-30.90625c31.109375 0 56.328125 29.074219 56.328125 64.9375v12.332031h26.90625c2.207032 0 4-1.789062 4-4v-8.332031c0-35.863281-25.21875-64.9375-56.328125-64.9375zm0 0" fill="#22c0d4"></path><path d="m395.066406 317.703125h54.613282l-27.304688 77.269531zm0 0" fill="#dcdfe8"></path><path d="m422.375 394.972656-19.320312-81.425781c-.410157-1.730469-2.226563-2.726563-3.902344-2.144531l-16.117188 5.589844c-1.628906.546874-2.726562 2.074218-2.726562 3.789062v28.363281c0 .765625.292968 1.5.816406 2.054688zm0 0" fill="#20b5c7"></path><path d="m422.375 394.972656 19.320312-81.425781c.410157-1.730469 2.222657-2.726563 3.902344-2.144531l16.117188 5.589844c1.628906.546874 2.722656 2.074218 2.722656 3.789062v28.363281c0 .765625-.289062 1.5-.816406 2.054688zm0 0" fill="#20b5c7"></path><path d="m356.511719 192.742188s5.457031 2.207031 11.058593-8.320313c6.40625-12.035156 23.285157-18.757813 43.515626-18.023437 23.347656.84375 33.898437-6.753907 39.273437-14.972657.460937-.707031 1.523437-.574219 1.792969.222657 6.84375 20.382812 16.132812 15.367187 22.238281 34.210937 3.617187 11.160156 13.097656 6.882813 13.097656 6.882813s26.09375-15.152344 12.648438-39.210938c2.308593-48.351562-35.546875-51.214844-35.546875-51.214844s-17.304688-22.007812-64.734375-10.558594c-68.441407 16.515626-56.289063 64.683594-56.289063 64.683594s-11.769531 22.816406 12.945313 36.300782zm0 0" fill="#ffd659"></path><path d="m500.132812 153.53125c2.3125-48.347656-35.546874-51.210938-35.546874-51.210938s-15.011719-19.0625-55.355469-12.457031c8.667969 1.75 14.765625 4.847657 18.707031 7.515625 4.167969 2.824219 8.703125 5.09375 13.46875 6.726563 10.941406 3.753906 29.457031 15.179687 27.820312 49.425781 5.320313 9.515625 4.445313 17.628906 1.457032 23.972656 1.320312 2.171875 2.570312 4.847656 3.707031 8.355469 3.617187 11.160156 13.097656 6.882813 13.097656 6.882813s26.09375-15.152344 12.644531-39.210938zm0 0" fill="#ffbd54"></path><path d="m71.410156 281.125h36.433594v58.382812h-36.433594zm0 0" fill="#d98868"></path><path d="m24.046875 228.730469v-49.238281c0-34.15625 27.6875-61.84375 61.839844-61.84375h7.476562c34.15625 0 61.839844 27.6875 61.839844 61.84375v49.238281c0 36.191406-29.335937 65.53125-65.527344 65.53125h-.101562c-36.191407 0-65.527344-29.339844-65.527344-65.53125zm0 0" fill="#ebad88"></path><path d="m93.316406 117.648438h-7.382812c-2.449219 0-4.863282.160156-7.238282.4375 30.765626 3.59375 54.648438 29.769531 54.648438 61.550781v48.941406c0 32.546875-23.632812 59.558594-54.648438 64.769531 3.554688.597656 7.203126.914063 10.929688.914063 36.21875 0 65.578125-29.410157 65.578125-65.683594v-48.945313c.003906-34.230468-27.707031-61.984374-61.886719-61.984374zm0 0" fill="#e8916f"></path><path d="m174.878906 382.640625v8.332031c0 2.210938-1.789062 4-4 4h-162.507812c-2.207032 0-4-1.789062-4-4v-8.332031c0-35.863281 25.21875-64.9375 56.328125-64.9375h57.851562c31.109375 0 56.328125 29.074219 56.328125 64.9375zm0 0" fill="#ff2c5c"></path><path d="m118.550781 317.703125h-30.90625c31.113281 0 56.328125 29.074219 56.328125 64.9375v12.332031h26.90625c2.210938 0 4-1.789062 4-4v-8.332031c0-35.863281-25.21875-64.9375-56.328125-64.9375zm0 0" fill="#e62753"></path><path d="m62.320312 317.703125h54.613282l-27.308594 77.269531zm0 0" fill="#dcdfe8"></path><path d="m89.625 394.972656-19.328125-81.457031c-.40625-1.71875-2.199219-2.714844-3.875-2.152344l-16.136719 5.425781c-1.628906.546876-2.722656 2.074219-2.722656 3.789063v28.566406c0 .761719.289062 1.5.816406 2.054688zm0 0" fill="#d6244d"></path><path d="m89.625 394.972656 19.328125-81.457031c.40625-1.71875 2.203125-2.714844 3.875-2.152344l16.136719 5.425781c1.628906.546876 2.726562 2.074219 2.726562 3.789063v28.566406c0 .761719-.292968 1.5-.816406 2.054688zm0 0" fill="#d6244d"></path><path d="m102.308594 149.605469s-38.28125 17.214843-51.5 39.445312c-17.371094 29.210938-17.835938 59.328125-26.421875 88.058594-.492188 1.644531-2.6875 1.957031-3.613281.507813-5.882813-9.203126-20.773438-35.15625-20.773438-62.132813 0-144.257813 105.464844-126.792969 110.175781-115.832031 21.269531-8.90625 63.925781 9.5 63.925781 94.003906 0 40.707031-4.59375 68.722656-16.996093 86.691406-.996094 1.441406-3.226563 1.019532-3.609375-.691406-2.390625-10.738281-8.628906-40.039062-11.605469-65.988281-6.816406-59.492188-39.582031-64.0625-39.582031-64.0625zm0 0" fill="#ffd659"></path><path d="m110.175781 99.652344c-1.898437-4.414063-20.140625-9.882813-41.25-5.414063 3.734375.90625 6.558594 3.238281 10.015625 9.394531 4.609375 8.207032 11.496094 14.957032 20.039063 18.898438 22.972656 10.609375 37.457031 32.75 44.351562 71.125 1.628907 9.058594-.238281 17.753906-.742187 25.691406 3.160156 24.417969 8.691406 50.347656 10.90625 60.308594.382812 1.707031 2.613281 2.132812 3.609375.691406 12.402343-17.96875 16.996093-45.984375 16.996093-86.691406 0-84.503906-42.65625-102.910156-63.925781-94.003906zm0 0" fill="#ffbd54"></path><path d="m176.59375 166.316406c0 18.746094-11.308594 33.941406-25.253906 33.941406-13.949219 0-22.050782-17.449218-22.050782-36.195312s8.101563-31.6875 22.050782-31.6875c13.945312 0 25.253906 15.195312 25.253906 33.941406zm0 0" fill="#e8916f"></path><path d="m335.40625 166.316406c0 18.746094 11.308594 33.941406 25.253906 33.941406 13.949219 0 22.050782-17.449218 22.050782-36.195312s-8.101563-31.6875-22.050782-31.6875c-13.945312 0-25.253906 15.195312-25.253906 33.941406zm0 0" fill="#d98868"></path><path d="m230.246094 271.542969h51.507812v82.285156h-51.507812zm0 0" fill="#d98868"></path><path d="m163.285156 197.414062v-68.839843c0-48.289063 39.144532-87.429688 87.429688-87.429688h10.570312c48.289063 0 87.433594 39.140625 87.433594 87.429688v68.839843c0 51.164063-41.480469 92.644532-92.644531 92.644532h-.144531c-51.167969 0-92.644532-41.480469-92.644532-92.644532zm0 0" fill="#ebad88"></path><path d="m261.21875 41.144531h-10.4375c-3.464844 0-6.875.222657-10.234375.613281 43.5 5.066407 77.265625 41.960938 77.265625 86.75v68.980469c0 45.867188-33.414062 83.9375-77.265625 91.285157 5.027344.839843 10.1875 1.285156 15.453125 1.285156 51.207031 0 92.714844-41.445313 92.714844-92.570313v-68.980469c0-48.25-39.171875-87.363281-87.496094-87.363281zm0 0" fill="#e8916f"></path><path d="m376.53125 414.617188v11.382812c0 3.316406-2.6875 6-6 6h-229.0625c-3.3125 0-6-2.683594-6-6v-11.382812c0-50.542969 35.652344-91.515626 79.636719-91.515626h81.789062c43.984375 0 79.636719 40.972657 79.636719 91.515626zm0 0" fill="#685c79"></path><path d="m296.894531 323.101562h-30.90625c43.984375 0 79.640625 40.972657 79.640625 91.515626v17.382812h24.902344c3.316406 0 6-2.683594 6-6v-11.382812c0-50.542969-35.652344-91.515626-79.636719-91.515626zm0 0" fill="#594f69"></path><path d="m217.394531 323.101562h77.210938l-38.605469 108.898438zm0 0" fill="#ffd659"></path><g fill="#d98868"><path d="m300.570312 211.019531c-3.835937-1.5625-8.214843.285157-9.773437 4.121094-.070313.179687-7.558594 17.832031-33.871094 17.832031-26.179687 0-35.503906-17.472656-35.953125-18.347656-1.835937-3.6875-6.308594-5.203125-10.007812-3.394531-3.722656 1.820312-5.265625 6.308593-3.445313 10.03125.535157 1.089843 13.472657 26.710937 49.40625 26.710937 36.292969 0 47.316407-26.070312 47.765625-27.179687 1.558594-3.835938-.285156-8.210938-4.121094-9.773438zm0 0"></path><path d="m313.902344 151.726562c-.761719-.183593-18.894532-4.414062-40.328125 3.207032-3.902344 1.390625-5.941407 5.679687-4.554688 9.582031 1.09375 3.070313 3.984375 4.988281 7.066407 4.988281.835937 0 1.683593-.140625 2.515624-.4375 17.046876-6.0625 31.667969-2.785156 31.785157-2.757812 4.023437.972656 8.078125-1.503906 9.046875-5.53125.972656-4.027344-1.503906-8.078125-5.53125-9.050782zm0 0"></path><path d="m233.398438 169.066406c.832031.296875 1.679687.4375 2.511718.4375 3.085938 0 5.976563-1.917968 7.066406-4.988281 1.390626-3.902344-.648437-8.191406-4.550781-9.582031-21.433593-7.621094-39.566406-3.390625-40.332031-3.207032-4.011719.96875-6.472656 4.996094-5.523438 9.015626.953126 4.019531 4.992188 6.503906 9.011719 5.574218.148438-.035156 14.769531-3.3125 31.816407 2.75zm0 0"></path></g><path d="m256 432-27.640625-116.121094c-.40625-1.714844-2.199219-2.707031-3.871094-2.148437l-25.230469 8.457031c-1.628906.542969-2.730468 2.070312-2.730468 3.792969v41.578125c0 .960937.460937 1.867187 1.242187 2.429687l12.589844 9.113281c.777344.566407 1.238281 1.46875 1.238281 2.429688v16.71875c0 .960938.460938 1.863281 1.238282 2.425781zm0 0" fill="#50475e"></path><path d="m256 432 27.640625-116.121094c.40625-1.714844 2.199219-2.707031 3.871094-2.148437l25.230469 8.457031c1.628906.542969 2.730468 2.070312 2.730468 3.792969v41.578125c0 .960937-.460937 1.867187-1.242187 2.429687l-12.589844 9.113281c-.777344.566407-1.238281 1.46875-1.238281 2.429688v16.71875c0 .960938-.460938 1.863281-1.238282 2.425781zm0 0" fill="#50475e"></path><path d="m162.886719 146.980469s7.710937 3.105469 15.632812-11.726563c9.054688-16.964844 32.921875-26.4375 61.519531-25.40625 33.703126 1.214844 48.542969-9.96875 55.992188-21.832031.453125-.714844 1.527344-.582031 1.792969.222656 9.703125 29.6875 23.003906 22.226563 31.71875 49.039063 5.109375 15.730468 18.515625 9.703125 18.515625 9.703125s36.890625-21.355469 17.878906-55.265625c3.265625-68.144532-50.257812-72.179688-50.257812-72.179688s-24.460938-31.015625-91.519532-14.882812c-96.761718 23.28125-79.582031 91.167968-79.582031 91.167968s-16.640625 32.15625 18.308594 51.160157zm0 0" fill="#8c4a37"></path><path d="m365.9375 91.714844c3.265625-68.144532-50.257812-72.179688-50.257812-72.179688s-19.472657-24.6875-71.292969-18.554687c28.875 3.960937 40.386719 18.554687 40.386719 18.554687s53.523437 4.035156 50.257812 72.179688c11.207031 19.992187 2.984375 35.617187-5.652344 45.078125.054688.164062.109375.320312.160156.484375 5.113282 15.730468 18.519532 9.703125 18.519532 9.703125s36.890625-21.355469 17.878906-55.265625zm0 0" fill="#804231"></path></svg>
                          <div data-i18n="Calendar">Utilisateurs</div>
                        </a>
                    </li>
                    <li class="menu-item" {{setActiveMenuItem('admin.manage.roles.index') ? "active" : ''}}">
                        <a href="{{route('admin.manage.roles.index')}}" class="menu-link">
                          <svg class="menu-icon" enable-background="new 0 0 512 512" height="18" viewBox="0 0 512 512" width="18" xmlns="http://www.w3.org/2000/svg"><g><path d="m469.376 216.54-24.882-59.955 9.422-39.533-45.096-45.039-39.583 9.41-60.031-24.821-21.323-34.61h-63.765l-21.323 34.61-60.031 24.821-39.583-9.41-45.096 45.039 9.422 39.533-24.853 59.955-34.654 21.296v63.684l34.654 21.296 24.852 59.955-9.422 39.533 45.096 45.039 31.066-7.4h.008l-.519 20.313c-.137 5.345 4.159 9.751 9.505 9.751h225.518c5.347 0 9.642-4.407 9.506-9.751l-.519-20.313h.008l31.066 7.4 45.096-45.039-9.422-39.533 24.882-59.955 34.625-21.296v-63.684zm-134.356 172.611h-.01l-49.364-15.219v-17.958c16.896-10.091 28.309-28.492 28.458-49.441h.007c11.831 0 21.495-9.68 21.495-21.496 0-6.151-2.623-11.72-6.804-15.649v-23.958c0-18.888-9.442-35.697-23.883-45.931-3.527-13.203-12.719-21.385-32.437-21.385h-32.965c-30.993 0-56.348 25.323-56.348 56.277v21.69 13.322c-4.18 3.928-6.804 9.491-6.804 15.635 0 11.816 9.692 21.496 21.523 21.496h.011c.15 20.953 11.563 39.356 28.455 49.446v17.953l-49.364 15.219h-.011c-38.766-25.637-64.348-69.569-64.348-119.473 0-79.066 64.202-143.187 143.369-143.187s143.369 64.121 143.369 143.187c0 49.903-25.582 93.835-64.349 119.472z" fill="#ff9811"></path><path d="m377.181 437.808c-.333-13.341-1.694-36.168-23.161-42.797l-68.373-21.08v-17.958c16.896-10.091 28.309-28.492 28.458-49.441h.007c11.831 0 21.495-9.68 21.495-21.496 0-6.151-2.623-11.72-6.804-15.649v-23.957c0-18.888-9.442-35.697-23.883-45.931-3.527-13.203-12.719-21.385-32.437-21.385h-32.965c-30.993 0-56.348 25.323-56.348 56.277v21.69 13.322c-4.18 3.928-6.804 9.491-6.804 15.635 0 11.816 9.692 21.496 21.523 21.496h.011c.15 20.952 11.563 39.356 28.455 49.446v17.953l-68.373 21.08c-21.495 6.629-22.828 29.456-23.161 42.797l-1.084 42.448c-.137 5.345 4.159 9.751 9.506 9.751h225.518c5.347 0 9.642-4.407 9.506-9.751z" fill="#ffc477"></path><path d="m368.759 490.008c5.347 0 9.642-4.407 9.506-9.751l-1.084-42.448c-.333-13.341-1.694-36.168-23.161-42.797l-68.373-21.08-29.66 23.16-29.632-23.16-68.373 21.08c-21.495 6.629-22.828 29.456-23.161 42.797l-1.084 42.448c-.136 5.345 4.159 9.751 9.506 9.751z" fill="#346d92"></path><path d="m296.199 377.177-10.553-3.245-29.66 23.16-29.632-23.16-10.553 3.245 34.909 112.831h5.276 5.304z" fill="#dae6f1"></path><path d="m255.986 397.092-29.632-23.16-10.553 3.245 12.608 40.8z" fill="#edf4fc"></path><path d="m255.986 397.092 29.66-23.16 10.553 3.245-12.636 40.8z" fill="#edf4fc"></path><path d="m225.271 490.008h25.439l-34.909-112.831-19.579 6.046-5.11 44.406 23.078 14.451-15.857 13.563z" fill="#377699"></path><path d="m270.011 407.715-14.025-10.623-14.025 10.623c.666 5.607 4.616 10.196 9.859 11.817l-9.025 44.876 7.915 25.601h10.581l7.915-25.601-9.026-44.88c5.248-1.626 9.188-6.211 9.831-11.813z" fill="#ff5023"></path><path d="m150.677 398.312c-14.497 9.042-15.58 27.875-15.857 39.496l-1.084 42.448c-.136 5.345 4.159 9.751 9.506 9.751h26.515v-50.535c-.001-11.316-1.779-33.422-19.08-41.16z" fill="#377699"></path><path d="m286.729 490.008h-25.439l34.909-112.831 19.579 6.046 5.11 44.406-23.078 14.451 15.83 13.563z" fill="#377699"></path><path d="m361.323 398.312c14.497 9.042 15.552 27.875 15.857 39.496l1.084 42.448c.137 5.345-4.159 9.751-9.506 9.751h-26.515v-50.535c.001-11.316 1.779-33.422 19.08-41.16z" fill="#377699"></path><path d="m304.919 199.499c-3.527-13.202-12.719-21.385-32.437-21.385h-32.965c-30.993 0-56.348 25.323-56.348 56.277v21.69 13.322c3.858-3.626 9.04-5.861 14.719-5.861 0-5.991 3.138-16.226 8.47-18.972s11.331-2.33 16.246 1.109c9.442 6.684 20.995 10.623 33.381 10.623 12.414 0 23.939-3.939 33.409-10.623 4.916-3.439 10.914-3.855 16.246-1.109s8.47 12.981 8.47 18.972c5.672 0 10.841 2.229 14.691 5.847v-23.959c.002-18.889-9.44-35.697-23.882-45.931z" fill="#57565c"></path><path d="m212.595 306.463v-42.575c0-5.991 3.138-16.226 8.47-18.972.06-.031.121-.056.181-.086-4.637-2.631-10.037-2.759-14.887-.261-5.332 2.746-8.47 12.981-8.47 18.972v42.575c0 31.924 26.161 58.052 58.098 58.052 2.026 0 4.028-.107 6.002-.312-27.852-4.231-49.394-28.424-49.394-57.393z" fill="#fcba6b"></path><path d="m197.876 256.427v-21.69c0-30.954 25.355-56.277 56.348-56.277h24.862c-2.059-.227-4.255-.347-6.604-.347h-32.965c-30.993 0-56.348 25.323-56.348 56.277v21.69 13.322c3.855-3.624 9.033-5.857 14.707-5.86z" fill="#4f4e56"></path><g><g fill="#ffb655"><path d="m197.888 306.117v-42.575c-11.831 0-21.523 9.68-21.523 21.496s9.692 21.496 21.523 21.496h.011c-.001-.141-.011-.278-.011-.417z"></path><path d="m314.112 263.542v42.575c0 .14-.01.277-.011.416h.011c11.831 0 21.495-9.68 21.495-21.496s-9.665-21.495-21.495-21.495z"></path></g></g><path d="m255.986 364.169c-10.803 0-20.94-2.998-29.632-8.19v17.953l29.632 23.16 29.66-23.16v-17.958c-8.698 5.195-18.844 8.195-29.66 8.195z" fill="#ffb655"></path><path d="m148.949 490.008.577-54.825c.218-9.241.879-22.78 7.354-32.99-1.809-1.514-3.859-2.833-6.204-3.882-.113.071-.23.148-.344.22-14.178 9.114-15.225 27.738-15.514 39.276l-1.084 42.448c-.137 5.345 4.159 9.751 9.506 9.751h5.709z" fill="#317593"></path><path d="m150.677 398.312c2.344 1.049 4.395 2.368 6.204 3.882 2.623-4.135 6.194-7.726 11.084-10.26l-9.984 3.078c-2.906.896-5.432 2.096-7.648 3.521.114-.073.23-.15.344-.221z" fill="#316a89"></path><g><path d="m279.569 295.701c-3.866 0-7-3.134-7-7v-9.7c0-3.866 3.134-7 7-7s7 3.134 7 7v9.7c0 3.866-3.134 7-7 7zm-47.138 0c-3.866 0-7-3.134-7-7v-9.7c0-3.866 3.134-7 7-7s7 3.134 7 7v9.7c0 3.866-3.134 7-7 7z" fill="#ffb655"></path></g><g><path d="m261.163 313.385h-7.73c-2.761 0-5.302-1.132-7.155-3.188-.044-.049-.087-.099-.129-.148-1.745-2.05-2.541-4.67-2.24-7.379.006-.061.014-.121.022-.182l2.713-19.723c.526-3.83 4.054-6.513 7.889-5.98 3.83.526 6.507 4.059 5.98 7.889l-2.023 14.711h2.673c3.866 0 7 3.134 7 7s-3.134 7-7 7z" fill="#ffb655"></path></g><g><path d="m256 340.245c-11.242 0-21.567-6.333-25.694-15.758-1.55-3.542.063-7.67 3.605-9.22 3.54-1.553 7.669.062 9.22 3.604 1.931 4.41 7.102 7.373 12.869 7.373s10.938-2.963 12.869-7.373c1.551-3.541 5.678-5.156 9.22-3.604 3.542 1.55 5.155 5.678 3.605 9.22-4.127 9.425-14.452 15.758-25.694 15.758z" fill="#ffb655"></path></g><path d="m77.365 422.304 9.422-39.533-24.852-59.955-34.654-21.296v-63.684l34.654-21.296 24.852-59.955-9.422-39.533 41.389-41.337-15.574-3.702-45.096 45.039 9.422 39.533-24.852 59.955-34.654 21.296v63.684l34.654 21.296 24.852 59.955-9.422 39.533 45.096 45.039 15.569-3.708z" fill="#f28b0f"></path><path d="m134.254 459.943-.519 20.313 1.084-42.448c.333-13.341 1.666-36.168 23.161-42.797l19.009-5.861h-.011c-4.819-3.187-9.433-6.657-13.821-10.386l-9.304 2.869c-31.881 9.832-32.716 43.246-33.031 55.817l-.66 25.846 14.082-3.354h.01z" fill="#f28b0f"></path><g fill="#346d92"><path d="m135.273 485.691c-.232-.355-.432-.733-.615-1.119.183.386.383.763.615 1.119z"></path><path d="m134.254 483.578c-.128-.374-.236-.756-.317-1.149.081.393.189.775.317 1.149z"></path><path d="m368.759 490.008h-225.518c-1.671 0-3.239-.43-4.601-1.185 1.362.755 2.93 1.185 4.601 1.185h225.518c1.246 0 2.43-.248 3.519-.682-1.088.434-2.273.682-3.519.682z"></path><path d="m136.106 486.768c.516.587 1.096 1.118 1.742 1.563-.646-.445-1.225-.976-1.742-1.563z"></path></g></g></svg>
                          <div data-i18n="Calendar">Rôles</div>
                        </a>
                    </li>
                </ul>

            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                <nav
                    class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="ti ti-menu-2 ti-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- Language -->

                            <!--/ Language -->

                            <!-- Quick links  -->

                            <!-- Quick links -->

                            <!-- Notification -->

                            <!--/ Notification -->

                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><g id="User"><circle cx="32" cy="32" fill="#e6ecff" r="31"/><g fill="#4294ff"><path d="m56.877 50.4748a31.0647 31.0647 0 0 0 -49.7651-.0156 30.9669 30.9669 0 0 0 49.7651.0156z"/><circle cx="32" cy="22" r="12"/></g></g></svg>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg"><g id="User"><circle cx="32" cy="32" fill="#e6ecff" r="31"/><g fill="#4294ff"><path d="m56.877 50.4748a31.0647 31.0647 0 0 0 -49.7651-.0156 30.9669 30.9669 0 0 0 49.7651.0156z"/><circle cx="32" cy="22" r="12"/></g></g></svg>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-medium d-block">
                                                        @if(Auth::check())
                                                            {{ Auth::user()->name }}
                                                        @endif
                                                    </span>
                                                    <small class="text-muted">
                                                        @if(Auth::check())
                                                            {{ Auth::user()->poste }}
                                                        @endif
                                                    </small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{route('admin.profile.settings', array('tab'=>'profile'))}}">
                                            <i class="ti ti-user-check me-2 ti-sm"></i>
                                            <span class="align-middle">Mon Profil</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{route('admin.profile.settings', array('tab'=>'password'))}}">
                                            <i class="ti ti-settings me-2 ti-sm"></i>
                                            <span class="align-middle">Account Setting</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{route('admin.profile.settings', array('tab'=>'activity'))}}">
                                            <i class="ti ti-settings me-2 ti-sm"></i>
                                            <span class="align-middle">Login Activity</span>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="" onclick="event.preventDefault();document.getElementById('logout').submit();">
                                            <i class="ti ti-logout me-2 ti-sm"></i>
                                            <span class="align-middle">Log Out</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                        <form style="display:none;" id="logout" action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            @method('post')
                        </form>
                    </div>

                </nav>

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">

                    <!-- Content -->
                    {{ $slot }}
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl">
                            <div
                                class="footer-container d-flex align-items-center justify-content-between py-2 flex-md-row flex-column">
                                <div>
                                    ©
                                    <script>
                                        document.write(new Date().getFullYear());
                                    </script>
                                    , made with by
                                    <a href="https://admsecur.com" target="_blank" class="footer-link text-primary fw-medium"
                                    >ADMSECUR</a>
                                </div>
                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>

    <script src="{{asset('auth/vendor/js/menu.js')}}"></script>

    <!-- endbuild -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Main JS -->
    <script src="{{asset('auth/js/main.js')}}"></script>
    @livewireScripts
    <!-- Insert before the closing </body> tag -->
    <x-notifications />
    <script>
        /*window.addEventListener('notify', event => {
            alert('The message: ' + event.detail);
        })*/
    </script>

    @stack('scripts')

</body>
</html>
