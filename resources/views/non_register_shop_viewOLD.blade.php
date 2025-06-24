@extends('layout.app')
@php
    $title;
    $meta_description;
    // dd($title , $meta_description);
@endphp
 
@section('title', $title)
@section('meta_description', $meta_description)

{{-- @section('meta_title', $title) --}}

@php
    // dd($title);
@endphp

{{-- @section('title', $title) --}}

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    {{--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/tomickigrzegorz/autocomplete@1.8.6/dist/css/autocomplete.min.css"/> --}}
    <style type="text/css">
        #map {
            height: 70vh;
        }
    </style>

    <style>
        body {
            font-family: "Outfit", sans-serif;
            position: relative;
        }

        .listing-wrapper,
        .partner-section-wrapper,
        .form-stapper-wrapper {
            background-color: #FAFAFA;
        }

        .page-breadcrumb-wrapper {
            position: fixed;
            width: 100%;
            background-color: #FAFAFA;
        }

        .listing-content-wrapper {
            margin-top: 52px;
            padding-top: 30px;
        }

        .page-breadcrumb-list ul {
            padding: 14px 0px;
            margin-bottom: 0px;
        }

        .page-breadcrumb-list ul li {
            display: inline-block;
            margin-right: 10px;
        }

        .page-breadcrumb-list ul li:last-child {
            margin-right: 0px;
        }

        .page-breadcrumb-list ul li a {
            color: #4A4A4A;
            text-decoration: none;
            font-weight: 400;
            transition: all 0.3s ease-in-out;
        }

        .page-breadcrumb-list ul li a:hover {
            color: #e19e10;
            transition: all 0.3s ease-in-out;
        }

        .listing-content p {
            font-size: 14px;
            font-weight: 300;
            line-height: 16px;
            text-align: left;
            color: #000000B2;
        }

        .partner-detail {
            border-bottom: 1px solid #0000000F;
        }

        .partner-section-wrapper {
            padding-top: 30px;
        }

        .partner-form h3,
        .map-title {
            font-size: 18px;
            font-weight: 500;
            line-height: 19px;
            text-align: left;
            color: #222222;
        }

        .about-partner {
            font-size: 14px;
            font-weight: 300;
            line-height: 16px;
            text-align: left;
            color: #000000B2;
        }

        .partner-form-card {
            width: 100%;
            background-color: #fff;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #0000000F;
        }

        .partner-detail-list {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .partner-detail-list p {
            font-size: 16px;
            font-weight: 500;
            line-height: 21px;
            text-align: center;
            text-transform: capitalize;
        }

        .detail-value {
            text-align: right;
            font-size: 16px;
            font-weight: 300 !important;
            line-height: 21px;
        }

        .card-header {
            border-bottom: 1px solid #0000000F;
            background-color: #fff;
        }

        .card-header a {
            color: #CA9E3F;
            font-size: 12px;
            font-weight: 300;
            line-height: 16px;
            text-align: right;
            width: 100%;
            display: block;
        }

        .form-title {
            font-size: 20px;
            font-weight: 500;
            line-height: 27px;
            text-align: left;
            color: #131A29;
        }

        .card-form-note {
            font-family: "Poppins", sans-serif;
            font-size: 14px;
            font-weight: 400;
            line-height: 18px;
            text-align: left;
            color: #00000080;
        }

        .card-body form .text-input {
            width: 100%;
            height: 40px;
            background-color: #0000000D;
            font-family: "Poppins", sans-serif;
            font-size: 14px;
            font-weight: 400;
            line-height: 18px;
            text-align: left;
            color: #000000B2;
            border: none !important;
            box-shadow: none !important;
            border-radius: 4px !important;
            outline: none !important;
            padding-left: 8px;
        }

        .card-body form .text-input::placeholder {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 400;
            line-height: 18px;
            text-align: left;
            color: #000000B2;
        }

        .check-box-wrapper {
            display: flex;
            align-items: center;
        }

        .check-box-wrapper input {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 1px solid #D0D5DD;
        }

        .check-box-wrapper label {
            font-family: 'Poppins', sans-serif;
            font-size: 10px;
            font-weight: 400;
            line-height: 13px;
            text-align: left;
            margin-left: 10px;
            color: #00000080;
        }

        .submit-btn {
            font-size: 20px;
            font-weight: 500;
            line-height: 32px;
            text-align: center;
            width: 100%;
            height: 48px;
            background-color: #CA9E3F !important;
            color: #fff !important;
            border: 1px solid #CA9E3F !important;
            padding: 8px 16px 8px 16px;
            border-radius: 8px;
            text-transform: capitalize;
            margin-top: 20px;
        }

        .form-stapper-wrapper {
            padding: 40px 0px;
        }

        .stepper-heading {
            font-size: 18px;
            font-weight: 500;
            line-height: 19px;
            text-align: left;
            color: #222222;
        }

        .stepper-card {
            background-color: #fff;
            border: 1px solid #0000000F;
            padding: 24px;
            border-radius: 15px;
        }

        .stepper-card ul {
            list-style: none;
            padding-left: 0px;
        }

        .stepper-card ul li {
            font-size: 14px;
            font-weight: 300;
            line-height: 16px;
            text-align: left;
            color: #000000E5;
            margin-bottom: 10px;
            position: relative;
            padding-left: 25px;
        }

        .stepper-card ul li::before {
            content: '';
            width: 16px;
            height: 16px;
            background-image: url({{ asset('frontend/images/non_partners/tick.svg') }});
            background-repeat: no-repeat;
            position: absolute;
            left: 0;
            top: 2px;
        }

        .stepper-btn {
            border: 1px solid #CA9E3F;
            background-color: #CA9E3F;
            border-radius: 8px;
            height: 48px;
            padding: 8px 16px;
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            line-height: 32px;
            text-align: center;
            cursor: pointer;
            /* Add this to indicate it's clickable */
            text-decoration: none;
        }

        /* Ensure button stays visible on hover */
        .stepper-btn:hover {
            background-color: #B88B2F;
            /* Slightly darker shade */
            border: 1px solid #B88B2F;
            color: #fff;
            text-decoration: none;
        }


        @media (max-width: 992px) {
            .listing-content>div {
                justify-content: flex-start !important;
            }

            .partner-form-card {
                padding: 10px !important;
            }

            .stepper-card {
                padding: 12px !important;
            }

            .partner-detail,
            .listing-content-wrapper {
                padding-left: 15px;
                padding-right: 15px;
            }
        }


        /*/--- calendar ---/*/
        .ui-datepicker table {
            width: 100%;
            font-size: .9em;
            border-collapse: separate;
        }

        .ui-datepicker .ui-datepicker-next {
            right: 1px !important;
        }

        .ui-datepicker .ui-datepicker-prev {
            left: 1px !important;
        }

        .ui-corner-all {
            background-color: transparent !important;
            border: none !important;
            outline: none !important;
            top: 1px !important;
        }

        .ui-datepicker-header {
            background-color: #fff;
            color: white;
            text-align: center;
            font-family: "Outfit", sans-serif !important;
            padding: 10px;
            height: 40px;
            border-radius: 8px 8px 0px 0px;
            border: none !important;
        }

        .ui-datepicker-title {
            color: #000 !important;
            font-family: "Outfit", sans-serif !important;
        }

        .ui-widget.ui-widget-content {
            width: 100%;
            border: none !important;
        }

        .ui-datepicker-prev span,
        .ui-datepicker-next span {
            display: none;
        }

        .ui-datepicker-prev:after {
            font-size: 2rem;
            float: left;
            margin-left: 10px;
            cursor: pointer;
        }

        .ui-datepicker-next:after {
            float: right;
            font-size: 2rem;
            margin-right: 10px;
            cursor: pointer;
        }

        .ui-datepicker-calendar th {
            padding: 10px;
            color: #C4C4C4;
            font-weight: 500 !important;
            font-size: 20px !important;
            line-height: 32px;
            font-family: 'outfit', sans-serif;
        }

        .ui-datepicker-calendar {
            text-align: center;
            margin: 0 auto;
            padding: 8px;
        }

        .ui-datepicker-title {
            padding: 10px;
        }

        .ui-datepicker-calendar td {
            padding: 4px 0px;
        }

        .ui-datepicker-calendar .ui-state-default {
            text-decoration: none;
            border-radius: 8px;
            border: none;
            text-align: center;
            font-family: "Outfit", sans-serif;
            font-size: 16px;
            font-weight: 500;
            line-height: 32px;
            color: #00000080;
        }

        .ui-datepicker-calendar .ui-state-active {
            color: #fff;
            border: 1px solid #000;
            background: #000;
            border-radius: 8px;
        }

        .datepicker-wrapper {
            border: 1px solid #0000000F;
            border-radius: 16px;
            padding: 20px;
            background-color: #fff;
        }

        .datepicker-btn {
            font-size: 16px;
            font-weight: 500;
            line-height: 32px;
            padding: 8px 16px 8px 16px;
            border-radius: 8px;
            text-align: center;
            color: #fff;
            background-color: #CA9E3F;
            border: 1px solid #CA9E3F;
            width: 100%;
        }

        /*/--- time slots card ---/*/
        .time-slot-wrapper {
            border: 1px solid #0000000F;
            border-radius: 16px;
            padding: 20px;
            background-color: #fff;
        }

        .time-slots label {
            width: 100%;
            height: 58px;
            border-radius: 8px;
            padding: 8px;
            background-color: #F5F5F5;
            font-family: "Outfit", sans-serif;
            font-size: 20px;
            font-weight: 500;
            line-height: 32px;
            text-align: center;
            color: #00000080;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .time-slots label:hover {
            background-color: #ededed;
        }

        input[type="radio"]:checked+label {
            background-color: black;
            color: white;
        }

        #time-slot-container,
        #form-container {
            display: none;
        }

        .datepicker-btn:disabled,
        .timepicker-btn:disabled {
            /* background: #CA9E3F; */
            cursor: not-allowed;
        }
        .headingH3{
            /* padding-top: 22%; */
            justify-content: center;
            text-align: center

        }

        
        .whatsappdiv {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 100%;
            height: 100%;
            margin: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh; /* Centers vertically within the viewport */
        }

        .headingH3 {
            justify-content: center;
            text-align: center;
        }

        .call-div{
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 100%;
            height: 100%;
            margin: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh; /* Centers vertically within the viewport */
         }
        @media (max-width: 768px) {
            .whatappAndcalldivs{
                margin-bottom: 30px;
            }
            .whatsappdiv {
                padding: 20px;
                min-height: auto;
                margin: 0;
                align-items: center; /* Keeps content horizontally centered */
                justify-content: flex-start; /* Align content to the top */
            }
            .call-div {
                padding: 20px;
                min-height: auto;
                margin: 0;
                align-items: center; /* Keeps content horizontally centered */
                justify-content: flex-start; /* Align content to the top */
            }
            .headingH3{
                padding-top: 2%;
                padding-bottom: 2%;
            }
            .ui-datepicker table {
                width: 100%;
                font-size: .6em !important;
            }
        }
    </style>


    <section class="listing-wrapper">
        <div class="container">
            <div class="row">
                <!-- Breadcrumb -- Start Here-->
                <div class="col-lg-12">
                    <div class="page-breadcrumb-wrapper" style="position: initial">
                        <div class="page-breadcrumb-list">
                            <ul class="list-unstyled">
                                <li>
                                    <a href="{{ url('/') }}">@lang('Statseite')</a>
                                </li>
                                <li>
                                    <img src="{{ asset('frontend/images/non_partners/chevron-right.png') }}">
                                </li>
                                <li>
                                    @php
                                        if (
                                            isset($partner->main_category_name) &&
                                            $partner->main_category_name == 'Mobiler Friseur'
                                        ) {
                                            $catname = 'mobiler-friseur';
                                        } else {
                                            $catname = strtolower($partner->main_category_name);
                                        }

                                        $url = url()->previous();
                                        if (!$url || $url == null) {
                                            $url = 'search/' . $catname . '/' . $partner->city_breadcrumb;
                                        }

                                    @endphp
                                    <a
                                        href="{{ url($url) }}">{{ $partner->main_category_name ?? 'mobiler-friseur' }}</a>
                                </li>
                                <li>
                                    <img src="{{ asset('frontend/images/non_partners/chevron-right.png') }}">
                                </li>
                                <li>
                                    <a href="{{ url($url) }}">{{ $partner->city ?? '' }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Breadcrumb -- End's Here-->

                <!-- Listing Content -- Start Here -->
                <div class="col-lg-12">
                    <div class="listing-content-wrapper mt-0">
                        <div class="listing-top-content-wrapper">
                            <div class="listing-top-content">
                                <h1>{{ $partner->username ?? '' }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Listing Content -- End's Here -->

                <div class="col-lg-12">
                    <div class="partner-detail">
                        <div class="row">
                            <div class="col-lg-6">
                                <!-- Listing Content -- Start Here -->
                                <div class="listing-wrapper">
                                    <div class="listing-content">
                                        <div class="">
                                            <p>
                                                <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M4.75 11.9047C3.36148 12.5172 2.5 13.3708 2.5 14.3149C2.5 16.1789 5.85786 17.6899 10 17.6899C14.1421 17.6899 17.5 16.1789 17.5 14.3149C17.5 13.3708 16.6385 12.5172 15.25 11.9047M14.5 7.18994C14.5 10.2377 11.125 11.6899 10 13.9399C8.875 11.6899 5.5 10.2377 5.5 7.18994C5.5 4.70466 7.51472 2.68994 10 2.68994C12.4853 2.68994 14.5 4.70466 14.5 7.18994ZM10.75 7.18994C10.75 7.60415 10.4142 7.93994 10 7.93994C9.58579 7.93994 9.25 7.60415 9.25 7.18994C9.25 6.77573 9.58579 6.43994 10 6.43994C10.4142 6.43994 10.75 6.77573 10.75 7.18994Z"
                                                        stroke="black" stroke-opacity="0.7" stroke-width="1.2"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span>{{ $partner->address ?? '' }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Listing Content -- End's Here -->
                            </div>
                            <div class="col-lg-6">
                                <!-- Listing Content -- Start Here -->
                                <div class="listing-wrapper">
                                    <div class="listing-content">
                                        <div class="d-flex justify-content-end align-items-center">
                                            <button type="button" data-toggle="modal" data-target="#exampleModal"
                                                style="background: transparent;border: none;">
                                                <p class="p-0 mb-0">
                                                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_165_2312)">
                                                            <path
                                                                d="M6.875 3.18996H4.25C3.1999 3.18996 2.67485 3.18996 2.27377 3.39432C1.92096 3.57409 1.63413 3.86093 1.45436 4.21373C1.25 4.61481 1.25 5.13986 1.25 6.18996V11.44C1.25 12.4901 1.25 13.0151 1.45436 13.4162C1.63413 13.769 1.92096 14.0558 2.27377 14.2356C2.67485 14.44 3.1999 14.44 4.25 14.44H9.5C10.5501 14.44 11.0751 14.44 11.4762 14.2356C11.829 14.0558 12.1159 13.769 12.2956 13.4162C12.5 13.0151 12.5 12.4901 12.5 11.44V8.81496M4.99998 10.69H6.04657C6.35231 10.69 6.50518 10.69 6.64904 10.6554C6.77658 10.6248 6.89852 10.5743 7.01036 10.5058C7.1365 10.4285 7.2446 10.3204 7.46079 10.1042L13.4375 4.12746C13.9553 3.60969 13.9553 2.77023 13.4375 2.25246C12.9197 1.73469 12.0803 1.73469 11.5625 2.25246L5.58577 8.22917C5.36958 8.44536 5.26149 8.55346 5.18418 8.6796C5.11565 8.79145 5.06514 8.91338 5.03452 9.04092C4.99998 9.18478 4.99998 9.33765 4.99998 9.64339V10.69Z"
                                                                stroke="black" stroke-opacity="0.7" stroke-width="1.2"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_165_2312">
                                                                <rect width="15" height="15" fill="white"
                                                                    transform="translate(0 0.689941)" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                    <span>@lang('Änderungen vorschlagen')</span> <!--Suggest Changes-->
                                                </p>
                                            </button>
                                            <button type="button" data-toggle="modal" data-target="#exampleModalDelete"
                                                style="background: transparent;border: none;">
                                                <p class="p-0 mb-0">
                                                    <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M6.83333 2.68994H11.1667M2.5 4.85661H15.5M14.0556 4.85661L13.5491 12.4539C13.4731 13.5937 13.4351 14.1636 13.1889 14.5958C12.9722 14.9762 12.6452 15.2821 12.2512 15.473C11.8036 15.6899 11.2325 15.6899 10.0901 15.6899H7.90992C6.76754 15.6899 6.19636 15.6899 5.7488 15.473C5.35477 15.2821 5.02784 14.9762 4.8111 14.5958C4.56491 14.1636 4.52692 13.5937 4.45093 12.4539L3.94444 4.85661M7.55556 8.10661V11.7177M10.4444 8.10661V11.7177"
                                                            stroke="black" stroke-opacity="0.7" stroke-width="1.2"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                    <span>@lang('Eintrag löschen')</span> <!-- Delete Entry -->
                                                </p>
                                            </button>

                                        </div>
                                    </div>
                                </div>
                                <!-- Listing Content -- End's Here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="partner-section-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 whatappAndcalldivs">
                    <!-- date picker -->
                    @php
                        // Check if partner's phone number matches the German mobile number format
                        $isGermanMobile =
                            isset($partner->phone_number) &&
                            preg_match('/^\+49(1[5-7]|71)\d{7,9}$/', $partner->phone_number);
                            $isLandline = isset($partner->phone_number) && preg_match('/^\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$/', $partner->phone_number);

                    @endphp

                    @if ($isLandline)
                    <!-- Call Button UI Section for Landline Numbers -->
                    <div class="call-div" style="">
                        <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 15px;" class="headingH3">Kontakt über Telefon</h3>
                        <p style="color: #555; font-size: 1rem; margin-bottom: 20px;">
                            Für schnelle Antworten können Sie den Anbieter direkt anrufen.
                        </p>
                        <a href="tel:{{ str_replace('+', '', $partner->phone_number) }}">
                            <button style="background-color: #ca9e3f; color: #fff; padding: 10px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; width: 200px; display: inline-block;">
                                Jetzt anrufen
                            </button>
                        </a>
                    </div>
                    @elseif ($isGermanMobile)
                    <!-- WhatsApp UI Section -->
                    <div class="whatsappdiv" style="">
                        <h3 style="color: #333; font-size: 1.2rem; margin-bottom: 15px;" class="headingH3">Kontakt über WhatsApp</h3>
                        <p style="color: #555; font-size: 1rem; margin-bottom: 20px;">
                            Für schnelle Antworten können Sie den Anbieter direkt auf WhatsApp kontaktieren. Klicken Sie unten, um den Chat zu starten.
                        </p>
                        <a href="https://api.whatsapp.com/send/?phone={{ str_replace('+', '', $partner->phone_number) }}&text=Hallo ich komme von FineMe und wurde gerne einen Termin ausmachen..." target="_blank" class="whatsapp-link">
                            <button class="whatsapp-btn" style="background-color: #25D366; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; align-items: center; justify-content: center; gap: 8px;">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" style="width: 20px; height: 20px;">
                                <span>Mit WhatsApp kontaktieren</span>
                            </button>
                        </a>
                    </div>
                    @else
                    <!-- Show Calendar for NULL or Unknown Numbers -->
                    <div class="datepicker-wrapper" id="calendar-container">
                        <div class="table-responsive">
                            <div id="calendar"></div>
                        </div>
                        <button class="datepicker-btn" id="date-btn"> @lang('Datum wählen')</button>
                    </div>



                        <!-- time slots -->
                        <div class="time-slot-wrapper" id="time-slot-container">
                            <div class="time-slots">
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time1" name="time-slot" hidden>
                                        <label for="time1">11:00</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time1" name="time-slot" hidden>
                                        <label for="time1">11:30</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time2" name="time-slot" hidden>
                                        <label for="time2">12:00</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time3" name="time-slot" hidden>
                                        <label for="time3">12:30</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time4" name="time-slot" hidden>
                                        <label for="time4">13:00</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time5" name="time-slot" hidden>
                                        <label for="time5">13:30</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time6" name="time-slot" hidden>
                                        <label for="time6">14:00</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time7" name="time-slot" hidden>
                                        <label for="time7">14:30</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time8" name="time-slot" hidden>
                                        <label for="time8">15:00</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time9" name="time-slot" hidden>
                                        <label for="time9">15:30</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time10" name="time-slot" hidden>
                                        <label for="time10">16:00</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time11" name="time-slot" hidden>
                                        <label for="time11">16:30</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time12" name="time-slot" hidden>
                                        <label for="time12">17:00</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time13" name="time-slot" hidden>
                                        <label for="time13">17:30</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time14" name="time-slot" hidden>
                                        <label for="time14">18:00</label>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <input type="radio" id="time15" name="time-slot" hidden>
                                        <label for="time15">18:30</label>
                                    </div>
                                </div>
                            </div>
                            <button class="datepicker-btn" id="time-btn" disabled>@lang('Uhrzeit wählen')</button>
                        </div>

                        <!-- form -->
                        <div class="partner-form" id="form-container">
                            <h3>@lang('Buche einen Termin')</h3> <!-- book an appointment -->
                            <p class="about-partner">
                                @lang('Wir werden den Dienstleister über deine Anfrage informieren und dich anschließend darüber benachrichtigen, sobald die Buchung bestätigt wurde.')
                            </p>

                            <div class="partner-form-card">
                                <div class="card-header">
                                    <div class="partner-detail-list">
                                        <p>@lang('Dienstleister')</p>
                                        <p class="detail-value">{{ $partner->username ?? '' }}</p>
                                    </div>
                                    <div class="partner-detail-list">
                                        <p>@lang('Datum')</p>
                                        <p id="selected-date" class="detail-value"></p>
                                    </div>
                                    <div class="partner-detail-list">
                                        <p>@lang('Uhrzeit')</p>
                                        <p id="selected-time" class="detail-value"></p>
                                    </div>
                                    <a href="#">@lang('Termin ändern')'</a>
                                </div>
                                <div class="card-body">
                                    <div class="form-title">@lang('Daten angeben')</div>
                                    <div class="card-form-note">@lang('Gib deine Daten an, damit wir dir eine Bestätigung schicken können.')</div>

                                    <form action="{{ route('send_booking_email_nonpartner') }}" method="post"
                                        class="mt-3">
                                        @csrf
                                        <input class="mb-2 text-input" type="text" name="name"
                                            placeholder="Max Mustermann" required>
                                        <input class="mb-2 text-input" type="email" name="email"
                                            placeholder="max@muster.com" required>
                                        <input class="mb-2 text-input" type="text" name="contact_no"
                                            placeholder="+43 6767833 168" required>
                                        <input class="mb-2 text-input" type="text" name="details"
                                            placeholder="Haare färben" required>

                                        @php
                                            if (
                                                isset($partner->main_category_name) &&
                                                $partner->main_category_name == 'Mobiler Friseur'
                                            ) {
                                                $catname = 'mobiler-friseur';
                                            } else {
                                                $catname = strtolower($partner->main_category_name);
                                            }
                                        @endphp

                                        @if ($partner->main_category_name == 'Mobiler Friseur')
                                            <input class="mb-2 text-input" type="text" name="address"
                                                placeholder="Adresse">
                                        @endif

                                        <input type="hidden" value="{{ $partner->username }}" name="partner_username">
                                        <input type="hidden" name="date" value="">
                                        <!-- Date should be populated by JS or server -->
                                        <input type="hidden" name="time" value="">
                                        <!-- Time should be populated by JS or server -->

                                        <div class="check-box-wrapper">
                                            <input type="checkbox" id="checkbox1" name="checkbox1" required>
                                            <label for="checkbox1">@lang('Ich habe die Datenschutzerklärung gelesen und zur Kenntnis genommen.')</label>
                                        </div>

                                        <button type="submit" class="submit-btn">@lang('Termin bestätigen')</button>
                                    </form>

                                </div>
                            </div>
                        </div>

                        <div class="m-2">
                            <small style="font-size: 11px">* Die Termine dienen der unverbindlichen Anfrage. FineMe
                                übernimmt die Kontaktaufnahme mit dem Dienstleister und informiert Sie, sobald Ihre Anfrage
                                bestätigt wurde.</small>
                        </div>
                    @endif

                </div>


                <div class="col-lg-6">
                    <h3 class="map-title mb-3">@lang('Wo finden Sie den Dienstleister?')</h3>
                    <div class="map-wrapper">
                        @php
                            //dd($partner->latitude,$partner);
                        @endphp
                        @if (isset($partner->latitude) && isset($partner->longitude))
                            <div id="map"></div>
                        @else
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d42425.30742444458!2d16.29251111036089!3d48.34934477719785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x476d0e38b8256c3d%3A0xb249f35779cffbcf!2s2100%20Korneuburg%2C%20Austria!5e0!3m2!1sen!2s!4v1718002537173!5m2!1sen!2s"
                                height="600" style="border:0; border-radius: 15px; width: 100%;" allowfullscreen=""
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="form-stapper-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    {{-- <h2 class="stepper-heading mb-3">@lang('Sie sind Inhaber/in von Ibo Hairstylist in Berlin?')</h2> --}}
                    <h2 class="stepper-heading mb-3">@lang('Sind Sie Inhaber/in eines mobilen oder stationären Beautysalons und möchten Ihre Reichweite erhöhen?')</h2>
                    <div class="stepper-card">
                        <ul>
                            <li>@lang('Entdecken Sie die Online-Terminbuchung mit FineMe für Ihr Geschäft!')</li>
                            {{-- <li>Hairstylist</li> --}}
                            <li>@lang('Neukunden gewinnen – Erhöhen Sie Ihre Sichtbarkeit und ziehen Sie neue Kunden an, die nach mobilen Dienstleistungen suchen.')</li>
                            <li>@lang('Einfachere Terminverwaltung – Kunden können bequem online Termine buchen, was den Buchungsprozess erheblich vereinfacht.')</li>
                            <li>@lang('Umweltfreundliche Lösung – Reduzieren Sie Papierverbrauch und Autofahrten durch optimierte Routenplanung und digitale Verwaltung Ihrer Termine.')</li>
                            <li>@lang('Erleichtern Sie Neukunden die Buchung Ihrer mobilen Dienste und steigern Sie Ihre Effizienz und Nachhaltigkeit mit FineMe!')</li>

                            {{-- <li>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonu</li>
                            <li>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonu</li>
                            <li>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonu</li> --}}
                        </ul>
                        <a href="/partner/register" class="stepper-btn">@lang('Entdecke FineMe')</a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">@lang('Änderungen Vorschlagen')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('send_booking_email_nonpartner') }}" method="post">
                        @csrf
                        <input type="hidden" name="email_type" value="update_partner">
                        <input type="hidden" name="partner_username" value="{{ $partner->username }}">
                        <div class="form-group col-md-12 mb-3">
                            <input id="#" type="text" name="name" class="form-control"
                                placeholder="@lang('Name')">
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <input id="#" type="email" name="email" class="form-control"
                                placeholder="@lang('Email')">
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <input id="#" type="tel" name="contact_no" class="form-control"
                                placeholder="@lang('Phone')">
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <textarea id="#" name="details" class="form-control" placeholder="Message" rows="6"
                                style="height: 200px"> </textarea>
                        </div>
                        <div class="col-md-12 text-center">
                            <button class="btn btn-primary w-100" type="submit"><span>@lang('Send')</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="exampleModalDelete" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">@lang('Eintrag löschen')</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('send_booking_email_nonpartner') }}" method="post">
                        @csrf
                        <input type="hidden" name="email_type" value="delete_partner">
                        <input type="hidden" name="partner_username" value="{{ $partner->username }}">
                        <div class="form-group col-md-12 mb-3">
                            <input id="#" type="text" name="name" class="form-control"
                                placeholder="@lang('Name')">
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <input id="#" type="email" name="email" class="form-control"
                                placeholder="@lang('Email')">
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <input id="#" type="tel" name="contact_no" class="form-control"
                                placeholder="@lang('Phone')">
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <textarea id="#" name="details" class="form-control" placeholder="Message" rows="6"
                                style="height: 200px"></textarea>
                        </div>

                        <div class="col-md-12 text-center">
                            <button class="btn btn-primary w-100" type="submit"><span>@lang('Send')</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp

@push('script')
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/tomickigrzegorz/autocomplete@1.8.6/dist/js/autocomplete.min.js"></script>
    <script>
        $(document).ready(function() {
            var selectedDate = '';
            var selectedTime = '';

            // Set the language (default is German)
            var lang = "{{ app()->getLocale() }}";
            if (typeof lang === "undefined" || lang === "") {
                lang = "de";
            }

            // Load the jQuery UI datepicker German localization
            $.datepicker.setDefaults($.datepicker.regional[lang]);

            $('#calendar').datepicker({
                inline: true,
                dateFormat: "yy-mm-dd",
                // No need to specify 'language' option as it is handled by the localization
                startDate: '+0d',
                showOtherMonths: true,
                dayNamesMin: ['So', 'Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa'],
                monthNamesShort: ["Jan", "Feb", "Mär", "Apr", "Mai", "Jun", "Jul", "Aug", "Sep", "Okt",
                    "Nov", "Dez"
                ],
                monthNames: ["Januar", "Februar", "März", "April", "Mai", "Juni", "Juli", "August",
                    "September", "Oktober", "November", "Dezember"
                ]
            });

            $("#calendar").on("change", function() {
                var selectedDate = $(this).val();
                $('#form-container input[name="date"]').val(selectedDate);
                $('#selected-date').text(selectedDate);
                console.log(selectedDate);
                $('#date-btn').prop('disabled', false);
            });

            // Show time slots when date is selected
            $('#date-btn').click(function() {
                $('#calendar-container').hide();
                $('#time-slot-container').show();
                $('html, body').animate({
                    scrollTop: $("#time-slot-container").offset().top
                }, 1000);
            });

            // Enable the time button when a time slot is selected
            $('.time-slots input').change(function() {
                selectedTime = $('input[name="time-slot"]:checked').next('label').text();
                $('#time-btn').prop('disabled', false);
            });

            // Proceed to form and set selected date and time
            $('#time-btn').click(function() {
                if (selectedTime) {
                    $('#selected-time').text(selectedTime);
                    $('#form-container input[name="time"]').val(selectedTime);
                    $('#time-slot-container').hide();
                    $('#form-container').show();
                    $('html, body').animate({
                        scrollTop: $("#form-container").offset().top
                    }, 1000);
                } else {
                    alert('Bitte wählen Sie eine Uhrzeit.');
                }
            });

        });
    </script>

    <!-- Include SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Erfolgreich!',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ca9e3f'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Übersetze den Fehler.',
                text: '{{ session('error') }}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ca9e3f'
            });
        @endif
    </script>


    <script>
        // Creating map options
        var lat = parseFloat({{ $partner->latitude }});
        var long = parseFloat({{ $partner->longitude }});
        var mapOptions = {
            center: [lat, long],
            zoom: 16
        }

        // Creating a map object
        var map = L.map('map', mapOptions);

        // Creating a Layer object
        var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');

        // Adding layer to the map
        map.addLayer(layer);

        // Adding marker to the map
        var marker = L.marker([lat, long]).addTo(map);

        /*// Adding circle to the map
        var circle = L.circle([51.508, -0.11], {
            color: 'red',
            fillColor: '#f03',
            fillOpacity: 0.5,
            radius: 500
        }).addTo(map);

        // Adding polygon to the map
        var polygon = L.polygon([
            [51.509, -0.08],
            [51.503, -0.06],
            [51.51, -0.047]
        ]).addTo(map);

        // Adding popup to display coordinates on map click
        var popup = L.popup();

        function onMapClick(e) {
            popup
                .setLatLng(e.latlng)
                .setContent("You clicked the map at " + e.latlng.toString())
                .openOn(map);
        }

        // Event listener for map click
        map.on('click', onMapClick);*/
    </script>
@endpush
