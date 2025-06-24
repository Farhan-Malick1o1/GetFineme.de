@extends('user.layout')
@section('title', __('Rechnung drucken'))
@section('content')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #printArea,
            #printArea * {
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
    <div class="post">
        <!--begin::Container-->
        <div id="printArea" class="container-lg p-0">
            <div class="card">
                <!-- begin::Body-->
                <div class="card-body">
                    <!-- begin::Wrapper-->
                    <div class="mw-lg-950px mx-auto w-100">
                        <!-- begin::Header-->
                        <div class="d-flex justify-content-between kk-flex-column flex-sm-row mb-19">
                            <div class="text-start">
                                <h2 class="fw-bolder">@lang('Invoice No') #{{ $invoice->voucherNumber }}</h2>
                                <div class="">
                                    <p style="line-height: 1;"><strong>@lang('Booking Started At'):
                                        </strong>{{ $booking->booking_date . ' ' . $booking->booking_start_time }}</p>
                                    <p style="line-height: 1;"><strong>@lang('Payment Method'):
                                        </strong>{{ __($booking->payment_method) }}</p>
                                    <p style="line-height: 1;"><strong>@lang('Transaction ID'):
                                        </strong>{{ $booking->transaction->transaction_id }}</p>
                                </div>
                            </div>

                            <!--end::Logo-->
                            <div class="text-end">
                                <!--begin::Logo-->
                                <a href="{{ url('/') }}" class="d-block mw-150px" style="float: right;">
                                    <img alt="Logo" src="{{ asset(getOption('logo')) }}" class="w-100">
                                </a><br><br>
                                <!--end::Logo-->
                                <!--begin::Text-->
                                {{-- <div class="fw-bold fs-4 text-muted mt-7">
                                    <div>{{ getOption('contact_address') }}</div>
                                    <div>{{ getOption('contact_email') }}</div>
                                </div> --}}
                                <!--end::Text-->
                            </div>



                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="pb-1">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column gap-7 gap-md-10">
                                <!--begin::Message-->
                                <div class="fw-bolder fs-2">
                                    {{-- @lang('Invoice')
                                    <br> --}}
                                    <span class="text-muted fs-5">{{ $invoice->introduction }}</span>
                                </div>
                                <!--begin::Message-->
                                <!--begin::Separator-->
                                {{-- <div class="separator"></div> --}}
                                <!--begin::Separator-->
                                <!--begin::Billing & shipping-->
                                {{-- <div class="d-flex flex-sm-row gap-7 gap-md-10 fw-bolder">
                                    <div class="flex-root d-flex flex-column">
                                        <span class="text-muted">@lang('Customer Information')</span>
                                        <span class="fw-normal">
                                            <span class="fs-5 fw-bolder">{{ $booking->customer->name }}</span>
                                            <br>{{ $booking->customer->email }}
                                            <br>{{ isset($booking->customer->address->name) ? $booking->customer->address->name : '' }}
                                        </span>
                                    </div>
                                    <div class="flex-root d-flex flex-column">
                                        <span class="text-muted">@lang('Salon Information')</span>

                                        <span class="fw-normal">
                                            <span
                                                class="fs-5 fw-bolder">{{ $booking->partner->partner_info->shop_name }}</span>

                                            <br>{{ $booking->partner->email }}
                                            <br>{{ $booking->partner->mobile }}
                                            <br>{{ $booking->partner->partner_info->address }}</span>
                                    </div>
                                </div> --}}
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
                                                @php
                                                    $bookingItems = App\Models\BookingItem::select('*', DB::raw('count(*) as total_quantity'))
                                                        ->where('booking_id', $booking->id)
                                                        ->groupBy('product_id')
                                                        ->get();
                                                @endphp
                                                @foreach ($bookingItems as $item)
                                                    <tr>
                                                        <!--begin::Product-->
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class=">
                                                             <!--begin::Title-->
                                                             <a href="#"
                                                                    class="text-gray-800 text-hover-primary fs-5 fw-bolder">
                                                                    {{ $item->product->name }}</a>
                                                                    <!--end::Title-->
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <!--end::Product-->

                                                        <td class="text-end">
                                                            <span
                                                                class="badge badge-light-info">{{ durationFormat($item->product->duration_minutes * $item->total_quantity, $item->product->duration_hours * $item->total_quantity) }}</span>
                                                        </td>
                                                        <td class="text-end">{{ $item->total_quantity }}</td>
                                                        <td class="text-end">
                                                            {{ currencyFormat($item->amount * $item->total_quantity) }}
                                                        </td>
                                                    </tr>
                                                    <!--end::Products-->
                                                @endforeach

                                                @php
                                                    $partner_receveid_percentage = 100 - $booking->commission_percentage;
                                                    $partner_received_amount = ($booking->total_amount * $partner_receveid_percentage) / 100;
                                                @endphp


                                                <!--begin::Subtotal-->
                                                <tr>
                                                    <td></td>
                                                    <td class="text-end">
                                                        {{-- <span
                                                            class="badge badge-light-info">{{ totalDurationFormat($booking->booking_duration) }}</span> --}}
                                                    </td>
                                                    <td class="text-end">@lang('Subtotal')</td>
                                                    <td class="text-end">{{ currencyFormat($booking->original_amount) }}
                                                    </td>
                                                </tr>
                                                <!--end::Subtotal-->

                                                <!--begin::discount-->
                                                @if ($booking->discount > 0)
                                                    <tr>
                                                        <td colspan="3" class="text-end">@lang('Discount')</td>
                                                        <td class="text-end">-{{ currencyFormat($booking->discount) }}</td>
                                                    </tr>
                                                @endif
                                                <!--end::discount-->
                                                <!--begin::Commission-->
                                                <tr>
                                                    <td></td>
                                                    <td class="text-end">@lang('Commission')</td>
                                                    <td class="text-end"><span class="badge badge-light-info">

                                                            {{ $booking->commission_percentage }}%
                                                        </span></td>
                                                    <td class="text-end">
                                                        {{ currencyFormat($booking->total_amount - $partner_received_amount) }}
                                                    </td>
                                                </tr>
                                                <!--end::Commission-->

                                                <!--begin::VAT-->
                                                @php
                                                    $commission_vat = (($booking->total_amount - $partner_received_amount) * getOption('PARTNER_TAX')) / 100;
                                                @endphp
                                                @if (getOption('PARTNER_TAX') > 0)
                                                    <tr>
                                                        <td colspan="3" class="text-end">Umsatzsteuer
                                                            {{ getOption('PARTNER_TAX') }} %</td>
                                                        <td class="text-end">+{{ currencyFormat($commission_vat) }}</td>
                                                    </tr>
                                                @endif
                                                <!--end::VAT-->

                                                <!--begin::Grand total-->
                                                <tr>
                                                    <td colspan="3" class="fs-3 text-dark fw-bolder text-end">
                                                        @lang('Grand Total')</td>
                                                    <td class="text-dark fs-3 fw-boldest text-end">
                                                        {{ currencyFormat($booking->total_amount - $partner_received_amount + $commission_vat) }}
                                                    </td>
                                                </tr>
                                                <!--end::Grand total-->
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--end::Table-->
                                </div>
                                <!--end:Order summary-->
                                <div>
                                    <p>{{ $invoice->paymentConditions->paymentTermLabel }}</p>
                                    <p>{{ $invoice->remark }}</p>
                                </div>
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Body-->

                    </div>
                    <!-- end::Wrapper-->
                </div>
                <!-- end::Body-->
                <!-- begin::Footer-->
                <div class=" text-white p-10 text-center" style="background: #ca9e3f">
                    {{-- <p>
                        @lang('Fineme. ' . getOption('contact_address'))<br>
                        @lang('Tax number:') {{ getOption('TAX_NUMBER') }}
                        @lang('VAT ID:') {{ getOption('VAT_ID') }}
                        @lang('Managing Director:') {{ getOption('MANAGING_DIRECTOR') }}<br />
                        @lang('IBAN:') {{ getOption('IBAN') }}
                        @lang('BIC:') {{ getOption('BIC') }}
                    </p> --}}
                    <div role="voucherFooter" class="grld-templating-footer grld-footer-layout5" ng-style="ui.style.footer"
                        grld-ui-scroll-target="footer" grld-ui-scroll-target-offset="100"
                        style="font-size: 15.6667px; font-weight: normal; bottom: 28px; padding-left: 142px; padding-right: 113px;">
                        <div class="row" ng-if="settings.footer.settings.useFooter">
                            <div ng-repeat="element in settings.footer.elements | filter:{visible:true}" class="col-xs-12">
                                <div ng-if="element.id == 'companyContactData'" class="footer-element">
                                    <span class="footer-subelement" ng-bind="content.companyName">FineMe UG</span>
                                    <span class="footer-subelement" ng-bind="content.companyStreet">Rodigallee 175 B</span>
                                    <span class="footer-subelement" ng-bind="content.companyZipCity">22043 Hamburg</span>

                                </div>
                            </div>
                            <div ng-repeat="element in settings.footer.elements | filter:{visible:true}" class="col-xs-12">
                                <div ng-if="element.id == 'additionalCompanyInfo'" class="footer-element">

                                    <span class="footer-subelement"
                                        ng-if="element.taxNumberVisible &amp;&amp; content.taxNo">Steuernummer: <span
                                            ng-bind="content.taxNo">44/721/00586</span></span>
                                </div>
                            </div>
                            <div ng-repeat="element in settings.footer.elements | filter:{visible:true}" class="col-xs-12">
                                <div ng-if="element.id == 'bankAccounts'" class="footer-element">
                                    <div ng-repeat="bankAccount in ui.bankAccountsInfo">
                                        <span ng-if="bankAccount.accountHolder" ng-bind="bankAccount.accountHolder"
                                            class="footer-subelement">FineMe UG (haftungsbeschränkt)</span>
                                        <span ng-if="bankAccount.bankName" ng-bind="bankAccount.bankName"
                                            class="footer-subelement">solarisBank AG</span>
                                        <span ng-if="bankAccount.iban" class="footer-subelement">IBAN: DE72 1101 0101 5871
                                            5543 09</span>
                                        <span ng-if="bankAccount.bic" class="footer-subelement">BIC: SOBKDEB2XXX</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end::Footer-->
            </div>

        </div>
        <!--end::Container-->


    </div>
    <!--end::Post-->

@endsection

@push('script')
    <script>
        $(document).ready(function() {
            window.print();
        })
    </script>
@endpush
