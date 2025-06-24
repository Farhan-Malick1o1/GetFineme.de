@extends('user.layout')
@section('title', __('Schedule'))
@section('content')
    <style>
        input.form-control.form-control-solid.flatpickr-input.flatpickr-mobile,
        input.form-control.form-control-solid.flatpickr-input {
            background: white;
            border: 1px solid #e5e5e5;
        }
    </style>

    <div class="content d-flex flex-column flex-column-fluid p-2" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Schedule')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1 d-none">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Schedule Management')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Schedule Settings')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Schedule')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->
                <div class="d-flex align-items-center py-1">
                    <!--begin::Button-->
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-primary">@lang('Back')</a>
                    <!--end::Button-->
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->

    </div>


    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::card-->
            <div class="card">
                <!--begin::Card header-->
                <div class="card-header">
                    <!--begin::Card title-->
                    <div class="card-title fs-3 fw-bolder">@lang('Schedule Settings')</div>
                    <!--end::Card title-->
                </div>
                <!--end::Card header-->

                <!--begin::Form-->
                <form action="{{ route('partner.schedule-save') }}" method="POST" id="kt_project_settings_form"
                    class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate">
                    @csrf

                    <!--begin::Card body-->
                    <div class="card-body p-2 p-sm-5">
                        <div class="row fv-row mb-5">
                            <div class="col-md-3 text-md-end">
                                <!--begin::Label-->
                                <label class="fs-6 fw-semibold form-label mt-3">
                                    {{-- <span>@lang("Does it close on public holidays?")</span> --}}
                                    <span>@lang('Schließt du an Feiertagen?')</span>
                                    <span class="ms-1" data-bs-toggle="tooltip"
                                        aria-label="Enable/disable tracking customers online status."
                                        data-bs-original-title="Enable/disable tracking customers online status."
                                        data-kt-initialized="1">
                                        <i class="ki-duotone ki-information-5 text-gray-500 fs-6"><span
                                                class="path1"></span><span class="path2"></span><span
                                                class="path3"></span></i></span> </label>
                                <!--end::Label-->
                            </div>

                            <div class="col-md-9">
                                <div class="d-flex mt-3">
                                    <!--begin::Radio-->
                                    <div class="form-check form-check-custom form-check-solid me-5">
                                        <input class="form-check-input" type="radio" value="1"
                                            name="isBlockedHoliday" id="isBlockedHoliday_yes"
                                            {{ $schedule->isBlockedHoliday ? 'checked' : '' }}>
                                        <label class="form-check-label" for="isBlockedHoliday_yes">
                                            @lang('Ja')
                                        </label>
                                    </div>

                                    <div class="form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="radio" value="0"
                                            name="isBlockedHoliday" id="isBlockedHoliday_no"
                                            {{ $schedule->isBlockedHoliday ? '' : 'checked' }}>
                                        <label class="form-check-label" for="isBlockedHoliday_no">
                                            @lang('Nein')
                                        </label>
                                    </div>
                                    <!--end::Radio-->
                                </div>
                            </div>
                        </div>


                        <!--begin::Row-->
                        <div class="row mb-8">
                            <div class="table-responsive">
                                <table class="w-sm-100">
                                    <thead>
                                        <th style="width: 10px;"></th>
                                        <th class="p-sm-3">@lang('Day')</th>
                                        <th class="p-sm-3">@lang('Open Time')</th>
                                        <th class="p-sm-3">@lang('Close Time')</th>
                                        {{-- <th class="p-sm-3">@lang('Open')</th> --}}
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $key => $item)
                                            <tr>
                                                <td class="float-none p-sm-3">
                                                    <div class="form-check form-check-custom form-check-solid"
                                                        style="margin-right: 5px;display:block">
                                                        <input class="form-check-input" type="checkbox" value="1"
                                                            name="closed[{{ $key }}]"
                                                            {{ $item->closed ? '' : 'checked' }}>

                                                    </div>
                                                </td>
                                                <td class="p-sm-3">
                                                    <input type="hidden"
                                                        class="form-control form-control-solid w-75px w-sm-100"
                                                        name="day[{{ $key }}]" value="{{ $item->day }}"
                                                        readonly="readonly">
                                                    <input type="text" style="min-width: 88px !important;margin: 2px;"
                                                        class="form-control form-control-solid w-75px w-sm-100"
                                                        value="{{ __($item->day) }}" readonly="readonly">
                                                </td>
                                                <td class="p-sm-3">
                                                    <input class="form-control form-control-solid flatpickr-input"
                                                        name="open_time[{{ $key }}]"
                                                        value="{{ $item->open_time }}" type="text" readonly="readonly"
                                                        style="margin: 2px;">
                                                </td>
                                                <td class="p-sm-3">
                                                    <input class="form-control form-control-solid flatpickr-input"
                                                        placeholder="@lang('Select a date')"
                                                        name="close_time[{{ $key }}]"
                                                        value="{{ $item->close_time }}" type="text"
                                                        readonly="readonly" style="margin: 2px;">
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="pt-2" style="display: flex; justify-content: space-between;">

                                <div>
                                    <a href="{{ url()->previous() }}" class="btn btn-dark ml-3">@lang('Back')</a>
                                </div>
                                <div class="btn-toolbar text-end" role="toolbar">
                                    <div class="btn-group" style="margin-left: 5px;" role="group"
                                        aria-label="First group">
                                        <button type="submit" class="btn btn-primary"
                                            id="kt_project_settings_submit">@lang('Save & Go Next')</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                    <!--end::Card footer-->
                    <div></div>
                </form>
                <!--end:Form-->
            </div>
            <!--end::card-->
        </div>
    </div>
    <!--end::Post-->

@endsection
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

@push('script')
    <script>
        const flatpickr = window.flatpickr;

        $(document).ready(function() {
            new flatpickr(document.querySelectorAll('.flatpickr-input'), {
                enableTime: true,
                noCalendar: true,
                time_24hr: true,
                dateFormat: "H:i",
            });
        });
    </script>
@endpush
