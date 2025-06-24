@extends('user.layout')
@section('title', __('Level'))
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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Level')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url(Auth::user()->role_name.'/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Level Info')</li>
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

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                @include('includes.scale')
                <div class="card mb-5 mb-xl-10 d-none">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <!--begin::Heading-->
                        <div class="card-title">
                            <h3>@lang('Diese Coupons kannst du freischalten')</h3>
                        </div>
                        <!--end::Heading-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body p-0">
                        <!--begin::Table wrapper-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table class="table table-flush align-middle table-row-bordered table-row-solid gy-4 gs-9">
                                <!--begin::Thead-->
                                <thead class="border-gray-200 fs-5 fw-bold bg-lighten">
                                    <tr>
                                        <th class="min-w-100px">@lang('ID')</th>
                                        <th class="min-w-100px">@lang('Date')</th>
                                        <th class="min-w-150px">@lang('For')</th>
                                        <th class="min-w-150px">@lang('Amount')</th>
                                    </tr>
                                </thead>
                                <!--end::Thead-->
                                <!--begin::Tbody-->
                                
                                <tbody class="fw-6 fw-bold text-gray-600" id="resultDiv">
                                   
                                </tbody>
                                <!--end::Tbody-->
                                </tfoot>
                            </table>
                            <!--end::Table-->

                            <div class=" row justify-content-center">
                                <div class="col-8 col-md-6 text-center py-5">
                                    <button type="button" class="btn btn-lg btn-dark loadMoreBtn" data-kt-element="type-next">
                                        <span class="indicator-label">@lang('Load more')</span>
                                        <span class="indicator-progress">@lang('Please wait...')
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    </button>

                                </div>
                            </div>


                        </div>
                        <!--end::Table wrapper-->
                    </div>
                    <!--end::Card body-->
                </div>


            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>

@endsection

@push('script')
<script>
    let per_page = 10;
    let category_id = 0; //0 = mean all
    let total_page = 1;
    let page = 0;
    getAjaxPosts()


    // Want to use async/await? Add the `async` keyword to your outer function/method.
    async function getAjaxPosts() {

        if (total_page > page) {
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('.loadMoreBtn').attr('disabled','true')

            try {
                page++
                const response = await axios.get("/customer/get-ajax/transactions?per_page=" + per_page + "&page=" + page + "");
                if (response.data) {
                    $('.totalItem').text(response.data.total)
                        total_page = response.data.total_page
                        $('.loading').hide();
                    if (total_page == page) {
                        $('.loadMoreBtn').hide();
                    } else {
                        $('.loadMoreBtn').show();
                    }

                    if (page == 1) {
                        if(response.data.html == ""){
                            $('#resultDiv').html('<td colspan="5"><p class="text-center">Keine Daten gefunden!</p></td>')
                        }else{
                            $('#resultDiv').html(response.data.html)
                        }

                    } else {
                        $('#resultDiv').append(response.data.html)

                    }
                }

            } catch (error) {
                console.error(error.response.data);  
            }

            $('.indicator-label').show()
            $('.indicator-progress').hide()
            $('.loadMoreBtn').removeAttr('disabled')

        }
    }

    $('.loadMoreBtn').click(function() {
        $(this).hide()
        getAjaxPosts()
    })
    $('.withdrawBtn').click(function() {
        $('#kk_modal_withdraw').modal('show')
    })

    $('#kk_withdraw_form').on('submit',function(e){
        e.preventDefault()
        $('.with-errors').text('')
        $('.indicator-label').hide()
        $('.indicator-progress').show()
        $('#kk_withdraw_form_submit_btn').attr('disabled','true')

        var formData = new FormData(this);

        $.ajax({
            type:"POST",
            url: "{{ url('partner/withdrawal/request/send')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success:function(data){
                if(data.success ==  false || data.success ==  "false"){
                    var arr = Object.keys(data.errors);
                    var arr_val = Object.values(data.errors);
                    for(var i= 0;i < arr.length;i++){
                    $('.'+arr[i]+'-error').text(arr_val[i][0])
                    }
                }else if(data.error || data.error == true){
                    var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data.message + '</div>';
                    $('#kk_withdraw_form').find('.messages').html(alertBox).show();
                }else{
                    // empty the form
                    $('#kk_withdraw_form')[0].reset();
                    $('#kk_modal_withdraw').modal('hide')
                    Swal.fire({
                        text: data.message,
                        icon: "success",
                        buttonsStyling: !1,
                        confirmButtonText: "{{__('Ok, verstanden!')}}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-primary"
                        }
                    }).then((function () {
                        //refresh datatable
                        location.reload()
                    }))
                }

            $('.indicator-label').show()
            $('.indicator-progress').hide()
            $('#kk_withdraw_form_submit_btn').removeAttr('disabled')

            }
        });

    })
</script>
@endpush
