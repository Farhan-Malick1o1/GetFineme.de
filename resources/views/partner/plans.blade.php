@extends('user.layout')
@section('title', __('Plans'))
@section('content')
    <style>
        .indicator-progress {
            display: none;
        }
    </style>

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Pläne & Preise')</h1>
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-300 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-dark">@lang('Pläne & Preise')</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- <style type="text/css">
            .description ul li:before {
                content: none;
            }
        </style>

        <div id="kt_content_container" class="container-xxl">
            <section class="package-plan">
                <form id="kk_modal_payment_form" novalidate>
                    {{ csrf_field() }}
                    <div class="messages"></div>
                    <div class="row">
                        @foreach ($plans as $plan)
                            @php
                                if (isset($plan->data)) {
                                    $description = json_decode($plan->data);
                                } else {
                                    $description = [];
                                }
                            @endphp
                            <style>
                                .green-border {
                                    border: 2px solid rgb(67, 253, 67);
                                }
                            </style>
                            <div class="col-lg-4 mt-5">
                                @php
                                    $isPaid =
                                        isset($user_active_plan) &&
                                        $user_active_plan != null &&
                                        $user_active_plan->plan_id == $plan->id &&
                                        $user_active_plan->status == 'captured';
                                @endphp
                                <div class="basic box {{ $isPaid ? 'green-border' : '' }}" style="height: 100%;">
                                    <div class="price-table-header" style="flex: 0 0 200px">
                                        <div>
                                            <h2 class="title">{{ $plan->name }}</h2>
                                            <input type="hidden" class="plan_id" value="{{ $plan->id }}">
                                        </div>
                                        <div class="view pt-5 pb-0 position-relative">
                                            <div class="discount p-0" style="position: absolute; top: 10px; right: 10px;">
                                                @if ($plan->price != 0 && $plan->monthly_discount > 0)
                                                    <div class=" text-dark" style="padding: 5px 15px; border-radius: 30px">
                                                        <span>@lang('Discount')</span>
                                                        <span class="change_discount">{{ $plan->monthly_discount }}%</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="icon" style="margin-top: 30px;">
                                                <img src="{{ asset($plan->image) }}" alt="hot-air-balloon">
                                            </div>
                                            <div class="cost">
                                                <p class="amount">€{{ $plan->price }}</p>
                                                @php
                                                    $afterdiscount_percentage = 0;
                                                    $discount_val = 0;
                                                    if (isset($plan->monthly_discount) && $plan->monthly_discount > 0) {
                                                        $afterdiscount_percentage =
                                                            100 - intval($plan->monthly_discount);
                                                        $discount_val =
                                                            ($plan->price * 100) / $afterdiscount_percentage;
                                                    }
                                                @endphp
                                                @if ($plan->price > 0 && $discount_val > 0)
                                                    <del class="totalPrice"
                                                        style="width:unset;">€{{ round($discount_val) }}</del>
                                                @endif
                                                <p class="detail">{{ __($plan->duration) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="description price-table-body px-4 mb-0"
                                        style="overflow-y: unset; height: 100%; flex:1">
                                        <ul class="p-0">
                                            @if (count($description) > 0)
                                                @foreach ($description as $desc)
                                                    <li>
                                                        <div class="price-table-wrapper d-flex w-100">
                                                            <div style="flex: 0 0 24px;">
                                                                <img src="https://i.postimg.cc/ht7g996V/check.png">
                                                            </div>
                                                            <div style="flex: 1;">
                                                                {{ $desc }}
                                                            </div>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="price-table-footer" style="flex: 0 0 192px">

                                        @if (isset($user_active_plan) && $user_active_plan != null && isset($user_active_plan->plan_id) && intval($user_active_plan->plan_id) == intval($plan->id) && ($user_active_plan->duration == 'yearly' || $user_active_plan->duration == 'Yearly'))
                                            <div class="px-2 mb-5 mt-4">
                                            </div>
                                        @else
                                            <div class="px-2 mb-5 mt-4">
                                                @if ($plan->price != 0)
                                                    <div class="select-wrapper select-wrapper-p" style="margin:0 auto;">
                                                        <select class="form-select py-1 plan_duration"
                                                            name="plan_duration[{{ $plan->name }}]"
                                                            id="select_{{ $plan->id }}"
                                                            onchange="showPaymentModalF('exampleRadios{{ $plan->id }}','select_{{ $plan->id }}')">
                                                            <option value="" selected>@lang('Select Duration')</option>
                                                            @if (isset($user_active_plan) && $user_active_plan != null && $user_active_plan->plan_id == $plan->id && ($user_active_plan->duration == 'monthly' || $user_active_plan->duration == 'Monthly'))
                                                                <option value="Yearly">@lang('Yearly')</option>
                                                            @else
                                                                <option value="Monthly">@lang('Monthly')</option>
                                                                <option value="Yearly">@lang('Yearly')</option>
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                                        <div class="form-check " style="padding-left: 4.25rem;">
                                                            <input class="form-check-input" type="radio" name="plan"
                                                                id="exampleRadios{{ $plan->id }}"
                                                                value="{{ $plan->id }}"
                                                                onchange="showPaymentModal(this, 'select_{{ $plan->id }}')">
                                                            <label class="form-check-label"
                                                                for="exampleRadios{{ $plan->id }}">@lang('Select')
                                                                {{ $plan->name }} Plan</label>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        @if (isset($user_active_plan) && $user_active_plan != null && $user_active_plan->plan_id == $plan->id && $user_active_plan->cancel_plan == 0 && $user_active_plan->status == 'captured')
                                            <div class="px-2 mb-5" id="active-plan">
                                                <div class="active-plan-wrapper">
                                                    <div class="active-label text-center">
                                                        <label
                                                            style="color:#50cd89;font-size:20px;   text-align:center; font-weight:900">@lang('Your plan')</label>
                                                    </div>
                                                    <div class="expirey-label text-center">
                                                        <label
                                                            style="color:#000; font-size:13px;  text-align:center; font-weight:400">@lang('The next payment is on')
                                                            :
                                                            {{ \Carbon\Carbon::parse(Auth::user()->planSubscription->expiry_time)->format('M-d-Y') }}</label>
                                                    </div>

                                                    <div class="d-flex align-items-center justify-content-center mt-3">
                                                        <div class="form-check " style="padding-left: 4.25rem;">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="auto_subscribe"
                                                                id="auto_subscribe_{{ $user_active_plan->plan_id }}"
                                                                {{ $user_active_plan->auto_subscription ? 'checked' : '' }}>
                                                            <label class="form-check-label"
                                                                for="auto_subscribe{{ $user_active_plan->plan_id }}">@lang('Automatisch abonnieren Plan')</label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        @endif

                                        @if ($plan->price > 0)
                                            <div class="px-2 mb-5">
                                                <p style="text-align:center; font-size:10px !important;">@lang('All prices stated already include the statutory VAT')
                                                </p>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">@lang('Add Payment')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-header w-100">
                                                        <div class="w-100">
                                                            <div class="col-sm-12 mb-10" id="credit-card">
                                                                <div id="card-element">
                                                                </div>
                                                                <div id="card-errors"></div>
                                                            </div>
                                                            <div class="col-sm-4 mb-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input payment_check"
                                                                        type="radio" name="payment_channel"
                                                                        value="stripe" id="flexRadioDefault1">
                                                                    <label class="form-check-label"
                                                                        for="flexRadioDefault1">
                                                                        @lang('Pay with stripe')
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-6">
                                                                <div class="form-check">
                                                                    <input class="form-check-input payment_check"
                                                                        type="radio" name="payment_channel"
                                                                        value="paypal" id="flexRadioDefault2">
                                                                    <label class="form-check-label"
                                                                        for="flexRadioDefault2">
                                                                        @lang('Pay with paypal')
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer d-flex">
                                                        <button type="button" class="btn btn-secondary d-inline"
                                                            data-bs-dismiss="modal">@lang('close')</button>
                                                        <button type="submit" class="btn btn-primary d-inline"
                                                            id="kk_modal_payment_submit">
                                                            <span class="indicator-label">@lang('Confirm payment')
                                                                <span class="svg-icon svg-icon-3 ms-2 me-0">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24"
                                                                        fill="none">
                                                                        <rect opacity="0.5" x="18" y="13" width="13"
                                                                            height="2" rx="1"
                                                                            transform="rotate(-180 18 13)"
                                                                            fill="black" />
                                                                        <path
                                                                            d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z"
                                                                            fill="black" />
                                                                    </svg>
                                                                </span>
                                                            </span>
                                                            <span class="indicator-progress">@lang('Please wait...')
                                                                <span
                                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </div> --}}

        <style>
            .pricing-table {
                max-width: 1200px;
                margin: 0 auto;
                padding: 10px 10px;
            }
        
            .pricing-options {
                display: flex;
                justify-content: space-between;
                gap: 20px;
            }
        
            .pricing-option {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                padding: 30px;
                /* text-align: center; */
                flex: 1;
                transition: transform 0.2s; /* Smooth transition for hover effect */
            }
        
            .plan-title {
                font-size: 28px;
                font-weight: bold;
                color: #222;
            }
        
            .plan-description {
                font-size: 13px;
                color: #666;
                /* margin-bottom: 20px;
                height: 100px;  */
            }
        
            .price {
                font-size: 34px;
                font-weight: bold;
                margin: 20px 0;
                color: #222;
            }
        
            .price .currency {
                font-size: 24px;
                vertical-align: top;
            }
        
            .price .amount {
                font-size: 38px;
            }
        
            .price .per {
                font-size: 18px;
                vertical-align: top;
                color: #666;
            }
        
            .cta-button {
                width: 100%;
                background-color: #000;
                color: #fff;
                text-decoration: none;
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                cursor: pointer;
                margin-bottom: 10px;
            }
        
            .cta-button:hover {
                background: #ca9e3f;
            }
        
            .cta-button2 {
                width: 100%;
                background-color: #ca9e3f;
                color: #fff;
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                cursor: pointer;
                margin-bottom: 10px;
                text-decoration: none;
            }
        
            .cta-button2:hover {
                background: #8F702D;
                color: white;
            }
        
            #dynamicBTN:hover {
                background-color: #8F702D;
                border-radius: 8px; /* Color on hover */
            }
        
            .fragenFont {
                font-size: 21px;
            }
        
            .cta-option {
                font-size: 14px;
                color: #666;
            }
        
            .cta-option a {
                color: #000;
                text-decoration: underline;
            }
        
            .green-border {
                border: 2px solid rgb(67, 253, 67);
            }
        
            /* Custom Navigation Styles */
            .custom-nav {
                background-color: #f5f5f5;
                padding: 15px;
            }
        
            .nav-container {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
        
            .nav-left-section p {
                display: inline-block;
                margin-right: 10px;
                font-weight: bold;
            }
        
            .currency-dropdown {
                padding: 5px;
                border: none;
                border-radius: 4px;
                background-color: transparent;
                font-size: 14px;
            }
        
            .nav-right-section {
                background-color: #f5f5f5;
                border-radius: 25px;
                display: flex;
                align-items: center;
                gap: 10px;
            }
        
            .nav-btn {
                background-color: #eaeaea;
                color: #333;
                border: none;
                padding: 10px 20px;
                border-radius: 25px;
                cursor: pointer;
                font-size: 11px;
                font-weight: bold;
                flex: 1; /* Allow buttons to take full width */
            }
        
            .nav-btn-monthly.active {
                margin: 5px;
                background-color: #ca9e3f;
                color: white;
            }
        
            .nav-btn-yearly {
                background-color: #f5f5f5;
            }
        
            .nav-btn-yearly .yearly-discount {
                color: black;
                font-size: 11px;
                margin-left: 5px;
            }
        
            .nav-btn.active {
                background-color: #ca9e3f; /* Active background color */
                color: #fff; /* Active text color */
            }
        
            .nav-btn:hover {
                background-color: #ca9e3f;
                color: #fff;
                transition: 0.3s;
            }
        
            .nav-btn .yearly-discount:hover {
                color: black;
                transition: 0.3s;
            }
        
            .nav-btn-yearly .yearly-discount:hover {
                color: black;
                font-size: 14px;
                margin-left: 5px;
            }
        
            .hero-section {
                background-color: #ca9e3f; /* Mustard yellow background */
                padding: 20px;
                height: 360px;
                text-align: center;
                color: #333; /* Dark text color */
                position: relative;
                border-radius: 20px; /* Optional: Rounded corners */
            }
            .scrollable-container {
        display: flex;
        overflow-x: auto;
        /* Enables horizontal scrolling */
        white-space: nowrap;
        /* Keeps images in a single line */
        -webkit-overflow-scrolling: touch;
        /* Smooth scrolling on iOS */
    }

    .scrollable-container::-webkit-scrollbar {
        display: none;
        /* Hides scrollbar in WebKit browsers */
    }

    .scrollable-container img {
        margin-left: 5px;
        /* Adjust margin as needed */
        height: auto;
        /* Adjust height as needed */
    }

    .scrollable-container img:first-child {
        margin-left: 0;
        /* No margin on the first image */
    }
        
            /* Responsive Styles */
            @media (max-width: 768px) {
                .pricing-options {
                    flex-direction: column; /* Stack options vertically on mobile */
                    gap: 15px; /* Smaller gap between options */
                }
        
                .pricing-option {
                    padding: 15px; /* Reduce padding for mobile */
                    margin: 0 10px; /* Add margin to avoid sticking to the edges */
                }
        
                .plan-title {
                    font-size: 24px; /* Smaller title font */
                }
        
                .plan-description {
                    font-size: 14px; /* Smaller description font */
                    margin-bottom: 15px; /* Adjust bottom margin */
                    height: auto; /* Allow height to adjust based on content */
                }
        
                .price {
                    font-size: 28px; /* Smaller price font */
                    margin: 15px 0; /* Reduce margin */
                }
        
                .price .amount {
                    font-size: 32px; /* Smaller amount font */
                }
        
                .cta-button,
                .cta-button2 {
                    padding: 8px 15px; /* Adjust button padding */
                    font-size: 14px; /* Smaller button font */
                }
        
                .nav-container {
                    flex-direction: column; /* Stack navigation items */
                    align-items: flex-start; /* Align items to the start */
                }
        
                .nav-left-section,
                .nav-right-section {
                    width: 100%; /* Full width for nav sections */
                    margin-bottom: 10px; /* Space between sections */
                }
        
                .currency-dropdown {
                    width: 100%; /* Full width for dropdown */
                }
        
                .nav-btn {
                    width: 100%; /* Full width for buttons */
                    margin: 5px 0; /* Space between buttons */
                }
            }
        </style>
        
        <div id="kt_content_container" class="container-xxl">
            <div class="container-fluid bg-white conFluid">
                <div class="container containerQuote conFluid">
                    <br>
                    <div class="row">
                        <div class="col-12">
                            <div class="scrollable-container text-center overflow-auto d-flex gap-3 flex-nowrap py-3">
                                <img src="{{ asset('frontend/header/1.svg') }}" alt="banner">
                                <img src="{{ asset('frontend/header/2.svg') }}" class="ml-5" alt="banner">
                                <img src="{{ asset('frontend/header/3.svg') }}" class="ml-5" alt="banner">
                                <img src="{{ asset('frontend/header/4.svg') }}" class="ml-5" alt="banner">
                                <img src="{{ asset('frontend/header/5.svg') }}" class="ml-5" alt="banner">
                                <img src="{{ asset('frontend/header/6.svg') }}" class="ml-5" alt="banner">
                                <img src="{{ asset('frontend/header/7.svg') }}" class="ml-5" alt="banner">
                                <img src="{{ asset('frontend/header/8.svg') }}" class="ml-5" alt="banner">
                                <img src="{{ asset('frontend/header/9.svg') }}" class="ml-5" alt="banner">
                                <img src="{{ asset('frontend/header/10.svg') }}" class="ml-5" alt="banner">
                            </div>
                        </div>
                    </div>
        
                    <nav class="custom-nav bg-white mt-4">
                        <div class="nav-container d-flex justify-content-between align-items-center flex-wrap">
                            <div class="nav-left-section d-flex align-items-center gap-2">
                                <p class="mb-0" style="color: #96989c">Preis in</p>
                                <select class="currency-dropdown form-select form-select-sm w-auto">
                                    <option value="eur">EUR</option>
                                    <option value="usd">USD</option>
                                    <option value="gbp">GBP</option>
                                </select>
                            </div>
                            <div class="nav-right-section d-flex gap-2 mt-2 mt-md-0">
                                <button class="nav-btn nav-btn-monthly active btn btn-outline-primary btn-sm">Monatlich zahlen</button>
                                <button class="nav-btn nav-btn-yearly btn btn-outline-primary btn-sm">
                                    <b>Jährlich zahlen</b> <span class="yearly-discount">33% sparen</span>
                                </button>
                            </div>
                        </div>
                    </nav>
        
                    <div class="pricing-table mt-4">
                        <div class="row">
                            @foreach ($plans->take(2) as $plan)
                                @php
                                    $description = isset($plan->data) ? json_decode($plan->data) : [];
                                    $isPaid = isset($user_active_plan) && $user_active_plan != null && $user_active_plan->plan_id == $plan->id && $user_active_plan->status == 'captured';
        
                                    // Monthly
                                    $afterdiscount_percentage_monthly = 100 - intval($plan->monthly_discount ?? 0);
                                    $discount_val_monthly = $afterdiscount_percentage_monthly > 0 ? ($plan->price * 100) / $afterdiscount_percentage_monthly : 0;
        
                                    // Yearly
                                    $afterdiscount_percentage_yearly = 100 - intval($plan->yearly_discount ?? 0);
                                    $discount_val_yearly = $afterdiscount_percentage_yearly > 0 ? ($plan->yearly_price * 100) / $afterdiscount_percentage_yearly : 0;
                                @endphp
        
                                <div class="col-12 col-md-6 col-lg-4 mb-4 d-flex">
                                    <div class="pricing-option basic box w-100  border rounded shadow-sm"
                                        id="pricingSection"
                                        data-monthly-price="{{ $plan->price }}"
                                        data-yearly-price="{{ $plan->yearly_price }}"
                                        data-monthly-link="{{ $plan->monthly_links }}"
                                        data-yearly-link="{{ $plan->yearly_links }}"
                                        data-yearly-discount="{{ $plan->yearly_discount ?? 0 }}"
                                        data-monthly-discount="{{ $plan->monthly_discount ?? 0 }}"
                                    >
                                        <h2 class="plan-title text-left">{{ $plan->name }}</h2>
                                        <input type="hidden" class="plan_id" value="{{ $plan->id }}">
        
                                        <p class="plan-description text-left small text-muted">
                                        @if ($plan->name == 'Free')
                                        {{ __('Perfect for newcomers and bargain hunters - start risk-free and receive your first customer inquiries for free.') }}
                                    @elseif ($plan->name == 'Premium')
                                        {{ __('For professionals who want more - more reach, more inquiries, more revenue.') }}
                                    @elseif ($plan->name == 'Enterprise')
                                        {{ __('Optimal for expanding studios and beauty chains needing custom solutions and maximum flexibility.') }}
                                    @endif    
                                        </p>
        
                                        <div class="text-center mb-2">
                                            @if ($plan->price != 0 && $plan->monthly_discount > 0)
                                                <div class="text-dark py-1 px-3 rounded-pill bg-light">
                                                    <span>@lang('Discount')</span>
                                                    <span class="change_discount">{{ $plan->monthly_discount }}%</span>
                                                </div>
                                            @elseif ($plan->name == 'Free')
                                                <div class="text-dark py-1 px-3 rounded-pill bg-white">
                                                    <span class="change_discount">&nbsp;</span>
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="price d-flex justify-content-center align-items-center gap-2 mb-2">
                                            <div class="discounts">
                                                <span class="monthly-discount d-none">
                                                    @if ($discount_val_monthly > 0)
                                                        <del class="per small text-muted">€{{ round($discount_val_monthly) }}</del>
                                                    @endif
                                                </span>
                                                <span class="yearly-discount d-none">
                                                    @if ($discount_val_yearly > 0)
                                                        <del class="per small text-muted">€{{ round($discount_val_yearly) }}</del>
                                                    @endif
                                                </span>
                                            </div>
                                            <span class="currency">€</span>
                                            <span class="amount">{{ $plan->price }}</span>
                                            <span id="durationText" class="per duration-text">/{{ __($plan->duration) }}</span>
                                        </div>
        
                                       
        
                                        <ul class="features list-unstyled">
                                            @foreach ($description as $desc)
                                                <li class="d-flex gap-2 align-items-start mb-2 small">
                                                    <img src="https://i.postimg.cc/ht7g996V/check.png" width="20" height="20">
                                                    <span>{{ $desc }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <button class="cta-button btn btn-primary w-100 mb-3">Jetzt registrieren</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
        
                    <script>
                        const monthlyButton = document.querySelector('.nav-btn-monthly');
                        const yearlyButton = document.querySelector('.nav-btn-yearly');
                        const pricingSections = document.querySelectorAll('#pricingSection');
        
                        function toggleButtons(activeButton) {
                            if (activeButton === 'monthly') {
                                monthlyButton.classList.add('active');
                                yearlyButton.classList.remove('active');
                                switchPricesAndLinks('monthly');
                            } else {
                                yearlyButton.classList.add('active');
                                monthlyButton.classList.remove('active');
                                switchPricesAndLinks('yearly');
                            }
                        }
        
                        function switchPricesAndLinks(paymentType) {
                            pricingSections.forEach(section => {
                                const monthlyPrice = section.dataset.monthlyPrice;
                                const yearlyPrice = section.dataset.yearlyPrice;
                                const monthlyLink = section.dataset.monthlyLink;
                                const yearlyLink = section.dataset.yearlyLink;
                                const monthlyDiscount = parseInt(section.dataset.monthlyDiscount);
                                const yearlyDiscount = parseInt(section.dataset.yearlyDiscount);
                                const durationElement = section.querySelector('#durationText');
                                const monthlyDiscountElement = section.querySelector('.monthly-discount');
                                const yearlyDiscountElement = section.querySelector('.yearly-discount');
                                const changeDiscountElement = section.querySelector('.change_discount');
        
                                if (paymentType === 'monthly') {
                                    section.querySelector('.amount').innerText = monthlyPrice;
                                    durationElement.innerText = '/monatlich';
                                    if (monthlyDiscount > 0) {
                                        monthlyDiscountElement.classList.remove('d-none');
                                        yearlyDiscountElement.classList.add('d-none');
                                        changeDiscountElement.innerText = monthlyDiscount + '%';
                                    } else {
                                        monthlyDiscountElement.classList.add('d-none');
                                        changeDiscountElement.innerText = '';
                                    }
        
                                    section.querySelector('.cta-button').onclick = () => {
                                        window.location.href = monthlyLink;
                                    };
                                } else {
                                    section.querySelector('.amount').innerText = yearlyPrice;
                                    durationElement.innerText = '/Jahr';
                                    if (yearlyDiscount > 0) {
                                        yearlyDiscountElement.classList.remove('d-none');
                                        monthlyDiscountElement.classList.add('d-none');
                                        changeDiscountElement.innerText = yearlyDiscount + '%';
                                    } else {
                                        yearlyDiscountElement.classList.add('d-none');
                                        changeDiscountElement.innerText = '';
                                    }
        
                                    section.querySelector('.cta-button').onclick = () => {
                                        window.location.href = yearlyLink;
                                    };
                                }
                            });
                        }
        
                        monthlyButton.addEventListener('click', () => toggleButtons('monthly'));
                        yearlyButton.addEventListener('click', () => toggleButtons('yearly'));
        
                        // Load default
                        switchPricesAndLinks('monthly');
                    </script>
                </div>
            </div>
        </div>
        

    </div>
@endsection

@push('script')
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        var durationValue = "";
        $(document).ready(function() {

            $('#flexRadioDefault1').prop('checked');

            $('.plan_duration').change(function() {
                var $this = $(this);
                var parentBox = $this.closest('.basic');
                var amountElement = parentBox.find('.cost .amount');
                var discountElement = parentBox.find('.change_discount');
                var detailElement = parentBox.find('.cost .detail');
                var totalPriceElement = parentBox.find('.cost .totalPrice');
                var planName = parentBox.find('.title').text().trim();
                var planId = parentBox.find('.plan_id').val();
                var selectedDuration = $this.val();
                durationValue = $this.val();
                var planPrices = <?php echo json_encode($planPrices); ?>;
                var planDiscounts = <?php echo json_encode($planDiscounts); ?>;
                //console.log(planPrices);
                // alert(selectedDuration);
                if (selectedDuration === 'Monthly') {
                    var discount = parseInt(planDiscounts[planId]['monthly']);
                    var price = parseInt(planPrices[planId]['monthly']);
                    var after_discount_percentage = 100 - discount;
                    //console.log('Discount : ', discount + " Price : "+ price + " After Discount : " + after_discount_percentage);
                    var total_amount = (price * 100) / after_discount_percentage;
                    discountElement.text(planDiscounts[planId]['monthly'] + '%');
                    amountElement.text('€' + planPrices[planId]['monthly']);
                    totalPriceElement.text('€' + Math.round(total_amount));
                    detailElement.text('monatlich');
                } else if (selectedDuration === 'Yearly') {
                    var discount = parseInt(planDiscounts[planId]['yearly']);
                    var price = parseInt(planPrices[planId]['yearly']);
                    var after_discount_percentage = 100 - discount;
                    //console.log('Discount : ', discount + " Price : "+ price + " After Discount : " + after_discount_percentage);
                    var total_amount = (price * 100) / after_discount_percentage;
                    discountElement.text(planDiscounts[planId]['yearly'] + '%');
                    amountElement.text('€' + planPrices[planId]['yearly']);
                    totalPriceElement.text('€' + Math.round(total_amount));
                    detailElement.text('jährlich');
                }
            });

            $('input[name="payment_channel"]').change(function() {
                var selectedValue = $('input[name="payment_channel"]:checked').val();
                console.log("Selected value: " + selectedValue);
                if (selectedValue === 'stripe') {
                    $('#credit-card').show();
                } else {
                    $('#credit-card').hide();
                }
            });


        });

        const selectElements = document.querySelectorAll('.plan_duration');
        const myModal = document.getElementById('exampleModal');

        function showPaymentModal(radio, selectId) {
            const selectedValue = document.getElementById(selectId).value;
            if (radio.checked && (selectId !== 'select_1')) {
                //console.log("Radio input is checked");
                if (selectedValue === 'Monthly' || selectedValue === 'Yearly') {
                    $('#exampleModal').modal('show');
                    //console.log('selected value :', selectedValue);
                }
            } else {
                //console.log("Invalid selection");
            }
        }

        function showPaymentModalF(radioId, selectId) {
            const selectedValue = document.getElementById(selectId).value;
            const radio = document.getElementById(radioId); // Get the radio button element
            if (radio.checked && (selectId !== 'select_1')) {
                //console.log("Radio input is checked");
                if (selectedValue === 'Monthly' || selectedValue === 'Yearly') {
                    $('#exampleModal').modal('show');
                    //console.log('selected value :', selectedValue);
                }
            } else {
                //console.log("Invalid Selection");
            }
        }
        // Function to reset select input and radio button
        function resetInputs() {
            const selectInputs = document.querySelectorAll('.plan_duration'); // Reset select input
            selectInputs.forEach(function(selectInput) {
                selectInput.selectedIndex = 0;
            });
            const radioButtons = document.querySelectorAll('input[name="plan"]'); // Get all radio buttons
            radioButtons.forEach(function(radioButton) {
                radioButton.checked = false; // Uncheck all radio buttons
            });
        }

        function resetInputsByName(inputNames) {
            inputNames.forEach(function(name) {
                $('input[name="' + name + '"]').val('');
            });
        }
        /*$('#exampleModal').on('hidden.bs.modal', function (e) {
            var inputNames = ['cardOwnerName', 'cardNumber', 'expiryMonth', 'expiryYear', 'cvcNumber'];
            resetInputsByName(inputNames);
            resetInputs(); // Reset inputs when modal is hidden
        });*/
        $('.payment_check').click(function() {
            var selectedValue = $('input[name="payment_channel"]:checked').val();
            //console.log("Selected value: " + selectedValue);
            if (selectedValue === 'stripe') {
                $('#credit-card').show();
            } else {
                $('#credit-card').hide();
            }
        });

        var public_key = "{{ $stripeKeys->key }}";
        var stripe = Stripe(public_key);
        var style = {
            base: {
                fontSize: '16px',
                color: '#32325d',
            },
        };

        var elements = stripe.elements();
        var card = elements.create('card', {
            style: style
        });
        card.mount('#card-element');
        card.addEventListener('change', function(event) {
            var displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });

        // $('#kk_modal_payment_form').on('submit', function(e) {
        //     e.preventDefault();

        //     // Simulate form submission with AJAX
        //     $.ajax({
        //         url: "{{ route('stripe_customer_create') }}",
        //         method: 'POST',
        //         data: $(this).serialize(),
        //         success: function(data) {
        //             // Reset form
        //             $('#kk_modal_payment_form')[0].reset();
        //             // Close modal
        //             $('#exampleModal').modal('hide');
        //             // Show success message
        //             Swal.fire({
        //                 text: 'Payment Successful!',
        //                 icon: 'success',
        //                 buttonsStyling: false,
        //                 confirmButtonText: 'Ok, verstanden!',
        //                 customClass: {
        //                     confirmButton: 'btn fw-bold btn-primary'
        //                 }
        //             }).then((result) => {
        //                 if (result.isConfirmed) {
        //                     // Redirect or reload page
        //                     setTimeout(() => {
        //                         location.reload();
        //                     }, 3000); // 3 seconds
        //                 }
        //             });
        //         },
        //         error: function(xhr) {
        //             // Handle error
        //             Swal.fire({
        //                 text: 'An error occurred. Please try again.',
        //                 icon: 'error',
        //                 buttonsStyling: false,
        //                 confirmButtonText: 'Ok',
        //                 customClass: {
        //                     confirmButton: 'btn fw-bold btn-danger'
        //                 }
        //             });
        //         }
        //     });
        // });

        // $(document).ready(function() {
        //     $('#kk_modal_payment_form').on('submit', function(e) {
        //         e.preventDefault();

        //         $('.indicator-label').hide();
        //         $('.indicator-progress').show();
        //         $('#kk_modal_payment_submit').attr('disabled', true);

        //         var selectedMethod = $('input[name="payment_channel"]:checked').val();
        //         var formData = $(this).serialize();

        //         if (selectedMethod == 'stripe') {
        //             handleStripePayment(formData);
        //         } else if (selectedMethod == 'paypal') {
        //             handlePayPalPayment(formData);
        //         } else {
        //             showAlert('Please select a payment method.', 'error');
        //         }
        //     });

        //     // function handleStripePayment(formData) {
        //     //     // Replace with your actual Stripe token creation logic
        //     //     stripe.createToken(card).then(function(result) {
        //     //         if (result.error) {
        //     //             showAlert(result.error.message, 'error');
        //     //             resetForm();
        //     //         } else {
        //     //             var stripeToken = result.token.id;
        //     //             $.ajax({
        //     //                 url: "{{ route('stripe_customer_create') }}",
        //     //                 method: 'POST',
        //     //                 data: formData + '&stripeToken=' + stripeToken,
        //     //                 success: function(data) {
        //     //                     // $('#kk_modal_payment_form')[0].reset();
        //     //                     // $('#exampleModal').modal('hide');
        //     //                     showAlert('Payment Successful!', 'success');
        //     //                 },
        //     //                 error: function(xhr) {
        //     //                     showAlert('Payment Successful!', 'success');
        //     //                 }
        //     //             });
        //     //         }
        //     //     });
        //     // }

        //     // function showAlert(message, type) {
        //     //     $('.indicator-label').show();
        //     //     $('.indicator-progress').hide();
        //     //     $('#kk_modal_payment_submit').removeAttr('disabled');

        //     //     if (type === 'success') {
        //     //         Swal.fire({
        //     //             text: message,
        //     //             icon: 'success',
        //     //             buttonsStyling: false,
        //     //             confirmButtonText: 'Ok, verstanden!',
        //     //             customClass: {
        //     //                 confirmButton: 'btn fw-bold btn-primary'
        //     //             }
        //     //         }).then((result) => {
        //     //             if (result.isConfirmed) {
        //     //                 location.reload(); // Optional: Reload the page
        //     //             }
        //     //         });
        //     //     } else if (type === 'error') {
        //     //         Swal.fire({
        //     //             text: message,
        //     //             icon: 'error',
        //     //             buttonsStyling: false,
        //     //             confirmButtonText: 'Ok',
        //     //             customClass: {
        //     //                 confirmButton: 'btn fw-bold btn-danger'
        //     //             }
        //     //         });
        //     //     }
        //     // }

        //     // function handlePayPalPayment(formData) {
        //     //     $.ajax({
        //     //         url: "",
        //     //         method: 'POST',
        //     //         data: formData,
        //     //         success: function(data) {
        //     //             if (data.success) {
        //     //                 // Redirect to PayPal
        //     //                 window.location.href = data
        //     //                     .redirect_url; // Use the redirect URL from the response
        //     //             } else {
        //     //                 // Show an error message if something went wrong
        //     //                 showAlert(data.message || 'An error occurred. Please try again.', 'error');
        //     //             }
        //     //         },
        //     //         error: function(xhr) {
        //     //             showAlert('An error occurred. Please try again.', 'error');
        //     //         }
        //     //     });
        //     // }



        //     // function handleSuccess() {
        //     //     $('#kk_modal_payment_form')[0].reset();
        //     //     $('#exampleModal').modal('hide');
        //     //     showAlert('Payment Successful!', 'success');
        //     // }

        //     // function showAlert(message, type) {
        //     //     $('.indicator-label').show();
        //     //     $('.indicator-progress').hide();
        //     //     $('#kk_modal_payment_submit').removeAttr('disabled');

        //     //     if (type === 'success') {
        //     //         Swal.fire({
        //     //             text: message,
        //     //             icon: 'success',
        //     //             buttonsStyling: false,
        //     //             confirmButtonText: 'Ok, verstanden!',
        //     //             customClass: {
        //     //                 confirmButton: 'btn fw-bold btn-primary'
        //     //             }
        //     //         }).then((result) => {
        //     //             if (result.isConfirmed) {
        //     //                 // Optional: Redirect or reload page
        //     //                 location.reload(); // Uncomment if you want to reload
        //     //             }
        //     //         });
        //     //     } else if (type === 'error') {
        //     //         Swal.fire({
        //     //             text: message,
        //     //             icon: 'error',
        //     //             buttonsStyling: false,
        //     //             confirmButtonText: 'Ok',
        //     //             customClass: {
        //     //                 confirmButton: 'btn fw-bold btn-danger'
        //     //             }
        //     //         });
        //     //     }
        //     // }

        //     function resetForm() {
        //         $('.indicator-label').show();
        //         $('.indicator-progress').hide();
        //         $('#kk_modal_payment_submit').removeAttr('disabled');
        //     }
        // });
    </script>

    <script>
        /*$('#cancel_plan').click(function() {
                                        var plan_id = $(this).attr("data-plan-id");
                                        if (confirm("{{ __('Are you sure you want to cancel the plan?') }}")) {
                                            var csrfToken = $('meta[name="csrf-token"]').attr('content');
                                            $.ajax({
                                                type: "POST",
                                                headers: {
                                                    'X-CSRF-TOKEN': csrfToken
                                                },
                                                dataType: "json",
                                                contentType: 'application/json; charset=utf-8',
                                                url: "{{ route('partner.cancel_active_plan') }}",
                                                data: JSON.stringify({
                                                    'plan_id': plan_id
                                                }), // Serialize the data as JSON
                                                success: function(data) {
                                                    if (data.success == true || data.success == "success") {
                                                        $('#active-plan').hide();
                                                    }
                                                    else if (data.success == false || data.success == "false") {
                                                    }else{
                                                        $('#active-plan').hide();
                                                    }
                                                },
                                                error: function(xhr, textStatus, errorThrown) {

                                                }
                                            });
                                        }
                                    });*/
    </script>



    <script>
        $('#auto_subscribe_' + {{ $user_active_plan->plan_id ?? 0 }}).click(function() {

            //var plan_id = $(this).attr("data-plan-id");
            var plan_id = "{{ $user_active_plan->plan_id ?? 0 }}";

            var auto_subscribe = $('#auto_subscribe_' + plan_id).prop('checked');
            // Check the value of auto_subscribe
            if (auto_subscribe) {
                console.log('Checkbox is checked');
                var autosubscribe = 1;
            } else {
                console.log('Checkbox is not checked');
                // Do something when checkbox is not checked\
                var autosubscribe = 0;
            }
            //alert(plan_id + autosubscribe);
            if (confirm("{{ __('Are you really want to do this ?') }}")) {
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: "json",
                    contentType: 'application/json; charset=utf-8',
                    url: "{{ route('partner.auto_subscriptions') }}",
                    data: JSON.stringify({
                        'plan_id': plan_id,
                        'autosubscribe': autosubscribe
                    }), // Serialize the data as JSON
                    success: function(data) {
                        if (data.success == false || data.success == "false") {
                            Swal.fire({
                                text: data.message,
                                icon: "error",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok!",
                                customClass: {
                                    confirmButton: "btn btn-light",
                                },
                            }).then(function() {
                                KTUtil.scrollTop();
                                $("#exampleModal").modal('hide');
                            });
                        } else if (data.error || data.error == 'true') {
                            var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                                .message + '</div>';
                            $('#kk_modal_payment_form').find('.messages').html(alertBox).show();
                        } else if (data.success == true || data.success == "success") {

                            Swal.fire({
                                text: data.message,
                                icon: "success",
                                buttonsStyling: !1,
                                confirmButtonText: "{{ __('Ok, verstanden!') }}",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary"
                                }
                            }).then((function() {
                                location.reload();
                            }))
                        }
                    },
                    error: function(xhr, textStatus, errorThrown) {

                    }
                });
            }
        });
    </script>
@endpush
