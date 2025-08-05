@extends('admin.layout.app')
@section('title', __('Partner Details'))
@section('content')

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Partner Profile')</h1>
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
                        <li class="breadcrumb-item text-dark">@lang('Partner Details')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->
                <div class="d-flex align-items-center gap-2 gap-lg-3">
                    <!--begin::Primary button-->
                    <a href="{{ url('admin/users/partners') }}" class="btn btn-sm btn-primary">@lang('Back')</a>
                    <!--end::Primary button-->
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Container-->
        </div>

        {{-- //start main section --}}
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Navbar-->
            <div class="card mb-5 mb-xl-10">
                <div class="card-body pt-9 pb-0">
                    <!--begin::Details-->
                    <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                        <!--begin: Pic-->
                        <div class="me-7 mb-4">
                            <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                @if (isset($partner->user->avatar))
                                    <img src="{{ asset($partner->user->avatar) }}" alt="image">
                                @else
                                    <img src="{{ asset('admin/media/blank-image.svg') }}" alt="image">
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
                                            class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1">{{ $partner->user->name }}</a>
                                        <a href="#">
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen026.svg-->
                                            <span
                                                class="svg-icon svg-icon-1 svg-icon-{{ $partner->user->is_verified_partner ? 'success' : '' }}">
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
                                        @if ($partner->user->is_verified_partner)
                                            <a href="javascript:;"
                                                class="btn btn-sm btn-success disable fw-bolder ms-2 fs-8 py-1 px-3">@lang('Verified Partner')</a>
                                        @else
                                            <a href="javascript:;"
                                                class="btn btn-sm btn-danger disable fw-bolder ms-2 fs-8 py-1 px-3">@lang('Unverified Partner')</a>
                                        @endif
                                        @if ($partner->user->partner_info->is_self_service_provider)
                                            <a href="javascript:;"
                                                class="btn btn-sm btn-warning disable fw-bolder ms-2 fs-8 py-1 px-3">@lang('Mobile Worker')</a>
                                        @endif
                                        @if ($partner->user->partner_info->isBothServiceProvider)
                                            <a href="javascript:;"
                                                class="btn btn-sm btn-warning disable fw-bolder ms-2 fs-8 py-1 px-3">@lang('Mobile and Team Worker')</a>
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
                                            <!--end::Svg Icon-->{{ __($partner->user->role_name) }}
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

                                            <!--end::Svg Icon-->{{ $partner->shop_name }}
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
                                            <!--end::Svg Icon-->{{ $partner->user->email }}
                                        </a>
                                    </div>
                                    <!--end::Info-->
                                </div>
                                <!--end::User-->
                                <!--begin::Actions-->
                                <div class="d-flex my-4">
                                    {{-- <a href="#" class="btn btn-sm btn-primary me-2" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_offer_a_deal">View Shop</a> --}}
                                    <div class="d-flex justify-content-end flex-shrink-0">
                                        {{-- @if ($partner->user->is_verified_partner == 3)
                                            <button data-id="{{ $partner->user_id }}" data-status="1"
                                                class="partnerStatusUpdate btn btn-sm btn-success me-2">@lang('Accept')</button>
                                            <button data-id="{{ $partner->user_id }}" data-status="2"
                                                class="partnerStatusUpdate btn btn-sm btn-danger me-2">@lang('Reject')</button>
                                        @elseif($partner->user->is_verified_partner == 2)
                                            <button disabled
                                                class="partnerStatusUpdate btn btn-sm btn-danger me-2">@lang('Rejected')</button>
                                        @endif --}}
                                        @if (!$partner->isPublished)
                                            <button data-id="{{ $partner->id }}" data-status="1"
                                                class="partnerStatusUpdate btn btn-sm btn-success me-2">@lang('Publish Now')</button>
                                        @else
                                            <button data-id="{{ $partner->id }}" data-status="0" class="partnerStatusUpdate btn btn-sm btn-success me-2">@lang('Unpublish Now')</button>
                                        @endif
                                    </div>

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
                                            class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr066.svg-->
                                                <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1"
                                                            transform="rotate(90 13 6)" fill="black"></rect>
                                                        <path
                                                            d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z"
                                                            fill="black"></path>
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <div class="fs-2 fw-bolder counted" data-kt-countup="true"
                                                    data-kt-countup-value="{{$partner->total_earnings}}"
                                                    data-kt-countup-prefix="{{ App\Models\Setting::getOption('currency') }}">
                                                {{ currencyFormat($partner->total_earnings) }}
                                                </div>
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-6 text-gray-400">@lang('Earnings')</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->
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
                                                    data-kt-countup-value="{{ $partner->total_orders }}">
                                                    {{ $partner->total_orders }}</div>
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-6 text-gray-400">@lang('Orders')</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->
                                        <!--begin::Stat-->
                                        <div
                                            class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr066.svg-->
                                                <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1"
                                                            transform="rotate(90 13 6)" fill="black"></rect>
                                                        <path
                                                            d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z"
                                                            fill="black"></path>
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <div class="fs-2 fw-bolder counted" data-kt-countup="true"
                                                    data-kt-countup-value="60" data-kt-countup-prefix="%">
                                                    {{ $partner->success_rate }}%</div>
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-6 text-gray-400">@lang('Success Rate')</div>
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
                        {{-- <a class="btn btn-sm btn-primary m-0"  href="{{ url('admin/users/partner') }}">Back</a> --}}
                    </div>

                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Content-->
                <div id="kt_account_settings_profile_details" class="collapse show">
                    {{-- <!--begin::Form-->
                    <form method="post" action=""
                        class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate"
                        enctype="multipart/form-data"> --}}
                    <!--begin::Card body-->
                    <div class="card-body border-top p-9">
                        <!--begin::Input group-->
                        @if (isset($partner->user->name))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Full name')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->user->name }}</span>

                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        @if (isset($partner->shop_name))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Shop Name')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->shop_name }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        @if (isset($partner->user->mobile))
    @php
        $mobile = preg_replace('/[\s\-\(\)]/', '', trim($partner->user->mobile));

        if (\Illuminate\Support\Str::startsWith($mobile, '+')) {
            $normalizedMobile = $mobile;
        } else {
            $prefix = \Illuminate\Support\Str::startsWith($mobile, '0') ? substr($mobile, 1) : $mobile;

            if (preg_match('/^(15|16|17)[0-9]{7,9}$/', $prefix)) {
                $normalizedMobile = '+49' . $prefix;
            } elseif (preg_match('/^(6|7|1|5)[0-9]{7,9}$/', $prefix)) {
                $normalizedMobile = '+43' . $prefix;
            } elseif (preg_match('/^(6|1)[0-9]{7,8}$/', $prefix)) {
                $normalizedMobile = '+31' . $prefix;
            } elseif (preg_match('/^(6|7|1)[0-9]{8}$/', $prefix)) {
                $normalizedMobile = '+33' . $prefix;
            } else {
                $normalizedMobile = $mobile;
            }
        }
    @endphp

    <div class="row mb-6">
        <label class="col-lg-4 fw-bold text-muted">@lang('Mobile')</label>
        <div class="col-lg-8 d-flex align-items-center">
            <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $normalizedMobile }}</span>
        </div>
    </div>
@endif

                        <!--end::Input group-->

                        <!--begin::Input group-->
                        @if (isset($partner->website))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Website') </label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->website }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        @if (isset($partner->user->email))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Email')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->user->email }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->
                        <!--begin::Input group-->

                        @if (isset($partner->category_id))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Category')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ __($partner->category->name??'') }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        @if (isset($partner->handicraft_roll_entry))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Handicraft Roll Entry')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->handicraft_roll_entry }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        {{-- @if ($partner->is_self_service_provider == 1) --}}
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Mobile Worker')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    {{-- add by waseem  --}}
                                    @if ($partner->is_self_service_provider == 1)
                                    <span class="badge badge-success">@lang('Mobile')</span>
                                    @endif
                                     @if ($partner->is_self_service_provider == 2)
                                     <span class="badge badge-success">@lang('Saloon')</span>
                                    @endif
                                     @if ($partner->is_self_service_provider == 0)
                                     <span class="badge badge-success">@lang('Saloon')</span>
                                    @endif
                                    {{-- waseem's code end here  --}}

                                </div>
                                <!--end::Col-->
                            </div>

                        {{-- @endif --}}
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        @if ($partner->isBothServiceProvider == 1)
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Mobile and Team Worker')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="badge badge-success">@lang('Yes')</span>

                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->

                        <!--begin::Input group-->


                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Price List')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    @if ($partner->price_list!=null)
                                    <a class="fw-bolder fs-6 text-gray-800 me-2"

                                        href="{{ asset($partner->price_list) }}" target="_blank"><span
                                            class="badge badge-success">@lang('View Pricelist')</span></a>
                                    @endif

                                </div>
                                <!--end::Col-->
                            </div>

                        <!--end::Input group-->

                        <!--begin::Input group-->
                        @if ($partner->is_self_service_provider == 1 && $partner->minimum_booking_price > 0)
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Minimum Booking Price')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ currencyFormat($partner->minimum_booking_price) }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        @if (isset($partner->user->address->country))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Country')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->user->address->country }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        @if (isset($partner->user->address->city))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('City')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->user->address->city }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        @if (isset($partner->user->address->zip))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Zip Code')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->user->address->zip }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        @if (isset($partner->user->address->street))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Street')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->user->address->street }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        @if (isset($partner->user->address->housenumber))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Housenumber')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->user->address->housenumber }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        <!--end::Input group-->

                        <!--begin::Input group-->

                        <div class="row mb-6">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">@lang('Description')</label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8 d-flex align-items-center">
                                <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->description ?? "" }}</span>
                            </div>
                            <!--end::Col-->
                        </div>

                        <!--end::Input group-->

                        <!--begin::Input group-->

                        <div class="row mb-6">
                            <!--begin::Label-->
                            <label class="col-lg-4 fw-bold text-muted">@lang('Whatsapp Kontakt')</label>
                            <!--end::Label-->
                            <!--begin::Col-->
                            <div class="col-lg-8 d-flex align-items-center">
                                <span class="fw-bolder fs-6 text-gray-800 me-2">
                                    @if(isset($partner->user->contact_via_whatsapp) && $partner->user->contact_via_whatsapp == 1)
                                        @lang('Ja')
                                    @else
                                        @lang('Nein')
                                    @endif

                                </span>
                            </div>
                            <!--end::Col-->
                        </div>

                        <!--end::Input group-->
                        <hr>
                        <!--begin::Input group-->

                     <!--end::Input group-->
                        <!--begin::Input group-->
                        @if (isset($partner->legal_representative))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Legeal Representative')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->legal_representative }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                     <!--end::Input group-->

                        <!--begin::Input group-->
                        @if (isset($partner->company_register))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Company Register')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->company_register }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                     <!--end::Input group-->
                        <!--begin::Input group-->
                        @if (isset($partner->company_register_no))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Company Register No')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->company_register_no }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                     <!--end::Input group-->
                        <!--begin::Input group-->
                        @if (isset($partner->vat_no))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Rechtsform')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->vat_no }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                     <!--end::Input group-->
                        <hr>
                        {{-- //address section start --}}
                        @if (isset($partner->state))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('State')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->state }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        @if (isset($partner->city))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('City')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->city }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif
                        @if (isset($partner->zip))
                            <div class="row mb-6">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-bold text-muted">@lang('Zip')</label>
                                <!--end::Label-->
                                <!--begin::Col-->
                                <div class="col-lg-8 d-flex align-items-center">
                                    <span class="fw-bolder fs-6 text-gray-800 me-2">{{ $partner->zip }}</span>
                                </div>
                                <!--end::Col-->
                            </div>
                        @endif

                        <!--begin::Row-->
                        @if (isset($partner->address))
                            <div class="row mb-3">
                                <!--begin::Col-->
                                <div class="col-12 ">
                                    <!--begin::Input group-->
                                    <div class="d-flex flex-column mb-5 fv-row">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 fw-bold text-muted">@lang('Address')</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <div class="col-lg-8 d-flex align-items-center">
                                            <span class="fw-bolder fs-6 text-gray-800 me-2"
                                                id="addressSearch">{{ $partner->address }}</span>
                                        </div>

                                        <input type="hidden" name="address" value="{{ $partner->address }}" />
                                        <input type="hidden" name="latitude" value="{{ $partner->latitude }}" />
                                        <input type="hidden" name="longitude" value="{{ $partner->longitude }}" />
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
                        @endif
                        <!--end::Row-->

                        {{-- //address section end --}}



                    </div>
                    <!--end::Card body-->
                    {{-- </form> --}}
                    <!--end::Form-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Basic info-->

        </div>

    </div>
@endsection


@php
$api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp
@push('script')




    <script type="text/javascript">
        //updatePartnerStatus function
        $(document).ready(function() {
            $('.partnerStatusUpdate').on('click', function() {
                let id = $(this).data('id')

                let status = $(this).data('status')
                let msg = '';
                if (status == 1) {
                    msg = "{{__('Are you sure want to publish this partner account')}}?"
                } else {
                    msg = "{{__('Are you sure want to unpublish this partner account')}}?"
                }
                Swal.fire({
                    text: msg,
                    icon: "warning",
                    showCancelButton: !0,
                    buttonsStyling: !1,
                    confirmButtonText: "{{__('Yes, Confirm')}}!",
                    cancelButtonText: "{{__('No, cancel')}}",
                    customClass: {
                        confirmButton: "btn fw-bold btn-danger",
                        cancelButton: "btn fw-bold btn-active-light-primary"
                    }
                }).then((function(o) {
                    if (o.value) { //if agree
                        $.ajax({
                            type: "POST",
                            url: "{{ url('admin/users/status/isPublished') }}",
                            data: {
                                id: id,
                                isPublished: status,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(res) {
                                if (res.success) {
                                    Swal.fire({
                                        text: "{{__('Partner status has been changed')}}!.",
                                        icon: "success",
                                        buttonsStyling: !1,
                                        confirmButtonText: "{{__('Ok, got it')}}!",
                                        customClass: {
                                            confirmButton: "btn fw-bold btn-primary"
                                        }
                                    }).then((function() {
                                        //refresh datatable
                                        location.reload();
                                    }))
                                }
                            }
                        });

                    } else { //if cancel
                        Swal.fire({
                            text: "{{__('Status has not been change')}}",
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "{{__('Ok, got it')}}!",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        })
                    }
                }))
            })
        })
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
                text: "{{__('Are you sure you want to deactivevate your account')}}?",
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
                        text: '{{ __("Your account does not deactivate")}}.',
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "Ok, verstanden!",
                        customClass: {
                            confirmButton: "btn fw-bold btn-primary"
                        }
                    })
                }

            }))
        })
    </script>
@endpush
