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
                                                    <input class="form-check-input" type="checkbox"
                                                        value="1" name="closed[{{ $key }}]"
                                                        {{ $item->closed ? '' : 'checked' }}>

                                                </div>
                                            </td>
                                            <td class="p-sm-3">
                                                <input type="hidden"
                                                    class="form-control form-control-solid w-75px w-sm-100"
                                                    name="day[{{ $key }}]"
                                                    value="{{ $item->day }}" readonly="readonly">
                                                <input type="text"
                                                    style="min-width: 88px !important;margin: 2px;"
                                                    class="form-control form-control-solid w-75px w-sm-100"
                                                    value="{{ __($item->day) }}" readonly="readonly">
                                            </td>
                                            <td class="p-sm-3">
                                                <input class="form-control form-control-solid flatpickr-input"
                                                    name="open_time[{{ $key }}]"
                                                    value="{{ $item->open_time }}" type="text"
                                                    readonly="readonly" style="margin: 2px;">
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
                                <a href="{{ url()->previous() }}"
                                    class="btn btn-dark ml-3">@lang('Back')</a>
                            </div>
                            <div class="btn-toolbar text-end" role="toolbar">
                                <div class="btn-group" style="margin-left: 5px;" role="group"
                                    aria-label="First group">
                                    <button type="submit" class="btn btn-dark"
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