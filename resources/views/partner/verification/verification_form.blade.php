@extends('layout.empty_layout')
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
    <style>
        .active-plan-box {
            border: 2px solid #50cd89;
            /* Or any color you prefer */
            border-radius: 8px;
            /* Optional: to give rounded corners */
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
            <div class="col-md-12">
                <!--begin::Stepper-->
                <div class="border border-dashed  stepper stepper-column stepper-pills" id="kt_verification_page_stepper">
                    <!--begin::Form-->
                    <form action="{{ url('partner/account-verification') }}" id="kt_partner_verification_form"
                        enctype="multipart/form-data">
                        @csrf
                        <!--begin::Step 1-->
                        <div data-step="step-1" class="{{ $completed_step == '0' ? 'current' : '' }}"
                            data-kt-stepper-element="content">
                            <div class="col-md-7 mx-auto">
                                <!--begin::Wrapper-->
                                <div class="w-100">
                                    <!--begin::Heading-->
                                    <div class="pb-10">
                                        <!--begin::Title-->
                                        <h2 class="fw-bolder d-flex align-items-center text-dark">@lang('Choose your service area')
                                        </h2>
                                        <!--end::Title-->
                                        <!--begin::Notice-->
                                        <div class="text-muted fw-bold fs-6">@lang('If you need more info, please check out')
                                            <a href="{{ url('faq-contact') }}"
                                                class="link-primary fw-bolder">@lang('contact us')</a>
                                        </div>

                                        <!--end::Notice-->
                                    </div>
                                    <!--end::Heading-->
                                    <!--begin::Input group-->
                                    <div class="fv-row">
                                        <!--begin::Row-->
                                        <div class="row">

                                            <div class="d-flex flex-wrap">
                                                @foreach ($categories as $category)
                                                    <div class="category-select">
                                                        <input type="radio" name="category_id" value="{{ $category->id }}"
                                                            id="category_id_{{ $category->id }}"
                                                            @if (Auth::user()->partner_info) {{ Auth::user()->partner_info->category_id == $category->id ? 'checked' : '' }} @endif>
                                                        <label for="category_id_{{ $category->id }}">
                                                            {{ __($category->name) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                                <div class="help-block with-errors category_id-error"></div>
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
                                                <input type="radio" class="btn-check" name="account_type"
                                                    value="partner" id="kt_create_account_form_account_type_corporate"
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
                                                <input type="radio" class="btn-check" name="account_type"
                                                    value="mobile" id="kt_create_account_form_account_type_personal"
                                                    checked />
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
                        </div>
                        <!--end::Step 1-->


                        <!--begin::Step 2   Account Info-->
                        <div class="{{ $completed_step == '1' ? 'current' : '' }}" data-kt-stepper-element="content"
                            data-step="step-2">

                            <div class="col-md-6 mx-auto">
                                <!--begin::Wrapper-->
                                <div class="w-100">
                                    <!--begin::Heading-->
                                    <div class="pb-5">
                                        <!--begin::Title-->
                                        <h2 class="fw-bolder text-dark">@lang('Account Info')</h2>
                                        <!--end::Title-->
                                        <!--begin::Notice-->
                                        <div class="text-muted fw-bold fs-6">@lang('If you need more info, please check out')
                                            <a href="{{ url('faq-contact') }}"
                                                class="link-primary fw-bolder">@lang('contact us')</a>
                                        </div>
                                        <!--end::Notice-->
                                    </div>
                                    <!--end::Heading-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-bold fs-6">@lang('Cover Photo')</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-12">
                                            <!--begin::Image input-->
                                            <div class="image-input image-input-outline " data-kt-image-input="true">
                                                <!--begin::Preview existing avatar-->
                                                <div class="image-input-wrapper cover_photo_preview w-200px h-125px"
                                                    style="background-image: url({{ asset(Auth::user()->partner_info->cover_photo ?? '') }})">
                                                </div>
                                                <!--end::Preview existing avatar-->
                                                <!--begin::Label-->
                                                <label
                                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                    title="" data-bs-original-title="@lang('Change cover photo')">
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
                                            <div class="form-text">@lang('Allowed file types'): png, jpg, jpeg @lang('and recommendation image size is 160*200 px')
                                            </div>
                                            <!--end::Hint-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="row mb-6 ">
                                        <!--begin::Label-->
                                        <label
                                            class="col-12 col-form-label required fw-bold fs-6">@lang('Full Name')</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-12">
                                            <!--begin::Row-->
                                            <div class="row">
                                                <!--begin::Col-->
                                                <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                    <input type="text" name="name" id="surname"
                                                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                        placeholder="@lang('Full Name')"
                                                        value="{{ Auth::user()->name }}">
                                                    <div class="fv-plugins-message-container invalid-feedback"
                                                        id="surname-error"></div>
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
                                    <div class="row mb-6 d-none">
                                        <!--begin::Label-->
                                        <label
                                            class="col-12 col-form-label required fw-bold fs-6">@lang('Name')</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-12 fv-row fv-plugins-icon-container">
                                            <input type="text" name="shop_name"
                                                class="form-control form-control-lg form-control-solid"
                                                placeholder="@lang('Name')"
                                                value="{{ Auth::user()->partner_info ? Auth::user()->partner_info->shop_name : '' }}"
                                                required>
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                        <!--end::Col-->
                                    </div>


                                    <div class="row mb-6">

                                        <div class="row mb-6">
                                            <!--begin::Label-->
                                            <!--<label class="col-lg-4 col-form-label fw-bold fs-6">-->
                                            <!--    <span class="required">@lang('Contact Phone')</span>-->
                                            <!--    <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"-->
                                            <!--        title="" data-bs-original-title="@lang('Phone number must be active')"-->
                                            <!--        aria-label="@lang('Phone number must be active')"></i>-->
                                            <!--</label>-->
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8 fv-row fv-plugins-icon-container">

                                                <input type="tel" id="mobile" name="mobile"
                                                    class="form-control form-control-lg form-control-solid"
                                                    placeholder="@lang('Phone Number')" value="{{ Auth::user()->mobile }}">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                        <!--end::Col-->
                                    </div>

                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Col-->
                                        <div class="col-12 fv-row fv-plugins-icon-container">

                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    name="contact_via_whatsapp" value="1" id="defaultCheck1"
                                                    checked>
                                                <!--begin::Label-->
                                                <label class="col-12 col-form-label fw-bold fs-6">
                                                    <span class="required">@lang('Kontakt über WhatsApp zulassen')</span>
                                                </label>
                                            </div>

                                        </div>
                                        <!--end::Col-->
                                    </div>

                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-12 col-form-label fw-bold fs-6">
                                            <span class="">@lang('Website') (@lang('Optional'))</span>
                                        </label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-12 fv-row fv-plugins-icon-container">
                                            <input type="text" name="website"
                                                class="form-control form-control-lg form-control-solid"
                                                placeholder="@lang('Website')"
                                                value="{{ Auth::user()->partner_info ? Auth::user()->partner_info->website : '' }}">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-12 col-form-label fw-bold fs-6">
                                            <span class="">@lang('About') (@lang('Optional'))</span>
                                        </label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-12 fv-row fv-plugins-icon-container">
                                            <textarea name="description" class="form-control form-control-lg form-control-solid"
                                                placeholder="@lang('Beschreibe hier deine Tätigkeit')">{{ Auth::user()->partner_info ? Auth::user()->partner_info->description : '' }}</textarea>
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->
                                    <!--begin::Input group-->
                                    <div class="row mb-6" id="certificateDiv" style="display: none">
                                        <!--begin::Label-->
                                        <label class="col-12 col-form-label fw-bold fs-6">
                                            @lang("Craftsman's certificate")
                                        </label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-12 fv-row fv-plugins-icon-container">
                                            <label class="form-check form-check-custom form-check-solid align-items-start">
                                                <!--begin::Label-->
                                                <span class=" d-flex flex-column align-items-start">
                                                    <span class="text-muted fs-6">@lang("Upload your master craftsman's certificate.")</span>
                                                </span>
                                                <!--end::Label-->
                                            </label>
                                            <div
                                                class="notice bg-light-primary rounded border-primary border border-dashed mb-9 p-6 mt-2">
                                                <!--begin::Image input-->
                                                <div class="image-input image-input-outline" data-kt-image-input="true"
                                                    style="background-image: url('{{ asset(isset(Auth::user()->partner_info->certificate) ? Auth::user()->partner_info->certificate : '') }}')">
                                                    <!--begin::Preview existing avatar-->
                                                    <div class="image-input-wrapper w-125px h-125px"
                                                        style="background-image: url({{ asset(isset(Auth::user()->partner_info) ? Auth::user()->partner_info->certificate : '') }})">
                                                    </div>
                                                    <!--end::Preview existing avatar-->
                                                    <!--begin::Label-->
                                                    <label
                                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                        data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                        title="" data-bs-original-title="@lang('Change avatar')">
                                                        <i class="fa fa-pencil-alt fs-7"></i>
                                                        <!--begin::Inputs-->
                                                        <input type="file" name="certificate"
                                                            accept=".png, .jpg, .jpeg">
                                                        <input type="hidden" name="@lang('certificate_remove')">
                                                        <!--end::Inputs-->
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Cancel-->
                                                    <span
                                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                        data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                                        title="" data-bs-original-title="@lang('Cancel certificate')">
                                                        <i class="fa fa-times fs-2"></i>
                                                    </span>
                                                    <!--end::Cancel-->
                                                    <!--begin::Remove-->
                                                    <span
                                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                        data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                                        title="" data-bs-original-title="@lang('Remove avatar')">
                                                        <i class="fa fa-times fs-2"></i>
                                                    </span>
                                                    <!--end::Remove-->
                                                </div>
                                                <!--end::Image input-->
                                                <!--begin::Hint-->
                                                <div class="form-text">@lang('Allowed file types'): png, jpg, jpeg.</div>
                                                <!--end::Hint-->
                                                <!--end::Wrapper-->

                                            </div>

                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Input group-->

                                </div>
                                <!--end::Wrapper-->
                            </div>
                        </div>
                        <!--end::Step 2-->

                        @if(false)
                        <!--begin::Step 3  Business Details-->
                        <div class="{{ $completed_step == '2' ? 'current' : '' }}" data-kt-stepper-element="content"
                            data-step="step-3">

                            <div class="col-md-6 mx-auto">
                                <!--begin::Wrapper-->
                                <div class="w-100">
                                    <!--begin::Heading-->
                                    <div class="pb-10">
                                        <!--begin::Title-->
                                        <h2 class="fw-bolder text-dark">@lang('Business Details')</h2>
                                        <!--end::Title-->
                                        <!--begin::Notice-->
                                        <div class="text-muted fw-bold fs-6">@lang('If you need more info, please check out')
                                            <a href="{{ url('faq-contact') }}"
                                                class="link-primary fw-bolder">@lang('contact us')</a>
                                        </div>
                                        <!--end::Notice-->
                                    </div>
                                    <!--end::Heading-->
                                   
                                    <!--begin::Col-->
                                    <div class="col-md-12 pe-lg-10">
                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-5 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-5 fw-bold mb-2">@lang('Company Register No')
                                                (@lang('Optional'))</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control form-control-solid" placeholder=""
                                                name="company_register_no"
                                                value="{{ isset(Auth::user()->partner_info->company_register_no) ? Auth::user()->partner_info->company_register_no : '' }}" />
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="col-md-12 pe-lg-10">
                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-5 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-5 fw-bold mb-2">@lang('Legal Representative')
                                                (@lang('Optional'))</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control form-control-solid"
                                                placeholder="@lang('Legal Representative')" name="legal_representative"
                                                value="{{ isset(Auth::user()->partner_info->legal_representative) ? Auth::user()->partner_info->legal_representative : '' }}" />
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                   
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="col-md-12 pe-lg-10" id="minBookingPriceDiv">
                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-5 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-5 fw-bold mb-2 required">@lang('Minimum Booking Price') (
                                                {{ getOption('currency') }} )
                                            </label>

                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control form-control-solid"
                                                placeholder="@lang('Minimum Booking Price')" name="minimum_booking_price" required
                                                value="{{ isset(Auth::user()->partner_info->minimum_booking_price) ? Auth::user()->partner_info->minimum_booking_price : 5 }}" />
                                            <!--end::Input-->
                                        </div>
                                    </div>
                                    <div class="row mb-6">
                                        <!--begin::Label-->
                                        <label class="col-lg-4 col-form-label fw-bold fs-6">@lang('Lade deine Preisliste hoch.')</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-12">
                                            <!--begin::Image input-->
                                            <div class="image-input image-input-outline " data-kt-image-input="true">
                                                <!--begin::Preview existing avatar-->
                                                <div class="image-input-wrapper price_list_preview w-200px h-125px"
                                                    style="background-image: url({{ asset(Auth::user()->partner_info->price_list ?? '') }})">
                                                </div>
                                                <!--end::Preview existing avatar-->
                                                <!--begin::Label-->
                                                <label
                                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                                    title="" data-bs-original-title="@lang('Preisliste ändern')">
                                                    <i class="fa fa-pencil-alt fs-7"></i>
                                                    <!--begin::Inputs-->
                                                    <input type="file" name="price_list" class=""
                                                        accept=".png, .jpg, .jpeg">
                                                    <input type="hidden" name="price_list_remove">
                                                    <!--end::Inputs-->
                                                </label>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Image input-->
                                            <!--begin::Hint-->
                                            <div class="form-text">@lang('Allowed file types'): png, jpg, jpeg @lang('and recommendation image size is 160*200 px')
                                            </div>
                                            <!--end::Hint-->
                                        </div>
                                        <!--end::Col-->
                                    </div>



                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="col-md-12 pe-lg-10">
                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-5 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-5 fw-bold mb-2 required">@lang('Years of experience') </label>

                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control form-control-solid"
                                                placeholder="@lang('Years of experience')" name="experience"
                                                value="{{ isset(Auth::user()->partner_info->experience) ? Auth::user()->partner_info->experience : 2 }}" />
                                            <!--end::Input-->
                                        </div>
                                    </div>

                                    <!--end::Col-->

                                </div>
                                <!--end::Wrapper-->
                            </div>

                        </div>
                        @endif
                        <!--end::Step 3-->

                     <!--begin::Step 4  plans Details-->
                        @if(false)
                            <div class="{{ $completed_step == '3' ? 'current' : '' }}" data-kt-stepper-element="content"
                                data-step="step-4">
                                <!--begin::Wrapper-->
                                <div class="w-100">
                                    <div class="pb-10">
                                        <!--begin::Title-->
                                        <h2 class="text-center fw-bolder text-dark">@lang('Preise')</h2>
                                        <!--end::Title-->
                                    </div>
                                    <!-- package plan section -->

                                    <section class="package-plan">
                                        <div class="row step_plan">
                                            <!-- plan 1 -->
                                            @foreach ($plans as $plan)
                                                @php
                                                    $description = isset($plan->data) ? json_decode($plan->data) : [];
                                                    $isPaid =
                                                        isset($user_active_plan) &&
                                                        $user_active_plan->plan_id == $plan->id &&
                                                        $user_active_plan->status == 'captured';
                                                    $discount_val = 0;
                                                    if ($plan->price > 0 && $plan->monthly_discount > 0) {
                                                        $afterdiscount_percentage = 100 - intval($plan->monthly_discount);
                                                        $discount_val = ($plan->price * 100) / $afterdiscount_percentage;
                                                    }
                                                @endphp

                                                <div class="col-lg-4 col-md-6 mt-5 px-3">
                                                    @if (isset(Auth::user()->planSubscription->plan) && Auth::user()->planSubscription->plan->id == $plan->id && Auth::user()->planSubscription->cancel_plan == 0 && Auth::user()->planSubscription->status == 'captured')
                                                        <div class="basic box active-plan-box" style="height: 100%;">
                                                        @else
                                                            <div class="basic box" style="height: 100%;">
                                                    @endif
                                                    <div class="price-table-header" style="flex: 0 0 200px;">
                                                        <div>
                                                            <h2 class="title">{{ $plan->name }}</h2>
                                                            <input type="hidden" class="plan_id"
                                                                value="{{ $plan->id }}">
                                                        </div>
                                                        <div class="view pt-5 pb-0 position-relative">
                                                            <div class="discount"
                                                                style=" position: absolute; top: 10px; right: 10px;">
                                                                @if ($plan->price != 0 && $plan->monthly_discount > 0)
                                                                    <div class="discount_banner"
                                                                        >
                                                                        <span class="textSize">@lang('Discount')</span>
                                                                        <span
                                                                            class="change_discount textSize" >{{ $plan->monthly_discount }}%</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="icon" style="margin-top: 30px;">
                                                                <img src="{{ asset($plan->image) }}" alt="hot-air-balloon">
                                                            </div>
                                                            <div class="cost">
                                                                <p class="amount">€{{ $plan->price }}</p>
                                                                @php
                                                                    $afterdiscount_percentage = 0;
                                                                    $discount_val = 0;
                                                                    if (
                                                                        isset($plan->monthly_discount) &&
                                                                        $plan->monthly_discount > 0
                                                                    ) {
                                                                        $afterdiscount_percentage =
                                                                            100 - intval($plan->monthly_discount);
                                                                        $discount_val =
                                                                            ($plan->price * 100) /
                                                                            $afterdiscount_percentage;
                                                                    }
                                                                @endphp
                                                                @if ($plan->price > 0 && $discount_val > 0)
                                                                    <del class="totalPrice"
                                                                        style="width:unset;">€{{ round($discount_val) }}</del>
                                                                @endif
                                                                <p class="detail">{{ __($plan->duration) }}</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="description price-table-body px-4 mb-0"
                                                        style="overflow-y: unset; height: 100%; flex: 1;">
                                                        <ul class="p-0">
                                                            @if (count($description) > 0)
                                                                @foreach ($description as $desc)
                                                                    <li>
                                                                        <div class="price-table-wrapper d-flex w-100">
                                                                            <div style="flex: 0 0 24px;">
                                                                                <img src="https://i.postimg.cc/ht7g996V/check.png"
                                                                                    alt="check">
                                                                            </div>
                                                                            <div style="flex: 1;">
                                                                                {{ $desc }}
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                            @endif
                                                        </ul>
                                                    </div>

                                                    <div class="price-table-footer" style="flex: 0 0 192px;">
                                                        @if (!isset(Auth::user()->planSubscription->plan))
                                                            <div class="d-flex justify-content-center mb-5">
                                                                <div class="text-center" style="width: 60%;">
                                                                    @if ($plan->price != 0)
                                                                        <!-- Dropdown select -->
                                                                        <div class="select-wrapper mb-2 mx-auto">
                                                                            <select 
                                                                                class="form-select py-1 plan_duration  text-center"
                                                                                req name="plan_duration[{{ $plan->name }}]"
                                                                                id="select_{{ $plan->id }}"
                                                                                onchange="showPaymentModalF('exampleRadios{{ $plan->id }}','select_{{ $plan->id }}')">
                                                                                <option value="" selected disabled>
                                                                                    @lang('Duration')</option>
                                                                                <option value="Monthly">@lang('Monthly')
                                                                                </option>
                                                                                <option value="Yearly">@lang('Yearly')
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    @endif

                                                                    <!-- Radio button -->
                                                                    <div
                                                                        class="d-flex justify-content-center align-items-center">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="plan" 
                                                                                id="exampleRadios{{ $plan->id }}"
                                                                                value="{{ $plan->id }}"
                                                                                onchange="showPaymentModal(this, 'select_{{ $plan->id }}')">
                                                                            <label class="form-check-label"
                                                                                for="exampleRadios{{ $plan->id }}">
                                                                                @lang('Select') {{ $plan->name }} Plan
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif

                                                        @if ($plan->price > 0)
                                                            <div class="d-flex justify-content-center mb-5">
                                                                <p style="text-align:center; font-size:10px !important;">
                                                                    @lang('All prices stated already include the statutory VAT')</p>
                                                            </div>
                                                        @endif 

                                                        @if (isset(Auth::user()->planSubscription->plan) && Auth::user()->planSubscription->plan->id == $plan->id && Auth::user()->planSubscription->cancel_plan == 0 && Auth::user()->planSubscription->status == 'captured')
                                                            <div class="px-2 mb-5" id="active-plan">
                                                                <div class="active-plan-wrapper">
                                                                    <div class="active-label text-center">
                                                                        <label
                                                                            style="color:#50cd89; font-size:20px; text-align:center; font-weight:900;">@lang('Your plan')</label>
                                                                    </div>
                                                                    <div class="expirey-label text-center">
                                                                        <label
                                                                            style="color:#000; font-size:13px; text-align:center; font-weight:400;">@lang('The next payment is on')
                                                                            :
                                                                            {{ \Carbon\Carbon::parse(Auth::user()->planSubscription->expiry_time)->format('M-d-Y') }}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                        </div>
                                        @endforeach
                                        <style type="text/css">
                                            .description ul li:before {
                                                content: none;
                                            }
                                        </style>
                                        <!-- payment form modal -->

                                        <div class="modal fade" id="exampleModalPayment" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">@lang('Add Payment')</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">

                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <div class="card">
                                                                    <div class="card-header w-100">
                                                                        <!-- Credit card form content -->
                                                                        <div class="w-100">
                                                                            <div class="col-sm-12 mb-10" id="credit-card">
                                                                                <div id="card-element">
                                                                                </div>
                                                                                <div id="card-errors"></div>
                                                                            </div>
                                                                            <div class="col-sm-4 mb-3">
                                                                                <div class="form-check">
                                                                                    <input
                                                                                        class="form-check-input payment_check"
                                                                                        type="radio" name="payment_channel"
                                                                                        value="stripe" id="flexRadioDefault1">
                                                                                    <label class="form-check-label"
                                                                                        for="flexRadioDefault1">
                                                                                        @lang('Pay with stripe')
                                                                                    </label>
                                                                                </div>
                                                                            </div>

                                                                            <div class="col-sm-6">
                                                                                <div class="form-check">
                                                                                    <input
                                                                                        class="form-check-input payment_check"
                                                                                        type="radio" name="payment_channel"
                                                                                        value="paypal" id="flexRadioDefault2">
                                                                                    <label class="form-check-label"
                                                                                        for="flexRadioDefault2">
                                                                                        @lang('Pay with paypal')
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <!-- End -->
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer d-flex">
                                                                        <button type="button"
                                                                            class="btn btn-secondary d-inline"
                                                                            data-bs-dismiss="modal">@lang('close')</button>
                                                                        <button type="submit"
                                                                            class="btn btn-primary d-inline"
                                                                            id="kk_modal_payment_submit">
                                                                            <span class="indicator-label">@lang('Confirm payment')
                                                                                <span class="svg-icon svg-icon-3 ms-2 me-0">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        width="24" height="24"
                                                                                        viewBox="0 0 24 24" fill="none">
                                                                                        <rect opacity="0.5" x="18" y="13"
                                                                                            width="13" height="2"
                                                                                            rx="1"
                                                                                            transform="rotate(-180 18 13)"
                                                                                            fill="black" />
                                                                                        <path
                                                                                            d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z"
                                                                                            fill="black" />
                                                                                    </svg>
                                                                                </span>
                                                                            </span>
                                                                            <span class="indicator-progress">@lang('Please wait...')
                                                                                <span
                                                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                                            </span>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end payment form modal -->
                                </div>
                                </section>

                                        <!-- end package plan section -->

                                    </div>
                                    <!--end::Wrapper-->
                            </div>
                        @endif
                        <!--end::Step 4-->


                        <!--begin::Step 5  location -->
                        <div class="{{ $completed_step == '2' ? 'current' : '' }}" data-kt-stepper-element="content"
                            data-step="step-5">

                            <div class="col-md-6 mx-auto">
                                <!--begin::Wrapper-->
                                <div class="w-100">
                                    <!--begin::Heading-->
                                    <div class="pb-10">
                                        <!--begin::Title-->
                                        <h2 class="fw-bolder text-dark">@lang('Address')</h2>
                                        <!--end::Title-->
                                        <!--begin::Notice-->
                                        <div class="text-muted fw-bold fs-6">@lang('Search your location and select the location from list')</div>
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
                                                {{-- <input class="form-control form-control-solid"
                                                    placeholder="@lang('Search Address')"
                                                    name="search_address"
                                                    id="addressSearch"
                                                    value="{{ isset(Auth::user()->partner_info->address) ? Auth::user()->partner_info->address : 'Germany ' }}" /> --}}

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
                                        <div id="kk_address_map" class="w-100 mb-2 mb-lg-0 mt-2" style="height: 300px">
                                        </div>
                                        <!--end::Map-->
                                    </div>
                                    <!--end::Col-->

                                </div>
                                <!--end::Wrapper-->
                            </div>

                        </div>
                        <!--end::Step 5-->

                        <!--begin::Step 6 Account type-->
                        <div class="{{ $completed_step == '5' ? 'current' : '' }}" data-kt-stepper-element="content"
                            data-step="step-6" class="{{ Auth::user()->is_verified_partner == 3 ? 'current' : '' }}"
                            data-kt-stepper-element="content">

                            <div class="col-md-6 mx-auto">
                                <!--begin::Wrapper-->
                                <div class="w-100">
                                    <!--begin::Heading-->
                                    <div class="pb-8 pb-lg-10">
                                        <!--begin::Title-->
                                        {{-- <h2 class="fw-bolder text-dark">@lang("Do you want to receive online payment?")</h2> --}}
                                        <h2 class="fw-bolder text-dark">@lang('Account Details')</h2>
                                        <!--end::Title-->
                                    </div>
                                    <!--end::Heading-->
                                    <!--begin::Body-->
                                    <div class="mb-0">

                                        <!--begin::Col-->
                                        <div class="col-12 mb-4">
                                            <!--begin::Option-->
                                            <input type="radio" class="btn-check" name="new_account_type"
                                                value="mobile" id="kt_new_account_type_mobile" checked />
                                            <label
                                                class="btn btn-outline btn-outline-dashed btn-outline-default p-7 d-flex align-items-center"
                                                for="kt_new_account_type_mobile">
                                                <!--begin::Info-->
                                                <span class="d-block fw-bold text-start">
                                                    <span
                                                        class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Mobile Worker Account')</span>
                                                    <span class="text-muted fw-bold fs-6">@lang('if you are a mobile service provider, select this option')</span>
                                                </span>
                                                <!--end::Info-->

                                            </label>
                                            <!--end::Option-->
                                        </div>
                                        <!--end::Col-->
                                        <!--begin::Col-->
                                        <div class="col-12 mb-4">
                                            <!--begin::Option-->
                                            <input type="radio" class="btn-check" name="new_account_type"
                                                value="both" id="kt_new_account_type_both" />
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
                                                        class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Salon Owner Account?')</span>
                                                    <span class="text-muted fw-bold fs-6">@lang('If you have a solon, choose this option.')</span>
                                                </span>
                                                </span>
                                                <!--end::Info-->

                                            </label>
                                            <!--end::Option-->
                                        </div>
                                        <!--end::Col-->

                                    </div>
                                    <!--end::Body-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                        </div>
                        <!--end::Step 6-->

                        <!--begin::Step 7 online payment-->
                        @if(false)
                            <div class="{{ $completed_step == '6' ? 'current' : '' }}" data-kt-stepper-element="content"
                                data-step="step-7" class="{{ Auth::user()->is_verified_partner == 3 ? 'current' : '' }}"
                                data-kt-stepper-element="content">

                                <div class="col-md-6 mx-auto">
                                    <!--begin::Wrapper-->
                                    <div class="w-100">
                                        <!--begin::Heading-->
                                        <div class="pb-8 pb-lg-10">
                                            <!--begin::Title-->
                                            <h2 class="fw-bolder text-dark">@lang('Do you want to receive online payments?')</h2>
                                            <!--end::Title-->
                                        </div>
                                        <!--end::Heading-->
                                        <!--begin::Body-->
                                        <div class="mb-0">

                                            <!--begin::Col-->
                                            <div class="col-12 mb-4">
                                                <!--begin::Option-->
                                                <input type="radio" class="btn-check" name="online_payment" value="yes"
                                                    id="kt_online_payment_yes" checked />
                                                <label
                                                    class="btn btn-outline btn-outline-dashed btn-outline-default p-7 d-flex align-items-center"
                                                    for="kt_online_payment_yes">
                                                    <!--begin::Info-->
                                                    <span class="d-block fw-bold text-start">
                                                        <span
                                                            class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Ja')</span>
                                                        <span class="text-muted fw-bold fs-6">@lang('Wenn ja, Kannst du Zahlungen über Klarna, Kredit-/Debitkarte, Google Pay, Apple Pay usw. empfangen.')</span>
                                                    </span>
                                                    <!--end::Info-->

                                                </label>
                                                <!--end::Option-->
                                            </div>
                                            <!--end::Col-->
                                            <!--begin::Col-->
                                            <div class="col-12 mb-4">
                                                <!--begin::Option-->
                                                <input type="radio" class="btn-check" name="online_payment" value="no"
                                                    id="kt_online_payment_no" />
                                                <label
                                                    class="btn btn-outline btn-outline-dashed btn-outline-default p-7 d-flex align-items-center"
                                                    for="kt_online_payment_no">
                                                    <!--begin::Info-->
                                                    <span class="d-block fw-bold text-start">
                                                        <span
                                                            class="text-dark fw-bolder d-block fs-4 mb-2">@lang('Nein')</span>
                                                        <span class="text-muted fw-bold fs-6">@lang('Wenn nein, ist nur Barzahlung möglich.')</span>
                                                    </span>
                                                    </span>
                                                    <!--end::Info-->

                                                </label>
                                                <!--end::Option-->
                                            </div>
                                            <!--end::Col-->

                                        </div>
                                        <!--end::Body-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>

                            </div>
                        @endif
                        <!--end::Step 7-->

                        <!--begin::Step 8-->
                        <div class="{{ $completed_step == '7' ? 'current' : '' }}" data-kt-stepper-element="content"
                            data-step="step-8" class="{{ Auth::user()->is_verified_partner == 1 ? 'current' : '' }}"
                            data-kt-stepper-element="content">

                            <div class="col-md-6 mx-auto">
                                <!--begin::Wrapper-->
                                <div class="w-100">
                                    <!--begin::Heading-->
                                    <div class="pb-8 pb-lg-10">
                                        <!--begin::Title-->
                                        <h2 class="fw-bolder text-dark" style="font-size: 35px !important">
                                            @lang("Now let's set up your profile")</h2>
                                        <!--end::Title-->
                                        <!--begin::Notice-->
                                        <div class="text-muted fw-bold fs-6 sdds" style="font-size: 1.7rem !important">
                                            {{-- @lang('You are now partner of FineMe. Please complete your account setup now , If you need support from us for complete your account setup, fell free to send us a message.') --}}
                                            @lang('Hallo Partner, es ist an der Zeit, dass du dich entspannst! Wir übernehmen den Rest. Sollten wir Fragen haben, werden wir dich per E-Mail oder telefonisch kontaktieren. Aufgrund der hohen Nachfrage kann es bis zu 24 Stunden dauern. Bitte gib uns diese Zeit.')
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
                                                    <h4 class="text-gray-900 fw-bolder"
                                                        style="font-size: 2rem !important">
                                                        @lang('Welcome to FineMe!')</h4>
                                                </div>
                                                <!--end::Content-->

                                            </div>
                                            <!--end::Wrapper-->

                                        </div>
                                        <!--end::Notice-->
                                        <!--end::Alert-->
                                        <a href="{{ url('partner/account-settings') }}"
                                            class="btn btn-primary mt-5">@lang("Let's go")!</a>
                                    </div>
                                    <!--end::Body-->
                                </div>
                                <!--end::Wrapper-->
                            </div>

                        </div>
                        <!--end::Step 8-->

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
            <div class="modal-dialog modal-dialog-centered ">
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
                    <style>
                        .cropImgeModal {
                            height: 200px;
                            width: 200px;
                            margin-left: 96px
                        }

                        .discount_banner {
                            padding: 5px 15px;
                            border-radius: 30px;
                        }

                        @media only screen and (max-width: 600px) {
                            .cropImgeModal {
                                height: 200px;
                                width: 200px;
                                margin-left: 54px
                            }

                            .discount_banner {
                                padding: 1px 5px;
                                border-radius: 12px;
                                font-size: 0px;
                            }

                            .textSize {
                                font-size: 10px
                            }
                        }
                    </style>

                    <!--begin::Modal header-->
                    <!--begin::Modal body-->
                    <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15 ">
                        <div class="img-container cropImgeModal" style="">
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
                @if(false)
                <div class="kk-progress completed-3 {{ $completed_step > 2 ? 'bg-primary' : '' }}"></div>
                @endif
                @if(false)

                <div class="kk-progress completed-4 {{ $completed_step > 3 ? 'bg-primary' : '' }}"></div>
                @endif
                <div class="kk-progress completed-5 {{ $completed_step > 4 ? 'bg-primary' : '' }}"></div>
                <div class="kk-progress completed-6 {{ $completed_step > 5 ? 'bg-primary' : '' }}"></div>
                @if(false)
                <div class="kk-progress completed-7 {{ $completed_step > 6 ? 'bg-primary' : '' }}"></div>
                @endif
            </div>
            <div class="actions">
                <div>
                    <button type="button" class="btn btn-primary-outline previous">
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
                        @lang('Back')
                    </button>

                    <a href="{{ url(Auth::user()->role_name . '/dashboard') }}" class="btn btn-primary goNowBtn"
                        style="display: none">
                        @lang('Ok! Go Now.')
                    </a>

                </div>
                <div class="">
                    <div>
                        <button type="button" class="next btn btn-lg btn-primary me-3">
                            <span class="indicator-label">@lang('Continue')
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
                            </span>
                            <span class="indicator-progress">@lang('Please wait...')
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        {{-- footer end --}}


    </div>
    <!--end::Container-->
@endsection
@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp

@push('script')
    <style>
        .actions {
            margin-right: 0px;
        }
    </style>


    <script>
        document.getElementById('surname').addEventListener('input', function(event) {
            const input = event.target;
            const value = input.value;
            const errorMessage = document.getElementById('surname-error');

            if (/[^a-zA-Z\s]/.test(value)) {
                errorMessage.textContent = 'You can write only text in it.';
                input.classList.add('is-invalid');
                input.setCustomValidity('Please enter only alphabets and spaces.');
            } else {
                errorMessage.textContent = '';
                input.classList.remove('is-invalid');
                input.setCustomValidity('');
            }
        });

        document.getElementById('mobile').addEventListener('input', function(event) {
            const input = event.target;
            const value = input.value;

            if (!/^\d*$/.test(value)) {
                input.setCustomValidity('Please enter only digits.');
            } else {
                input.setCustomValidity('');
            }
        });
    </script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include the jQuery Validate script -->

    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script> --}}
    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
    <script src="https://js.stripe.com/v3/"></script>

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
        src="https://maps.googleapis.com/maps/api/js?key={{ $api_key }}&region=DE&language=en&callback=initMap&v=weekly&libraries=places"
        async></script>

    <script>
        $('input[name="account_type"]').on('change', function() {
            if ($('input[name="account_type"]:checked').val() == 'mobile') {
                // $('#certificateDiv').show()
                $('#minBookingPriceDiv').show()
            } else {
                // $('#certificateDiv').hide()
                $('#minBookingPriceDiv').hide()
            }
        })

        if ($('input[name="account_type"]:checked').val() == 'mobile') {
            // $('#certificateDiv').show()
            $('#minBookingPriceDiv').show()
        } else {
            // $('#certificateDiv').hide()
            $('#minBookingPriceDiv').hide()
        }
    </script>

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

    <!-- card number validation -->
    <script>
        /* document.querySelector('.card-number').addEventListener('input', function (event) {
                            var inputValue = event.target.value.replace(/\D/g, ''); // Remove non-digit characters
                            event.target.value = inputValue.slice(0, 16);
                        });

                        document.querySelector('.card-number').addEventListener('keypress', function (event) {
                            if (event.which < 48 || event.which > 57) {
                                event.preventDefault(); // Prevent non-numeric characters
                            }
                        });*/
    </script>

    <!-- plan js -->

    <script>
        var durationValue = "";

        $(document).ready(function() {

            $('.plan_duration').change(function() {
                var $this = $(this);
                $('.indicator-progress-step3').hide();
                var parentBox = $this.closest('.basic');
                var amountElement = parentBox.find('.cost .amount');
                var discountElement = parentBox.find('.change_discount');
                var detailElement = parentBox.find('.cost .detail');
                var planName = parentBox.find('.title').text().trim();
                var planId = parentBox.find('.plan_id').val();
                var selectedDuration = $this.val();
                durationValue = $this.val();
                var planPrices = <?php echo json_encode($planPrices); ?>;
                var planDiscounts = <?php echo json_encode($planDiscounts); ?>;
                //console.log(planPrices);
                // alert(selectedDuration);
                if (selectedDuration === 'Monthly') {
                    discountElement.text(planDiscounts[planId]['monthly'] + '%');
                    amountElement.text('€' + planPrices[planId]['monthly']);
                    detailElement.text('monatlich');
                } else if (selectedDuration === 'Yearly') {
                    discountElement.text(planDiscounts[planId]['yearly'] + '%');
                    amountElement.text('€' + planPrices[planId]['yearly']);
                    detailElement.text('jährlich');
                }
            });
        });

        // Get all select inputs
        const selectElements = document.querySelectorAll('.plan_duration');
        const myModal = document.getElementById('exampleModalPayment');

        function showPaymentModal(radio, selectId) {
            const selectedValue = document.getElementById(selectId).value;


            if (radio.checked && (selectId !== 'select_1')) {
                // Radio input is checked
                //console.log("Radio input is checked");

                if (selectedValue === 'Monthly' || selectedValue === 'Yearly') {
                    $('#exampleModalPayment').modal('show');
                    console.log('selected value :', selectedValue);
                }

            } else {
                console.log("Invalid selection");
            }
        }

        function showPaymentModalF(radioId, selectId) {
            const selectedValue = document.getElementById(selectId).value;
            const radio = document.getElementById(radioId); // Get the radio button element

            if (radio.checked && (selectId !== 'select_1')) {
                console.log("Radio input is checked");
                if (selectedValue === 'Monthly' || selectedValue === 'Yearly') {
                    $('#exampleModalPayment').modal('show');
                    console.log('selected value :', selectedValue);
                }

            } else {
                console.log("Invalid Selection");
            }
        }

        // Function to reset select input and radio button
        function resetInputs() {

            const selectInputs = document.querySelectorAll('.plan_duration'); // Reset select input
            selectInputs.forEach(function(selectInput) {
                selectInput.selectedIndex = 0;
            });

            const radioButtons = document.querySelectorAll('input[name="plan"]'); // Get all radio buttons
            radioButtons.forEach(function(radioButton) {
                radioButton.checked = false; // Uncheck all radio buttons
            });
        }

        function resetInputsByName(inputNames) {
            inputNames.forEach(function(name) {
                $('input[name="' + name + '"]').val('');
            });
        }

        $('.payment_check').click(function() {
            var selectedValue = $('input[name="payment_channel"]:checked').val();
            // alert("Selected value: " + selectedValue);
            if (selectedValue === 'stripe') {
                $('#credit-card').show();
            } else {
                $('#credit-card').hide();
            }
        });


        var public_key = "{{ $stripeKeys->key }}";
        var stripe = Stripe(public_key);
        var style = {
            base: {
                fontSize: '16px',
                color: '#32325d',
            },
        };

        var elements = stripe.elements();
        var card = elements.create('card', {
            style: style
        });
        card.mount('#card-element');
        card.addEventListener('change', function(event) {
            var displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });



        $('#kk_modal_payment_submit').click(function(event) {
            event.preventDefault();
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress-step3').show()
            $('#kk_modal_payment_submit').attr('disabled', 'true')

            var selectedMethod = $('input[name="payment_channel"]:checked').val();
            if (selectedMethod == "stripe") {
                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        alert(result.error.message);
                        console.error(result.error.message);
                        $('.indicator-label').show();
                        $('.indicator-progress-step3').hide();
                        $('#kk_modal_payment_submit').removeAttr('disabled');
                        $('#flexRadioDefault1').prop('checked');
                    } else {
                        var token = result.token.id;
                        handleStripePayment(token);
                    }
                });
            } else if (selectedMethod == "paypal") {
                handleOtherPaymentMethod("paypal");
            } else {
                var message = "Something went wrong, Please try again.";
                var alertBox = '<div class="alert alert-danger" alert-dismissable">' + message + '</div>';
                if (message) {
                    alert(alertBox);
                }
                $('.indicator-label').show();
                $('.indicator-progress-step3').hide();
                $('#kk_modal_payment_submit').removeAttr('disabled');
                $('#flexRadioDefault1').prop('checked');
            }
        });

        function handleStripePayment(stripeToken) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var planid = $("input[name='plan']:checked").val();

            if (!durationValue || durationValue === "undefined" || durationValue === null) {
                var message = "{{ __('Please Select Plan Duration Value!') }}";
                var alertBox = '<div class="alert alert-danger" alert-dismissable">' + message + '</div>';
                if (message) {
                    alert(alertBox);
                }
                return false;
            }

            $.ajax({
                url: "{{ route('stripe_customer_create') }}",
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    stripeToken: stripeToken,
                    plan: planid,
                    PKGD: durationValue,
                },
                success: function(data) {
                    $("#exampleModalPayment").modal('hide');
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        Swal.fire({
                            text: data.message,
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then((function() {
                            location.reload();
                        }));
                    }
                },
                error: function(xhr, status, error) {
                    var data = xhr.responseJSON;
                    if (data && (data.success == false || data.error)) {
                        Swal.fire({
                            text: data.message,
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok!",
                            customClass: {
                                confirmButton: "btn btn-light",
                            },
                        }).then(function() {
                            KTUtil.scrollTop();
                            $("#exampleModalPayment").modal('hide');
                        });
                    } else {
                        // var message = "Payment Successfull.";
                        // var alertBox = message;
                        // alert(alertBox);\
                        showAlert('Payment Successful!', 'success');
                    }
                    $('.indicator-label').show();
                    $('.indicator-progress-step3').hide();
                    $('#kk_modal_payment_submit').removeAttr('disabled');
                }
            });
        }

        function showAlert(message, type) {
            $('.indicator-label').show();
            $('.indicator-progress').hide();
            $('#kk_modal_payment_submit').removeAttr('disabled');

            if (type === 'success') {
                Swal.fire({
                    text: message,
                    icon: 'success',
                    buttonsStyling: false,
                    confirmButtonText: 'Ok, verstanden!',
                    customClass: {
                        confirmButton: 'btn fw-bold btn-primary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Optional: Redirect or reload page
                        location.reload(); // Uncomment if you want to reload
                    }
                });
            } else if (type === 'error') {
                Swal.fire({
                    text: message,
                    icon: 'error',
                    buttonsStyling: false,
                    confirmButtonText: 'Ok',
                    customClass: {
                        confirmButton: 'btn fw-bold btn-danger'
                    }
                });
            }
        }

        function handleOtherPaymentMethod(method) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var planid = $("input[name='plan']:checked").val();

            $.ajax({
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                url: "{{ route('partnerPaymentSave') }}",
                data: {
                    payment_channel: method,
                    plan: planid,
                    plan_duration: durationValue,
                },
                success: function(data) {
                    console.log("AJAX Success:", data); // Debugging
                    $("#exampleModalPayment").modal('hide');
                    if (data.redirect_url) { // Check for the correct key
                        window.location.href = data.redirect_url; // Redirect to PayPal URL
                    } else {
                        Swal.fire({
                            text: data.message,
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('We were unable to redirect you to paypal.') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then((function() {
                            location.reload();
                        }));
                    }
                    $('.indicator-label').show();
                    $('.indicator-progress-step3').hide();
                    $('#kk_modal_payment_submit').removeAttr('disabled');
                },
                error: function(xhr, status, error) {
                    console.log("AJAX Error:", xhr.responseText); // Debugging
                    var data = xhr.responseJSON;
                    if (data && (data.success == false || data.error)) {
                        Swal.fire({
                            text: data.message,
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok!",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        });
                    }
                }
            });
        }
    </script>



    {{-- current_fs = $(".current"); --}}
    {{-- //send ajax submit request --}}
    {{-- let step = current_fs.data("step"); --}}
    {{-- step = step.replace("step-", ""); --}}
    {{-- sendVerificationRequest(step, true); --}}
@endpush
