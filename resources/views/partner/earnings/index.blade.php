@extends('user.layout')
@section('title', __('Earnings'))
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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Earnings')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url(Auth::user()->role_name . '/dashboard') }}"
                                class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Earnings Management')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Earnings')</li>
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
                <div class="card card-xxl-stretch mb-5 mb-xl-10">
                    <!--begin::Body-->
                    <div class="card-body pt-7 pb-0 px-0">
                        <!--begin::Tab content-->
                        <div class="tab-content">
                            <!--begin::Tab panel-->
                            <div class="tab-pane fade active show" id="kt_security_summary_tab_pane_hours" role="tabpanel">
                                <!--begin::Row-->
                                <div class="row p-0 mb-5 px-9">

                                    <!--begin::Col-->
                                    {{-- <div class="col">
                                        <div class="border border-dashed border-gray-300 text-center min-w-125px rounded pt-4 pb-2 my-3"
                                            style="height: 100px;">
                                            <span class="fs-4 fw-bold text-success d-block">@lang('Available for Withdrawal')</span>
                                            <span class="fs-2hx fw-bolder text-gray-900 counted" data-kt-countup="true"
                                                data-kt-countup-value="{{ Auth::user()->balance }}">{{ currencyFormat(Auth::user()->balance) }}</span>
                                        </div>
                                    </div> --}}
                                    <!--end::Col-->

                                    <!--begin::Col-->
                                    <div class="col">
                                        <div class="border border-dashed border-gray-300 text-center min-w-125px rounded pt-4 pb-2 my-3"
                                            style="height: 100px;">
                                            <span class="fs-4 fw-bold text-dark d-block">@lang('Net Income')</span>
                                            <span class="fs-2hx fw-bolder text-gray-900 counted" data-kt-countup="true"
                                                data-kt-countup-value="{{ Auth::user()->partner_info->total_earnings }}">{{ currencyFormat(Auth::user()->partner_info->total_earnings) }}</span>
                                        </div>
                                    </div>
                                    <!--end::Col-->

                                    <!--begin::Col-->
                                    {{-- <div class="col">
                                        <div class="border border-dashed border-gray-300 text-center min-w-125px rounded pt-4 pb-2 my-3"
                                            style="height: 100px;">
                                            <span class="fs-4 fw-bold text-info d-block">@lang('Withdrawn')</span>
                                            <span class="fs-2hx fw-bolder text-gray-900 counted" data-kt-countup="true"
                                                data-kt-countup-value="{{ $total_withdrawn }}">{{ currencyFormat($total_withdrawn) }}</span>
                                        </div>
                                    </div> --}}
                                    <!--end::Col-->
                                    <!--begin::Col-->
{{--                                    <div class="col">--}}
{{--                                        <div class="border border-dashed border-gray-300 text-center min-w-125px rounded pt-4 pb-2 my-3"--}}
{{--                                            style="height: 100px;">--}}
{{--                                            <span class="fs-4 fw-bold text-danger d-block">@lang('Due Admin Commission')</span>--}}
{{--                                            <span class="fs-2hx fw-bolder text-gray-900 counted" data-kt-countup="true"--}}
{{--                                                data-kt-countup-value="{{ Auth::user()->owe_balance }}">{{ currencyFormat(Auth::user()->owe_balance) }}</span>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
                                    <!--end::Col-->
                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Tab panel-->
                        </div>
                        <!--end::Tab content-->
                    </div>
                    <!--end::Body-->

                </div>
                {{-- show bootstrap alert --}}
                @if (Auth::user()->stripe_connect_id && Auth::user()->stripe_connect_status == 0)
                    <div class="alert alert-danger" role="alert">
                        @lang("You cannot activate the online payment method until your Stripe Connect account is complete.")
                            <a href="{{ url('/partner/stripe-connect') }}" target="_blank" class="text-black">@lang('Click here')</a>
                        @lang('to complete your Stripe Connect account.')
                    </div>
                @endif

                <div class="card mb-5 mb-xl-10">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <!--begin::Heading-->
                        <div class="card-title">
                            <h3>@lang('Transactions History')</h3>
                        </div>
                        <!--end::Heading-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            {{-- @if (Auth::user()->balance >= getOption('MINIMUM_WITHDRAW_LIMIT'))
                                <a href="javascript:;" class="btn btn-sm btn-success m-1 withdrawBtn">@lang('Withdraw Balance')</a>
                            @else
                                <a href="javascript:;" class="btn btn-sm btn-success m-1 disabled">@lang('Withdraw Balance')</a>
                            @endif --}}
                            @if (Auth::user()->stripe_connect_id)
                                <a href="{{ url('/partner/stripe-connect') }}" target="_blank"
                                    class="btn btn-sm y m-1" style="background: #625afa;color: #fff;">@lang('Manage Stripe Account')</a>
                            @else
                                <a href="{{ url('/partner/stripe-connect') }}" target="_blank"
                                    class="btn btn-sm y m-1" style="background: #625afa;color: #fff;">@lang('Connect Stripe Account')</a>
                            @endif
                        </div>
                        <!--end::Toolbar-->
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
                                        {{-- <th class="min-w-150px">@lang('Plateform Commission')</th> --}}
{{--                                        <th class="min-w-150px">@lang('Plattformkommission')</th>--}}
                                        <th class="min-w-150px">@lang('status')</th>
{{--                                        <th class="min-w-150px">@lang('Invoice')</th>--}}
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
                                    <button type="button" class="btn btn-lg btn-dark loadMoreBtn" style="display: none"
                                        data-kt-element="type-next">
                                        <span class="indicator-label">@lang('Load more')</span>
                                        <span class="indicator-progress">@lang('Please wait')...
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

    <!--begin::Modal - withdraw modal-->
    <div class="modal fade" id="kk_modal_withdraw" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <!--begin::Modal title-->
                    <h2 class="title">@lang('Withdraw Balance')</h2>
                    <!--end::Modal title-->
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
                <!--end::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <!--begin::Form-->
                    <form id="kk_withdraw_form" class="form" action="{{ url('withdrawal/request/send') }}">
                        <div class="messages"></div>
                        @csrf
                        <input type="hidden" name="id" value="">
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            @if (count($withdraw_methods) < 1)
                                <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                    <span class="required">@lang('No withdraw method found').</span>
                                </label>
                                <a href="{{ url('/partner/payment-methods') }}"
                                    class="btn btn-sm btn-primary m-1">@lang('Add Payment Method')</a>
                            @else
                                <!--begin::Label-->
                                <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                    <span class="required">@lang('Withdraw Method')</span>
                                    <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                        title="Bank's name"></i>
                                </label>
                                <!--end::Label-->
                                <select name="withdrawal_method" class="form-select form-select-solid"
                                    data-control="select2" data-hide-search="true" data-placeholder="Account Type">
                                    @foreach ($withdraw_methods as $method)
                                        <option value="{{ $method->id }}" {{ $method->isPrimary ? 'selected' : '' }}>
                                            {{ $method->bank_name }}</option>
                                    @endforeach
                                </select>
                                <div class="help-block with-errors withdrawal_method-error"></div>
                            @endif
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                <span class="required">@lang('Amount')</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                    title="Withdraw amount"></i>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid"
                                placeholder="{{ __('Withdraw amount') }}" name="amount"
                                value="{{ Auth::user()->balance }}" readonly />
                            <div class="help-block with-errors amount-error"></div>
                        </div>
                        <!--end::Input group-->


                        <!--begin::Actions-->
                        <div class="text-center pt-15">
                            <button type="reset" data-bs-dismiss="modal"
                                class="btn btn-light me-3">@lang('Discard')</button>
                            <button type="submit" id="kk_withdraw_form_submit_btn" class="btn btn-primary">
                                <span class="indicator-label">@lang('Submit')</span>
                                <span class="indicator-progress">@lang('Please wait')...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>
    <!--end::Modal - withdraw modal-->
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
                $('.loadMoreBtn').attr('disabled', 'true')

                try {
                    page++
                    const response = await axios.get("/partner/get-ajax/transactions?per_page=" + per_page + "&page=" +
                        page + "");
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
                            if (response.data.html == "") {
                                $('#resultDiv').html(
                                    '<td colspan="5"><p class="text-center">Keine Daten gefunden!</p></td>')
                            } else {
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

        $('#kk_withdraw_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_withdraw_form_submit_btn').attr('disabled', 'true')

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('partner/withdrawal/request/send') }}",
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
                    } else if (data.error || data.error == true) {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#kk_withdraw_form').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_withdraw_form')[0].reset();
                        $('#kk_modal_withdraw').modal('hide')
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
