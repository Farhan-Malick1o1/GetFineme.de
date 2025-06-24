@extends('user.layout')
@section('title', __('Settings'))
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.css"
        integrity="sha512-5ZQRy5L3cl4XTtZvjaJRucHRPKaKebtkvCWR/gbYdKH67km1e18C1huhdAc0wSnyMwZLiO7nEa534naJrH6R/Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        #imageCropper {
            max-width: 100%;
            /* This rule is very important, please do not ignore this! */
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
{{-- @dd( Auth::user()->address) --}}
            {{-- include alert --}}
            @include('includes.alerts')
            @if (Auth::user()->avatar==null ||  Auth::user()->role_name==null || Auth::user()->mobile==null   &&
               Auth::user()->address==null  )
             <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>

                    @if (Auth::user()->role_name==null)
                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Geben Sie Ihren vollständigen Namen ein</font></font></li>
                    @endif
                    @if (  Auth::user()->avatar==null)
                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Lade dein Profilbild hoch</font></font></li>
                    @endif
                    @if (Auth::user()->mobile==null)
                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Das mobile Feld ist erforderlich.</font></font></li>
                    @endif
                    @if (Auth::user()->address==null)
{{--                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Land ist erforderlich</font></font></li>--}}
{{--                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Stadt ist erforderlich</font></font></li>--}}
{{--                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Postleitzahl ist erforderlich</font></font></li>--}}
{{--                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Straße nicht angeben</font></font></li>--}}
                    <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Bitte die Hausnummer eingeben</font></font></li>
                    @endif
                </ul>
            </div>
            @else

                @if(Auth::user()->avatar==null ||  Auth::user()->role_name==null || Auth::user()->mobile==null   &&   Auth::user()->address!=null)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>

                        @if (Auth::user()->role_name==null)
                        <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Geben Sie Ihren vollständigen Namen ein</font></font></li>
                        @endif
                        @if (  Auth::user()->avatar==null)
                        <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Lade dein Profilbild hoch</font></font></li>
                        @endif
                        @if (Auth::user()->mobile==null)
                        <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Das mobile Feld ist erforderlich.</font></font></li>
                        @endif

                        @if (Auth::user()->address->city==null)
                        <li><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Stadt ist erforderlich</font></font></li>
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
                                @if(isset($image_path))
                                    <img src="{{ $image_path }}" class="avatar_preview_src" alt="image"
                                         style="object-fit: cover;">
                                @else
                                <img src="{{ isset(Auth::user()->avatar)? asset(Auth::user()->avatar)  : asset('uploads/male-user-shadow.png')}}" class="avatar_preview_src" alt="image"
                                    style="object-fit: cover;">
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
                                            <span
                                                class="svg-icon svg-icon-1 svg-icon-{{ Auth::user()->email_verified_at ? 'success' : '' }}">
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
                                            <!--end::Svg Icon-->
                                        </a>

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
                                            <!--end::Svg Icon-->{{ __(Auth::user()->role_name) }}
                                        </a>


                                        <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary mb-2">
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
                                            class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr065.svg-->
                                                <span class="svg-icon svg-icon-3 svg-icon-danger me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1"
                                                            transform="rotate(-90 11 18)" fill="black"></rect>
                                                        <path
                                                            d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z"
                                                            fill="black"></path>
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <div class="fs-2 fw-bolder counted" data-kt-countup="true"
                                                    data-kt-countup-value="75">
                                                    {{ App\Models\Booking::where('customer_id',Auth::user()->id)->count() }}</div>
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
                        <h3 class="fw-bolder m-0">@lang('Profile Details')</h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_profile_details" class="collapse show">
                    <!--begin::Form-->
                    <form method="post"  action="{{ url('customer/account-settings/save') }}"
                        class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate"
                        enctype="multipart/form-data">
                        <!--begin::Card body-->
                        @csrf
                        <div class="card-body border-top p-9">


                            <!--begin::Input group-->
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
                                            style="background-image: url({{ asset(Auth::user()->avatar) }})"></div>
                                        <!--end::Preview existing avatar-->
                                        <!--begin::Label-->
                                        <label
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="change" data-bs-toggle="tooltip" title=""
                                            data-bs-original-title="Change avatar">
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
                            <!--end::Input group-->
              <!--begin::Input group-->
              <div class="row mb-6">
                <!--begin::Label-->
                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Username')</label>
                <!--end::Label-->
                <!--begin::Col-->
                <div class="col-lg-8">
                    <!--begin::Row-->
                    <div class="row">
                        <!--begin::Col-->
                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                            <input type="text" name="username"
                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                placeholder="@lang('Full name')" value="{{ Auth::user()->username }}">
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
                                    <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Email')</label>
                                    <!--end::Label-->
                                    <!--begin::Col-->
                                    <div class="col-lg-8">
                                        <!--begin::Row-->
                                        <div class="row">
                                            <!--begin::Col-->
                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                <input type="text" name="email"
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                    placeholder="" value="{{ Auth::user()->email }}">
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
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="required">@lang('Contact Phone')</span>
                                    <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title=""
                                        data-bs-original-title="@lang('Phone number must be active')"
                                        aria-label="@lang('Phone number must be active')"></i>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <input type="tel" name="mobile" class="form-control form-control-lg form-control-solid"
                                        placeholder="@lang('Phone Number')" value="{{ Auth::user()->mobile }}">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            {{--<!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                    <span class="required">@lang('Description')</span>
                                </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 fv-row fv-plugins-icon-container">
                                    <textarea name="descriptions" class="form-control form-control-lg form-control-solid"
                                              placeholder="@lang('Description')">{{ Auth::user()->descriptions }}</textarea>
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->--}}

                            {{-- //address section start --}}

                            <hr>
                            {{-- //address section start --}}
                            <!--begin::Row-->
                            <div class="row mb-3">


                            <!--begin::Input group-->
                                <div class="row mb-6">
                            <!--begin::Label-->
{{--                            <label class="col-12 col-form-label required fw-bold fs-6">@lang('Country')</label>--}}
                            <!--end::Label-->
                            <!--begin::Col-->
{{--                            <div class="col-12">--}}
{{--                                <!--begin::Row-->--}}
{{--                                <div class="row">--}}
{{--                                    <!--begin::Col-->--}}
{{--                                    <div class="col-lg-12 fv-row fv-plugins-icon-container">--}}
{{--                                        <input type="text" name="country"--}}
{{--                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"--}}
{{--                                            placeholder="@lang('Country')" value="{{ @Auth::user()->address->country }}">--}}
{{--                                        <div class="fv-plugins-message-container invalid-feedback"></div>--}}
{{--                                    </div>--}}
{{--                                    <!--end::Col-->--}}
{{--                                    <!--end::Col-->--}}
{{--                                </div>--}}
{{--                                <!--end::Row-->--}}
{{--                            </div>--}}
                        <!--end::Col-->
                        </div>
                            <!--begin::Input group-->
{{--                                <div class="row mb-6">--}}
{{--                                    <!--begin::Label-->--}}
{{--                                    <label class="col-12 col-form-label required fw-bold fs-6">@lang('City')</label>--}}
{{--                                    <!--end::Label-->--}}
{{--                                    <!--begin::Col-->--}}
{{--                                    <div class="col-12">--}}
{{--                                        <!--begin::Row-->--}}
{{--                                        <div class="row">--}}
{{--                                            <!--begin::Col-->--}}
{{--                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">--}}
{{--                                                <input type="text" name="city"--}}
{{--                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"--}}
{{--                                                    placeholder="@lang('City')" value="{{ @Auth::user()->address->city }}">--}}
{{--                                                <div class="fv-plugins-message-container invalid-feedback"></div>--}}
{{--                                            </div>--}}
{{--                                            <!--end::Col-->--}}
{{--                                            <!--end::Col-->--}}
{{--                                        </div>--}}
{{--                                        <!--end::Row-->--}}
{{--                                    </div>--}}
{{--                                    <!--end::Col-->--}}
{{--                                </div>--}}
                            <!--begin::Input group-->
{{--                                <div class="row mb-6">--}}
{{--                                    <!--begin::Label-->--}}
{{--                                    <label class="col-12 col-form-label required fw-bold fs-6">@lang('Zip Code')</label>--}}
{{--                                    <!--end::Label-->--}}
{{--                                    <!--begin::Col-->--}}
{{--                                    <div class="col-12">--}}
{{--                                        <!--begin::Row-->--}}
{{--                                        <div class="row">--}}
{{--                                            <!--begin::Col-->--}}
{{--                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">--}}
{{--                                                <input type="text" name="zip"--}}
{{--                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"--}}
{{--                                                    placeholder="@lang('Zip Code')" value="{{ @Auth::user()->address->zip }}">--}}
{{--                                                <div class="fv-plugins-message-container invalid-feedback"></div>--}}
{{--                                            </div>--}}
{{--                                            <!--end::Col-->--}}
{{--                                            <!--end::Col-->--}}
{{--                                        </div>--}}
{{--                                        <!--end::Row-->--}}
{{--                                    </div>--}}
{{--                                    <!--end::Col-->--}}
{{--                                </div>--}}
                            <!--begin::Input group-->
{{--                                <div class="row mb-6">--}}
{{--                                    <!--begin::Label-->--}}
{{--                                    <label class="col-12 col-form-label required fw-bold fs-6">@lang('Street')</label>--}}
{{--                                    <!--end::Label-->--}}
{{--                                    <!--begin::Col-->--}}
{{--                                    <div class="col-12">--}}
{{--                                        <!--begin::Row-->--}}
{{--                                        <div class="row">--}}
{{--                                            <!--begin::Col-->--}}
{{--                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">--}}
{{--                                                <input type="text" name="street"--}}
{{--                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"--}}
{{--                                                    placeholder="@lang('Street')" value="{{ @Auth::user()->address->street }}">--}}
{{--                                                <div class="fv-plugins-message-container invalid-feedback"></div>--}}
{{--                                            </div>--}}
{{--                                            <!--end::Col-->--}}
{{--                                            <!--end::Col-->--}}
{{--                                        </div>--}}
{{--                                        <!--end::Row-->--}}
{{--                                    </div>--}}
{{--                                    <!--end::Col-->--}}
{{--                                </div>--}}
                            <!--begin::Input group-->
                                <div class="row mb-6">
                            <!--begin::Label-->
{{--                            <label class="col-12 col-form-label required fw-bold fs-6">@lang('Housenumber')</label>--}}
                            <!--end::Label-->
                            <!--begin::Col-->
{{--                            <div class="col-12">--}}
{{--                                <!--begin::Row-->--}}
{{--                                <div class="row">--}}
{{--                                    <!--begin::Col-->--}}
{{--                                    <div class="col-lg-12 fv-row fv-plugins-icon-container">--}}
{{--                                        <input type="text" name="housenumber"--}}
{{--                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"--}}
{{--                                            placeholder="@lang('Housenumber')" value="{{ @Auth::user()->address->housenumber }}">--}}
{{--                                        <div class="fv-plugins-message-container invalid-feedback"></div>--}}
{{--                                    </div>--}}
{{--                                    <!--end::Col-->--}}
{{--                                    <!--end::Col-->--}}
{{--                                </div>--}}
{{--                                <!--end::Row-->--}}
{{--                            </div>--}}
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
                                    name="search_address" value="{{ isset(Auth::user()->address) ? Auth::user()->address->name : '' }}"
                                    id="addressSearch" />
                                <input type="hidden" name="address"
                                    value="{{ isset(Auth::user()->address) ? Auth::user()->address->name : '' }}" />
                                <input type="hidden" name="latitude"
                                    value="{{ isset(Auth::user()->address) ? Auth::user()->address->latitude : '' }}" />
                                <input type="hidden" name="longitude"
                                    value="{{ isset(Auth::user()->address) ? Auth::user()->address->longitude : '' }}" />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                        </div>
                            <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-12">
                                    <!--begin::Map-->
                                    <div id="kk_address_map" class="w-100 rounded mb-2 mb-lg-0 mt-2" style="height: 300px">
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
                            <button type="submit" class="btn btn-primary" id="kt_account_profile_details_submit">@lang('Save Changes')</button>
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

        <!--begin::Change password-->
        <div class="card mb-5 mb-xl-10">
        <!--begin::Card header-->
        <div class="card-header border-0 "  data-bs-toggle="collapse"
            data-bs-target="#kt_account_profile_details" aria-expanded="true"
            aria-controls="kt_account_profile_details">
            <!--begin::Card title-->
            <div class="card-title m-0">
                <h3 class="fw-bolder m-0 text-gray-800 text-hover-primary fs-2 fw-bolder me-1">@lang('Change Password')</h3>
            </div>
            <!--end::Card title-->
        </div>
        <!--begin::Card header-->
        <!--begin::Content-->
        <div id="kt_account_settings_profile_details" class="collapse show">
            <!--begin::Form-->
            <form method="POST" action="{{ route('customer.change-password') }}"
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
                                        placeholder="@lang('Confirm password')" >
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
                    <button type="submit" class="btn btn-primary" id="kt_account_profile_details_submit">@lang('Save Changes')</button>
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
                <div class="card-header border-0 "  data-bs-toggle="collapse"
                     data-bs-target="#kt_account_profile_details" aria-expanded="true"
                     aria-controls="kt_account_profile_details">
                    <!--begin::Card title-->
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0 text-gray-800 text-hover-primary fs-2 fw-bolder me-1">@lang('Change Email')</h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_profile_details" class="collapse show">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('customer.change-email-request') }}"
                          class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate"
                          enctype="multipart/form-data">
                        <!--begin::Card body-->
                        @csrf
                        <div class="card-body border-top p-9">


                            <!--begin::Input group-->
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">@lang('Enter Email')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8">
                                    <!--begin::Row-->
                                    <div class="row">
                                        <!--begin::Col-->
                                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                            <input type="email" name="email"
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
                            <button type="submit" class="btn btn-primary" id="kt_account_profile_details_submit">@lang('Save Changes')</button>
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
            <form id="kt_account_deactivate_form" method="post" action="{{ url('customer/account-deactivate') }}"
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="black"></rect>
                                <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)"
                                    fill="black"></rect>
                                <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)"
                                    fill="black"></rect>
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
                <h3 class="fw-bolder m-0">@lang('Konto dauerhaft löschen')</h3>
                {{-- <h3 class="fw-bolder m-0">@lang('Delete account parmanently')</h3> --}}
            </div>
        </div>
        <!--end::Card header-->
        <!--begin::Content-->
        <div id="kt_account_settings_delete" class="collapse show">
            <!--begin::Form-->
            <form id="kt_account_delete_form" method="post" action="{{ url('customer/account-delete') }}"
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="black"></rect>
                                <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)"
                                    fill="black"></rect>
                                <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)"
                                    fill="black"></rect>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <!--end::Icon-->
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-stack flex-grow-1">
                            <!--begin::Content-->
                            <div class="fw-bold">
                                {{-- <h4 class="text-gray-900 fw-bolder">@lang('Delete your account parmanently')</h4> --}}
                                <h4 class="text-gray-900 fw-bolder">Konto dauerhaft löschen</h4>
                                {{-- <div class="fs-6 text-gray-700">@lang('Sobald Sie Ihr Konto löschen, werden Sie nach 3 Tagen automatisch aus unserem System entfernt und wir speichern Ihre Daten 3 Tage lang. Danach werden alle Ihre Daten automatisch aus unserem System entfernt.') --}}
                                    <div class="fs-6 text-gray-700">@lang('Sobald Sie Ihr Konto löschen, werden Sie automatisch nach 3 Tagen aus unserem System entfernt, und wir speichern Ihre Daten für 3 Tage. Danach wurden alle Ihre Daten automatisch aus unserem System gelöscht.')
                                    <br>
                                    <a class="fw-bolder" href="{{url('privacy-policy')}}" target="_blank">@lang('Learn more')</a>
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
                        {{-- class="btn btn-danger fw-bold">@lang('Account löschen')</button> --}}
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


        <!--begin::cropper Modals-->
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="black" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="black" />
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
                            <button type="reset" data-bs-dismiss="modal" class="btn btn-light me-3">@lang('Cancel')</button>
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
                    width: 160,
                    height: 160,
                });
            } else if (name == "cover_photo") {
                canvas = cropper.getCroppedCanvas({
                    width: 200,
                    height: 160,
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


    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ $api_key }}&callback=initMap&v=weekly&libraries=places"
        async></script>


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
                text: "{{__('Are you sure you want to deactivate your account?')}}",
                icon: "warning",
                showCancelButton: !0,
                buttonsStyling: !1,
                confirmButtonText: "{{__('Confirm')}}",
                cancelButtonText: "{{__('No, cancel')}}",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then((function(o) {
                if (o.value) { //if agree
                    $('#kt_account_deactivate_form').submit();
                } else { //if cancel
                    Swal.fire({
                        text: " {{__('Ihr Konto wird nicht deaktiviert.')}}",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: " {{__('Ok, verstanden!')}}",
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
                title: "{{__('Sind Sie sicher, dass Sie Ihr Konto endgültig löschen möchten?')}}",
                text: "{{__('Sobald Sie Ihr Konto löschen, werden Sie nach 3 Tagen automatisch aus unserem System entfernt und wir speichern Ihre Daten 3 Tage lang. Danach werden alle Ihre Daten automatisch aus unserem System entfernt.')}}",
                icon: "warning",
                showCancelButton: !0,
                buttonsStyling: !1,
                confirmButtonText: "{{__('Confirm')}}",
                cancelButtonText: "{{__('No, cancel')}}",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then((function(o) {
                if (o.value) { //if agree
                    $('#kt_account_delete_form').submit();
                } else { //if cancel
                    Swal.fire({
                        text: " {{__('Your account delete request cancel.')}}",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: " {{__('Ok, verstanden!')}}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-primary"
                        }
                    })
                }

            }))
        })
    </script>
@endpush
