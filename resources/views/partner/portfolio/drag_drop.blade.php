@extends('user.layout')
@section('title', __('Portfolio'))

@section('content')
    <link rel="stylesheet" href="{{asset('drag/dataTables.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('drag/jquery-ui.css')}}">

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Portfolio')</h1>
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('partner/dashboard') }}"
                                class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">@lang('Portfolio Management')</li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-dark">@lang('Portfolio list')</li>
                    </ul>
                </div>
                <div class="d-flex align-items-center py-1">
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-primary">@lang('Back')</a>
                </div>
            </div>
        </div>

        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                @include('partner.portfolio.extra_cover_profile_section')
                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <div class="d-flex align-items-center position-relative my-1">
                            </div>
                        </div>
                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5"
                            data-select2-id="select2-data-123-0tix">
                            <a href="javascript:;" class="btn btn-sm btn-primary me-3"
                                onclick="addNew()">@lang('Add Portfolio')</a>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="mt-3">
                            <div class="row" id="sortable">
                                @foreach($portfolio_data as $portfolio)
                                    <div class="col-lg-4 mb-3 ui-state-default" id="{{$portfolio->id}}">
                                        <div class="card card-img">
                                            <img src="{{asset($portfolio->image)}}" class="card-img-top img-fluid" alt="...">
                                            <div>
                                                <title>Details:</title>
                                                <p>{{$portfolio->description ?? ""}}</p>
                                            </div>
                                            <div class="card-img-icon">
                                                <a class="btn btn-sm btn-primary" title="Edit" href="javascript:;" onclick="edit({{$portfolio->id}})">
                                                    <i data-feather="edit">Edit</i>
                                                </a>
                                                <a href="javascript:;" onclick="deletePortfolio({{$portfolio->id}})"
                                                   title="Delete" class="deleteRecord btn btn-sm btn-danger">
                                                    <i data-feather="trash">Delete</i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="kk_modal_new_category" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-end">

                    {{--<div class="mb-13 text-center">
                        <h1 class="mb-3">@lang('Add New Portfolio')</h1>
                    </div>--}}
                    <!--begin::Close-->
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
                    <!--end::Close-->
                </div>
                <!--begin::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <!--begin:Form-->
                    <form id="kk_modal_new_category_form" class="form" enctype="multipart/form-data">
                        <div class="messages"></div>
                        {{-- csrf token  --}}
                        @csrf
                        <input type="hidden" name="portfolio_id">

                        <!--begin::Heading-->
                       <div class="mb-13 text-center">
                            <!--begin::Title-->
                                <h1 class="mb-3">@lang('Add New Portfolio')</h1>
                            <!--end::Title-->
                           <div class="text-muted fw-bold fs-5">@lang('Fill up the form and submit')
                            </div>

                        </div>

                        <!--end::Heading-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-8 fv-row">
                            <!--begin::Label-->
                            <label class="col-12 col-form-label fw-bold fs-6">
                                <span class="">@lang('Portfolio Name')</span>
                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title=""
                                    data-bs-original-title="Name wird nicht veröffentlicht. Lediglich zu Ihrer Orientierung"
                                    aria-label="Name wird nicht veröffentlicht. Lediglich zu Ihrer Orientierung"></i>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid" placeholder=""
                                name="name" />
                            <div class="help-block with-errors name-error"></div>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-8 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                <span class="required">@lang('Photo')</span>
                            </label>
                            <!--end::Label-->
                            <div class="card-body text-center pt-0">
                                <!--begin::Image input-->
                                <div class="image-input image-input-empty image-input-outline mb-3"
                                    data-kt-image-input="true"
                                    style="background-image: url({{ asset('admin/media/blank-image.svg') }})">
                                    <!--begin::Preview existing icon-->
                                    <div class="image-input-wrapper w-150px h-150px"></div>
                                    <!--end::Preview existing icon-->
                                    <!--begin::Label-->
                                    <label
                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-kt-image-input-action="change" data-bs-toggle="tooltip" title=""
                                        data-bs-original-title="@lang('Change icon')">
                                        <i class="fa fa-pencil-alt fs-7"></i>
                                        <!--begin::Inputs-->
                                        <input type="file" name="icon" accept=".png, .jpg, .jpeg">
                                        <input type="hidden" name="icon_remove">
                                        <!--end::Inputs-->
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Cancel-->
                                    <span
                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title=""
                                        data-bs-original-title="Cancel icon">
                                        <i class="fa fa-times fs-2"></i>
                                    </span>
                                    <!--end::Cancel-->
                                    <!--begin::Remove-->
                                    <span
                                        class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-kt-image-input-action="remove" data-bs-toggle="tooltip" title=""
                                        data-bs-original-title="Remove icon">
                                        <i class="fa fa-times fs-2"></i>
                                    </span>
                                    <!--end::Remove-->
                                </div>
                                <!--end::Image input-->
                                <!--begin::Description-->
                                <div class="help-block with-errors icon-error"></div>
                                <div class="text-muted fs-7">@lang('Set the image of the service. Just') *.png, *.jpg and *.jpeg @lang('image files are accepted')
                                </div>
                                <!--end::Description-->
                            </div>

                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-8 fv-row">
                            <!--begin::Label-->
                            <label class="col-12 col-form-label fw-bold fs-6">
                                <span class="">@lang('Description')</span>
                            </label>
                            <!--end::Label-->
                            <textarea name="description" class="form-control form-control-solid"></textarea>

                            <div class="help-block with-errors description-error"></div>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-8 fv-row">
                            <!--begin::Label-->
                            <label class="col-12 col-form-label fw-bold fs-6">
                                <span class="">@lang('Image Order')</span>
                            </label>
                            <!--end::Label-->
                           <input type="number" name="image_order" class="form-control form-control-solid" value="{{$new_image_order ?? 1}}">

                            <div class="help-block with-errors image_order-error"></div>
                        </div>
                        <!--end::Input group-->


                        <!--begin::Actions-->
                        <div class="text-center">
                            <button type="reset" id="kk_modal_new_service_cancel"
                                class="btn btn-light me-3">@lang('Cancel')</button>
                            <button type="submit" id="kk_modal_new_service_submit" class="btn btn-primary">
                                <span class="indicator-label">@lang('Submit')</span>
                                <span class="indicator-progress">@lang('Please wait')...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end:Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>
@endsection

@push('script')
{{--    <script src="https://cdn.datatables.net/rowreorder/1.2.7/js/dataTables.rowReorder.min.js"></script>--}}

<script src="{{asset('drag/jquery-ui.js')}}"></script>
{{--<script src="{{asset('drag/jquery.dataTables.js')}}"></script>--}}
<script src="{{asset('drag/dataTables.bootstrap5.js')}}"></script>
{{--<script src="{{asset('drag/data-table.js')}}"></script>--}}

    <script type="text/javascript">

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
                    url: '{{route("partner.updatePortfolioOrder")}}',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order: order
                    },
                    success: function (response, status) {
                        if (response.result === 'success') {
                            $.unblockUI();
                            successMsg(response.message);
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

        // add new
        function addNew() {
            $('input[name="portfolio_id"]').val('')
            $('.with-errors').text('')
            $('.image-input').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
            $('.image-input-wrapper').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
            $('#kk_modal_new_category_form')[0].reset();
            $('#kk_modal_new_category').modal('show')
        }
        //edit modal
        function edit(id) {
            $.ajax({
                type: "GET",
                url: "{{ url('partner/portfolio/get') }}" + '/' + id,
                dataType: 'json',
                success: function(data) {
                    $('input[name="portfolio_id"]').val(data.id)
                    $('input[name="name"]').val(data.name)
                    $('input[name="description"]').val(data.description)
                    $('input[name="image_order"]').val(data.image_order)
                    $('select[name="status"]').val(data.status).change()
                    $('.image-input').css('background-image', 'url(' + data.image + ')')
                    $('.image-input-wrapper').css('background-image', 'url(' + data.image + ')')
                    $("#kk_modal_new_category").modal('show');
                }
            });
        }
        //new category save
        $('#kk_modal_new_category_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_modal_new_service_submit').attr('disabled', 'true')
            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('partner/portfolio/save') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success == false || data.success == "false") {
                        var arr = Object.keys(data.errors);
                        var arr_val = Object.values(data.errors);
                        for (var i = 0; i < arr.length; i++) {
                            $('.' + arr[i] + '-error').text(arr_val[i][0])
                        }
                    } else if (data.error || data.error == 'true') {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#kk_modal_new_category_form').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_modal_new_category_form')[0].reset();
                        $("#kk_modal_new_category").modal('hide');

                        Swal.fire({
                            text: data.message,
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then((function() {
                            //refresh datatable
                            $('#dataTable').DataTable().ajax.reload();
                        }))
                    }
                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_modal_new_service_submit').removeAttr('disabled')
                }
            });
        })

        //deletePortfolio
        function deletePortfolio(id) {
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
                        url: "{{ url('partner/portfolio/delete') }}" + '/' + id,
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
    </script>
@endpush
