@extends('user.layout')
@section('title', __('Partner Dashboard'))
@section('content')
    <link rel="stylesheet" href="https://unpkg.com/tippy.js@6/dist/tippy.css" />
    <style>

        .fc .highlight a.fc-daygrid-day-top{
            color: #fff !important;
        }

        /* Define a new CSS class with red color */

        .fc-event-danger {
            /* color: #721c24;  Text color */
            color: #FFFFFF !important;
            background-color: #f1416c !important; /* Background color */
            border-color: #f1416c; /* Border color */
        }

        .flatpickr-calendar{
            width: 165.875px;
        }

        /* Custom Tippy theme */

         .tippy-box[data-theme~='custom'] {
             max-width: 500px; /* Set max-width */
             width: 500px;     /* Set width */
             height: auto;     /* Allow the height to be determined by the content */
             padding: 10px;    /* Add some padding */
             font-size: 14px;  /* Set font size */
         }
        .tippy-content {
            overflow: auto;   /* Enable scroll if content exceeds height */
            background-color: #666; /* Customize background color */
            color: #fff;       /* Customize text color */
        }

        .btn-tooltip-close {
            position: absolute;
            top: 5px;
            right: 5px;
            /* Add other styles as needed */
        }

        .btn-more {
            position: absolute;
            top: 5px;
            right: 35px;
        }

        /*// .fc-list-day */
        /*
        .fc-list-event.off-day-event.fc-event-danger {
            display: none !important;
        }
        */

       /* // Css for booking and off-time Popup */
        .popper,
        .tooltip {
            position: absolute;
            z-index: 9999;
            background: #FFC107;
            color: black;
            width: 450px;
            height: auto;
            border-radius: 3px;
            box-shadow: 0 0 2px rgba(0,0,0,0.5);
            padding: 10px;
            text-align: center;
        }
        .style5 .tooltip {
            background: #1E252B;
            color: #FFFFFF;
            max-width: 200px;
            width: auto;
            font-size: .8rem;
            padding: .5em 1em;
        }
        .popper .popper__arrow,
        .tooltip .tooltip-arrow {
            width: 0;
            height: 0;
            border-style: solid;
            position: absolute;
            margin: 5px;
        }

        .tooltip .tooltip-arrow,
        .popper .popper__arrow {
            border-color: #FFC107;
        }
        .style5 .tooltip .tooltip-arrow {
            border-color: #1E252B;
        }
        .popper[x-placement^="top"],
        .tooltip[x-placement^="top"] {
            margin-bottom: 5px;
        }
        .popper[x-placement^="top"] .popper__arrow,
        .tooltip[x-placement^="top"] .tooltip-arrow {
            border-width: 5px 5px 0 5px;
            border-left-color: transparent;
            border-right-color: transparent;
            border-bottom-color: transparent;
            bottom: -5px;
            left: calc(50% - 5px);
            margin-top: 0;
            margin-bottom: 0;
        }
        .popper[x-placement^="bottom"],
        .tooltip[x-placement^="bottom"] {
            margin-top: 5px;
        }
        .tooltip[x-placement^="bottom"] .tooltip-arrow,
        .popper[x-placement^="bottom"] .popper__arrow {
            border-width: 0 5px 5px 5px;
            border-left-color: transparent;
            border-right-color: transparent;
            border-top-color: transparent;
            top: -5px;
            left: calc(50% - 5px);
            margin-top: 0;
            margin-bottom: 0;
        }
        .tooltip[x-placement^="right"],
        .popper[x-placement^="right"] {
            margin-left: 5px;
        }
        .popper[x-placement^="right"] .popper__arrow,
        .tooltip[x-placement^="right"] .tooltip-arrow {
            border-width: 5px 5px 5px 0;
            border-left-color: transparent;
            border-top-color: transparent;
            border-bottom-color: transparent;
            left: -5px;
            top: calc(50% - 5px);
            margin-left: 0;
            margin-right: 0;
        }
        .popper[x-placement^="left"],
        .tooltip[x-placement^="left"] {
            margin-right: 5px;
        }
        .popper[x-placement^="left"] .popper__arrow,
        .tooltip[x-placement^="left"] .tooltip-arrow {
            border-width: 5px 0 5px 5px;
            border-top-color: transparent;
            border-right-color: transparent;
            border-bottom-color: transparent;
            right: -5px;
            top: calc(50% - 5px);
            margin-left: 0;
            margin-right: 0;
        }

        .tooltip-inner {
            max-width: 868px !important;
            max-height: 500px !important;
            overflow-y: auto;
        }

        .tooltip-header{
            text-align: right;
        }

        .tooltip-header span{
            font-size: 20px;
            background: red;
            line-height: 20px;
            display: inline-flex;
            width: 24px;
            height: 24px;
            justify-content: center;
            align-items: center;
            color: #fff;
            border-radius: 3px;
            cursor: pointer;
        }
        .tooltip-body lable.title-label{
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
            color: #000;
            padding: 0px;
        }
        .tooltip-body lable.common-label{
            text-align: start;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
            color: #000;
            padding: 0px;
        }
        .tooltip-body label.common-label{
            text-align: start;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
            color: #000;
            padding: 0px;
        }
        .tooltip-body .row{
            margin: 0px 0px;
        }
        .tooltip-body select{
            padding: 8px 8px;
            font-size: 13px;
            color: #000;
            font-weight: 500;
        }
        .tooltip .tooltip-arrow::before{
            display: none;
        }

        .tooltipBtn{
            background: #ca9e3f;
            border: none;
            padding: 10px;
            display: inline-block;
            width: 30%;
            margin: 0 auto;
            color: #fff;
            font-weight: 600;
            border-radius: 6px;

        }

    </style>

    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl py-5">
            <!--begin::Row-->
            <div class="row gy-5 g-xl-8">
                @if (Auth::user()->is_verified_partner != 1)
                    <div>
                        <h2>@lang('Welcome') , {{ Auth::user()->name }}</h2>
                        {{--                @if (Session::has('completed_step'))--}}
                        {{--                <a href="{{ url('partner/account-verification?step=form') }}" class="btn btn-primary">@lang('Complete--}}
                        {{--                    verification process')</a>--}}
                        {{--                @else--}}
                        {{--                <a href="{{ url('partner/account-verification') }}" class="btn btn-primary">@lang('Complete verification process')</a>--}}
                        {{--                @endif--}}
                    </div>
                @endif

                @if (Auth::user()->email_verified_at == null)
                    <div>
                        @lang("Your email is not verified. Please verify your email. if you don't receive any email please check your spam folder or") <a href="{{ url('verification/resend') }}">@lang('click here')</a> @lang("to resend email").
                    </div>
                @endif

                <div class="row pt-5 mt-6">
                    @if (Auth::user()->is_verified_partner != 1)
                        <div class="col-lg-6 ">
                            <h3 class="card-title fw-bolder pb-3">@lang('Profile completeness')</h3>
                            <div class="mb-7  px-6 py-8 shadow bgcolor-proli">
                                <h3 class="card-title fw-bolder text-white pb-3">{{Auth::user()->signup_steps??0}}/6 erledigt</h3>
                                <p class="text-white">
                                    @lang('Your profile is not yet visible to customers! Please complete your registration process')
                                </p>
                                @if (Session::has('completed_step'))
                                    <a href="{{ url('partner/account-verification?step=form') }}" class="profil-btn shadow fw-bolde mb-3">
                                        @lang('Profil vervollständigen')
                                    </a>
                                @else
                                    <a href="{{ url('partner/account-verification') }}" class="profil-btn shadow fw-bolde mb-3">
                                        @lang('Profil vervollständigen')
                                    </a>
                                @endif
                            </div>

                        </div>
                    @endif
                    <div class="col-lg-6">
                        <h3 class="card-title fw-bolder pb-3">Dein Buchungslink</h3>
                        <div class="mb-7  px-6 py-8 shadow bgcolor-proli">
                            <h3 class="card-title fw-bolder text-white pb-3"></h3>
                            <p class="text-white">
                                Sobald du dein profil vervollstandigst hast, kannst du deinen Buchungslink abrufen.
                            </p>
                            <div class="d-flex justify-content-center ">
                                <button class="profil-btn fw-bolde w-100 button-bg" id="shareButton">
                                    <div class="text-center">
                                        <i class="fa fa-share-alt pe-3 icon-share" aria-hidden="true"></i> Mein Buchungslink
                                    </div>

                                </button>
                            </div>

                        </div>

                    </div>

                </div>

                <!--begin::Col-->
                <div class="col-12">
                    <!--begin::Mixed Widget 2-->
                    <div class="card card-xxl-stretch">
                        <!--begin::Header-->
                        <div class="bg-primary border-0 card-header pb-20 py-15">
                            <h3 class="card-title fw-bolder text-white">@lang('Bookings Statistics')</h3>
                            <div class="card-toolbar">
                                <!--begin::Menu-->
                                <button type="button"
                                        class="btn btn-sm btn-icon btn-color-white btn-active-white btn-active-color- border-0 me-n3"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                    <!--begin::Svg Icon | path: icons/duotune/general/gen024.svg-->
                                    <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                                         viewBox="0 0 24 24">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
                                            <rect x="14" y="5" width="5" height="5" rx="1" fill="#000000"
                                                  opacity="0.3" />
                                            <rect x="5" y="14" width="5" height="5" rx="1" fill="#000000"
                                                  opacity="0.3" />
                                            <rect x="14" y="14" width="5" height="5" rx="1" fill="#000000"
                                                  opacity="0.3" />
                                        </g>
                                    </svg>
                                </span>
                                    <!--end::Svg Icon-->
                                </button>
                                <!--begin::Menu 3-->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3"
                                     data-kt-menu="true">
                                    <!--begin::Heading-->
                                    <div class="menu-item px-3">
                                        <div class="menu-content text-muted pb-2 px-3 fs-7 text-uppercase">
                                            @lang('Bookings')
                                        </div>
                                    </div>
                                    <!--end::Heading-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3"
                                           href="{{ url('partner/bookings/pending') }}">@lang('Pending Bookings') </a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3"
                                           href="{{ url('partner/bookings/accepted') }}">@lang('Recent Bookings') </a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3"
                                           href="{{ url('partner/bookings/completed') }}">@lang('Completed Bookings')</a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3" href="{{ url('partner/bookings/all') }}">@lang('All
                                        Bookings')
                                        </a>
                                    </div>
                                    <!--end::Menu item-->
                                </div>
                                <!--end::Menu 3-->
                                <!--end::Menu-->
                            </div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body p-0">
                            <!--begin::Stats-->
                            <div class="card-p mt-n20 position-relative">
                                <!--begin::Row-->
                                <div class="row g-0">
                                    <!--begin::Col-->
                                    <div
                                        class="bg-light-success col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                                        <div>
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                            <span class="svg-icon svg-icon-3x svg-icon-success d-block my-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none">
                                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5"
                                                      fill="black" />
                                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                                            </svg>
                                        </span>
                                            <!--end::Svg Icon-->
                                            <a href="{{ url('partner/earnings') }}" class="text-success fw-bold fs-6">@lang('Total Earnings')</a>
                                        </div>
                                        <div>
                                            <h4 class="py-8 text-success">
                                                {{ currencyFormat(Auth::user()->partner_info->total_earnings ?? 0) }}
                                            </h4>
                                        </div>
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div
                                        class="bg-light-info col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                                        <div>
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                            <span class="svg-icon svg-icon-3x svg-icon-info d-block my-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none">
                                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5"
                                                      fill="black" />
                                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                                            </svg>
                                        </span>
                                            <!--end::Svg Icon-->
                                            <a href="{{ url('partner/bookings/pending') }}" class="text-info fw-bold fs-6">@lang('Upcomming Bookings')</a>
                                        </div>
                                        <div>
                                            <h4 class="py-8 text-info">
                                                {{ $upcomming_booking }}
                                            </h4>
                                        </div>
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div
                                        class="bg-light-danger col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                                        <div>
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                            <span class="svg-icon svg-icon-3x svg-icon-danger d-block my-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none">
                                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5"
                                                      fill="black" />
                                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                                            </svg>
                                        </span>
                                            <!--end::Svg Icon-->
                                            <a href="{{ url('partner/bookings/completed') }}" class="text-danger fw-bold fs-6">@lang('Completed Bookings')</a>
                                        </div>
                                        <div>
                                            <h4 class="py-8 text-danger">
                                                {{ $completed_booking }}
                                            </h4>
                                        </div>
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div
                                        class="bg-light-primary col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                                        <div>
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                            <span class="svg-icon svg-icon-3x svg-icon-primary d-block my-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none">
                                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5"
                                                      fill="black" />
                                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                                            </svg>
                                        </span>
                                            <!--end::Svg Icon-->
                                            <a href="{{ url('partner/services') }}" class="text-primary fw-bold fs-6">@lang('Total Services')</a>
                                        </div>
                                        <div>
                                            <h4 class="py-8 text-primary">
                                                {{ $total_servces }}
                                            </h4>
                                        </div>
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Stats-->
                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Mixed Widget 2-->
                </div>
                <!--end::Col-->


            </div>
            <!--end::Row-->

            <div class="g-5 gx-xxl-8">
                @include('includes.partner.scale')
            </div>

            <!--begin::Row-->
            <div class="g-5 gx-xxl-8">
                <!--begin::Calendar Widget 1-->
                <div class="card card-xxl-stretch">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bolder text-dark">@lang('Appointment Calender')</span>
                            <span class="text-muted mt-1 fw-bold fs-7">@lang('Preview monthly appointment')</span>
                        </h3>
                        <div class="card-toolbar">
                            <button class="btn btn-primary day_off_btn me-3">@lang('Multiple Days Off')</button>
                            <a href="{{ url('partner/bookings/all') }}" class="btn btn-primary">@lang('Manage Bookings')</a>
                        </div>
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body">
                        <!--begin::Calendar-->
                        <div id="kk_appointment_calendar"></div>
                        <!--end::Calendar-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Calendar Widget 1-->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->

    <!--begin::Modal - New Product/Service-->
    <div class="modal fade" id="kk_modal_new_category" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-800px">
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
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2"
                                      rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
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
                    <!--begin:Form-->
                    <form id="offDayForm">
                        <div class="messages"></div>
                        @csrf
                        <div class="tooltip-body">
                            <div class="row">
                                <input type="hidden" id="click_date" name="date">
                                <lable class="title-label" style="text-align:left;"> @lang('Set Off Type') :</lable>
                                <select class="" name="off_type" id="off_type_id" style="background: transparent; border: 1px solid rgba(0,0,0,0.6); border-radius: 8px">
                                    <option value="">@lang('Please Select Option')</option>
                                    <option value="full">@lang('Full Day Off')</option>
                                    <option value="duration">@lang('Set Off Durations')</option>
                                    <option value="reset_date">@lang('Reset Date')</option>
                                </select>
                            </div>
                            <div class="main_field_wrapper">
                            </div>
                            <div class="" id="time_div" style="display:none;">
                                <div class="row mt-2 gx-2 align-items-center">
                                    <a href="javascript:void(0);" class="add_main_button col-sm-2" title="Add field"><img class="mt-2" src="{{asset('frontend/images/add-icon.png')}}"></a>
                                </div>
                            </div>
                            <div class="" id="offdaynote_div" style="display:none;">
                                <div class="row mt-2 gx-2 align-items-center">
                                    <div class="col-sm-6 pe-0">
                                        <div class="form-group">
                                        <label class="d-block common-label">@lang("Short Note")</label>
                                            <textarea id="fullDayOffNoteId" class="form-control fullday_off_note_field" name="fullday_off_note"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <button type="submit" id="kk_off_day_submit" class="tooltipBtn">
                                    <span class="indicator-label">@lang('Submit')</span>
                                    <span class="indicator-progress">@lang('Please wait...')<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                        </div>
                    </form>
                    <!--end:Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>
    <!--end::Modal - New Product/Service-->

    <!--begin::Modal - Multiple Days Off-->
    <div class="modal fade" id="multiples_day_off_popup" tabindex="-1" role="dialog" aria-labelledby="multiples_day_off_popupTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="multiples_day_off_popup_close_btn ms-auto" data-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black"></rect>
                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black"></rect>
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('partner.off-days') }}"
                          class="form fv-plugins-bootstrap5 fv-plugins-framework">
                        @csrf
                        <div class="multiple_date_select w-100">
                            <h3>@lang('Select Off Dates')</h3>
                            <input type="text" name="off_days" autocomplete="off" required="" class="form-control date mt-3"
                                   value="@foreach($fulloffDays as $date){{$date->date}}@if(!$loop->last),@endif @endforeach"/>
                        </div>
                        <div class=" mt-4 text-end">
                            <button type="submit" class="btn btn-primary" id="kt_account_profile_details_submit">
                                @lang('Save Changes')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end::Modal - New Product/Service-->
@endsection

@push('script')
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.11/index.global.js" ></script>--}}
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>
    <script>
        @php
            $csrfToken = csrf_token();
        @endphp

        document.getElementById('shareButton').addEventListener('click', function() {
            // Replace 'Your Share Text' and 'Your Share URL' with the actual content you want to share
            var shareText = 'FineMe';
            var shareUrl = '{{ url('/salon').'/'.Auth::user()->partner_info->slug }}';

            // Check if the Web Share API is supported
            if (navigator.share) {
                navigator.share({
                    title: shareText,
                    text: shareText,
                    url: shareUrl,
                })
                    .then(() => console.log('Successful share'))
                    .catch((error) => console.log('Error sharing:', error));
            } else {
                // Fallback for browsers that do not support Web Share API
                // You can implement your custom logic here, e.g., open a modal with share links
                alert('Web Share API is not supported on this browser.');
            }
        });
        //console.log(new Date())





        var tooltipOpen = false;
        var tooltip;

       /* // Close tooltip popup
        function hideTooltip() {
            event.preventDefault();
            if (tooltip) {
                tooltip.destroy();
            }
            if (event.target.classList.contains('btn-tooltip-close')) {
                event.stopPropagation();
            }
            //event.stopPropagation();
        }*/

        /*function addMoreEvent(event) {
            // Prevent the default behavior of the button click event
            //event.preventDefault();
            // Trigger the select event manually
            // Find the currently selected date from the tooltip content

            var selectedDate = moment(tooltip.reference.dataset.datetime).format('YYYY-MM-DD');

            console.log(selectedDate);
            // Trigger the select event manually for the selected date
            //calendar.select(selectedDate);

            //handleSelectOrCustomEventClick(event);
            fetchOffTimeData(selectedDate);
        }*/


        if ("undefined" != typeof FullCalendar && document.querySelector("#kk_appointment_calendar")) {

            $.ajax({
                type: "GET",
                url: "{{ url('partner/get-booking-events') }}",
                dataType: 'json',
                success: function(data) {
                    var bookings = data
                    //console.log(bookings);
                    var e = moment().startOf("day"),
                        t = e.format("YYYY-MM-DD"),
                        a = e.clone().subtract(1, "day").format("YYYY-MM-DD"),
                        o = e.format("YYYY-MM-DD"),
                        s = e.clone().add(1, "day").format("YYYY-MM-DD"),
                        r = document.getElementById("kk_appointment_calendar");

                    var event_items = [];



                    for (const booking of bookings) {
                        console.log('Booking Title ', booking);
                        //start format = '2024-05-13T11:00'
                        //end  format  =  '2024-05-13T12:25:00'
                        //console.log(booking.start+" --- "+booking.end);
                        //return false;
                        event_items.push({
                            'title': booking.title,
                            'start': booking.start,
                            'end': booking.end,
                            'className': booking.className +" active_booking",
                            'description': booking.description,
                            'booking_url': booking.url,
                            // 'url': booking.url,
                        })
                        //console.log('booking class name', booking.className)
                    }

                    var offDays = <?php echo json_encode($offDays); ?>;

                    for (const offDay of offDays) {
                        if (offDay.off_time) {
                            // Parse the off_time JSON string
                            var offTimes = JSON.parse(offDay.off_time);
                            var title = "";

                            if (Array.isArray(offTimes)) {
                                // Loop through each off time in the array
                                offTimes.forEach((offTime) => {
                                    if(offTime.short_note && offTime.short_note != "" && offTime.short_note != "undefined"){
                                        title = offTime.short_note;
                                    }
                                    var eventItem = {
                                        'title': title,
                                        'start': offDay.date + "T" + offTime.open_time,
                                        'end': offDay.date + "T" + offTime.close_time,
                                        'className': 'off-day-event fc-event-danger',
                                    };

                                    // Set event properties
                                    event_items.push(eventItem);
                                });
                            } else {

                                if(offTime.short_note && offTime.short_note != "" && offTime.short_note != "undefined"){
                                    title = offTime.short_note;
                                }
                                // If offTimes is not an array, treat it as a single off time object
                                var eventItem = {
                                    'title': title,
                                    'start': offDay.date + "T" + offTimes.open_time,
                                    'end': offDay.date + "T" + offTimes.close_time,
                                    'className': 'off-day-event fc-event-danger',
                                };

                                // Set event properties
                                event_items.push(eventItem);
                            }

                        } else {
                            // If no off time is provided, treat it as a full day off


                            if (typeof offDay.fullday_off_note === "undefined" || offDay.fullday_off_note === null || offDay.fullday_off_note === "") {
                                var fulldayoff_notetext = "";
                            } else {
                                var fulldayoff_notetext = ": " + offDay.fullday_off_note;
                            }

                            var eventItem = {
                                'title': 'Tag geschlossen ' + fulldayoff_notetext, // Full Day Off
                                'start': offDay.date,
                                'end': offDay.date,
                                'className': 'off-day-event fc-event-danger full-day-off',
                            };

                            // Set event properties
                            event_items.push(eventItem);
                        }
                    }

                var base_url = '{{ url('/') }}';
                var filtered_event_items_listMonth = event_items.filter(item => item.className !== 'off-day-event fc-event-danger');

                var calendar = new FullCalendar.Calendar(r, {
                    //schedulerLicenseKey: '<YOUR-LICENSE-KEY-GOES-HERE>',
                    //themeSystem: 'standard',
                    initialView: "dayGridMonth",
                    views: {
                        dayGridMonth: { buttonText: "Monat"},
                        timeGridWeek: { buttonText: "Woche"},
                        timeGridDay: { buttonText: "Tag"},
                        listMonth: {
                            buttonText: 'Buchungsliste',
                            //allDaySlot: false,
                        }
                    },
                    headerToolbar: {
                        left: "prev,next today",
                        center: "title",
                        right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth"
                    },
                    titleFormat: { // will produce something like "Tuesday, September 18, 2018"
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        //weekday: 'long'
                    },
                    height: 800,
                    contentHeight :1300,
                    //contentHeight: 780,
                    aspectRatio: 3,
                    nowIndicator: true,
                    now: o + "T09:25:00",
                    initialDate: o,
                    editable: true,
                    dayMaxEvents: true,
                    navLinks: true,
                    locale: 'de',
                    selectable: true,
                    selectAllow: function(select) {
                        return moment().diff(select.start, 'days') <= 0;
                    },
                    eventClickAllow: function(info) {
                        return moment().diff(info.event.start, 'days') <= 0;
                    },
                    events: event_items,

                    select: handleSelectOrEventClick,
                    eventClick: handleSelectOrCustomEventClick,
                    //eventClick: handleSelectOrEventClick2
                });


                function handleSelectOrEventClick(info) {
                    if (moment().diff(info.start, 'days') <= 0 && !tooltipOpen) {
                        var clickedDateFormatted = moment(info.start).format('YYYY-MM-DD');
                        console.log("ToolTip Open : " + tooltipOpen);
                        fetchOffTimeData(clickedDateFormatted);
                    }
                }

                /*function handleSelectOrEventClick2(info) {
                    if (moment().diff(info.event.start, 'days') <= 0) {
                        var clickedDateFormatted = moment(info.event.start).format('YYYY-MM-DD');
                        //alert(clickedDateFormatted);
                        fetchOffTimeData(clickedDateFormatted);
                    }
                }*/

                function handleSelectOrCustomEventClick(info) {
                    var tooltipOpen = true;
                    if (moment().diff(info.event.start, 'days') <= 0) {
                        var clickedDateFormatted = moment(info.event.start).format('YYYY-MM-DD');
                        var bookings = [];
                        var offTimes = [];
                        var fullDayOff = [];

                        event_items.forEach(function(event) {
                            if (moment(event.start).format('YYYY-MM-DD') === clickedDateFormatted) {
                                if (event.className.includes('active_booking')) {
                                    //bookings.push(event.title);
                                    bookings.push(`<a href="${event.booking_url}" target="_blank">(${moment(event.start).format('HH:mm')} - ${moment(event.end).format('HH:mm')}) ${event.title}</a>`);
                                } else if (event.className.includes('off-day-event')) {
                                    if (event.className.includes('full-day-off')) {
                                        fullDayOff.push(event.title);
                                    } else {
                                        offTimes.push('(' + moment(event.start).format('HH:mm') + ' - ' + moment(event.end).format('HH:mm') + ') <br>' +event.title);
                                    }
                                }
                            }
                        });

                        var closeBtn = '<button class="btn-tooltip-close"> X </button>';
                        var moreBtn = '<button class="btn-more">Add Event</button>';

                        // var closeBtn = '<button class="btn-tooltip-close" onclick="hideTooltip()"> X </button>';
                        //var moreBtn = '<button class="btn-more" onclick="addMoreEvent(event)">Add Event</button>';


                        if(fullDayOff.length > 0){
                            var tooltipContent = '<strong>Full Day Off:</strong><br>' + (fullDayOff.length > 0 ? fullDayOff.join('<br>') : 'No full day off');
                        }else{
                            if(bookings.length > 0 && offTimes.length > 0){
                                var tooltipContent = '<strong>Bookings:</strong><br>' + (bookings.length > 0 ? bookings.join('<br>') : 'No bookings') + '<br><br>';
                                tooltipContent += '<strong>Off Time:</strong><br>' + (offTimes.length > 0 ? offTimes.join('<br>') : 'No off time') + '<br><br>';
                            }
                            else if(bookings.length > 0){
                                var tooltipContent = '<strong>Bookings:</strong><br>' + (bookings.length > 0 ? bookings.join('<br>') : 'No bookings') + '<br><br>';

                            }
                            else if(offTimes.length > 0){
                                var tooltipContent = '<strong>Off Time:</strong><br>' + (offTimes.length > 0 ? offTimes.join('<br>') : 'No off time') + '<br><br>';
                            }
                        }


                        if (tooltip) {
                            //tooltip.hide();
                            tooltip.destroy();
                            var tooltipOpen = false;
                        }

                        tooltip = tippy(info.el, {
                            content: tooltipContent + closeBtn + moreBtn,
                            interactive: true,
                            allowHTML: true,
                            //theme: 'light-border',
                            theme: 'custom', // Use custom theme
                            trigger: 'manual',
                            placement: 'right-start'
                        });
                        tooltip.show();
                        var tooltipOpen = true;
                        // Prevent the select event from bubbling up
                        //event.stopPropagation();

                        // Add event listener for the 'click' event on the 'Add Event' button
                        var closeButton = document.querySelector('.btn-tooltip-close');
                        closeButton.addEventListener('click', function(event) {
                            tooltip.destroy();
                            var tooltipOpen = false;
                            // Close the modal
                            fetchOffTimeData(null);
                            //$('#kk_modal_new_category').modal('hide');
                            //addMoreEvent(info,clickedDateFormatted);
                        });

                        // Add event listener for the 'click' event on the 'Add Event' button
                        var addButton = document.querySelector('.btn-more');
                        addButton.addEventListener('click', function(event) {
                            tooltip.destroy();
                            var tooltipOpen = false;
                            fetchOffTimeData(clickedDateFormatted);
                            //addMoreEvent(info,clickedDateFormatted);
                        });
                    }
                }

               /* function addMoreEvent(info,selectedDate) {
                    // Prevent the default behavior of the button click event
                    event.preventDefault();
                    console.log(selectedDate);
                    // Fetch off-time data for the selected date
                    fetchOffTimeData(selectedDate);
                }*/


                function fetchOffTimeData(clickedDateFormatted) {
                    if(clickedDateFormatted && clickedDateFormatted != null) {
                        $.ajax({
                            type: "GET",
                            url: "{{ url('partner/get-off-time/') }}" + "?date=" + clickedDateFormatted,
                            success: function (data) {
                                $('#offDayForm')[0].reset();
                                $('.main_field_wrapper').html('');
                                $('#time_div').hide();
                                if (data.error || data.error == 'true') {
                                    $('#kk_modal_new_category').modal('show');
                                } else {
                                    var data = data.data;
                                    if (data.off_time == null || data.off_time == "undefined") {
                                        console.log(data.fullday_off_note);
                                        $('#off_type_id').val('full');
                                        var fulldayoffnote = data.fullday_off_note;
                                        if (typeof data.fullday_off_note === "undefined" || data.fullday_off_note === null || data.fullday_off_note === "") {
                                            fulldayoffnote = "";
                                        }
                                        $('#fullDayOffNoteId').val(fulldayoffnote);
                                        //appendFullDayOFFNoteFields(data.fullday_off_note);
                                        $('#offdaynote_div').show();
                                    } else {
                                        $('#off_type_id').val('duration');
                                        var timesArray = JSON.parse(data.off_time);
                                        $.each(timesArray, function (index, value) {
                                            var shortnote = "";
                                            if (value.short_note != "undefined") {
                                                shortnote = value.short_note;
                                            }
                                            appendOffTimeFields(value.open_time, value.close_time, shortnote);
                                        });
                                        $('#time_div').show();
                                    }

                                    $('#kk_modal_new_category').modal('show');
                                }
                            }
                        });

                        $('#click_date').val(clickedDateFormatted);
                    }
                }

                function appendOffTimeFields(startTime, endTime, shortNote) {
                    //console.log(shortNote);
                    if (typeof shortNote === "undefined" || shortNote === null || shortNote === "") {
                        shortNote = "";
                        //console.log(" Inside if " +shortNote);
                    }
                    //console.log(" outside if " +shortNote);
                    $('.main_field_wrapper').append(
                        '<div class="row mt-2 gx-2 align-items-center">' +
                        '<div class="col-sm-3 ps-0">' +
                        '<div class="form-group text-start">' +
                        '<label class="d-block common-label">@lang("Off Time Start")</label>' +
                        '<input type="text" name="off_time_start[]" class="form-control off_time_start flatpickr-input" readonly="readonly" value="' + startTime + '">' +
                        '<div class="help-block with-errors off_time_start-error"></div>' +
                        '</div>' +
                        '</div>' +
                        '<div class="col-sm-3 ps-0">' +
                        '<div class="form-group">' +
                        '<label class="d-block common-label">@lang("Off Time End")</label>' +
                        '<input type="text" name="off_time_end[]" class="form-control off_time_end flatpickr-input" readonly="readonly" value="' + endTime + '">' +
                        '<div class="help-block with-errors off_time_end-error"></div>' +
                        '</div>' +
                        '</div>' +
                        '<div class="col-sm-5 pe-0">' +
                        '<div class="form-group">' +
                        '<label class="d-block common-label">@lang("Short Note")</label>' +
                        '<input type="text" name="short_note[]" class="form-control additional_field" value="' + shortNote + '">' +
                        '</div>' +
                        '</div>' +
                        '<a href="javascript:void(0);" class="remove_main_button col-sm-1" title="Remove field"><img class="mt-2" src="{{asset('frontend/images/remove-icon.png')}}" alt="Remove"></a>' +
                        '</div>'
                    );

                }

                $(document).ready(function() {
                    initFlatpickr();
                    $('#off_type_id').on('change', function() {
                        if (this.value == 'duration') {
                            $("#time_div").show();
                            $(".main_field_wrapper").show();
                            $("#offdaynote_div").hide();
                            //$(".offday_field_wrapper").hide();

                        } else if (this.value == 'full') {
                            $("#time_div").hide();
                            $(".main_field_wrapper").hide();
                            $("#offdaynote_div").show();
                            //$(".offday_field_wrapper").show();

                        } else if (this.value == 'reset_date') {
                            $(".main_field_wrapper").hide();
                            $("#time_div").hide();
                            $("#offdaynote_div").hide();
                            //$(".offday_field_wrapper").hide();
                        }
                    });

                    $('.add_main_button').click(function() {
                        appendOffTimeFields('', '');
                        initFlatpickr();
                    });

                    $('.main_field_wrapper').on('click', '.remove_main_button', function(e) {
                        e.preventDefault();
                        $(this).closest('.row').remove();
                        if ($('.main_field_wrapper').is(':empty')) {
                            $('#off_type_id').val('reset_date');
                            $('#time_div').hide();
                        }
                    });
                    $('#offDayForm').on('submit', handleSubmit);

                    $('.fc-agendaDay-button').click(function(){$("#schedule_container").css('min-width',$('.fc-resource-cell').length*125);});
                });

                function initFlatpickr() {
                    $('.off_time_start, .off_time_end').flatpickr({
                        enableTime: true,
                        noCalendar: true,
                        time_24hr: true,
                        dateFormat: "H:i",
                    });
                }

                function handleSubmit(e) {
                    e.preventDefault();
                    $('.with-errors').text('');
                    $('.indicator-label').hide();
                    $('.indicator-progress').show();
                    $('#kk_off_day_submit').attr('disabled', true);

                    var formData = new FormData(this);
                    $.ajax({
                        type: "POST",
                        url: "{{ url('partner/off-day-time/save') }}",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function(data) {
                            if (data.success == false || data.success == "false") {
                                var arr = Object.keys(data.errors);
                                var arr_val = Object.values(data.errors);
                                for (var i = 0; i < arr.length; i++) {
                                    var alertBox = '<div class="alert alert-danger" alert-dismissable">' + arr_val[i][0] + '</div>';
                                    $('#offDayForm').find('.messages').html(alertBox).show();
                                }
                            } else if (data.error || data.error == 'true') {
                                var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data.message + '</div>';
                                $('#offDayForm').find('.messages').html(alertBox).show();
                            } else {
                                Swal.fire({
                                    text: data.message,
                                    icon: "success",
                                    buttonsStyling: false,
                                    confirmButtonText: "{{ __('Ok, verstanden!') }}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary"
                                    }
                                }).then(function() {
                                    location.reload();
                                });
                            }
                            $('.indicator-label').show();
                            $('.indicator-progress').hide();
                            $('#kk_off_day_submit').removeAttr('disabled');
                        }
                    });
                }

                calendar.render();
            }
        });

    }


    </script>

<script src="{{asset('frontend/js/bootstrap-datepicker.js')}}"></script>
<script>
    // multiple date picker
    var lang="{{ app()->getLocale() }}";

    $('#multiples_day_off_popup').on('shown.bs.modal', function () {
        $('.date').datepicker({
            multidate: true,
            format: 'yyyy-mm-dd',
            language: lang,
            startDate: '+0d'
        }).datepicker('show');

        // Resize the calendar
        $('.datepicker').css({
            'max-width': '50%', // Set maximum width to 100%
            'height': 'auto'     // Set height to auto to adjust based on content
        });
    });




        $('.day_off_btn').click(function() {
            //console.log('Button clicked');
            //var lang="{{ app()->getLocale() }}" ;
            //alert(lang);
            $('#multiples_day_off_popup').modal('show');
        });

        $('.multiples_day_off_popup_close_btn').click(function() {
            //console.log('Button clicked');
            $('#multiples_day_off_popup').modal('hide');
        });

        /*$('#multiples_day_off_popup').on('shown.bs.modal', function () {
        // $('.date').datepicker('show');
        $('.date').datepicker({
        multidate: true,
        format: 'yyyy-mm-dd',
        language:lang,
        // language: 'de' // Set the language option to 'de' for German
        }).datepicker('show');
        });*/


    </script>

<script>


/*
// old code

var calendar = new FullCalendar.Calendar(r, {
headerToolbar: {
left: "prev,next today",
center: "title",
right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth"
},
height: 800,
contentHeight: 780,
aspectRatio: 3,
nowIndicator: true,
now: o + "T09:25:00",
initialView: "dayGridMonth",
initialDate: o,
editable: true,
dayMaxEvents: !0,
navLinks: !0,
locale: 'de',
//editable: true,
selectable: true,
selectAllow: function(select) {
return moment().diff(select.start, 'days') <= 0
},

events: event_items,
views: {
dayGridMonth: {
buttonText: "Monat"
},
timeGridWeek: {
buttonText: "Woche"
},
timeGridDay: {
buttonText: "Tag",
},
// listView: {
//     buttonText: "Liste",
//
// }
},

select: function(info) {
// Check if the selected date is in the past
if (moment().diff(info.start, 'days') <= 0) {

var clickedDateFormatted = moment(info.start).format('YYYY-MM-DD');
alert(clickedDateFormatted);
$("#kk_modal_new_category").trigger('reset')
// $('#kk_modal_new_category')[0].reset();
$.ajax({
type: "GET",
url: "{{ url('partner/get-off-time/') }}"+"?date="+clickedDateFormatted,
success: function(data) {
$('#offDayForm')[0].reset();
$('.main_field_wrapper').html('');
$('#time_div').hide();
if (data.error || data.error == 'true') {
$('#kk_modal_new_category').modal('show');
} else {
var data = data.data;
if (data.off_time == null){
$('#off_type_id').val('full');
// $('#time_div').hide();
}else{
$('#off_type_id').val('duration');
// Parse the JSON string to an array
var timesArray = JSON.parse(data.off_time);
// Loop through each object in the array
$.each(timesArray, function(index, value) {
// Append the HTML for each set of start and end times
$('.main_field_wrapper').append(
'<div class="row mt-2 gx-2 align-items-center">' +
    '<div class="col-sm-3 ps-0">' +
        '<div class="form-group text-start">' +
            '<label class="d-block common-label">@lang("Off Time Start")</label>' +
            '<input type="text" name="off_time_start[]" class="form-control off_time_start flatpickr-input" readonly="readonly" value="' + value.open_time + '">' +
            '<div class="help-block with-errors off_time_start-error"></div>' +
            '</div>' +
        '</div>' +
    '<div class="col-sm-3 ps-0">' +
        '<div class="form-group">' +
            '<label class="d-block common-label">@lang("Off Time End")</label>' +
            '<input type="text" name="off_time_end[]" class="form-control off_time_end flatpickr-input" readonly="readonly" value="' + value.close_time + '">' +
            '<div class="help-block with-errors off_time_end-error"></div>' +
            '</div>' +
        '</div>' +
    '<div class="col-sm-5 pe-0">' +
        '<div class="form-group">' +
            '<label class="d-block common-label">@lang("Short Note")</label>' +
            '<input type="text" name="short_note[]" class="form-control additional_field" value="' + value.short_note + '">' +
            '</div>' +
        '</div>' +
    '<a href="javascript:void(0);" class="remove_main_button col-sm-1" title="Remove field"><img class="mt-2" src="{{asset('frontend/images/remove-icon.png')}}" alt="Remove"></a>' +
    '</div>'
);


});
$('#time_div').show();
}
$('#kk_modal_new_category').modal('show');
}
}
});
// Set the value of the hidden input field
$('#click_date').val(clickedDateFormatted);

const flatpickr = window.flatpickr;

$(document).ready(function() {

// Initialize Flatpickr for "off time start" inputs
$('.off_time_start').flatpickr({
enableTime: true,
noCalendar: true,
time_24hr: true,
dateFormat: "H:i",
});

// Initialize Flatpickr for "off time end" inputs
$('.off_time_end').flatpickr({
enableTime: true,
noCalendar: true,
time_24hr: true,
dateFormat: "H:i",
});

$('#off_type_id').on('change', function() {
if (this.value == 'duration') {
$("#time_div").show();
$(".main_field_wrapper").show();
} else if(this.value == 'reset_date') {
$(".main_field_wrapper").hide();
$("#time_div").hide();
}else{

}
});

// Maximum number of main fields
var maxField = 100;
var wrapper = $('.main_field_wrapper');
var addMainButton = $('.add_main_button');
// Event handler for adding main fields
$(addMainButton).unbind('click').click(function() {
var fieldHTML = '<div class="row mt-2 gx-2 align-items-center">';
    fieldHTML += '  <div class="col-sm-3 ps-0">';
        fieldHTML += '      <div class="form-group text-start">';
            fieldHTML += '           <label class="d-block common-label">{{__('Off Time Start')}}</label>';
            fieldHTML += '           <input type="text" name="off_time_start[]" class="form-control off_time_start">';
            fieldHTML += '           <div class="help-block with-errors off_time_start-error"></div>';
            fieldHTML += '      </div>';
        fieldHTML += '   </div>';
    fieldHTML += '   <div class="col-sm-3 pe-0">';
        fieldHTML += '      <div class="form-group">';
            fieldHTML += '         <label class="d-block common-label">{{__('Off Time End')}}</label>';
            fieldHTML += '         <input type="text" name="off_time_end[]" class="form-control off_time_end">';
            fieldHTML += '          <div class="help-block with-errors off_time_end-error"></div>';
            fieldHTML += '      </div>';
        fieldHTML += '   </div>';
    fieldHTML += '   <div class="col-sm-5 pe-0">';
        fieldHTML += '      <div class="form-group">';
            fieldHTML += '         <label class="d-block common-label">{{__('Short Note')}}</label>';
            fieldHTML += '         <input type="text" name="short_note[]" class="form-control short_note">';
            fieldHTML += '          <div class="help-block with-errors short_note-error"></div>';
            fieldHTML += '      </div>';
        fieldHTML += '   </div>';
    fieldHTML += '  <a href="javascript:void(0);" class="remove_main_button col-sm-1" title="Remove field"><img class="mt-2" src="{{asset('frontend/images/remove-icon.png')}}" alt="Remove"/></a>';
    fieldHTML += '  </div>';

$('.main_field_wrapper').append(fieldHTML);

// Initialize Flatpickr for newly added elements
var newElements = $(wrapper).find('.off_time_start').last();
newElements.flatpickr({
enableTime: true,
noCalendar: true,
time_24hr: true,
dateFormat: "H:i",
});
var newElementstest = $(wrapper).find('.off_time_end').last();
newElementstest.flatpickr({
enableTime: true,
noCalendar: true,
time_24hr: true,
dateFormat: "H:i",
});
});

// Event handler for removing main fields
$(wrapper).on('click', '.remove_main_button', function(e) {
e.preventDefault();
// Find the closest parent row of the clicked remove button
var row = $(this).closest('.row');
$(this).closest('.row').remove();

if ($('.main_field_wrapper').is(':empty')) {
$('#off_type_id').val('reset_date'); // Change to the desired option value
$('#time_div').hide();
}
});

// Handle form submission
$('#offDayForm').on('submit', function(e) {
e.preventDefault()
$('.with-errors').text('')
$('.indicator-label').hide()
$('.indicator-progress').show()
$('#kk_off_day_submit').attr('disabled', 'true')

var formData = new FormData(this);
$.ajax({
type: "POST",
url: "{{ url('partner/off-day-time/save') }}",
data: formData,
cache: false,
contentType: false,
processData: false,
success: function(data) {
if (data.success == false || data.success == "false") {
var arr = Object.keys(data.errors);
var arr_val = Object.values(data.errors);
for (var i = 0; i < arr.length; i++) {
var alertBox = '<div class="alert alert-danger" alert-dismissable">' + arr_val[i][0] + '</div>';
$('#offDayForm').find('.messages').html(alertBox).show();
}
} else if (data.error || data.error == 'true') {
var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
.message + '</div>';
$('#offDayForm').find('.messages').html(alertBox).show();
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
//refresh page
location.reload();
}))
tooltip.hide();
}
$('.indicator-label').show()
$('.indicator-progress').hide()
$('#kk_off_day_submit').removeAttr('disabled')

}
});
})
});

}
},

eventClick : function(info) {
// Check if the selected date is in the past
// alert(clickedDateFormatted);
if (moment().diff(info.event.start, 'days') <= 0) {
var clickedDateFormatted = moment(info.event.start).format('YYYY-MM-DD');
//alert(clickedDateFormatted);
$("#kk_modal_new_category").trigger('reset')
// $('#kk_modal_new_category')[0].reset();
$.ajax({
type: "GET",
url: "{{ url('partner/get-off-time/') }}"+"?date="+clickedDateFormatted,
success: function(data) {
$('#offDayForm')[0].reset();
$('.main_field_wrapper').html('');
$('#time_div').hide();
if (data.error || data.error == 'true') {
$('#kk_modal_new_category').modal('show');
} else {
var data = data.data;
if (data.off_time == null){
$('#off_type_id').val('full');
// $('#time_div').hide();
}else{
$('#off_type_id').val('duration');
// Parse the JSON string to an array
var timesArray = JSON.parse(data.off_time);
// Loop through each object in the array
$.each(timesArray, function(index, value) {

$('.main_field_wrapper').append(
'<div class="row mt-2 gx-2 align-items-center">' +
    '<div class="col-sm-3 ps-0">' +
        '<div class="form-group text-start">' +
            '<label class="d-block common-label">@lang("Off Time Start")</label>' +
            '<input type="text" name="off_time_start[]" class="form-control off_time_start flatpickr-input" readonly="readonly" value="' + value.open_time + '">' +
            '<div class="help-block with-errors off_time_start-error"></div>' +
            '</div>' +
        '</div>' +
    '<div class="col-sm-3 ps-0">' +
        '<div class="form-group">' +
            '<label class="d-block common-label">@lang("Off Time End")</label>' +
            '<input type="text" name="off_time_end[]" class="form-control off_time_end flatpickr-input" readonly="readonly" value="' + value.close_time + '">' +
            '<div class="help-block with-errors off_time_end-error"></div>' +
            '</div>' +
        '</div>' +
    '<div class="col-sm-5 pe-0">' +
        '<div class="form-group">' +
            '<label class="d-block common-label">@lang("Short Note")</label>' +
            '<input type="text" name="short_note[]" class="form-control additional_field" value="' + value.short_note + '">' +
            '</div>' +
        '</div>' +
    '<a href="javascript:void(0);" class="remove_main_button col-sm-1" title="Remove field"><img class="mt-2" src="{{asset('frontend/images/remove-icon.png')}}" alt="Remove"></a>' +
    '</div>'
);

});
$('#time_div').show();
}
$('#kk_modal_new_category').modal('show');
}
}
});
// Set the value of the hidden input field
$('#click_date').val(clickedDateFormatted);

const flatpickr = window.flatpickr;

$(document).ready(function() {

// Initialize Flatpickr for "off time start" inputs
$('.off_time_start').flatpickr({
enableTime: true,
noCalendar: true,
time_24hr: true,
dateFormat: "H:i",
});

// Initialize Flatpickr for "off time end" inputs
$('.off_time_end').flatpickr({
enableTime: true,
noCalendar: true,
time_24hr: true,
dateFormat: "H:i",
});

$('#off_type_id').on('change', function() {
if (this.value == 'duration') {
$("#time_div").show();
$(".main_field_wrapper").show();
} else if(this.value == 'reset_date') {
$(".main_field_wrapper").hide();
$("#time_div").hide();
}else{

}
});

// Maximum number of main fields
var maxField = 100;
var wrapper = $('.main_field_wrapper');
var addMainButton = $('.add_main_button');
// Event handler for adding main fields
$(addMainButton).unbind('click').click(function() {
var fieldHTML = '<div class="row mt-2 gx-2 align-items-center">';
    fieldHTML += '  <div class="col-sm-3 ps-0">';
        fieldHTML += '      <div class="form-group text-start">';
            fieldHTML += '           <label class="d-block common-label">{{__('Off Time Start')}}</label>';
            fieldHTML += '           <input type="text" name="off_time_start[]" class="form-control off_time_start">';
            fieldHTML += '           <div class="help-block with-errors off_time_start-error"></div>';
            fieldHTML += '      </div>';
        fieldHTML += '   </div>';
    fieldHTML += '   <div class="col-sm-3 pe-0">';
        fieldHTML += '      <div class="form-group">';
            fieldHTML += '         <label class="d-block common-label">{{__('Off Time End')}}</label>';
            fieldHTML += '         <input type="text" name="off_time_end[]" class="form-control off_time_end">';
            fieldHTML += '          <div class="help-block with-errors off_time_end-error"></div>';
            fieldHTML += '      </div>';
        fieldHTML += '   </div>';
    fieldHTML += '   <div class="col-sm-5 pe-0">';
        fieldHTML += '      <div class="form-group">';
            fieldHTML += '         <label class="d-block common-label">{{__('Short Note')}}</label>';
            fieldHTML += '         <input type="text" name="short_note[]" class="form-control short_note">';
            fieldHTML += '          <div class="help-block with-errors short_note-error"></div>';
            fieldHTML += '      </div>';
        fieldHTML += '   </div>';
    fieldHTML += '  <a href="javascript:void(0);" class="remove_main_button col-sm-2" title="Remove field"><img class="mt-2" src="{{asset('frontend/images/remove-icon.png')}}" alt="Remove"/></a>';
    fieldHTML += '  </div>';

$('.main_field_wrapper').append(fieldHTML);


// Initialize Flatpickr for newly added elements
var newElements = $(wrapper).find('.off_time_start').last();
newElements.flatpickr({
enableTime: true,
noCalendar: true,
time_24hr: true,
dateFormat: "H:i",
});
var newElementstest = $(wrapper).find('.off_time_end').last();
newElementstest.flatpickr({
enableTime: true,
noCalendar: true,
time_24hr: true,
dateFormat: "H:i",
});
});

// Event handler for removing main fields
$(wrapper).on('click', '.remove_main_button', function(e) {
e.preventDefault();
// Find the closest parent row of the clicked remove button
var row = $(this).closest('.row');
$(this).closest('.row').remove();

if ($('.main_field_wrapper').is(':empty')) {
$('#off_type_id').val('reset_date'); // Change to the desired option value
$('#time_div').hide();
}
});

// Handle form submission
$('#offDayForm').on('submit', function(e) {
e.preventDefault()
$('.with-errors').text('')
$('.indicator-label').hide()
$('.indicator-progress').show()
$('#kk_off_day_submit').attr('disabled', 'true')

var formData = new FormData(this);
$.ajax({
type: "POST",
url: "{{ url('partner/off-day-time/save') }}",
data: formData,
cache: false,
contentType: false,
processData: false,
success: function(data) {
if (data.success == false || data.success == "false") {
var arr = Object.keys(data.errors);
var arr_val = Object.values(data.errors);
for (var i = 0; i < arr.length; i++) {
var alertBox = '<div class="alert alert-danger" alert-dismissable">' + arr_val[i][0] + '</div>';
$('#offDayForm').find('.messages').html(alertBox).show();
}
} else if (data.error || data.error == 'true') {
var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
.message + '</div>';
$('#offDayForm').find('.messages').html(alertBox).show();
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
//refresh page
location.reload();
}))
tooltip.hide();
}
$('.indicator-label').show()
$('.indicator-progress').hide()
$('#kk_off_day_submit').removeAttr('disabled')

}
});
})
});

}
},
});

calendar.render();

}
});

}

*/

</script>










@endpush

