@extends('admin.layout.app')
@section('title', __('All Partners'))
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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('New Partners')</h1>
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
                            <a href="{{url('admin/users/partners')}}" class="text-muted text-hover-primary">@lang('User Management')</a>
                        </li>
                        <!--end::Item-->
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('All Partners')</li>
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
                                        class="form-control form-control-solid w-250px ps-14 kk_searchInput" placeholder="@lang('Search user')">
                                </div>
                                <!--end::Search-->
                            </div>
                            <!--begin::Card title-->

{{--                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5"--}}
{{--                                data-select2-id="select2-data-123-0tix">--}}
{{--                                <div class="w-100 mw-150px" data-select2-id="select2-data-122-mhmq">--}}
{{--                                    <!--begin::Select2-->--}}
{{--                                    <select class="form-select form-select-solid select2-hidden-accessible kk-datatable-filter"--}}
{{--                                        data-control="select2" data-hide-search="true" data-placeholder="@lang('Status')"--}}
{{--                                        data-kt-ecommerce-product-filter="status" data-select2-id="select2-data-10-i8aq"--}}
{{--                                        tabindex="-1" aria-hidden="true">--}}
{{--                                        <option data-select2-id="select2-data-12-ibou"></option>--}}
{{--                                        <option value="all">@lang('All')</option>--}}
{{--                                        <option value="0">@lang('Pending')</option>--}}
{{--                                        <option value="1">@lang('Active')</option>--}}
{{--                                        <option value="2">@lang('Rejected')</option>--}}
{{--                                        <option value="3">@lang('Deleted')</option>--}}
{{--                                    </select>--}}
{{--                                    <!--end::Select2-->--}}
{{--                                </div>--}}

{{--                            </div>--}}

                        </div>
                        <!--end::Card header-->


                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <div id="kt_table_users_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="table-responsive"><table class="table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer" id="dataTable">
                            <!--begin::Table head-->
                            <thead>
                                <!--begin::Table row-->
                                <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                                    <th>#</th>
                                    <th>@lang('Shop Name')</th>
                                    <th>@lang('Owner')</th>
                                    <th >@lang('Email')</th>
                                    <th >@lang('Partner Status')</th>
                                    <th >@lang('Account Type')</th>
                                    <th >@lang('Email Verification')</th>
                                    <th >@lang('Is Published')</th>
                                    <th >@lang('Partner Received Percentage')</th>
                                    <th>@lang('Joined Date')</th>
                                    <th>@lang('Note')</th>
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
        ajax: {
            url: "{{ url('admin/users/new_partners') }}",
            error: function(xhr, error, code) {
                console.log('AJAX error:', error); // Logs error to console
                console.log('AJAX error details:', xhr.responseText); // Logs error details
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            {data: 'shop_name', name: 'partners.shop_name'},
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'is_verified_partner', name: 'is_verified_partner'},
            {data: 'is_self_service_provider', name: 'partners.is_self_service_provider'},
            {data: 'email_verified_at', name: 'email_verified_at'},
            {data: 'isPublished', name: 'partners.isPublished'},
            {data: 'PARTNER_RECEIVED_PARCENTAGE', name: 'PARTNER_RECEIVED_PARCENTAGE'},
            {data: 'created_at', name: 'created_at'},
            {data: 'note', name: 'partners.note', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[8, 'desc']],
    });

        $('.kk_searchInput').on('keyup',function(){
            table.search(this.value).draw()
        })

        $('.kk-datatable-filter').on('change',function(){
            console.log(this.value)
            // alert(this.value);
            table.ajax.url( "{{ url('admin/users/partners?status=') }}"+this.value ).load();
        })

    })

//add note
$('#dataTable').on('click','.noteBtn',function(){
    var id = $(this).data('id');
    var note = $(this).data('note');
    addNote(id,note)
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
            url: "{{ url('admin/users/edit_user') }}",
            data: {user_id:user_id,PARTNER_RECEIVED_PARCENTAGE: text,_token: "{{ csrf_token() }}"},
            success: function (res)
            {
                $('#dataTable').DataTable().ajax.reload();
            }
        });
        }
}

async function addNote(id,note){
    const { value: text } = await Swal.fire({
        input: 'textarea',
        inputLabel: 'Note',
        inputValue: note,
        confirmButtonText: 'Save',
        inputPlaceholder: 'Type your note here...',
        inputAttributes: {
            'aria-label': 'Type your note here'
        },
        showCancelButton: true
        })

        if (text) {
            $.ajax({
            type: "POST",
            url: "{{ url('admin/users/savenote') }}",
            data: {id:id,note: text,_token: "{{ csrf_token() }}"},
            success: function (res)
            {
                $('#dataTable').DataTable().ajax.reload();
            }
        });
        }
}

    //chagneStatus function
    function changeStatus(id){
        Swal.fire({
            text: "{{__('Are you sure you want to change partner status')}}?",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "{{__('Yes, Confirm')}}!",
            cancelButtonText: "{{__('No, cancel')}}",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-active-light-primary"
            }
        }).then((function (o) {
            if(o.value){ //if agree
                $.ajax({
                    type: "GET",
                    url: "{{ url('admin/users/change-status') }}"+'/'+id,
                    data: {},
                    success: function (res)
                    {
                        if(res.success){
                            Swal.fire({
                                text: "{{__('Partner status has been changed')}}!.",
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
                    text: "{{__('Status has not been change')}}",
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

    //updatePartnerStatus function
    $('#dataTable').on('click','.partnerStatusUpdate',function(){
        let id = $(this).data('id')
        let status = $(this).data('status')

        let msg = '';
        if(status == 1){
            msg = "{{__('Are you sure want to accept this partner account')}}?"
        }else{
            msg = "{{__('Are you sure want to reject this partner account')}}?"
        }
        Swal.fire({
            text: msg,
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "{{__('Yes, Confirm')}}!",
            cancelButtonText: "{{__('No, cancel')}}",
            customClass: {
                confirmButton: "btn fw-bold btn-success",
                cancelButton: "btn fw-bold btn-active-light-primary"
            }
        }).then((function (o) {
            if(o.value){ //if agree
                $.ajax({
                    type: "POST",
                    url: "{{ url('admin/users/status/is_verified_partner') }}",
                    data: {
                        id :  id,
                        is_verified_partner : status,
                        _token : "{{ csrf_token() }}"
                    },
                    success: function (res)
                    {
                        if(res.success){
                            Swal.fire({
                                text: "{{__('Partner status has been changed')}}!.",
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
                    text: "{{__('Status has not been change')}}",
                    icon: "error",
                    buttonsStyling: !1,
                    confirmButtonText: "{{__('Ok, got it')}}!",
                    customClass: {
                        confirmButton: "btn fw-bold btn-primary"
                    }
                })
            }
        }))
    })


    //deletePartner
    function deletePartner(id){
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
                    url: "{{ url('admin/users/delete-partner') }}"+'/'+id,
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
       //restoreUser
       function restoreUser(id){
        Swal.fire({
            text: "{{__('Are you sure you want restore this account?')}}",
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
                    url: "{{ url('admin/users/restore') }}"+'/'+id,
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
                    text: "{{__('Item has not been restored')}}",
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
@endpush





