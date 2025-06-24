<style>
    .time-item {
        cursor: pointer;
        font-size: 12px;
        font-weight: 700;
        padding: 10px;
        color: #444444;

    }

    .time-item:hover,
    .time-selected {
        color: #eeb609;
        transition: 0.3s ease-in-out
    }

    .time-item label {
        cursor: pointer;
    }

    #availableTime {
        max-height: 200px;
        overflow: auto;
        position: relative;
        display: block;
    }

    [type="radio"]:checked,
    [type="radio"]:not(:checked) {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .form-check-label {
        width: 26px;
        height: 26px !important;
        border-radius: 50%;
        padding: 0 !important;
    }

    .form-check-input[type="radio"]:checked+label,
    .form-check-input[type="radio"]:not(:checked)+label,
    label.btn input[type="radio"]:checked+label,
    label.btn input[type="radio"]:not(:checked)+label {
        position: relative;
        padding-left: 35px;
        cursor: pointer;
        display: inline-block;
        height: 1.5625rem;
        line-height: 1.5625rem;
        transition: .28s ease;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    input[type=radio]:checked~label {
        color: #eeb609;
    }
</style>

{{-- Update Booking Status modal start --}}
<div class="modal fade" id="kk_update_status_modal" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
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
            <div class="modal-body scroll-y mx-5 mx-xl-18 pt-0 pb-15">
                <!--begin::Content-->
                <div class="text-center mb-13">
                    <h1 class="mb-3">@lang('Update Booking Status')</h1>
                    <div class="text-muted fw-bold fs-5">@lang('Update booking status')</div>
                </div>
                <!--end::Content-->
                <!--begin::Form-->
                @php
                    $statuses = App\Models\Status::orderBy('id', 'asc')
                        ->where('name', '!=', 'pending')
                        ->get();
                @endphp
                <form id="kk_update_status_form" data-kt-search-element="form" class="w-100 position-relative mb-5"
                    autocomplete="off">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <label class="required fs-6 fw-bold mb-2">@lang('Update booking status')</label>
                    <select class="form-select form-select-solid text-capitalize" data-control="select2"
                        data-hide-search="true" data-placeholder="{{ $booking->status }}" name="status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->name }}"
                                {{ $status->name == $booking->status ? 'selected' : '' }}>
                                <span class="text-capitalize">{{ $status->name }}</span>
                            </option>
                        @endforeach

                    </select>
                    <div class="help-block with-errors employee_id-error"></div>

                    <!--begin::Actions-->
                    <div class="text-center mt-10">
                        <button type="button" class="btn btn-light me-3"
                            data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit" class="btn btn-primary" id="kk_update_status_submit_btn">
                            <span class="indicator-label">@lang('Submit')</span>
                            <span class="indicator-progress">@lang('Please wait')...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                    <!--end::Actions-->

                </form>
                <!--end::Form-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
{{-- Update Booking Status modal end --}}

{{-- Reschedule Booking modal start --}}
<div class="modal fade" id="kk_reschedule_booking_modal" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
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
            <div class="modal-body scroll-y mx-5 mx-xl-18 pt-0 pb-15">
                <!--begin::Content-->
                <div class="text-center mb-13">
                    <h1 class="mb-3">@lang('Reschedule Booking')</h1>
                    <div class="text-muted fw-bold fs-5">@lang('Please contact with customer before reschedule booking.')</div>
                </div>
                <!--end::Content-->
                <!--begin::Form-->
                <form id="kk_reschedule_booking_form" data-kt-search-element="form" class="w-100 position-relative mb-5"
                    autocomplete="off">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <div class="mb-3">
                        <label for="datetime" class="form-label text-muted">@lang('Your desired date and time')</label>
                        <!--begin::Input-->
                        <input class="form-control bg-white flatpickr-input" name="booking_date"
                            placeholder="{{ __('Pick a start date') }}" type="text" readonly=""
                            value="">
                        <!--end::Input-->

                        <ul class="list-group border mt-3" id="availableTime">
                            <li class="bg-warning-soft p-2">
                                <label class="d-flex justify-content-between"
                                    for="f-option">@lang('Searching')..</label>
                            </li>
                        </ul>
                    </div>

                    <!--begin::Actions-->
                    <div class="text-center mt-10">
                        <button type="button" class="btn btn-light me-3"
                            data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit" class="btn btn-primary" id="kk_reschedule_booking_submit_btn">
                            <span class="indicator-label">@lang('Submit')</span>
                            <span class="indicator-progress">@lang('Please wait')...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                    <!--end::Actions-->

                </form>
                <!--end::Form-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
{{-- Reschedule Booking modal end --}}

{{-- Reschedule Booking modal start --}}
<div class="modal fade" id="kk_customer_reschedule_booking_modal" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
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
            <div class="modal-body scroll-y mx-5 mx-xl-18 pt-0 pb-15">
                <!--begin::Content-->
                <div class="text-center mb-13">
                    <h1 class="mb-3">@lang('Reschedule Booking')</h1>
                    <div class="text-muted fw-bold fs-5">@lang('Please contact with partner for reschedule booking.')</div>

                    <div class="mt-10">
                        <a class="btn btn-primary" href="tel:{{ @$booking->partner->mobile }}">@lang('Call Partner')</a>
                        <a class="btn btn-success"
                            href="mailto:{{ @$booking->partner->email }}">@lang('Email Partner')</a>
                    </div>
                </div>
                <!--end::Content-->

            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
{{-- Reschedule Booking modal end --}}
@push('script')
    <script src="{{ asset('frontend/js/date.js') }}" type="text/javascript"></script>

    <script>
        $('body').on('click', '#kk_update_status', function() {
            var status = $(this).data('status')
            var booking_id = $(this).data('booking_id')
            var alert_message = '';
            if (status == 'completed') {
                alert_message = "@lang('Please confirm that you received the payment before completing the booking.')";
            } else if (status == 'cancel') {
                alert_message = "@lang('Do you really want to cancel this booking?')";
            } else if (status == 'accepted') {
                alert_message = "@lang('Do you really want to accept this booking?')";
            } else {
                alert_message = "@lang('Do you really want to change this status? Please confirm.')";
                $('#kk_update_status_modal').modal('show')
            }

            // confirmation
            Swal.fire({
                text: alert_message,
                icon: "info",
                showCancelButton: !0,
                buttonsStyling: !1,
                cancelButtonText: "{{ __('No, cancel') }}",
                confirmButtonText: "{{ __('Confirm') }}",
                customClass: {
                    cancelButton: "btn fw-bold btn-active-light-primary",
                    confirmButton: "btn fw-bold btn-danger",
                }
            }).then((function(o) {
                if (o.value) { //if agree
                    var formData = new FormData();

                    formData.append('_token', "{{ csrf_token() }}");
                    formData.append('status', status);
                    formData.append('booking_id', booking_id);

                    $.ajax({
                        type: "POST",
                        url: "{{ url(auth()->user()->role_name . '/booking/update-status') }}",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function(data) {
                            if (data.success) {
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
                            } else {
                                Swal.fire({
                                    text: data.message,
                                    icon: "error",
                                    buttonsStyling: !1,
                                    confirmButtonText: "{{ __('Ok, verstanden!') }}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary"
                                    }
                                }).then((function() {
                                    //refresh page
                                    location.reload();
                                }))
                            }

                        }
                    }); //END AJAX
                }

            })) //EMD SWAL



        })



        $('#kk_update_status_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_update_status_submit_btn').attr('disabled', 'true')

            var alert_message = '';
            var status = $('select[name="status"]').val();
            if (status == 'completed') {
                alert_message = "@lang('Please confirm that you received the payment before completing the booking.')";
            } else {
                alert_message = "@lang('Do you really want to change this status? Please confirm.')";
            }
            // confirmation
            Swal.fire({
                text: alert_message,
                icon: "info",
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
                    var formData = new FormData();

                    formData.append('_token', $('input[name="_token"]').val());
                    formData.append('status', $('select[name="status"]').val());
                    formData.append('booking_id', $('input[name="booking_id"]').val());

                    $.ajax({
                        type: "POST",
                        url: "{{ url(auth()->user()->role_name . '/booking/update-status') }}",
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
                                var alertBox =
                                    '<div class="alert alert-danger" alert-dismissable">' +
                                    data.message + '</div>';
                                $('#kk_update_status_form').find('.messages').html(alertBox)
                                    .show();
                            } else {
                                // empty the form
                                $('#kk_update_status_form')[0].reset();
                                $("#kk_update_status_modal").modal('hide');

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
                            }

                            $('.indicator-label').show()
                            $('.indicator-progress').hide()
                            $('#kk_update_status_submit_btn').removeAttr('disabled')

                        }
                    }); //END AJAX
                } else {
                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_update_status_submit_btn').removeAttr('disabled')
                }

            })) //EMD SWAL



        })
    </script>

    <script>
        // reschedule booking start 
        $('body').on('click', '#kk_reschedule_booking', function() {
            $('#kk_reschedule_booking_modal').modal('show')
        });

        $(document).ready(function() {
            const flatpickr = window.flatpickr;
            let enable_date = {};
            availability(new Date());

        });

        $('#kk_reschedule_booking_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_reschedule_booking_submit_btn').attr('disabled', 'true')


            var formData = new FormData();

            formData.append('_token', $('input[name="_token"]').val());
            formData.append('status', 'reschedule');
            formData.append('booking_date', $('input[name="booking_date"]').val());
            formData.append('booking_start_time', $('input[name="booking_start_time"]:checked').val());
            formData.append('booking_id', $('input[name="booking_id"]').val());

            $.ajax({
                type: "POST",
                url: "{{ url(auth()->user()->role_name . '/booking/Reschedule') }}",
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
                        $('#kk_reschedule_booking_form').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_reschedule_booking_form')[0].reset();
                        $("#kk_reschedule_booking_modal").modal('hide');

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
                    }

                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_reschedule_booking_submit_btn').removeAttr('disabled')

                }
            }); //END AJAX



        })

        function availability(search_date) {
            search_date = search_date.toLocaleDateString("en-US") //2/9/2022
            var mydate = new Date(search_date);
            search_date = mydate.toString("yyyy-MM-dd");

            var timezone_offset_minutes = new Date().getTimezoneOffset();
            timezone_offset_minutes = timezone_offset_minutes == 0 ? 0 : -timezone_offset_minutes;

            // show loader
            $('#availableTime').html(
                `<li class="bg-warning-soft p-2"><label class="d-flex justify-content-between" for="f-option">@lang('Searching')..</label></li>`
            )


            let partner_username = "{{ $booking->partner->username }}";
            axios.get("/checkout/availability?username=" + partner_username + "&search_date=" + search_date +
                    "&timezone_offset_minutes=" + timezone_offset_minutes)
                .then(function(response) {
                    if (response.data) {
                        console.log(response.data);
                        let html = '';
                        enable_date = response.data.available_dates;
                        new flatpickr(document.querySelectorAll('.flatpickr-input'), {
                            altInputClass: '',
                            locale: "de", // locale for this instance only
                            altInput: true,
                            defaultDate: search_date,
                            enable: [
                                enable_date
                            ],
                            dateFormat: "Y-m-d",
                            onChange: function(selectedDates, dateStr, instance) {
                                availability(selectedDates[0])
                            }
                        });

                        if (response.data.schedule_not_available) {
                            html += ` <li class="bg-warning-soft p-2" >
                                        <input type="radio" >
                                        <label class="p-2 justify-content-between" for="f-option">` + response.data
                                .message + `</label>
                                    </li>`;
                        } else {

                            let avail_times = response.data.available_schedules.available_times;
                            if (avail_times.length > 0) {
                                for (const [key, value] of Object.entries(avail_times)) {
                                    html += ` <li class="border-bottom" >
                                            <input type="radio" id="f-option` + key +
                                        `" name="booking_start_time" value="` + value.time_value +
                                        `">
                                            <label class="font-w-6 font_size_12 justify-content-between p-2 w-100" for="f-option` +
                                        key + `" style="cursor:pointer">` +
                                        value.formated_time + `</label>
                                        </li>`;
                                }
                            } else {
                                html += ` <li class="bg-warning-soft p-2" >
                                        <input type="radio" >
                                        <label class="p-2 justify-content-between" for="f-option">@lang('No schedule available').</label>
                                    </li>`;
                            }
                        }

                        $('#availableTime').html(html)

                    }
                })
                .catch(function(error) {
                    // handle error
                    console.log(error);
                })
        }
    </script>
@endpush
