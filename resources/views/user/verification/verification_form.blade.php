@extends('layout.empty_layout')
@section('title', __('Settings'))
<style>
    .kk-progress {
        width: 50% !important;
    }
</style>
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

    <div class="verification-page">
        <div class="fixed-header">
            <div class="logo">
                <img src="{{ asset(getOption('logo')) }}" alt="logo" height="40px">
            </div>
            <div class="right-menu">
                <button
                    class="border border-primary btn btn-outline-primary rounded tawk-toggle">@lang('Questions')?</button>
                <button class="border border-primary btn btn-outline-primary rounded saveExit">@lang('Save & Exit')</button>
            </div>
        </div>

        {{-- content start --}}
        <div class="main-content row justify-content-center align-items-center">
            <div class="col-md-6">
                <!--begin::Stepper-->
                <div class="border border-dashed  stepper stepper-column stepper-pills" id="kt_verification_page_stepper">
                    <!--begin::Form-->
                    <form action="{{ url('customer/account-verification') }}" id="kt_partner_verification_form"
                        enctype="multipart/form-data">

                        <!--begin::Step 1-->
                        <div data-step="step-1" class="{{ $completed_step == '0' ? 'current' : '' }}"
                            data-kt-stepper-element="content">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <!--begin::Heading-->
                                <div class="pb-10">
                                    <!--begin::Title-->
                                    <h2 class="fw-bolder d-flex align-items-center text-dark">@lang('Please fill in your details to continue.')
                                    </h2>
                                    <!--end::Title-->
                                    <!--begin::Notice-->
                                    <div class="text-muted fw-bold fs-6">@lang('Do you have any questions?')
                                        <a href="{{ url('faq-contact') }}"
                                            class="link-primary fw-bolder">@lang('Contact us')</a>
                                    </div>

                                    <!--end::Notice-->
                                </div>
                                <!--end::Heading-->
                                <!--begin::Input group-->
                                <div class="fv-row">
                                    <!--begin::Row-->
                                    <div class="row">
                                        @csrf
                                        <div class="row mb-6">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Name')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12 fv-row fv-plugins-icon-container">
                                                <input type="text" name="name"
                                                    class="form-control form-control-lg form-control-solid"
                                                    placeholder="@lang('Name')"
                                                    value="{{ Auth::user()->name ? Auth::user()->name : '' }}" required>
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <div class="row mb-6">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Email')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12 fv-row fv-plugins-icon-container">
                                                <input type="text" name="email"
                                                    class="form-control form-control-lg form-control-solid"
                                                    placeholder="@lang('Email')"
                                                    value="{{ Auth::user()->email ? Auth::user()->email : '' }}" required>
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        {{-- <div class="row mb-6">
                                            <!--begin::Label-->
                                            <label class="col-12 col-form-label required fw-bold fs-6">@lang('Telephone')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12 fv-row fv-plugins-icon-container">
                                                <input type="text" name="mobile"
                                                       class="form-control form-control-lg form-control-solid"
                                                       placeholder="@lang('Telephone')"
                                                       value="{{ (Auth::user()->mobile)? Auth::user()->mobile :''}}" required>
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                        </div> --}}
                                        <div class="row mb-6">
                                            <!--begin::Label-->
                                            <label class="col-lg-12 col-form-label fw-bold fs-6">
                                                <span class="required">@lang('Contact Phone')</span>
                                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                                    title="" data-bs-original-title="@lang('Phone number must be active')"
                                                    aria-label="@lang('Phone number must be active')"></i>
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">

                                                <input type="tel" id="mobile" name="mobile"
                                                    class="form-control form-control-lg form-control-solid"
                                                    placeholder="@lang('Phone Number')"
                                                    value="{{ Auth::user()->mobile ? Auth::user()->mobile : '' }}">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                        <div class="row mb-6">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Gender')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12 fv-row fv-plugins-icon-container">
                                                <select name="gender" id=""
                                                    class="form-control form-control-lg form-control-solid">
                                                    <option value="">@lang('Please choose your gender')</option>
                                                    <option value="Male"
                                                        {{ Auth::user()->gender == 'Male' ? 'selected' : '' }}>
                                                        @lang('Male') </option>
                                                    <option value="Female"
                                                        {{ Auth::user()->gender == 'Female' ? 'selected' : '' }}>
                                                        @lang('Female') </option>
                                                    <option value="Female"
                                                        {{ Auth::user()->gender == 'Divers' ? 'selected' : '' }}>
                                                        @lang('Divers') </option>
                                                </select>
                                                {{-- <input type="text" name="mobile" --}}
                                                {{--       class="form-control form-control-lg form-control-solid" --}}
                                                {{--       placeholder="@lang('Telephone')" --}}
                                                {{--       value="{{ (Auth::user()->mobile)? Auth::user()->mobile :''}}" required> --}}

                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--begin::Input group-->
                                        <div class="row mb-6 handicraft_div" style="display:none">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Handicraft Roll Entry')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12 fv-row fv-plugins-icon-container">
                                                <input type="text" name="handicraft_roll_entry"
                                                    class="form-control form-control-lg form-control-solid"
                                                    placeholder="@lang('Handicraft Roll Entry')"
                                                    value="{{ Auth::user()->partner_info ? Auth::user()->partner_info->handicraft_roll_entry : '' }}">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        @php
                                            $commission_percentage = 100 - getOption('PARTNER_RECEIVED_PARCENTAGE');
                                        @endphp
                                        <!--begin::Col-->
                                        <div class="col-12 mb-4 d-none">
                                            <!--begin::Option-->
                                            <input type="radio" class="btn-check" name="account_type" value="partner"
                                                id="kt_create_account_form_account_type_corporate"
                                                @if (Auth::user()->partner_info) {{ Auth::user()->partner_info->is_self_service_provider == 0 ? 'checked' : '' }} /> @endif
                                                <label
                                                class="btn btn-outline btn-outline-dashed btn-outline-default p-7 d-flex align-items-center"
                                                for="kt_create_account_form_account_type_corporate">
                                            <!--begin::Info-->
                                            <span class="d-block fw-bold text-start">
                                                <span
                                                    class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Team Worker Account')</span>
                                                <span class="text-muted fw-bold fs-6">@lang('If you have team choose this option')</span>
                                                <br>
                                                <small>{{ $commission_percentage }}% Vermittlungsprovison pro
                                                    erfolgreich getätigter Buchung</small>
                                            </span>
                                            <!--end::Info-->
                                            </label>
                                            <!--end::Option-->
                                        </div>
                                        <!--end::Col-->

                                        <!--begin::Col-->
                                        <div class="col-12 mb-4 d-none">
                                            <!--begin::Option-->
                                            <input type="radio" class="btn-check" name="account_type" value="mobile"
                                                id="kt_create_account_form_account_type_personal" checked />
                                            <label
                                                class="btn btn-outline btn-outline-dashed btn-outline-default p-7 d-flex align-items-center"
                                                for="kt_create_account_form_account_type_personal">
                                                <!--begin::Info-->
                                                <span class="d-block fw-bold text-start">
                                                    <span
                                                        class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Mobile Worker Account')</span>
                                                    <span class="text-muted fw-bold fs-6">@lang('If you are mobile worker choose this option')</span>
                                                    <br>
                                                    <small>{{ $commission_percentage }}%
                                                        Vermittlungsprovison pro erfolgreich getätigter Buchung</small>
                                                </span>
                                                <!--end::Info-->

                                            </label>
                                            <!--end::Option-->
                                        </div>
                                        <!--end::Col-->

                                        <!--begin::Col-->
                                        {{-- <div class="col-12">
                                            <!--begin::Option-->
                                            <input type="radio" class="btn-check" name="account_type" value="both"
                                                id="kt_create_account_form_account_type_both"
                                                {{ Auth::user()->partner_info->isBothServiceProvider == 1 ? 'checked' : '' }} />
                                            <label
                                                class="btn btn-outline btn-outline-dashed btn-outline-default p-7 d-flex align-items-center"
                                                for="kt_create_account_form_account_type_both">
                                                <!--begin::Info-->
                                                <span class="d-block fw-bold text-start">
                                                    <span
                                                        class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Team and Mobile Worker Account')</span>
                                                    <span class="text-muted fw-bold fs-6">@lang('If you have team and mobile worker choose this option')</span>
                                                </span>
                                                <!--end::Info-->
                                            </label>
                                            <!--end::Option-->
                                        </div> --}}
                                        <!--end::Col-->

                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Input group-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Step 1-->
                        <!--begin::Step 2   Account Info-->
                        <div class="{{ $completed_step == '1' ? 'current' : '' }}" data-kt-stepper-element="content"
                            data-step="step-2">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <div class="mb-0">

                                    <!--begin::Col-->
                                    <div class="col-12 mb-4">
                                        <!--begin::Option-->
                                        <input type="radio" class="btn-check" name="new_account_type" value="mobile"
                                            id="kt_new_account_type_mobile" />
                                        <label
                                            class="btn btn-outline btn-outline-dashed btn-outline-default p-7 d-flex align-items-center"
                                            for="kt_new_account_type_mobile">
                                            <!--begin::Info-->
                                            <span class="d-block fw-bold text-start">
                                                <span
                                                    class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Mobile service providers')</span>
                                                <span class="text-muted fw-bold fs-6">@lang('If you are looking for mobile beauty service providers, choose this option')</span>
                                            </span>
                                            <!--end::Info-->

                                        </label>
                                        <!--end::Option-->
                                    </div>
                                    <!--end::Col-->
                                    <div class="w-100" id="display_address" style="display: none !important;">
                                        <!--begin::Heading-->
                                        <div class="pb-10">
                                            <!--begin::Title-->
                                            <h2 class="fw-bolder text-dark">@lang('Address')</h2>
                                            <!--end::Title-->
                                            <!--begin::Notice-->
                                            <div class="text-muted fw-bold fs-6">@lang('Please enter your address here so that the mobile service provider can find your location.')</div>
                                            <!--end::Notice-->
                                        </div>
                                        <!--end::Heading-->

                                        <div class="row mb-6">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Search Location From Google Map')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-md-12 ">
                                                <!--begin::Input group-->
                                                <div class="d-flex flex-column mb-5 fv-row">
                                                    <!--begin::Input-->
                                                    <input class="form-control form-control-solid"
                                                        placeholder="@lang('Search Address')" name="search_address"
                                                        id="addressSearch"
                                                        value="{{ isset(Auth::user()->partner_info->address) ? Auth::user()->partner_info->address : '' }}" />
                                                    <input type="hidden" name="address"
                                                        value="{{ isset(Auth::user()->partner_info->address) ? Auth::user()->partner_info->address : '' }}" />
                                                    <input type="hidden" name="latitude"
                                                        value="{{ isset(Auth::user()->partner_info->latitude) ? Auth::user()->partner_info->latitude : '' }}" />
                                                    <input type="hidden" name="longitude"
                                                        value="{{ isset(Auth::user()->partner_info->longitude) ? Auth::user()->partner_info->longitude : '' }}" />
                                                    <input type="hidden" name="country"
                                                        value="{{ isset(Auth::user()->address->coutry) ? Auth::user()->address->coutry : 'Deutschland' }}" />
                                                    <input type="hidden" name="city"
                                                        value="{{ isset(Auth::user()->address->city) ? Auth::user()->address->city : '' }}" />
                                                    <input type="hidden" name="zip"
                                                        value="{{ isset(Auth::user()->address->zip) ? Auth::user()->address->zip : '' }}" />
                                                    <input type="hidden" name="state"
                                                        value="{{ isset(Auth::user()->address->state) ? Auth::user()->address->state : '' }}" />
                                                    <!--end::Input-->
                                                </div>
                                                <!--end::Input group-->

                                                <!--begin::Input group-->
                                            </div>
                                            <!--end::Col-->
                                        </div>

                                        <!--begin::Input group-->
                                        <div class="row mb-6 d-none">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Country')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12">
                                                <!--begin::Row-->
                                                <div class="row">
                                                    <!--begin::Col-->
                                                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                        <input type="text" name="country"
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                            placeholder="@lang('Country')"
                                                            value="{{ @Auth::user()->address->country }}">
                                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                                    </div>
                                                    <!--end::Col-->
                                                    <!--end::Col-->
                                                </div>
                                                <!--end::Row-->
                                            </div>
                                            <!--end::Col-->
                                        </div>

                                        <!--begin::Input group-->
                                        <div class="row mb-6 d-none">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('City')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12">
                                                <!--begin::Row-->
                                                <div class="row">
                                                    <!--begin::Col-->
                                                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                        <input type="text" name="city"
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                            placeholder="@lang('City')"
                                                            value="{{ @Auth::user()->address->city }}">
                                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                                    </div>
                                                    <!--end::Col-->
                                                    <!--end::Col-->
                                                </div>
                                                <!--end::Row-->
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--begin::Input group-->
                                        <div class="row mb-6 d-none">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Zip Code')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12">
                                                <!--begin::Row-->
                                                <div class="row">
                                                    <!--begin::Col-->
                                                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                        <input type="text" name="zip"
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                            placeholder="@lang('Zip Code')"
                                                            value="{{ @Auth::user()->address->zip }}">
                                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                                    </div>
                                                    <!--end::Col-->
                                                    <!--end::Col-->
                                                </div>
                                                <!--end::Row-->
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--begin::Input group-->
                                        <div class="row mb-6 d-none">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Street')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12">
                                                <!--begin::Row-->
                                                <div class="row">
                                                    <!--begin::Col-->
                                                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                        <input type="text" name="street"
                                                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                            placeholder="@lang('Street')"
                                                            value="{{ @Auth::user()->address->street }}">
                                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                                    </div>
                                                    <!--end::Col-->
                                                    <!--end::Col-->
                                                </div>
                                                <!--end::Row-->
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--begin::Input group-->
                                        <div class="row mb-6 d-none">
                                            <!--begin::Label-->
                                            <label
                                                class="col-12 col-form-label required fw-bold fs-6">@lang('Housenumber')</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-12">
                                                <!--begin::Row-->
                                                <div class="row">
                                                    <!--begin::Col-->
                                                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                        <input type="text" name="housenumber"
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
                                        <div class="col-md-12">
                                            <!--begin::Map-->
                                            <div id="kk_address_map" class="w-100 mb-2 mb-lg-0 mt-2"
                                                style="height: 300px">
                                            </div>
                                            <!--end::Map-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--begin::Col-->
                                    <div class="col-12 mb-4 mt-4">
                                        <!--begin::Option-->
                                        <input type="radio" class="btn-check" name="new_account_type" value="both"
                                            id="kt_new_account_type_both" />
                                        <label
                                            class="btn btn-outline btn-outline-dashed btn-outline-default p-7 d-flex align-items-center"
                                            for="kt_new_account_type_both">
                                            <!--begin::Info-->
                                            {{-- commnet by waseem and zohab --}}
                                            {{-- <span class="d-block fw-bold text-start">
                                                <span
                                                    class="text-dark fw-bolder d-block fs-4 mb-2">@lang('No')</span>
                                                <span class="text-muted fw-bold fs-6">@lang('If no, then only cash payment will be work.')</span>
                                            </span>  <span class="d-block fw-bold text-start"> --}}
                                            <span class="d-block fw-bold text-start">
                                                <span
                                                    class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Salons')</span>
                                                <span class="text-muted fw-bold fs-6">@lang('If you are looking for beauty salons, choose this option')</span>
                                            </span>
                                            </span>
                                            <!--end::Info-->

                                        </label>
                                        <!--end::Option-->
                                    </div>
                                    <!--end::Col-->

                                </div>
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Step 2-->
                        <!--begin::Step 6-->
                        <div class="{{ $completed_step == '6' ? 'current' : '' }}" data-kt-stepper-element="content"
                            data-step="step-6" class="{{ Auth::user()->is_verified_partner == 1 ? 'current' : '' }}"
                            data-kt-stepper-element="content">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <!--begin::Heading-->
                                <div class="pb-8 pb-lg-10">
                                    <!--begin::Title-->
                                    <h2 class="fw-bolder text-dark">@lang('Thank you and have fun with FineMe')</h2>
                                    <!--end::Title-->
                                    <!--begin::Notice-->
                                    <div class="text-muted fw-bold fs-6">
                                        {{-- @lang('You are now partner of FineMe. Please complete your account setup now , If you need support from us for complete your account setup, fell free to send us a message.') --}}
                                        @lang('Now you can go to your profile and easily search for services!')
                                    </div>
                                    <!--end::Notice-->
                                </div>
                                <!--end::Heading-->
                                <!--begin::Body-->
                                <div class="mb-0">
                                    <!--begin::Notice-->
                                    <div
                                        class="notice d-flex bg-light-success rounded border-success border border-dashed p-6">
                                        <!--begin::Icon-->
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen044.svg-->
                                        <span class="svg-icon svg-icon-2tx svg-icon-success me-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.3" x="2" y="2" width="20" height="20"
                                                    rx="10" fill="black" />
                                                <rect x="11" y="14" width="7" height="2" rx="1"
                                                    transform="rotate(-90 11 14)" fill="black" />
                                                <rect x="11" y="17" width="2" height="2" rx="1"
                                                    transform="rotate(-90 11 17)" fill="black" />
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--end::Icon-->
                                        <!--begin::Wrapper-->
                                        <div class="d-flex flex-stack flex-grow-1">
                                            <!--begin::Content-->
                                            <div class="fw-bold">
                                                <h4 class="text-gray-900 fw-bolder">@lang('Welcome to FineMe!')</h4>
                                            </div>
                                            <!--end::Content-->

                                        </div>
                                        <!--end::Wrapper-->

                                    </div>
                                    <!--end::Notice-->
                                    <!--end::Alert-->
                                    <a href="{{ url('/') }}" class="btn btn-primary mt-5">@lang("Let's go")!</a>
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Step 6-->

                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Stepper-->
            </div>
        </div>



        {{-- content end --}}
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
                            <button type="reset" data-bs-dismiss="modal" {{-- class="btn btn-light me-3">@lang('Cancel')</button> --}}
                                class="btn btn-light me-3">Abbrechen</button>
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

        {{-- footer start --}}
        <div class="footer">
            <div class="progressbars" data-progress="{{ $completed_step }}">
                <div class="kk-progress completed-1 {{ $completed_step > 0 ? 'bg-primary' : '' }}"></div>
                <div class="kk-progress completed-2 {{ $completed_step > 1 ? 'bg-primary' : '' }}"></div>
            </div>
            <div class="actions">
                <div>

                    <button type="button" class="btn btn-primary-outline previous">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr063.svg-->
                        <span class="svg-icon svg-icon-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="6" y="11" width="13" height="2" rx="1"
                                    fill="black" />
                                <path
                                    d="M8.56569 11.4343L12.75 7.25C13.1642 6.83579 13.1642 6.16421 12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75L5.70711 11.2929C5.31658 11.6834 5.31658 12.3166 5.70711 12.7071L11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25C13.1642 17.8358 13.1642 17.1642 12.75 16.75L8.56569 12.5657C8.25327 12.2533 8.25327 11.7467 8.56569 11.4343Z"
                                    fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->@lang('Back')
                    </button>
                    <a href="{{ url(Auth::user()->role_name . '/dashboard') }}" class="btn btn-primary  goNowBtn"
                        style="display: none">
                        @lang('Ok! Go Now.')
                    </a>
                </div>

                <!--begin::Actions-->
                <div class="">
                    <!--begin::Wrapper-->
                    <div>
                        <button type="button" class="next btn btn-lg btn-primary me-3 " data-kt-stepper-action="submit">
                            <span class="indicator-label">@lang('Continue')
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr064.svg-->
                                <span class="svg-icon svg-icon-3 ms-2 me-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="18" y="13" width="13" height="2" rx="1"
                                            transform="rotate(-180 18 13)" fill="black" />
                                        <path
                                            d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z"
                                            fill="black" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </span>
                            <span class="indicator-progress">@lang('Please wait...')
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                        {{-- <button type="button"
                            class="next btn btn-lg btn-primary  {{ Auth::user()->is_verified_partner == 3 ? 'd-none' : '' }}">@lang('Continue')
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr064.svg-->
                            <span class="svg-icon svg-icon-4 ms-1 me-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="18" y="13" width="13" height="2"
                                        rx="1" transform="rotate(-180 18 13)" fill="black" />
                                    <path
                                        d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z"
                                        fill="black" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </button> --}}
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Actions-->
            </div>
        </div>
        {{-- footer  end --}}



    </div>
    <!--end::Container-->
@endsection
@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp

@push('script')
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include the jQuery Validate script -->
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script> --}}
    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
    <script src="{{ asset('admin/js/create-account.js') }}"></script>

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

    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ $api_key }}&region=DE&language=de&callback=initMap&v=weekly&libraries=places"
        async></script>
      <!--Start of Tawk.to Script-->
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
    {{-- <script>
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
            var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
                s1.async=true;
                s1.src='https://embed.tawk.to/6408aaa331ebfa0fe7f1698b/1gr0tl4er';
                s1.charset='UTF-8';
                s1.setAttribute('crossorigin','*');
                s0.parentNode.insertBefore(s1,s0);
        })();

        // hide before load
        window.Tawk_API.onLoad = function() {
            window.Tawk_API.addTags(['FineMe Partner'], function(error) {});
            window.Tawk_API.hideWidget();
        };
        // tawk - toggle click
       $('.tawk-toggle').on('click', function() {
           alert('yes');
            Tawk_API.setAttributes({
                name: '{{ @Auth::user()->name }}',
                email: '{{ @Auth::user()->email }}',
                phone: '{{ @Auth::user()->mobile }}',
                hash: '{{ @Auth::user()->email }}',


            }, function(error) {});
            window.Tawk_API.toggle();

        });
        $('input[name="account_type"]').on('change', function() {
            if ($('input[name="account_type"]:checked').val() == 'mobile') {
                // $('#certificateDiv').show()
                $('#minBookingPriceDiv').show()
            } else {
                // $('#certificateDiv').hide()
                $('#minBookingPriceDiv').hide()
            }
        })
        $('input[name="new_account_type"]').on('click', function() {
            if ($('input[name="new_account_type"]:checked').val() == 'mobile') {
                // alert('poikk');
                // $('#certificateDiv').show()
                $('#display_address').show()
            } else {
                // $('#certificateDiv').hide()
                $('#display_address').hide()
            }
        })

    </script> --}}
    <script>
        let map, infoWindow, mapLatLng;

        if ($('input[name="latitude"]').val() == "" || $('input[name="longitude"]').val() == "") {

            mapLatLng = {
                lat: 51.18642945887944,
                lng: 10.47275238057039,
            }
        } else {
            mapLatLng = {
                lat: parseFloat($('input[name="latitude"]').val()),
                lng: parseFloat($('input[name="longitude"]').val()),
            }

        }


        function initMap() {
            map = new google.maps.Map(document.getElementById("kk_address_map"), {
                center: mapLatLng,
                zoom: 16,
            });

            // currentLocation() //uncomment this when need auto location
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
                    // getLocationDetails(place.place_id)

                    //our action
                    $('input[name="longitude"]').val(place.geometry.location.lng())
                    $('input[name="latitude"]').val(place.geometry.location.lat())
                    $('input[name="address"]').val(place.formatted_address)
                    $('#kt_account_profile_details_submit').removeAttr('disabled')

                    // getReverseGeocodingData(place.geometry.location.lat(), place.geometry.location.lng())

                    const icon = {
                        url: place.icon,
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
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                console.log("Geolocation is not supported by this browser.");
            }
        }

        function showPosition(position) {
            console.log("position", position)
            //our action
            $('input[name="longitude"]').val(position.coords.longitude)
            $('input[name="latitude"]').val(position.coords.latitude)

            mapLatLng = {
                lat: position.coords.latitude,
                lng: position.coords.longitude,
            }

            initMap()
            getReverseGeocodingData(position.coords.latitude, position.coords.longitude)

        }

        function getReverseGeocodingData(lat, lng) {
            var latlng = new google.maps.LatLng(lat, lng);
            // This is making the Geocode request
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                'latLng': latlng
            }, (results, status) => {


                if (status == google.maps.GeocoderStatus.OK) {
                    var address_components = results[0].address_components
                    for (var i = 0; i < address_components.length; i++) {
                        var addressType = address_components[i].types[0];
                        if (addressType == 'locality') {
                            $('input[name="city"]').val(address_components[i]['long_name'])
                        }
                        if (addressType == 'postal_code') {
                            $('input[name="zip"]').val(address_components[i]['long_name'])
                        }
                        if (addressType == 'route') {
                            $('input[name="street"]').val(address_components[i]['long_name'])
                        }

                        if (addressType == 'country') {
                            $('input[name="country"]').val(address_components[i]['long_name'])
                        }
                        if (addressType == '') {
                            $('input[name="housenumber"]').val(address_components[i]['long_name'])
                        }
                    }

                    var address = (results[0].formatted_address);
                    $('input[name="address"]').val(address)
                    $('input[name="search_address"]').val(address)
                }
            });
        }
    </script>
@endpush
