@extends('user.layout')
@section('title', __('Categories'))

@section('content')
    <link rel="stylesheet" href="{{asset('drag/dataTables.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('drag/jquery-ui.css')}}">

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Categories')</h1>
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('partner/dashboard') }}"
                                class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">@lang('Categories Management')</li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-dark">@lang('Categories list')</li>
                    </ul>
                </div>
                <div class="d-flex align-items-center py-1">
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-primary">@lang('Back')</a>
                </div>
            </div>
        </div>


         <style type="text/css">
                        .drag-card-wrapper{
                            background: #fff;
                            padding: 15px;
                            box-shadow: 0 .5rem 1.5rem .5rem rgba(0, 0, 0, .075) !important;
                            border-radius: 15px;
                        }
                        .tags-desc h6{
                            text-transform: uppercase;
                            font-weight: 700;
                        }
                        .tags-desc p{
                            text-transform: capitalize;
                            font-size: 16px;
                        }
                    </style>

        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <div class="d-flex align-items-center position-relative my-1">
                                @if(isset($type) && $type == "SubCategory")
                                    @lang("Re-Order Sub Categories")
                                @else
                                    @lang("Re-Order Main Categories")
                                @endif
                            </div>
                        </div>
                        {{--<div class="card-toolbar flex-row-fluid justify-content-end gap-5"
                            data-select2-id="select2-data-123-0tix">
                            <a href="javascript:;" class="btn btn-sm btn-primary me-3"
                                onclick="addNew()">@lang('Add Portfolio')</a>
                        </div>--}}
                    </div>
                    <div class="card-body pt-0">
                        <div class="mt-3">
                            <div class="row" id="sortable">
                                @if(isset($categories))
                                @foreach($categories as $category)
                                    <div class="col-lg-4 mb-3 ui-state-default" style="border: none !important; background: transparent !important;" id="{{$category->id}}">
                                        <div class="drag-card-wrapper">
                                            <div class="card card-img mb-0">
                                            @if(isset($category->image))
                                            <img src="{{asset($category->image)}}" class="card-img-top img-fluid" alt="...">
                                            @endif
                                            <div class="tags-desc">
                                                <h6>@lang('Category Name'):</h6>
                                                <p class="mb-0">{{$category->name ?? ""}}</p>
                                            </div>

                                        </div>
                                        </div>
                                        
                                    </div>
                                @endforeach
                                @else
                                    <p>No Category Found.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
{{--    <script src="https://cdn.datatables.net/rowreorder/1.2.7/js/dataTables.rowReorder.min.js"></script>--}}

<script src="{{asset('drag/jquery-ui.js')}}"></script>
{{--<script src="{{asset('drag/jquery.dataTables.js')}}"></script>--}}
<script src="{{asset('drag/dataTables.bootstrap5.js')}}"></script>
{{--<script src="{{asset('drag/data-table.js')}}"></script>--}}

    <script type="text/javascript">

        var parentId = "";
        @if(isset($id) && isset($type) && $type == "SubCategory")
            parentId = "{{$id}}";
        @endif

        $("#sortable").sortable({
            update: function (event, ui) {
                var order = $(this).sortable('toArray');
                console.log(order);
                /*$.blockUI({
                    css: {
                        border: 'none',
                        padding: '15px',
                        backgroundColor: '#000',
                        '-webkit-border-radius': '10px',
                        '-moz-border-radius': '10px',
                        opacity: .5,
                        color: '#fff'
                    }
                });*/
                $.ajax({
                    type: 'POST',
                    url: '{{route("partner.updateCategoryOrder")}}',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order : order,
                        parentId : parentId
                    },
                    success: function (response, status) {
                        if (response.result === 'success') {
                            $.unblockUI();
                            successMsg(response.message);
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
                                //refresh datatable
                                // $('#dataTable').DataTable().ajax.reload();
                            }))


                        } else if (response.result === 'error') {
                            $.unblockUI();
                            errorMsg(response.message);
                        }
                    },
                    error: function (data, status) {
                        if (data.status === 422) {
                            $.unblockUI();
                            errorMsg(data.responseJSON.message);
                        } else {
                            $.unblockUI();
                            errorMsg(data.responseJSON.message);
                        }
                    }
                });
            }
        });

        $("#sortable").disableSelection();


       /* //deletePortfolio
        function deleteCategory(id) {
            Swal.fire({
                text: "{{ __('Sind Sie sicher, dass Sie dies löschen möchten?') }}",
                icon: "warning",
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
                    $.ajax({
                        type: "GET",
                        url: "{{ url('partner/categories/delete') }}" + '/' + id,
                        data: {},
                        success: function(res) {
                            if (res.success) {
                                Swal.fire({
                                    text: res.message,
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "{{ __('Ok, got it') }}!",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary"
                                    }
                                }).then((function() {
                                    //refresh datatable
                                    $('#dataTable').DataTable().ajax.reload();
                                }))
                            }
                        }
                    });

                } else { //if cancel
                    Swal.fire({
                        text: "{{ __('Item has not been deleted') }}",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "{{ __('Ok, got it') }}!",
                        customClass: {
                            confirmButton: "btn fw-bold btn-primary"
                        }
                    })
                }
            }))
        }

        */
    </script>
@endpush
