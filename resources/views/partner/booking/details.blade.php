@extends('user.layout')
@section('title', __('Booking Details'))
@section('content')

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Booking Details')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('partner/dashboard') }}"
                                class="text-muted text-hover-primary">@lang('Home')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-300 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Booking Details')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->
                <div class="d-flex align-items-center gap-2 gap-lg-3">
                    <!--begin::Primary button-->
                    <a href="{{ url('partner/bookings/all-bookings') }}"
                        class="btn btn-sm btn-primary">@lang('Back')</a>
                    <!--end::Primary button-->
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Container-->
        </div>

        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                @include('includes.alerts')
                @if ($booking->status == 'pending')
                    <div class="alert alert-warning alert-block">
                        <strong>{{ __('Booking is pending. Please accept/reject this booking.') }}</strong>
                    </div>
                @endif
                @if ($booking->type == 'Offline')
                    <div class="alert alert-warning alert-block">
                        <strong>{{ __('This appointment is booked from manual booking system.') }}</strong>
                    </div>
                @endif
                <!--begin::Layout-->
                <div class="d-flex flex-column flex-lg-row">
                    <!--begin::Content-->
                    <div class="flex-lg-row-fluid me-lg-15 order-2 order-lg-1 mb-10 mb-lg-0">
                        <!--begin::Card-->
                        <div class="card card-flush pt-3 mb-5 mb-xl-10">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <h2 class="fw-bolder">@lang('Booking Details') {{ formatID($booking->id) }}</h2>
                                </div>
                                <!--begin::Card title-->
                                <!--begin::Card toolbar-->
                                <div class="card-toolbar">
                                    <span
                                        class="badge badge-{{ getStatusClass($booking->status) }} p-4 rounded-1 text-capitalize">{{ __($booking->status) }}</span>
                                </div>
                                <!--end::Card toolbar-->
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-3">
                                @if ($booking->status == 'completed')
                                    @if ($booking->review()->where('type', 'partner')->exists())
                                        {{-- ################## customer feedback  ################ --}}
                                        <div class="mb-5">
                                            <!--begin::Text-->
                                            @if ($booking->review()->where('type', 'customer')->exists())
                                                <div
                                                    class="bg-light-primary border border-dashed border-primary flex-shrink-0 mb-2 notice p-6 rounded">
                                                    <h6>@lang('Customer Review'):</h6>
                                                    <div class="">
                                                        {!! rating_star_icons($booking->review()->where('type', 'customer')->first()->star) !!} <span> (
                                                            {{ floor($booking->review()->where('type', 'customer')->first()->star) }}
                                                            star)</span>
                                                    </div>
                                                    <q
                                                        class="text-muted fw-bold lh-lg mb-2">{{ $booking->review()->where('type', 'customer')->first()->feedback }}</q>
                                                </div>
                                                <!--end::Text-->
                                            @endif
                                            <!--begin::Text-->
                                            <div
                                                class="bg-light-primary border border-dashed border-primary flex-shrink-0 mb-2 notice p-6 rounded">
                                                <h6>@lang('Your Review'):</h6>
                                                <div class="">
                                                    {!! rating_star_icons($booking->review()->where('type', 'partner')->first()->star) !!} <span> (
                                                        {{ floor($booking->review()->where('type', 'partner')->first()->star) }}
                                                        @lang('star'))</span>
                                                </div>
                                                <q
                                                    class="text-muted fw-bold lh-lg mb-2">{{ $booking->review()->where('type', 'partner')->first()->feedback }}</q>
                                            </div>
                                            <!--end::Text-->
                                        </div>
                                    @else
                                        {{-- ######privide feedback ######  --}}
                                        <div
                                            class="align-items-center text-center border-dashed card-rounded p-5 p-lg-10 mb-14">
                                            <form action="{{ url('partner/send-feedback') }}" method="POST">
                                                @csrf
                                                <h6>@lang('What do you think of this service')?</h6>
                                                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                                <input type="hidden" name="type" value="partner">
                                                <input type="hidden" name="star" id="starvalue" value="5">
                                                <div class="emojis">
                                                    <span class="eachEmoji" data-value="1">😥</span>
                                                    <span class="eachEmoji" data-value="2">😔</span>
                                                    <span class="eachEmoji" data-value="3">😐</span>
                                                    <span class="eachEmoji" data-value="4">😀</span>
                                                    <span class="eachEmoji active" data-value="5">😇</span>
                                                </div>

                                                <h6>@lang('Share your experience'):</h6>
                                                <textarea name="feedback" class="form-control" cols="30" rows="5" placeholder="@lang('Write feedback')" required></textarea>
                                                <button class="btn btn-success mt-5 w-100"
                                                    type="submit">@lang('Publish Feedback')</button>
                                            </form>


                                        </div>

                                    @endif
                                @else
                                    {{-- ################## timer  ################ --}}
                                    <div class="w-100">
                                        <!--begin::Counter-->
                                        <h6 class="text-center mb-3">@lang('Appointment Time Left')</h6>
                                        <div class="d-flex text-center mb-10 mb-lg-15 justify-content-center mt-5">
                                            <div class="w-65px rounded-3 bg-body shadow-sm py-4 px-5 mx-3">
                                                <div class="fs-2 fw-bolder text-gray-800" id="kt_coming_soon_counter_days">
                                                </div>
                                                <div class="fs-7 fw-bold text-muted">@lang('days')</div>
                                            </div>
                                            <div class="w-65px rounded-3 bg-body shadow-sm py-4 px-5 mx-3">
                                                <div class="fs-2 fw-bolder text-gray-800" id="kt_coming_soon_counter_hours">
                                                </div>
                                                <div class="fs-7 text-muted">@lang('hrs')</div>
                                            </div>
                                            <div class="w-65px rounded-3 bg-body shadow-sm py-4 px-5 mx-3">
                                                <div class="fs-2 fw-bolder text-gray-800"
                                                    id="kt_coming_soon_counter_minutes"></div>
                                                <div class="fs-7 text-muted">@lang('min')</div>
                                            </div>
                                            <div class="w-65px rounded-3 bg-body shadow-sm py-4 px-5 mx-3">
                                                <div class="fs-2 fw-bolder text-gray-800"
                                                    id="kt_coming_soon_counter_seconds"></div>
                                                <div class="fs-7 text-muted">@lang('sec')</div>
                                            </div>

                                        </div>

                                        <!--end::Counter-->
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between">
                                    <p><strong>@lang('Booking Start Date'): </strong>{{ $booking->booking_date }}</p>
                                    <p><strong>@lang('Booking Start Time'): </strong>{{ $booking->booking_start_time }}</p>
                                </div>

                                <!--begin::Section-->
                                <div class="mb-0">
                                    <!--begin::Product table-->
                                    <div class="table-responsive">
                                        <!--begin::Table-->
                                        <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0">
                                            <!--begin::Table head-->
                                            <thead>
                                                <!--begin::Table row-->
                                                <tr
                                                    class="border-bottom border-gray-200 text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                                    <th class="min-w-150px">@lang('Product')</th>
                                                    {{--                                                    <th class="min-w-100px">@lang('Service Type')</th> --}}
                                                    <th class="min-w-125px text-end">@lang('Duration')</th>
                                                    <th class="min-w-125px text-end">@lang('Qty')</th>
                                                    <th class="min-w-125px text-end">@lang('Price')</th>
                                                </tr>
                                                <!--end::Table row-->
                                            </thead>
                                            <!--end::Table head-->
                                            <!--begin::Table body-->
                                            <tbody class="fw-bold text-gray-600">
                                                @php
                                                    $bookingItems = App\Models\BookingItem::select(
                                                        '*',
                                                        DB::raw('count(*) as total_quantity'),
                                                    )
                                                        ->where('booking_id', $booking->id)
                                                        ->groupBy('product_id')
                                                        ->get();
                                                @endphp
                                                @foreach ($bookingItems as $item)
                                                    <tr>
                                                        <!--begin::Product-->

                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="">
                                                                    <!--begin::Title-->
                                                                    <a href="#"
                                                                        class="text-gray-800 text-hover-primary fs-5 fw-bolder">{{ $item->product->name ?? '' }}</a>

                                                                    @if (isset($item->product->service_type) && $item->product->service_type == 'on-demand')
                                                                        ({{ __('Price On-Demand') }})
                                                                    @endif
                                                                    <!--end::Title-->
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <!--end::Product-->
                                                        @php
                                                            $duration_minutes = 0;
                                                            $duration_hours = 0;
                                                            if (
                                                                isset($item->product->duration_minutes) &&
                                                                $item->product->duration_minutes != null
                                                            ) {
                                                                $duration_minutes = $item->product->duration_minutes;
                                                            }
                                                            if (
                                                                isset($item->product->duration_hours) &&
                                                                $item->product->duration_hours != null
                                                            ) {
                                                                $duration_hours = $item->product->duration_hours;
                                                            }

                                                        @endphp
                                                        <td class="text-end">
                                                            <span
                                                                class="badge badge-light-info">{{ durationFormat($duration_minutes * $item->total_quantity, $duration_hours * $item->total_quantity) }}</span>
                                                        </td>
                                                        <td class="text-end">{{ $item->total_quantity }}</td>
                                                        <td class="text-end">
                                                            {{ currencyFormat($item->amount * $item->total_quantity) }}
                                                        </td>
                                                    </tr>
                                                    <!--end::Products-->
                                                @endforeach
                                                <!--begin::Subtotal-->
                                                <tr>
                                                    <td></td>
                                                    <td class="text-end"><span
                                                            class="badge badge-light-info">{{ totalDurationFormat($booking->booking_duration) }}</span>
                                                    </td>
                                                    <td class="text-end">@lang('Subtotal')</td>
                                                    <td class="text-end">
                                                        {{ currencyFormat($booking->total_amount + $booking->discount) }}
                                                    </td>
                                                </tr>
                                                <!--end::Subtotal-->
                                                @if ($booking->vat)
                                                    > 0)
                                                    <!--begin::VAT-->
                                                    <tr>
                                                        <td colspan="3" class="text-end">@lang('Vat')</td>
                                                        <td class="text-end">+{{ currencyFormat($booking->vat) }}</td>
                                                    </tr>
                                                    <!--end::VAT-->
                                                @endif
                                                <!--begin::discount-->
                                                <tr>
                                                    <td colspan="3" class="text-end">@lang('Discount')</td>
                                                    <td class="text-end">-{{ currencyFormat($booking->discount) }}</td>
                                                </tr>
                                                <!--end::discount-->
                                                <!--begin::discount-->
                                                @php
                                                    $extra_km_rate =
                                                        $booking->partner_distance_km *
                                                        $booking->partner->partner_info->extra_amount_per_km;
                                                @endphp
                                                @if (Auth::user()->partner_info->is_self_service_provider == 1)
                                                    <tr>
                                                        <td colspan="3" class="text-end">@lang('Extra Kilometer')</td>
                                                        <td class="text-end"> {{ currencyFormat($extra_km_rate) ?? 0 }}</td>
                                                    </tr>
                                                @endif
                                                <!--end::discount-->
                                                <!--begin::Grand total-->
                                                <tr>
                                                    <td colspan="3" class="fs-3 text-dark fw-bolder text-end">
                                                        @lang('Grand Total')</td>
                                                    <td class="text-dark fs-3 fw-boldest text-end">
                                                        {{ currencyFormat($booking->total_amount + $extra_km_rate) }}</td>
                                                </tr>
                                                <!--end::Grand total-->
                                            </tbody>
                                            <!--end::Table body-->
                                        </table>
                                        <!--end::Table-->
                                        @if (Auth::user()->partner_info->is_self_service_provider == 1)
                                            <button class="btn btn-sm btn-primary my-3 ms-auto float-end"
                                                onclick="get_extra_km({{ $booking->id }})">@lang('Add Extra KM')</button>
                                        @endif
                                    </div>
                                    <!--end::Product table-->
                                </div>
                                <!--end::Section-->
                                <!--begin::Section-->
                                <div class="mt-10">
                                    <!--begin::Title-->
                                    <h5 class="mb-4">@lang('Customer Details'):
                                    </h5>
                                    <div class="separator separator-dashed"></div>
                                    <!--end::Title-->
                                    <!--begin::Details-->
                                    <div class="d-flex flex-wrap py-5">

                                        <!--begin::Row-->
                                        <div class="flex-equal me-5">
                                            <!--begin::Details-->
                                            <table class="table fs-6 fw-bold gs-0 gy-2 gx-2 m-0">
                                                <!--begin::Row-->
                                                <tbody>

                                                    @if ($booking->status != 'pending' && $booking->status != 'rejected' && $booking->status != 'cancel')
                                                        @if ($booking->type == 'Offline')
                                                            <!--begin::Row-->
                                                            <tr>
                                                                <td class="text-gray-400">@lang('Customer Name'):</td>
                                                                <td class="text-gray-800">{{ $booking->customer_name }}
                                                                </td>
                                                            </tr>
                                                            <!--begin::Row-->
                                                            <tr>
                                                                <td class="text-gray-400">
                                                                    @lang('Customer Email'):</td>
                                                                <td class="text-gray-800">
                                                                    <a href="mailto:{{ $booking->customer_email }}"
                                                                        class="text-gray-800 text-hover-primary">{{ $booking->customer_email }}</a>
                                                                </td>
                                                            </tr>
                                                            <!--end::Row-->
                                                        @else
                                                            <tr>
                                                                <td class="text-gray-400">
                                                                    @lang('Customer Email'):</td>
                                                                <td class="text-gray-800">
                                                                    <a href="mailto:{{ $booking->customer->email }}"
                                                                        class="text-gray-800 text-hover-primary">{{ $booking->customer->email }}</a>
                                                                </td>
                                                            </tr>
                                                            <!--end::Row-->

                                                            <!--begin::Row-->
                                                            <tr>
                                                                <td class="text-gray-400">@lang('Customer Name'):</td>
                                                                <td class="text-gray-800">{{ $booking->customer->name }}
                                                                </td>
                                                            </tr>
                                                            <!--begin::Row-->
                                                            @if (isset($booking->customer->address->name))
                                                                <tr>
                                                                    <td class="text-gray-400">@lang('Address'):</td>
                                                                    <td class="text-gray-800">
                                                                        {{ isset($booking->customer->address->name) ? $booking->customer->address->name : '' }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            <!--begin::Row-->
                                                            <tr>
                                                                <td class="text-gray-400">@lang('Contact By Phone')</td>
                                                                <td class="text-gray-800"> <a
                                                                        href="tel:{{ $booking->customer->phone }}">@lang('Call Now')</a>
                                                                </td>
                                                            </tr>
                                                            <!--begin::Row-->
                                                            <tr>
                                                                <td class="text-gray-400">@lang('Contact By Email')</td>
                                                                <td class="text-gray-800"> <a
                                                                        href="mailto:{{ $booking->customer->email }}">@lang('Send Email')</a>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @else
                                                        <tr>
                                                            <td class="text-gray-400" colspan="2">@lang("You can't see customer information now!")
                                                            </td>
                                                        </tr>
                                                    @endif

                                                </tbody>
                                            </table>
                                            <!--end::Details-->
                                        </div>
                                        <!--end::Row-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Section-->

                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                        <!--begin::Card-->
                        <div class="card card-flush pt-3 mb-5 mb-xl-10">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <h2>@lang('Partner Details')</h2>
                                </div>
                                <!--end::Card title-->
                                <!--begin::Card toolbar-->
                                <div class="card-toolbar">
                                    <a href="{{ url('/salon/' . Auth::user()->partner_info->slug) }}"
                                        class="btn btn-light-primary">@lang('View Profile')</a>
                                </div>
                                <!--end::Card toolbar-->
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body pt-0">
                                <!--begin::Table wrapper-->
                                <div class="table-responsive">
                                    <!--begin::Table-->
                                    <table class="table fs-6 fw-bold gs-0 gy-2 gx-2 m-0">
                                        <!--begin::Table body-->
                                        <tbody>
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-400">@lang('Shop Name'):</td>
                                                <td class="text-gray-800">{{ $booking->partner->partner_info->shop_name }}
                                                </td>
                                            </tr>
                                            <!--begin::Row-->
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-400">@lang('Email'):</td>
                                                <td class="text-gray-800">{{ $booking->partner->email }}</td>
                                            </tr>
                                            <!--begin::Row-->
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-400">@lang('Mobile'):</td>
                                                <td class="text-gray-800">{{ $booking->partner->mobile }}</td>
                                            </tr>
                                            <!--begin::Row-->
                                            <!--begin::Row-->
                                            <tr>
                                                <td class="text-gray-400">@lang('Address'):</td>
                                                <td class="text-gray-800">{{ $booking->partner->partner_info->address }}
                                                </td>
                                            </tr>
                                            <!--begin::Row-->
                                        </tbody>
                                        <!--end::Table body-->
                                    </table>
                                    <!--end::Table-->
                                </div>
                                <!--end::Table wrapper-->
                                <div class="py-3">
                                    <h5>@lang('Google Map'):</h5>
                                </div>
                                <div id="googleMap" data-latitude="{{ $booking->partner->partner_info->latitude }}"
                                    data-longitude="{{ $booking->partner->partner_info->longitude }}"
                                    style="height: 300px;"> </div>
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                        @if ($booking->partner->partner_info->category_id == 5)
                            <div class="card card-flush pt-3 mb-5 mb-xl-10">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>@lang('Additional information')</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    @if (isset($booking->insurance))
                                        <p><strong>@lang('Insurance'): </strong> <span
                                                class="text-capitalize">@lang(ucfirst($booking->insurance) . ' insured')</span></p>
                                    @endif
                                    @if (isset($booking->reason_for_visit))
                                        <p><strong>@lang('Reason for visit'): </strong> <span class="text-capitalize">
                                                {{ $booking->reason_for_visit }}</span></p>
                                    @endif
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Card-->
                        @endif

                        @if (strlen($booking->note) > 0)
                            <!--begin::Card-->
                            <div class="card card-flush pt-3 mb-5 mb-xl-10">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Card title-->
                                    <div class="card-title">
                                        <h2>@lang('Note')</h2>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0">
                                    <!--begin::Table wrapper-->
                                    <div class="">
                                        <p>{{ $booking->note }}</p>
                                    </div>
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Card-->
                        @endif
                    </div>
                    <!--end::Content-->
                    <!--begin::Sidebar-->
                    <div class="flex-column flex-lg-row-auto w-lg-250px w-xl-300px mb-10 order-1 order-lg-2">
                        <!--begin::Card-->
                        <div class="card card-flush mb-0">
                            <!--begin::Card header-->
                            <div class="card-header">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <h2>@lang('Summary')</h2>
                                </div>
                                <!--end::Card title-->
                                <!--begin::Card toolbar-->
                                <div class="card-toolbar">
                                    <!--begin::More options-->
                                    <a href="#" class="btn btn-sm btn-light btn-icon" data-kt-menu-trigger="click"
                                        data-kt-menu-placement="bottom-end">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen052.svg-->
                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <rect x="10" y="10" width="4" height="4" rx="2"
                                                    fill="black"></rect>
                                                <rect x="17" y="10" width="4" height="4" rx="2"
                                                    fill="black"></rect>
                                                <rect x="3" y="10" width="4" height="4" rx="2"
                                                    fill="black"></rect>
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                    </a>
                                    <!--begin::Menu-->
                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-6 w-200px py-4"
                                        data-kt-menu="true">
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="{{ url('/salon/' . Auth::user()->partner_info->slug) }}"
                                                class="menu-link px-3">@lang('View Shop')</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu-->
                                    <!--end::More options-->
                                </div>
                                <!--end::Card toolbar-->
                            </div>
                            <!--end::Card header-->
                            <div class="separator separator-dashed mb-7"></div>
                            <!--begin::Card body-->
                            <div class="card-body pt-0 fs-6">
                                @if ($booking->type == 'Online')
                                    <div class="mb-7">
                                        <h5 class="mb-7">@lang('Customer Details')</h5>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-60px symbol-circle me-3">
                                                @if ($booking->customer)
                                                    <img alt="Pic" src="{{ asset($booking->customer->avatar) }}"
                                                        onerror="this.onerror=null;this.src='{{ asset(getOption('default_avatar')) }}';">
                                                @else
                                                    <img alt="Pic" src="{{ asset(getOption('default_avatar')) }}">
                                                @endif
                                            </div>
                                            <div class="d-flex flex-column" style="word-break:break-all;">
                                                @if ($booking->customer)
                                                    <a href="{{ url('profile/' . $booking->customer->username) }}"
                                                        target="_blank"
                                                        class="fs-4 fw-bolder text-gray-900 text-hover-primary me-2">{{ $booking->customer->name }}
                                                    </a>
                                                    <a href="mailto:{{ $booking->customer->email }}"
                                                        class="fw-bold text-gray-600 text-hover-primary">{{ $booking->customer->email }}</a>
                                                    @if ($booking->status == 'accepted')
                                                        <a href="tel:{{ $booking->customer->mobile }}"
                                                            class="fw-bold text-gray-600 text-hover-primary">{{ $booking->customer->mobile }}</a>
                                                    @endif
                                                    <div class="card-toolbar">
                                                        <a href="https://maps.google.com/?q={{ $booking->customer->address->latitude }},{{ $booking->customer->address->longitude }}"
                                                            target="_blank">
                                                            <span
                                                                class="badge badge-success p-4 rounded-1 text-capitalize">View
                                                                on Map</span>
                                                        </a>
                                                    </div>
                                                @else
                                                    <p>@lang('Customer details not available')</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator separator-dashed mb-7"></div>
                                @endif

                                <!--begin::Section-->
                                <div class="mb-10">
                                    <!--begin::Title-->
                                    <h5 class="mb-4">@lang('Payment Details')</h5>
                                    <!--end::Title-->
                                    <!--begin::Details-->
                                    <table class="table fs-6 fw-bold gs-0 gy-2 gx-2">
                                        <!--begin::Row-->
                                        <tbody>
                                            <tr class="">
                                                <td class="text-gray-400">@lang('Total Amount'):</td>
                                                <td class="text-gray-800">{{ currencyFormat($booking->total_amount) }}
                                                    <span
                                                        class="badge text-capitalize badge-light-{{ getStatusClass($booking->transaction->status) }}">{{ $booking->transaction->status == 'succeeded' ? __('Paid') : ($booking->transaction->status == 'refunded' ? __('Refunded') : __('Unpaid')) }}</span>
                                                </td>
                                            </tr>
                                            <!--end::Row-->
                                            <!--begin::Row-->
                                            <tr class="">
                                                <td class="text-gray-400">@lang('Payment Status'):</td>
                                                <td class="text-gray-800">
                                                    <span
                                                        class="badge badge-light-{{ getStatusClass($booking->transaction->status) }}">{{ __($booking->transaction->status) }}</span>
                                                </td>
                                            </tr>
                                            <!--end::Row-->
                                            <!--begin::Row-->
                                            <tr class="">
                                                <td class="text-gray-400">@lang('Payment Method'):</td>
                                                <td class="text-gray-800 text-capitalize">
                                                    {{ __($booking->transaction->payment_method) }}</td>
                                            </tr>
                                            <!--end::Row-->
                                            <!--begin::Row-->
                                            <tr class="">
                                                <td class="text-gray-400">@lang('Created At'):</td>
                                                <td class="text-gray-800">
                                                    {{ strftime('%d %B %Y %H:%M', strtotime($booking->created_at)) }}</td>
                                            </tr>
                                            <!--end::Row-->
                                        </tbody>
                                    </table>
                                    <!--end::Details-->
                                </div>
                                <!--end::Section-->
                                <div class="separator separator-dashed mb-7"></div>
                                <!--begin::Section-->
                                <div class="mb-7">
                                    <h5 class="mb-7">@lang('Employee Details')</h5>
                                    @if ($booking->employee)
                                        <!--begin::Details-->
                                        <div class="d-flex align-items-center">
                                            <!--begin::Avatar-->
                                            <div class="symbol symbol-60px symbol-circle me-3">
                                                <img alt="Pic" src="{{ asset($booking->employee->avatar) }}"
                                                    onerror="this.onerror=null;this.src='{{ asset(getOption('default_avatar')) }}';">
                                            </div>
                                            <!--end::Avatar-->
                                            <!--begin::Info-->
                                            <div class="d-flex flex-column">
                                                <!--begin::Name-->
                                                <a href="#"
                                                    class="fs-4 fw-bolder text-gray-900 text-hover-primary me-2">{{ $booking->employee->name }}
                                                </a>
                                                <!--end::Name-->
                                                <!--begin::Email-->
                                                <a href="mailto:{{ $booking->employee->email }}"
                                                    class="fw-bold text-gray-600 text-hover-primary">{{ $booking->employee->email }}</a>
                                                <a href="tel:{{ $booking->employee->mobile }}"
                                                    class="fw-bold text-gray-600 text-hover-primary">{{ $booking->employee->mobile }}</a>
                                                <!--end::Email-->
                                            </div>
                                            <!--end::Info-->
                                        </div>
                                    @else
                                        <div>
                                            @lang('No Employee Assigned')
                                        </div>
                                    @endif
                                    <!--end::Details-->
                                </div>
                                <!--end::Section-->

                                <!--begin::Actions-->
                                @php
                                    $booking_start_date_time = date(
                                        'Y-m-d H:i',
                                        strtotime($booking->booking_date . $booking->booking_start_time),
                                    );
                                    $current_time = date('Y-m-d H:i', strtotime('+3 hours'));
                                @endphp

                                <div class="mb-0">
                                   @if ($booking->customer)
                                   @if ($booking->status == 'pending')
                                   <button class="btn btn-info mb-2 w-100" id="kk_update_status"
                                       data-booking_id="{{ $booking->id }}"data-status="accepted">@lang('Accept Booking')</button>
                                   @if ($booking->payment_method == 'cash')
                                       <button class="btn btn-danger mb-2 w-100" id="kk_update_status"
                                           data-booking_id="{{ $booking->id }}"data-status="cancel">@lang('Reject Booking')</button>
                                   @endif
                               @elseif($booking->status == 'accepted' && strtotime($current_time) >= strtotime($booking_start_date_time))
                                   <button class="btn btn-success mb-2 w-100" id="kk_update_status"
                                       data-booking_id="{{ $booking->id }}"data-status="completed">@lang('Mark as completed')</button>
                               @else
                                   <button
                                       class="btn btn-{{ getStatusClass($booking->status) }} mb-2 w-100 text-capitalize"
                                       disabled>{{ __($booking->status) }}</button>
                               @endif
                               {{-- Google Calendar --}}
                               @if ($booking->status == 'accepted')
                                   @if ($user_calendar_data)
                                       <a href="{{ url('partner/google-calendar-booking?booking_id=' . $booking->id) }}"
                                           class="btn btn-success mb-2 w-100 text-capitalize">Already Google
                                           Calendar</a>
                                   @else
                                       <a href="{{ url('partner/google-calendar-booking?booking_id=' . $booking->id) }}"
                                           class="btn btn-success mb-2 w-100 text-capitalize">Google Calendar</a>
                                   @endif
                               @endif
                               {{-- End Google Calendar --}}
                               @if ($booking->status == 'pending' || $booking->status == 'accepted' || $booking->status == 'processing')
                                   <button class="btn btn-warning mb-2 w-100"
                                       id="kk_assign_employee">@lang('Assign Employee')</button>
                               @else
                                   <button class="btn btn-warning mb-2 w-100" disabled>@lang('Assigned')</button>
                               @endif
                               {{--                                    @if ($booking->status == 'completed') --}}
                               {{--                                     --}}{{-- <button class="btn btn-dark mb-2 w-100" id="pdf_file"  data-booking_id="{{ $booking->id }}">@lang('Rechnung drucken')</button> --}}
                               {{--                                        <a href="{{ url('partner/booking/invoice/' . $booking->id) }}" target="_blank" --}}
                               {{--                                            class="btn btn-dark mb-2 w-100" id="kk_print_invoice">@lang('Rechnung drucken')</a> --}}
                               {{--                                    @endif --}}

                               @if (
                                   $booking->status != 'pending' &&
                                       $booking->status != '' &&
                                       $booking->status != 'completed' &&
                                       $booking->status != 'cancel' &&
                                       $booking->status != 'refunded')
                                   <button class="btn btn-danger mb-2 w-100" id="kk_update_status"
                                       data-booking_id="{{ $booking->id }}"
                                       data-status="cancel">@lang('Cancel Booking')</button>
                               @endif
                               @if ($booking->status != 'completed' && $booking->status != 'cancel' && $booking->status != 'refunded')
                                   <button class="btn btn-primary mb-2 w-100" id="kk_reschedule_booking"
                                       data-booking_id="{{ $booking->id }}"data-status="reschedule">@lang('Reschedule Booking')</button>
                               @endif
                                   @endif

                                </div>
                                <!--end::Actions-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Sidebar-->
                </div>
                <!--end::Layout-->
            </div>
            <!--end::Container-->
        </div>
    </div>


    <!--begin::Modal - New Extra Km-->
    <div class="modal fade" id="kk_modal_new_extra_km" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-end">
                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="black" />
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
                    <form id="kk_modal_new_extra_km_form" class="form" enctype="multipart/form-data">
                        <div class="messages"></div>
                        {{-- csrf token  --}}
                        @csrf
                        <!--begin::Heading-->
                        <div class="mb-13 text-center">
                            <!--begin::Title-->
                            <h1 class="mb-3">@lang('Add Extra KM')</h1>
                            <!--end::Title-->
                            <!--begin::Description-->
                            <div class="text-muted fw-bold fs-5">@lang('Fill up the form and submit')
                            </div>
                            <!--end::Description-->
                        </div>
                        <!--end::Heading-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-8 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                <span class="required">@lang('Add Extra KM')</span>
                            </label>
                            <!--end::Label-->
                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                            <input type="text" class="form-control form-control-solid"
                                placeholder="@lang('Add Extra KM')" value="{{ $booking->partner_distance_km }}"
                                name="partner_distance_km" />
                            <div class="help-block with-errors partner_distance_km-error"></div>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Actions-->
                        <div class="text-center">
                            <button type="reset" id="kk_modal_new_sub_category_cancel" class="btn btn-light me-3"
                                data-bs-dismiss="modal">@lang('Cancel')</button>
                            <button type="submit" id="kk_modal_new_sub_category_submit" class="btn btn-primary">
                                <span class="indicator-label">@lang('Submit')</span>
                                <span class="indicator-progress">@lang('Please wait...')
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
    <!--end::Modal - New Extra Km-->

    {{-- //assign employee modal  --}}
    @include('partner.booking.includes.assign_employee')
    {{-- change status modal  --}}
    @include('partner.booking.includes.update_status')

@endsection

@push('script')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ getOption('GOOGLE_MAP_API_KEY') }}&callback=initMap&v=weekly"
        async></script>

    <script>
        // Extra Km work start
        function get_extra_km() {
            $("#kk_modal_new_extra_km").modal('show');
        }

        //new category save
        $('#kk_modal_new_extra_km_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_modal_new_sub_category_submit').attr('disabled', 'true')

            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('partner/extra-km-save') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success == false || data.success == "false") {
                        alert('poikk');
                        var arr = Object.keys(data.errors);
                        var arr_val = Object.values(data.errors);
                        for (var i = 0; i < arr.length; i++) {
                            $('.' + arr[i] + '-error').text(arr_val[i][0])
                        }
                    } else if (data.error || data.error == 'true') {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#kk_modal_new_extra_km_form').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_modal_new_extra_km_form')[0].reset();
                        $("#kk_modal_new_category").modal('hide');

                        Swal.fire({
                            text: data.message,
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, got it!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then((function() {
                            //refresh datatable
                            // $('#dataTable').DataTable().ajax.reload();
                            location.reload();
                        }))
                    }

                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_modal_new_service_submit').removeAttr('disabled')

                }
            });

        })
        // Extra Km work End



        $('.emojis .eachEmoji').on('click', function() {
            $('.eachEmoji').removeClass('active')
            $(this).addClass('active')
            let star = $(this).data('value')
            $('#starvalue').val(star)
        })
    </script>
    <script>
        let map;
        let location_icon = "{{ asset('frontend/images/location.png') }}";
        var longitude = $('#googleMap').data('longitude')
        var latitude = $('#googleMap').data('latitude')
        var myLatlng = {
            lat: parseFloat(latitude),
            lng: parseFloat(longitude)
        }


        function initMap() {
            map = new google.maps.Map(document.getElementById("googleMap"), {
                center: myLatlng,
                zoom: 18,
            });

            const icon = {
                url: location_icon,
                size: new google.maps.Size(100, 80),
                origin: new google.maps.Point(0, 0),
                anchor: new google.maps.Point(17, 34),
                scaledSize: new google.maps.Size("auto", 34),
            };


            var marker = new google.maps.Marker({
                position: myLatlng,
                map: map,
                icon: icon
            });
        }
    </script>
    <script>
        "use strict";
        var KKLeftTimeCounter = function() {
            var e, t;

            return {
                init: function() {
                    var s, u;
                    var appoinment_date = "{{ $appointment_date_time }}";
                    var appointment_status = "{{ $booking->status }}";
                    if (new Date(appoinment_date).getTime() > (new Date).getTime()) {
                        if (appointment_status != 'cancel') {
                            s = new Date(appoinment_date).getTime(),
                                u = function() {
                                    var e = (new Date).getTime(),
                                        t = s - e,
                                        o = Math.floor(t / 864e5),
                                        u = Math.floor(t % 864e5 / 36e5),
                                        l = Math.floor(t % 36e5 / 6e4),
                                        c = Math.floor(t % 6e4 / 1e3);
                                    $('#kt_coming_soon_counter_days').html(o)
                                    $('#kt_coming_soon_counter_hours').html(u)
                                    $('#kt_coming_soon_counter_minutes').html(l)
                                    $('#kt_coming_soon_counter_seconds').html(c)

                                },
                                setInterval(u, 1e3),
                                u()
                        } else {
                            $('#kt_coming_soon_counter_days').html(0)
                            $('#kt_coming_soon_counter_hours').html(0)
                            $('#kt_coming_soon_counter_minutes').html(0)
                            $('#kt_coming_soon_counter_seconds').html(0)
                        }
                    } else {
                        $('#kt_coming_soon_counter_days').html(0)
                        $('#kt_coming_soon_counter_hours').html(0)
                        $('#kt_coming_soon_counter_minutes').html(0)
                        $('#kt_coming_soon_counter_seconds').html(0)
                    }

                }
            }
        }();
        KTUtil.onDOMContentLoaded((function() {
            KKLeftTimeCounter.init()
        }));
    </script>
    <script>
        $('body').on('click', '#pdf_file', function() {
            // var status = $(this).data('status')
            var booking_id = $(this).data('booking_id')
            console.log(booking_id);

            // confirmation

            var formData = new FormData();

            formData.append('_token', "{{ csrf_token() }}");
            formData.append('booking_id', booking_id);

            $.ajax({
                type: "POST",
                url: "{{ url(auth()->user()->role_name . '/booking/invoice') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success) {
                        // Create a blob URL for the PDF data
                        // Create a blob URL for the PDF data
                        var blob = new Blob([data], {
                            type: 'application/pdf'
                        });
                        var pdfUrl = window.URL.createObjectURL(blob);

                        // Open the PDF in a new tab
                        var newTab = window.open(pdfUrl, '_blank');

                        // Trigger a download if the new tab fails to open
                        if (!newTab || newTab.closed || typeof newTab.closed === 'undefined') {
                            // Create an anchor element to trigger the download
                            var a = document.createElement('a');
                            a.style.display = 'none';
                            a.href = pdfUrl;
                            a.download = data.path; // Replace with the desired default file name
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                        }

                        // Clean up by revoking the blob URL
                        window.URL.revokeObjectURL(pdfUrl);

                    } else {
                        Swal.fire({
                            text: data.message,
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, got it!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then((function() {
                            //refresh page
                            location.reload();
                        }))
                    }

                }
            }); //END AJAX






        })



        $('#kk_update_status_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_update_status_submit_btn').attr('disabled', 'true')

            var alert_message = '';
            var status = $('select[name="status"]').val();
            if (status == 'completed') {
                alert_message = "@lang('Please confirm that you received the payment before completing the booking.')";
            } else {
                alert_message = "@lang('Do you really want to change this status? Please confirm.')";
            }
            // confirmation
            Swal.fire({
                text: alert_message,
                icon: "info",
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
                    var formData = new FormData();

                    formData.append('_token', $('input[name="_token"]').val());
                    formData.append('status', $('select[name="status"]').val());
                    formData.append('booking_id', $('input[name="booking_id"]').val());

                    $.ajax({
                        type: "POST",
                        url: "{{ url(auth()->user()->role_name . '/booking/update-status') }}",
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
                                var alertBox =
                                    '<div class="alert alert-danger" alert-dismissable">' +
                                    data.message + '</div>';
                                $('#kk_update_status_form').find('.messages').html(alertBox)
                                    .show();
                            } else {
                                // empty the form
                                $('#kk_update_status_form')[0].reset();
                                $("#kk_update_status_modal").modal('hide');

                                Swal.fire({
                                    text: data.message,
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "{{ __('Ok, got it!') }}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary"
                                    }
                                }).then((function() {
                                    //refresh page
                                    location.reload();
                                }))
                            }

                            $('.indicator-label').show()
                            $('.indicator-progress').hide()
                            $('#kk_update_status_submit_btn').removeAttr('disabled')

                        }
                    }); //END AJAX
                } else {
                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_update_status_submit_btn').removeAttr('disabled')
                }

            })) //EMD SWAL



        }) //

        // Example JavaScript code to display an error message in a SweetAlert modal
        function showErrorModal(errorMessage) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: errorMessage,
            });
        }
    </script>
@endpush
