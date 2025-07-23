@extends('admin.layout.app')
@section('title', __('All SEO Partners'))
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('All SEO Partners')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{url('admin/dashboard')}}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{url('admin/users/partners')}}" class="text-muted text-hover-primary">@lang('SEO Partner Management')</a>
                        </li>
                        <!--end::Item-->
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('All SEO Partners')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->

        {{-- <div class="count row">
            <div class="col-12">
                <h1>Count of Missing Phone Numbers: {{ $count }}</h1>
                <h1>Count of Phone Numbers: {{ $count2 }}</h1>
            </div>
        </div> --}}
        {{-- <div class="count row">
            <div class="col-12">
                <h1>Count of Missing Phone Numbers: {{ $count }}</h1>
                <h1>Count of Phone Numbers: {{ $count2 }}</h1>
                <h1>Count of Mobile Numbers: {{ $mobileCount }}</h1>
                <h1>Count of Landline Numbers: {{ $landlineCount }}</h1>
            </div>
        </div> --}}


        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-fluid">
                <!--begin::Card-->
                <div class="card">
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
                                    class="form-control form-control-solid w-250px ps-14 kk_searchInput" placeholder="@lang('Search Partner')">
                                     <select id="interactionsFilter" class="form-select w-150px">
                        <option value="">Interactions</option>
                        <option value="0">0</option>
                        <option value="1">1+</option>
                        <option value="5">5+</option>
                    </select>


                    <select id="cityFilter" class="form-select w-150px">
                        <option value="">City</option>
                        @foreach($stats->pluck('city')->unique() as $city)
                            <option value="{{ $city }}">{{ $city }}</option>
                        @endforeach
                    </select>

                    <input type="date" id="fromDate" class="form-control w-150px" />
                    <input type="date" id="toDate" class="form-control w-150px" />
                            </div>
                            <!--end::Search-->
                        </div>
                        <!--begin::Card title-->
                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5" style="margin-right: 20px;"
                            data-select2-id="select2-data-123-0tix">
                            <a href="{{url('admin/seo_partners/numbers')}}"  class="btn btn-xs btn-danger">{{__("View Numbers")}}</a>

                        </div>
                        <div class="card-toolbar  justify-content-end gap-5"
                            data-select2-id="select2-data-123-0tix">
                            <button id="deleteSelected" class="btn btn-xs btn-danger">{{__("Bulk Delete")}}</button>

                        </div>

                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="dataTable">
                                <!--begin::Table head-->
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                        <th>@lang("All") <input type="checkbox" id="selectAll"></th>
                                        <th>#</th>
                                        <th >@lang('Registration Date')</th>
                                        <th>@lang('Name')</th>
                                        <th>@lang('Whatsapp Count')</th>
                                        <th>@lang('Call Count')</th>
                                        <th>@lang('Interaction')</th>
                                        <th>@lang('Mobile')</th>
                                        <th >@lang('Address')</th>
                                        <th >@lang('City')</th>
                                        <th >@lang('Zip Code')</th>
										<th >@lang('Self Service Provider')</th>
                                        <th >@lang('Actions')</th>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="text-gray-600 fw-bold">
                                </tbody>
                                <!--end::Table body-->
                            </table>
                            </div>
                        </div>
                        <!--end::Table-->
                    </div>
                    <!--end::Card body-->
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

    $(document).ready(function(){
        var table = $('#dataTable').DataTable({
            language: {
                url: "{{asset('/datatable.de.json')}}"
            },
            processing: true,
            responsive: true,
            serverSide: true,
            ajax: "{{ url('admin/seo_partners/partner_list') }}",
            columns: [
                {data: "checkbox", orderable:false, searchable:false},
                {data: 'DT_RowIndex' , name: 'DT_RowIndex',orderable: false, searchable: false },
                {data: 'created_at', name: 'created_at'},
                {data: 'username', name: 'username'},
                {data: 'whatsapp_count', name: 'whatsapp_count'},
                {data: 'call_count', name: 'call_count'},
                {data: 'interaction', name: 'interaction'},
				{data: 'phone_number', name: 'phone_number'},
                {data: 'address', name: 'address'},
                {data: 'city', name: 'city'},
				{data: 'zip_code', name: 'zip_code'},
				{data: 'is_self_service_provider', name: 'is_self_service_provider'},
				{data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "order": [[ 2, 'asc' ]]

        })
         $('.kk_searchInput').on('keyup',function(){

        table.search(this.value).draw()
    })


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



    // Filter by city
    $('#cityFilter').on('change', function () {
        table.column(9).search(this.value).draw();
    });

    // Date filter logic
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        let from = $('#fromDate').val();
        let to = $('#toDate').val();

            let dateStr = data[2];

        if (!from && !to) return true;

        let date = new Date(dateStr);
        if (from && date < new Date(from)) return false;
        if (to && date > new Date(to)) return false;

        return true;
    });

  $('#fromDate, #toDate').on('change', function () {
    table.draw();
});

//edit
    // $('#dataTable').on('click','.editBtn',function(){
    //     var user_id = $(this).data('user_id');
    //     var percentage = $(this).data('percentage');
    //     editPartner(user_id,percentage)
    // })

$(document).on('click', '.editBtn', function () {
    const data = {
        user_id: $(this).data('user_id'),
        username: $(this).data('username'),
        phone_number: $(this).data('phone_number'),
        address: $(this).data('address'),
        city: $(this).data('city'),
        zip_code: $(this).data('zip_code'),
        is_self_service_provider: $(this).data('is_self_service_provider')
    };
    editRow(data);
});

async function editRow(data) {
    const { value: formValues } = await Swal.fire({
        title: 'Edit Partner Info',
        html: `
            <input id="swal-username" class="swal2-input" placeholder="Username" value="${data.username || ''}">
            <input id="swal-phone" class="swal2-input" placeholder="Phone Number" value="${data.phone_number || ''}">
            <input id="swal-address" class="swal2-input" placeholder="Address" value="${data.address || ''}">
            <input id="swal-city" class="swal2-input" placeholder="City" value="${data.city || ''}">
            <input id="swal-zip" class="swal2-input" placeholder="ZIP Code" value="${data.zip_code || ''}">
            <select id="swal-partner-type" class="swal2-input">
                <option value="1" ${data.is_self_service_provider == 1 ? 'selected' : ''}>Mobile</option>
                <option value="0" ${data.is_self_service_provider == 0 ? 'selected' : ''}>Saloon</option>
            </select>
        `,
        showCancelButton: true,
        confirmButtonText: 'Save',
        cancelButtonText: 'Cancel',
        focusConfirm: false,
        preConfirm: () => {
            return {
                user_id: data.user_id,
                username: document.getElementById('swal-username').value,
                phone_number: document.getElementById('swal-phone').value,
                address: document.getElementById('swal-address').value,
                city: document.getElementById('swal-city').value,
                zip_code: document.getElementById('swal-zip').value,
                is_self_service_provider: document.getElementById('swal-partner-type').value
            };
        }
    });

    if (formValues) {
        $.post("{{ url('admin/seo_partner/edit_partner') }}", {
            _token: "{{ csrf_token() }}",
            ...formValues
        }, function (res) {
                   Swal.fire('Aktualisiert!', '', 'success'); // "Updated!"
            $('#dataTable').DataTable().ajax.reload(null, false);
        }).fail(function () {
                    Swal.fire('Fehler!', 'Aktualisierung fehlgeschlagen.', 'error'); // "Error! Update failed."

        });
    }
}


   //deletePartner
    function deleteSeoPartner(id){
        Swal.fire({
            text: "{{__('Are you sure you want delete this')}}?",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "{{__('Confirm')}}",
            cancelButtonText: "{{__('No, cancel')}}",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-active-light-primary"
            }
        }).then((function (o) {
            if(o.value){ //if agree
                $.ajax({
                    type: "GET",
                    url: "{{ url('admin/seo_partner/delete-partner') }}"+'/'+id,
                    data: {},
                    success: function (res)
                    {
                        if(res.success){
                            Swal.fire({
                                text: res.message,
                                icon: "success",
                                buttonsStyling: !1,
                                confirmButtonText: "{{__('Ok, got it')}}!",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary"
                                }
                            }).then((function () {
                                //refresh datatable
                                $('#dataTable').DataTable().ajax.reload();
                            }))
                        }
                    }
                });

            }else{ //if cancel
                Swal.fire({
                    text: "{{__('Item has not been deleted')}}",
                    icon: "error",
                    buttonsStyling: !1,
                    confirmButtonText: "{{__('Ok, got it')}}!",
                    customClass: {
                        confirmButton: "btn fw-bold btn-primary"
                    }
                })
            }

        }))
    }
});

</script>

<script>

   document.getElementById('selectAll').addEventListener('click', function(event) {
        let checkboxes = document.querySelectorAll('.selectItem');
        checkboxes.forEach((checkbox) => {
            checkbox.checked = event.target.checked;
        });
    });

    document.getElementById('deleteSelected').addEventListener('click', function() {
        let selectedIds = [];
        document.querySelectorAll('.selectItem:checked').forEach((checkbox) => {
            selectedIds.push(checkbox.value);
        });

        if (selectedIds.length > 0) {
            Swal.fire({
            text: "{{ __('Are you sure you want to delete these items?') }}",
            icon: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            confirmButtonText: "{{ __('Confirm') }}",
            cancelButtonText: "{{ __('No, cancel') }}",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-active-light-primary"
            }
            }).then((result) => {
                if (result.isConfirmed) { // if agree
                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.seo.multiDeleteSeoPartners') }}",
                        data: {
                            ids: selectedIds,
                            _token: '{{ csrf_token() }}' // CSRF token
                        },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                text: res.message,
                                icon: "success",
                                buttonsStyling: false,
                                confirmButtonText: "{{ __('Ok, got it') }}!",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary"
                                }
                            }).then(() => {
                                // refresh datatable
                                $('#dataTable').DataTable().ajax.reload();
                            });
                        } else {
                            Swal.fire({
                                text: res.message,
                                icon: "error",
                                buttonsStyling: false,
                                confirmButtonText: "{{ __('Ok, got it') }}!",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary"
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            text: "{{ __('An error occurred while deleting the items.') }}",
                            icon: "error",
                            buttonsStyling: false,
                            confirmButtonText: "{{ __('Ok, got it') }}!",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        });
                    }
                });
            } else { // if cancel
                Swal.fire({
                    text: "{{ __('Items have not been deleted') }}",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "{{ __('Ok, got it') }}!",
                    customClass: {
                        confirmButton: "btn fw-bold btn-primary"
                    }
                });
            }
        });
    } else {
        Swal.fire({
            text: "{{ __('Please select at least one item to delete.') }}",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "{{ __('Ok, got it') }}!",
            customClass: {
                confirmButton: "btn fw-bold btn-primary"
            }
        });
    }
});


</script>
@endpush





