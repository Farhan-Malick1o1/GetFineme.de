@extends('user.layout')
@section('title', __('Settings'))
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.css"
        integrity="sha512-5ZQRy5L3cl4XTtZvjaJRucHRPKaKebtkvCWR/gbYdKH67km1e18C1huhdAc0wSnyMwZLiO7nEa534naJrH6R/Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <meta charset="UTF-8">
    
    <style>
        #imageCropper {
            max-width: 100%;
            /* This rule is very important, please do not ignore this! */
        }
        .fa-crown:before {
            color: #ca9e3f;
        }

    </style>

    @php

        $image = "";
        $image_path = asset("assets/logo/1673363216-21959-1.png");
        if (isset(Auth::user()->avatar) && Auth::user()->avatar !== null) {
            $path = Auth::user()->avatar;
            $photo_path = base_path() . '/public/' . $path;
            //remove domain because of api added domain with path
            $photo_path = str_replace(url('/'), '', $photo_path);
            if (file_exists($photo_path)) {
                $image_path = asset($path);
            }
        }
        else if (isset(Auth::user()->partner_info->cover_photo) && Auth::user()->partner_info->cover_photo !== null) {

            $path = Auth::user()->partner_info->cover_photo;

            $photo_path = base_path() . '/public/' . $path;
            //remove domain because of api added domain with path
            $photo_path = str_replace(url('/'), '', $photo_path);

            if (file_exists($photo_path)) {
                $image_path = asset($path);
            }
        }
        else{
            $path   =  \App\Models\Setting::getOption('default_avatar');
            $photo_path = base_path() . '/public/' . $path;
            //remove domain because of api added domain with path
            $photo_path = str_replace(url('/'), '', $photo_path);
            if (file_exists($photo_path)) {
                $image_path = asset($path);
            }

            $image = "Default logo";
        }


    @endphp



    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Account Settings')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-300 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Account Settings')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Container-->
        </div>

        {{-- //start main section --}}
        <div id="kt_content_container" class="container-xxl">

            {{-- include alert --}}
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






            @if ( Auth::user()->role_name==null || Auth::user()->partner_info==null )

                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>

                        @if (Auth::user()->role_name==null)
                        <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Geben Sie Ihren vollständigen Namen ein</font></font></li>
                        @endif

                        @if (Auth::user()->mobile==null)
                        <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Das mobile Feld ist erforderlich.</font></font></li>
                        @endif
                        @if (Auth::user()->partner_info==null)
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Geben Sie den Namen Ihres Mobilfunkanbieters ein</font></font></li>
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Definiere deine Kategorie</font></font></li>
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Geben Sie die Firmenregistrierungsnummer ein</font></font></li>
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Geben Sie Ihre gesetzlichen Vertreter ein</font></font></li>
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Erforderliche Berufserfahrung in Jahren</font></font></li>
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Beschreibung fehlt</font></font></li>
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Das Adress Feld ist erforderlich.</font></font></li>
                        @endif


                        {{-- @if (Auth::user()->address==null) --}}
                        {{-- <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Land ist erforderlich</font></font></li> --}}
                        {{-- <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Stadt ist erforderlich</font></font></li> --}}
                        {{-- <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Postleitzahl ist erforderlich</font></font></li> --}}
                        {{-- <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Straße nicht angeben</font></font></li> --}}
                        {{-- <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Bitte die Hausnummer eingeben</font></font></li> --}}
                        {{-- @endif --}}
                      </ul>
                </div>

            @else

                 @if (Auth::user()->role_name==null || Auth::user()->mobile==null &&(
                  Auth::user()->partner_info!=null)
                        )
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>
                        @if ( Auth::user()->role_name==null ||  Auth::user()->mobile==null)
                            @if (Auth::user()->role_name==null)
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Geben Sie Ihren vollständigen Namen ein</font></font></li>
                            @endif

                            @if (Auth::user()->mobile==null)
                            <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Das mobile Feld ist erforderlich.</font></font></li>
                            @endif

                        @endif
                        {{-- comment by waseem to hide the city and country street and house filed  --}}

                        {{-- @if(Auth::user()->address!=null)
                                @if (Auth::user()->address->country==null)
                                <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Land ist erforderlich</font></font></li>
                                @endif
                                @if (Auth::user()->address->city==null)
                                <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Stadt ist erforderlich</font></font></li>
                                @endif
                                @if ( Auth::user()->address->zip==null)
                                <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Postleitzahl ist erforderlich</font></font></li>
                                @endif
                                @if ( Auth::user()->address->street==null)
                                <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Straße nicht angeben</font></font></li>
                                @endif
                                @if ( Auth::user()->address->housenumber==null)
                                <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Bitte die Hausnummer eingeben</font></font></li>
                                @endif
                            @endif --}}

                            @if (Auth::user()->partner_info !=null)
                                @if (Auth::user()->partner_info->shop_name==null)
                                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Geben Sie den Namen Ihres Mobilfunkanbieters ein</font></font></li>
                                @endif
                                @if (Auth::user()->partner_info->experience==null)
                                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Erforderliche Berufserfahrung in Jahren</font></font></li>
                                @endif
                                @if (Auth::user()->partner_info->company_register_no==null)
                                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Geben Sie die Firmenregistrierungsnummer ein</font></font></li>
                                @endif
                                @if (Auth::user()->partner_info->legal_representative==null)
                                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Geben Sie Ihre gesetzlichen Vertreter ein</font></font></li>
                                @endif
                                @if (Auth::user()->partner_info->description ==null)
                                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Beschreibung fehlt</font></font></li>
                                @endif
                                @if (Auth::user()->partner_info->address ==null)
                                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Das Adress Feld ist erforderlich. </font></font></li>
                                @endif

                            @endif


                    </ul>
                </div>
                @endif
            @endif

            <!--begin::Navbar-->
            <div class="card mb-5 mb-xl-10">
                <div class="card-body pt-9 pb-0">
                    <!--begin::Details-->
                    <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                        <!--begin: Pic-->
                        <div class="me-7 mb-4">
                            <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                @if($image_path)
                                    <img class="img-fluid w-100" style="object-fit: cover;" src="{{ $image_path }}" alt="">
                                @else
                                    @if(App\Models\Setting::getOption('default_avatar'))
                                        <img class="img-fluid w-100"  style="object-fit: cover;" src="{{ asset(App\Models\Setting::getOption('default_avatar')) }}" alt="">
                                    @else
                                        <img src="{{ asset('uploads/male-user-shadow.png')}}" class="avatar_preview_src" alt="image" style="object-fit: cover;">
                                    @endif
                                @endif


                                <div
                                    class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-white h-20px w-20px">
                                </div>
                            </div>
                        </div>
                        <!--end::Pic-->
                        <!--begin::Info-->
                        <div class="flex-grow-1">
                            <!--begin::Title-->
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <!--begin::User-->
                                <div class="d-flex flex-column">
                                    <!--begin::Name-->
                                    <div class="d-flex align-items-center mb-2">
                                        <a href="#"
                                            class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1">{{ Auth::user()->name }}</a>
                                        <a href="#">
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen026.svg-->
                                            @if(isset(Auth::user()->planSubscription->plan->plan_type) && Auth::user()->planSubscription->plan->plan_type == "gold")
                                                <i class="fas fa-crown fa-fw fa-2x fa-beat-fade" style="--fa-animation-duration:2s;"></i>
                                            @elseif(isset(Auth::user()->planSubscription->plan->plan_type) && Auth::user()->planSubscription->plan->plan_type == "silver")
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
                                                <span class="svg-icon svg-icon-1 svg-icon-">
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
                                            @endif
                                            <!--end::Svg Icon-->
                                        </a>
                                        @if (Auth::user()->is_verified_partner)
                                            <a href="javascript:;"
                                                class="btn btn-sm btn-success disable fw-bolder ms-2 fs-8 py-1 px-3">@lang('Verified Partner')</a>
                                        @else
                                            <a href="javascript:;"
                                                class="btn btn-sm btn-danger disable fw-bolder ms-2 fs-8 py-1 px-3">@lang('Unverified Partner')</a>
                                        @endif
                                    </div>
                                    <!--end::Name-->
                                    <!--begin::Info-->
                                    <div class="d-flex flex-wrap fw-bold fs-6 mb-4 pe-2">
                                        <a href="#"
                                            class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                            <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                            <span class="svg-icon svg-icon-4 me-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3"
                                                        d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12ZM12 7C10.3 7 9 8.3 9 10C9 11.7 10.3 13 12 13C13.7 13 15 11.7 15 10C15 8.3 13.7 7 12 7Z"
                                                        fill="black"></path>
                                                    <path
                                                        d="M12 22C14.6 22 17 21 18.7 19.4C17.9 16.9 15.2 15 12 15C8.8 15 6.09999 16.9 5.29999 19.4C6.99999 21 9.4 22 12 22Z"
                                                        fill="black"></path>
                                                </svg>
                                            </span>
                                            <!--end::Svg Icon-->{{ strtoupper(Auth::user()->role_name) }}
                                        </a>

                                        <a href="#"
                                            class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen018.svg-->
                                            <span class="svg-icon svg-icon-4 me-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3"
                                                        d="M18.0624 15.3453L13.1624 20.7453C12.5624 21.4453 11.5624 21.4453 10.9624 20.7453L6.06242 15.3453C4.56242 13.6453 3.76242 11.4453 4.06242 8.94534C4.56242 5.34534 7.46242 2.44534 11.0624 2.04534C15.8624 1.54534 19.9624 5.24534 19.9624 9.94534C20.0624 12.0453 19.2624 13.9453 18.0624 15.3453Z"
                                                        fill="black"></path>
                                                    <path
                                                        d="M12.0624 13.0453C13.7193 13.0453 15.0624 11.7022 15.0624 10.0453C15.0624 8.38849 13.7193 7.04535 12.0624 7.04535C10.4056 7.04535 9.06241 8.38849 9.06241 10.0453C9.06241 11.7022 10.4056 13.0453 12.0624 13.0453Z"
                                                        fill="black"></path>
                                                </svg>
                                            </span>

                                            <!--end::Svg Icon-->{{ Auth::user()->partner_info->shop_name }}
                                        </a>
                                        <a href="#"
                                            class="d-flex align-items-center text-gray-400 text-hover-primary mb-2">
                                            <!--begin::Svg Icon | path: icons/duotune/communication/com011.svg-->
                                            <span class="svg-icon svg-icon-4 me-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3"
                                                        d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z"
                                                        fill="black"></path>
                                                    <path
                                                        d="M21 5H2.99999C2.69999 5 2.49999 5.10005 2.29999 5.30005L11.2 13.3C11.7 13.7 12.4 13.7 12.8 13.3L21.7 5.30005C21.5 5.10005 21.3 5 21 5Z"
                                                        fill="black"></path>
                                                </svg>
                                            </span>
                                            <!--end::Svg Icon-->{{ Auth::user()->email }}
                                        </a>
                                    </div>
                                    <!--end::Info-->
                                </div>
                                <!--end::User-->
                                <!--begin::Actions-->
                                <div class="d-flex my-4">
                                    <a href="{{ url('/salon/' . Auth::user()->partner_info->slug) }}"
                                        class="btn btn-sm btn-primary me-2">@lang('View Shop')</a>

                                </div>
                                <!--end::Actions-->
                            </div>
                            <!--end::Title-->
                            <!--begin::Stats-->
                            <div class="d-flex flex-wrap flex-stack">
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-column flex-grow-1 pe-8">
                                    <!--begin::Stats-->
                                    <div class="d-flex flex-wrap">
                                        <!--begin::Stat-->
                                        <div
                                            class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-4 mb-3">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr066.svg-->
                                                <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="13" y="6"
                                                            width="13" height="2" rx="1"
                                                            transform="rotate(90 13 6)" fill="black"></rect>
                                                        <path
                                                            d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z"
                                                            fill="black"></path>
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <div class="fs-2 fw-bolder counted" data-kt-countup="true"
                                                    data-kt-countup-value="4500"
                                                    data-kt-countup-prefix="{{ App\Models\Setting::getOption('currency') }}">
                                                    {{ App\Models\Setting::getOption('currency') }}{{ Auth::user()->partner_info->total_earnings }}
                                                </div>
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-6 text-gray-400">@lang('Revenue')</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->


                                        <!--begin::Stat-->
                                        <div
                                            class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-4 mb-3">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr065.svg-->
                                                <span class="svg-icon svg-icon-3 svg-icon-danger me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="11" y="18"
                                                            width="13" height="2" rx="1"
                                                            transform="rotate(-90 11 18)" fill="black"></rect>
                                                        <path
                                                            d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z"
                                                            fill="black"></path>
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <div class="fs-2 fw-bolder counted" data-kt-countup="true"
                                                    data-kt-countup-value="75">
                                                    {{ Auth::user()->partner_info->total_orders }}</div>
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-6 text-gray-400">@lang('Bookings')</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->
                                    </div>
                                    <!--end::Stats-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Stats-->
                        </div>
                        <!--end::Info-->
                    </div>
                    <!--end::Details-->
                </div>
            </div>
            <!--end::Navbar-->
            <!--begin::Basic info-->
            <div class="card mb-5 mb-xl-10">
                <!--begin::Card header-->
                <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                    data-bs-target="#kt_account_profile_details" aria-expanded="true"
                    aria-controls="kt_account_profile_details">
                    <!--begin::Card title-->
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0">@lang('Partner Profile Details')</h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_profile_details" class="collapse show">
                    <!--begin::Form-->
                    <form method="post" action="{{ url('partner/settings/update') }}"
                        class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate"
                        enctype="multipart/form-data">
                        <!--begin::Card body-->
                        @csrf
                        <div class="card-body border-top p-9">

                            <!--begin::Input group cover photo -->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">@lang('Cover Photo')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Image input-->
                                    <div class="image-input image-input-outline " data-kt-image-input="true">
                                        <!--begin::Preview existing avatar-->
                                        <div class="image-input-wrapper cover_photo_preview w-200px h-125px"
                                            style="background-image: url({{ asset(Auth::user()->partner_info->cover_photo) }})">
                                        </div>
                                        <!--end::Preview existing avatar-->
                                        <!--begin::Label-->
                                        <label
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="change" data-bs-toggle="tooltip" title=""
                                            data-bs-original-title="@lang('Change cover photo')">
                                            <i class="fa fa-pencil-alt fs-7"></i>
                                            <!--begin::Inputs-->
                                            <input type="file" name="cover_photo" class="fileUpload"
                                                accept=".png, .jpg, .jpeg">
                                            <input type="hidden" name="cover_remove">
                                            <!--end::Inputs-->
                                        </label>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Image input-->
                                    <!--begin::Hint-->
                                    <div class="form-text">@lang('Allowed file types'): png, jpg, jpeg @lang('and recommendation image size is 160*200 px')</div>
                                    <!--end::Hint-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group cover photo end -->


                            {{-- <!--begin::Input group profile image -->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">@lang('Profile Picture')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Image input-->
                                    <div class="image-input image-input-outline" data-kt-image-input="true">
                                        <!--begin::Preview existing avatar-->
                                        <div class="image-input-wrapper avatar_preview w-125px h-125px"
                                            style="background-image: url({{ asset(Auth::user()) }})"></div>
                                        <!--end::Preview existing avatar-->
                                        <!--begin::Label-->
                                        <label
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="change" data-bs-toggle="tooltip" title=""
                                            data-bs-original-title="@lang('Change profile picture')">
                                            <i class="fa fa-pencil-alt fs-7"></i>
                                            <!--begin::Inputs-->
                                            <input type="file" name="avatar" class="fileUpload"
                                                accept=".png, .jpg, .jpeg">
                                            <input type="hidden" name="avatar_remove">
                                            <!--end::Inputs-->
                                        </label>
                                    </div>
                                    <!--end::Image input-->
                                    <!--begin::Hint-->
                                    <div class="form-text">@lang('Allowed file types'): png, jpg, jpeg and @lang('and recommendation image size is 160*160 px').</div>
                                    <!--end::Hint-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group profile image --> --}}

                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Full Name')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Row-->
                                    <div class="row">
                                        <!--begin::Col-->
                                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                            <input type="text" name="name"
                                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                placeholder="@lang('Full Name')" value="{{ Auth::user()->name }}">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                        <!--end::Col-->
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Shop name')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <input type="text" name="shop_name"
                                        class="form-control form-control-lg form-control-solid"
                                        placeholder="@lang('Shop name')"
                                        value="{{ Auth::user()->partner_info->shop_name }}">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Category')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <select class="form-select form-select-solid" data-control="select2"
                                        data-hide-search="true" data-placeholder="@lang('Select a category')" name="category_id">
                                        <option value="">@lang('Select a category')...</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ $category->id == Auth::user()->partner_info->category_id ? 'selected' : '' }}>
                                                {{ __($category->name) }}</option>
                                        @endforeach
                                    </select>
                                    <div class="help-block with-errors category_id-error"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->


                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="required">@lang('Contact Phone')</span>
                                    <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                        title="" data-bs-original-title="@lang('Phone number must be active')"
                                        aria-label="@lang('Phone number must be active')"></i>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    
                                    <input type="tel" id="mobile" name="mobile" class="form-control form-control-lg form-control-solid" placeholder="@lang('Phone Number')" value="{{ Auth::user()->mobile }}">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="">@lang('Website')</span>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <input type="text" name="website"
                                        class="form-control form-control-lg form-control-solid"
                                        placeholder="@lang('Website')"
                                        value="{{ isset(Auth::user()->partner_info->website) ? Auth::user()->partner_info->website : '' }}">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="form-check-label">@lang('Allow Google Ratings')</span>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container" style="padding-top:10px">
                                    <input type="checkbox" id="google_ratings" name="allow_google_ratings" class="form-check-input"
                                        {{ Auth::user()->allow_google_ratings ? 'checked' : '' }}>
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            @if(Auth::user()->planSubscription != null)
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="">@lang('Facebook')</span>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <input type="text" name="facebook"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="@lang('Facebook')"
                                           value="{{ isset(Auth::user()->partner_info->facebook) ? Auth::user()->partner_info->facebook : '' }}">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="">@lang('Instagram')</span>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <input type="text" name="instagram"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="@lang('Instagram')"
                                           value="{{ isset(Auth::user()->partner_info->instagram) ? Auth::user()->partner_info->instagram : '' }}">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="">@lang('TikTok')</span>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <input type="text" name="tiktok"
                                           class="form-control form-control-lg form-control-solid"
                                           placeholder="@lang('TikTok')"
                                           value="{{ isset(Auth::user()->partner_info->tiktok) ? Auth::user()->partner_info->tiktok : '' }}">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            @endif
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label required-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="">@lang('About')</span>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <textarea name="description" class="form-control form-control-lg form-control-solid"
                                        placeholder="@lang('About')">{{ Auth::user()->partner_info->description }}</textarea>
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            {{--
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Auto booking accept')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <select class="form-select form-select-solid" data-control="select2"
                                        data-hide-search="true" data-placeholder="@lang('Select an option')" name="enable_auto_accept">
                                        <option value="1" {{ Auth::user()->partner_info->enable_auto_accept ? 'selected' : '' }}>@lang('Enable')</option>
                                        <option value="0" {{ Auth::user()->partner_info->enable_auto_accept ? '' : 'selected' }}>@lang('Disable')</option>
                                    </select>
                                    <div class="help-block with-errors category_id-error"></div>
                                </div>
                                <!--end::Col-->
                            </div>--}}
                        <!--end::Input group-->

                            {{-- //address section start --}}
                            <!--begin::Row-->
                            <div class="row mb-3">
                                {{-- <div class="col-12 mb-2">
                                    <h6>Business Details</h6>
                                </div> --}}
                                <!--begin::Col-->
                                {{-- <div class="col-md-6 pe-lg-10">
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column mb-5 fv-row">
                                        <!--begin::Label-->
                                        <label class="fs-5 fw-bold mb-2 required">@lang('Company Register')</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control form-control-solid" placeholder="@lang('Company Register')"
                                            name="company_register"
                                            value="{{ isset(Auth::user()->partner_info->company_register) ? Auth::user()->partner_info->company_register : '' }}" />
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                </div> --}}
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 pe-lg-10">
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column mb-5 fv-row">
                                        <!--begin::Label  required -->
                                        <label class="fs-5 fw-bold mb-2 ">@lang('Company Register No')</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control form-control-solid" placeholder="@lang('Company Register No')"
                                            name="company_register_no"
                                            value="{{ isset(Auth::user()->partner_info->company_register_no) ? Auth::user()->partner_info->company_register_no : '' }}" />
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 pe-lg-10">
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column mb-5 fv-row">
                                        <!--begin::Label  required -->
                                        <label class="fs-5 fw-bold mb-2 ">@lang('Legal Representative')</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control form-control-solid" placeholder="@lang('Legal Representative')"
                                            name="legal_representative"
                                            value="{{ isset(Auth::user()->partner_info->legal_representative) ? Auth::user()->partner_info->legal_representative : '' }}" />
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                {{-- <div class="col-md-6 pe-lg-10">
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column mb-5 fv-row">
                                        <!--begin::Label-->
                                        <label class="fs-5 fw-bold mb-2 required">@lang('Rechtsform')</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control form-control-solid" placeholder="@lang('Rechtsform')" name="vat_no"
                                            readonly
                                            value="{{ isset(Auth::user()->partner_info->vat_no) ? Auth::user()->partner_info->vat_no : '' }}" />
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                </div> --}}
                                <!--end::Col-->


                                <!--begin::Col-->
                                {{--
                                <div class="col-md-6 pe-lg-10">
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column mb-5 fv-row">
                                        <!--begin::Label-->
                                        <label class="fs-5 fw-bold mb-2 required">@lang('Minimum Booking Price') (
                                            {{ getOption('currency') }} )</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control form-control-solid" placeholder="@lang('Minimum Booking Price')"
                                            name="minimum_booking_price"
                                            value="{{ isset(Auth::user()->partner_info->minimum_booking_price) ? Auth::user()->partner_info->minimum_booking_price : 5 }}" />
                                        <!--end::Input-->
                                    </div>
                                </div> --}}
                                <!--end::Col-->

                                <!--begin::Col-->
                                <div class="col-md-6 pe-lg-10">
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column mb-5 fv-row">
                                        <!--begin::Label  required -->
                                        <label class="fs-5 fw-bold mb-2 ">@lang('Years of experience')</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="number" class="form-control form-control-solid" placeholder="@lang('Years of experience')"
                                            name="experience"  value="{{ isset(Auth::user()->partner_info->experience) ? Auth::user()->partner_info->experience : 5 }}" />
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Col-->

                            </div>
                            <!--end::Row-->

                            <hr>
                            {{-- //address section start --}}
                            <!--begin::Row-->
                            <div class="row mb-3">


                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    {{-- <label class="col-12 col-form-label required fw-bold fs-6">@lang('Country')</label> --}}
                                    <!--end::Label-->
                                    <!--begin::Col-->

                                    {{-- comment by waseem  --}}
                                    {{-- <div class="col-12">
                                        <!--begin::Row-->
                                        <div class="row">
                                            <!--begin::Col-->
                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                <input type="hidden" name="country"
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                    placeholder="@lang('Country')"
                                                    value="{{ (Auth::user()->address)? @Auth::user()->address->country:'' }}">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Row-->
                                    </div> --}}

                                    <!--end::Col-->
                                </div>

                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    {{-- comment by waseem --}}
                                    {{-- <label class="col-12 col-form-label required fw-bold fs-6">@lang('City')</label> --}}
                                    <!--end::Label-->
                                    <!--begin::Col-->

                                    {{-- comment by waseem  --}}
                                    {{-- <div class="col-12">
                                        <!--begin::Row-->
                                        <div class="row">
                                            <!--begin::Col-->
                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                <input type="hidden" name="city"
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                    placeholder="@lang('City')"
                                                    value="{{ @Auth::user()->address->city }}">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Row-->
                                    </div> --}}



                                    <!--end::Col-->
                                </div>
                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    {{-- <label class="col-12 col-form-label required fw-bold fs-6">@lang('Zip Code')</label> --}}
                                    <!--end::Label-->
                                    <!--begin::Col-->

                                    {{-- comment by waseem  --}}
                                    {{-- <div class="col-12">
                                        <!--begin::Row-->
                                        <div class="row">
                                            <!--begin::Col-->
                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                <input type="hidden" name="zip"
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                    placeholder="@lang('Zip')"
                                                    value="{{ @Auth::user()->address->zip }}">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Row-->
                                    </div> --}}


                                    <!--end::Col-->
                                </div>
                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    {{-- <label class="col-12 col-form-label required fw-bold fs-6">@lang('Street')</label> --}}
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    {{-- comment by waseem  --}}
                                    {{-- <div class="col-12">
                                        <!--begin::Row-->
                                        <div class="row">
                                            <!--begin::Col-->
                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                <input type="hidden" name="street"
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                    placeholder="@lang('Street')"
                                                    value="{{ @Auth::user()->address->street }}">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Row-->
                                    </div> --}}


                                    <!--end::Col-->
                                </div>
                                <!--begin::Input group-->
                                <div class="row mb-6">
                                    <!--begin::Label-->
                                    {{-- <label class="col-12 col-form-label required fw-bold fs-6">@lang('Housenumber')</label> --}}
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-12">
                                        <!--begin::Row-->
                                        <div class="row">
                                            <!--begin::Col-->
                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                <input type="hidden" name="housenumber"
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                    placeholder="@lang('Housenumber')"
                                                    value="{{ @Auth::user()->address->housenumber }}">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Row-->
                                    </div>
                                    <!--end::Col-->
                                </div>

                                <!--begin::Col-->
                                <div class="col-12 ">
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column mb-5 fv-row">
                                        <!--begin::Label-->
                                        <label class="fs-5 fw-bold mb-2 required">@lang('Address')</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input class="form-control form-control-solid" placeholder="@lang('Search Address')"
                                            name="search_address" value="{{ @Auth::user()->partner_info->address }}"
                                            id="addressSearch" />
                                        <input type="hidden" name="address"
                                            value="{{ Auth::user()->partner_info->address }}" />
                                        <input type="hidden" name="latitude"
                                            value="{{ Auth::user()->partner_info->latitude }}" />
                                        <input type="hidden" name="longitude"value="{{ Auth::user()->partner_info->longitude }}" />

                                        {{-- ...... add by waseem--}}
                                            <input type="hidden" name="country" value="{{ isset(Auth::user()->address->coutry) ? Auth::user()->address->coutry : 'Deutschland' }}" />
                                            <input type="hidden" name="city" value="{{ isset(Auth::user()->address->city) ? Auth::user()->address->city : '' }}" />
                                            <input type="hidden" name="zip" value="{{ isset(Auth::user()->address->zip) ? Auth::user()->address->zip : '' }}" />
                                            <input type="hidden" name="state" value="{{ isset(Auth::user()->address->state) ? Auth::user()->address->state : '' }}" />
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-12">
                                    <!--begin::Map-->
                                    <div id="kk_address_map" class="w-100 rounded mb-2 mb-lg-0 mt-2"
                                        style="height: 300px">
                                    </div>
                                    <!--end::Map-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Row-->

                            {{-- //address section end --}}



                        </div>
                        <!--end::Card body-->
                        <!--begin::Actions-->
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            {{-- <button type="reset" class="btn btn-light btn-active-light-primary me-2">Discard</button> --}}
                            <button type="submit" class="btn btn-primary"
                                id="kt_account_profile_details_submit">@lang('Save Changes')</button>
                        </div>
                        <!--end::Actions-->
                        <input type="hidden">
                        <div></div>
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Basic info-->
            <!--begin::Sign-in Method-->
            <div class="card mb-5 mb-xl-10 d-none">
                <!--begin::Card header-->
                <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                    data-bs-target="#kt_account_signin_method">
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0">@lang('Sign-in Method')</h3>
                    </div>
                </div>
                <!--end::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_signin_method" class="collapse show">
                    <!--begin::Card body-->
                    <div class="card-body border-top p-9">
                        <!--begin::Email Address-->
                        <div class="d-flex flex-wrap align-items-center">
                            <!--begin::Label-->
                            <div id="kt_signin_email">
                                <div class="fs-6 fw-bolder mb-1">@lang('Email Address')</div>
                                <div class="fw-bold text-gray-600">support@Fineme.com</div>
                            </div>
                            <!--end::Label-->
                            <!--begin::Edit-->
                            <div id="kt_signin_email_edit" class="flex-row-fluid d-none">
                                <!--begin::Form-->
                                <form id="kt_signin_change_email" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                    novalidate="novalidate">
                                    <div class="row mb-6">
                                        <div class="col-lg-6 mb-4 mb-lg-0">
                                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                                <label for="emailaddress"
                                                    class="form-label fs-6 fw-bolder mb-3">@lang('Enter New Email Address')</label>
                                                <input type="email"
                                                    class="form-control form-control-lg form-control-solid"
                                                    id="emailaddress" placeholder="@lang('Email Address')"
                                                    name="emailaddress" value="support@Fineme.com"
                                                    style="background-image: url(&quot;data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAASCAYAAABSO15qAAAAAXNSR0IArs4c6QAAAPhJREFUOBHlU70KgzAQPlMhEvoQTg6OPoOjT+JWOnRqkUKHgqWP4OQbOPokTk6OTkVULNSLVc62oJmbIdzd95NcuGjX2/3YVI/Ts+t0WLE2ut5xsQ0O+90F6UxFjAI8qNcEGONia08e6MNONYwCS7EQAizLmtGUDEzTBNd1fxsYhjEBnHPQNG3KKTYV34F8ec/zwHEciOMYyrIE3/ehKAqIoggo9inGXKmFXwbyBkmSQJqmUNe15IRhCG3byphitm1/eUzDM4qR0TTNjEixGdAnSi3keS5vSk2UDKqqgizLqB4YzvassiKhGtZ/jDMtLOnHz7TE+yf8BaDZXA509yeBAAAAAElFTkSuQmCC&quot;); background-repeat: no-repeat; background-attachment: scroll; background-size: 16px 18px; background-position: 98% 50%;">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                                <label for="confirmemailpassword"
                                                    class="form-label fs-6 fw-bolder mb-3">@lang('Confirm Password')</label>
                                                <input type="password"
                                                    class="form-control form-control-lg form-control-solid"
                                                    name="confirmemailpassword" id="confirmemailpassword"
                                                    style="background-image: url(&quot;data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAASCAYAAABSO15qAAAAAXNSR0IArs4c6QAAAPhJREFUOBHlU70KgzAQPlMhEvoQTg6OPoOjT+JWOnRqkUKHgqWP4OQbOPokTk6OTkVULNSLVc62oJmbIdzd95NcuGjX2/3YVI/Ts+t0WLE2ut5xsQ0O+90F6UxFjAI8qNcEGONia08e6MNONYwCS7EQAizLmtGUDEzTBNd1fxsYhjEBnHPQNG3KKTYV34F8ec/zwHEciOMYyrIE3/ehKAqIoggo9inGXKmFXwbyBkmSQJqmUNe15IRhCG3byphitm1/eUzDM4qR0TTNjEixGdAnSi3keS5vSk2UDKqqgizLqB4YzvassiKhGtZ/jDMtLOnHz7TE+yf8BaDZXA509yeBAAAAAElFTkSuQmCC&quot;); background-repeat: no-repeat; background-attachment: scroll; background-size: 16px 18px; background-position: 98% 50%;">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <button id="kt_signin_submit" type="button"
                                            class="btn btn-primary me-2 px-6">@lang('Update Email')</button>
                                        <button id="kt_signin_cancel" type="button"
                                            class="btn btn-color-gray-400 btn-active-light-primary px-6">@lang('Cancel')</button>
                                    </div>
                                    <div></div>
                                </form>
                                <!--end::Form-->
                            </div>
                            <!--end::Edit-->
                            <!--begin::Action-->
                            <div id="kt_signin_email_button" class="ms-auto">
                                <button class="btn btn-light btn-active-light-primary">@lang('Change Email')</button>
                            </div>
                            <!--end::Action-->
                        </div>
                        <!--end::Email Address-->
                        <!--begin::Separator-->
                        <div class="separator separator-dashed my-6"></div>
                        <!--end::Separator-->
                        <!--begin::Password-->
                        <div class="d-flex flex-wrap align-items-center mb-10">
                            <!--begin::Label-->
                            <div id="kt_signin_password">
                                <div class="fs-6 fw-bolder mb-1">@lang('Password')</div>
                                <div class="fw-bold text-gray-600">************</div>
                            </div>
                            <!--end::Label-->
                            <!--begin::Edit-->
                            <div id="kt_signin_password_edit" class="flex-row-fluid d-none">
                                <!--begin::Form-->
                                <form id="kt_signin_change_password"
                                    class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate">
                                    <div class="row mb-1">
                                        <div class="col-lg-4">
                                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                                <label for="currentpassword"
                                                    class="form-label fs-6 fw-bolder mb-3">@lang('Current Password')</label>
                                                <input type="password"
                                                    class="form-control form-control-lg form-control-solid"
                                                    name="currentpassword" id="currentpassword">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                                <label for="newpassword"
                                                    class="form-label fs-6 fw-bolder mb-3">@lang('New Password')</label>
                                                <input type="password"
                                                    class="form-control form-control-lg form-control-solid"
                                                    name="newpassword" id="newpassword">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                                <label for="confirmpassword"
                                                    class="form-label fs-6 fw-bolder mb-3">Confirm New Password</label>
                                                <input type="password"
                                                    class="form-control form-control-lg form-control-solid"
                                                    name="confirmpassword" id="confirmpassword">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-text mb-5">@lang('Password must be at least 8 character and contain symbols')
                                    </div>
                                    <div class="d-flex">
                                        <button id="kt_password_submit" type="button"
                                            class="btn btn-primary me-2 px-6">@lang('Update Password')</button>
                                        <button id="kt_password_cancel" type="button"
                                            class="btn btn-color-gray-400 btn-active-light-primary px-6">@lang('Cancel')</button>
                                    </div>
                                    <div></div>
                                </form>
                                <!--end::Form-->
                            </div>
                            <!--end::Edit-->
                            <!--begin::Action-->
                            <div id="kt_signin_password_button" class="ms-auto">
                                <button class="btn btn-light btn-active-light-primary">@lang('Reset Password')</button>
                            </div>
                            <!--end::Action-->
                        </div>
                        <!--end::Password-->
                        <!--begin::Notice-->
                        <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6">
                            <!--begin::Icon-->
                            <!--begin::Svg Icon | path: icons/duotune/general/gen048.svg-->
                            <span class="svg-icon svg-icon-2tx svg-icon-primary me-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3"
                                        d="M20.5543 4.37824L12.1798 2.02473C12.0626 1.99176 11.9376 1.99176 11.8203 2.02473L3.44572 4.37824C3.18118 4.45258 3 4.6807 3 4.93945V13.569C3 14.6914 3.48509 15.8404 4.4417 16.984C5.17231 17.8575 6.18314 18.7345 7.446 19.5909C9.56752 21.0295 11.6566 21.912 11.7445 21.9488C11.8258 21.9829 11.9129 22 12.0001 22C12.0872 22 12.1744 21.983 12.2557 21.9488C12.3435 21.912 14.4326 21.0295 16.5541 19.5909C17.8169 18.7345 18.8277 17.8575 19.5584 16.984C20.515 15.8404 21 14.6914 21 13.569V4.93945C21 4.6807 20.8189 4.45258 20.5543 4.37824Z"
                                        fill="black"></path>
                                    <path
                                        d="M10.5606 11.3042L9.57283 10.3018C9.28174 10.0065 8.80522 10.0065 8.51412 10.3018C8.22897 10.5912 8.22897 11.0559 8.51412 11.3452L10.4182 13.2773C10.8099 13.6747 11.451 13.6747 11.8427 13.2773L15.4859 9.58051C15.771 9.29117 15.771 8.82648 15.4859 8.53714C15.1948 8.24176 14.7183 8.24176 14.4272 8.53714L11.7002 11.3042C11.3869 11.6221 10.874 11.6221 10.5606 11.3042Z"
                                        fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            <!--end::Icon-->
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-stack flex-grow-1 flex-wrap flex-md-nowrap">
                                <!--begin::Content-->
                                <div class="mb-3 mb-md-0 fw-bold">
                                    <h4 class="text-gray-900 fw-bolder">@lang('Verify your mobile number')</h4>
                                    <div class="fs-6 text-gray-700 pe-7">@lang('Add your valid mobile number for emergency contact.')</div>
                                </div>
                                <!--end::Content-->
                                <!--begin::Action-->
                                <a href="#" class="btn btn-primary px-6 align-self-center text-nowrap"
                                    data-bs-toggle="modal"
                                    data-bs-target="#kt_modal_two_factor_authentication">@lang('Add Mobile')
                                </a>
                                <!--end::Action-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Notice-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Sign-in Method-->

            <!--begin::Notifications-->
            <div class="card mb-5 mb-xl-10 d-none">
                <!--begin::Card header-->
                <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                    data-bs-target="#kt_account_email_preferences" aria-expanded="true"
                    aria-controls="kt_account_email_preferences">
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0">@lang('Email Preferences')</h3>
                    </div>
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_email_preferences" class="collapse show">
                    <!--begin::Form-->
                    <form class="form">
                        <!--begin::Card body-->
                        <div class="card-body border-top px-9 py-9">
                            <!--begin::Option-->
                            <label class="form-check form-check-custom form-check-solid align-items-start">
                                <!--begin::Input-->
                                <input class="form-check-input me-3" type="checkbox" name="email-preferences[]"
                                    value="1">
                                <!--end::Input-->
                                <!--begin::Label-->
                                <span class="form-check-label d-flex flex-column align-items-start">
                                    <span class="fw-bolder fs-5 mb-0">@lang('Successful Payments')</span>
                                    <span class="text-muted fs-6">@lang('Receive a notification for every successful payment.')</span>
                                </span>
                                <!--end::Label-->
                            </label>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <div class="separator separator-dashed my-6"></div>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <label class="form-check form-check-custom form-check-solid align-items-start">
                                <!--begin::Input-->
                                <input class="form-check-input me-3" type="checkbox" name="email-preferences[]"
                                    checked="checked" value="1">
                                <!--end::Input-->
                                <!--begin::Label-->
                                <span class="form-check-label d-flex flex-column align-items-start">
                                    <span class="fw-bolder fs-5 mb-0">@lang('Payouts')</span>
                                    <span class="text-muted fs-6">@lang('Receive a notification for every initiated payout.')</span>
                                </span>
                                <!--end::Label-->
                            </label>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <div class="separator separator-dashed my-6"></div>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <label class="form-check form-check-custom form-check-solid align-items-start">
                                <!--begin::Input-->
                                <input class="form-check-input me-3" type="checkbox" name="email-preferences[]"
                                    value="1">
                                <!--end::Input-->
                                <!--begin::Label-->
                                <span class="form-check-label d-flex flex-column align-items-start">
                                    <span class="fw-bolder fs-5 mb-0">@lang('Fee Collection')</span>
                                    <span class="text-muted fs-6">@lang('Receive a notification each time you collect a fee from sales')</span>
                                </span>
                                <!--end::Label-->
                            </label>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <div class="separator separator-dashed my-6"></div>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <label class="form-check form-check-custom form-check-solid align-items-start">
                                <!--begin::Input-->
                                <input class="form-check-input me-3" type="checkbox" name="email-preferences[]"
                                    checked="checked" value="1">
                                <!--end::Input-->
                                <!--begin::Label-->
                                <span class="form-check-label d-flex flex-column align-items-start">
                                    <span class="fw-bolder fs-5 mb-0">@lang('Customer Payment Dispute')</span>
                                    <span class="text-muted fs-6">Receive a notification if a payment is disputed by a
                                        customer and for dispute purposes.</span>
                                </span>
                                <!--end::Label-->
                            </label>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <div class="separator separator-dashed my-6"></div>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <label class="form-check form-check-custom form-check-solid align-items-start">
                                <!--begin::Input-->
                                <input class="form-check-input me-3" type="checkbox" name="email-preferences[]"
                                    value="1">
                                <!--end::Input-->
                                <!--begin::Label-->
                                <span class="form-check-label d-flex flex-column align-items-start">
                                    <span class="fw-bolder fs-5 mb-0">@lang('Refund Alerts')</span>
                                    <span class="text-muted fs-6">@lang('Receive a notification if a payment is stated as risk by the Finance Department.')</span>
                                </span>
                                <!--end::Label-->
                            </label>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <div class="separator separator-dashed my-6"></div>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <label class="form-check form-check-custom form-check-solid align-items-start">
                                <!--begin::Input-->
                                <input class="form-check-input me-3" type="checkbox" name="email-preferences[]"
                                    checked="checked" value="1">
                                <!--end::Input-->
                                <!--begin::Label-->
                                <span class="form-check-label d-flex flex-column align-items-start">
                                    <span class="fw-bolder fs-5 mb-0">@lang('Invoice Payments')</span>
                                    <span class="text-muted fs-6">@lang('Receive a notification if a customer sends an incorrect amount to pay their invoice.')</span>
                                </span>
                                <!--end::Label-->
                            </label>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <div class="separator separator-dashed my-6"></div>
                            <!--end::Option-->
                            <!--begin::Option-->
                            <label class="form-check form-check-custom form-check-solid align-items-start">
                                <!--begin::Input-->
                                <input class="form-check-input me-3" type="checkbox" name="email-preferences[]"
                                    value="1">
                                <!--end::Input-->
                                <!--begin::Label-->
                                <span class="form-check-label d-flex flex-column align-items-start">
                                    <span class="fw-bolder fs-5 mb-0">@lang('Webhook API Endpoints')</span>
                                    <span class="text-muted fs-6">@lang('Receive notifications for consistently failing webhook API endpoints.')</span>
                                </span>
                                <!--end::Label-->
                            </label>
                            <!--end::Option-->
                        </div>
                        <!--end::Card body-->
                        <!--begin::Card footer-->
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button class="btn btn-light btn-active-light-primary me-2">@lang('Discard')</button>
                            <button class="btn btn-primary px-6">@lang('Save Changes')</button>
                        </div>
                        <!--end::Card footer-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Notifications-->
            <!--begin::Notifications-->
            <div class="card mb-5 mb-xl-10 d-none">
                <!--begin::Card header-->
                <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                    data-bs-target="#kt_account_notifications" aria-expanded="true"
                    aria-controls="kt_account_notifications">
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0">@lang('Notifications')</h3>
                    </div>
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_notifications" class="collapse show">
                    <!--begin::Form-->
                    <form class="form">
                        <!--begin::Card body-->
                        <div class="card-body border-top px-9 pt-3 pb-4">
                            <!--begin::Table-->
                            <div class="table-responsive">
                                <table class="table table-row-dashed border-gray-300 align-middle gy-6">
                                    <tbody class="fs-6 fw-bold">
                                        <!--begin::Table row-->
                                        <tr>
                                            <td class="min-w-250px fs-4 fw-bolder">@lang('Notifications')</td>
                                            <td class="w-125px">
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="kt_settings_notification_email" checked="checked"
                                                        data-kt-check="true"
                                                        data-kt-check-target="[data-kt-settings-notification=email]">
                                                    <label class="form-check-label ps-2"
                                                        for="kt_settings_notification_email">@lang('Email')</label>
                                                </div>
                                            </td>
                                            <td class="w-125px">
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="kt_settings_notification_phone" checked="checked"
                                                        data-kt-check="true"
                                                        data-kt-check-target="[data-kt-settings-notification=phone]">
                                                    <label class="form-check-label ps-2"
                                                        for="kt_settings_notification_phone">@lang('Phone')</label>
                                                </div>
                                            </td>
                                        </tr>
                                        <!--begin::Table row-->
                                        <!--begin::Table row-->
                                        <tr>
                                            <td>@lang('Billing Updates')</td>
                                            <td>
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                        id="billing1" checked="checked"
                                                        data-kt-settings-notification="email">
                                                    <label class="form-check-label ps-2" for="billing1"></label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="billing2" checked="checked"
                                                        data-kt-settings-notification="phone">
                                                    <label class="form-check-label ps-2" for="billing2"></label>
                                                </div>
                                            </td>
                                        </tr>
                                        <!--begin::Table row-->
                                        <!--begin::Table row-->
                                        <tr>
                                            <td>@lang('New Team Members')</td>
                                            <td>
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="team1" checked="checked"
                                                        data-kt-settings-notification="email">
                                                    <label class="form-check-label ps-2" for="team1"></label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="team2" data-kt-settings-notification="phone">
                                                    <label class="form-check-label ps-2" for="team2"></label>
                                                </div>
                                            </td>
                                        </tr>
                                        <!--begin::Table row-->
                                        <!--begin::Table row-->
                                        <tr>
                                            <td>@lang('Completed Projects')</td>
                                            <td>
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="project1" data-kt-settings-notification="email">
                                                    <label class="form-check-label ps-2" for="project1"></label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="project2" checked="checked"
                                                        data-kt-settings-notification="phone">
                                                    <label class="form-check-label ps-2" for="project2"></label>
                                                </div>
                                            </td>
                                        </tr>
                                        <!--begin::Table row-->
                                        <!--begin::Table row-->
                                        <tr>
                                            <td class="border-bottom-0">@lang('Newsletters')</td>
                                            <td class="border-bottom-0">
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="newsletter1" data-kt-settings-notification="email">
                                                    <label class="form-check-label ps-2" for="newsletter1"></label>
                                                </div>
                                            </td>
                                            <td class="border-bottom-0">
                                                <div class="form-check form-check-solid">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="newsletter2" data-kt-settings-notification="phone">
                                                    <label class="form-check-label ps-2" for="newsletter2"></label>
                                                </div>
                                            </td>
                                        </tr>
                                        <!--begin::Table row-->
                                    </tbody>
                                </table>
                            </div>
                            <!--end::Table-->
                        </div>
                        <!--end::Card body-->
                        <!--begin::Card footer-->
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button class="btn btn-light btn-active-light-primary me-2">@lang('Discard')</button>
                            <button class="btn btn-primary px-6">@lang('Save Changes')</button>
                        </div>
                        <!--end::Card footer-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Notifications-->

            <!--begin::Change password-->
            <div class="card mb-5 mb-xl-10">
                <!--begin::Card header-->
                <div class="card-header border-0 " data-bs-toggle="collapse" data-bs-target="#kt_account_profile_details"
                    aria-expanded="true" aria-controls="kt_account_profile_details">
                    <!--begin::Card title-->
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0 text-gray-800 text-hover-primary fs-2 fw-bolder me-1">@lang('Change Password')
                        </h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_profile_details" class="collapse show">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('partner.change-password') }}"
                        class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate"
                        enctype="multipart/form-data">
                        <!--begin::Card body-->
                        @csrf
                        <div class="card-body border-top p-9">


                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Old Password')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Row-->
                                    <div class="row">
                                        <!--begin::Col-->
                                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                            <input type="password" name="old"
                                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                placeholder="@lang('Enter your old password')">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                        <!--end::Col-->
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('New Password')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Row-->
                                    <div class="row">
                                        <!--begin::Col-->
                                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                            <input type="password" name="new"
                                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                placeholder="@lang('Enter new password')">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                        <!--end::Col-->
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Confirm Password')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Row-->
                                    <div class="row">
                                        <!--begin::Col-->
                                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                            <input type="password" name="new_confirmation"
                                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                placeholder="@lang('Confirm password')">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                        <!--end::Col-->
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->


                            <hr>

                        </div>
                        <!--end::Card body-->
                        <!--begin::Actions-->
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            {{-- <button type="reset" class="btn btn-light btn-active-light-primary me-2">Discard</button> --}}
                            <button type="submit" class="btn btn-primary"
                                id="kt_account_profile_details_submit">@lang('Save Changes')</button>
                        </div>
                        <!--end::Actions-->
                        <input type="hidden">
                        <div></div>
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Change Password-->

            <!--begin::Change Email-->
            <div class="card mb-5 mb-xl-10">
                <!--begin::Card header-->
                <div class="card-header border-0 " data-bs-toggle="collapse" data-bs-target="#kt_account_profile_details"
                     aria-expanded="true" aria-controls="kt_account_profile_details">
                    <!--begin::Card title-->
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0 text-gray-800 text-hover-primary fs-2 fw-bolder me-1">@lang('Change Email')
                        </h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_profile_details" class="collapse show">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('partner.change-email-request') }}"
                          class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate"
                          enctype="multipart/form-data">
                        <!--begin::Card body-->
                        @csrf
                        <div class="card-body border-top p-9">


                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">@lang('Email')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Row-->
                                    <div class="row">
                                        <!--begin::Col-->
                                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                            <input type="text" name="email"
                                                   class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                   placeholder="@lang('Enter your email')">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                        <!--end::Col-->
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->


                            <hr>

                        </div>
                        <!--end::Card body-->
                        <!--begin::Actions-->
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            {{-- <button type="reset" class="btn btn-light btn-active-light-primary me-2">Discard</button> --}}
                            <button type="submit" class="btn btn-primary"
                                    id="kt_account_profile_details_submit">@lang('Save Changes')</button>
                        </div>
                        <!--end::Actions-->
                        <input type="hidden">
                        <div></div>
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Change Email-->

            <!--begin::Deactivate Account-->
            <div class="card">
                <!--begin::Card header-->
                <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                    data-bs-target="#kt_account_deactivate" aria-expanded="true" aria-controls="kt_account_deactivate">
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0">@lang('Deactivate Account')</h3>
                    </div>
                </div>
                <!--end::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_deactivate" class="collapse show">
                    <!--begin::Form-->
                    <form id="kt_account_deactivate_form" method="post"
                        action="{{ url(Auth::user()->role_name . '/account-deactivate') }}"
                        class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate">
                        @csrf
                        <!--begin::Card body-->
                        <div class="card-body border-top p-9">
                            <!--begin::Notice-->
                            <div
                                class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                                <!--begin::Icon-->
                                <!--begin::Svg Icon | path: icons/duotune/general/gen044.svg-->
                                <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.3" x="2" y="2" width="20"
                                            height="20" rx="10" fill="black"></rect>
                                        <rect x="11" y="14" width="7" height="2"
                                            rx="1" transform="rotate(-90 11 14)" fill="black"></rect>
                                        <rect x="11" y="17" width="2" height="2"
                                            rx="1" transform="rotate(-90 11 17)" fill="black"></rect>
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                                <!--end::Icon-->
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-stack flex-grow-1">
                                    <!--begin::Content-->
                                    <div class="fw-bold">
                                        <h4 class="text-gray-900 fw-bolder">@lang('You Are Deactivating Your Account')</h4>
                                        <div class="fs-6 text-gray-700">@lang('Your account will be deactivated until you are login again. When you will login again your account will be activate again automatically.')
                                            <br>
                                            <a class="fw-bolder" href="#">@lang('Learn more')</a>
                                        </div>
                                    </div>
                                    <!--end::Content-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Notice-->
                        </div>
                        <!--end::Card body-->
                        <!--begin::Card footer-->
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button id="kt_account_deactivate_account_submit" type="submit"
                                class="btn btn-danger fw-bold">@lang('Deactivate Account')</button>
                        </div>
                        <!--end::Card footer-->
                        <input type="hidden">
                        <div></div>
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Deactivate Account-->

            <!--begin::delete Account-->
            <div class="card mt-4">
                <!--begin::Card header-->
                <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                    data-bs-target="#kt_account_delete" aria-expanded="true" aria-controls="kt_account_delete">
                    <div class="card-title m-0">
                        {{-- <h3 class="fw-bolder m-0">@lang('Delete account parmanently')</h3> --}}
                        <h3 class="fw-bolder m-0">Konto dauerhaft löschen</h3>
                    </div>
                </div>
                <!--end::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_delete" class="collapse show">
                    <!--begin::Form-->
                    <form id="kt_account_delete_form" method="post" action="{{ url('partner/account-delete') }}"
                        class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate">
                        @csrf
                        <!--begin::Card body-->
                        <div class="card-body border-top p-9">
                            <!--begin::Notice-->
                            <div
                                class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                                <!--begin::Icon-->
                                <!--begin::Svg Icon | path: icons/duotune/general/gen044.svg-->
                                <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.3" x="2" y="2" width="20"
                                            height="20" rx="10" fill="black"></rect>
                                        <rect x="11" y="14" width="7" height="2"
                                            rx="1" transform="rotate(-90 11 14)" fill="black"></rect>
                                        <rect x="11" y="17" width="2" height="2"
                                            rx="1" transform="rotate(-90 11 17)" fill="black"></rect>
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                                <!--end::Icon-->
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-stack flex-grow-1">
                                    <!--begin::Content-->
                                    <div class="fw-bold">
                                        {{-- comment by waseem and shoaib --}}
                                        {{-- <h4 class="text-gray-900 fw-bolder">@lang('Delete your account parmanently')</h4>
                                        <div class="fs-6 text-gray-700">@lang('Sobald Sie Ihr Konto löschen, werden Sie nach 3 Tagen automatisch aus unserem System entfernt und wir speichern Ihre Daten 3 Tage lang. Danach werden alle Ihre Daten automatisch aus unserem System entfernt.')
                                            <br>
                                            <a class="fw-bolder" href="{{ url('privacy-policy') }}"
                                                target="_blank">@lang('Learn more')</a>
                                        </div> --}}
                                        {{-- <h4 class="text-gray-900 fw-bolder">@lang('Lösche mein Konto dauerhaft')</h4> --}}
                                        <h4 class="text-gray-900 fw-bolder">Konto dauerhaft löschen</h4>
                                        <div class="fs-6 text-gray-700">@lang('Sobald du dein Konto löschst, wirst du automatisch nach 3 Tagen aus unserem System entfernt, und wir speichern deine Daten für 3 Tage. Danach werden alle deine Daten automatisch aus unserem System entfernt.')
                                            <br>
                                            <a class="fw-bolder" href="{{ url('privacy-policy') }}"
                                                target="_blank">@lang('Learn more')</a>
                                        </div>
                                    </div>
                                    <!--end::Content-->
                                </div>

                                <!--end::Wrapper-->
                            </div>
                            <!--end::Notice-->
                        </div>
                        <!--end::Card body-->
                        <!--begin::Card footer-->
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button id="kt_account_delete_account_submit" type="submit"
                                {{-- class="btn btn-danger fw-bold">@lang('Delete Account')</button> --}}
                                class="btn btn-danger fw-bold">Account löschen</button>
                        </div>
                        <!--end::Card footer-->
                        <input type="hidden">
                        <div></div>
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::delete Account-->


            <!--begin::cropper Modals model comment by waseem-->
            <div class="modal fade" id="kk_image_cropper_modal" tabindex="-1" aria-hidden="true">
                <!--begin::Modal dialog-->
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <!--begin::Modal content-->
                    <div class="modal-content rounded">
                        <!--begin::Modal header-->
                        <div class="modal-header pb-0 border-0 justify-content-end">
                            <!--begin::Close-->
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                                <span class="svg-icon svg-icon-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="6" y="17.3137" width="16"
                                            height="2" rx="1" transform="rotate(-45 6 17.3137)"
                                            fill="black" />
                                        <rect x="7.41422" y="6" width="16" height="2"
                                            rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </div>
                            <!--end::Close-->
                        </div>
                        <!--begin::Modal header-->
                        <!--begin::Modal body-->
                        <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                            <div class="img-container">
                                <img id="imageCropper" src="https://media3.giphy.com/media/3oEjI6SIIHBdRxXI40/200.gif">
                            </div>


                            <!--begin::Actions-->
                            <div class="text-center mt-5">
                                <button type="reset" data-bs-dismiss="modal"
                                    class="btn btn-light me-3">@lang('Cancel')</button>
                                <button type="submit" id="cropImage" class="btn btn-primary">
                                    <span class="indicator-label">@lang('Submit')</span>
                                    <span class="indicator-progress">@lang('Please wait...')
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                            <!--end::Actions-->
                            <!--end:Form-->
                        </div>
                        <!--end::Modal body-->
                    </div>
                    <!--end::Modal content-->
                </div>

                <!--end::Modal dialog-->
            </div>
            <!--end::cropper Modals-->
        </div>

    </div>
@endsection


@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp
@push('script')
    {{-- image upload by ajax and cropper js start  --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.min.js"
        integrity="sha512-IlZV3863HqEgMeFLVllRjbNOoh8uVj0kgx0aYxgt4rdBABTZCl/h5MfshHD9BrnVs6Rs9yNN7kUQpzhcLkNmHw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="{{ mix('js/app.js') }}"></script>

    <script>
        var $modal = $('#kk_image_cropper_modal');
        var image = document.getElementById('imageCropper');
        var name;
        var cropper;

        $('.fileUpload').on('change', function(e) {
            var files = e.target.files;
            name = $(this).attr('name')
            var done = function(url) {
                image.src = url;
                $modal.modal('show');
            };
            var reader;
            var file;
            var url;

            if (files && files.length > 0) {
                file = files[0];

                if (URL) {
                    done(URL.createObjectURL(file));
                } else if (FileReader) {
                    reader = new FileReader();
                    reader.onload = function(e) {
                        done(reader.result);
                    };
                    reader.readAsDataURL(file);
                }
            }
        })


        $modal.on('shown.bs.modal', function() {
            if (name == "avatar") {
                cropper = new Cropper(image, {
                    aspectRatio: 1,
                    viewMode: 3,
                    dragMode: 'move',
                });
            } else if (name == "cover_photo") {
                cropper = new Cropper(image, {
                    aspectRatio: 15 / 10,
                    viewMode: 3,
                    minContainerHeight: 50,
                    dragMode: 'move',
                });
            }

        }).on('hidden.bs.modal', function() {
            cropper.destroy();
            cropper = null;
        });

        $("#cropImage").click(function() {
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#cropImage').attr('disabled', 'true')

            if (name == "avatar") {
                canvas = cropper.getCroppedCanvas({
                    width: 200,
                    height: 200,
                });
            } else if (name == "cover_photo") {
                canvas = cropper.getCroppedCanvas({
                    width: 600,
                    height: 320,
                });
            }

            canvas.toBlob(function(blob) {
                url = URL.createObjectURL(blob);
                var reader = new FileReader();
                reader.readAsDataURL(blob);
                reader.onloadend = function() {
                    var base64data = reader.result;

                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        url: "{{ url('account-settings/image-upload') }}",
                        data: {
                            '_token': "{{ csrf_token() }}",
                            'image': base64data,
                            name: name
                        },
                        success: function(data) {
                            $('.fileUpload').val('')
                            if (name == "avatar") {
                                $('.avatar_preview').css('background-image', 'url(' + data
                                    .src + ')')
                                $('.avatar_preview_src').attr('src', data.src)
                            } else if (name == "cover_photo") {
                                $('.cover_photo_preview').css('background-image', 'url(' +
                                    data.src + ')')
                            }

                            $('.indicator-label').show()
                            $('.indicator-progress').hide()
                            $('#cropImage').removeAttr('disabled')
                            $modal.modal('hide');
                        }
                    });
                }
            });
        })
    </script>
    {{-- image upload by ajax and cropper js end  --}}

    <script>
        $('#certificateDivInput').on('click', function() {
            if ($('input[name="is_self_service_provider"]').prop('checked') == true) {
                $('#certificateDiv').show()
            } else {
                $('#certificateDiv').hide()
            }
        })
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
                    for(var i=0; i<place.address_components.length; i++)
                    {

                        if(place.address_components[i].types[0] == "postal_code"){
                            $('input[name="zip"]').val(place.address_components[i].long_name)
                        }
                        if(place.address_components[i].types[0] == 'locality'){
                            $('input[name="city"]').val(place.address_components[i].long_name)
                        }
                        if(place.address_components[i].types[0] == 'administrative_area_level_1'){
                            $('input[name="state"]').val(place.address_components[i].long_name)
                        }
                        if(place.address_components[i].types[0] == 'country'){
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
                            confirmButton: "btn fw-bold btn-primary"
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
                            confirmButton: "btn fw-bold btn-primary"
                        }
                    })
                }

            }))
        })
    </script>
@endpush
