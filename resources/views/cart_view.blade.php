@extends('layout.app')
@section('title', __('cart'))

@section('content')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>

    <style>
        input[type=radio]:checked~.check {
            border: 5px solid #ca9e3f;
        }

        .service-item {
            cursor: pointer;
            padding: 20px
        }

        .service-item:hover {
            background: #edb60a24;
        }

        input[type=radio]:checked~.check::before {
            background: #ca9e3f;
        }

        input[type=radio]:checked~label {
            color: #ca9e3f;
        }

        [type="radio"]:checked,
        [type="radio"]:not(:checked) {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        section {
            padding: 3rem 0 !important;
        }

        .salon_rating {
            font-size: 15px;
        }

        .service-category li.item {
            padding: 10px 20px;
            text-align: center;
            font-size: 12px;
            cursor: pointer;
        }

        .service-category li.item:hover,
        .service-category li.item.active {
            background: #edb60b26;
        }

        .service-category li.item img {
            height: 40px;
            width: 40px;
            object-fit: contain;
            padding: 7px;
        }

        .delete_cart_item {
            padding: 5px 10px !important;
            margin-left: 10px;
        }

        .time-item {
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            padding: 10px;
            color: #444444;

        }

        .time-item:hover,
        .time-selected {
            color: #eeb609;
            transition: 0.3s ease-in-out
        }

        .time-item label {
            cursor: pointer;
        }

        #availableTime {
            /*max-height: 200px;*/
            /*overflow: auto;*/
            position: relative;
            display: block;
        }

        #employeeSelect-button {
            height: 3rem;
            display: block;
            width: 100%;
            padding: 15px;
            background: white;
        }

        div#swal2-html-container {
            font-size: 14px !important;
        }

        .ui-menu .ui-menu-item {
            background: white !important
        }

        .ui-menu-icons .ui-menu-item-wrapper {
            height: 40px;
            padding: 10px 50px;
            border: none;
        }

        .ui-icon.avatar {
            background-size: cover;
            width: 40px;
            height: 40px;
            background-position: center;
        }

        .ui-state-active,
        .ui-widget-content .ui-state-active,
        .ui-widget-header .ui-state-active,
        a.ui-button:active,
        .ui-button:active,
        .ui-button.ui-state-active:hover {
            background: #eeb609 !important;
            margin: 0px !important;
        }

        #booked_appointments h4 {
            font-size: 18px;
        }

        .list-style-none {
            list-style: none !important;
        }

        .border-set {
            border: 1px solid #ca9e3f;
            width: 140px;
            text-align: center;
            border-radius: 20px;
            padding: 8px
        }

        .custom-control .border-bottom {
            position: relative;
        }

        .custom-control [type="radio"]:checked,
        .custom-control [type="radio"]:not(:checked) {
            top: 10px;
            left: 10px;
        }

        .custom-control label {
            padding-left: 32px !important;
        }


        #services {
            background: #FFFEFE !important;
        }


        @media only screen and (max-width: 2560px) {
            .width_img {
                width: 315px;
                height: 315px;
            }

        }

        @media only screen and (max-width: 1920px) {
            .width_img {
                width: 315px;
                height: 315px;
            }

        }

        @media only screen and (max-width: 1400px) {
            .width_img {
                width: 278px;
                height: 278px;
            }

        }

        @media only screen and (max-width: 800px) {
            .width_img {
                width: 100%;
                height: 200px;
            }


        }

        @media only screen and (max-width: 480px) {
            .width_img {
                width: 100%;
                height: 200px;
                padding: unset;

            }
        }
    </style>

    <!-- page services end  -->
    <section>

        <div class="container overflow-hidden position-relative">

            <form action="{{ url('/checkout') }}" method="GET">
                <div class="row">
                    <div class="col-12">
                        @include('includes.alerts')
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 mb-3">
                        <div class="bg-white p-3">
                            <div class="mb-3 mt-2">
                                @php
                                    $username = '';
                                @endphp

                                <input type="hidden" name="zero_employee_id" id="zero_selected_employee_id">

                                <label for="select" class="form-label text-muted">@lang('Select employee') </label>
                                <select id="employeeSelect" class="form-control" name="employee_id">
                                    <option value="0" data-class="avatar" data-username=""
                                        data-style="background-image: url('');">
                                        {{ __('Any') }}</option>
                                    @php
                                        $partner_username = $user->username;
                                    @endphp
                                    <option value="{{ $user->id }}" data-username="{{ $partner_username }}"
                                        data-class="avatar"
                                        data-style="background-image: url('{{ asset($user->avatar) }}');" selected>
                                        {{ __($user->name) }} ({{ __('Owner') }})
                                    </option>

                                    @if (isset($employees) && $employees != null && isset($partnerActivePlan) && $partnerActivePlan != null)
                                        @foreach ($employees as $key => $employee)
                                            @php
                                                if ($key == 0) {
                                                    $username = $employee->user_info->username;
                                                }
                                            @endphp
                                            <option value="{{ $employee->user_id }}" {{ $key == 0 ? 'selected' : '' }}
                                                data-class="avatar" data-username="{{ @$employee->user_info->username }}"
                                                data-style="background-image: url('{{ asset(@$employee->user_info->avatar) }}');">
                                                {{ __(@$employee->user_info->name) }}</option>
                                        @endforeach
                                    @elseif(isset($employee_user) && $employee_user != null)
                                        @php
                                            //dd($employee_user);
                                            $username = $employee_user->username;
                                        @endphp
                                        {{-- <option value="{{ $employee_user->user_id }}" data-class="avatar"
                                            data-username="{{ $employee_user->username }}"
                                            data-style="background-image: url('{{ asset($employee_user->avatar) }}');">
                                            {{ __($employee_user->name) }}</option> --}}
                                    @endif

                                </select>
                                <a class="text-end employeeLink" target="_blank"
                                    href="{{ url('profile/' . $partner_username) }}">@lang('View Employee Details')</a>
                            </div>

                            {{-- partner category id 5 mean Schönheitseingriffe --}}
                            @if ($user->partner_info->category_id == 5)
                                <div class="mb-3 mt-2">
                                    <label for="select" class="form-label text-muted">@lang('How are you insured?') </label>
                                    <select class="form-control" name="insurance" required>
                                        <option value="legally" selected> {{ __('Legally insured') }}</option>
                                        <option value="privately" selected> {{ __('Privately insured') }}</option>
                                    </select>
                                </div>

                                <div class="mb-3 mt-2">
                                    <label for="select" class="form-label text-muted">@lang('What is the reason for the visit?')
                                    </label>
                                    <input type="text" required class="form-control" name="reason_for_visit"
                                        placeholder="{{ __('Write what is the reason for the visit') }}" />
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="datetime" class="form-label text-muted">@lang('Your desired date and time')</label>
                                <!--begin::Input-->
                                <input class="form-control bg-white flatpickr-input" id="booking_date_id"
                                    name="booking_date" placeholder="{{ __('Pick a start date') }}" type="text"
                                    readonly="readonly" value="">
                                <!--end::Input-->
                                <ul class="list-group border mt-3 custom-control list-unstyled" id="availableTime">
                                    <li class="bg-warning-soft p-2">
                                        <label class="d-flex justify-content-between"
                                            for="f-option">@lang('Searching')..</label>
                                    </li>
                                </ul>
                            </div>
                            {{--
                            <div class="mb-3" id="booked_appointments">
                                <h4><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">@lang('Booked appointment').</font></font></h4>
                                @if ($todayBookings->isEmpty())
                                    <li class="bg-warning-soft p-2" >
                                        <label class="p-2 justify-content-between" for="f-option">@lang('No schedule available').</label>
                                    </li>
                                @else
                                    @foreach ($todayBookings as $booking)
                                    <li class="d-flex border-bottom list-style-none">
                                        <label class="font-w-6 font_size_12 justify-content-between p-2 w-100" for="f-option0" style="cursor:pointer"><div class="border-set"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">@lang('Start Date'): {{$booking->booking_start_time}}</font></font></div></label>
                                        <label class="font-w-6 font_size_12 justify-content-between p-2 w-100" for="f-option0" style="cursor:pointer"><div class="border-set"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">@lang('End Date'): {{$booking->booking_end_time}}</font></font></div></label>
                                    </li>
                                    @endforeach
                                @endif
                            </div>

                            --}}

                        </div>

                    </div>

                    <div class="col-xl-8 col-lg-8  col-md-12 col-sm-12 pl-sm-0 pl-lg-8">
                        <div class="bg-white">
                            <!-- page service start  -->
                            @if (isset($product) && $product->service_type == 'on-demand')
                                <div class="col-md-12 justify-content-center">
                                    <div>
                                        <p class="p-5 text-center text-dark">Preis auf Anfrage</p>
                                    </div>
                                </div>
                            @else
                                <div class="col-md-12 justify-content-center">
                                    <!-- New Function For Filter Category As Partner Shop Page --->
                                    {{-- <section id="services" class="shop_service bg-light">
                                        <div class="container">
                                            <h2 class="text-center font-w-5">@lang('All Services')</h2>
                                            @lang('Category Filter')
                                            @if (count($parent_categories) > 0)
                                                <div class="row justify-content-center">
                                                    <div class="col-12 col-lg-12">
                                                        <ul
                                                            class="nav y mt-4 service-category service-parent-category border overflow-auto d-flex justify-content-md-center">
                                                            <li class="item border-end active" data-id="all">
                                                                <p class="m-0">@lang('All')</p>
                                                            </li>
                                                            @foreach ($parent_categories as $key => $cat)
                                                                <li class="item border-end" data-id="{{ $cat->id }}">
                                                                    <p class="m-0">{{ $cat->name }}</p>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>

                                            @endif


                                            <div class="row justify-content-center">
                                                <div class="col-12 col-lg-8">
                                                    <ul
                                                        class="nav y mt-2 mb-4 service-category service-sub-category border overflow-auto d-flex justify-content-md-center">
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="row justify-content-center">
                                                <div class="col-lg-12">
                                                    <div id="resultDiv"></div>
                                                </div>
                                            </div>

                                            <div class="loadMoreText row justify-content-center" style="display: none">
                                                <div class="col-8 col-md-6 text-center">
                                                    <a href="javascript:;" class="btn btn-dark ">@lang('Load more')</a>
                                                </div>
                                            </div>

                                            <div class="row justify-content-center loading" style="display: none">
                                                @for ($i = 0; $i < 4; $i++)
                                                    <div class="col-12 col-md-8 mb-2">
                                                        <div class="timeline-item">
                                                            <div class="animated-background">
                                                                <div class="background-masker header-top"></div>
                                                                <div class="background-masker header-left"></div>
                                                                <div class="background-masker header-right"></div>
                                                                <div class="background-masker header-bottom"></div>
                                                                <div class="background-masker subheader-left"></div>
                                                                <div class="background-masker subheader-right"></div>
                                                                <div class="background-masker subheader-bottom"></div>
                                                                <div class="background-masker content-top"></div>
                                                                <div class="background-masker content-first-end"></div>
                                                                <div class="background-masker content-second-line"></div>
                                                                <div class="background-masker content-second-end"></div>
                                                                <div class="background-masker content-third-line"></div>
                                                                <div class="background-masker content-third-end"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                    </section> --}}
                                </div>
                            @endif
                            <div class="border-bottom d-flex justify-content-between p-3">
                                <h6 class="">@lang('My cart')</h6>
                                <a href="{{ url('salon/' . $user->partner_info->slug ?? '') }}" type="button"
                                    class="badge badge-danger-soft float-end p-2 text-decoration-none text-end">@lang('Back')</a>
                            </div>

                            <div class="cartItemDiv">
                                @php
                                    $total_price = 0;

                                @endphp
                                @forelse ($cart_items as $item)
                                    @php
                                        //dd($cart_items);
                                        $item = (object) $item;
                                        if ($item->price > 0) {
                                            $total_price = $total_price + $item->price * $item->quantity;
                                        }
                                    @endphp
                                    <div class="d-flex justify-content-between my_cart pl-3 pr-3 border-bottom mt-2" id="dam_Product_{{ $item->product_id }}">
                                        <div class="d-flex">
                                            <p class="d-flex flex-column">
                                                <span class="text-dark font-w-7">{{ $item->name }} @if ($item->price == 0)
                                                        ({{ __('Price On-Demand') }})
                                                    @endif
                                                </span>
                                                <span class="text-dark">
                                                    <span
                                                        class="border-end d-lg-none d-sm-block d-xl-none pr-2 text-dark text-primary {{ $item->product_id }}">{{ currencyFormat($item->price * $item->quantity) }}</span>
                                                    <span class="pl-1 itemDuration"
                                                        data-minutes="{{ $item->duration_minutes * $item->quantity }}"
                                                        data-hours="{{ $item->duration_hours * $item->quantity }}">
                                                        {{ durationFormat($item->duration_minutes, $item->duration_hours) }}
                                                        × <span
                                                            class="person_quantity_{{ $item->product_id }}">{{ $item->quantity }}</span>
                                                        @if ($item->quantity == 1)
                                                            @lang('Person')
                                                        @else
                                                            @lang('persons')
                                                        @endif
                                                    </span>
                                                </span>
                                            </p>
                                        </div>

                                        <div class="position-relative">

                                            <div class="input-group mb-5">
                                                <button type="button" class="input-group-text btn-product-up removeItem"
                                                    {{ $item->quantity == 1 ? 'disabled' : '' }}
                                                    data-id="{{ $item->product_id }}"
                                                    data-price="{{ $item->price }}"><i
                                                        class="fas fa-minus"></i></button>
                                                <input type="text"
                                                    class="form-control text-center form-product quantity_{{ $item->product_id }}"
                                                    type="number" name="quantity"  value="{{ $item->quantity }}" id="proquantity_{{ $item->product_id }}">
                                                <button type="button" class="input-group-text btn-product-down addItem"
                                                    data-id="{{ $item->product_id }}"
                                                    data-price="{{ $item->price }} "><i
                                                        class="fas fa-plus"></i></button>
                                            </div>

                                        </div>

                                        <div class="c_price py-2">
                                            <span
                                                class="d-lg-inline d-xl-inline d-md-inline d-none text-dark singleItemPrice{{ $item->product_id }}"
                                                data-price="{{ $item->price * $item->quantity }}">{{ currencyFormat($item->price * $item->quantity) }}</span>

                                            <span class="btn btn-danger delete_cart_item"
                                                data-id="{{ $item->product_id }}"
                                                data-price="{{ $item->price * $item->quantity }}"><i
                                                    class="fas fa-times"></i></span>
                                        </div>
                                    </div>
                                @empty
                                    <div>
                                        <p class="p-5 text-center text-dark">@lang('No Items Added')!</p>
                                    </div>
                                @endforelse

                            </div>

                            <li class="list-inline p-3">
                                <span><strong class="cart-total text-muted"> @lang('Total') :</strong></span>
                                <strong class="cart-total float-end">
                                    {{ App\Models\Setting::getOption('currency') }}
                                    <span class="cartTotalPrice">
                                        {{ number_format($total_price, 2, '.', '') }}
                                    </span>
                                </strong>
                                <input type="hidden" name="cartTotalPrice" value="{{ $total_price }}">
                            </li>

                        </div>

                        {{--

                           @php
                               $total_price = 0;
                           @endphp

                           @foreach ($cart_items as $item)
                               @php
                                   $item           = (object) $item;
                                   $total_price    = $total_price + ($item->price * $item->quantity);
                               @endphp
                           <div class="d-flex justify-content-between my_cart pl-3 pr-3 border-bottom mt-2">
                               <div class="d-flex">
                                   <p class="d-flex flex-column">
                                       <span class="text-dark font-w-7">{{ $item->name }}</span>
                                       <span class="text-dark">
                                           <span
                                               class="border-end d-lg-none d-sm-block d-xl-none pr-2 text-dark text-primary {{$item->product_id}}">{{ currencyFormat($item->price * $item->quantity) }}</span>
                                           <span class="pl-1 itemDuration"
                                               data-minutes="{{$item->duration_minutes * $item->quantity}}"
                                               data-hours="{{$item->duration_hours * $item->quantity}}">
                                               {{ durationFormat(($item->duration_minutes) , ($item->duration_hours)) }} ×
                                               <span
                                                   class="person_quantity_{{ $item->product_id }}">{{$item->quantity}}</span>
                                               @if ($item->quantity == 1) @lang('Person') @else @lang('persons') @endif
                                           </span>

                                       </span>
                                   </p>
                               </div>
                               <div class="position-relative">
                                   <div class="d-flex justify-content-center align-items-center py-2">
                                       <button class="btn-product btn-product-up removeItem"
                                           {{$item->quantity == 1 ? 'disabled' : ''}} data-id="{{ $item->product_id }}"
                                           data-price="{{ $item->price }}"> <i class="fas fa-minus"></i>
                                       </button>
                                       <input class="form-product quantity_{{ $item->product_id }}" type="number"
                                           name="quantity" value="{{$item->quantity}}">
                                       <button class="btn-product btn-product-down addItem"
                                           data-id="{{ $item->product_id }}" data-price="{{ $item->price }}"> <i
                                               class="fas fa-plus"></i>
                                       </button>
                                   </div>
                               </div>
                               <div class="c_price py-2">
                                   <span
                                       class="d-lg-inline d-xl-inline d-md-inline d-none text-dark singleItemPrice{{$item->product_id}}"
                                       data-price="{{$item->price * $item->quantity}}">{{ currencyFormat($item->price * $item->quantity) }}</span>
                                   <span class="btn btn-danger delete_cart_item" data-id="{{ $item->product_id }}"
                                       data-price="{{ $item->price * $item->quantity }}"><i
                                           class="fas fa-times"></i></span>
                               </div>

                           </div>
                           @endforeach
                           <li class="list-inline p-3">
                               <span><strong class="cart-total text-muted"> @lang('Total') :</strong></span>
                               <strong class="cart-total float-end">{{ App\Models\Setting::getOption('currency') }}
                                   <span class="cartTotalPrice">{{ number_format($total_price, 2, '.', '') }}</span>
                               </strong>
                               <input type="hidden" name="cartTotalPrice" value="{{ $total_price}}">
                           </li>

                           --}}


                        {{-- @if ($user->partner_info->is_self_service_provider) --}}
                        @php

                            $logged_userid = '';
                            if (isset(auth()->user()->id) && auth()->user()->id != null) {
                                $logged_userid = auth()->user()->id;
                            }

                        @endphp
                        {{-- @if ($logged_userid == $productUserID)
                        <button class="btn btn-primary w-100 mt-4 disabled" disabled type="button"
                       >@lang('Checkout')
                        ( {{ App\Models\Setting::getOption('currency') }}<span
                            class="cartTotalPrice">{{ number_format($total_price, 2, '.', '') }}</span> )
                    </button> --}}


                        @if (isset($product) && $product->service_type == 'on-demand')
                            <button class="btn btn-primary w-100 mt-4" type="submit"
                                onclick=updateCart({{ $logged_userid }});>@lang('Checkout')
                                ( {{ App\Models\Setting::getOption('currency') }}<span
                                    class="cartTotalPrice">{{ number_format($total_price, 2, '.', '') }}</span> )
                            </button>
                        @elseif($user->partner_info->is_self_service_provider && $total_price < $user->partner_info->minimum_booking_price)
                            <div class="alert alert-danger mt-3">
                                @lang('Minimum') {{ currencyFormat($user->partner_info->minimum_booking_price) }}
                                @lang('required for booking this partner.')
                            </div>
                            <button class="btn btn-primary w-100 mt-2" disabled
                                onclick=updateCart({{ $logged_userid }});>@lang('Checkout')
                                ( {{ App\Models\Setting::getOption('currency') }}<span
                                    class="cartTotalPrice">{{ number_format($total_price, 2, '.', '') }}</span> )
                            </button>
                        @else
                            <button class="btn btn-primary w-100 mt-4" type="submit"
                                onclick=updateCart({{ $logged_userid }});>@lang('Checkout')
                                ( {{ App\Models\Setting::getOption('currency') }}<span
                                    class="cartTotalPrice">{{ number_format($total_price, 2, '.', '') }}</span> )
                            </button>
                        @endif



                        {{-- @else
                        <button class="btn btn-primary w-100 mt-4" type="submit">Checkout
                            ( {{ App\Models\Setting::getOption('currency') }}<span
                            class="cartTotalPrice">{{ number_format($total_price, 2, '.', '') }}</span> )
                        </button>
                        @endif --}}

                    </div>

                </div>

            </form>
            {{-- form end --}}
        </div>
    </section>

    <div id="serviceItemModalContent"></div>

@endsection


<script src="{{ asset('frontend/js/date.js') }}" type="text/javascript"></script>

@push('script')
    <script>
        $(document).ready(function() {

            $('body').on('click', '.addServiceItem', function() {

                let product_id = $(this).data('id')
                let price = $(this).data('price')
                var duration = $(this).data('duration')
                var item_name = $(this).data('name')
                var minutes = $(this).data('minutes')
                var hours = $(this).data('hours')
                var currency = $(this).data('currency')
                var quantity = 1

                let total_products = $('#cartTotalService').text()
                let total_price = $('input[name="cartTotalPrice"]').val()
                var formattedPrice = parseFloat(price).toFixed(2);
                total_price = (parseFloat(total_price) + parseFloat(price)).toFixed(2)
                total_products = parseInt(total_products) + 1;
                var itemHtml = `<div class="d-flex justify-content-between my_cart pl-3 pr-3 border-bottom mt-2" id="dam_Product_`+ product_id +`">
                                            <div class="d-flex">
                                                <p class="d-flex flex-column">
                                                    <span class="text-dark font-w-7">` + item_name +
                    `</span>
                                                    <span class="text-dark">
                                                        <span
                                                            class="border-end d-lg-none d-sm-block d-xl-none pr-2 text-dark text-primary` + product_id + `">` + price + `</span>
                                                        <span class="pl-1 itemDuration"
                                                                data-minutes="` + minutes + `" data-hours="` + hours + `">
                                                                ` + duration + `
                                                            × <span class="person_quantity_` + product_id +
                    `">1</span>
                                                            @lang('Person')
                                                        </span>

                                                    </span>
                                                </p>
                                            </div>
                                            <div class="position-relative">
                                                <div class="input-group mb-5">
                                                    <button type="button" class="input-group-text btn-product-up removeItem" disabled data-id="` + product_id + `" data-price="` + price +
                    `"><i class="fas fa-minus"></i></button>
                                                    <input type="text" class="form-control text-center form-product quantity_` + product_id +`"
                                                        type="number" name="quantity" value="1" id="proquantity_`+product_id + `">
                                                    <button type="button" class="input-group-text btn-product-down addItem" data-id="` + product_id +
                    `" data-price="` + price +
                    ` "> <i class="fas fa-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="c_price py-2">
                                                <span
                                                    class="d-lg-inline d-xl-inline d-md-inline d-none text-dark singleItemPrice` + product_id + `"
                                                    data-id="` + product_id + `" data-price="` + price + `">` +
                    currency + formattedPrice + `</span>
                                                <span class="btn btn-danger delete_cart_item"
                                                data-id="` + product_id + `" data-price="` +price + `"><i
                                                        class="fas fa-times"></i></span>
                                            </div>

                                        </div>`;



                var existingProduct = $('#dam_Product_' + product_id);
                let newQty=0;
                if (existingProduct.length) {
                    // Product exists, increase quantity
                    var quantityInput = existingProduct.find('.quantity_' + product_id);
                    var currentQuantity = parseInt(quantityInput.val());
                    newQty=currentQuantity + 1;
                    quantityInput.val(newQty);

                    // Update the quantity displayed next to the duration
                    var personQuantity = existingProduct.find('.person_quantity_' + product_id);
                    var currentPersonQuantity = parseInt(personQuantity.text());
                    personQuantity.text(currentPersonQuantity + 1);
                } else {
                    newQty=1;
                    // Product does not exist, add new item
                    $('.cartItemDiv').append(itemHtml);
                }
                 $('.cartTotalPrice').text(total_price)
                 $('input[name="cartTotalPrice"]').val(total_price)


                // let total_prices = $('input[name="cartTotalPrice"]').val()

                // total_prices = (parseFloat(total_prices) + parseFloat(price)).toFixed(2)
                // total_products = parseInt(total_products) + 1;

                // $('.cartTotalPrice').text(total_prices)
                // $('input[name="cartTotalPrice"]').val(total_prices)
                // $('.singleItemPrice' + product_id).text((parseFloat(price) * parseInt(newQty)).toFixed(2))


                //update Employee and booking date
                //updateCartInfo();

                // send backend save request
                axios.post('/cart/save', {
                        product_id: product_id,
                        quantity: quantity,
                        remove_cart: false,
                        all_delete: false,
                    })
                    .then(function(response) {
                        console.log(response);
                    })
                    .catch(function(error) {
                        console.log(error);
                    });


                // send backend save request
            });


            $('body').on('click', '.addItem', function() {

                let product_id = $(this).data('id')
                let price = $(this).data('price')
                var quantity = $('.quantity_' + product_id).val()
                $('.person_quantity_' + product_id).text(quantity)
                if (quantity > 1) {
                    $(this).removeAttr('disabled')
                    $('.removeItem').removeAttr('disabled')
                }

                let total_products = $('#cartTotalService').text()
                let total_price = $('input[name="cartTotalPrice"]').val()

                total_price = (parseFloat(total_price) + parseFloat(price)).toFixed(2)
                total_products = parseInt(total_products) + 1;

                $('.cartTotalPrice').text(total_price)
                $('input[name="cartTotalPrice"]').val(total_price)
                $('.singleItemPrice' + product_id).text((parseFloat(price) * parseInt(quantity)).toFixed(2))

                // send backend save request
                axios.post('/cart/save', {
                        product_id: product_id,
                        quantity: quantity,
                        remove_cart: false,
                        all_delete: false,
                    })
                    .then(function(response) {
                            console.log("Response Data:", response.data);
                            window.location.reload(); // Force reload for testing
                        })
                    .catch(function(error) {
                        console.log(error);
                    });
                // send backend save request
            });

            // $('body').on('click', '.removeItem', function() {
            //     let product_id = $(this).data('id')
            //     let price = $(this).data('price')
            //     var quantity = $('.quantity_' + product_id).val()
            //     $('.person_quantity_' + product_id).text(quantity)
            //     if (quantity == 1) {
            //         $(this).attr('disabled', 'true')
            //     } else {
            //         $(this).removeAttr('disabled')
            //     }
            //     let total_products = $('#cartTotalService').text()
            //     let total_price = $('input[name="cartTotalPrice"]').val()

            //     total_price = (parseFloat(total_price) - parseFloat(price)).toFixed(2)
            //     total_products = parseInt(total_products) + 1;

            //     $('.cartTotalPrice').text(total_price)
            //     $('input[name="cartTotalPrice"]').val(total_price)
            //     $('.singleItemPrice' + product_id).text((parseFloat(price) * parseInt(quantity)).toFixed(2))

            //     // send backend save request
            //     axios.post('/cart/save', {
            //             product_id: product_id,
            //             quantity: quantity,
            //             remove_cart: true,
            //             all_delete: false,
            //         })
            //         .then(function(response) {
            //             console.log(response);
            //             //window.location.reload()
            //         })
            //         .catch(function(error) {
            //             console.log(error);
            //         });

            //     // send backend save request
            // });
            $(document).ready(function() {
                $('body').on('click', '.removeItem', function() {
                    let product_id = $(this).data('id');
                    let price = $(this).data('price');
                    let quantityInput = $('.quantity_' + product_id);
                    let currentQuantity = parseInt(quantityInput.val());

                    console.log('Current Quantity:', currentQuantity);

                    if (currentQuantity > 1) {
                        // Decrease quantity
                        let newQuantity = currentQuantity - 1;
                        quantityInput.val(newQuantity);

                        // Update the quantity displayed next to the duration
                        $('.person_quantity_' + product_id).text(newQuantity);

                        // Update the price displayed
                        $('.singleItemPrice' + product_id).text((parseFloat(price) * newQuantity).toFixed(2));

                        // Enable the increment button if it was disabled
                        $('.addItem').removeAttr('disabled');

                    } else {
                        // Quantity is 1, so disable the remove button
                        $(this).attr('disabled', 'true');
                    }

                    // Update total price and total products count
                    let total_products = $('#cartTotalService').text();
                    let total_price = $('input[name="cartTotalPrice"]').val();

                    total_price = (parseFloat(total_price) - parseFloat(price)).toFixed(2);
                    total_products = parseInt(total_products) - 1;

                    console.log('Updated Total Price:', total_price);
                    console.log('Updated Total Products:', total_products);

                    $('.cartTotalPrice').text(total_price);
                    $('input[name="cartTotalPrice"]').val(total_price);

                    // Send backend save request
                    axios.post('/cart/save', {
                        product_id: product_id,
                        quantity: quantityInput.val(),
                        remove_cart: true,
                        all_delete: false,
                    })
                    .then(function(response) {
                            console.log("Response Data:", response.data);
                            window.location.reload(); // Force reload for testing
                        })
                    .catch(function(error) {
                        console.log('Error:', error);
                    });
                });
            });


            $('body').on('click', '.delete_cart_item', function() {
                let product_id = $(this).data('id')
                let price = $(this).data('price')

                let total_products = $('#cartTotalService').text()
                let total_price = $('.cartTotalPrice').text();
                let quantity = $('#proquantity_'+product_id).val();



                total_price = parseFloat(total_price) - (parseFloat(price)*parseFloat(quantity));
                total_products = parseInt(total_products) - 1;
                console.log(product_id,price,total_products,total_price,quantity,total_price);
                $('.cartTotalPrice').text(total_price.toFixed(2))

                $(this).closest('.my_cart').remove()

                // send backend save request
                axios.post('/cart/save', {
                        product_id: product_id,
                        remove_cart: true,
                        all_delete: true
                    })
                    .then(function(response) {
                        console.log(response);
                        //window.location.reload()
                    })
                    .catch(function(error) {
                        console.log(error);
                    });
                // send backend save request
            })

        })


        //clear cart items
        function clearCart() {
            axios.get('/cart/clear')
                .then(function(res) {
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
                        //window.location.reload()
                    }))
                })
        }
    </script>


    <script>
        $(function() {
            $.widget("custom.iconselectmenu", $.ui.selectmenu, {
                change: function(event, ui) {
                    alert('x');
                },
                _renderItem: function(ul, item) {
                    var li = $("<li>"),
                        wrapper = $("<div>", {
                            text: item.label
                        });

                    if (item.disabled) {
                        li.addClass("ui-state-disabled");
                    }

                    $("<span>", {
                            style: item.element.attr("data-style"),
                            "class": "ui-icon " + item.element.attr("data-class")
                        })
                        .appendTo(wrapper);

                    return li.append(wrapper).appendTo(ul);
                }
            });


            $("#employeeSelect")
                .iconselectmenu()
                .iconselectmenu("menuWidget")
                .addClass("ui-menu-icons avatar");

        });


        $("#employeeSelect").on('iconselectmenuchange', function(event, ui) {
            var username = $(this).find(':selected').data('username')
            $('.employeeLink').attr('href', "{{ url('profile') }}" + '/' + username);

            var booking_date = $('#booking_date_id').val();
            var date = new Date(booking_date);
            // Get the desired format string
            var formattedDate = date.toString();
            //alert(formattedDate);
            if (formattedDate != "" && formattedDate != "undefined") {
                availability(formattedDate);
            }
            //updateCartInfo();

        });
    </script>


    <script>
        $(document).ready(function() {

            const flatpickr = window.flatpickr;

            let enable_date = {};

            availability(new Date());

        });

        // $('#availableTime').on('click','.time-item',function(){
        //     $('#availableTime .time-item').removeClass('time-selected')
        //     $(this).addClass('time-selected')
        // })

        function availability(search_date) {

            var user_id = $('select#employeeSelect option:selected').val();

            if (user_id == "undefined" || user_id == "") {
                alert("Please select Employee First!");
                return false;
            }

            //search_date = search_date.toLocaleDateString("en-US") //2/9/2022
            var mydate = new Date(search_date);
            search_date = mydate.toString("yyyy-MM-dd");

            var timezone_offset_minutes = new Date().getTimezoneOffset();
            timezone_offset_minutes = timezone_offset_minutes == 0 ? 0 : -timezone_offset_minutes;

            // show loader
            $('#availableTime').html(
                `<li class="bg-warning-soft p-2"><label class="d-flex justify-content-between" for="f-option">@lang('Searching')..</label></li>`
            )

            let partner_username = "{{ $user->username }}";

            axios.get("/checkout/availability?user_id=" + user_id + "&username=" + partner_username + "&search_date=" +
                    search_date +
                    "&timezone_offset_minutes=" + timezone_offset_minutes)
                .then(function(response) {
                    if (response.data) {
                        let html = '';
                        enable_date = response.data.available_dates;
                        new flatpickr(document.querySelectorAll('.flatpickr-input'), {
                            altInputClass: '',
                            locale: "de", // locale for this instance only
                            altInput: true,
                            defaultDate: search_date,
                            enable: [
                                enable_date
                            ],
                            dateFormat: "Y-m-d",
                            onChange: function(selectedDates, dateStr, instance) {
                                //alert(selectedDates[0]);
                                availability(selectedDates[0])
                            }

                        });

                        if (response.data.schedule_not_available) {

                            html += ` <li class="bg-warning-soft p-2" >
                                            <input type="radio" >
                                            <label class="p-2 justify-content-between" for="f-option">` + response.data
                                .message + `</label>
                                        </li>`;

                        } else {

                            let avail_times = response.data.available_schedules.available_times

                            if (avail_times.length > 0) {
                                for (const [key, value] of Object.entries(avail_times)) {
                                    if (key == 0) {
                                        var checked = "checked";
                                    } else {
                                        var checked = "";
                                    }
                                    html += ` <li class="border-bottom" >
                                                <input type="radio" class="mt-0" id="f-option` + key + `" ` + checked +
                                        ` name="booking_start_time" value="` + value.time_value +
                                        `">
                                                <label class="font-w-6 font_size_12 justify-content-between p-2 w-100" for="f-option` +
                                        key + `" style="cursor:pointer">` +
                                        value.formated_time + `</label>
                                            </li>`;
                                }

                            } else {
                                html += ` <li class="bg-warning-soft p-2" >
                                            <input type="radio" >
                                            <label class="p-2 justify-content-between" for="f-option">@lang('No schedule available').</label>
                                        </li>`;
                            }
                        }

                        //console.log(response.data.employee_data);
                        if (user_id == 0 && response.data.employee_data.id > 0) {

                            var employeeId = response.data.employee_data.id;
                            console.log("Employee ID:", employeeId); // Debugging
                            // Set the selected value of the dropdown with id "employeeSelect"
                            //$('select#employeeSelect').val(employeeId);

                            $('#zero_selected_employee_id').val(employeeId);

                            //$('select#employeeSelect option:selected').val(response.data.employee_data.id);
                        }
                        //
                        $('#availableTime').html(html)

                        //update Employee and booking date
                        //updateCartInfo();
                    }
                })
                .catch(function(error) {
                    // handle error
                    console.log(error);
                })
        }
    </script>


    {{-- cart js start --}}
    <script>
        $(document).ready(function() {

            $('.flatpickr-input').on('input', function() {

                var inputValue = $(this).val();
                search_date = inputValue;
                let partner_username = "{{ $user->username }}";

                // show loader
                $('#booked_appointments').html(
                    `<li class="bg-warning-soft p-2"><label class="d-flex justify-content-between" for="f-option">@lang('Searching')..</label></li>`
                )
                // Perform AJAX call when the input changes
                axios.get("/checkout/check_booking?username=" + partner_username + "&search_date=" +
                        search_date)
                    .then(function(response) {
                        if (response.data) {
                            $('#booked_appointments').html('');
                            let html = '<h4>Booked Appointment</h4>';
                            // console.log(response); return false;
                            let userBookings = response.data.usersWithBookings
                            if (userBookings.length > 0) {
                                for (const [key, value] of Object.entries(userBookings)) {
                                    html +=
                                        ` <li class="d-flex border-bottom list-style-none" >
                                            <label class="font-w-6 font_size_12 justify-content-between p-2 w-100" for="f-option` +
                                        key + `" style="cursor:pointer"><div class="border-set">` +
                                        "Start Date: " +
                                        value.booking_start_time +
                                        `</div></label>
                                            <label class="font-w-6 font_size_12 justify-content-between p-2 w-100" for="f-option` +
                                        key +
                                        `" style="cursor:pointer"><div class="border-set">` +
                                        "End Date: " +
                                        value.booking_end_time + `</div></label>
                                        </li>`;
                                }
                            } else {
                                html += ` <li class="bg-warning-soft p-2" >
                                        <label class="p-2 justify-content-between" for="f-option">@lang('No schedule available').</label>
                                    </li>`;
                            }

                            $('#booked_appointments').html(html)

                        }
                    })
                    .catch(function(error) {
                        // handle error
                        console.log(error);
                    })
            });

        })
    </script>
    {{-- cart js end --}}

    <script>
        let user_id = "{{ $user->id }}";
        // let partner_id = "{{ $user->id }}";
        let per_page = 4;
        let parent_cat_id = 'all'; //0 = mean all
        let category_id = 'all'; //0 = mean all
        let total_page = 1;
        let page = 0;
        getAjaxPosts()

        // Want to use async/await? Add the `async` keyword to your outer function/method.
        async function getAjaxPosts() {

            if (total_page > page) {
                // alert('Partent category id: '+parent_cat_id);
                // alert('category id: '+category_id);
                $('.loading').show();
                try {
                    page++
                    const response = await axios.get("/get-ajax/partner-cart-services?user_id=" + user_id +
                        "&category_id=" +
                        category_id + "&parent_cat_id=" + parent_cat_id + "&per_page=" + per_page + "&page=" +
                        page + "");
                    if (response.data) {
                        $('.totalItem').text(response.data.total)
                        total_page = response.data.total_page
                        $('.loading').hide();
                        if (total_page == page) {
                            $('.loadMoreText').hide();
                        } else {
                            $('.loadMoreText').show();
                        }
                        if (page == 1) {
                            $('#resultDiv').html(response.data.html)

                        } else {
                            $('#resultDiv').append(response.data.html)

                        }
                    }

                } catch (error) {
                    console.error(error.response.data);
                }

            }
        }

        $('.service-parent-category').on('click', '.item', function() {
            // alert('poikk');
            $('.service-parent-category .item').removeClass('active')
            $(this).addClass('active')

            parent_cat_id = $(this).data('id')
            category_id = 'all';

            page = 0 //reset page
            getAjaxPosts()

            if (parent_cat_id != 'all') {
                axios.get("/category/get-subcategory/" + parent_cat_id)
                    .then(function(response) {
                        // handle success
                        if (response.data.length > 0) {
                            var html =
                                '<li class="item active border-end" data-id="all"><p class="m-0">@lang('All')</p> </li>';
                            for (let index = 0; index < response.data.length; index++) {

                                html += '<li class="item border-end" data-id="' + response.data[index]['id'] +
                                    '"><p class="m-0">' + response.data[index]['name'] + '</p> </li>';

                            }
                            $('.service-sub-category').html(html)
                        } else {
                            $('.service-sub-category').html('')
                        }
                    })
            } else {
                $('.service-sub-category').html('')
            }

        })

        $('.service-sub-category').on('click', '.item', function() {
            $('.service-sub-category .item').removeClass('active')
            $(this).addClass('active')
            category_id = $(this).data('id')
            page = 0 //reset page
            getAjaxPosts()
        })

        $('.loadMoreText').click(function() {
            $(this).hide()
            getAjaxPosts()
        })

        //load more data when scroll down
        $(window).scroll(function() {
            if (total_page > page) {
                if ($(window).scrollTop() + $(window).height() >= $(document).height() - 1080) {
                    getAjaxPosts()
                }
            }
        });

        /*

            $('select[name="parent_cat_id"]').on('change', function() {
                var parent_id = $(this).val();
                $.ajax({
                    type: "GET",
                    url: "{{ url('category/get-subcategory') }}" + '/' + parent_id,
                data: {},
                success: function(res) {
                    var options = "<option>{{ __('Select a category') }}</option>";

                    if (res.length > 0) {
                        for (let index = 0; index < res.length; index++) {
                            const id = res[index]['id'];
                            const name = res[index]['name'];
                            options += '<option value="' + id + '">' + name + '</option>'
                        }
                    } else {
                        options = "<option>{{ __('No Category Found') }}</option>"
                    }

                    $('select[name="category_id"]').html(options);
                }
            });
        })

        */

        function updateCartInfo() {

            var booking_date = $('#booking_date_id').val();
            var employee_id = $('#employeeSelect').val();
            var booking_start_time = $('input[name="booking_start_time"]:checked').val();
            var partner_id = "{{ $user->id }}";
            //alert("PartnerID : " +  partner_id  +" Date :" + booking_date +" EmployeeId :" +  employee_id + "Booking Time: " + booking_start_time);

            // send backend save request
            axios.post('/cart/update_booking', {
                    // cart_id: cart_id,
                    booking_date: booking_date,
                    employee_id: employee_id,
                    booking_start_time: booking_start_time,
                })
                .then(function(response) {
                    console.log(response);
                })
                .catch(function(error) {
                    console.log(error);
                });
        }


        function updateCart(userid = null) {
            if (userid == null) {
                updateCartInfo();
            }
        }
    </script>
@endpush
