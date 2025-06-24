@extends('admin.layout.app')
@section('title', __('All SEO Partners And Their Phone Numbers'))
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

                            <div class="count row">
                                <div class="col-12">
                                    <h1>Count of Numbers which are not Null: <span class="text-danger">{{ $count2whereNotNull }}</span></h1>
                                    <h1>Count of Missing Numbers: <span class="text-danger">{{ $count }}</span></h1>
                                    <h1>Count of Mobile Numbers: <span class="text-danger">{{ $mobileCount }}</span></h1>
                                    <h1>Count of Landline Numbers: <span class="text-danger">{{ $landlineCount }}</span></h1>
                                    <h1>Count of Numbers Without +49 Prefix: <span class="text-danger">{{ $countWithoutPlus49 }}</span></h1>
                                    {{-- <h1>Count of Other Numbers (Invalid Format or Other Prefixes): <span class="text-danger">{{ $otherInvalidNumbersCount }}</span></h1> --}}
                                    <h1>Count of Invalid Numbers or with different Prefixes: <span class="text-danger">{{ $otherInvalidAndMissingNumbersCount }}</span></h1> <!-- New count for invalid or missing numbers -->
                                </div>
                            </div>
                            <!--begin::Search-->
                            {{-- <div class="d-flex align-items-center position-relative my-1">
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
                            </div> --}}
                            <!--end::Search-->
                        </div>
                        <!--begin::Card title-->

                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5" style="margin-right: 20px"
                            data-select2-id="select2-data-123-0tix">
                            <a href="{{url('admin/seo_partners/LandLinenumbers')}}" class="btn btn-xs btn-danger">{{__("Other Numbers")}}</a>

                        </div>
                        <div class="card-toolbar  justify-content-end gap-5"
                        data-select2-id="select2-data-123-0tix">
                        <a href="{{url('admin/seo_partners/partner_list')}}" class="btn btn-xs btn-danger">{{__("Back")}}</a>

                    </div>

                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="table-responsive">
                            <div class="mb-5">
                                <strong>@lang('Mobile Count'): </strong> {{ $mobileCount }}
                            </div>
                            <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="dataTable">
                                <!--begin::Table head-->
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                        <th>#</th>
                                        <th>@lang('Name')</th>
                                        <th>@lang('Mobile')</th>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <!--end::Table head-->
                                
                                <!--begin::Table body-->
                                <tbody class="text-gray-600 fw-bold">
                                    @forelse($partnersWithMobile as $index => $partner)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $partner->username }}</td>
                                            <td>{{ $partner->phone_number }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">@lang('No data available')</td>
                                        </tr>
                                    @endforelse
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
                {data: 'username', name: 'username'},
				{data: 'phone_number', name: 'phone_number'},
                {data: 'address', name: 'address'},
                {data: 'city', name: 'city'},
				{data: 'zip_code', name: 'zip_code'},
				{data: 'is_self_service_provider', name: 'is_self_service_provider'},
				{data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "order": [[ 2, 'asc' ]]

        })
	})

   $('.kk_searchInput').on('keyup',function(){
        table.search(this.value).draw()
    })

//edit
    $('#dataTable').on('click','.editBtn',function(){
        var user_id = $(this).data('user_id');
        var percentage = $(this).data('percentage');
        editPartner(user_id,percentage)
    })

	async function editPartner(user_id,percentage){
        const { value: text } = await Swal.fire({
                input: 'text',
                inputLabel: 'PARTNER RECEIVED PARCENTAGE',
                inputValue: percentage,
                confirmButtonText: 'Save',
                inputPlaceholder: 'Type your percentage here...',
                inputAttributes: {
                    'aria-label': 'Type your percentage here'
                },
                showCancelButton: true
            })

            if (text) {
                $.ajax({
                    type: "POST",
                    url: "{{ url('admin/seo_partner/edit_partner') }}",
                    data: {user_id:user_id,PARTNER_RECEIVED_PARCENTAGE: text,_token: "{{ csrf_token() }}"},
                    success: function (res)
                    {
                        $('#dataTable').DataTable().ajax.reload();
                    }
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





