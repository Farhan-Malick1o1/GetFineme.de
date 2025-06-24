@extends('user.layout')
@section('title', __('Booking Invoice'))
@section('content')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .kk-card-action{
            visibility: hidden !important;
            display: none!important
        }
        #printArea, #printArea * {
            visibility: visible;
        }
        #printArea {
            position: absolute;
            left: 0;
            top: 0;
        }
    }
</style>
	<!--begin::Post-->
    <div class="post d-flex flex-column-fluid" >
        <!--begin::Container-->
        <div id="printArea" class="container-lg p-0" >
            <div class="card" >
                <!-- begin::Body-->
                <div class="card-body py-20">
                    <!-- begin::Wrapper-->
                    <div class="mw-lg-950px mx-auto w-100">
                        <!-- begin::Header-->
                        <div class="d-flex justify-content-between kk-flex-column flex-sm-row mb-19">
                            <!--end::Logo-->
                            <div class="text-sm-start">
                                  <!--begin::Logo-->
                                  <a href="{{url('/')}}" class="d-block mw-150px ">
                                    <img alt="Logo" src="{{ asset(getOption('logo'))}}" class="w-100">
                                </a>
                                <!--end::Logo-->
                                <!--begin::Text-->
                                <div class="fw-bold fs-4 text-muted mt-7">
                                    <div>{{getOption('contact_address')}}</div>
                                    <div>{{getOption('contact_email')}}</div>
                                </div>
                                <!--end::Text-->
                            </div>
                            <h4 class="fw-boldest text-gray-800 fs-2qx pe-5 pb-7 text-sm-end">@lang('INVOICE')</h4>
                            <h2 class="fw-bolder"> {{formatID($booking->id)}}</h2>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="pb-12">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column gap-7 gap-md-10">
                                <!--begin::Message-->
                                <div class="fw-bolder fs-2">Dear {{$booking->customer->name}} 
                                <span class="fs-6">({{$booking->customer->email}})</span>,
                                <br>
                                <span class="text-muted fs-5">@lang('Here are your order details. We thank you for your purchase.')</span></div>
                                <!--begin::Message-->
                                <!--begin::Separator-->
                                <div class="separator"></div>
                                <!--begin::Separator-->
                                <!--begin::Billing & shipping-->
                                <div class="d-flex flex-sm-row gap-7 gap-md-10 fw-bolder">
                                    <div class="flex-root d-flex flex-column">
                                        <span class="text-muted">@lang('Customer Information')</span>
                                        <span class="fs-6">{{$booking->customer->name}}
                                        <br>{{$booking->customer->email}}
                                        <br>{{isset($booking->customer->address->name) ? $booking->customer->address->name : ''}}
                                        </span>
                                    </div>
                                    <div class="flex-root d-flex flex-column">
                                        <span class="text-muted">@lang('Salon Information')</span>
                                        <span class="fs-6">{{$booking->partner->partner_info->shop_name}}
                                        <br>{{$booking->partner->email}}
                                        <br>{{$booking->partner->mobile}}
                                        <br>{{$booking->partner->partner_info->address}}</span>
                                    </div>
                                </div>
                                <!--end::Billing & shipping-->
                                <!--begin:Order summary-->
                                <div class="d-flex justify-content-between flex-column">
                                    <!--begin::Table-->
                                    <div class="table-responsive border-bottom mb-9">
                                        <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                                            <thead>
                                                <tr class="border-bottom fs-6 fw-bolder text-muted">
                                                    <th class="min-w-175px pb-2">@lang('Products')</th>
                                                    <th class="min-w-70px text-end pb-2">@lang('Duration')</th>
                                                    <th class="min-w-80px text-end pb-2">@lang('QTY')</th>
                                                    <th class="min-w-100px text-end pb-2">@lang('Total')</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fw-bold text-gray-600">
                                                @foreach ($booking->bookingItems as $item)
                                                <tr>
                                                    <!--begin::Product-->
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <!--begin::Thumbnail-->
                                                            <a href="#" class="symbol symbol-50px">
                                                                <span class="symbol-label" style="background-image:url({{asset($item->product->image)}});"></span>
                                                            </a>
                                                            <!--end::Thumbnail-->
                                                            <div class="ms-5">
                                                                <!--begin::Title-->
                                                                <a href="#" class="text-gray-800 text-hover-primary fs-5 fw-bolder">{{$item->product->name}}</a>
                                                                <!--end::Title-->
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <!--end::Product-->
                                                    
                                                    <td class="text-end">
                                                        <span class="badge badge-light-info">{{durationFormat($item->product->duration_minutes, $item->product->duration_hours)}}</span>
                                                    </td>
                                                    <td class="text-end">{{$item->quantity}}</td>
                                                    <td class="text-end">{{currencyFormat($item->amount)}}</td>
                                                </tr>
                                                <!--end::Products-->
                                                @endforeach
                                                <!--begin::Subtotal-->
                                                <tr>
                                                    <td></td>
                                                    <td class="text-end"><span class="badge badge-light-info">{{totalDurationFormat($booking->booking_duration)}}</span></td>
                                                    <td class="text-end">@lang('Subtotal')</td>
                                                    <td class="text-end">{{currencyFormat($booking->total_amount + $booking->discount)}}</td>
                                                </tr>
                                                <!--end::Subtotal-->
                                                <!--begin::VAT-->
                                                <tr>
                                                    <td colspan="3" class="text-end">@lang('Discount')</td>
                                                    <td class="text-end">-{{currencyFormat($booking->discount)}}</td>
                                                </tr>
                                                <!--end::VAT-->
                                                <!--begin::Grand total-->
                                                <tr>
                                                    <td colspan="3" class="fs-3 text-dark fw-bolder text-end">@lang('Grand Total')</td>
                                                    <td class="text-dark fs-3 fw-boldest text-end">{{currencyFormat($booking->total_amount)}}</td>
                                                </tr>
                                                <!--end::Grand total-->
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--end::Table-->
                                </div>
                                <!--end:Order summary-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Body-->
                        <!-- begin::Footer-->
                        <div class="d-flex flex-stack flex-wrap mt-lg-20 pt-13 kk-card-action" >
                            <!-- begin::Actions-->
                            <div class="my-1 me-5">
                                <!-- begin::Pint-->
                                <button type="button" class="btn btn-success my-1 me-12" onclick="window.print();">@lang('Rechnung drucken')</button>
                                <!-- end::Pint-->
                                <!-- begin::Download-->
                                <a href="{{ url(Auth::user()->role_name.'/booking/'.$booking->id)}}" class="btn btn-secondary my-1 ">@lang('Back')</a>
                                <!-- end::Download-->
                            </div>
                            <!-- end::Actions-->
                        </div>
                        <!-- end::Footer-->
                    </div>
                    <!-- end::Wrapper-->
                </div>
                <!-- end::Body-->
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->

@endsection