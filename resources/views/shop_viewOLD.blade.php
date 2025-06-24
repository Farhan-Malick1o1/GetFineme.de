@extends('layout.app')
@php
    // Initialize mobile number and WhatsApp number variables
    $mobileNumber = $partnerData->mobile ?? null;
    $whatsappNumber = null;

    // Format the mobile number if it exists
    if ($mobileNumber) {
        if (str_starts_with($mobileNumber, '0')) {
            $mobileNumber = '+49' . substr($mobileNumber, 1); // Replace 0 with +49
        } elseif (!str_starts_with($mobileNumber, '+49')) {
            $mobileNumber = '+49' . $mobileNumber; // Prepend +49
        }
        // Prepare the WhatsApp number by removing '+'
        $whatsappNumber = str_replace('+', '', $mobileNumber);
    }
@endphp

@php

    $description = '';
    if (isset($user->partner_info->description) && $user->partner_info->description != null) {
        $description = $user->partner_info->description;
    }

    $partner_city = '';
    if (isset($user->address->city) && $user->address->city != null) {
        $partner_city = $user->address->city;
    }
    $partner_shop_name = '';
    if (isset($user->partner_info->shop_name) && $user->partner_info->shop_name != null) {
        $partner_shop_name = $user->partner_info->shop_name;
    }
    //dd($partner_shop_name);
    $title = $partner_shop_name . ' in ' . $partner_city . ' - FineMe';
    $meta_keywords =
        'Willkommen bei ' .
        $partner_shop_name .
        ' in ' .
        $partner_city .
        '✓ Bewertungen✓Leistungen✓Preise✓Flexible Terminbuchung';
    $meta_description =
        'Willkommen bei ' .
        $partner_shop_name .
        ' in ' .
        $partner_city .
        '  Bewertungen Leistungen Preise Flexible Terminbuchung ' .
        $description;

    $http = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
    $domain = $_SERVER['SERVER_NAME'];
    $url = "$http" . "$domain";

    if (
        $url == 'http://saloon.fineme.de' ||
        $url == 'https://saloon.fineme.de' ||
        $url == 'http://localhost:8000' ||
        $url == 'http://127.0.0.1'
    ) {
        $title;
        $meta_keywords;
    }

    // $part=rtrim($_SERVER['SCRIPT_NAME'],basename($_SERVER['SCRIPT_NAME']));
    // // return "$http"."$domain"."$part";

    // dd($description);
    // dd($partner_city);
    // dd($partner_shop_name);
    // dd($meta_keywords);

@endphp

{{-- @section('meta_title', $title) --}}
@section('meta_keywords', $meta_keywords)
@section('meta_description', $description)
 
@section('title', $title)

@section('content')

    <link rel="stylesheet" type="text/css" href="{{ asset('admin/fencybox/fancybox.css') }}">

    <style>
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
    <style>
        .hide-until-loaded {
            display: none;
        }

        .show-on-load {
            display: block !important;
        }
    </style>

    <div class="container">

        <div class="d-lg-flex d-xl-flex justify-content-between  shop_header ">
            <div class="shop_head_text">
                <h1 class="salon_name font-w-6">{{ $user->partner_info->shop_name }}</h1>
                @if (isset($user->allow_google_ratings) &&
                        $user->allow_google_ratings == 1 &&
                        isset($user->partner_info->google_ratings) &&
                        $user->partner_info->google_ratings > 0)
                    <p class="salon_rating mb-2 ">
                        <span class="text-primary">{{ $star = $user->partner_info->google_ratings }}</span>
                        {!! average_rating_star($star) !!}
                        <span class="">(@if (isset($user->partner_info->google_total_user_rate))
                                {{ $user->partner_info->google_total_user_rate }}
                            @else
                                {{ $user->reviews()->count() }}
                            @endif
                            @lang('Bewertungen') )</span>
                    </p>
                @endif
                @if ($user->allow_google_ratings == 0 && $user->reviews()->count() > 0 && average_rating($user->id) > 0)
                    <p class="salon_rating mb-2 ">
                        <span class="text-primary">{{ $star = average_rating($user->id) }}</span>
                        {!! average_rating_star($star) !!}
                        <span class="">( {{ $user->reviews()->count() }}
                            Bewertungen )</span>
                    </p>
                @endif

            </div>

            {{-- <div class="scroll-container">
                <div class="head_btn">
                    @if (Auth::check())
                        @if (auth()->user()->role_name != 'partner')
                            <a href="#"
                                class="text-decoration-none btn {{ empty($favourite) ? 'text-primary' : 'btn-primary' }}"
                                id="favouritee" data-id="{{ $user->id }}">@lang('Favourite')</a>
                        @endif
                    @else
                        <a href="#"
                            class="text-decoration-none btn {{ empty($favourite) ? 'text-primary' : 'btn-primary' }}"
                            id="favouritee" data-id="{{ $user->id }}">@lang('Favourite')</a>
                    @endif
            
                    <a href="#services" class="text-decoration-none btn btn-primary appointment-btn ">@lang('Book an appointment')</a>
                    <a href="#resultDiv" class="text-decoration-none btn text-primary">@lang('Reviews')</a>
                    <a class="text-decoration-none btn text-primary reviewsBtn" id="reviewbtnn"
                        href="#nav-tab3">@lang('Map')</a>
                    <a href="#salonInfo" class="text-decoration-none btn text-primary">@lang('Salon info')</a>
                    <a href="#" class="text-decoration-none btn text-primary" onclick="copyURL()">@lang('Share')</a>
                </div>
            </div> --}}
            <div class="scroll-container">
                <div class="head_btn">
                    {{-- Mobile view WhatsApp button --}}
                    @if ($partnerData)
                        <!-- Show the WhatsApp button if partner data exists -->
                        @if ($whatsappNumber)
                            <a href="javascript:void(0);" class="whatsapp-inline" onclick="openWhatsAppChatForPartner()"
                                style="text-decoration:none;background-color: #25D366; color: #fff; padding: 3px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; align-items: center; justify-content: center; gap: 8px;">
                                WhatsApp
                            </a>
                        @endif
                    @endif
                    {{-- <a href="javascript:void(0);" onclick="openWhatsAppChatForPartner()" class="whatsapp-inline" style="text-decoration:none;background-color: #25D366; color: #fff; padding: 3px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; align-items: center; justify-content: center; gap: 8px;">
                        WhatsApp
                    </a> --}}
                    <style>
                        .whatsapp-inline {
                            background-color: #25D366;
                        }

                        .whatsapp-inline:focus,
                        .whatsapp-inline:active {
                            background-color: #25D366 !important;
                        }
                    </style>
                    @if (Auth::check())
                        @if (auth()->user()->role_name != 'partner')
                            <a style="display: inline-block;" href="#"
                                class="text-decoration-none btn {{ empty($favourite) ? 'text-primary' : 'btn-primary' }}"
                                id="favouritee" data-id="{{ $user->id }}">@lang('Favourite')</a>
                        @endif
                    @else
                        <a style="display: inline-block;" href="#"
                            class="text-decoration-none btn {{ empty($favourite) ? 'text-primary' : 'btn-primary' }}"
                            id="favouritee" data-id="{{ $user->id }}">@lang('Favourite')</a>
                    @endif

                    <a style="display: inline-block;" href="#services"
                        class="text-decoration-none btn {{ empty($favourite) ? 'text-primary' : 'btn-primary' }}">@lang('Book an appointment')</a>
                    <a style="display: inline-block;" href="#resultDiv"
                        class="text-decoration-none btn text-primary">@lang('Reviews')</a>
                    <a class="text-decoration-none btn text-primary reviewsBtn" id="reviewbtnn"
                        href="#nav-tab3">@lang('Map')</a>
                    <a style="display: inline-block;" href="#salonInfo"
                        class="text-decoration-none btn text-primary">@lang('Salon info')</a>
                    <a style="display: inline-block;" href="#" class="text-decoration-none btn text-primary"
                        onclick="copyURL()">@lang('Share')</a>
                </div>
            </div>


        </div>

        <style>
            /* Default button styling */
            .appointment-btn {
                background-color: #ca9e3f;
                /* Default background color */
                color: #fff;
                /* Default text color */
                border: 1px solid #ca9e3f;
                /* Border color matching the background */
                display: inline-block;
                /* Inline-block for layout control */
                padding: 10px 20px;
                /* Padding for size */
                border-radius: 5px;
                /* Rounded corners */
                font-size: 16px;
                /* Font size */
                text-align: center;
                /* Centered text */
                text-decoration: none;
                /* Remove underline from links */
                cursor: pointer;
                /* Pointer cursor on hover */
                transition: background-color 0.3s, color 0.3s;
                /* Smooth color transition */
            }

            /* Styling for active button */
            .appointment-btn.active {
                background-color: #000;
                /* Active background color */
                color: #fff;
                /* Active text color */
            }

            /* Hover effect */
            .appointment-btn:hover {
                opacity: 0.8;
                /* Slight opacity change on hover */
            }

            /* Optional: Focus effect for accessibility */
            .appointment-btn:focus {
                outline: 2px solid #ca9e3f;
                /* Outline for better visibility */
                outline-offset: 2px;
                /* Space between the outline and button */
            }

            /* Responsive design */
            @media (max-width: 600px) {
                .appointment-btn {
                    padding: 8px 16px;
                    /* Adjust padding for smaller screens */
                    font-size: 14px;
                    /* Adjust font size for smaller screens */
                }
            }

            /* Additional button states */
            .appointment-btn.disabled {
                background-color: #d3d3d3;
                /* Disabled background color */
                color: #a9a9a9;
                /* Disabled text color */
                cursor: not-allowed;
                /* Change cursor for disabled state */
                border: 1px solid #d3d3d3;
                /* Border color matching the background */
            }

            .scroll-container {
                overflow-x: auto;
                /* Enables horizontal scrolling */
                white-space: nowrap;
                /* Keeps the child elements in a single line */
            }

            .head_btn {
                display: flex;
                /* Aligns buttons in a row */
                align-items: center;
                /* Vertically centers buttons */
            }

            .head_btn a {
                color: #ca9e3f;

                /* Ensures buttons are inline-block elements */
                margin-right: 10px;
                /* Space between buttons */
                white-space: nowrap;
                /* Prevents text from wrapping */
                max-width: auto;
                /* Limits the width of buttons */
                text-align: center;
                /* Centers text within buttons */
                padding: 8px 12px;
                /* Adds padding for better spacing */
                font-size: 14px;
                /* Adjusts font size */
            }

            .active {
                background-color: #ca9e3f !important;
                /* Active button background color */
                color: #fff !important;
                /* Active button text color */
            }

            /* Specific class to override btn-primary active state */
            .btn-primary.active {
                background-color: #ca9e3f !important;
                color: #fff !important;
            }
        </style>




        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        {{-- <script>
            $(document).ready(function() {
                $('.head_btn a').click(function() {
                    // Remove active class and btn-primary class from all buttons
                    $('.head_btn a').removeClass('active btn-primary');
                    
                    // Add active class to the clicked button
                    $(this).addClass('active');
        
                    // If the clicked button is the 'Book an appointment' button, add btn-primary class
                    if ($(this).text().trim() === '@lang('Book an appointment')') {
                        $(this).addClass('btn-primary');
                    }
                });
            });
        </script> --}}

        <script>
            $(document).ready(function() {
                $('.head_btn a').click(function() {
                    // Remove active class from all buttons
                    $('.head_btn a').removeClass('active');

                    // Add active class to the clicked button
                    $(this).addClass('active');
                });

                // Set the default active button on page load
                if ($(this).text().trim() === '@lang('Book an appointment')') {
                    $(this).addClass('btn-primary');
                }
            });
        </script>



        <div id="shop_carousel_wrapper" class="shop_carousel px-5 px-md-4 px-sm-0 mt-4">
            @forelse ($user->portfolio as $key=>$p_image)
                <div>
                    @if (isset($p_image->image) && $p_image->image != null)
                        <a href="{{ asset($p_image->image) }}" data-fancybox="gallery-2"
                            data-caption="{{ $p_image->description ?? '' }}">
                            <img class="width_img hide-until-loaded" src="{{ asset($p_image->image) }}"
                                alt="{{ $p_image->name }}" />
                        </a>
                        <!-- <p> {{ $p_image->description ?? '' }} </p> -->
                    @else
                        <a href="{{ asset(getOption('DEFAULT_PORTFOLIO_IMAGE')) }}">
                            <img class="width_img hide-until-loaded"
                                src="{{ asset(getOption('DEFAULT_PORTFOLIO_IMAGE')) }}" />
                        </a>
                    @endif
                </div>
            @empty
                <div>
                    @if (isset($user->avatar) && $user->avatar != null)
                        <a href="{{ asset($user->avatar) }}" data-fancybox="gallery-2"
                            data-caption="{{ $p_image->description ?? '' }}">
                            <img class="width_img hide-until-loaded" src="{{ asset($user->avatar) }}" alt="" />
                        </a>
                    @else
                        <a href="{{ asset(getOption('DEFAULT_PORTFOLIO_IMAGE')) }}">
                            <img class="width_img" src="{{ asset(getOption('DEFAULT_PORTFOLIO_IMAGE')) }}" />
                        </a>
                    @endif

                </div>
            @endforelse

        </div>

        <div class="shop_addr d-flex align-items-baseline">
            <i class="fas fa-map-marker-alt pr-3 text-primary"></i>
            <p class="">{{ $user->partner_info->address }}</p>
        </div>

        <div class="avilableTime d-flex flex-wrap align-items-baseline">
            <i class="fas fa-clock pr-3 text-primary"></i>
            @if ($today_shop_schedule->closed)
                <p class="badge badge-danger-soft mr-5">@lang('Close Today') </p>
            @else
                <p class="badge badge-success-soft mr-5">@lang('Open') : {{ $today_shop_schedule->open_time }} -
                    {{ $today_shop_schedule->close_time }}</p>
            @endif

            @if ($user->partner_info->is_self_service_provider)
                <div class="d-flex mr-5">
                    <i class="fas fa-user pr-3 text-primary" style="line-height: 24px;"></i>
                    <p class="">
                        <span class="badge badge-danger-soft" style="font-size:10px">@lang('Mobile Worker')</span>
                    </p>
                </div>
            @endif
            @if ($user->partner_info->experience)
                <div class="d-flex mr-5">
                    <i class="fas fa-calendar-days pr-3 text-primary" style="margin-left:2px; line-height: 24px;"></i>
                    <p class="">
                        <span class="badge badge-primary-soft" style="font-size:10px">{{ $user->partner_info->experience }}
                            @lang('years experience')</span>
                    </p>
                </div>
            @endif
            @if ($user->planSubscription != null)
                @if ($user->partner_info->facebook)
                    <div class="mr-5">
                        <a class="d-flex" style="text-decoration: none;"
                            href="{{ starts_with($user->partner_info->facebook, ['http://', 'https://']) ? $user->partner_info->facebook : 'http://' . $user->partner_info->facebook }}"
                            target="_blank">
                            <i class="fa-brands fa-facebook text-primary mr-3" style="line-height: 24px;"></i>
                            <p class="m-0">
                                <span class="badge badge-primary-soft" style="font-size:10px">Facebook</span>
                            </p>
                        </a>
                    </div>
                @endif
                @if ($user->partner_info->instagram)
                    <div class="mr-5 mb-3 mb-lg-0">
                        <a class="d-flex" style="text-decoration: none;"
                            href="{{ starts_with($user->partner_info->instagram, ['http://', 'https://']) ? $user->partner_info->instagram : 'http://' . $user->partner_info->instagram }}"
                            target="_blank">
                            <i class="fa-brands fa-instagram text-primary mr-3" style="line-height: 24px;"></i>
                            <p class="m-0">
                                <span class="badge badge-danger-soft" style="font-size:10px">Insta</span>
                            </p>
                        </a>
                    </div>
                @endif
                @if ($user->partner_info->tiktok)
                    <div class=" mb-3 mb-lg-0">
                        <a class="d-flex" style="text-decoration: none;"
                            href="{{ starts_with($user->partner_info->tiktok, ['http://', 'https://']) ? $user->partner_info->tiktok : 'http://' . $user->partner_info->tiktok }}"
                            target="_blank">
                            <i class="fa-brands fa-tiktok text-primary mr-3" style="line-height: 24px;"></i>
                            <p class="m-0">
                                <span class="badge badge-primary-soft" style="font-size:10px">Tiktok</span>
                            </p>
                        </a>
                    </div>
                @endif
            @endif
        </div>

        @if ($user->partner_info->is_self_service_provider == 1)

            @if ($user->partner_info->extra_km_charge_type == 'flat_rate')
                <div class="avilableTime d-flex align-items-baseline">
                    <i class="fas fa-tag text-primary pr-3"></i>
                    <p>{{ $user->partner_info->extra_amount_per_km ?? 0 }} € @lang('Anfahrtpauschale')</p>
                </div>
            @else
                <div class="shop_addr d-flex align-items-baseline">
                    <i class="fas fa-money-bill-1 pr-3 text-primary"></i>
                    <p class=" ">{{ $user->partner_info->no_extra_charge_km ?? 0 }} @lang('km With No Change')</p>
                </div>
                <div class="avilableTime d-flex align-items-baseline">
                    <i class="fas fa-tag text-primary pr-3"></i>
                    <p>{{ $user->partner_info->extra_amount_per_km }} @lang('$ Extra per km')</p>
                </div>
            @endif
        @endif
        <div class="shop_addr d-flex align-items-baseline">
            <i class="fas fa-money-bill-1 pr-3 text-primary"></i>
            <p class=" ">@lang('Online Payment Available: ') @lang($user->partner_info->enable_auto_accept == 1 ? 'Yes' : 'No')</p>
        </div>
        <div class="shop_addr d-flex align-items-baseline">
            {{-- <i class="fas fa-circle-info pr-3 text-primary"></i>
            <p class=" ">@lang('Description: ') {{$user->description}}</p> --}}
        </div>

        <!--
                                                       <div class="avilableTime d-flex align-items-baseline">
                                                           <i class="fas fa-tag text-primary pr-2"></i>
                                                           <p>
                                                               0.6  € {{ getOption('currency') . $user->partner_info->minimum_booking_price }}
                                                            </p>
                                                        </div> -->

    </div>

    {{--    </div> --}}

    <!-- page service start  -->
    <section id="services" class="shop_service bg-light">
        <div class="container">
            <h2 class="text-center font-w-5">@lang('All Services')</h2>
            {{--            @lang('Category Filter') --}}
            {{-- @if (count($parent_categories) > 0)
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-8">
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
            @endif --}}
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <ul
                        class="nav y mt-4 service-category service-parent-category border overflow-auto d-flex justify-content-md-center">
                        <li class="item border-end active" data-id="all" onclick="filterSubcategories('')">
                            <p class="m-0">@lang('All')</p>
                        </li>
                        @foreach ($parent_categories as $cat)
                            <li class="item border-end" data-id="{{ $cat->super_category }}"
                                onclick="filterSubcategories('{{ $cat->super_category }}')">
                                <p class="m-0">{{ $cat->super_category }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Subcategories Row -->
            <div class="row justify-content-center mt-3">
                <div class="col-12 col-lg-8">
                    <div id="subcategories-container" class="d-flex flex-nowrap justify-content-center">
                        @foreach ($sub_categories as $subCat)
                            <div class="subcategory-item " data-id="{{ $subCat->name }}"
                                data-parent-super-category="{{ $subCat->super_category }}" style="display: none;">
                                <p class="m-0 ">{{ $subCat->name }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>


            <script>
                // Function to filter subcategories based on the selected parent category
                function filterSubcategories(superCategory) {
                    // Show all subcategories if 'All' is selected
                    if (superCategory === '') {
                        showAllSubcategories();
                    } else {
                        // Show only the subcategories for the selected super category
                        showSubcategories(superCategory);
                    }
                }

                // JavaScript to toggle the visibility of subcategories based on the selected super category
                function showSubcategories(superCategory) {
                    // Hide all subcategories first
                    document.querySelectorAll('.subcategory-item').forEach(item => {
                        item.style.display = 'none';
                    });

                    // Show subcategories related to the selected parent super_category
                    document.querySelectorAll(`.subcategory-item[data-parent-super-category="${superCategory}"]`).forEach(item => {
                        item.style.display = 'block';
                    });
                }

                // Function to show all subcategories when 'All' is selected
                function showAllSubcategories() {
                    // Show all subcategories
                    document.querySelectorAll('.subcategory-item').forEach(item => {
                        item.style.display = 'block';
                    });
                }
            </script>

            <style>
                .service-parent-category .item {
                    cursor: pointer;
                }

                .subcategory-item {
                    margin: 5px;
                    padding: 10px;
                    border: 1px solid #ddd;
                    border-radius: 5px;
                    text-align: center;
                    background-color: #f8f9fa;
                    white-space: nowrap;
                    /* Prevents text from wrapping */
                }

                #subcategories-container {
                    display: flex;
                    flex-wrap: nowrap;
                    /* Keeps items in a single row */
                    overflow-x: auto;
                    /* Enables horizontal scrolling */
                    -webkit-overflow-scrolling: touch;
                    /* Smooth scrolling on iOS */
                }

                #subcategories-container::-webkit-scrollbar {
                    display: none;
                    /* Optional: Hide scrollbar for cleaner look */
                }
            </style>

            {{-- <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <ul
                        class="nav y mt-2 mb-4 service-category service-sub-category border overflow-auto d-flex justify-content-md-center">
                    </ul>
                </div>
            </div> --}}

            <div id="resultDiv" class="row justify-content-center"></div>

            <div class="loadMoreText row justify-content-center" style="display: none">
                <div class="col-8 col-md-6 text-center">
                    <a href="javascript:;" class="btn btn-dark ">@lang('Load more')</a>
                </div>
            </div>

            <div id="review-tab-32" class="row justify-content-center loading" style="display: none">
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
    </section>
    <!-- page services end  -->


    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="tab">
                        <!-- Nav tabs -->
                        <nav>
                            <div class="nav nav-tabs border-0 " id="nav-tab" role="tablist">
                                <a class="nav-item nav-link ml-0" id="nav-tab1" data-toggle="tab" href="#tab3-1"
                                    role="tab" aria-selected="true">@lang('Description')</a>
                                {{-- <a class="nav-item nav-link d-none" id="nav-tab2" data-toggle="tab" href="#tab3-2"
                                    role="tab" aria-selected="false">@lang('Particularities')</a> --}}
                                <a class="nav-item nav-link reviewsBtn" id="nav-tab3" data-toggle="tab"
                                    href="#review-tab-3" role="tab" aria-selected="false">@lang('Reviews') (
                                    {{ $user->reviews()->count() }} )</a>
                            </div>
                        </nav>
                        <!-- Tab panes -->
                        <div class="tab-content pt-5">
                            <div role="tabpanel" class="tab-pane fade active show" id="tab3-1">
                                <h4 class="mb-3  p-3" style="background-color:#fff; color:#000">@lang('Salon Description')</h4>
                            </div>
                            <div class=" p-3">
                                <p class="mb-0">{{ $user->partner_info->description }}</p>
                            </div>

                            {{-- <div role="tabpanel" class="tab-pane fade " id="tab3-2">
                                <h5 class="mb-3">@lang('Additional information')</h5>
                                <table class="table table-bordered mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="text-danger">@lang('General (Need to make it dynamic)')</td>
                                            <td>@lang('No pets allowed')</td>
                                        </tr>
                                        <tr>
                                            <td>@lang('Products')</td>
                                            <td>@lang('Not tested on animals') </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('Internet')</td>
                                            <td>@lang('Free WiFi')</td>
                                        </tr>
                                        <tr>
                                            <td>@lang('Payment options')</td>
                                            <td>@lang('Cash') | @lang('Card')</td>
                                        </tr>
                                        <tr>
                                            <td>@lang('Position')</td>
                                            <td>@lang('Train Station nearby')</td>
                                        </tr>
                                        <tr>
                                            <td>@lang('Food & Drinks')</td>
                                            <td>@lang('Free drinks & alcoholic drinks')</td>
                                        </tr>
                                        <tr>
                                            <td>@lang('Languages')</td>
                                            <td>@lang('German')</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div> --}}
                            <div role="tabpanel" class="tab-pane fade" id="review-tab-3">
                                <div class="row">
                                    <div class="col-md-7">


                                        <div id="reviewContent" class="row justify-content-center"></div>

                                        <div class="reviewLoadMoreBtn" style="display: none">
                                            <a href="javascript:;" class="btn btn-dark ">@lang('Load more')</a>
                                        </div>

                                        <div class="review_loading" style="display: none">
                                            @for ($i = 0; $i < 4; $i++)
                                                <div class="timeline-item" style="border: none">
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
                                            @endfor
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section id="salonInfo">
        <div class="container">
            <p class="btn btn-primary cursor-text pe-none">@lang('Salon Information')</p>

            <div id="googleMap" data-latitude="{{ $user->partner_info->latitude }}"
                data-longitude="{{ $user->partner_info->longitude }}" style="height: 500px;">

            </div>

            <div class="row mt-5">
                <div class="col-xl-6 col-lg-6 col-sm-12x align-items-baseline border-end position-relative">
                    <div class="checkedBtn"><i class="far fa-check-circle" style="font-size: 17px;padding: 5px;"></i>
                        @lang('Checked') </div>
                    {{-- @if ($user->partner_info->is_self_service_provider) --}}
                    <h6>@lang('Colophon')</h6>
                    <p style="line-height: 1">{{ $user->partner_info->shop_name }}</p>
                    <p style="line-height: 1">{{ $user->partner_info->address }}</p>
                    @if ($user->partner_info->legal_representative)
                        <p style="line-height: 1">@lang('Legal Representative'):
                            {{ $user->partner_info->legal_representative }}</p>
                        <br>
                    @endif
                    <p style="line-height: 1"><a
                            href="mailto:{{ getOption('contact_email') }}">{{ getOption('contact_email') }}</a></p>
                    <br>
                    {{-- <p style="line-height: 1">@lang('Company Register'): {{ $user->partner_info->company_register }}</p> --}}
                    @if ($user->partner_info->company_register_no)
                        <p style="line-height: 1">@lang('Company Register No'):
                            {{ $user->partner_info->company_register_no }}</p>
                        <br>
                    @endif

                    @if ($user->partner_info->vat_no)
                        <p style="line-height: 1">@lang('Rechtsform'): {{ $user->partner_info->vat_no }}</p>
                        <br>
                    @endif
                    <p style="line-height: 1">@lang('Platform of the EU-Commission for online dispute resolution'): </p>
                    <a href="https://ec.europa.eu/consumers/odr" target="_blank"
                        rel="noopener noreferrer">https://ec.europa.eu/consumers/odr</a>
                    {{-- @else
                        <strong>Address:</strong>
                        <p>{{ $user->partner_info->address }}</p>
                    @endif --}}
                </div>

                <div class="col-xl-6 col-lg-6 col-sm-12 mt-6 mt-sm-0 p-3">
                    <div class="available_day pl-xl-10 pl-lg-10 pl-md-0 pl-sm-0">

                        @foreach ($schedule_data as $schedule)
                            <li class="d-flex justify-content-between {{ $schedule->closed ? 'offDay' : 'openDay' }} ">
                                <p>{{ __($schedule->day) }}</p>
                                @if ($schedule->closed)
                                    <p>@lang('Closed')</p>
                                @else
                                    <p>{{ date('H:i', strtotime($schedule->open_time)) }} -
                                        {{ date('H:i', strtotime($schedule->close_time)) }}</p>

                                    {{-- <p>{{ strftime('%H:%M', strtotime($schedule->open_time)) }} -
                                        {{ strftime('%H:%M', strtotime($schedule->close_time)) }}
                                    </p> --}}
                                @endif
                            </li>
                        @endforeach

                        </ul>

                    </div>

                </div>

            </div>
        </div>
    </section>



    <section id="top_salon">
        <div class="container">
            @if (isset($nearby_salons) && $nearby_salons != null && $nearby_salons->count() > 0)
                <p class="btn btn-primary pe-none">@lang('Salon nearby')</p>
            @endif
            <!-- / .row -->
        </div>
        <div class="container text-center">
            <div class="row justify-content-center">
                @if (isset($nearby_salons) && $nearby_salons != null)
                    @forelse($nearby_salons as $salon)
                        @if ($salon->distance <= 50)
                            <div class="col-xl-3 col-lg-3 col-sm-6 mt-6 mt-sm-0 p-3">
                                <div class="card border-0 shadow-primary">
                                    <img src="{{ asset($salon->cover_photo) }}" class="card-img-top" alt="">
                                    <div class="card-body text-start">
                                        <a href="{{ url('salon/' . $salon->slug) }}"
                                            class="card-title card-title font-w-3 text-dark text-decoration-none">{{ $salon->shop_name }}</a>
                                        <p class="card-text mb-2 text-primary">5.0 <span class="font_size_13">&#xf005
                                                &#xf005
                                                &#xf005 &#xf005 &#xf005</span></p>
                                        <small class="text-muted"><span>&#xf3c5</span> {{ $salon->address }}</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <p>@lang('No Nearby salon found!')</p>
                    @endforelse
                @endif
            </div>
        </div>

    </section>

    {{-- cart start --}}

    @php
        $total_price = 0;
        $productsUserId = 0;
        if (Auth::check()) {
            if (App\Models\Cart::where('user_id', Auth::user()->id)->exists()) {
                $cart_items = App\Models\Cart::where('user_id', Auth::user()->id)->first();
                $partnerId = $cart_items->partner_id;
                $cart_items = json_decode($cart_items->cart_items);
                var_dump($cart_items);
                if (count($cart_items) > 0) {
                    foreach ($cart_items as $cart_item) {
                        // && $productsUserId!==Auth::user()->id
                        $productsUserId = App\Models\Product::find($cart_item->product_id)->user_id;

                        $total_price = (int) $total_price + (int) $cart_item->price;
                    }
                }
            } else {
                $cart_items = [];
            }
        } else {
            //if not login
            if (session()->has('cart_items')) {
                $cart_items = session()->get('cart_items');
                $cart_items = json_decode($cart_items);

                if (count($cart_items) > 0) {
                    foreach ($cart_items as $cart_item) {
                        $total_price = $total_price + $cart_item->price;
                    }
                }
            } else {
                $cart_items = [];
            }
        }

    @endphp

    <div
        class="justify-content-center position-fixed bottom-0 book_btn_section w-100 z-index-1 {{ count($cart_items) > 0 && $productsUserId !== Auth::user()->id ? 'book_btn_section_show' : '' }}">
        <div class="col-12 d-flex justify-content-center text-center">
            <p class=" border fs-5  m-0 text-muted text-start w-100"
                style="padding: 15px 10px; background-color: #f4e1b6; "><span
                    id="cartTotalService">{{ count($cart_items) }}</span> @lang('Services') <span
                    class="text-dark font-w-7">
                    {{ App\Models\Setting::getOption('currency') }}<span
                        id="cartTotalPrice">{{ $total_price }}</span></span></p>
            <a href="{{ url('/cart') }}" class=" btn btn-primary fs-5 h-100 m-0 rounded-0 w-50"
                style="padding: 25px 10px !important;">@lang('Book an appointment') </a>
        </div>
    </div>

    {{-- cart end --}}
    {{-- @if ($partnerData)
        @if ($whatsappNumber)
            <a href="javascript:void(0);" class="whatsapp-float" onclick="openWhatsAppChatForPartner()">
                <i class="fab fa-whatsapp my-float"></i>
            </a>
        @endif
    @endif --}}

    <script>
        function openWhatsAppChatForPartner() {
            const phoneNumber = "{{ $whatsappNumber }}"; // Format number for WhatsApp
            const message = "Hallo ich komme von FineMe und würde gerne einen Termin ausmachen...";
            const whatsappUrl = "https://api.whatsapp.com/send/?phone=" + phoneNumber + "&text=" + message;
            window.open(whatsappUrl, "_blank"); // Open in a new tab
        }
    </script>





    <style>
        /* .whatsapp-inline{
                display: none;
            } */
        /* rabia css */
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 105px;
            right: 25px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
        }


        #whatsappModal .modal-dialog {
            position: fixed;
            bottom: -10px;
            right: 0;
            margin-right: 20px;
            margin-bottom: 20px;
        }

        #whatsappModal .close {
            height: 30px !important;
            width: 30px !important;
            border-radius: 50%;
            border: 0px !important;
            background: #000;
            opacity: 0.7;
        }

        #whatsappModal .modal-header {
            background-color: #25d366;
            border-radius: 30px 30px 0px 0px;
            color: #fff;


        }

        #whatsappModal .modal-content {
            border-radius: 30px;
            width: 400px !important;
            border: none !important;

        }

        .cross {
            color: #fff !important;
            font-size: 18px !important;
        }

        .open-btn {
            border-radius: 30px;
            background: #25d366;
            border: none;
            padding: 18px 40px 18px 40px !important;
            font-size: 16px !important;
        }

        .open-btn:hover {
            background: #25d366;
            border: none !important;
        }

        .chat-bubble {
            position: relative;
            background-color: #fff;
            border-radius: 20px;
            padding: 10px 20px;
            margin-left: 10px !important;
            width: 350px !important;
            text-align: left;
            font-family: 'Arial', sans-serif;
            color: #333;
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, .3));
            transform: translateZ(0);
        }

        .chat-bubble p {
            margin: 4px 0;
        }

        .chat-bubble::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 50%;
            width: 0;
            height: 0;
            border: 20px solid transparent;
            border-right-color: #FFFFFF;
            border-left: 0;
            margin-top: -20px;

        }

        .my-float {
            margin-top: 16px;
        }


        /* Hide the bottom-right WhatsApp button on mobile and show it in the header */
        @media (max-width: 768px) {
            .whatsapp-float {
                display: none;
            }

            .head_btn .whatsapp-inline {
                display: inline-block;
                background-color: #25d366;
                color: #FFF;
                border-radius: 50px;
                padding: -4px;
                font-size: 20px;
                margin-right: 8px;
            }
        }

        /* rabia css end */
    </style>

    <div id="serviceItemModalContent"></div>
@endsection

@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp

@push('script')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $api_key }}&callback=initMap&v=weekly" async></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        //reviewsBtn
        function copyURL() {
            var dummyInput = document.createElement('input');
            dummyInput.setAttribute('value', window.location.href);
            document.body.appendChild(dummyInput);
            dummyInput.select();
            document.execCommand('copy');
            document.body.removeChild(dummyInput);
            // alert('URL copied to clipboard: ' + window.location.href);
            Toast.fire({
                icon: "success",
                title: "Url copied to clicpboard"
            });
        }

        $(document).on('click', '.reviewsBtn', function() {
            // $('#nav-tab3').click()
            getReviewByAjax()
        });

        $('.reviewLoadMoreBtn').click(function() {
            $(this).hide()
            getReviewByAjax()
        })

        $('#reviewbtnn').click(function() {
            $("qasimr").addClass("active");
            $("qasim").removeClass("active");
        })

        let user_id = "{{ $user->id }}";
        let per_page_review = 6;
        let total_review_page = 1;
        let review_page = 0;

        async function getReviewByAjax() {

            if (total_review_page > review_page) {
                $('.review_loading').show();
                try {
                    review_page++
                    const response = await axios.get("/get/review/ajax?user_id=" + user_id + "&per_page=" +
                        total_review_page +
                        "&page=" + review_page);
                    if (response.data) {
                        total_review_page = response.data.total_page
                        $('.review_loading').hide();
                        if (total_review_page == review_page) {
                            $('.reviewLoadMoreBtn').hide();
                        } else {
                            $('.reviewLoadMoreBtn').show();
                        }
                        if (review_page == 1) {
                            $('#reviewContent').html(response.data.html)

                        } else {
                            $('#reviewContent').append(response.data.html)

                        }
                    }

                } catch (error) {
                    console.error(error.response.data);
                }

            }
        }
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
                zoom: 16,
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
        // Set initial variables
        let per_page = 4;
        let parent_cat_id = 'all';
        let category_id = 'all';
        let total_page = 1;
        let page = 0;

        getAjaxPosts();

        async function getAjaxPosts() {
            if (total_page > page) {
                $('.loading').show();
                try {
                    page++;
                    const response = await axios.get(
                        `/get-ajax/partner-services?user_id=${user_id}&category_id=${category_id}&parent_cat_id=${parent_cat_id}&per_page=${per_page}&page=${page}`
                        );

                    if (response.data) {
                        $('.totalItem').text(response.data.total);
                        total_page = response.data.total_page;
                        $('.loading').hide();
                        $('.loadMoreText').toggle(total_page > page);

                        if (page === 1) {
                            $('#resultDiv').html(response.data.html);
                        } else {
                            $('#resultDiv').append(response.data.html);
                        }
                    }
                } catch (error) {
                    console.error(error.response.data);
                }
            }
        }

        // Handle clicks on parent category items
        $('.service-parent-category').on('click', '.item', function() {
            $('.service-parent-category .item').removeClass('active');
            $(this).addClass('active');

            parent_cat_id = $(this).data('id');
            category_id = 'all';
            page = 0;
            getAjaxPosts();

            // Fetch subcategories if a specific parent category is selected
            if (parent_cat_id !== 'all') {
                axios.get(`/category/get-subcategory/${parent_cat_id}`)
                    .then(function(response) {
                        let html =
                            '<li class="item active border-end" data-id="all"><p class="m-0">@lang('All')</p></li>';
                        response.data.forEach(subCat => {
                            html +=
                                `<li class="item border-end" data-id="${subCat.id}"><p class="m-0">${subCat.name}</p></li>`;
                        });
                        $('.service-sub-category').html(html);
                    })
                    .catch(console.error);
            } else {
                $('.service-sub-category').html('');
            }
        });

        $('#subcategories-container').on('click', '.subcategory-item', function() {
            $('.subcategory-item').removeClass('active');
            $(this).addClass('active');

            // Set category_id based on the clicked subcategory
            category_id = $(this).data('id');
            page = 0;
            getAjaxPosts();
        });

        // Load more data when scrolling down
        $(window).scroll(function() {
            if (total_page > page && $(window).scrollTop() + $(window).height() >= $(document).height() - 1080) {
                getAjaxPosts();
            }
        });

        // Manually load more data when clicking "Load More" text
        $('.loadMoreText').click(function() {
            $(this).hide();
            getAjaxPosts();
        });
    </script>
    {{-- <script>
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
                    const response = await axios.get("/get-ajax/partner-services?user_id=" + user_id + "&category_id=" +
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

            p_cat = $(this).data('id')
            category_id = 'all';

            page = 0 //reset page
            getAjaxPosts()

            if (parent_cat_id != 'all') {
                axios.get("/category/get-subcategory/" + p_cat)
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
    </script> --}}

    {{-- cart js start --}}
    <script>
        $(document).ready(function() {
            let partner_id = "{{ $user->partner_info->id }}"
            let required_clear_cart = "{{ $required_clear_cart }}"

            $('body').on('click', '.add_cart_btn', function() {
                if (required_clear_cart) {
                    Swal.fire({
                        title: "{{ __('Cart Alert') }}",
                        text: "{{ __('You can not booking from two different salons in a single appoinment. Do you want to empty cart and add a new booking? or keep your current booking.') }}",
                        icon: "warning",
                        showCancelButton: !0,
                        buttonsStyling: !1,
                        confirmButtonText: "{{ __('Clear Cart') }}",
                        cancelButtonText: " {{ __('Keep Current') }}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-danger",
                            cancelButton: "btn fw-bold btn-active-light-primary"
                        }
                    }).then((function(o) {
                        if (o.value) { //if agree
                            $.ajax({
                                type: "GET",
                                url: "{{ url('cart/clear') }}",
                                data: {},
                                success: function(res) {
                                    if (res.success) {
                                        Swal.fire({
                                            text: res.message,
                                            icon: "success",
                                            buttonsStyling: !1,
                                            confirmButtonText: " {{ __('Ok, got it!') }}",
                                            customClass: {
                                                confirmButton: "btn fw-bold btn-primary"
                                            }
                                        }).then((function() {
                                            //success
                                            location.reload();
                                        }))
                                    }
                                }
                            });

                        }

                    })) //swal end
                } else { //add to cart

                    $(this).removeClass('btn-outline-primary')
                    $(this).addClass('badge-success-soft')
                    $(this).text('{{ __('Selected') }}')
                    $(this).removeClass('add_cart_btn')
                    $(this).addClass('remove_cart_item')

                    let product_id = $(this).data('id')
                    let price = $(this).data('price')

                    let total_products = $('#cartTotalService').text()
                    let total_price = $('#cartTotalPrice').text()

                    total_price = parseFloat(total_price) + parseFloat(price)

                    $('#cartTotalService').text(parseInt(total_products) + 1)
                    $('#cartTotalPrice').text(total_price)
                    $('.book_btn_section').addClass('book_btn_section_show')

                    //send backend save request
                    axios.post('/cart/save', {
                            product_id: product_id,
                            partner_id: partner_id,
                        })
                        .then(function(response) {
                            console.log(response);
                            if (!response.data.success) {
                                Swal.fire({
                                    icon: 'error',
                                    title: "{{ __('Cart Alert') }}",
                                    text: response.data.message,
                                })
                            } //end if

                        })
                        .catch(function(error) {
                            console.log(error);
                        });
                    //send backend save request
                }

            })

            $('body').on('click', '.remove_cart_item', function() {

                $(this).addClass('btn-outline-primary')
                $(this).text('{{ __('Choose') }}')
                $(this).removeClass('badge-success-soft')
                $(this).removeClass('remove_cart_item')
                $(this).addClass('add_cart_btn')

                let product_id = $(this).data('id')
                let price = $(this).data('price')

                let total_products = $('#cartTotalService').text()
                let total_price = $('#cartTotalPrice').text()

                total_price = parseFloat(total_price) - parseFloat(price)
                total_products = parseInt(total_products) - 1;

                if (total_products == 0) {
                    $('.book_btn_section').removeClass('book_btn_section_show')
                } else {
                    $('.book_btn_section').addClass('book_btn_section_show')
                }

                $('#cartTotalService').text(total_products)
                $('#cartTotalPrice').text(total_price)


                //send backend save request
                axios.post('/cart/save', {
                        product_id: product_id,
                        remove_cart: true,
                    })
                    .then(function(response) {
                        console.log(response);
                    })
                    .catch(function(error) {
                        console.log(error);
                    });
                //send backend save request
            })
        })
    </script>
    {{-- cart js end --}}


    <script>
        $('#resultDiv').on('click', '.showServiceDetails', function() {
            var item_id = $(this).data('id')

            axios.get("{{ url('/get-ajax/partner-service-details') }}" + "/" + item_id)
                .then(function(response) {
                    $('#serviceItemModalContent').html(response.data.html)
                    $('#serviceItemModal').modal('show')

                })
                .catch(function(error) {
                    console.log(error);
                });
        })
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.shop_carousel').on('init', function(event, slick) {
                $('.hide-until-loaded').removeClass('hide-until-loaded').addClass('show-on-load');
            });
            $('.shop_carousel').slick({
                dots: true,
                infinite: false,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 1,
                responsive: [

                    {
                        breakpoint: 1025,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 800,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                    },

                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                    // You can unslick at a given breakpoint now by adding:
                    // settings: "unslick"
                    // instead of a settings object
                ]
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.popup-gallery').magnificPopup({
                delegate: 'a',
                type: 'image',

                mainClass: 'mfp-with-zoom', // this class is for CSS animation below

                zoom: {
                    enabled: true, // By default it's false, so don't forget to enable it

                    duration: 300, // duration of the effect, in milliseconds
                    easing: 'ease-in-out', // CSS transition easing function

                    // The "opener" function should return the element from which popup will be zoomed in
                    // and to which popup will be scaled down
                    // By defailt it looks for an image tag:
                    opener: function(openerElement) {
                        // openerElement is the element on which popup was initialized, in this case its <a> tag
                        // you don't need to add "opener" option if this code matches your needs, it's defailt one.
                        return openerElement.is('img') ? openerElement : openerElement.find('img');
                    }
                }

            });


            $('#favouritee').on('click', function() {
                var user_id = $(this).attr("data-id");
                // var login_user_id = {{ Auth::check() ? auth()->user()->id : null }};
                var data = {
                    _token: '{{ csrf_token() }}', // Include the CSRF token
                    // liker_id: login_user_id,
                    partner_id: user_id
                };
                // Make the Ajax request using jQuery
                $.ajax({
                    url: "{{ route('save.is_favourite') }}", // Use the route name defined in the web.php file
                    type: 'POST',
                    data: data,
                    success: function(response) {

                        // Handle the successful response
                        console.log(response);

                        if (response) {
                            if ($("#favouritee").hasClass("btn-primary")) {
                                $("#favouritee").removeClass("btn-primary");
                                $("#favouritee").addClass("text-primary");
                            } else {
                                $("#favouritee").addClass("btn-primary");
                                $("#favouritee").removeClass("text-primary");
                            }
                        }
                    },
                    error: function(xhr) {
                        // Handle the error
                        window.location.href = '{{ route('user.login') }}';
                        // console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>

    <script src="{{ asset('admin/fencybox/fancybox.umd.js') }}"></script>
    <script type="text/javascript">
        Fancybox.bind("#shop_carousel_wrapper a", {});
    </script>
@endpush
