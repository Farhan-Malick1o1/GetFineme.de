<style>
    .fc-h-event .fc-event-title {
        display: inline-block;
        vertical-align: top;
        left: 0;
        right: 0;
        /* max-width: 100%; */
        overflow: hidden;
    }
</style>
@extends('user.layout')
@section('title', __('Partner Dashboard'))
@section('content')
    {{--    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap-datepicker.css') }}"> --}}
    <style>
        .fc-event.off-day-event .fc-event-title {
            font-size: 10px;
            display: inline-block;
            /* Make sure the text is in a single line */
        }

        /* Scrollbar styles for WebKit browsers */
        .fc-event.off-day-event {
            max-width: 100%;
            overflow: auto;
            /* Ensure scrolling is enabled */
            white-space: nowrap;
            /* Prevent text from wrapping */
            scrollbar-width: thin;
        }

        .fc-event.off-day-event::-webkit-scrollbar {
            height: 8px;
            /* Set height for horizontal scrollbar */
        }

        .fc-event.off-day-event::-webkit-scrollbar-track {
            background: #f1f1f1;
            /* Background color of the scrollbar track */
        }

        .fc-event.off-day-event::-webkit-scrollbar-thumb {
            background: #888;
            /* Color of the scrollbar handle */
            border-radius: 10px;
            /* Round the edges of the scrollbar handle */
        }

        .fc-event.off-day-event::-webkit-scrollbar-thumb:hover {
            background: #555;
            /* Darker color when hovering over the scrollbar handle */
        }

        .fc .highlight a.fc-daygrid-day-top {
            color: #fff !important;
        }

        /* Define a new CSS class with red color */

        .fc-event-danger {
            /* color: #721c24;  Text color */
            color: #FFFFFF !important;
            background-color: #f1416c !important;
            /* Background color */
            border-color: #f1416c;
            /* Border color */
        }

        .flatpickr-calendar {
            width: 165.875px;
        }

        /* Custom Tippy theme */

        .tippy-box[data-theme~='custom'] {
            max-width: 500px;
            /* Set max-width */
            width: 500px;
            /* Set width */
            height: auto;
            /* Allow the height to be determined by the content */
            padding: 10px;
            /* Add some padding */
            font-size: 14px;
            /* Set font size */
        }

        .tippy-content {
            overflow: auto;
            /* Enable scroll if content exceeds height */
            background-color: #666;
            /* Customize background color */
            color: #fff;
            /* Customize text color */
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
            box-shadow: 0 0 2px rgba(0, 0, 0, 0.5);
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

        .tooltip-header {
            text-align: right;
        }

        .tooltip-header span {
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

        .tooltip-body lable.title-label {
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
            color: #000;
            padding: 0px;
        }

        .tooltip-body lable.common-label {
            text-align: start;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
            color: #000;
            padding: 0px;
        }

        .tooltip-body label.common-label {
            text-align: start;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
            color: #000;
            padding: 0px;
        }

        .tooltip-body .row {
            margin: 0px 0px;
        }

        .tooltip-body select {
            padding: 8px 8px;
            font-size: 13px;
            color: #000;
            font-weight: 500;
        }

        .tooltip .tooltip-arrow::before {
            display: none;
        }

        .tooltipBtn {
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


        .dropbtn {
            /*background-color: #4CAF50;*/
            color: white;
            padding: 12px;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #ca9e3f;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #e9edf1
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown:hover .dropbtn {
            background-color: #e9edf1;
        }

        .datepicker .datepicker-dropdown .dropdown-menu .datepicker-orient-left .datepicker-orient-top {
            top: 854.219px;
            left: 119px
        }
    </style>

    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Row-->
          
            <!--end::Row-->

            <div class="g-5 gx-xxl-8">
                @include('includes.partner.scale')
            </div>

            <!--begin::Row-->
            {{-- <div class="g-5 gx-xxl-8">
            </div>
            <div class="g-5 gx-xxl-8">
                <div class="card p-4">
                    <h4 class="mb-4">Interaction Stats</h4>
                    <div class="table-responsive custom-table-wrapper" style="width: 100%">
                        <table class="table align-middle table-row-dashed fs-6 gy-5">
                            <thead class="d-none d-md-table-header-group-custom">
                                <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                    <th>Land</th>
                                    <th>Stadt</th>
                                    <th>Partnername</th>
                                    <th>Impressionen</th>
                                    <th>Besuche</th>
                                    <th>Interaktionen</th>
                                    <th>Anruf</th>
                                    <th>WhatsApp</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats as $stat)
                                    <tr class="d-block d-md-table-row custom-mobile-row">
                                        <td data-label="Land">{{ $stat->country ?? '-' }}</td>
                                        <td data-label="Stadt">{{ $stat->city ?? '-' }}</td>
                                        <td data-label="Partnername">{{ $stat->shop_name ?? '-'  }}</td>
                                        <td data-label="Impressionen">{{ $stat->impressions }}</td>
                                        <td data-label="Besuche">{{ $stat->visits ?? '-' }}</td>
                                        <td data-label="Interaktionen">{{ $stat->call_count + $stat->whatsapp_count }}</td>
                                        <td data-label="Anruf">{{ $stat->call_count ?? '-' }}</td>
                                        <td data-label="WhatsApp">{{ $stat->whatsapp_count ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <style>
                @media (max-width: 767.98px) {
                    .custom-mobile-row {
                        display: flex;
                        flex-direction: column;
                        margin-bottom: 8px;
                        padding: 8px;
                        border: 1px solid #dee2e6;
                        border-radius: 6px;
                    }
            
                    .custom-mobile-row td {
                        display: flex;
                        justify-content: space-between;
                        padding: 4px 0;
                        border: none !important;
                    }
            
                    .custom-mobile-row td::before {
                        content: attr(data-label);
                        font-weight: 600;
                        color: #6c757d;
                        margin-right: 8px;
                    }
            
                    .table-responsive {
                        overflow-x: hidden;
                    }
            
                    .card {
                        padding: 16px !important;
                    }
                }
            
                /* ✅ Custom fix for desktop thead visibility */
                @media (min-width: 768px) {
                    .d-md-table-header-group-custom {
                        display: table-header-group !important;
                    }
                }
            </style> --}}

            <div class="d-flex flex-wrap align-items-center mb-4 mt-4">
                <h4>Interaktionsstatistik</h4>
                {{-- <input type="text" id="searchInput" class="form-control w-200px me-3" style="font-size:11px" placeholder="Filter lines..." />
            
                <div class="d-flex flex-wrap gap-2 ms-auto">
                    <select id="interactionsFilter" class="form-select" style="font-size:11px;width: 120px;">
                        <option value="">Interactions</option>
                        <option value="0">0</option>
                        <option value="1">1+</option>
                        <option value="5">5+</option>
                    </select>
            
                    <select id="countryFilter" class="form-select" style="font-size:11px;width: 120px;">
                        <option value="">Country</option>
                        @foreach($stats->pluck('country')->unique() as $country)
                            <option value="{{ $country }}">{{ $country }}</option>
                        @endforeach
                    </select>
            
                    <select id="cityFilter" class="form-select" style="font-size:11px;width: 120px;">
                        <option value="">City</option>
                        @foreach($stats->pluck('city')->unique() as $city)
                            <option value="{{ $city }}">{{ $city }}</option>
                        @endforeach
                    </select>
            
                    <input type="date" id="fromDate" class="form-control" style="font-size:11px;width: 120px;" />
                    <input type="date" id="toDate" class="form-control" style="font-size:11px;width: 120px;" />
                </div> --}}
            </div>
            
            
            <div class="table-responsive">
                <table id="dataTable" class="table align-middle table-row-dashed fs-6 gy-5">
                    <style>
                        .dtr-title{
                            display: block !important;
                        }
                    </style>
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                            <th>ID</th>
                            <th>Land</th>
                            <th>Stadt</th>
                            <th>Partnername</th>
                            <th>Impressionen</th>
                            <th>Besuche</th>
                            <th>Interaktionen</th>
                            <th>Anruf</th>
                            <th>WhatsApp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats as $stat)
                            <tr>
                                <td>{{ $stat->id ?? '-' }}</td>
                                <td>{{ $stat->country ?? '-' }}</td>
                                <td>{{ $stat->city ?? '-' }}</td>
                                <td>{{ $stat->shop_name ?? '-'  }}</td>
                                <td>{{ $stat->impressions ?? 0 }}</td>
                                <td>{{ $stat->visits ?? '-' }}</td>
                                <td>{{ $stat->call_count + $stat->whatsapp_count }}</td>
                                <td>{{ $stat->call_count ?? '-' }}</td>
                                <td>{{ $stat->whatsapp_count ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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
                    <!--begin:Form-->
                    <form id="offDayForm">
                        <div class="messages"></div>
                        @csrf
                        <div class="tooltip-body">
                            <div class="row">
                                <input type="hidden" id="click_date" name="date">
                                <lable class="title-label" style="text-align:left;"> @lang('Set Off Type') :</lable>
                                <select class="" name="off_type" id="off_type_id"
                                    style="background: transparent; border: 1px solid rgba(0,0,0,0.6); border-radius: 8px">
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
                                    <a href="javascript:void(0);" class="add_main_button col-sm-2" title="Add field"><img
                                            class="mt-2" src="{{ asset('frontend/images/add-icon.png') }}"></a>
                                </div>
                            </div>
                            <div class="" id="offdaynote_div" style="display:none;">
                                <div class="row mt-2 gx-2 align-items-center">
                                    <div class="col-sm-6 pe-0">
                                        <div class="form-group">
                                            <label class="d-block common-label">@lang('Short Note')</label>
                                            <textarea id="fullDayOffNoteId" class="form-control fullday_off_note_field" name="fullday_off_note"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <button type="submit" id="kk_off_day_submit" class="tooltipBtn">
                                    <span class="indicator-label">@lang('Submit')</span>
                                    <span class="indicator-progress">@lang('Please wait...')<span
                                            class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
    <div class="modal fade" style="top: -141px;" id="multiples_day_off_popup" tabindex="-1" role="dialog"
        aria-labelledby="multiples_day_off_popupTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="multiples_day_off_popup_close_btn ms-auto" data-dismiss="modal"
                        aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                transform="rotate(-45 6 17.3137)" fill="black"></rect>
                            <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                transform="rotate(45 7.41422 6)" fill="black"></rect>
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="offDaysForm" method="POST" action="{{ route('partner.off-days') }}"
                        class="form fv-plugins-bootstrap5 fv-plugins-framework">
                        @csrf
                        <div class="multiple_date_select w-100">
                            <h3>@lang('Select Off Dates')</h3>

                            @foreach ($fulloffDays as $date)
                                <span class="mt-3 badge bg-secondary me-2 text-dark">
                                    {{ $date->date }}
                                </span>
                            @endforeach

                            <input type="text" name="off_days" autocomplete="off" required="" readonly
                                class="form-control date mt-3"
                                value="@foreach ($fulloffDays as $date){{ $date->date }} @if (!$loop->last) , @endif @endforeach" />
                        </div>
                        <div class=" mt-4 text-end">
                            <button type="button" class="btn btn-primary" id="kt_account_profile_details_submit">
                                @lang('Save Changes')
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!--end::Modal - New Product/Service-->

    <div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-header">
                        <div>
                            <h6 class="modal-title titleH5" id="eventModalLabel">@lang('Termininformation')</h6>
                        </div>
                        <div class="text-center">
                            <button type="button" class="btn btn-primary addEventButtonStyle"
                                id="addEventButton">@lang('Abwesenheiten verwalten')</button>
                        </div>
                    </div>
                    <style>
                        @media only screen and (max-width: 600px) {
                            .titleH5 {
                                font-size: 11px
                                    /* display: block; */
                            }

                            .addEventButtonStyle {
                                font-size: 10px;
                                margin-left: 15px;
                            }
                        }
                    </style>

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
                    {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button> --}}
                </div>

                <div class="modal-body text-break" id="modalBodyContent">
                    <!-- Event details will be populated here -->
                </div>
                {{-- <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="addEventButton">Add Event</button>
                </div> --}}
            </div>
        </div>
    </div>


@endsection

@push('script')
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> --}}
    {{--        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> --}}


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var submitButton = document.getElementById('kt_account_profile_details_submit');
            var offDaysForm = document.getElementById('offDaysForm');

            submitButton.addEventListener('click', function() {
                // Disable the button to prevent multiple submissions
                submitButton.setAttribute('disabled', 'disabled');

                // Fetch form data
                var formData = new FormData(offDaysForm);
                // console.log('Form Data:', [...formData .entries()]); // Log form data to check what is being sent

                // AJAX request
                fetch('{{ route('partner.off-days') }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest', // Ensure the request is identified as an AJAX request
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content') // Include CSRF token
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(errorData => {
                                throw new Error(errorData.error || 'Error processing request');
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Handle success response
                        // console.log(data);

                        Swal.fire({
                            text: data.message, // Use the message from the server
                            icon: 'success',
                            buttonsStyling: false,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: 'btn fw-bold btn-primary'
                            },
                            timer: 3000, // Show alert for 3 seconds
                            timerProgressBar: true, // Optional: Show a progress bar indicating the timer
                        }).then(() => {
                            // Refresh the page after the alert closes
                            location.reload();
                        });

                        // Close the modal
                        var modalElement = document.querySelector(
                            '.modal'); // Adjust selector if necessary
                        var modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) {
                            modal.hide();
                        }

                        // Optionally, you can redirect or update UI here
                    })
                    .catch(error => {
                        // Handle error response
                        // console.error('Error:', error);
                        Swal.fire({
                            text: error.message || 'Error processing request',
                            icon: 'error',
                            buttonsStyling: false,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: 'btn fw-bold btn-primary'
                            }
                        });
                    })
                    .finally(() => {
                        // Re-enable the button
                        submitButton.removeAttribute('disabled');
                    });
            });
        });
    </script>
    <script>
          $(document).ready(function () {
        var table = $('#dataTable').DataTable({
            language: {
                url: "{{ asset('/datatable.de.json') }}"
            },
            responsive: true,
            pageLength: 25,
            order: [[0, 'desc']], // Order by ID desc
        });

        // Global search
        $('#searchInput').on('keyup', function () {
            table.search(this.value).draw();
        });

        // Filter by interactions
        $('#interactionsFilter').on('change', function () {
            let val = this.value;
            
            if (val === "0") {
                // show rows with exactly 0
                table.column(6).search('^0$', true, false).draw();
            } else if (val === "1") {
                // show rows with 1 or more
                table.column(6).search('^[1-9][0-9]*$', true, false).draw();
            } else if (val === "5") {
                // show rows with 5 or more
                table.column(6).search('^([5-9]|[1-9][0-9]+)$', true, false).draw();
            } else {
                table.column(6).search('').draw(); // reset filter
            }
        });


        // Filter by country
        $('#countryFilter').on('change', function () {
            table.column(1).search(this.value).draw();
        });

        // Filter by city
        $('#cityFilter').on('change', function () {
            table.column(2).search(this.value).draw();
        });

        // Date filter logic
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            let from = $('#fromDate').val();
            let to = $('#toDate').val();
            let dateStr = data[0]; // change if you use a real date column

            if (!from && !to) return true;

            let date = new Date(dateStr);
            if (from && date < new Date(from)) return false;
            if (to && date > new Date(to)) return false;

            return true;
        });

        $('#fromDate, #toDate').on('change', function () {
            table.draw();
        });
    });
    </script>
    <script src="{{ asset('frontend/js/bootstrap-datepicker.js') }}"></script>

    {{-- <script src="{{ asset('frontend/js/locales/bootstrap-datepicker.de.js') }}"></script> --}}
    <script>
        //$(document).ready(function () {
        var lang = "{{ app()->getLocale() }}";
        //console.log(lang);
        if (typeof lang === "undefined" || lang === "") {
            lang = "de";
        }


        $('#multiples_day_off_popup').on('shown.bs.modal', function() {
            // console.log("Language :" + lang);
            $('.date').datepicker({
                multidate: true,
                format: 'yyyy-mm-dd',
                language: lang,
                startDate: '+0d'
            }).datepicker('show');

            // Resize the calendar
            $('.datepicker').css({
                'max-width': '50%', // Set maximum width to 100%
                'height': 'auto' // Set height to auto to adjust based on content
            });
            setTimeout(fixDayText, 500);

        });

        function fixDayText() {
            $('.datepicker .day').each(function() {

                if ($(this).text() == '8th') {
                    $(this).addClass('notranslate');
                    $(this).text('8');


                }
            });
        }
        setTimeout(function() {

            $('.fc-daygrid-day-number').each(function() {

                if ($(this).text() == '8th') {
                    $(this).addClass('notranslate');
                    $(this).text('8');
                }
            });
        }, 2000);

        $('.date').on('changeMonth', function(event) {
            setTimeout(fixDayText, 500);
        });

        // Listen for date change events
        $('.date').on('changeDate', function(event) {
            setTimeout(fixDayText, 500);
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
@endpush
