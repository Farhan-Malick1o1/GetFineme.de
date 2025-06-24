@extends('user.layout')
@section('title', __('Create Booking'))
@section('content')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>

    <style>
        input[type=radio]:checked ~ .check {
            border: 5px solid #ca9e3f;
        }

        .service-item {
            cursor: pointer;
            padding: 20px
        }

        .service-item:hover {
            background: #edb60a24;
        }

        input[type=radio]:checked ~ .check::before {
            background: #ca9e3f;
        }

        input[type=radio]:checked ~ label {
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


        .width_img {
            padding: 10px;
            width: 265px;
            height: 265px;
            object-fit: cover;
            border-radius: 5%;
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
            max-height: 200px;
            overflow: auto;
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

        div#swal2-html-container {
            font-size: 14px !important;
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


    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div>
                    @include('includes.alerts')
                </div>
            </div>
        </div>
    </div>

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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Create Booking')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('partner/dashboard') }}"
                               class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Bookings')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->

                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Create Booking')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->
                <div class="d-flex align-items-center py-1">
                    <!--begin::Button-->
                    <a href="javascript:;" onClick="clearCart()" class="btn btn-sm btn-danger me-3">@lang('Clear Cart')</a>
                    <!--end::Button-->
                    <!--begin::Add product-->
{{--                    <a href="javascript:;" class="btn btn-sm btn-primary me-3" onclick="addNew()">@lang('Add Service')</a>--}}
                    <!--end::Add product-->
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->

        <style type="text/css">
            #services{
                background: #FFFEFE !important;
            }
        </style>

        {{-- main code --}}
        <div class="post d-flex flex-column-fluid mb-5" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-fluid">
                <!--begin::Contacts App- View Contact-->
                <!-- page service start  -->
                <div class="row g-7 justify-content-center">
                    <div class="col-md-10">
                        <!-- New Function For Filter Category As Partner Shop Page --->
                        <section id="services" class="shop_service bg-light">
                            <div class="container">
                                <h2 class="text-center font-w-5">@lang('All Services')</h2>

                                @if (count($parent_categories) > 0)
                                    <div class="row justify-content-center">
                                        <div class="col-12 col-lg-12">
                                            <ul class="nav y mt-4 service-category service-parent-category border overflow-auto d-flex justify-content-md-center">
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

{{--                                @else--}}
                                    {{--<div class="row justify-content-center">
                                        @lang('There is no active service found, Please add partner service')
                                    </div>--}}
                                @endif



                                <div class="row justify-content-center">
                                    <div class="col-12 col-lg-8">
                                        <ul class="nav y mt-2 mb-4 service-category service-sub-category border overflow-auto d-flex justify-content-md-center">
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
                        </section>
                    </div>
                </div>
                <!-- page services end  -->

                <div class="row g-7 justify-content-center">
                    <!--begin::Search-->
                   <!-- OLD For Filter Category As Partner Shop Page -->
            {{--
                   <div class="col-md-4">
                        <!--begin::Contacts-->
                        <div class="card card-flush" id="kt_contacts_list">
                            <!--begin::Card header-->
                            <div class="card-header p-3" id="kt_contacts_list_header">
                                <!--begin::Col-->
                                <div class="col-12 fv-row d-none">
                                    <select class="form-select form-select-solid" data-control="select2"
                                        data-hide-search="true" data-placeholder="@lang('Select a category')" name="parent_cat_id">
                                        <option value="">@lang('Select a category')...</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="help-block with-errors parent_cat_id-error"></div>
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-12 fv-row d-none">
                                    <select class="form-select form-select-solid" data-control="select2"
                                        data-hide-search="true" data-placeholder="@lang('Select a category')" name="category_id">
                                        <option value="">@lang('Select a category')</option>
                                    </select>
                                    <div class="help-block with-errors category_id-error"></div>
                                </div>
                                <!--end::Col-->


                                <div class="d-flex align-items-center position-relative w-100 m-0" autocomplete="off">
                                    <!--begin::Icon-->
                                    <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                    <span
                                        class="svg-icon svg-icon-3 svg-icon-gray-500 position-absolute top-50 ms-5 translate-middle-y">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546"
                                                height="2" rx="1" transform="rotate(45 17.0365 15.1223)"
                                                fill="currentColor"></rect>
                                            <path
                                                d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                                fill="currentColor"></path>
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                    <!--end::Icon-->
                                    <!--begin::Input-->
                                    <input type="text" class="form-control form-control-solid ps-13" name="search"
                                        value="" placeholder="@lang('Search Service')">
                                    <!--end::Input-->
                                </div>

                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body p-3" id="kt_contacts_list_body">
                                <!--begin::List-->
                                <div class="scroll-y me-n5 pe-5 h-500px h-xl-auto" data-kt-scroll="true">
                                    <h5>@lang('All Services')</h5>


                                    <div id="resultDiv" class="row justify-content-center"></div>

                                    <div class="loadMoreText row justify-content-center" style="display: none">
                                        <div class="col-8 col-md-6 text-center">
                                            <a href="javascript:;" class="btn btn-danger btn-sm ">@lang('Load more')</a>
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
                                <!--end::List-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::Contacts-->
                    </div>
                    <!--end::Search-->


                    --}}

                    <!-- End Old Function For Filter Category As Partner Shop Page --->

                    <!--begin::Content-->
                    <div class="col-md-10">
                        <div class="card card-flush pt-3">
                            <!--begin::Card body-->
                            <div class="card-body pt-3">

                                <div class="bg-white">
                                    <div class="border-bottom d-flex justify-content-between p-3">
                                        <h6 class="">@lang('My cart')</h6>
                                        <!--begin::Button-->
                                        <a href="javascript:;" onClick="clearCart()" class="btn btn-sm btn-danger me-3">@lang('Clear Cart')</a>
                                        <!--end::Button-->
                                    </div>

                                    <div class="cartItemDiv">
                                        @php
                                            $total_price = 0;
                                        @endphp
                                        @forelse ($cart_items as $item)
                                            @php
                                                $item = (object) $item;
                                                if($item->price > 0){
                                                    $total_price = $total_price + $item->price * $item->quantity;
                                                }
                                            @endphp
                                            <div id="product_{{ $item->product_id }}"
                                                class="d-flex justify-content-between my_cart pl-3 pr-3 border-bottom mt-2">
                                                <div class="d-flex">
                                                    <p class="d-flex flex-column">
                                                        <span class="text-dark font-w-7">{{ $item->name }} @if($item->price == 0) ({{ __("Price On-Demand") }}) @endif</span>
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
                                                        <button type="button"
                                                                class="input-group-text btn-product-up removeItem"
                                                                {{ $item->quantity == 1 ? 'disabled' : '' }} data-id="{{ $item->product_id }}"
                                                                data-price="{{ $item->price }}"><i
                                                                class="fas fa-minus"></i></button>
                                                        <input type="text"
                                                               class="form-control text-center form-product quantity_{{ $item->product_id }}"
                                                               type="number" name="quantity"
                                                               value="{{ $item->quantity }}">
                                                        <button type="button"
                                                                class="input-group-text btn-product-down addItem"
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
                                        <strong
                                            class="cart-total float-end">{{ App\Models\Setting::getOption('currency') }}
                                            <span
                                                class="cartTotalPrice">{{ number_format($total_price, 2, '.', '') }}</span>
                                        </strong>
                                        <input type="hidden" name="cartTotalPrice" value="{{ $total_price }}">
                                    </li>

                                </div>

                                <form action="{{ url('partner/pos/confirm')}}" method="post">
                                    @csrf
                                    <!--begin::Section-->
                                    <div class="mt-10">
                                        <!--begin::Title-->
                                        <h5 class="mb-4">@lang('Booking Date and time')
                                        </h5>
                                        <div class="separator separator-dashed"></div>
                                        <!--end::Title-->
                                        <!--begin::Details-->
                                        <div class="py-5">
                                            <div class="bg-white p-3">
                                                <div class="mb-3 mt-2">

                                                    @php
                                                        $username = '';
                                                        //dd($employee_user);
                                                    @endphp

                                                    <label for="select" class="form-label text-muted">@lang('Select employee')</label>

                                                    {{--

                                                        $dropdownOptions = [];
                                                        foreach ($employeesNew as $user) {
                                                            $dropdownOptions[$user->id] = $user->name; // Add user to dropdown
                                                            foreach ($user->employees as $employee) {
                                                            // Add employee names with user_info loaded
                                                                $dropdownOptions[$employee->id] = $user->name . " - " . $employee->user_info->name;
                                                            }
                                                        }

                                                    --}}

                                                    <select id="employeeSelect" class="form-control" name="employee_id">
                                                        {{--<option value="0" data-class="avatar" data-username=""
                                                                data-style="background-image: url('');">
                                                            {{ __('Any') }}</option>--}}

                                                        <option value="" data-class="avatar" data-username=""
                                                                data-style="background-image: url('');">
                                                            {{ __('Select employee') }}</option>

                                                        @php
                                                            $partner_username   =   $user->username;
                                                        @endphp
                                                        <option value="{{ $user->id }}"
                                                                data-username="{{ $partner_username }}"
                                                                data-class="avatar"
                                                                data-style="background-image: url('{{ asset($user->avatar) }}');"
                                                                selected> {{ __($user->name) }} ({{__('Owner')}})
                                                        </option>
                                                        @if(isset($partnerActivePlan) && $partnerActivePlan != null)
                                                            @forelse ($employees as $key=>$employee)
                                                                @php
                                                                    if ($key == 0) {
                                                                        $username = $employee->user_info->username;
                                                                    }
                                                                    //dd($employee->user_info);

                                                                @endphp
                                                                <option value="{{ $employee->user_info->id }}"
                                                                        data-class="avatar"
                                                                        data-username="{{ $employee->user_info->username }}"
                                                                        data-style="background-image: url('{{ asset($employee->user_info->avatar) }}');">
                                                                    {{ __($employee->user_info->name) }}</option>
                                                                @empty
                                                            @endforelse
                                                        @elseif (isset($employee_user) && $employee_user !=  null)

                                                            <option value="{{ $employee_user->id }}"
                                                                    data-username="{{ $employee_user->username ?? "" }}" data-class="avatar"
                                                                    data-style="background-image: url('{{ asset($employee_user->avatar) }}');"
                                                                    selected> {{ __($employee_user->name ?? "Employee") }}</option>
                                                        @endif
                                                    </select>
                                                    <a class="text-end employeeLink" target="_blank"
                                                       href="{{ url('profile/' . $partner_username) }}">@lang('View Employee Details')</a>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="datetime"
                                                           class="form-label text-muted">@lang('Your desired date and time')</label>
                                                    <!--begin::Input-->
                                                    <input class="form-control bg-white flatpickr-input"
                                                           id="search_date_id" name="booking_date"
                                                           placeholder="{{ __('Pick a start date') }}" type="text"
                                                           readonly="readonly" value="">
                                                    <!--end::Input-->

                                                    <ul class="list-group border mt-3" id="availableTime">
                                                        <li class="bg-warning-soft p-2">
                                                            <label class="d-flex justify-content-between"
                                                                   for="f-option">@lang('Searching')..</label>
                                                        </li>
                                                    </ul>


                                                </div>
                                            </div>
                                        </div>
                                        <!--end::Row-->
                                    </div>
                                    <!--end::Section-->
                                    <!--begin::Section-->
                                    <div class="mt-10">

                                        <!--end::Title-->
                                        <!--begin::Details-->
                                        <div class="row mb-3">

                                            <!--begin::Col-->

                                            <!--end::Col-->
                                            <!--begin::Col-->
                                            <div class="col-md-6 pe-lg-10">
                                                <!--begin::Input group-->
                                                <div class="d-flex flex-column mb-5 fv-row">
                                                    <!--begin::Label-->
                                                    <label
                                                        class="fs-5 fw-bold mb-2 required">@lang('Customer Name')</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input class="form-control form-control-solid"
                                                           placeholder="@lang('Customer Name')" name="customer_name"
                                                           value="" required>
                                                    <!--end::Input-->
                                                </div>
                                                <!--end::Input group-->

                                                <!--begin::Input group-->
                                            </div>
                                            <!--end::Col-->
                                            <!--begin::Col-->
                                            <div class="col-md-6 pe-lg-10">
                                                <!--begin::Input group-->
                                                <div class="d-flex flex-column mb-5 fv-row">
                                                    <!--begin::Label-->
                                                    <label
                                                        class="fs-5 fw-bold mb-2 required">@lang('Customer Email')</label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input class="form-control form-control-solid"
                                                           placeholder="@lang('Customer Email')" name="customer_email"
                                                           value="">
                                                    <!--end::Input-->
                                                </div>
                                                <!--end::Input group-->

                                                <!--begin::Input group-->
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Row-->
                                    </div>
                                    <!--end::Section-->
                                    <div class="separator separator-dashed mb-3"></div>
                                    <div class="d-flex flex-stack">
                                        <div class="d-flex pb-1 pt-1">
                                            <img src="{{ asset('frontend/images/logo/cash.png')}}" class="h-40px p-1"
                                                 alt="">
                                            <div class="d-flex flex-column">
                                                <a href="#"
                                                   class="fs-5 text-dark text-hover-primary fw-bold">@lang('Cash')</a>
                                                <div
                                                    class="fs-6 fw-semibold text-gray-400">@lang('You received payment by cash')
                                                    !
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer d-flex  py-6 p-0">

                                        <button type="submit" class="btn btn-primary"
                                                id="kt_account_profile_details_submit">@lang("Confirm Booking")</button>
                                    </div>
                                </form>
                            </div>
                            <!--end::Card body-->
                        </div>

                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Contacts App- View Contact-->
            </div>
            <!--end::Container-->
        </div>

        <div id="serviceItemModalContent"></div>


       {{-- <!--begin::Modal - New Product/Service-->
        <div class="modal fade" id="kk_modal_new_product" tabindex="-1" aria-hidden="true">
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
                    <!--begin::Modal header-->
                    <!--begin::Modal body-->
                    <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                        <!--begin:Form-->
                        <form id="kk_modal_new_product_form" class="form" enctype="multipart/form-data">
                            <div class="messages"></div>
                            --}}{{-- csrf token  --}}{{--
                            @csrf
                            <input type="hidden" name="product_id">

                            <!--begin::Heading-->
                            <div class="mb-13 text-center">
                                <!--begin::Title-->
                                <h1 class="mb-3">@lang('Add New Service')</h1>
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
                                    <span class="required">@lang('Service Name')</span>
                                </label>
                                <!--end::Label-->
                                <input type="text" class="form-control form-control-solid"
                                       placeholder="@lang('Enter Service Name')" name="name" />
                                <div class="help-block with-errors name-error"></div>
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="row g-9 mb-8">
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">@lang('Category')</label>
                                    <select class="form-select form-select-solid" data-control="select2"
                                            data-hide-search="true" data-placeholder="@lang('Select a category')" name="parent_cat_id">
                                        <option value="">@lang('Select a category')...</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="help-block with-errors parent_cat_id-error"></div>
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">@lang('Sub Category')</label>
                                    <select class="form-select form-select-solid" data-control="select2"
                                            data-hide-search="true" data-placeholder="@lang('Select a category')" name="category_id">
                                        <option value="">@lang('Select a category')</option>
                                    </select>
                                    <div class="help-block with-errors category_id-error"></div>
                                </div>
                                <!--end::Col-->

                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row g-9 mb-8">
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fs-6 fw-bold mb-2">@lang('Select Duration')</label>
                                    <select class="form-select form-select-solid" data-control="select2"
                                            data-hide-search="true" data-placeholder="@lang('Select hour')" name="duration_hours">
                                        <option value="">@lang('Select hour')...</option>
                                        @php
                                            $i = 0;
                                        @endphp
                                        @for ($i; $i <= 12; $i++)
                                            <option value="{{ $i }}">{{ $i }} @lang('Hour')</option>
                                        @endfor
                                    </select>
                                    <div class="help-block with-errors duration_hours-error"></div>
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <label class=" fs-6 fw-bold mb-2">&nbsp;</label>
                                    <!--begin::Input-->
                                    <select class="form-select form-select-solid" data-control="select2"
                                            data-hide-search="true" data-placeholder="@lang('Select minutes')"
                                            name="duration_minutes">
                                        <option value="">@lang('Select minutes')...</option>
                                        @php
                                            $i = 0;
                                        @endphp
                                        @for ($i; $i < 60; $i = $i + 5)
                                            <option value="{{ $i }}">{{ $i }} @lang('Minutes')</option>
                                        @endfor
                                    </select>
                                    <div class="help-block with-errors duration_minuts-error"></div>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Col-->
                            <div class="col-md-12 fv-row mb-8">
                                <label class="required fs-6 fw-bold mb-2">@lang('Price')</label>
                                <!--begin::Input-->
                                <div class="position-relative d-flex align-items-center">
                                    <!--begin::Icon-->
                                    <!--begin::Svg Icon | path: icons/duotune/general/gen014.svg-->
                                    <span class="svg-icon svg-icon-2 position-absolute mx-4"
                                          style="font-weight: 700;
                                color: #a1a5b7;">
                                    {{ App\Models\Setting::getOption('currency') }}
                                </span>
                                    <!--end::Svg Icon-->
                                    <!--end::Icon-->
                                    <input class="form-control form-control-solid ps-12" placeholder="@lang('Price')"
                                           name="old_price" />
                                    <div class="help-block with-errors name-old_price"></div>
                                </div>
                                <!--end::Input-->
                            </div>
                            <!--end::Col-->
                            <!--begin::Col-->
                            <div class="col-md-12 fv-row mb-8">
                                <label class=" fs-6 fw-bold mb-2">@lang('Discount Price')</label>
                                <!--begin::Input-->
                                <div class="position-relative d-flex align-items-center">
                                    <!--begin::Icon-->
                                    <!--begin::Svg Icon | path: icons/duotune/general/gen014.svg-->
                                    <span class="svg-icon svg-icon-2 position-absolute mx-4"
                                          style="font-weight: 700;
                                color: #a1a5b7;">
                                    {{ App\Models\Setting::getOption('currency') }}
                                </span>
                                    <!--end::Svg Icon-->
                                    <!--end::Icon-->
                                    <input class="form-control form-control-solid ps-12" placeholder="@lang('Discount Price')"
                                           name="price" />
                                    <div class="help-block with-errors name-price"></div>
                                </div>
                                <!--end::Input-->
                            </div>
                            <!--end::Col-->

                            <!--begin::Input group-->
                            <div class="d-flex flex-column mb-8">
                                <label class="fs-6 fw-bold mb-2">@lang('Employees')</label>
                                <select class="form-select form-select-solid employees_select2" data-control="select2"
                                        name="employees[]" data-placeholder="@lang('Select Multiple Employee')" data-allow-clear="true"
                                        multiple="multiple">
                                    <option value="0" selected="selected">{{ Auth::user()->name }}</option>
                                    @if(isset($employees) && $employees != null)
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->user_info->name }}</option>
                                        @endforeach
                                    @endif
                                </select>

                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="d-flex flex-column mb-8">

                                <label class="fs-6 fw-bold mb-2">@lang('Service Details') (freiwillig)
                                    <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title=""
                                       data-bs-original-title="Kunden lieben detailierte Angaben"
                                       aria-label="Kunden lieben detailierte Angaben"></i>
                                </label>

                                <textarea class="form-control form-control-solid" rows="3" name="details" placeholder="@lang('Type Service Details')"></textarea>

                                <div class="help-block with-errors details-error"></div>

                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="row g-9 mb-8">
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">

                                    <label class="required fs-6 fw-bold mb-2">@lang('Status')</label>

                                    <select class="form-select form-select-solid" data-control="select2"
                                            data-hide-search="true" data-placeholder="@lang('Select status')" name="status">
                                        <option value="active" selected>@lang('Active')</option>
                                        <option value="deactive">@lang('Deactive')</option>
                                    </select>

                                    <div class="help-block with-errors status-error"></div>

                                </div>
                                <!--end::Col-->
                                --}}{{-- gender dropdown --}}{{--
                                <div class="col-md-6 fv-row">

                                    <label class="required fs-6 fw-bold mb-2">@lang('Gender')</label>

                                    <select class="form-select form-select-solid" data-control="select2"
                                            data-hide-search="true" data-placeholder="@lang('Select gender')" name="gender_id">
                                        <option value="1" selected>Mannelijk</option>
                                        <option value="2" selected>Vrouwelijk</option>
                                        <option value="3" selected>Dier</option>
                                        <option value="4" selected>Alle</option>

                                    </select>

                                    <div class="help-block with-errors status-error"></div>
                                </div>
                            </div>
                            <!--end::Input group-->


                            <!--begin::Actions-->
                            <div class="text-center">
                                <button type="reset" data-bs-dismiss="modal"
                                        class="btn btn-light me-3">@lang('Cancel')</button>
                                <button type="submit" id="kk_modal_new_service_submit" class="btn btn-primary">
                                    <span class="indicator-label">@lang('Submit')</span>
                                    <span class="indicator-progress">@lang('Please wait')...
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
        <!--end::Modal - New Product/Service-->--}}


        @endsection


        @push('script')
            {{-- cart js start --}}
            <script>
                $(document).ready(function () {

                    $('body').on('click', '.addServiceItem', function () {

                        let product_id = $(this).data('id')
                        let price = $(this).data('price')
                        var duration = $(this).data('duration')
                        var item_name = $(this).data('name')
                        var minutes = $(this).data('minutes')
                        var hours = $(this).data('hours')
                        var currency = $(this).data('currency')
                        var quantity = 1
                        var formattedPrice = parseFloat(price).toFixed(2);
                        let total_products = $('#cartTotalService').text()
                        let total_price = $('input[name="cartTotalPrice"]').val()

                        total_price = (parseFloat(total_price) + parseFloat(price)).toFixed(2)
                        total_products = parseInt(total_products) + 1;
                        var itemHtml = `<div id="product_` + product_id + `" class="d-flex justify-content-between my_cart pl-3 pr-3 border-bottom mt-2">
                                            <div class="d-flex">
                                                <p class="d-flex flex-column">
                                                    <span class="text-dark font-w-7">` + item_name + `</span>
                                                    <span class="text-dark">
                                                        <span
                                                            class="border-end d-lg-none d-sm-block d-xl-none pr-2 text-dark text-primary` + product_id + `">` + price + `</span>
                                                        <span class="pl-1 itemDuration"
                                                                data-minutes="` + minutes + `" data-hours="` + hours + `">
                                                                ` + duration + `
                                                            × <span class="person_quantity_` + product_id + `">1</span>
                                                            @lang('Person')
                                                        </span>

                                                    </span>
                                                </p>
                                            </div>
                                            <div class="position-relative">
                                                <div class="input-group mb-5">
                                                    <button type="button" class="input-group-text btn-product-up removeItem" disabled data-id="` + product_id + `" data-price="` + price + `"><i class="fas fa-minus"></i></button>
                                                    <input type="text" class="form-control text-center form-product quantity_` + product_id + `"
                                                        type="number" name="quantity" value="1">
                                                    <button type="button" class="input-group-text btn-product-down addItem" data-id="` + product_id + `" data-price="` + price + ` "> <i class="fas fa-plus"></i></button>
                                                </div>
                                            </div>
                                            <div class="c_price py-2">
                                                <span
                                                    class="d-lg-inline d-xl-inline d-md-inline d-none text-dark singleItemPrice` + product_id + `"
                                                    data-id="` + product_id + `" data-price="` + price + `">` + currency + formattedPrice + `</span>
                                                <span class="btn btn-danger delete_cart_item"
                                                data-id="` + product_id + `" data-price="` + currency + price + `"><i
                                                        class="fas fa-times"></i></span>
                                            </div>

                                        </div>`;

                                    if($('#product_'+product_id).length>0){
                                        $('#product_'+product_id+' .addItem').trigger('click');

                                    }else{
                                        $('.cartItemDiv').append(itemHtml)
                                    }

                        $('.cartTotalPrice').text(total_price)
                        $('input[name="cartTotalPrice"]').val(total_price)

                        // send backend save request
                        axios.post('/cart/save', {
                            product_id: product_id,
                            quantity: quantity,
                            remove_cart: false,
                        })
                            .then(function (response) {
                                console.log(response);
                                if(price == 0){
                                    window.location.reload()
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            });


                        // send backend save request
                    });

                    $('body').on('click', '.addItem', function () {
                        let product_id = $(this).data('id')
                        $('.quantity_' + product_id).val(parseInt($('.quantity_' + product_id).val()) +
                            1) //increase quantity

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
                        })
                            .then(function (response) {
                                console.log(response);
                                if(price == 0){
                                    window.location.reload()
                                }

                            })
                            .catch(function (error) {
                                console.log(error);
                            });


                        // send backend save request
                    });

                    $('body').on('click', '.removeItem', function () {
                        let product_id = $(this).data('id')
                        $('.quantity_' + product_id).val(parseInt($('.quantity_' + product_id).val()) -
                            1) //remove quantity
                        let price = $(this).data('price')
                        var quantity = $('.quantity_' + product_id).val()
                        $('.person_quantity_' + product_id).text(quantity)
                        if (quantity == 1) {
                            $(this).attr('disabled', 'true')
                        } else {
                            $(this).removeAttr('disabled')
                        }
                        let total_products = $('#cartTotalService').text()
                        let total_price = $('input[name="cartTotalPrice"]').val()

                        total_price = (parseFloat(total_price) - parseFloat(price)).toFixed(2)
                        total_products = parseInt(total_products) + 1;


                        $('.cartTotalPrice').text(total_price)
                        $('input[name="cartTotalPrice"]').val(total_price)
                        $('.singleItemPrice' + product_id).text((parseFloat(price) * parseInt(quantity)).toFixed(2))

                        // send backend save request
                        axios.post('/cart/save', {
                            product_id: product_id,
                            quantity: quantity,
                            remove_cart: true,
                        })
                            .then(function (response) {
                                console.log(response);
                            })
                            .catch(function (error) {
                                console.log(error);
                            });

                        // send backend save request
                    });


                    $('body').on('click', '.delete_cart_item', function () {
                        let product_id = $(this).data('id')
                        let price = $(this).data('price')

                        let total_products = $('#cartTotalService').text()
                        let total_price = $('.cartTotalPrice').text()

                        total_price = parseFloat(total_price) - parseFloat(price)
                        total_products = parseInt(total_products) - 1;

                        $('.cartTotalPrice').text(total_price.toFixed(2))

                        $(this).closest('.my_cart').remove()

                        // send backend save request
                        axios.post('/cart/save', {
                            product_id: product_id,
                            remove_cart: true,
                        })
                        .then(function (response) {
                            console.log(response);
                            //if(price == 0){
                                window.location.reload()
                            //}
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                        // send backend save request
                    })
                })
            </script>
            {{-- cart js end --}}
            {{--   Old For Filter Category As Partner Shop Page --}}


                   <script>
                        let user_id = "{{ Auth::user()->id }}";
                        let per_page = 10;
                        let name = ''; //0 = mean all
                        let parent_cat_id = 'all'; //0 = mean all
                        let category_id = 'all'; //0 = mean all
                        let total_page = 1;
                        let page = 0;
                        getAjaxPosts()

                        // Want to use async/await? Add the `async` keyword to your outer function/method.
                        async function getAjaxPosts() {

                            if (total_page > page) {
                                $('.loading').show();
                                try {
                                    page++
                                    const response = await axios.get("/partner/get-ajax/services?name=" + name + "&user_id=" + user_id +
                                        "&category_id=" + category_id + "&parent_cat_id=" + parent_cat_id + "&per_page=" +
                                        per_page + "&page=" + page + "");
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

                        $('.loadMoreText').click(function() {
                            $(this).hide()
                            getAjaxPosts()
                        })

                        $('select[name="category_id"]').on('change', function() {
                            category_id = $(this).val()
                            page = 0 //reset page
                            getAjaxPosts()
                        })


                        $('input[name="search"]').keyup(delay(function(e) {
                            name = $(this).val()
                            page = 0 //reset page
                            getAjaxPosts()
                        }, 300));

                        function delay(callback, ms) {
                            var timer = 0;
                            return function() {
                                var context = this,
                                    args = arguments;
                                clearTimeout(timer);
                                timer = setTimeout(function() {
                                    callback.apply(context, args);
                                }, ms || 0);
                            };
                        }


                        $('.service-parent-category').on('click', '.item', function () {
                            // alert('poikk');
                            $('.service-parent-category .item').removeClass('active')
                            $(this).addClass('active')

                            parent_cat_id = $(this).data('id')
                            category_id = 'all';

                            page = 0 //reset page
                            getAjaxPosts()

                            if (parent_cat_id != 'all') {
                                axios.get("/category/get-subcategory/" + parent_cat_id)
                                    .then(function (response) {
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

                        $('.service-sub-category').on('click', '.item', function () {
                            $('.service-sub-category .item').removeClass('active')
                            $(this).addClass('active')
                            category_id = $(this).data('id')
                            page = 0 //reset page
                            getAjaxPosts()
                        })


                        // $('input[name="search"]').on('keychange',function() {
                        //     category_id = $(this).val()
                        //     page = 0 //reset page
                        //     getAjaxPosts()
                        // })


                        /*$('select[name="parent_cat_id"]').on('change', function() {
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
                        })*/
                    </script>

            <!--// old code ends here


            // new category filter code starts here
            -->

        {{-- New Function For Filter Category As Partner Shop Page --}}

           {{-- <script>
                $('#resultDiv').on('click', '.showServiceDetails', function () {
                    var item_id = $(this).data('id')

                    axios.get("{{ url('/get-ajax/partner-service-details') }}" + "/" + item_id)
                        .then(function (response) {
                            $('#serviceItemModalContent').html(response.data.html)
                            $('#serviceItemModal').modal('show')

                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                })
            </script>

            <script>
                let user_id = "{{ Auth::user()->id }}";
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
                            const response = await axios.get("/partner/get-ajax/services?name=" + name + "&user_id=" + user_id +
                                "&category_id=" + category_id + "&parent_cat_id=" + parent_cat_id + "&per_page=" +
                                per_page + "&page=" + page + "");

                            --}}{{--const response = await axios.get("/get-ajax/partner-services?user_id=" + user_id + "&category_id=" +
                                category_id + "&parent_cat_id=" + parent_cat_id + "&per_page=" + per_page + "&page=" +
                                page + "");--}}{{--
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

                $('.service-parent-category').on('click', '.item', function () {
                    // alert('poikk');
                    $('.service-parent-category .item').removeClass('active')
                    $(this).addClass('active')

                    parent_cat_id = $(this).data('id')
                    category_id = 'all';

                    page = 0 //reset page
                    getAjaxPosts()

                    if (parent_cat_id != 'all') {
                        axios.get("/category/get-subcategory/" + parent_cat_id)
                            .then(function (response) {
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


                $('.service-sub-category').on('click', '.item', function () {
                    $('.service-sub-category .item').removeClass('active')
                    $(this).addClass('active')
                    category_id = $(this).data('id')
                    page = 0 //reset page
                    getAjaxPosts()
                })


                $('.loadMoreText').click(function () {
                    $(this).hide()
                    getAjaxPosts()
                })

                //load more data when scroll down
                $(window).scroll(function () {
                    if (total_page > page) {
                        if ($(window).scrollTop() + $(window).height() >= $(document).height() - 1080) {
                            getAjaxPosts()
                        }
                    }
                });
            </script>

        --}}

          <!-- Main Category and Sub Category Filter Ends here-->


            <script>
                $(function () {
                    $.widget("custom.iconselectmenu", $.ui.selectmenu, {
                        change: function (event, ui) {
                            alert('x');
                        },
                        _renderItem: function (ul, item) {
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

                /*$("#employeeSelect").on('iconselectmenuchange', function(event, ui) {
                    var username = $(this).find(':selected').data('username')
                    alert(username);
                    $('.employeeLink').attr('href', "{{ url('profile') }}" + '/' + username)
            })*/

                $("#employeeSelect").on('change', function (event) {
                    var username = $(this).find(':selected').data('username');
                    var profileUrl = "{{ url('profile') }}/" + username;
                    $('.employeeLink').attr('href', profileUrl);

                    var search_date_val = $('#search_date_id').val();
                    //alert(search_date_val);
                    availability(search_date_val);
                });

            </script>



            <script src="{{ asset('frontend/js/date.js') }}" type="text/javascript"></script>

            <script>
                $(document).ready(function () {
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
                    //alert(partner_username);
                    if (user_id == "undefined" || user_id == "") {
                        alert("Please select Employee First!");
                        return false;
                    }

                    search_date = search_date.toLocaleDateString("en-US") //2/9/2022
                    var mydate = new Date(search_date);
                    search_date = mydate.toString("yyyy-MM-dd");

                    var timezone_offset_minutes = new Date().getTimezoneOffset();
                    timezone_offset_minutes = timezone_offset_minutes == 0 ? 0 : -timezone_offset_minutes;

                    // show loader
                    $('#availableTime').html(
                        `<li class="bg-warning-soft p-2"><label class="d-flex justify-content-between" for="f-option">@lang('Searching')..</label></li>`
                    )


                    let partner_username = "{{ $user->username }}";

                    axios.get("/checkout/availability?user_id=" + user_id + "&username=" + partner_username + "&search_date=" + search_date +
                        "&timezone_offset_minutes=" + timezone_offset_minutes)
                        .then(function (response) {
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
                                    onChange: function (selectedDates, dateStr, instance) {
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
                                            <input type="radio" id="f-option` + key + `" ` + checked +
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

                                $('#availableTime').html(html)

                            }
                        })
                        .catch(function (error) {
                            // handle error
                            console.log(error);
                        })
                }

                //clear cart items
                function clearCart() {
                    axios.get('/cart/clear')
                        .then(function (res) {
                            Swal.fire({
                                text: "Booking cart has been cleared successfully!",
                                icon: "success",
                                buttonsStyling: !1,
                                confirmButtonText: "{{ __('Ok, got it') }}!",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary"
                                }
                            }).then((function () {
                                //refresh datatable
                                window.location.reload()
                            }))
                        })
                }
            </script>

            <script>

                // Save New Service ajax
                function addNew() {

                    $('.with-errors').text('')
                    $('#kk_modal_new_product_form')[0].reset();
                    $('#kk_modal_new_product').modal('show')
                    $('input[name="product_id"]').val('')
                    $('.image-input').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
                    $('.image-input-wrapper').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
                    $('select[name="parent_cat_id"]').val('');
                    $('select[name="service_for"]').val(null).trigger('change');
                    $('select[name="duration_minutes"]').val(null).trigger('change');
                    $('select[name="duration_hours"]').val(null).trigger('change');
                    $('select[name="status"]').val(null).trigger('change');
                    $('select[name="employees"]').val(null).trigger('change');
                    $('select[name="category_id"]').val(null).trigger('change');

                }


                //new product save
                $('#kk_modal_new_product_form').on('submit', function(e) {
                    e.preventDefault()
                    $('.with-errors').text('')
                    $('.indicator-label').hide()
                    $('.indicator-progress').show()
                    $('#kk_modal_new_service_submit').attr('disabled', 'true')

                    var formData = new FormData(this);

                    $.ajax({
                        type: "POST",
                        url: "{{ url('partner/service/save') }}",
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
                                var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                                    .message + '</div>';
                                $('#kk_modal_new_product_form').find('.messages').html(alertBox).show();
                            } else { //success
                                // empty the form
                                $('#kk_modal_new_product_form')[0].reset();
                                $("#kk_modal_new_product").modal('hide');

                                Swal.fire({
                                    text: data.message,
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "{{ __('Ok, verstanden!') }}",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary"
                                    }
                                }).then((function() {
                                    //refresh page
                                    window.location.reload()
                                }))
                            }

                            $('.indicator-label').show()
                            $('.indicator-progress').hide()
                            $('#kk_modal_new_service_submit').removeAttr('disabled')


                        }
                    });

                })
            </script>
    @endpush
