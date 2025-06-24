@extends('user.layout')
@section('title', __('All Booking'))
@section('content')

<div class="d-flex flex-column flex-column-fluid" id="kt_content">
    
        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Card-->
                {{-- <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <!--begin::Search-->
                            <div class="d-flex align-items-center position-relative my-1">
                                <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none">
                                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                                            transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
                                        <path
                                            d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                            fill="black"></path>
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                                <input type="text" data-kk-product-table-filter="search"
                                    class="form-control form-control-solid w-250px ps-14" placeholder="@lang('Search Service')">
                            </div>
                            <!--end::Search-->
                        </div>
                        <!--begin::Card title-->

                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5"
                            data-select2-id="select2-data-123-0tix">
                            <div class="w-100 mw-150px" data-select2-id="select2-data-122-mhmq">
                                <!--begin::Select2-->
                                <select id="statusFilter" class="form-select form-select-solid kk-datatable-filter"
                                    data-control="select2" data-hide-search="true" data-placeholder="@lang('Status')"
                                    data-kt-ecommerce-product-filter="status" data-select2-id="select2-data-10-i8aq"
                                    tabindex="-1" aria-hidden="true">
                                    <option data-select2-id="select2-data-12-ibou"></option>
                                    <option value="all" >@lang('All')</option>
                                    <option value="pending" >@lang('Pending')</option>
                                    <option value="accepted">@lang('Accepted')</option>
                                    <option value="cancel">@lang('Canceled')</option>
                                    <option value="completed">@lang('Completed')</option>
                                    <option value="refunded">@lang('Refunded')</option>
                                </select>
                                <!--end::Select2-->
                            </div>

                        </div>

                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <!--begin::Table-->
                        <div id="kt_table_Service_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="table-responsive">
                                <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer"
                                    style="width:100%" id="dataTable">

                                    <thead>

                                        <tr>

                                            <th>#</th>

                                            <th>@lang('Customer Name')</th>

                                            <th>@lang('Employee Name')</th>

                                            <th>@lang('Date')</th>

                                            <th>@lang('Time')</th>

                                            <th>@lang('Duration')</th>

                                            <th>@lang('Total Amount')</th>

                                            <th>@lang('Status')</th>

                                            <th>@lang('Created At')</th>

                                            <th>@lang('Action')</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                    </tbody>

                                </table>


                            </div>
                        </div>
                        <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>
                <hr> --}}
                <div class="card mb-5 mb-xl-10">
                    <!--begin::Card header-->
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                         data-bs-target="#kt_account_profile_details" aria-expanded="true"
                         aria-controls="kt_account_profile_details">
                        <!--begin::Card title-->
                        <div class="card-title m-0">
                            <h3 class="fw-bolder m-0">@lang('Partner Profile Details')</h3>
                        </div>
                        <!--end::Card title-->
                    </div>
                    <!--begin::Card header-->
                    <!--begin::Content-->
                    <div id="kt_account_settings_profile_details" class="collapse show">
                        <!--begin::Form-->
                        <form method="post" action="{{ url('partner/bookingSettings/update') }}"
                              class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate"
                              enctype="multipart/form-data">
                            <!--begin::Card body-->
                            @csrf
                            <div class="card-body border-top p-9">
                            {{-- //address section start --}}
                            <!--begin::Row-->
                                <div class="row mb-3">
    
                                    <!--begin::Col-->
                                    {{-- <div class="col-md-6 pe-lg-10">
                                        <!--begin::Label-->
                                        <label class="fs-5 fw-bold mb-2 required">@lang('Automatische Buchungsannahme')</label>
                                        <!--end::Label-->
                                        <!--begin::Col-->
                                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                            <select class="form-select form-select-solid" data-control="select2"
                                                    data-hide-search="true" data-placeholder="@lang('Select an option')" name="instant_booking">
                                                <option value="1" {{ Auth::user()->partner_info->enable_auto_accept ? 'selected' : '' }}>@lang('Enable')</option>
                                                <option value="0" {{ Auth::user()->partner_info->enable_auto_accept ? '' : 'selected' }}>@lang('Disable')</option>
                                            </select>
                                            <div class="help-block with-errors category_id-error"></div>
                                        </div>
                                        <!--end::Col-->
                                    </div> --}}
                                    <!--end::Col-->
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="col-md-6 pe-lg-10">
                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-5 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-5 fw-bold mb-2 required">@lang('Minimum Booking Price') (
                                                {{ getOption('currency') }} )</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control form-control-solid" placeholder="@lang('Minimum Booking Price')"
                                                   name="minimum_booking_price" type="number" min="0"
                                                   value="{{ isset(Auth::user()->partner_info->minimum_booking_price) ? Auth::user()->partner_info->minimum_booking_price : 5 }}" />
                                            <!--end::Input-->
                                        </div>
                                    </div>
                                    <!--end::Col-->
                                    @if(isset(Auth::user()->partner_info->is_self_service_provider) && Auth::user()->partner_info->is_self_service_provider == 1)
    
    
                                    <!--begin::Col-->
                                    <div class="col-md-6 pe-lg-10">
                                        <!--begin::Input group-->
    
                                        <div class="d-flex flex-column mb-5 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-5 fw-bold mb-2 required">@lang('Anfahrtsgebührenart')</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                                <select class="form-select form-select-solid extra_charge_type" data-control="select2"
                                                        data-hide-search="true" data-placeholder="@lang('Select an option')" name="extra_km_charge_type">
                                                    <option value="per_km_rate" {{ Auth::user()->partner_info->extra_km_charge_type ? '' : 'selected' }} > @lang('Pro-Kilometer-Tarif') </option>
                                                    <option value="flat_rate" {{ Auth::user()->partner_info->extra_km_charge_type ? 'selected' : '' }} > @lang('Festpreis') </option>
                                                </select>
                                                <div class="help-block with-errors category_id-error"></div>
                                            </div>
    
                                            <!--end::Input-->
                                        </div>
    
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                    </div>
                                    <!--end::Col-->
    
                                    <!--begin::Col-->
                                    <div class="col-md-6 pe-lg-10">
                                        <!--begin::Input group-->
    
                                        <div class="d-flex flex-column mb-5 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-5 fw-bold mb-2 required">@lang('Preis pro Gebührenart')</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="number" class="form-control form-control-solid" placeholder="@lang('Preis pro Gebührenart')"
                                                   name="extra_amount_per_km"
                                                   value="{{ isset(Auth::user()->partner_info->extra_amount_per_km) ? Auth::user()->partner_info->extra_amount_per_km : '' }}" />
                                            <!--end::Input-->
                                        </div>
    
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="col-md-6 pe-lg-10" id="no_of_km_div">
                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-5 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-5 fw-bold mb-2 required">@lang('Wie viel Kilometer möchtest du kostenlos fahren')</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="number" class="form-control form-control-solid" placeholder="@lang('Wie viel Kilometer möchtest du kostenlos fahren')"
                                                   name="no_extra_charge_km" id="no_extra_charge_km"
                                                   value="{{ isset(Auth::user()->partner_info->no_extra_charge_km) ? Auth::user()->partner_info->no_extra_charge_km : 0 }}" />
                                            <!--end::Input-->
                                        </div>
                                    </div>
                                    <!--end::Col-->
    
    
    
                                    @endif
                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Card body-->
                            <!--begin::Actions-->
                            <div class="card-footer d-flex justify-content-end py-6 px-9">
                                {{-- <button type="reset" class="btn btn-light btn-active-light-primary me-2">Discard</button> --}}
                                <button type="submit" class="btn btn-primary"
                                        id="kt_account_profile_details_submit">@lang('Save Changes')</button>
                            </div>
                            <!--end::Actions-->
                            <input type="hidden">
                            <div></div>
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
            
        </div>
        <!--end::Post-->


</div>
@endsection

@push('script')
    <script type="text/javascript">
        $(document).ready(function() {

            var table = $('#dataTable').DataTable({
                language: {
                    url: "{{asset('/datatable.de.json')}}"
                },
                processing: true,
                responsive: true,
                serverSide: true,
                ajax: window.location.href,
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'customer_id',
                        name: 'customer_id'
                    },
                    {
                        data: 'employee_id',
                        name: 'employee_id'
                    },
                    {
                        data: 'booking_date',
                        name: 'booking_date'
                    },
                    {
                        data: 'booking_start_time',
                        name: 'booking_start_time'
                    },
                    {
                        data: 'booking_duration',
                        name: 'booking_duration'
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },

                ],
                "order": [
                    [8, 'desc']
                ] //created at desc

            })

            document.querySelector('[data-kk-product-table-filter="search"]').addEventListener("keyup", (function(
                t) {
                table.search(t.target.value).draw()
            }))

            $('.kk-datatable-filter').on('change',function(){
                table.ajax.url( "{{ url('partner/bookings') }}"+"/"+this.value ).load();
            })


        })



    </script>
@endpush
