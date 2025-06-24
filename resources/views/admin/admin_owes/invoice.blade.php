@extends('admin.layout.app')
@section('title', __('Booking Details'))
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
                            <div class="text-start">
                                <h2 class="fw-bolder">@lang('Invoice ID') {{formatID($partner->id)}}</h2>
                                <div class="">
                                    @if($type == 'unpaid')
                                        <span class="badge badge-danger">@lang('Unpaid')</span>
                                    @elseif($type == 'paid')
                                        <span class="badge badge-success">@lang('Paid')</span>
                                    @endif
                                </div>
                            </div>

                            <!--end::Logo-->
                            <div class="text-end">
                                  <!--begin::Logo-->
                                  <a href="{{url('/')}}" class="d-block mw-150px" style="float: right;">
                                    <img alt="Logo" src="{{ asset(getOption('logo'))}}" class="w-100">
                                </a><br><br>
                                <!--end::Logo-->
                                <!--begin::Text-->
                                <div class="fw-bold fs-4 text-muted mt-7">
                                    <div>{{getOption('contact_address')}}</div>
                                    <div>{{getOption('contact_email')}}</div>
                                </div>
                                <!--end::Text-->
                            </div>



                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="pb-12">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column gap-7 gap-md-10">
                                <!--begin::Message-->
                                <div class="fw-bolder fs-2">@lang('Dear') {{$partner->name}}
                                <span class="fs-6">({{$partner->email}})</span>,
                                <br>
                                {{-- <span class="text-muted fs-5">@lang('ACHTUNG! Keine Rechnung').</span> --}}
                            </div>
                                <!--begin::Message-->
                                <!--begin::Separator-->
                                <div class="separator"></div>
                                <!--begin::Separator-->
                                <!--begin::Billing & shipping-->
                                <div class="d-flex flex-sm-row gap-7 gap-md-10 fw-bolder">
                                    <div class="flex-root d-flex flex-column">
                                        <span class="text-muted">@lang('Customer Information')</span>
                                        <span class="fs-6">{{$partner->name}}
                                        <br>{{$partner->email}}
                                        <br>{{isset($partner->address->name) ? $partner->address->name : ''}}
                                        </span>
                                    </div>
                                    {{-- <div class="flex-root d-flex flex-column">
                                        <span class="text-muted">@lang('Salon Information')</span>
                                        <span class="fs-6">{{$booking->partner->partner_info->shop_name}}
                                        <br>{{$booking->partner->email}}
                                        <br>{{$booking->partner->mobile}}
                                        <br>{{$booking->partner->partner_info->address}}</span>
                                    </div> --}}
                                </div>
                                <!--end::Billing & shipping-->
                                <!--begin:Order summary-->
                                <div class="d-flex justify-content-between flex-column">
                                    <!--begin::Table-->
                                    <div class="table-responsive border-bottom mb-9">
                                        <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                                            <thead>
                                                <tr class="border-bottom fs-6 fw-bolder text-muted">
                                                    <th class="min-w-175px pb-2">@lang('Details')</th>
                                                    <th class="min-w-70px text-end pb-2">@lang('From')</th>
                                                    <th class="min-w-80px text-end pb-2">@lang('To')</th>
                                                    <th class="min-w-100px text-end pb-2">@lang('Total')</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fw-bold text-gray-600">
                                               
                                                <td>{{__($type)}} @lang('Commission')</td>
                                                <td class=" text-end">{{strftime('%d %B %Y',strtotime($commission->first()->created_at))}}</td>
                                                <td class=" text-end">{{strftime('%d %B %Y',strtotime($commission->last()->created_at))}}</td>
                                                <td class=" text-end">{{currencyFormat($total_amount)}}</td>
                                                <!--begin::Subtotal-->

                                                  <!--begin::Subtotal-->
                                                  <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-end">@lang('Subtotal')</td>
                                                    <td class="text-end">{{currencyFormat($total_amount)}}</td>
                                                </tr>
                                                <!--end::Subtotal-->
                                                <!--begin::VAT-->
                                                @php 
                                                    $vat = $total_amount *  getOption('PARTNER_TAX') / 100;
                                                @endphp
                                                @if( $vat > 0)
                                                <tr>
                                                    <td colspan="3" class="text-end">@lang('Vat')</td>
                                                    <td class="text-end">+{{currencyFormat($vat)}}</td>
                                                </tr>
                                                @endif 
                                                <!--end::VAT-->
                                                
                                                <!--begin::Grand total-->
                                                <tr>
                                                    <td colspan="3" class="fs-3 text-dark fw-bolder text-end">@lang('Grand Total')</td>
                                                    <td class="text-dark fs-3 fw-boldest text-end">{{currencyFormat($total_amount +  $vat)}}</td>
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
                                <button type="button" class="btn btn-success my-1 me-12" onclick="window.print();">@lang('Print')</button>
                                <!-- end::Pint-->
                                <!-- begin::Download-->
                                <a href="{{ url('admin/admin-owes/unpaid-commission/')}}" class="btn btn-secondary my-1 ">@lang('Back')</a>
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
