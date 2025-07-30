<?php  $local=\App::getLocale();   ?>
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

    <link href="{{ asset('admin/plugins/fullcalendar/fullcalendar.bundle.css') }}?v={{ getOption('version') }}"
        rel="stylesheet" type="text/css" />
    <!-- Add DataTables CSS and JS -->
    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13
    {{-- <link href="{{ asset('admin/plugins/fullcalendar/lib/main.css') }}"rel="stylesheet" type="text/css" /> --}}

    {{--    <link href="{{ asset('admin/plugins/fullcalendar-3.0.0/fullcalendar.css') }}" --}}
    {{--        rel="stylesheet" type="text/css" /> --}}

    <!-- multiple date picker -->
    <link href="{{ asset('frontend/css/bootstrap-datepicker.css') }}"
        rel="stylesheet" />

    <!-- end multiple date picker -->
    <style>
        .dataTables_info {
            display: none !important;
        }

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

        /* rabia css */
        .whatsapp-float {
            position: fixed;
            width: 60px !important;
            height: 60px;
            bottom: 20px !important;
            right: 30px;
            background-color: #25d366;
            color: #fff !important;
            border-radius: 50px;
            text-align: center;
            font-size: 30px !important;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
        }

        #whatsappModal .modal-dialog {
            position: fixed;
            bottom: -10px;
            right: 0;
            margin-right: 20px;
            margin-bottom: 20px;
        }

        #whatsappModal .close {
            height: 30px !important;
            width: 30px !important;
            border-radius: 50%;
            border: 0px !important;
            background: #000;
            opacity: 0.7;
        }

        #whatsappModal .modal-header {
            background-color: #25d366;
            border-radius: 30px 30px 0px 0px;
            color: #fff;


        }

        #whatsappModal .modal-content {
            border-radius: 30px;
            width: 400px !important;
            border: none !important;

        }

        .cross {
            color: #fff !important;
            font-size: 18px !important;
        }

        .open-btn {
            border-radius: 30px;
            background: #25d366;
            border: none;
            padding: 18px 40px 18px 40px !important;
            font-size: 16px !important;

        }

        .open-btn:hover {
            background: #25d366;
            border: none !important;
        }

        .chat-bubble {
            position: relative;
            background-color: #fff;
            border-radius: 20px;
            padding: 10px 20px;
            margin-left: 10px !important;
            width: 350px !important;
            text-align: left;
            font-family: 'Arial', sans-serif;
            color: #333;
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, .3));
            transform: translateZ(0);
        }

        .chat-bubble p {
            margin: 4px 0;
        }




        .chat-bubble::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 50%;
            width: 0;
            height: 0;
            border: 20px solid transparent;
            border-right-color: #FFFFFF;
            border-left: 0;
            margin-top: -20px;

        }

        .my-float {
            margin-top: 16px;
        }

        /* rabia css end */
    </style>

    <script>
        function imageError(source) {
            source.onerror = null;
            source.src = "{{ asset(getOption('default_avatar')) }}";
        }
    </script>


</head>
<!--end::Head-->

<!--begin::Body-->

<body id="kt_body"
    class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled toolbar-fixed aside-enabled aside-fixed"
    style="--kt-toolbar-height:55px;--kt-toolbar-height-tablet-and-mobile:55px">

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
    <!--begin::Main-->
    @if (Auth::check())

        @if (Auth::user()->role_name == 'partner')
            @include('includes.partner.instructions')
        @endif

        @include('includes.alerts')

        @php
            $image = '';
            $image_path = asset('assets/logo/1673363216-21959-1.png');
            if (isset(Auth::user()->avatar) && Auth::user()->avatar !== null) {
                $path = Auth::user()->avatar;
                $photo_path = base_path() . '/public/' . $path;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);
                if (file_exists($photo_path)) {
                    $image_path = asset($path);
                }
            } elseif (
                isset(Auth::user()->partner_info->cover_photo) &&
                Auth::user()->partner_info->cover_photo !== null
            ) {
                $path = Auth::user()->partner_info->cover_photo;

                $photo_path = base_path() . '/public/' . $path;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);

                if (file_exists($photo_path)) {
                    $image_path = asset($path);
                }
            } else {
                $path = \App\Models\Setting::getOption('default_avatar');
                $photo_path = base_path() . '/public/' . $path;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);
                if (file_exists($photo_path)) {
                    $image_path = asset($path);
                }

                $image = 'Default logo';
            }

            $host = request()->getHost();
            $city = '';
            if ($host == '127.0.0.1' || $host == 'localhost') {
                $city = 'Lahore';
            } else {
                $remote_ip = $_SERVER['REMOTE_ADDR'];

                if ($remote_ip) {
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, "https://ipinfo.io/$remote_ip/geo");
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification
                    $response = curl_exec($ch);
                    if ($response === false) {
                        $responseArray = '';
                    } else {
                        $responseArray = json_decode($response, true);
                    }
                    curl_close($ch);
                    if (isset($responseArray['city'])) {
                        $city = $responseArray['city'];
                    }
                }
            }

        @endphp


        <!--begin::Root-->
        <div class="d-flex flex-column flex-root">
            <!--begin::Page-->
            <div class="page d-flex flex-row flex-column-fluid">
                <!--begin::Aside-->
                <div id="kt_aside" class="aside aside-light aside-hoverable" data-kt-drawer="true"
                    data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}"
                    data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}"
                    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
                    <!--begin::Brand-->
                    <style>
                        .logoNew {
                            width: 20px !important;
                            height: 20px !important;
                        }
                    </style>
                    <div class="aside-logo flex-column-auto" id="kt_aside_logo">
                        <!--begin::Logo-->
                        <!--begin::Logo Dropdown-->
                        <div class="dropdown">
                            <!-- Logo acts as dropdown toggle -->
                            <!--begin::Logo Dropdown Trigger-->
                            <div class="dropdown">
                                <!-- Clickable image (no arrow icon) -->
                                <a href="{{ url('/') }}" class="cursor-pointer" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-start" data-kt-menu-offset="0,10">
                                    <img alt="Logo"
                                        src="{{ asset('frontend/PartnersPage/partner_dashboard/logo.svg') }}"
                                        class="h-45px logoNew" />
                                </a>
                                <!--end::Dropdown Menu-->
                            </div>
                            <!--end::Logo Dropdown Trigger-->

                            <!--end::Dropdown Menu-->
                        </div>
                        <!--end::Logo Dropdown-->
                        <!-- Trigger -->
                        <a href="javascript:;" class="cursor-pointer" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-start" data-kt-menu-offset="0,10">
                            <span class="text-dark"
                                style="margin-left: 8px;
                                    font-weight: 500;
                                    margin-top: 2px;
                                    font-size: 15px;
                                    text-decoration: none;">
                                FineMe &nbsp;
                                <i class="fas fa-caret-down"></i>
                            </span>
                        </a>

                        <!-- Dropdown Menu -->
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px"
                            data-kt-menu="true">
                            <!-- Log Out -->
                            <div class="menu-item px-3">
                                <a href="{{ url('logout') }}" class="menu-link px-5">
                                    @lang('Log Out')
                                </a>
                            </div>
                        </div>


                        <!--end::Logo-->
                        <!--begin::Aside toggler-->
                        {{-- <div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle"
                            data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
                            data-kt-toggle-name="aside-minimize">
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr079.svg-->
                            <span class="svg-icon svg-icon-1 rotate-180">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.5"
                                        d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z"
                                        fill="black" />
                                    <path
                                        d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z"
                                        fill="black" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </div> --}}
                        <!--end::Aside toggler-->
                    </div>
                    <!--end::Brand-->

                    <!--begin::Aside menu-->
                    @if (Auth::user()->role_name == 'customer' || Auth::user()->role_name === 'customer')
                        @include('layout.customer_aside_menu')
                    @elseif(Auth::user()->role_name == 'partner' || Auth::user()->role_name === 'partner')
                        @include('layout.partner_aside_menu')
                    @elseif(Auth::user()->role_name == 'employee' || Auth::user()->role_name === 'employee')
                        @include('layout.employee_aside_menu')
                    @endif
                    <!--end::Aside menu-->
                    <!--begin::Footer-->


                    <div class="aside-footer flex-column-auto pt-5 pb-1 px-5" id="kt_aside_footer">

                        @if (Auth::user()->role_name == 'customer')
                            {{--                            <a href="{{ url('search?topic=&category_id=&latitude=&longitude=&location=') }}"></a> --}}
                            <a href="{{ url('all/' . $city) }}" class="btn btn-custom btn-success w-100 my-3"
                                data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss-="click"
                                title="@lang('Find service providers')">
                                <span class="btn-label">@lang('Find service providers')</span>
                                <!--begin::Svg Icon | path: icons/duotune/general/gen005.svg-->
                                <span class="svg-icon btn-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3"
                                            d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z"
                                            fill="black" />
                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </a>
                        @endif

                        {{-- @if (Auth::user()->role_name == 'partner')
                            <a href="{{ url(Auth::user()->role_name . '/create-booking') }}"
                                class="btn btn-custom btn-success w-100 my-3" data-bs-toggle="tooltip"
                                data-bs-trigger="hover" data-bs-dismiss-="click" title="@lang('Create Booking')">
                                <span class="btn-label">@lang('Create Booking')</span>
                                <!--begin::Svg Icon | path: icons/duotune/general/gen005.svg-->
                                <span class="svg-icon btn-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3"
                                            d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z"
                                            fill="black" />
                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </a>
                        @endif --}}


                        {{-- @if (Auth::user()->role_name == 'partner')
                            @php
                                $slug = '';
                                if (
                                    isset(Auth::user()->partner_info->slug) &&
                                    Auth::user()->partner_info->slug != 'null'
                                ) {
                                    $slug = Auth::user()->partner_info->slug;
                                }
                            @endphp

                            <a href="{{ url('/salon/' . $slug) }}" target="_blank"
                                class="btn btn-custom btn-info w-100 my-3" data-bs-toggle="tooltip"
                                data-bs-trigger="hover" data-bs-dismiss-="click" title="@lang('Shop Preview')">
                                <span class="btn-label">@lang('Shop Preview')</span>
                                <!--begin::Svg Icon | path: icons/duotune/general/gen005.svg-->
                                <span class="svg-icon btn-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3"
                                            d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z"
                                            fill="black" />
                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </a>
                        @endif --}}

                        @if (Auth::user()->role_name == 'employee')
                            <a href="{{ url(Auth::user()->role_name . '/create-booking') }}"
                                class="btn btn-custom btn-success w-100 my-3" data-bs-toggle="tooltip"
                                data-bs-trigger="hover" data-bs-dismiss-="click" title="@lang('Create Booking')">
                                <span class="btn-label">@lang('Create Booking')</span>
                                <!--begin::Svg Icon | path: icons/duotune/general/gen005.svg-->
                                <span class="svg-icon btn-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3"
                                            d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z"
                                            fill="black" />
                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </a>
                        @endif
                        {{-- <a href="{{ url('logout') }}" class="btn btn-custom btn-primary w-100 my-3"
                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss-="click"
                            title="@lang('Log Out')">
                            <span class="btn-label">@lang('Log Out')</span>
                            <!--begin::Svg Icon | path: icons/duotune/general/gen005.svg-->
                            <span class="svg-icon btn-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3"
                                        d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z"
                                        fill="black" />
                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="black" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </a> --}}
                        <hr>
                        <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500"
                            id="#kt_aside_menu" data-kt-menu="true">
                            <div class="menu-item">
                                <a class="menu-link  {{ request()->is('partner/feedback') ? 'active' : '' }}"
                                    href="{{ url('feedback') }}">
                                    <span class="menu-icon">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen025.svg-->
                                        <span class="svg-icon svg-icon-2">
                                            <img src="{{ asset('frontend/PartnersPage/icons/feedback.svg') }}"
                                                alt="">
                                        </span>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <span class="menu-title">Feedback</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link support-btn" href="javascript:;">
                                    <span class="menu-icon">
                                        <span class="svg-icon svg-icon-2">
                                            <img src="{{ asset('frontend/PartnersPage/icons/support.svg') }}"
                                                alt="">
                                        </span>
                                    </span>
                                    <span class="menu-title">Support</span>
                                </a>
                            </div>

                        </div>
                    </div>
                    <!--end::Footer-->
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        let score = @json($complete_profile ?? 0);

                        if (score <= 1) {
                            score = Math.round(score * 100); // Convert from 0.75 to 75%
                        } else {
                            score = Math.round(score); // Already in 0–100 range
                        }

                        const sidebarProgress = document.querySelector('.sidebar-progress');
                        if (sidebarProgress) {
                            sidebarProgress.style.width = `${score}%`;
                        }

                        const sidebarText = document.querySelector('.sidebar-status-text');
                        if (sidebarText) {
                            sidebarText.innerText = `${score}% vollständig`;
                        }
                    });
                </script>
                <!--end::Aside-->
                <!--begin::Wrapper-->
                <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper"
                    style="background-color: #fff">
                    <!--begin::Header-->
                    <div id="kt_header" style="" class="header align-items-stretch">
                        <!--begin::Container-->
                        <div class="container-fluid d-flex align-items-stretch justify-content-between"
                            style="">
                            <!--begin::Menu wrapper-->
                            <div class="header-menu align-items-stretch" data-kt-drawer="true"
                                data-kt-drawer-name="header-menu" data-kt-drawer-activate="{default: true, lg: false}"
                                data-kt-drawer-overlay="true"
                                data-kt-drawer-width="{default:'200px', '300px': '250px'}"
                                data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_header_menu_mobile_toggle"
                                data-kt-swapper="true" data-kt-swapper-mode="prepend"
                                data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav'}">
                                <a href="{{ asset('partner/dashboard') }}"
                                    style="margin:25px 0px; text-decoration:none !important; color:#000; font-weight: normal">Home</a>
                                <!--end::Menu-->
                            </div>

                            <!--begin::Wrapper-->
                            <!--begin::Aside mobile toggle-->
                            <div class="d-flex align-items-center d-lg-none ms-n3 me-1" title="Show aside menu">
                                <div class="btn btn-icon btn-active-light-primary w-30px h-30px w-md-40px h-md-40px"
                                    id="kt_aside_mobile_toggle">
                                    <!--begin::Svg Icon | path: icons/duotune/abstract/abs015.svg-->
                                    <span class="svg-icon svg-icon-2x mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M21 7H3C2.4 7 2 6.6 2 6V4C2 3.4 2.4 3 3 3H21C21.6 3 22 3.4 22 4V6C22 6.6 21.6 7 21 7Z"
                                                fill="black" />
                                            <path opacity="0.3"
                                                d="M21 14H3C2.4 14 2 13.6 2 13V11C2 10.4 2.4 10 3 10H21C21.6 10 22 10.4 22 11V13C22 13.6 21.6 14 21 14ZM22 20V18C22 17.4 21.6 17 21 17H3C2.4 17 2 17.4 2 18V20C2 20.6 2.4 21 3 21H21C21.6 21 22 20.6 22 20Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                </div>
                            </div>
                            {{-- mobile logo  : start --}}
                            <div class="d-sm-none flex-grow-1 " style="margin-top: 13px;">
                                {{-- <a href="{{ url('/') }}">
                                    <img alt="Logo" src="{{ asset(App\Models\Setting::getOption('logo')) }}"
                                        class="h-35px logo" />
                                </a> --}}

                                <a href="{{ url('/') }}" class="cursor-pointer">
                                    <img alt="Logo"
                                        src="{{ asset('frontend/PartnersPage/partner_dashboard/logo.svg') }}"
                                        class="h-45px logoNewMobile" />
                                </a>
                                <style>
                                    .logoNewMobile {
                                        /* width: 20px !important; */
                                        height: 32px !important;
                                        margin-bottom: 7px;
                                        margin-left: 10px;
                                    }
                                </style>
                                <a href="javascript:;" class="cursor-pointer" data-kt-menu-trigger="click"
                                    data-kt-menu-placement="bottom-start" data-kt-menu-offset="0,10">
                                    <span class="text-dark"
                                        style="margin-left: 8px;
                                        font-weight: 500;
                                        margin-top: 12px;
                                        font-size: 22px;
                                        text-decoration: none;">
                                        FineMe
                                        <i class="fas fa-caret-down"></i>
                                    </span>
                                </a>

                                <!-- Dropdown Menu -->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px"
                                    data-kt-menu="true">
                                    <!-- Log Out -->
                                    <div class="menu-item px-3">
                                        <a href="{{ url('logout') }}" class="menu-link px-5">
                                            @lang('Log Out')
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- mobile logo :end --}}
                            <!--end::Aside mobile toggle-->
                            <!--begin::Menu wrapper-->
                            <div class="header-menu align-items-stretch" data-kt-drawer="true"
                                data-kt-drawer-name="header-menu" data-kt-drawer-activate="{default: true, lg: false}"
                                data-kt-drawer-overlay="true"
                                data-kt-drawer-width="{default:'200px', '300px': '250px'}"
                                data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_header_menu_mobile_toggle"
                                data-kt-swapper="true" data-kt-swapper-mode="prepend"
                                data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav'}">
                                <div class="menu menu-lg-rounded menu-column menu-lg-row menu-state-bg menu-title-gray-700 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-400 fw-bold my-5 my-lg-0 align-items-stretch"
                                    id="#kt_header_menu" data-kt-menu="true">

                                </div>
                                <!--end::Menu-->
                            </div>


                            <div id="app">

                            </div>
                            <!--begin::Wrapper-->
                            <div class="d-flex align-items-stretch justify-content-right">


                                <!--begin::Topbar-->
                                <div class="d-flex align-items-stretch flex-shrink-0">
                                    <!--begin::Toolbar wrapper-->
                                    <div class="d-flex align-items-stretch flex-shrink-0">
                                        {{-- chat start  --}}
                                        {{-- <div class="pt-4">
                                            <!--begin::Menu wrapper-->
                                            <div
                                                class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-30px h-30px w-md-40px h-md-40px position-relative tawk-toggle">
                                                <!--begin::Svg Icon | path: icons/duotune/communication/com012.svg-->
                                                <span class="svg-icon svg-icon-2 svg-icon-md-1"><svg width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.3"
                                                            d="M20 3H4C2.89543 3 2 3.89543 2 5V16C2 17.1046 2.89543 18 4 18H4.5C5.05228 18 5.5 18.4477 5.5 19V21.5052C5.5 22.1441 6.21212 22.5253 6.74376 22.1708L11.4885 19.0077C12.4741 18.3506 13.6321 18 14.8167 18H20C21.1046 18 22 17.1046 22 16V5C22 3.89543 21.1046 3 20 3Z"
                                                            fill="currentColor"></path>
                                                        <rect x="6" y="12" width="7" height="2"
                                                            rx="1" fill="currentColor"></rect>
                                                        <rect x="6" y="7" width="12" height="2"
                                                            rx="1" fill="currentColor"></rect>
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                            </div>
                                            <!--end::Menu wrapper-->
                                        </div> --}}
                                        {{-- chat end  --}}
                                        <!--begin::Notifications-->
                                        {{-- <div id="vue_notification" class="d-flex align-items-center">
                                            <notifications :user="{{ auth()->user() }}"
                                                :user_notifications="{{ auth()->user()->unreadNotifications }}"
                                                base_url="{{ url('/') }}" audio="http://fineme.test/pop.mp3" />
                                        </div> --}}
                                        <!--end::Notifications-->


                                        <!--begin::User-->
                                        {{-- <div class="d-flex align-items-center ms-1 ms-lg-3"
                                            id="kt_header_user_menu_toggle">
                                            <!--begin::Menu wrapper-->
                                            <div class="cursor-pointer symbol symbol-30px symbol-md-40px"
                                                data-kt-menu-trigger="click" data-kt-menu-attach="parent"
                                                data-kt-menu-placement="bottom-end">

                                                @if (isset($image_path))
                                                    <img style="object-fit: cover;height: 35px; width: 50px"
                                                        src="{{ $image_path }}" alt="">
                                                @else
                                                    <img src="{{ asset('uploads/male-user-shadow.png') }}"
                                                        class="avatar_preview_src" alt="image"
                                                        style="object-fit: cover;">
                                                @endif

                                            </div>
                                            <!--begin::Menu-->
                                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px"
                                                data-kt-menu="true">
                                                <!--begin::Menu item-->
                                                <div class="menu-item px-3">
                                                    <div class="menu-content d-flex align-items-center px-3">
                                                        <!--begin::Avatar-->
                                                        <div class="symbol symbol-50px me-5">

                                                            @if ($image_path)
                                                                <img class=""
                                                                    style="object-fit: cover; height: 50px; width: 50px"
                                                                    src="{{ $image_path }}" alt="">
                                                            @else
                                                                @if (App\Models\Setting::getOption('default_avatar'))
                                                                    <img style="object-fit: cover; height: 50px; width: 50px"
                                                                        src="{{ asset(App\Models\Setting::getOption('default_avatar')) }}"
                                                                        alt="">
                                                                @else
                                                                    <img src="{{ asset('uploads/male-user-shadow.png') }}"
                                                                        class="avatar_preview_src" alt="image"
                                                                        style="object-fit: cover;">
                                                                @endif
                                                            @endif
                                                        </div>
                                                        <!--end::Avatar-->
                                                        <!--begin::Username-->
                                                        <div class="d-flex flex-column" style="word-break:break-all;">
                                                            <div class="fw-bolder d-flex align-items-center fs-5">
                                                                {{ Auth::user()->name }}
                                                            </div>

                                                            <strong
                                                                class="fw-bold text-primary text-hover-primary fs-7 text-capitalize">{{ __(Auth::user()->role_name) }}
                                                                @if (!empty(Auth::user()->partner_info->category))
                                                                    {!! Auth::user()->role_name == 'partner'
                                                                        ? ' <span class="text-info">(' . __(Auth::user()->partner_info->category->name) . ')</span>'
                                                                        : '' !!}
                                                                @endif
                                                            </strong>

                                                            <a href="mailto::{{ Auth::user()->email }}"
                                                                class="fw-bold text-muted text-hover-primary fs-7 user_gmail_txt"
                                                                title="{{ Auth::user()->email }}">{{ \Illuminate\Support\Str::limit(Auth::user()->email, 20, $end = '...') }}</a>
                                                        </div>
                                                        <!--end::Username user1@developer.com-->
                                                    </div>
                                                </div>

                                                <!--end::Menu item-->
                                                <!--begin::Menu separator-->
                                                <div class="separator my-2"></div>
                                                <!--end::Menu separator-->
                                                <!--begin::Menu item-->
                                                @if (Auth::user()->role_name == 'partner')

                                                @endif
                                                <!--end::Menu item-->
                                                <!--begin::Menu item-->
                                                <div class="menu-item px-5">
                                                    @if (Auth::user()->role_name == 'customer')
                                                        <a href="{{ url('customer/account-settings') }}"
                                                            class="menu-link px-5">@lang('My Profile')</a>
                                                    @else
                                                        <a href="{{ url(Auth::user()->role_name . '/account-settings') }}"
                                                            class="menu-link px-5">@lang('My Profile')</a>
                                                    @endif
                                                </div>
                                                <!--end::Menu item-->
                                                <!--begin::Menu item-->

                                                <!--end::Menu item-->
                                                <!--begin::Menu item-->
                                                <div class="menu-item px-5 my-1">
                                                    <a href="{{ url('feedback') }}"
                                                        class="menu-link px-5">@lang('Give Feedback')</a>

                                                </div>
                                                <!--end::Menu item-->
                                                <!--begin::Menu item-->
                                                <div class="menu-item px-5">
                                                    <a href="{{ url('logout') }}"
                                                        class="menu-link px-5">@lang('Log Out')</a>
                                                </div>
                                                <!--end::Menu item-->
                                                <!--end::Menu item-->
                                            </div>
                                            <!--end::Menu-->
                                            <!--end::Menu wrapper-->
                                        </div> --}}
                                        <div class="d-flex align-items-center ms-1 ms-lg-3"
                                            id="kt_header_user_menu_toggle">
                                            <!--begin::Menu wrapper-->
                                            <div class="cursor-pointer symbol symbol-30px symbol-md-40px"
                                                data-kt-menu-trigger="click" data-kt-menu-attach="parent"
                                                data-kt-menu-placement="bottom-end">

                                                @auth
                                              <?php  if(isset($partner)): ?>
                                                    <a href="{{ url(getUpdatedlocale($local).'/salon/' .$partner->slug  ?? '') }}" target="_blank"
                                                        class="inline-flex items-center border border-gray-400 text-gray-800 px-3 py-2 hover:bg-gray-100"
                                                        style="border-radius: 1.47rem; font-weight:500">
                                                        <img src="{{ asset('frontend/PartnersPage/icons/profileEye.svg') }}"
                                                            style="margin-right: 3px; margin-bottom: 1px;" alt="">
                                                        Profilvorschau
                                                    </a>
                                                <?php endif ?>
                                                @else
                                                    <a href="{{ route('login') }}"
                                                        class="inline-flex items-center border border-gray-400 text-gray-800 px-3 py-1 rounded hover:bg-gray-100">
                                                        🔒 Login erforderlich
                                                    </a>
                                                @endauth




                                            </div>
                                            <!--begin::Menu-->

                                            <!--end::Menu-->
                                            <!--end::Menu wrapper-->
                                        </div>
                                        <!--end::User -->

                                    </div>
                                    <!--end::Toolbar wrapper-->
                                </div>
                                <!--end::Topbar-->

                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Container-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Content-->


                    @yield('content')
                    <!--end::Content-->
                    <!--begin::Footer-->
                    <div class="footer py-4 d-flex flex-lg-column" id="kt_footer">
                        <!--begin::Container-->
                        <div
                            class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-between">
                            <!--begin::Copyright-->
                            <div class="text-dark order-2 order-md-1">
                                <span class="text-muted fw-bold me-1"><?php echo date('Y'); ?>©</span>
                                <a href="{{ url('/') }}" target="_blank"
                                    class="text-gray-800 text-hover-primary">{{ getOption('site_name') }}</a>
                            </div>
                            <!--end::Copyright-->
                            <!--begin::Menu-->
                            <ul class="menu menu-gray-600 menu-hover-primary fw-bold order-1">
                                <li class="menu-item">
                                    <a class="menu-link px-2k" target="_blank"
                                        href="{{ url('/agb') }}">@lang('AGB')</a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ url('/terms') }}" target="_blank"
                                        class="menu-link px-2">@lang('Term Of Service')</a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ url('/privacy-policy') }}" target="_blank"
                                        class="menu-link px-2">@lang('Privacy Policy')</a>
                                </li>
                            </ul>
                            <!--end::Menu-->
                        </div>
                        <!--end::Container-->
                    </div>
                    <!--end::Footer-->

                    <!-- WhatsApp Icon Rabia-->
                    {{-- <a href="#" class="whatsapp-float" data-toggle="modal" data-target="#whatsappModal">
                        <i class="fab fa-whatsapp my-float" style="font-size: 30px; color: #fff"></i>
                    </a>

                    <!-- WhatsApp Modal Rabia -->
                    <div class="modal fade" id="whatsappModal" tabindex="-1" role="dialog"
                        aria-labelledby="whatsappModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="whatsappModalLabel" style="color: #fff">
                                        <?php echo app('translator')->get('Write us a message'); ?></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true" class="cross">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body pt-5 pb-5">
                                    <div class="chat-bubble ">
                                        <p><?php echo app('translator')->get('Hallo'); ?> 👋</p>
                                        <p> <?php echo app('translator')->get('Hello from Hamburg. How can we help you ?'); ?> </p>
                                    </div>
                                    <!-- WhatsApp Modal Rabia end-->
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="text-white open-btn"
                                        onclick="openWhatsAppChat()"><?php echo app('translator')->get('Open chat'); ?></button>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
                <!--end::Wrapper-->
            </div>
            <!--end::Page-->
        </div>
        <!--end::Root-->
    @else
        @yield('content')
    @endif


    <!--end::Main-->
    <script src="{{ asset('admin/js/plugins.bundle.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('admin/js/scripts.bundle.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('admin/js/custom/widgets.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('admin/plugins/datatables/datatables.bundle.js') }}?v={{ getOption('version') }}"></script>
    <!--end::Page Custom Javascript-->
    {{-- axios --}}
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/de.js"></script>
    {{-- firebase push notification code  --}}
    <script src="{{ asset('admin/plugins/fullcalendar/fullcalendar.bundle.js') }}?v={{ getOption('version') }}"></script>

    {{-- <script src="{{ asset('admin/plugins/fullcalendar/fullcalendar-v6.1.11.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('admin/plugins/fullcalendar-3.0.0/fullcalendar.js') }}"></script> --}}
    {{--    --}}
    {{-- <script src="{{ asset('admin/plugins/fullcalendar/lib/main.js') }}"></script> --}}
    <!--end::Global Javascript Bundle-->

    @stack('script')
    <!--end::Javascript-->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!--Start of Tawk.to Script-->
    <!--End of Tawk.to Script-->

    {{-- <script>
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();

        // Create the Tawk.to script element with the new widget ID
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6408aaa331ebfa0fe7f1698b/1gr0tl4er';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();

        // Initialize Tawk_API
        window.Tawk_API = window.Tawk_API || {};
        window.Tawk_LoadStart = new Date();

        // Function to show the widget and set attributes
        function showTawkWidget() {
            Tawk_API.setAttributes({
                name: '{{ @Auth::user()->name }}',
                email: '{{ @Auth::user()->email }}',
                phone: '{{ @Auth::user()->mobile }}',
                hash: '{{ @Auth::user()->email }}',
            }, function(error) {});

            Tawk_API.maximize(); // Open the Tawk.to chat widget
        }

        // Add click event listener to the button
        document.querySelector('.tawk-toggle').addEventListener('click', function() {
            showTawkWidget();
        });

        // Hide the widget on load
        // var hideWidgetOnLoad = function() {
        //     if (Tawk_API.hideWidget) {
        //         Tawk_API.hideWidget(); // Hide the widget initially
        //     }
        // };

        // Set the widget's position using xOffset and yOffset
        function setPosition(xOffset, yOffset) {
            if (Tawk_API.setPosition) {
                Tawk_API.setPosition({
                    xOffset: xOffset, // Horizontal offset
                    yOffset: yOffset // Vertical offset
                });
            }
        }

        // Ensure the widget is hidden initially and check its visibility
        var checkWidgetVisibility = function() {
            if (Tawk_API && typeof Tawk_API.hideWidget === 'function') {
                hideWidgetOnLoad();
            } else {
                setTimeout(checkWidgetVisibility, 100); // Check again after 100ms
            }
        };
        // Call to set the position after widget loads and hide Help Center
        Tawk_API.onLoad = function() {
            setPosition(20, 50); // Set widget 20px from right and 50px from bottom
            Tawk_API.setHelpCenter({
                visible: false
            }); // Hide the Help Center
            console.log("Widget loaded, position set, and Help Center hidden");
        };

        checkWidgetVisibility();
    </script> --}}


    <script>
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();

        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6408aaa331ebfa0fe7f1698b/1gr0tl4er';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();

        // Hide widget initially
        function hideWidgetOnLoad() {
            if (Tawk_API && typeof Tawk_API.hideWidget === 'function') {
                Tawk_API.hideWidget();
            }
        }

        // Show and personalize widget
        function showTawkWidget() {
            Tawk_API.setAttributes({
                name: '{{ @Auth::user()->name }}',
                email: '{{ @Auth::user()->email }}',
                phone: '{{ @Auth::user()->mobile }}',
                hash: '{{ @Auth::user()->email }}',
            }, function(error) {});

            Tawk_API.maximize();
        }

        // Wait until Tawk.to loads to hide it
        var checkWidgetVisibility = function() {
            if (Tawk_API && typeof Tawk_API.hideWidget === 'function') {
                hideWidgetOnLoad();
            } else {
                setTimeout(checkWidgetVisibility, 100);
            }
        };

        // Set widget position and hide Help Center after load
        Tawk_API.onLoad = function() {
            if (Tawk_API.setPosition) {
                Tawk_API.setPosition({
                    xOffset: 20,
                    yOffset: 50
                });
            }
            if (Tawk_API.setHelpCenter) {
                Tawk_API.setHelpCenter({
                    visible: false
                });
            }
            hideWidgetOnLoad();
        };

        checkWidgetVisibility();

        // Bind click to your support menu item
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector(".support-btn")?.addEventListener("click", function(e) {
                e.preventDefault();
                showTawkWidget();
            });
        });
    </script>


</body>
<!--end::Body-->


</html>
