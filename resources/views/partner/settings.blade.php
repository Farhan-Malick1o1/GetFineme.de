@extends('user.layout')
@section('title', __('Settings'))
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.css"
        integrity="sha512-5ZQRy5L3cl4XTtZvjaJRucHRPKaKebtkvCWR/gbYdKH67km1e18C1huhdAc0wSnyMwZLiO7nEa534naJrH6R/Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <meta charset="UTF-8">
    <style>
        .delete-icon {
            display: none;
            position: absolute;
            top: 0px;
            right: -6px;
            background: red;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .badge.rounded-filter:hover .delete-icon {
            display: block;
        }

        @media (max-width: 768px) {
            .sidebar-scroll-wrapper {
                overflow-x: auto;
                white-space: nowrap;
                padding: 5px 0;
            }

            .sidebar-tabs {
                flex-direction: row !important;
                flex-wrap: nowrap;
            }

            .sidebar-tabs .nav-link {
                display: inline-block;
                margin-right: 10px;
                white-space: nowrap;
                min-width: max-content;
            }

            .sidebar-tabs img {
                width: 60px;
                /* height: 60px; */
                border: 1px #b9b1b1 dotted;
                border-radius: 10px;
                display: inline-block;
                flex-shrink: 0;
                margin-left: 10px;
                cursor: pointer;
            }
        }

        .rounded-filter.active {
            background-color: #000000;
            color: #fff;
        }

        .sidebar-scroll-wrapper {
            max-height: 250px;
            overflow-x: hidden;
            width: 35%;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .sidebar-scroll-wrapper::-webkit-scrollbar {
            display: none;
        }

        .scrollable-service-list {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .scrollable-service-list::-webkit-scrollbar {
            width: 6px;
        }

        .scrollable-service-list::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.1);
            border-radius: 3px;
        }
    </style>
    <style>
        .btn-black {
            background-color: #000000;
            color: #fff;
            border: none;
            padding: 6px 16px;
            border-radius: 4px;
        }

        .btn-black:hover {
            color: #000000;
            background-color: #000000;
            border-color: #000000;
        }

        #imageCropper {
            max-width: 100%;
            /* This rule is very important, please do not ignore this! */
        }

        .fa-crown:before {
            color: #ca9e3f;
        }
    </style>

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
        } elseif (isset(Auth::user()->partner_info->cover_photo) && Auth::user()->partner_info->cover_photo !== null) {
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

    @endphp

    <div class="container mt-3 profile-page-wrapper">
        @include('includes.alerts')
        @if (Auth::user()->role_name == 'partner' &&
                !Auth::user()->is_verified_partner &&
                isset(Auth::user()->partner_info->certificate))
            <div class="alert alert-danger">
                <strong>@lang('Your account is under review!')</strong>
            </div>
        @elseif (Auth::user()->role_name == 'partner' && !Auth::user()->is_verified_partner)
            <div class="alert alert-danger">
                <strong>@lang("Sorry! Your can't access all services, because your partner account is not verified. Please fill up the below profile details using your valid information.")</strong>
                @if (Session::has('completed_step'))
                    <a href="{{ url('partner/account-verification?step=form') }}"
                        class="text-danger text-decoration-underline">@lang('Complete verification process')</a>
                @else
                    <a href="{{ url('partner/account-verification') }}"
                        class="text-danger text-decoration-underline">@lang('Complete verification process')</a>
                @endif
            </div>
        @endif

        @if (Auth::user()->role_name == null || Auth::user()->partner_info == null)

            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>

                    @if (Auth::user()->role_name == null)
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Geben Sie Ihren vollständigen Namen ein</font>
                            </font>
                        </li>
                    @endif

                    @if (Auth::user()->mobile == null)
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Das mobile Feld ist erforderlich.</font>
                            </font>
                        </li>
                    @endif
                    @if (Auth::user()->partner_info == null)
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;"> Geben Sie den Namen Ihres Mobilfunkanbieters ein
                                </font>
                            </font>
                        </li>
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Definiere deine Kategorie</font>
                            </font>
                        </li>
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Geben Sie die Firmenregistrierungsnummer ein
                                </font>
                            </font>
                        </li>
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Geben Sie Ihre gesetzlichen Vertreter ein</font>
                            </font>
                        </li>
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Erforderliche Berufserfahrung in Jahren</font>
                            </font>
                        </li>
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Beschreibung fehlt</font>
                            </font>
                        </li>
                        <li>
                            <font style="vertical-align: inherit;">
                                <font style="vertical-align: inherit;">Das Adress Feld ist erforderlich.</font>
                            </font>
                        </li>
                    @endif

                </ul>
            </div>
        @else
            {{-- @if (Auth::user()->role_name == null || (Auth::user()->mobile == null && Auth::user()->partner_info != null)) --}}
            @if (Auth::user()->role_name == null)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>
                        @if (Auth::user()->role_name == null || Auth::user()->mobile == null)
                            @if (Auth::user()->role_name == null)
                                <li>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;">Geben Sie Ihren vollständigen Namen ein
                                        </font>
                                    </font>
                                </li>
                            @endif

                            {{-- @if (Auth::user()->mobile == null)
                                <li>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;">Das mobile Feld ist erforderlich.</font>
                                    </font>
                                </li>
                            @endif --}}

                        @endif

                        @if (Auth::user()->partner_info != null)
                            @if (Auth::user()->partner_info->shop_name == null)
                                <li>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;"> Geben Sie den Namen Ihres
                                            Mobilfunkanbieters ein</font>
                                    </font>
                                </li>
                            @endif
                            {{-- @if (Auth::user()->partner_info->experience == null)
                                <li>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;">Erforderliche Berufserfahrung in Jahren
                                        </font>
                                    </font>
                                </li>
                            @endif --}}
                            {{-- @if (Auth::user()->partner_info->company_register_no == null)
                                <li>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;">Geben Sie die Firmenregistrierungsnummer
                                            ein</font>
                                    </font>
                                </li>
                            @endif --}}
                            {{-- @if (Auth::user()->partner_info->legal_representative == null)
                                <li>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;">Geben Sie Ihre gesetzlichen Vertreter ein
                                        </font>
                                    </font>
                                </li>
                            @endif --}}
                            @if (Auth::user()->partner_info->description == null)
                                <li>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;">Beschreibung fehlt</font>
                                    </font>
                                </li>
                            @endif
                            @if (Auth::user()->partner_info->address == null)
                                <li>
                                    <font style="vertical-align: inherit;">
                                        <font style="vertical-align: inherit;"> Das Adress Feld ist erforderlich.
                                        </font>
                                    </font>
                                </li>
                            @endif

                        @endif


                    </ul>
                </div>
            @endif
        @endif
        {{-- <div class="alert alert-info">
            {{ __('Your Profile Quality Score: ') }} {{ $partner->profile_quality_score ?? 0 }}%
        </div> --}}
        <!-- Alert section  -->
        <form method="post" action="{{ url('partner/settings/update') }}"
            class="form fv-plugins-bootstrap5 fv-plugins-framework profile-form" novalidate="novalidate"
            enctype="multipart/form-data">
            <!--begin::Card body-->
            @csrf
            <input type="hidden" name="active_tab" value="services">
            <div class="row border-bottom ">
                <div class="col-12 px-0 mx-0">
                    @if (!$hasActivePlan)
                        <div class="alert alert-success d-flex justify-content-between flex-wrap" role="alert">
                            <div class="d-flex gap-4 flex-wrap align-items-center">
                                <div class="d-flex gap-2 flex-wrap align-items-center">
                                    <span class="fw-medium fs-md">FineMe</span>
                                    <span class="plus-badge fs-xs fw-medium">PLUS</span>
                                </div>

                                <div>
                                    <span class="text-grey-dark fs-sm fw-medium">
                                        Du hast nun den Profil maximal ausgefüllt. <br>
                                        Um noch mehr Reichweite zu bekommen empfehlen wir dir unser FineMe Plus Paket
                                        anzusehen
                                    </span>
                                </div>
                            </div>
                            <a href="{{ url('/partner/plans') }}" class="btn btn-Vorteile m-0">
                                <span class="fs-sm fw-medium">Vorteile entdecken</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            <div class="row border-bottom mb-2">
                <!-- Profile card -->
                <div class="col-12 px-0 mx-0">
                    <div class="py-4">
                        <div style='gap:32px' class="inner-card d-flex flex-column flex-md-row align-items-center">
                            <style>
                                .progress-ring-circle {

                                    stroke-linecap: round;
                                    transform: rotate(-310deg);
                                    /* instead of -90deg */
                                    transform-origin: 50% 50%;
                                    transition: stroke-dashoffset 0.5s ease;
                                }
                            </style>

                            <div class="avatar-wrapper justify-content-center d-flex position-relative">
                                <!-- SVG Progress Ring -->
                                <svg class="progress-ring progress-ring-bg" width="100" height="100">
                                    <circle class="progress-ring-bg" stroke="rgb(239 238 238)" stroke-width="6"
                                        fill="transparent" r="45" cx="50" cy="50" />
                                    <circle class="progress-ring-circle" stroke="rgba(0, 217, 89, 1)" stroke-width="6"
                                        fill="transparent" r="45" cx="50" cy="50" />
                                </svg>
                                @include('partner.portfolio.profileImage')
                                <!-- Avatar Image -->

                            </div>

                            <!-- Content & Save Button -->
                            <div class="d-flex flex-column justify-content-between w-100 h-100">
                                <div class="content text-center text-md-start">
                                    <div
                                        class="d-flex align-items-center justify-content-md-start justify-content-center mb-2">
                                        <a href="#"
                                            class="text-gray-900 text-hover-primary main-heading fw-bolder me-1">{{ Auth::user()->name }}</a>
                                        @if (isset(Auth::user()->planSubscription->plan->plan_type) && Auth::user()->planSubscription->plan->plan_type == 'gold')
                                            <i class="fas fa-crown fa-fw fa-2x fa-beat-fade"
                                                style="--fa-animation-duration:2s;"></i>
                                        @elseif(isset(Auth::user()->planSubscription->plan->plan_type) &&
                                                Auth::user()->planSubscription->plan->plan_type == 'silver')
                                            <span class="svg-icon svg-icon-1 svg-icon-success">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z"
                                                        fill="#00A3FF"></path>
                                                    <path class="permanent"
                                                        d="M14.8563 9.1903C15.0606 8.94984 15.3771 8.9385 15.6175 9.14289C15.858 9.34728 15.8229 9.66433 15.6185 9.9048L11.863 14.6558C11.6554 14.9001 11.2876 14.9258 11.048 14.7128L8.47656 12.4271C8.24068 12.2174 8.21944 11.8563 8.42911 11.6204C8.63877 11.3845 8.99996 11.3633 9.23583 11.5729L11.3706 13.4705L14.8563 9.1903Z"
                                                        fill="white"></path>
                                                </svg>
                                            </span>
                                        @else
                                            {{-- <span class="svg-icon svg-icon-1 svg-icon-">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z"
                                                        fill="#00A3FF"></path>
                                                    <path class="permanent"
                                                        d="M14.8563 9.1903C15.0606 8.94984 15.3771 8.9385 15.6175 9.14289C15.858 9.34728 15.8229 9.66433 15.6185 9.9048L11.863 14.6558C11.6554 14.9001 11.2876 14.9258 11.048 14.7128L8.47656 12.4271C8.24068 12.2174 8.21944 11.8563 8.42911 11.6204C8.63877 11.3845 8.99996 11.3633 9.23583 11.5729L11.3706 13.4705L14.8563 9.1903Z"
                                                        fill="white"></path>
                                                </svg>
                                            </span> --}}
                                        @endif
                                        <!--end::Svg Icon-->
                                        {{-- @if (Auth::user()->is_verified_partner)
                                            <a href="javascript:;"
                                                class="btn btn-sm btn-success disable fw-bolder ms-2 fs-8 py-1 px-3">@lang('Verified Partner')</a>
                                        @else
                                            <a href="javascript:;"
                                                class="btn btn-sm btn-danger disable fw-bolder ms-2 fs-8 py-1 px-3">@lang('Unverified Partner')</a>
                                        @endif --}}
                                    </div>
                                    <div
                                        class="d-flex justify-content-center justify-content-md-start align-items-center gap-1">

                                        <span class="fs-sm fw-medium text-grey"><img
                                                src="{{ asset('frontend/PartnersPage/icons/location-dark.png') }}"
                                                alt="pin" />&nbsp;&nbsp;
                                            {{ @Auth::user()->partner_info->address }}</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Save Button (bottom-right on desktop, center on mobile) -->
                            <div class="w-100 d-flex justify-content-center justify-content-md-end mt-3 mt-md-auto">
                                <button class="save-btn border-0 fs-sm" id="kt_account_profile_details_submit">
                                    <span>Änderungen speichern</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Tabs section start here  -->
            <div class="row g-3 tabs-wrapper p-5">
                <div class="col-md-3 px-0 mx-0 sidebar-container" style="position: relative;">
                    <!-- Sidebar Tabs -->
                    <div class="nav flex-md-column flex-nowrap overflow-scroll flex-row nav-pills me-3 sidebar-tabs"
                        id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active fs-sm" id="v-pills-general-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-general" type="button" role="tab"
                            aria-controls="v-pills-general" aria-selected="true">
                            Allgemein
                        </button>
                        <button class="nav-link fs-sm" id="v-pills-contact-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-contact" type="button" role="tab"
                            aria-controls="v-pills-contact" aria-selected="false">
                            Kontakt <span class="fs-sm fw-medium text-success">+20%</span>
                        </button>
                        <button class="nav-link fs-sm {{ session('active_tab') == 'v-pills-services' ? 'active' : '' }}"
                            id="v-pills-services-tab" data-bs-toggle="pill" data-bs-target="#v-pills-services"
                            type="button" role="tab" aria-controls="v-pills-services"
                            aria-selected="{{ session('active_tab') == 'v-pills-services' ? 'true' : 'false' }}">
                            Leistungen <span class="fs-sm fw-medium text-success">+20%</span>
                        </button>
                        <button class="nav-link fs-sm" id="v-pills-gallary-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-gallary" type="button" role="tab"
                            aria-controls="v-pills-gallary" aria-selected="false">
                            Galerie <span class="fs-sm fw-medium text-success">+20%</span>
                        </button>
                        <button class="nav-link fs-sm" id="v-pills-openingHours-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-openingHours" type="button" role="tab"
                            aria-controls="v-pills-openingHours" aria-selected="false">
                            Öffnungszeiten <span class="fs-sm fw-medium text-success">+20%</span>
                        </button>
                    </div>
                    <!-- Left scroll indicator arrow for mobile view -->
                    <div class="scroll-indicator-left d-md-none"
                        onclick="document.getElementById('v-pills-tab').scrollBy({ left: -100, behavior: 'smooth' });">
                        <i class="fas fa-angle-left"></i>
                    </div>
                    <!-- Right scroll indicator arrow for mobile view -->
                    <div class="scroll-indicator-right d-md-none"
                        onclick="document.getElementById('v-pills-tab').scrollBy({ left: 100, behavior: 'smooth' });">
                        <i class="fas fa-angle-right"></i>
                    </div>
                </div>
                <style>
                    .sidebar-container {
                        position: relative;
                    }

                    .scroll-indicator-left {
                        position: absolute;
                        top: 35%;
                        transform: translateY(-50%);
                        background: rgba(255, 255, 255, 0.8);
                        padding: 5px;
                        margin-left: -20px;
                        border-radius: 50%;
                        cursor: pointer;
                        z-index: 10;
                    }

                    .scroll-indicator-right {
                        position: absolute;
                        top: 35%;
                        transform: translateY(-50%);
                        background: rgba(255, 255, 255, 0.8);
                        padding: 5px;
                        margin-right: -20px;
                        border-radius: 50%;
                        cursor: pointer;
                        z-index: 10;
                    }

                    .scroll-indicator-left {
                        left: 0;
                    }

                    .scroll-indicator-right {
                        right: 0;
                    }

                    .scroll-indicator-left i,
                    .scroll-indicator-right i {
                        font-size: 18px;
                        color: #000;
                    }
                </style>
                <div class="col-md-9 px-0 mx-0">
                    <!-- Content Area -->
                    <div class="tab-content flex-grow-1" id="v-pills-tabContent">
                        @include('partner.Accountsettings.general')
                        @include('partner.Accountsettings.contact')
        </form>



        <!-- Services Form -->
        <div class="tab-pane fade " id="v-pills-services" role="tabpanel" aria-labelledby="v-pills-services-tab">
            @include('partner.Accountsettings.services')
        </div>
        <!-- Gallary Form -->
        <div class="tab-pane fade" id="v-pills-gallary" role="tabpanel" aria-labelledby="v-pills-gallary-tab">
            @include('partner.Accountsettings.gallary')
        </div>
        <!-- Opening Hours Form -->
        <div class="tab-pane fade" id="v-pills-openingHours" role="tabpanel" aria-labelledby="v-pills-openingHours-tab">
            @include('partner.Accountsettings.openingHours')
        </div>
    </div>
    </div>
    </div>
    <div id="serviceItemModalContent"></div>

    </div>





@endsection


@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp
@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.min.js"
        integrity="sha512-IlZV3863HqEgMeFLVllRjbNOoh8uVj0kgx0aYxgt4rdBABTZCl/h5MfshHD9BrnVs6Rs9yNN7kUQpzhcLkNmHw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="{{ mix('js/app.js') }}"></script>
    <script>
        $('#resultDiv').on('click', '.showServiceDetails', function() {
            var item_id = $(this).data('id')

            axios.get("{{ url('/get-ajax/partner-service-details-profile') }}" + "/" + item_id)
                .then(function(response) {
                    $('#serviceItemModalContent').html(response.data.html)
                    $('#serviceItemModal').modal('show')

                })
                .catch(function(error) {
                    console.log(error);
                });
        })
    </script>
    <script>
        // When a tab is clicked, store its ID in the URL hash
        document.querySelectorAll('#v-pills-tab .nav-link').forEach(tab => {
            tab.addEventListener('click', function() {
                history.replaceState(null, null, '#' + this.id);
            });
        });

        // On page load, check if a tab ID is in the hash
        window.addEventListener('DOMContentLoaded', function() {
            const hash = window.location.hash.substring(1); // remove '#'
            if (hash) {
                const tabTriggerEl = document.getElementById(hash);
                if (tabTriggerEl) {
                    const tab = new bootstrap.Tab(tabTriggerEl);
                    tab.show();
                }
            }
        });
    </script>

    <script>
        document.querySelectorAll('#badge-filter .badge').forEach(badge => {
            badge.addEventListener('click', function() {
                document.querySelectorAll('#badge-filter .badge').forEach(b => b.classList.remove(
                    'active'));
                this.classList.add('active');

                const filter = this.dataset.filter;
                const services = document.querySelectorAll('.service-item');

                services.forEach(service => {
                    const category = service.dataset.category;
                    if (filter === 'all' || filter === category) {
                        service.style.display = '';
                    } else {
                        service.style.display = 'none';
                    }
                });
            });
        });

        // Add new badge dynamically
        document.getElementById('add-badge-btn').addEventListener('click', () => {
            const name = prompt("Enter new badge name:");
            if (!name) return;

            const badge = document.createElement('span');
            badge.className = 'badge rounded-filter';
            badge.dataset.filter = name.toLowerCase();
            badge.innerText = name;

            badge.addEventListener('click', function() {
                document.querySelectorAll('#badge-filter .badge').forEach(b => b.classList.remove(
                    'active'));
                this.classList.add('active');

                const filter = this.dataset.filter;
                const services = document.querySelectorAll('.service-item');
                services.forEach(service => {
                    const category = service.dataset.category;
                    service.style.display = (filter === 'all' || filter === category) ? '' : 'none';
                });
            });

            document.getElementById('badge-filter').appendChild(badge);
        });

        // Add new service item to active tab
        document.getElementById('add-content-btn').addEventListener('click', () => {
            const content = document.createElement('div');
            content.className = 'service-item flex-wrap';
            content.dataset.category = 'specials'; // You can prompt or select

            content.innerHTML = `
            <div>
                <p class="fw-medium fs-sm m-0">New Service Title</p>
                <span class="service-duration fs-xs">45 Min. <a href="#" class="text-dark fs-xs fw-medium">Details anzeigen</a></span>
            </div>
            <span class="service-price fs-sm fw-medium">40 €</span>
        `;

            const activePane = document.querySelector('.tab-pane.active');
            activePane.appendChild(content);
        });

        // Add new category tab (optional enhancement)
        document.getElementById('add-category-btn').addEventListener('click', () => {
            alert("You can implement category tabs dynamically like how you handle badges.");
        });
    </script>
    {{-- Add Parent-Category & Sub-Category --}}
    <script>
        $('#kk_modal_new_category_form').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('parent-category.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status) {
                        $('#myModal').modal('hide');
                        Swal.fire({
                            text: res.message,
                            icon: "success",
                            confirmButtonText: "OK",
                            buttonsStyling: false,
                            customClass: {
                                confirmButton: "btn btn-dark"
                            }
                        }).then(function() {
                            location.reload();
                        });
                    }
                },
                error: function(err) {
                    let errors = err.responseJSON.errors;
                    if (errors.super_category) {
                        $('.name-error').text(errors.super_category[0]);
                    }
                    if (errors.status) {
                        $('.status-error').text(errors.status[0]);
                    }
                }
            });
        });

        $('#subCategoryForm').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: '{{ route('sub-category.store') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status) {
                        $('#subCategoryModal').modal('hide');
                        Swal.fire({
                            text: res.message,
                            icon: "success",
                            confirmButtonText: "OK",
                            buttonsStyling: false,
                            customClass: {
                                confirmButton: "btn btn-dark"
                            }
                        }).then(function() {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            text: res.message,
                            icon: "error",
                            confirmButtonText: "OK",
                            buttonsStyling: false,
                            customClass: {
                                confirmButton: "btn btn-danger"
                            }
                        });
                    }
                }
            });
        });
    </script>
    {{-- Mouse Hover & Delete Category script --}}
    <script>
        function showDeleteIcon(id) {
            document.getElementById(`delete-icon-${id}`).style.display = 'block';
        }

        function hideDeleteIcon(id) {
            document.getElementById(`delete-icon-${id}`).style.display = 'none';
        }

        function confirmDeleteSub(id, name) {
            Swal.fire({
                title: `Was möchten Sie mit "${name}" machen?`,
                icon: 'question',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Löschen',
                denyButtonText: 'Bearbeiten',
                cancelButtonText: 'Abbrechen',
                confirmButtonColor: '#d33',
                denyButtonColor: '#3085d6',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Delete confirmed
                    document.getElementById(`delete-form-sub-${id}`).submit();
                } else if (result.isDenied) {
                    let oldCategory = name;
                    Swal.fire({
                        title: `Bearbeiten von "${name}"`,
                        input: 'text',
                        inputValue: name,
                        showCancelButton: true,
                        confirmButtonText: 'Speichern',
                        cancelButtonText: 'Abbrechen',
                        preConfirm: (newName) => {
                            if (!newName) {
                                Swal.showValidationMessage('Name darf nicht leer sein');
                            }
                            return newName;
                        }
                    }).then((editResult) => {
                        if (editResult.isConfirmed) {
                            const updated_category = editResult.value;
                            editSubUserCategory(id, updated_category, oldCategory);
                        }
                    });
                }
            });
        }

        function confirmDelete(id, name) {

            Swal.fire({
                title: `Was möchten Sie mit "${name}" machen?`,
                icon: 'question',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Löschen',
                denyButtonText: 'Bearbeiten',
                cancelButtonText: 'Abbrechen',
                confirmButtonColor: '#d33',
                denyButtonColor: '#3085d6',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Delete confirmed
                    document.getElementById(`delete-form-${id}`).submit();
                } else if (result.isDenied) {
                    let oldCategory = name;
                    Swal.fire({
                        title: `Bearbeiten von "${name}"`,
                        input: 'text',
                        inputValue: name,
                        showCancelButton: true,
                        confirmButtonText: 'Speichern',
                        cancelButtonText: 'Abbrechen',
                        preConfirm: (newName) => {
                            if (!newName) {
                                Swal.showValidationMessage('Name darf nicht leer sein');
                            }
                            return newName;
                        }
                    }).then((editResult) => {
                        if (editResult.isConfirmed) {
                            const updated_category = editResult.value;
                            editMainUserCategory(id, updated_category, oldCategory);
                        }
                    });
                }
            });
        }

        function editSubUserCategory(category_id, updated_category, oldCategory) {
            $.ajax({
                type: "POST",
                url: '{{ route('partner.update-user-sub-category') }}',
                data: {
                    category_id: category_id,
                    updated_category: updated_category,
                    oldCategory: oldCategory,
                    _method: 'PUT',
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status) {
                        Swal.fire({
                            title: 'Erfolgreich!',
                            text: data.message || 'Kategorie wurde erfolgreich aktualisiert.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            title: 'Fehler!',
                            text: data.message || 'Kategorie konnte nicht aktualisiert werden.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Serverfehler!',
                        text: xhr.responseJSON?.message || 'Ein unerwarteter Fehler ist aufgetreten.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }

        function editMainUserCategory(category_id, updated_category, oldCategory) {
            $.ajax({
                type: "POST",
                url: '{{ route('partner.update-user-main-category') }}',
                data: {
                    category_id: category_id,
                    updated_category: updated_category,
                    oldCategory: oldCategory,
                    _method: 'PUT',
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status) {
                        Swal.fire({
                            title: 'Erfolgreich!',
                            text: data.message || 'Kategorie wurde erfolgreich aktualisiert.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            title: 'Fehler!',
                            text: data.message || 'Kategorie konnte nicht aktualisiert werden.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Serverfehler!',
                        text: xhr.responseJSON?.message || 'Ein unerwarteter Fehler ist aufgetreten.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    </script>

    {{-- Add New Services Script --}}
    <script type="text/javascript">
        $(document).ready(function() {

            $('#service_type_id').change(function() {
                //alert($(this).val());
                if ($(this).val() === 'on-demand') {
                    $('.old_price_div').hide();
                    $('.price_div').hide();
                } else {
                    $('.old_price_div').show();
                    $('.price_div').show();
                }
            });


            var table = $('#dataTable').DataTable({
                language: {
                    url: "{{ asset('/datatable.de.json') }}"
                },
                processing: true,
                responsive: true,
                serverSide: true,
                ajax: "{{ url('partner/services') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },

                    {
                        data: 'old_price',
                        name: 'old_price'
                    },

                    {
                        data: 'price',
                        name: 'price'
                    },

                    {
                        data: 'service_type',
                        name: 'service_type'
                    },

                    {
                        data: 'duration',
                        name: 'duration',
                        orderable: false,
                        searchable: false
                    },
                    // {
                    //     data: 'parent_cat_id',
                    //     name: 'parent_cat_id'
                    // },
                    // {
                    //     data: 'category_id',
                    //     name: 'category_id'
                    // },
                    {
                        data: 'p_cat',
                        name: 'parent_cat_id',
                        render: function(data, type, row) {
                            return `<div class="badge badge-light-info fw-bolder">${data}</div>`;
                        }
                    },
                    {
                        data: 'sub_cat',
                        name: 'category_id',
                        render: function(data, type, row) {
                            return `<div class="badge badge-light-success fw-bolder">${data}</div>`;
                        }
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },

                ],
                "order": [
                    [8, 'desc']
                ] //created at desc

            })

            document.querySelector('[data-kk-product-table-filter="search"]').addEventListener("keyup", (function(
                t) {
                table.search(t.target.value).draw()
            }))

            $('.kk-datatable-filter').on('change', function() {
                table.ajax.url("{{ url('partner/services?status=') }}" + this.value).load();
            })

        })

        // add new
        function addNew() {

            $('.with-errors').text('')
            $('#kk_modal_new_product_form')[0].reset();
            $('#kk_modal_new_product').modal('show');
            $('input[name="product_id"]').val('')
            $('.image-input').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
            $('.image-input-wrapper').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
            $('select[name="parent_cat_id"]').val('');
            $('select[name="category_id"]').val('');
            //$('select[name="service_type"]').val(null).trigger('change');
            $('select[name="service_for"]').val(null).trigger('change');
            $('select[name="duration_minutes"]').val(null).trigger('change');
            $('select[name="duration_hours"]').val(null).trigger('change');
            $('select[name="status"]').val(null).trigger('change');
            $('select[name="employees"]').val(null).trigger('change');
            $('select[name="category_id"]').val(null).trigger('change');

        }
        //edit modal
        let sub_cat_id = 0

        function edit(id) {
            $('#kk_modal_new_product_form')[0].reset();

            $.ajax({
                type: "GET",
                url: "{{ url('partner/service/get') }}" + '/' + id,
                dataType: 'json',
                success: function(data) {

                    sub_cat_id = data.category_id;

                    $('input[name="product_id"]').val(data.id);
                    $('#edit_service_name').val(data.name);
                    $('input[name="price"]').val(data.price);
                    $('input[name="old_price"]').val(data.old_price);
                    $('select[name="service_type"]').val(data.service_type).change();
                    $('select[name="parent_cat_id_add"]').val(data.p_cat);
                    $('select[name="sub_cat_id_add"]').val(data.sub_cat);
                    $('select[name="service_for"]').val(data.service_for).change();
                    $('select[name="duration_minutes"]').val(data.duration_minutes).change();
                    $('select[name="duration_hours"]').val(data.duration_hours).change();
                    $('select[name="status"]').val(data.status).change();
                    $('.employees_select2').val(data.employees).change();
                    $('textarea[name="details"]').val(data.details);
                    $('.image-input').css('background-image', 'url(' + data.image + ')');
                    $("#kk_modal_new_product").modal('show');

                }
            });
        }

        //new product save
        $('#kk_modal_new_product_form').on('submit', function(e) {
            e.preventDefault();
            $('.with-errors').text('');
            var category_id = $('select[name="category_id"]').val();

            if (category_id === "" || category_id === null) {
                $('.category_id-error').text("Sub category is required");
                return false;
            }
            var parent_cat_id = $('select[name="parent_cat_id"]').val();

            if (parent_cat_id === "" || parent_cat_id === null) {
                $('.parent_cat_id-error').text("Category is required");
                return false;
            }

            $('.indicator-label').hide();
            $('.indicator-progress').show();
            $('#kk_modal_new_service_submit').attr('disabled', 'true');

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('partner/service/save') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success == false || data.success == "false") {
                        var arr = Object.keys(data.errors);
                        var arr_val = Object.values(data.errors);
                        for (var i = 0; i < arr.length; i++) {
                            $('.' + arr[i] + '-error').text(arr_val[i][0])
                        }
                    } else if (data.error || data.error == 'true') {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#kk_modal_new_product_form').find('.messages').html(alertBox).show();
                    } else {
                        // success
                        $('#kk_modal_new_product_form')[0].reset();
                        $("#kk_modal_new_product").modal('hide');

                        Swal.fire({
                            text: data.message,
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-dark"
                            }
                        }).then(function() {
                            location.reload(); // ✅ Page reload after success
                        });
                    }

                    $('.indicator-label').show();
                    $('.indicator-progress').hide();
                    $('#kk_modal_new_service_submit').removeAttr('disabled');
                }
            });

        });

        //delete
        function deleteProduct(id) {
            Swal.fire({
                text: "Are you sure you want delete this?",
                icon: "warning",
                showCancelButton: !0,
                buttonsStyling: !1,
                confirmButtonText: " {{ __('Confirm') }}",
                cancelButtonText: " {{ __('No, cancel!') }}",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then((function(o) {
                if (o.value) { //if agree
                    $.ajax({
                        type: "GET",
                        url: "{{ url('partner/service/delete') }}" + '/' + id,
                        data: {},
                        success: function(res) {
                            //console.log(res.success + res);
                            //alert(res.success);
                            if (res.success == false || res.success == "false") {

                                Swal.fire({
                                    //text: "Item has not been deleted due to active booking.",
                                    text: res.message,
                                    icon: "error",
                                    buttonsStyling: !1,
                                    confirmButtonText: "{{ __('Ok, verstanden!') }}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-dark"
                                    }
                                })
                            } else if (res.success) {
                                Swal.fire({
                                    text: res.message,
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "{{ __('Ok, verstanden!') }}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-dark"
                                    }
                                }).then((function() {
                                    //refresh datatable
                                    $('#dataTable').DataTable().ajax.reload();
                                }))
                            }
                        }
                    });

                } else { //if cancel
                    Swal.fire({
                        text: "Item has not been deleted",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "{{ __('Ok, verstanden!') }}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-dark"
                        }
                    })
                }

            }))
        }
    </script>

    <script>
        $('#certificateDivInput').on('click', function() {
            if ($('input[name="is_self_service_provider"]').prop('checked') == true) {
                $('#certificateDiv').show()
            } else {
                $('#certificateDiv').hide()
            }
        })
    </script>

    {{-- Gallary Script  --}}
    <script src="{{ asset('drag/jquery-ui.js') }}"></script>
    {{-- <script src="{{asset('drag/jquery.dataTables.js')}}"></script> --}}
    <script src="{{ asset('drag/dataTables.bootstrap5.js') }}"></script>
    {{-- <script src="{{asset('drag/data-table.js')}}"></script> --}}

    {{-- Gallary Script  --}}
    <script type="text/javascript">
        $("#sortable").sortable({
            update: function(event, ui) {
                var order = $(this).sortable('toArray');
                // console.log(order);
                /*$.blockUI({
                    css: {
                        border: 'none',
                        padding: '15px',
                        backgroundColor: '#000',
                        '-webkit-border-radius': '10px',
                        '-moz-border-radius': '10px',
                        opacity: .5,
                        color: '#fff'
                    }
                });*/
                $.ajax({
                    type: 'POST',
                    url: '{{ route('partner.updatePortfolioOrder') }}',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order: order
                    },
                    success: function(response, status) {
                        if (response.result === 'success') {
                            $.unblockUI();
                            successMsg(response.message);
                        } else if (response.result === 'error') {
                            $.unblockUI();
                            errorMsg(response.message);
                        }
                    },
                    error: function(data, status) {
                        if (data.status === 422) {
                            $.unblockUI();
                            errorMsg(data.responseJSON.message);
                        } else {
                            $.unblockUI();
                            errorMsg(data.responseJSON.message);
                        }
                    }
                });
            }
        });

        $("#sortable").disableSelection();

        // add new
        function addNew() {
            $('#kk_modal_new_category_form')[0].reset();
            $('input[name="portfolio_id"]').val('')
            $('.with-errors').text('')
            // $('.image-input').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
            // $('.image-input-wrapper').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
            $('#kk_modal_new_category_form')[0].reset();
            $('#kk_modal_new_category').modal('show')
        }
        //edit modal
        function edit(id) {
            $.ajax({
                type: "GET",
                url: "{{ url('partner/portfolio/get') }}" + '/' + id,
                dataType: 'json',
                success: function(data) {
                    $('input[name="portfolio_id"]').val(data.id)
                    $('input[name="name"]').val(data.name)
                    $('textarea[name="description"]').val(data.description)
                    $('input[name="image_order"]').val(data.image_order)
                    $('select[name="status"]').val(data.status).change()
                    $('#change_modal_image').css('background-image', 'url(' + data.image + ')')
                    $('#change_modal_image .image-input-wrapper').css('background-image', 'url(' + data.image +
                        ')')
                    $("#kk_modal_new_category").modal('show');
                }
            });
        }
        //new category save
        $('#kk_modal_new_category_form_gal').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_modal_new_service_submit').attr('disabled', 'true')
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('partner/portfolio/save') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success == false || data.success == "false") {
                        var arr = Object.keys(data.errors);
                        var arr_val = Object.values(data.errors);
                        for (var i = 0; i < arr.length; i++) {
                            $('.' + arr[i] + '-error').text(arr_val[i][0])
                        }
                    } else if (data.error || data.error == 'true') {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#kk_modal_new_category_form_gal').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_modal_new_category_form_gal')[0].reset();
                        $("#kk_modal_new_category").modal('hide');

                        Swal.fire({
                            text: data.message,
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-dark"
                            }
                        }).then((function() {
                            $('#kt_table_users_card').load(location.href +
                                ' #kt_table_users_card');
                            //refresh datatable
                            // $('#dataTable').DataTable().ajax.reload();
                        }))
                    }
                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_modal_new_service_submit').removeAttr('disabled')
                }
            });
        })

        //deletePortfolio
        function deletePortfolio(id) {
            Swal.fire({
                text: "{{ __('Sind Sie sicher, dass Sie dies löschen möchten?') }}",
                icon: "warning",
                showCancelButton: !0,
                buttonsStyling: !1,
                confirmButtonText: "{{ __('Confirm') }}",
                cancelButtonText: "{{ __('No, cancel') }}",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then((function(o) {
                if (o.value) { //if agree
                    $.ajax({
                        type: "GET",
                        url: "{{ url('partner/portfolio/delete') }}" + '/' + id,
                        data: {},
                        success: function(res) {
                            if (res.success) {
                                Swal.fire({
                                    text: res.message,
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "{{ __('Ok, got it') }}!",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-dark"
                                    }
                                }).then((function() {
                                    $('#kt_table_users_card').load(location.href +
                                        ' #kt_table_users_card');
                                    //refresh datatable
                                    // $('#dataTable').DataTable().ajax.reload();
                                }))
                            }
                        }
                    });

                } else { //if cancel
                    Swal.fire({
                        text: "{{ __('Item has not been deleted') }}",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "{{ __('Ok, got it') }}!",
                        customClass: {
                            confirmButton: "btn fw-bold btn-dark"
                        }
                    })
                }
            }))
        }
    </script>
    @php
        $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
        // dd( $api_key)
    @endphp

    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ $api_key }}&callback=initMap&v=weekly&libraries=places"
        async></script>
    {{-- https://maps.googleapis.com/maps/api/staticmap?YOUR_REQUEST_PARAMETERS&amp;KEY_OR_CLIENT=YOUR_KEY_OR_ID  --}}


    <script>
        let user_id = {{ auth()->check() ? auth()->user()->id : 'null' }};
        let per_page = 4;
        let p_cat = 'all';
        let sub_cat = 'all';
        let total_page = 1;
        let page = 0;

        getAjaxPosts();
        // Hide the image

        async function getAjaxPosts() {
            if (total_page > page) {
                $('.loading').show();
                try {
                    page++;
                    const response = await axios.get(
                        `/get-ajax/partner-services-profile?user_id=${user_id}&sub_cat=${sub_cat}&p_cat=${p_cat}&per_page=${per_page}&page=${page}`
                    );

                    if (response.data) {
                        const select2 = document.getElementById('parent_cat_id_add');
                        select2.innerHTML = '';
                        const option2 = document.createElement('option');
                        option2.id = 'add_category_option';
                        option2.text = `${p_cat || 'Bitte wählen'}`;
                        option2.value = `${p_cat || ''}`;
                        option2.selected = true;
                        select2.appendChild(option2);








                        $('.totalItem').text(response.data.total);
                        total_page = response.data.total_page;
                        $('.loading').hide();
                        $('.loadMoreText').toggle(total_page > page);

                        if (page === 1) {
                            if (response.data.html.trim() === "") {
                                $('#resultDiv').html('<p class="text-center">Keine Services gefunden</p>');
                            } else {
                                $('#resultDiv').html(response.data.html);
                            }
                        } else {
                            $('#resultDiv').append(response.data.html);
                        }

                        const select3 = document.getElementById('sub_cat_id_add');
                        select3.innerHTML = '';

                        // Always add a default option
                        const defaultOption = document.createElement('option');
                        defaultOption.id = 'add_subcategory_option';
                        defaultOption.text = sub_cat === 'all' ? 'Alle Unterkategorien' : (sub_cat || 'Bitte wählen');
                        defaultOption.value = sub_cat === 'all' ? '' : (sub_cat || '');
                        defaultOption.selected = true;
                        select3.appendChild(defaultOption);

                        if (sub_cat === 'all') {
                            // Loop through all_sub_Categories
                            response.data.all_sub_Categories.forEach(function(item) {
                                const option = document.createElement('option');
                                option.text = item.name;
                                option.value = item.name;
                                select3.appendChild(option);
                            });
                        }

                        if (sub_cat !== 'all') {
                            ['iconSubcatgeory6', ].forEach(function(id) {
                                const el = document.getElementById(id);
                                if (el) el.style.display = 'block';
                            });

                        }




                    }
                } catch (error) {
                    console.error(error.response?.data || error);
                }
            }
        }

        // Parent Category Click
        $('.service-parent-category').on('click', '.item', function() {
            $('.service-parent-category .item').removeClass('active');
            $(this).addClass('active');

            p_cat = $(this).data('id');
            sub_cat = 'all';
            page = 0;
            getAjaxPosts();

            if (p_cat !== 'all') {
                axios.get(`/category/get-subcategory/${p_cat}`)
                    .then(response => {
                        let html =
                            '<li class="item subcategory-item active border-end" data-sub-cat-name="all"><p class="m-0">@lang('All')</p></li>';
                        response.data.forEach(subCat => {
                            html += `<li class="item border-end subcategory-item" data-sub-cat-name="${subCat.name}" data-parent-super-category="${p_cat}">
                                        <p class="m-0">${subCat.name}</p>
                                     </li>`;
                        });
                        $('.service-sub-category').html(html);
                    })
                    .catch(console.error);
            } else {
                $('.service-sub-category').html('');
            }
        });
        $('#serviceAccordion').on('shown.bs.collapse', async function(e) {
            const collapseDiv = e.target;
            const subCat = collapseDiv.getAttribute('data-sub-cat-id');
            const targetDiv = collapseDiv.querySelector('.service-item');

            // Skip if already loaded
            if (targetDiv.dataset.loaded === "true") return;

            try {
                const response = await axios.get(
                    `/get-ajax/partner-services?user_id=${user_id}&sub_cat=${subCat}&p_cat=all&per_page=4&page=1`
                );

                if (response.data && response.data.html.trim() !== "") {
                    targetDiv.innerHTML = response.data.html;
                } else {
                    targetDiv.innerHTML = `<p class="text-center">Keine Services gefunden</p>`;
                }

                // Mark as loaded
                targetDiv.dataset.loaded = "true";
            } catch (err) {
                console.error(err);
                targetDiv.innerHTML = `<p class="text-danger text-center">Fehler beim Laden der Services</p>`;
            }
        });

        // Subcategory click
        $('.subcategory-item').on('click', function() {
            $('.subcategory-item').removeClass('active');
            $(this).addClass('active');

            sub_cat = $(this).data('sub-cat-name'); // This sends sub_cat name
            console.log(sub_cat);
            page = 0;
            getAjaxPosts();
        });

        // Subcategory filter from badges

        function filterSubcategories(superCategory) {



            document.querySelectorAll('.rounded-filter').forEach(el => el.classList.remove('active'));
            event.target.classList.add('active');

            // 🟢 Hide NEW subcategories (both desktop + mobile)
            document.querySelectorAll('#new-filter-section, #mobile-new-filter-section').forEach(el => {
                el.style.display = 'none';
            });

            // 🟡 Show OLD subcategories (both desktop + mobile)
            document.querySelectorAll('#old-filter-section, #mobile-old-filter-section').forEach(el => {
                el.style.display = 'block';
            });
            const parentCategories = @json($parent_categories);

            if (superCategory === '') {
                showAllSubcategories();
                showAllAccordionSubcategories();
                let elements = document.getElementsByClassName('subMainCatgeory2');
                for (let i = 0; i < elements.length; i++) {
                    elements[i].style.display = 'block';
                }



                ['iconSubcatgeory4', 'iconSubcatgeory6', ].forEach(function(id) {
                    const el = document.getElementById(id);
                    if (el) el.style.display = 'none';
                });

            } else {
                let elements = document.getElementsByClassName('subMainCatgeory2');
                for (let i = 0; i < elements.length; i++) {
                    elements[i].style.display = 'none';
                };
                const select1 = document.getElementById('superCategory');
                select1.innerHTML = '';
                const option1 = document.createElement('option');
                option1.id = 'superCategoryOption';
                option1.text = superCategory || 'Bitte wählen';
                option1.value = superCategory || '';
                option1.selected = true;
                select1.appendChild(option1);



                showSubcategories(superCategory);
                showAccordionSubcategories(superCategory);




                ['iconSubcatgeory4', 'iconSubcatgeory6', ].forEach(function(id) {
                    const el = document.getElementById(id);
                    if (el) el.style.display = 'block';
                });
            }




            p_cat = superCategory;
            sub_cat = 'all';
            page = 0;
            getAjaxPosts();
        }


        function filterNewSubcategories(categoryName, categoryId, clickedElement) {

            //  const select = document.getElementById('superCategory');
            //     select.innerHTML = '';
            //     const option = document.createElement('option');
            //     option.id = 'superCategoryOption';
            //     option.text = categoryName || 'Bitte wählen';
            //     option.value = categoryName || '';
            //     option.selected = true;
            //     select.appendChild(option);


            const img = document.querySelector('img[data-bs-target="#subCategoryModal"]');
            img.style.display = 'none'; // Hide the image

            p_cat = categoryName; // ✅ Use name instead of ID
            sub_cat = 'all';
            page = 0;
            document.querySelectorAll('.AllServices').forEach(el => el.classList.remove('active'));
            if (event) event.target.classList.add('active');
            // Toggle active class on badges
            document.querySelectorAll('.new-category-badge').forEach(el => el.classList.remove('active'));
            clickedElement.classList.add('active');

            // Hide old subcategories
            document.querySelectorAll('#old-filter-section, .rounded-filter-mobile').forEach(el => {
                el.style.display = 'none';
            });

            // Show new subcategories
            document.querySelectorAll('#new-filter-section, .rounded-filter-mobile').forEach(el => {
                el.style.display = 'block';
            });

            // Hide all new subcategories first
            document.querySelectorAll('.subcategory-group,.subMainCatgeory2,.mobile-subcategory-group').forEach(el => {
                el.style.display = 'none';
            });

            // Show only selected category's subcategories (filtered by category ID)
            document.querySelectorAll('[data-category-id="' + categoryId + '"]').forEach(el => {
                el.style.display = 'block';
            });

            getAjaxPosts();
        }

        // When a new subcategory is clicked
        document.addEventListener('click', function(e) {
            const button = e.target.closest('.new-subcategory-item');
            if (button) {
                document.querySelectorAll('.new-subcategory-item').forEach(el => el.classList.remove('active'));
                button.classList.add('active');

                sub_cat = button.dataset.subCatName;
                page = 0;

                getAjaxPosts();
            }
        });

        function filterMobileSubcategory(subCategory, event) {
            document.querySelectorAll('.rounded-filter').forEach(el => el.classList.remove('active'));
            if (event) {
                event.target.classList.add('active');
            }
            // Set the subcategory variable instead of the parent category.
            sub_cat = subCategory;
            page = 0;
            getAjaxPosts();
        }

        function showAccordionSubcategories(superCategory) {
            document.querySelectorAll('.accordion-collapse').forEach(item => {
                item.closest('.accordion-item').style.display = 'none';
            });

            document.querySelectorAll(`.accordion-collapse[data-parent-super-category="${superCategory}"]`).forEach(
                item => {
                    item.closest('.accordion-item').style.display = 'block';
                });
        }

        function showAllAccordionSubcategories() {
            document.querySelectorAll('.accordion-collapse').forEach(item => {
                item.closest('.accordion-item').style.display = 'block';
            });
        }

        function showSubcategories(superCategory) {
            document.querySelectorAll('.subcategory-item').forEach(item => {
                item.style.display = 'none';
            });

            document.querySelectorAll(`.subcategory-item[data-parent-super-category="${superCategory}"]`).forEach(item => {
                item.style.display = 'block';
            });
        }

        function showAllSubcategories() {
            document.querySelectorAll('.subcategory-item').forEach(item => {
                item.style.display = 'block';
            });
        }

        // Load More
        $(window).scroll(function() {
            if (total_page > page && $(window).scrollTop() + $(window).height() >= $(document).height() - 1080) {
                getAjaxPosts();
            }
        });

        $('.loadMoreText').click(function() {
            $(this).hide();
            getAjaxPosts();
        });
    </script>

    <script>
        let map;
        var input_lat = $('input[name="latitude"]').val()
        var input_lng = $('input[name="longitude"]').val()
        var myLatlng = {
            lat: parseFloat(input_lat),
            lng: parseFloat(input_lng)
        }

        function initMap() {

            map = new google.maps.Map(document.getElementById("kk_address_map"), {
                center: myLatlng,
                zoom: 16,

            });

            const icon = {
                url: 'https://www.downloadclipart.net/large/gps-transparent-images-png.png',
                size: new google.maps.Size(71, 71),
                origin: new google.maps.Point(0, 0),
                anchor: new google.maps.Point(17, 34),
                scaledSize: new google.maps.Size(25, 25),
            };


            var marker = new google.maps.Marker({
                position: myLatlng,
                map: map,
                icon: icon
            });


            // Create the initial InfoWindow.
            let infoWindow = new google.maps.InfoWindow();
            // Configure the click listener.
            map.addListener("click", (mapsMouseEvent) => {
                console.log(mapsMouseEvent)

                // var config = {
                //     method: 'get',
                //     url: 'https://maps.googleapis.com/maps/api/place/details/json?place_id=ChIJr3B_DbmAVDcRVlMTKnKb3SU&key=AIzaSyAnCBabQvD0I74Kqtq6iKedPp_FiidK2dA',
                //     headers: {}
                // };

                // axios(config)
                //     .then(function(response) {
                //         console.log(JSON.stringify(response.data));
                //     })
                //     .catch(function(error) {
                //         console.log(error);
                //     });

                //our action
                $('input[name="longitude"]').val(mapsMouseEvent.latLng.toJSON().lng)
                $('input[name="latitude"]').val(mapsMouseEvent.latLng.toJSON().lat)
                // $('input[name="address"]').val(place.formatted_address)
                $('#kt_account_profile_details_submit').removeAttr('disabled')
                // Close the current InfoWindow.
                infoWindow.close();
                // Create a new InfoWindow.
                infoWindow = new google.maps.InfoWindow({
                    position: mapsMouseEvent.latLng,
                });
                infoWindow.setContent(

                    JSON.stringify(mapsMouseEvent.latLng.toJSON(), null, 2)
                );
            });
            initAutocomplete()
        }
    </script>

    <script>
        // This example adds a search box to a map, using the Google Place Autocomplete
        // feature. People can enter geographical searches. The search box will return a
        // pick list containing a mix of places and predicted search terms.
        // This example requires the Places library. Include the libraries=places
        // parameter when you first load the API. For example:

        function initAutocomplete() {

            // Create the search box and link it to the UI element.
            const input = document.getElementById("addressSearch");
            const searchBox = new google.maps.places.SearchBox(input);

            //   map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);
            // Bias the SearchBox results towards current map's viewport.
            map.addListener("bounds_changed", () => {
                searchBox.setBounds(map.getBounds());
            });

            let markers = [];

            // Listen for the event fired when the user selects a prediction and retrieve
            // more details for that place.
            searchBox.addListener("places_changed", () => {
                const places = searchBox.getPlaces();

                if (places.length == 0) {
                    return;
                }

                // Clear out the old markers.
                markers.forEach((marker) => {
                    marker.setMap(null);
                });
                markers = [];

                // For each place, get the icon, name and location.
                const bounds = new google.maps.LatLngBounds();

                places.forEach((place) => {
                    if (!place.geometry || !place.geometry.location) {
                        console.log("Returned place contains no geometry");
                        return;
                    }

                    // getLocationDetails(place.place_id)

                    //our action
                    for (var i = 0; i < place.address_components.length; i++) {

                        if (place.address_components[i].types[0] == "postal_code") {
                            $('input[name="zip"]').val(place.address_components[i].long_name)
                        }
                        if (place.address_components[i].types[0] == 'locality') {
                            $('input[name="city"]').val(place.address_components[i].long_name)
                        }
                        if (place.address_components[i].types[0] == 'administrative_area_level_1') {
                            $('input[name="state"]').val(place.address_components[i].long_name)
                        }
                        if (place.address_components[i].types[0] == 'country') {
                            $('input[name="country"]').val(place.address_components[i].long_name)
                        }
                    }

                    $('input[name="longitude"]').val(place.geometry.location.lng())
                    $('input[name="latitude"]').val(place.geometry.location.lat())
                    $('input[name="address"]').val(place.formatted_address)
                    $('#kt_account_profile_details_submit').removeAttr('disabled')

                    const icon = {
                        url: 'https://cdn0.iconfinder.com/data/icons/maps-and-navigation-3-1/52/113-512.png',
                        size: new google.maps.Size(71, 71),
                        origin: new google.maps.Point(0, 0),
                        anchor: new google.maps.Point(17, 34),
                        scaledSize: new google.maps.Size(25, 25),
                    };

                    // Create a marker for each place.
                    markers.push(
                        new google.maps.Marker({
                            map,
                            icon,
                            title: place.name,
                            position: place.geometry.location,
                        })
                    );

                    if (place.geometry.viewport) {
                        // Only geocodes have viewport.
                        bounds.union(place.geometry.viewport);
                    } else {
                        bounds.extend(place.geometry.location);
                    }
                });
                map.fitBounds(bounds);
            });
        }


        //get current location
        function currentLocation() {
            infoWindow = new google.maps.InfoWindow();

            const locationButton = document.createElement("button");

            locationButton.textContent = "Pan to Current Location";
            locationButton.classList.add("custom-map-control-button");
            map.controls[google.maps.ControlPosition.TOP_CENTER].push(locationButton);
            locationButton.addEventListener("click", () => {
                // Try HTML5 geolocation.
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const pos = {
                                lat: position.coords.latitude,
                                lng: position.coords.longitude,
                            };

                            infoWindow.setPosition(pos);
                            infoWindow.setContent("Location found.");
                            infoWindow.open(map);
                            map.setCenter(pos);
                        },
                        () => {
                            handleLocationError(true, infoWindow, map.getCenter());
                        }
                    );
                } else {
                    // Browser doesn't support Geolocation
                    handleLocationError(false, infoWindow, map.getCenter());
                }
            });
        }


        function handleLocationError(browserHasGeolocation, infoWindow, pos) {
            infoWindow.setPosition(pos);
            infoWindow.setContent(
                browserHasGeolocation ?
                "Error: The Geolocation service failed." :
                "Error: Your browser doesn't support geolocation."
            );
            infoWindow.open(map);
        }
    </script>

    <script>
        $('#kt_account_deactivate_account_submit').on('click', function(e) {
            e.preventDefault()
            Swal.fire({
                text: "{{ __('Sind Sie sicher, dass Sie Ihr Konto deaktivieren möchten?') }}",
                icon: "warning",
                showCancelButton: !0,
                buttonsStyling: !1,
                confirmButtonText: "{{ __('Confirm') }}",
                cancelButtonText: "{{ __('No, cancel') }}",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then((function(o) {
                if (o.value) { //if agree
                    $('#kt_account_deactivate_form').submit();
                } else { //if cancel
                    Swal.fire({
                        text: " {{ __('Ihr Konto wird nicht deaktiviert.') }}",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: " {{ __('Ok, verstanden!') }}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-dark"
                        }
                    })
                }

            }))
        })
    </script>
    <script>
        $('#kt_account_delete_account_submit').on('click', function(e) {
            e.preventDefault()
            Swal.fire({
                title: "{{ __('Sind Sie sicher, dass Sie Ihr Konto endgültig löschen möchten?') }}",
                text: "{{ __('Sobald Sie Ihr Konto löschen, werden Sie nach 3 Tagen automatisch aus unserem System entfernt und wir speichern Ihre Daten 3 Tage lang. Danach werden alle Ihre Daten automatisch aus unserem System entfernt.') }}",
                icon: "warning",
                showCancelButton: !0,
                buttonsStyling: !1,
                confirmButtonText: "{{ __('Confirm') }}",
                cancelButtonText: "{{ __('No, cancel') }}",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then((function(o) {
                if (o.value) { //if agree
                    $('#kt_account_delete_form').submit();
                } else { //if cancel
                    Swal.fire({
                        text: " {{ __('Ihre Anfrage zur Kontolöschung wird abgebrochen.') }}",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: " {{ __('Ok, verstanden!') }}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-dark"
                        }
                    })
                }

            }))
        })
    </script>


    <script>
        var GermanyoffDays = [{
                "date": "2024-01-01",
                "localName": "Neujahr",
                "name": "New Year's Day",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-01-06",
                "localName": "Heilige Drei Könige",
                "name": "Epiphany",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-BW", "DE-BY", "DE-ST"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-03-08",
                "localName": "Internationaler Frauentag",
                "name": "International Women's Day",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-BE", "DE-MV"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-03-29",
                "localName": "Karfreitag",
                "name": "Good Friday",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-03-31",
                "localName": "Ostersonntag",
                "name": "Easter Sunday",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-BB"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-04-01",
                "localName": "Ostermontag",
                "name": "Easter Monday",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-05-01",
                "localName": "Tag der Arbeit",
                "name": "Labour Day",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-05-09",
                "localName": "Christi Himmelfahrt",
                "name": "Ascension Day",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-05-19",
                "localName": "Pfingstsonntag",
                "name": "Pentecost",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-BB", "DE-HE"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-05-20",
                "localName": "Pfingstmontag",
                "name": "Whit Monday",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-05-30",
                "localName": "Fronleichnam",
                "name": "Corpus Christi",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-BW", "DE-BY", "DE-HE", "DE-NW", "DE-RP", "DE-SL"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-08-15",
                "localName": "Mariä Himmelfahrt",
                "name": "Assumption Day",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-SL"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-09-20",
                "localName": "Weltkindertag",
                "name": "World Children's Day",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-TH"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-10-03",
                "localName": "Tag der Deutschen Einheit",
                "name": "German Unity Day",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-10-31",
                "localName": "Reformationstag",
                "name": "Reformation Day",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-BB", "DE-MV", "DE-SN", "DE-ST", "DE-TH", "DE-HB", "DE-HH", "DE-NI", "DE-SH"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-11-01",
                "localName": "Allerheiligen",
                "name": "All Saints' Day",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-BW", "DE-BY", "DE-NW", "DE-RP", "DE-SL"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-11-20",
                "localName": "Buß- und Bettag",
                "name": "Repentance and Prayer Day",
                "countryCode": "DE",
                "fixed": false,
                "global": false,
                "counties": ["DE-SN"],
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-12-25",
                "localName": "Erster Weihnachtstag",
                "name": "Christmas Day",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            },
            {
                "date": "2024-12-26",
                "localName": "Zweiter Weihnachtstag",
                "name": "St. Stephen's Day",
                "countryCode": "DE",
                "fixed": false,
                "global": true,
                "counties": null,
                "launchYear": null,
                "type": "0"
            }
        ];

        // JavaScript for handling holiday blocking
        document.addEventListener('DOMContentLoaded', function() {
            // Get the radio buttons
            const isBlockedHolidayYes = document.getElementById('isBlockedHoliday_yes');
            const isBlockedHolidayNo = document.getElementById('isBlockedHoliday_no');

            // Add event listeners
            isBlockedHolidayYes.addEventListener('change', function() {
                if (this.checked) {
                    // Call function to block holidays in the calendar
                    blockHolidays();
                }
            });

            isBlockedHolidayNo.addEventListener('change', function() {
                if (this.checked) {
                    // Call function to unblock holidays in the calendar (optional)
                    unblockHolidays();
                }
            });

            function blockHolidays() {
                GermanyoffDays.forEach(function(holiday) {
                    markDayAsClosed(holiday.date);
                });
            }

            function unblockHolidays() {
                GermanyoffDays.forEach(function(holiday) {
                    unmarkDayAsClosed(holiday.date);
                });
            }

            function markDayAsClosed(date) {
                // Add a holiday event to the calendar
                $('#calendar').fullCalendar('renderEvent', {
                    title: 'Holiday',
                    start: date,
                    allDay: true,
                    color: '#ff0000' // Red color to indicate it's blocked
                }, true);
            }

            function unmarkDayAsClosed(date) {
                // Remove the holiday event from the calendar
                $('#calendar').fullCalendar('removeEvents', function(event) {
                    return event.start.format() === date;
                });
            }

        });
    </script>
    {{-- image upload by ajax and cropper js end  --}}
@endpush
