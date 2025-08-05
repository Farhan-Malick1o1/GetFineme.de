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
                                    <th class="p-sm-3">@lang('Action')</th>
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
                                                    name="open_time[{{ $key }}]" value="{{ $item->open_time }}"
                                                    type="text" readonly="readonly" style="margin: 2px;">
                                            </td>
                                            <td class="p-sm-3">
                                                <input class="form-control form-control-solid flatpickr-input"
                                                    placeholder="@lang('Select a date')"
                                                    name="close_time[{{ $key }}]"
                                                    value="{{ $item->close_time }}" type="text" readonly="readonly"
                                                    style="margin: 2px;">
                                            </td>
                                            <td class="p-sm-3">
                                                <button type="button"
                                                    class="btn btn-sm btn btn-success editable-time"
                                                    data-bs-toggle="modal" data-bs-target="#editTimeModal"
                                                    data-day="{{ $item->day }}"
                                                    data-open="{{ \Carbon\Carbon::parse($item->open_time)->format('H:i') }}"
                                                    data-close="{{ \Carbon\Carbon::parse($item->close_time)->format('H:i') }}"
                                                    data-user="{{ Auth::id() }}">
                                                    Edit
                                                </button>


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
<!-- Modal -->
<div class="modal fade" id="editTimeModal" tabindex="-1" aria-labelledby="editTimeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editTimeForm">
                @csrf
                <input type="hidden" name="schedule_id" id="schedule_id">
                <input type="hidden" name="user_id" id="user_id">

                <div class="modal-header">
                    <h5 class="modal-title" id="editTimeModalLabel">@lang('Edit Time')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="open_time">@lang('Open Time')</label>
                        <input type="time" class="form-control" id="modal_open_time" name="open_time">
                    </div>
                    <div class="mb-3">
                        <label for="close_time">@lang('Close Time')</label>
                        <input type="time" class="form-control" id="modal_close_time" name="close_time">
                    </div>
                </div>
             <input type="hidden" name="day" id="modal_day">

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">@lang('Save')</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('Cancel')</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.editable-time').forEach(button => {
            button.addEventListener('click', function () {
                // Populate modal form fields with values from data- attributes
                document.getElementById('modal_open_time').value = this.dataset.open;
                document.getElementById('modal_close_time').value = this.dataset.close;
                document.getElementById('user_id').value = this.dataset.user;
                document.getElementById('modal_day').value = this.dataset.day;
            });
        });

        document.getElementById('editTimeForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch("{{ route('partner.schedule.update-time') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('editTimeModal')).hide();
                    location.reload(); // Or show success
                } else {
                    alert('Update failed: ' + data.message);
                }
            })
            .catch(error => {
                console.error(error);
                alert('Something went wrong.');
            });
        });
    });
</script>
