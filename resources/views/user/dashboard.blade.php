@extends('user.layout')
@section('title', __('Customer Dashboard'))
@section('content')

    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">


        <div class="row mb-5">
                    @if (Auth::user()->signup_steps != 2)
                    <div class="col-lg-6 ">
                        <h3 class="card-title fw-bolder pb-3">@lang('Profile completeness')</h3>
                        <div class="mb-7  px-6 py-8 shadow bgcolor-proli">
                            <h3 class="card-title fw-bolder text-white pb-3">{{Auth::user()->signup_steps??0}}/2 erledigt</h3>
                            <p class="text-white">
                                @lang("Your profile is not yet complete. Check what's missing.")
                            </p>
                            @if (Session::has('completed_step'))
                                <a href="{{ url('customer/account-verification?step=form') }}" class="profil-btn shadow fw-bolde mb-3">
                                    @lang('Complete Profile')
                                </a>
                            @else
                                <a href="{{ url('customer/account-verification') }}" class="profil-btn shadow fw-bolde mb-3">
                                    @lang('Complete Profile')
                                </a>
                            @endif
                        </div>

                    </div>
                    @endif
{{--                    <div class="col-lg-6">--}}
{{--                    <h3 class="card-title fw-bolder pb-3">Dein Buchungslink</h3>--}}
{{--                    <div class="mb-7  px-6 py-8 shadow bgcolor-proli">--}}
{{--                    <h3 class="card-title fw-bolder text-white pb-3"></h3>--}}
{{--                        <p class="text-white">--}}
{{--                            Sobald du dein profil vervollstandigst hast, kannst du deinen Buchungslink abrufen.--}}
{{--                        </p>--}}
{{--                        <div class="d-flex justify-content-center ">--}}
{{--                        <button class="profil-btn fw-bolde w-100 button-bg" id="shareButton">--}}
{{--                            <div class="text-center">--}}
{{--                            <i class="fa fa-share-alt pe-3 icon-share" aria-hidden="true"></i> Mein Buchungslink--}}
{{--                            </div>--}}

{{--                        </button>--}}
{{--                        </div>--}}

{{--                        </div>--}}

{{--                    </div>--}}

                </div>
            <!--begin::Row-->
            <div class="g-5 gx-xxl-8">
                @include('includes.scale')
            </div>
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
                            <a href="{{ url('customer/bookings/all') }}" class="btn btn-primary">@lang('Manage Bookings')</a>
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


    <div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventModalLabel">@lang("Termininformation")</h5>
                    {{--<button type="button" class="btn btn-primary" id="addEventButton">@lang("Neuen Termin hinzufügen")</button>
--}}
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

                </div>
                <div class="modal-body" id="modalBodyContent">

                </div>

            </div>
        </div>
    </div>

@endsection

@push('script')

    <script>




        if ("undefined" != typeof FullCalendar && document.querySelector("#kk_appointment_calendar")) {
            //alert("inside calendar js");
            $.ajax({
                type: "GET",
                url: "{{ url('customer/get-booking-events') }}",
                dataType: 'json',
                success: function(data) {
                    var bookings = data


                    var e = moment().startOf("day"),
                        t = e.format("YYYY-MM-DD"),
                        a = e.clone().subtract(1, "day").format("YYYY-MM-DD"),
                        o = e.format("YYYY-MM-DD"),
                        s = e.clone().add(1, "day").format("YYYY-MM-DD"),
                        r = document.getElementById("kk_appointment_calendar");

                    var event_items = [];
                    for (const booking of bookings) {

                        event_items.push({
                            'title': booking.title,
                            'start': booking.start,
                            'end': booking.end,
                            'className': booking.className +" active_booking",
                            'description': booking.description,
                            'booking_url': booking.url,
                            // 'url': booking.url,
                        })

                        /*event_items.push({
                            'title': booking.title,
                            'start': booking.start,
                            'end': booking.end,
                            'className': booking.className,
                            'description': booking.description,
                            //'url': booking.url,
                        })*/
                    }
                    console.log(event_items)

                    /*new FullCalendar.Calendar(r, {
                        headerToolbar: {
                            left: "prev,next today",
                            center: "title",
                            right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth"
                        },
                        height: 800,
                        contentHeight: 780,
                        aspectRatio: 3,
                        nowIndicator: !0,
                        now: o + "T09:25:00",
                        views: {
                            dayGridMonth: {
                                buttonText: "Monat"
                            },
                            timeGridWeek: {
                                buttonText: "Woche"
                            },
                            timeGridDay: {
                                buttonText: "Tag"
                            }
                        },
                        initialView: "dayGridMonth",
                        initialDate: o,
                        editable: !0,
                        dayMaxEvents: !0,
                        navLinks: !0,
                        locale: 'de',
                        events: event_items
                    }).render()*/

                    var calendar = new FullCalendar.Calendar(r, {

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
                        eventClickAllow: function(info) {
                            return moment().diff(info.event.start, 'days') <= 0;
                        },
                        events: event_items,
                        eventClick: handleSelectOrCustomEventClick,

                    });


                    function handleSelectOrCustomEventClick(info) {

                        if (moment().diff(info.event.start, 'days') <= 0) {
                            var clickedDateFormatted    =   moment(info.event.start).format('YYYY-MM-DD');
                            console.log(clickedDateFormatted);
                            var bookings    = [];
                            event_items.forEach(function(event) {
                                if (moment(event.start).format('YYYY-MM-DD') === clickedDateFormatted) {
                                    if (event.className.includes('active_booking')) {
                                        bookings.push(`<div class="mb-3"><a href="${event.booking_url}" target="_blank">(${moment(event.start).format('HH:mm')} - ${moment(event.end).format('HH:mm')}) ${event.title}</a> </div>`);
                                    }
                                }
                            });

                            var modalContent = '';

                            if (bookings.length > 0) {
                                modalContent = '<strong>@lang("Bookings"):</strong><br><div class="row mt-3">' + (bookings.length > 0 ? bookings.join('<br>') : '@lang("No bookings")') + '<br><br></div>';
                            }
                        }

                        $('#modalBodyContent').html(modalContent);

                        $('#eventModal').modal('show');

                    }

                    calendar.render();
                }
            });

        }


        document.getElementById('shareButton').addEventListener('click', function() {

            // Replace 'Your Share Text' and 'Your Share URL' with the actual content you want to share
            var shareText = 'FineMe';
            var shareUrl = '{{ url('/') }}';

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
                alert('Web Share API is not supported on this browser. You can implement your custom sharing logic here.');
            }
        });
    </script>
@endpush
