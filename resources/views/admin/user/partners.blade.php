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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('All Partners')</h1>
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

                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5"
                            data-select2-id="select2-data-123-0tix">
                            <button id="deleteSelected" class="btn btn-xs btn-danger">{{__("Bulk Delete")}}</button>
                            {{--<button type="button" name="bulk_delete" id="bulk_delete" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-remove"></i></button>--}}
                            <div class="w-100 mw-150px" data-select2-id="select2-data-122-mhmq">
                                <!--begin::Select2-->
                                <select class="form-select form-select-solid select2-hidden-accessible kk-datatable-filter"
                                    data-control="select2" data-hide-search="true" data-placeholder="@lang('Status')"
                                    data-kt-ecommerce-product-filter="status" data-select2-id="select2-data-10-i8aq"
                                    tabindex="-1" aria-hidden="true">
                                    <option data-select2-id="select2-data-12-ibou"></option>
                                    <option value="all">@lang('All')</option>
                                    <option value="0">@lang('Pending')</option>
                                    <option value="1">@lang('Active')</option>
                                    <option value="2">@lang('Rejected')</option>
                                    <option value="3">@lang('Published')</option>
                                </select>
                                <!--end::Select2-->
                            </div>
                            @if(isset($plans))
                            <div class="w-100 mw-150px" data-select2-id="select2-data-122-mhmq">
                                <!--begin::Select2-->
                                <select class="form-select form-select-solid select2-hidden-accessible kk-datatable-filter-plans"
                                    data-control="select2" data-hide-search="true" data-placeholder="@lang('Plans')"
                                    data-kt-ecommerce-product-filter="plans" data-select2-id="select2-data-10-i8aq"
                                    tabindex="-1" aria-hidden="true">
                                    <option data-select2-id="select2-data-12-ibou"></option>
                                    <option value="all">@lang('All')</option>
                                    @foreach($plans as $plan)
                                        <option value="{{$plan->id}}">{{$plan->name}}</option>
                                    @endforeach
                                </select>
                                <!--end::Select2-->
                            </div>
                            @endif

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
                                        <th>@lang('Shop Name')</th>
                                        <th>@lang('Owner')</th>
                                        <th >@lang('Email')</th>
                                        <th >@lang('Partner Status')</th>
                                        <th >@lang('Account Type')</th>
                                        <th >@lang('Email Verification')</th>
                                        <th >@lang('Is Published')</th>
                                        <th >@lang('Partner Received Percentage')</th>
                                        <th>@lang('Joined Date')</th>
                                        <th>@lang('Plan')</th>
                                        {{--<th>@lang('Note')</th>--}}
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
            ajax: "{{ route('admin.users.partners') }}",
            columns: [
                {data: "checkbox", orderable:false, searchable:false},
                {data: 'DT_RowIndex' , name: 'DT_RowIndex',orderable: false, searchable: false },
                {data: 'shop_name', name: 'partner_info.shop_name'},
                {data: 'name', name: 'name'},
                {data: 'email', name: 'email'},
                {data: 'is_verified_partner', name: 'is_verified_partner'},
                {data: 'is_self_service_provider', name: 'partner_info.is_self_service_provider'},
                {data: 'email_verified_at', name: 'email_verified_at'},
                {data: 'isPublished', name: 'partner_info.isPublished'},
                {data: 'PARTNER_RECEIVED_PARCENTAGE', name: 'PARTNER_RECEIVED_PARCENTAGE'},
                {data: 'created_at', name: 'created_at'},
                {data: 'active_plan', name: 'active_plan'},
                // {data: 'active_plan', name: 'planSubscription.plan.active_plan'},
                // {data: 'note', name: 'note', orderable: false, searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "order": [[ 10, 'desc' ]]

        })

        $('.kk_searchInput').on('keyup',function(){
            table.search(this.value).draw()
        })

        $('.kk-datatable-filter').on('change',function(){
            console.log(this.value)
            // alert(this.value);
            table.ajax.url( "{{ url('admin/users/partners?status=') }}"+this.value ).load();
        })
        $('.kk-datatable-filter-plans').on('change',function(){
            console.log(this.value)
            // alert(this.value);
            table.ajax.url( "{{ url('admin/users/partners?plan=') }}"+this.value ).load();
        })


        /*$(document).on('click', '#bulk_delete', function(){
            var id = [];
            if(confirm("Are you sure you want to Delete this data?"))
            {
                $('.student_checkbox:checked').each(function(){
                    id.push($(this).val());
                });
                if(id.length > 0)
                {
                    $.ajax({
                        url:"{{ route('admin.partner.multi_delete')}}",
                        method:"get",
                        data:{id:id},
                        success:function(data)
                        {
                            alert(data);
                            $('#student_table').DataTable().ajax.reload();
                        }
                    });
                }
                else
                {
                    alert("Please select atleast one checkbox");
                }
            }
        });*/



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
                        url: "{{ route('admin.partner.multi_delete') }}",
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



    //if (confirm('Are you sure you want to delete the selected items?')) {
                    /*fetch('{{ route('admin.partner.multi_delete') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ ids: selectedIds })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Something went wrong!');
                        }
                    });
                    */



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

</script>
@endpush





