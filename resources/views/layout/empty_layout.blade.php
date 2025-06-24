<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
    <meta charset="utf-8" />
    <title>Fineme - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="FineMe" />
    <meta name="keywords" content="FineMe" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{ asset(App\Models\Setting::getOption('favicon')) }}" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    <link href="{{ asset('admin/css/plugins.bundle.css') }}?v={{ getOption('version') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('admin/css/style.bundle.css') }}?v={{ getOption('version') }}" rel="stylesheet"
        type="text/css" />
    <!--end::Global Stylesheets Bundle-->
    <link href="{{ asset('admin/plugins/datatables/datatables.bundle.css') }}?v={{ getOption('version') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/plugins/fullcalendar/lib/main.css') }}?v={{ getOption('version') }}"
          rel="stylesheet" type="text/css" />
    {{--<link href="{{ asset('admin/plugins/fullcalendar/fullcalendar.bundle.css') }}?v={{ getOption('version') }}"
        rel="stylesheet" type="text/css" />--}}


    <style>
        .help-block.with-errors {
            color: #f51515;
            font-size: 12px;
            padding: 5px 0px;
        }


        .post-image-fluid {
            width: 200px;
            height: 120px;
            object-fit: cover;

        }

        .image-input-wrapper {
            background-position: center;
        }

        div#kt_aside_menu_wrapper {
            height: auto !important;
        }

        .fixed-header {
            display: flex;
            justify-content: space-between;
            padding: 15px 30px;
            position: fixed;
            background: white;
            width: 100%;
            z-index: 9999;
            border-bottom: 1px solid #f4f4f4;
        }

        .btn-outline-primary {
            border-radius: 50px !important;
            font-size: 13px !important;
            padding: 8px 15px !important;
            font-weight: 600
        }

        .btn-outline-primary:hover {
            color: #fff !important;
        }

        .verification-page {}



        .verification-page .main-content {
            /* align-items: center;
            margin: auto; */
            height: 100vh;
            overflow: auto;
            padding: 74px 0px;
        }

        .verification-page .main-content .big-heading {
            padding: 30px;
            font-size: 48px;
            margin-top: 20%;
        }

        .stepper.stepper-column.stepper-pills {
            padding: 50px 30px;
        }

        .stepper.stepper-pills.stepper-column .stepper-item {
            padding-bottom: 3rem !important;
        }

        .verification-page .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: #fff;
            z-index: 9999;
        }

        .main-content .kk-row {
            display: flex;
        }

        .verification-page .footer .actions {
            display: flex;
            justify-content: space-between;
            padding: 15px 25px
        }

        .actions {
            margin-right: 0px;
        }
        .progressbars {
            display: flex;
            gap: 5px;
        }

        .kk-progress {
            background: #d4d3d3;
            height: 5px;
            width: 25%;
        }

        /* current page showing animation  */
        .current {
            animation: fadeIn 1s;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }


        h2.fw-bolder.text-dark {
            font-size: 25px;
        }

        .row {
            --bs-gutter-x: 0 !important;
        }

        label.error {
            color: red;
            padding: 3px 0px;
        }

        @media (max-width: 767px) {
            .fixed-header .logo {
                display: none;
            }

            .fixed-header .right-menu {
                display: flex;
                justify-content: space-between;
                width: 100%;
            }

            .verification-page .main-content .big-heading {
                padding: 0px 30px;
                font-size: 24px;
                margin-top: 15px;
            }

            .stepper.stepper-column.stepper-pills {
                padding: 30px;
            }

            div#kt_verification_page_stepper {
                border: none !important;
            }

            .fixed-header {
                border: none !important;
            }

        }
    </style>

    <script src="{{ asset('admin/js/multilang.js') }}?v={{ getOption('version') }}"></script>
    <script>
        var multilang = new MultiLang("/admin/js/languages.json");
        multilang.setLanguage("{{ App::getLocale() }}");

        function imageError(source) {
            source.onerror = null;
            source.src = "{{ asset(getOption('default_avatar')) }}";
        }
    </script>

</head>
<!--end::Head-->

<!--begin::Body-->

<body style="background: #ffff !important">

    <!-- Preloader -->
    {{-- <div class="preloader">
        <div class="loader">
            @if (App::getLocale() == 'de')
                <img style="height: 100px" src="{{ asset('logo-animation-de.gif') }}" alt="">
            @else
                <img style="height: 100px" src="{{ asset(getOption('preloader_logo')) }}" alt="">
            @endif
        </div>
    </div> --}}

    <!-- End Preloader -->
    @include('includes.alerts')

    @yield('content')

    <!--end::Main-->
    <script src="{{ asset('admin/js/plugins.bundle.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('admin/js/scripts.bundle.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('admin/js/custom/widgets.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('admin/plugins/fullcalendar/lib/mian.js') }}?v={{ getOption('version') }}"></script>
    {{--<script src="{{ asset('admin/plugins/fullcalendar/fullcalendar.bundle.js') }}?v={{ getOption('version') }}"></script>--}}
    <!--end::Global Javascript Bundle-->

    <script src="{{ asset('admin/plugins/datatables/datatables.bundle.js') }}?v={{ getOption('version') }}"></script>
    <!--end::Page Custom Javascript-->
    {{-- axios --}}
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/de.js"></script>

    @stack('script')
    <!--end::Javascript-->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6341b18b37898912e96d904f/1gr0teer2';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>


</body>
<!--end::Body-->    

</html>
