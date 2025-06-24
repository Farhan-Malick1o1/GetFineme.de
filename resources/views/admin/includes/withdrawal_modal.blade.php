<!--begin::Card body-->
<div id="kt_customer_view_payment_method" class="card-body pt-0">
    <!--begin::Option-->
    <div class="py-0" data-kt-customer-payment-method="row">
        <!--begin::Header-->
        <div class="py-3 d-flex flex-stack flex-wrap">

            <!--begin::Logo-->
            <img src="assets/media/svg/card-logos/mastercard.svg" class="w-40px me-3" alt="">
            <!--end::Logo-->
            <!--begin::Summary-->
            <div class="me-3">
                <div class="d-flex align-items-start">
                    <div class="text-gray-800 fw-bolder text-uppercase">{{$data->method}}</div>
                    @if($data->isPrimary == 1)
                    <div class="badge badge-light-primary ms-5"> @lang('Primary')</div>
                    @endif
                </div>
                {{-- <div class="text-muted">Expires Dec 2024</div> --}}
            </div>
            <!--end::Summary-->

            <!--begin::Toolbar-->
            <div class="d-flex my-3 ms-9">

                <!--begin::Edit-->

                <!--end::Edit-->

                <!--end::More-->
            </div>
            <!--end::Toolbar-->
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div id="kt_customer_view_payment_method_1" class="collapse show fs-6 ps-10" data-bs-parent="#kt_customer_view_payment_method">
            <!--begin::Details-->
            <div class="d-flex flex-wrap py-5">
                <!--begin::Col-->
                <div class="flex-equal me-5">
                    <table class="table table-flush fw-bold gy-1" >
                        <tbody><tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Account Name')</td>
                            <td class="text-gray-800 text-hover-primary">{{ $data->account_holder_name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Card Number')</td>
                            <td class="text-gray-800 text-hover-primary">{{$data->account_number}}</td>
                        </tr>
                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Account Type') </td>
                            <td class="text-gray-800 text-hover-primary">{{$data->account_type}}</td>
                        </tr>
                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Bank Name')</td>
                            <td class="text-gray-800 text-hover-primary">{{$data->bank_name}}</td>
                        </tr>
                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Bank Country')</td>
                            <td class="text-gray-800 text-hover-primary">{{$data->bank_country}}</td>
                        </tr>
                        {{-- <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Branch Name')</td>
                            <td class="text-gray-800 text-hover-primary">{{$data->branch_name}}</td>
                        </tr> --}}
                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('IBAN')</td>
                            <td class="text-gray-800 text-hover-primary">{{$data->routing_number}}</td>
                        </tr>
                    </tbody></table>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="flex-equal">
                    <table class="table table-flush fw-bold gy-1">
                        <tbody>
                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Name')</td>
                            <td class="text-gray-800">{{$data->user->name}}</td>
                        </tr>

                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Email')</td>
                            <td class="text-gray-800">
                                <a href="#" class="text-gray-900 text-hover-primary">{{$data->user->email}}</a>
                            </td>
                        </tr>
                        @if(isset($data->user->mobile))
                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Mobile')</td>
                            <td class="text-gray-800">
                                <a href="#" class="text-gray-900 text-hover-primary">{{$data->user->mobile}}</a>
                            </td>
                        </tr>
                        @endif
                        @if(isset($data->user->address->name))
                        <tr>
                            <td class="text-muted min-w-125px w-125px">@lang('Address')</td>
                            <td class="text-gray-800">
                                <a href="#" class="text-gray-900 text-hover-primary">{{$data->user->address->name}}</a>
                            </td>
                        </tr>
                        @endif

                    </tbody></table>
                </div>
                <!--end::Col-->
            </div>
            <!--end::Details-->
        </div>
        <!--end::Body-->
    </div>

</div>
<!--end::Card body-->
