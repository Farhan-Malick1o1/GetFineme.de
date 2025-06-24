@extends('admin.layout.app')
@section('title', __('Admin Dashboard'))
@section('content')
		<!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Row-->
                <div class="row gy-5 g-xl-8">
                    <!--begin::Col-->
                    <div class="col-12">
                        <!--begin::Mixed Widget 2-->
                        <div class="card card-xxl-stretch">
                            <!--begin::Header-->
                            <div class="bg-danger border-0 card-header pb-20 py-15">
                                <h3 class="card-title fw-bolder text-white">@lang('Transaction Statistics')</h3>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body p-0">
                                <!--begin::Stats-->
                                <div class="card-p mt-n20 position-relative">
                                    <!--begin::Row-->
                                    <div class="row g-0">
                                        <!--begin::Col-->
                                        <div class="bg-light-success col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                                            <div>
                                                <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                                <span class="svg-icon svg-icon-3x svg-icon-success d-block my-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                                        <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                                        <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                                        <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <a href="#" class="text-success fw-bold fs-6">@lang('Total Earnings')</a>
                                            </div>
                                            <div>
                                               <h4 class="py-8 text-success">
                                                {{currencyFormat(Auth::guard('admin')->user()->total_earning)}}
                                               </h4>
                                            </div>
                                        </div>
                                        <!--end::Col-->
                                        <!--begin::Col-->
                                        <div class="bg-light-info col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                                            <div>
                                                <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                                <span class="svg-icon svg-icon-3x svg-icon-info d-block my-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                                        <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                                        <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                                        <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <a href="#" class="text-info fw-bold fs-6">@lang('Total Transactions')</a>
                                            </div>
                                            <div>
                                               <h4 class="py-8 text-info">
                                               {{currencyFormat($total_transactions)}}
                                               </h4>
                                            </div>
                                        </div>
                                        <!--end::Col-->
                                        <!--begin::Col-->
                                        <div class="bg-light-danger col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                                            <div>
                                                <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                                <span class="svg-icon svg-icon-3x svg-icon-danger d-block my-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                                        <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                                        <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                                        <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <a href="#" class="text-danger fw-bold fs-6">@lang('Total Partner Unpaid Comission')</a>
                                            </div>
                                            <div>
                                               <h4 class="py-8 text-danger">
                                                {{currencyFormat($total_unpaid_comission)}}
                                               </h4>
                                            </div>
                                        </div>
                                        <!--end::Col-->
                                        <!--begin::Col-->
                                        <div class="bg-light-primary col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                                            <div>
                                                <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                                <span class="svg-icon svg-icon-3x svg-icon-primary d-block my-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                                        <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                                        <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                                        <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <a href="#" class="text-primary fw-bold fs-6">@lang('Total Withdrawal Request')</a>
                                            </div>
                                            <div>
                                               <h4 class="py-8 text-primary">
                                                {{currencyFormat($total_withdrawal_request)}}
                                               </h4>
                                            </div>
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Mixed Widget 2-->
                    </div>
                    <!--end::Col-->

                </div>
                <!--end::Row-->

                <!--begin::Row-->
                <div class="bg-white g-0 pt-5 px-6 row">
                <!--begin::Col-->
                <div class="bg-light-success col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                    <div>
                        <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                        <span class="svg-icon svg-icon-3x svg-icon-success d-block my-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <a href="#" class="text-success fw-bold fs-6">@lang('Total Customer')</a>
                    </div>
                    <div>
                        <h4 class="py-8 text-success">
                        {{ $total_customers }}
                        </h4>
                    </div>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="bg-light-info col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                    <div>
                        <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                        <span class="svg-icon svg-icon-3x svg-icon-info d-block my-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <a href="#" class="text-info fw-bold fs-6">@lang('Total Partners')</a>
                    </div>
                    <div>
                        <h4 class="py-8 text-info">
                        {{ $total_partners }}
                        </h4>
                    </div>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="bg-light-danger col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                    <div>
                        <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                        <span class="svg-icon svg-icon-3x svg-icon-danger d-block my-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <a href="#" class="text-danger fw-bold fs-6">@lang('Total Bookings')</a>
                    </div>
                    <div>
                        <h4 class="py-8 text-danger">
                        {{ $total_bookings}}
                        </h4>
                    </div>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="bg-light-primary col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                    <div>
                        <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                        <span class="svg-icon svg-icon-3x svg-icon-primary d-block my-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <a href="#" class="text-primary fw-bold fs-6">@lang('Total Completed Bookings')</a>
                    </div>
                    <div>
                        <h4 class="py-8 text-primary">
                        {{$total_completed_bookings}}
                        </h4>
                    </div>
                </div>
                <!--end::Col-->

                    <!--begin::Col-->
                <div class="bg-light-primary col d-flex justify-content-between mb-7 me-7 px-6 py-8 rounded-2">
                    <div>
                        <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                        <span class="svg-icon svg-icon-3x svg-icon-primary d-block my-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="8" y="9" width="3" height="10" rx="1.5" fill="black" />
                                <rect opacity="0.5" x="13" y="5" width="3" height="14" rx="1.5" fill="black" />
                                <rect x="18" y="11" width="3" height="8" rx="1.5" fill="black" />
                                <rect x="3" y="13" width="3" height="6" rx="1.5" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <a href="#" class="text-primary fw-bold fs-6">@lang('Total Earnings')</a>
                    </div>
                    <div>
                        <h4 class="py-8 text-primary">
                        {{$total_earnings ?? 0}}
                        </h4>
                    </div>
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->

            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
@endsection

@push('script')
<script>

</script>
@endpush
