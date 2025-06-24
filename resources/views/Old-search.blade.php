@extends('layout.app')

@php

    //dd($getSeoData);
    $introduction = '';
    if (isset($getSeoData->introduction) && $getSeoData->introduction != null) {
        $introduction = $getSeoData->introduction;
    }

    $keywords = '';
    if (isset($getSeoData->keyword) && $getSeoData->keyword != null) {
        $keywords = $getSeoData->keyword;
    }

    $title_h1 = '';
    if (isset($getSeoData->title_h1) && $getSeoData->title_h1 != null) {
        $title_h1 = $getSeoData->title_h1;
    }

    $title_h2 = '';
    if (isset($getSeoData->title_h2) && $getSeoData->title_h2 != null) {
        $title_h2 = $getSeoData->title_h2;
    }

    $end_long_text = '';
    if (isset($getSeoData->end_long_text) && $getSeoData->end_long_text != null) {
        $end_long_text = $getSeoData->end_long_text;
    }

    $city = '';
    if (isset($cityname) && $cityname != null) {
        $city = $cityname;
    } elseif (isset($getSeoData->city) && $getSeoData->city != null) {
        $city = $getSeoData->city;
    }

    $meta_keywords = 'Willkommen bei ' . ucfirst($keywords) . '✓Bewertungen✓Leistungen✓Preise✓Flexible Terminbuchung';
    $meta_description = '';
    if (isset($getSeoData->meta_description) && $getSeoData->meta_description != null) {
        $meta_description = $getSeoData->meta_description;
    }
    //dd($getSeoData,$getSeoCityData);
    // dd($title_h1,$title_h2,$city,$keywords,$meta_description);

@endphp

@section('search_meta_title', $title_h1)
@section('meta_keywords', $meta_keywords)
@section('meta_description', $meta_description)
 
{{-- @section('title', getOption('site_name')) --}}
@section('title', $title_h1)

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style type="text/css">
        #map {
            height: 100vh;
        }
    </style>

    <style>
        .kk-serch-icon {
            height: 100%;
            background: transparent;
            border-radius: 0;
            border-right: 0px;
        }

        #search_by_service_name {
            border-left: 0;
            border-radius: 0;
            padding: 0;
        }

        select {
            border-radius: unset !important;
        }

        input.form-control:focus {
            border-color: #dee2e6 !important;
            box-shadow: none !important;
        }

        #SearchGoogleLocation {
            border-left: 0;
            border-radius: 0;
            padding: 0;
        }
    </style>


    <style>
        .closebtn {
            background: transparent;
            border-radius: 50% !important;
            width: 30px;
            height: 30px;
        }

        .img-view {
            width: 100% !important;
            object-fit: cover !important;
        }
    </style>


    <style type="text/css">
        body {
            font-family: "Outfit", sans-serif;
        }

        .page-breadcrumb-wrapper {
            position: fixed;
            width: 100%;
            background: #fff;
        }

        .listing-content-wrapper {
            margin-top: 0px;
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

        .listing-content-wrapper {
            background-color: #FAFAFA;
            padding: 32px 24px;
        }

        .listing-top-content h1 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            /*color: #FF7275;*/
        }

        .listing-top-content p {
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 0px;
            line-height: 22.1px;
            /*color: #FFCF42;*/
        }

        .single-listing-img {
            height: 100%;
            width: 100%;
            display: flex;
            align-items: center;
        }

        .single-listing-img img {
            height: 200px;
            border-radius: 10px;
            max-width: 220px;
            width: 220px;
        }

        .single-listing-wrapper {
            padding: 24px 0px;
            border-bottom: 1px solid #F3F3F3;
            margin: 0 8px;
        }

        .single-listing-Desc {
            padding: 8px 15px;
            height: 100%;
        }

        .listing-type {
            text-transform: uppercase;
            color: #222222;
            font-size: 10px;
            font-weight: 500;
        }

        .listing-title-wrapper {
            display: flex;
        }

        .listing-title h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 0px;
            text-transform: capitalize;
            color: #222222;
        }

        .listing-rating label {
            font-size: 13px;
            font-weight: 400;
            margin-bottom: 0px;
            line-height: 22.1px;
            color: #4a4a4a;
        }

        .listing-rating label img {
            position: relative;
            top: -2px;
        }

        .listing-bottom-wrapper {
            margin-top: 35px;
        }

        .listing-additional label {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 0px;
            line-height: 22.1px;
            color: #222222;
        }

        .listing-additional label a {
            text-decoration: none;
        }

        .group-text-wrapper {
            display: flex;
        }

        .group-text-icons {
            flex: 0 0 20px;
        }

        .group-text-icons img {
            position: relative;
            top: -1px;
        }

        .group-text-desc p {
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 0px;
            line-height: 18.7px;
            color: #4A4A4A;
            position: relative;
            top: 3px;
        }

        .group-text-desc p a {
            text-decoration: none;
        }

        .listing-location-placeholder {
            display: flex;
            width: 100%;
        }

        .listing-locations {
            flex: 0 0 40%;
        }

        .listing-distance {
            flex: 0 0 60%;
        }

        .listing-action a {
            display: block;
            width: 100%;
            padding: 12px 12px;
            background: #CA9E3F;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            text-align: center;
            text-decoration: none;
        }

        .lisiting-map-wrapper {
            justify-content: center;
            width: 100%;
            position: sticky;
            top: 72px;
        }

        .lisiting-map-wrapper img {
            height: 100%;
        }



        /*After Content Css*/
        .after-listing-content {
            background: #F2F2F2;
            padding-bottom: 20px;
        }

        .pagination-wrapper {
            padding-bottom: 32px;
        }

        .pagination-list-wrapper {
            padding-top: 20px;
        }

        .pagination-list {
            text-align: center;
        }

        .pagination-list li {
            display: inline-block;
            margin-right: 0px;
        }

        .pagination-list li:last-child {
            margin-right: 0px;
            margin-left: 25px;
        }

        .pagination-list li:first-child {
            margin-right: 25px;
        }

        .pagination-list li a {
            display: flex;
            text-decoration: none;
            width: 40px;
            height: 40px;
            justify-content: center;
            align-items: center;
            font-size: 14px;
            font-weight: 500;
            color: #9B9B9B;
            transition: all 0.3s ease-in-out;
        }

        .pagination-list li.active a {
            color: #1D2939;
        }

        .pagination-list li a:hover {
            color: #1D2939;
            transition: all 0.3s ease-in-out;
        }

        .listing-after-content {
            padding: 13px;
        }

        .listing-after-content h2 {
            font-size: 20px;
            font-weight: 600;
            /*color: #46BDC6;*/
        }

        .listing-after-content p {
            font-size: 14px;
            font-weight: 400;
            /*color: #67FF42;*/
            margin-bottom: 0px;
            line-height: 22.1px;
        }

        .content-nav-wrapper {
            margin-top: 24px;
        }

        .content-nav-wrapper ul {
            display: flex;
            flex-wrap: wrap;
        }

        .content-nav-wrapper ul li {
            margin-right: 20px;
            list-style: disc !important;
            transition: all 0.3s ease-in-out;
        }

        .content-nav-wrapper ul li a {
            font-size: 12px;
            font-weight: 500;
            color: #4A4A4A;
            line-height: 22.1px;
            transition: all 0.3s ease-in-out;
            text-decoration: none;
            text-transform: uppercase;
        }

        .content-nav-wrapper ul li:hover {
            color: #CA9E3F;
            transition: all 0.3s ease-in-out;
        }

        .content-nav-wrapper ul li a:hover {
            color: #CA9E3F;
            transition: all 0.3s ease-in-out;
        }

        .page-wrapper {
            overflow-x: unset;
        }


        .map-card-wrapper {
            display: flex;
            width: 320px;
        }

        .map-card-img-wrapper {
            flex: 0 0 80px;
        }

        .map-card-img-wrapper img {
            max-width: 100%;
        }

        .map-card-info-wrapper {
            padding-left: 10px;
            flex: 1;
        }

        .map-card-info-wrapper h4 {
            font-size: 18px;
            margin-bottom: 0px;
            font-family: "Outfit", sans-serif !important;
        }

        .map-card-info-wrapper label {
            font-size: 14px;
            margin-bottom: 0px;
            line-height: 14px;
            font-family: "Outfit", sans-serif !important;
        }

        .mapCard-info-list {
            list-style: none;
            padding: 0px;
            margin-bottom: 0px;
        }

        .mapCard-info-list li {
            margin-bottom: 4px;
        }

        .mapCard-info-list li:last-child {
            margin-bottom: 0px;
        }

        .mapCard-inner-single {
            display: flex;
            align-items: center;
        }

        .mapCard-inner-icon {
            flex: 0 0 20px;
        }

        .mapCard-inner-info p {
            margin-bottom: 0px;
            font-size: 14px;
            position: relative;
            top: 0px;
            font-family: "Outfit", sans-serif !important;
            color: #000;
        }

        .mapCard-info-list li:last-child .mapCard-inner-icon span {
            position: relative;
            top: 3px;
        }

        .mapCard-inner-icon span {
            color: #CA9E3F;
        }


        @media(min-width:320px) and (max-width:767px) {
            .listing-location-placeholder {
                display: block;
            }
            #map {
                height: 50vh;
            }
            .listing-locations {
                margin-bottom: 5px;
            }

            .listing-action {
                margin-top: 10px;
            }

            .single-listing-img img {
                height: 100%;
            }

            .listing-title-wrapper {
                display: block;
            }

            .single-listing-Desc {
                padding: 8px 0px !important;
            }
        }
    </style>


    <!-- Search Result -- Start Here -->
    <section class="searchResult-wrapper" style="padding: 60px 0px 0px 0px;">
        <section class="search-filter-wrapper p-0">
            <div class="container-fluid">
                <!-- Filter Row Start Here -->
                <div class="row">
                    <div class="col-lg-3">
                        <div class="search-shop w-100">
                            <form class="row justify-content-center" method="post" id="searchFormNew" action="#"
                                autocomplete="off">
                                @csrf
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text kk-serch-icon"><i
                                                class="fas fa-map-marker-alt"></i></span>
                                    </div>
                                    <input type="hidden" name="latitude" value="{{ $lat ?? '' }}" />
                                    <input type="hidden" name="longitude" value="{{ $long ?? '' }}" />
                                    <input type="hidden" name="city" id="cityid" value="{{ $city ?? '' }}" />
                                    <input type="hidden" name="category_id" value="{{ $cat_id }}" />
                                    <input type="text" autocomplete="off" class="form-control" name="location"
                                        value="{{ $loc }}" placeholder="{{ __('Adresse z.B. Oldenburg') }}"
                                        id="SearchGoogleLocation">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-3 d-sm-none d-none d-lg-block d-md-block">
                        {{--
                    <select id="filter_cat_id"  name="category_id" class="form-control form-select category" aria-label="Sort by"
                            aria-invalid="false" data-qa="sort-select-element">
                        <option value="all" selected data-qa="sort-select-option">All</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @if (isset($cat_id)){{($cat_id==$category->id)? 'selected':''}} @endif data-qa="sort-select-option">{{ __($category->name) }}</option>
                        @endforeach
                    </select>
                    --}}

                        <div class="search-shop w-100">
                            <div class="input-group">
                                <div class="input-group-prepend"> <span class="input-group-text kk-serch-icon"
                                        id="basic-addon1"><i class="fas fa-search"></i></span> </div>
                                <input autocomplete="off" class="form-control" type="text"
                                    placeholder="@lang('Search Service')" aria-label="Search" id="search_by_service_name">
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-3 d-sm-none d-none d-lg-block d-md-block">
                        <div class="sort-by form-inline w-100">
                            <select class="form-control form-select searchShorting" aria-label="Sort by"
                                aria-invalid="false" data-qa="sort-select-element">
                                <option value="bestMatch" data-qa="sort-select-option">@lang('Best match')</option>
                                <option value="review" data-qa="sort-select-option">@lang('Reviews')</option>
                                <option value="distance" data-qa="sort-select-option">@lang('Distance')</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 d-sm-none d-none d-lg-block d-md-block">
                        <div>
                            <button style="padding: 0.8rem 1.8rem !important;" type="button" class="btn btn-primary w-100 "
                                data-toggle="modal" data-target="#searchFilterModal">
                                @lang('Filter')
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Filter Row End's Here -->
            </div>
        </section>
        <section class="listing-wrapper" style="padding: 30px 0px 0px 0px;">
            <div class="container-fluid pe-0">
                <div class="row gx-0">
                    <div class="col-lg-7">

                        <!-- Listing Content -- Start Here -->
                        @php
                            $h1 = '';
                            if (isset($title_h1) && $title_h1 != null) {
                                $h1 = $title_h1;
                            }

                            $intro = '';
                            if (isset($introduction) && $introduction != null) {
                                $intro = $introduction;
                            }
                            // dd($h1,$intro);
                        @endphp
                        @if (isset($h1) && $h1 != null && (isset($intro) && $intro != null))
                            <div class="listing-content-wrapper">

                                <div class="row">
                                    <div class="col-lg-12 ps-0 pe-0">
                                        <div class="listing-top-content-wrapper">
                                            <div class="listing-top-content">
                                                <h1><span id="heading_h1">{!! $h1 !!}</span> </h1>
                                                <p> <span id="introduction_id">{!! $intro !!}</span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- @else
                                <div class="row" >
                                    <div class="col-lg-12 ps-0 pe-0">
                                        <div class="listing-top-content-wrapper">
                                            <div class="listing-top-content">
                                                <h1><span id="heading_h1"></span> </h1>
                                                <p> <span id="introduction_id"></span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}

                            </div>
                        @endif
                        <div id="showDataID">
                            <!-- Listing Content -- End's Here -->
                            <!-- //ajax data load in div -->
                            <div id="resultDiv" class="mt-2"></div>

                            <div id="noResultDiv" class="mt-2"></div>
                            <!-- //ajax data load end -->
                        </div>


                        @php
                            $h2 = '';
                            if (isset($title_h2) && $title_h2 != null) {
                                $h2 = $title_h2;
                            }
                            $long_text = '';
                            if (isset($end_long_text)) {
                                $long_text = $end_long_text;
                            }
                            dd($h2, $long_text);
                        @endphp

                        @if ((isset($h2) && isset($long_text)) || isset($getSeoCityData))
                            <div class="after-listing-content">
                                <div class="row mt-4">
                                    <div class="col-lg-12">
                                        @if (isset($h2) && $h2 != null && (isset($long_text) && $long_text != null))
                                            <div class="listing-after-content">
                                                <h2 class="pt-4"><span id="heading_h2"> {!! $h2 !!} </span>
                                                </h2>
                                                <p><span id="long_text_h2"> {!! $long_text !!} </span> </p>
                                            </div>
                                        @endif
                                        @if (isset($getSeoCityData) && $getSeoCityData != null)
                                            <div class="content-nav-wrapper">
                                                <ul class="mb-0">
                                                    @foreach ($getSeoCityData as $cityData)
                                                        <li>
                                                            {{-- @php
                                                            dd( $cityData->url);
                                                            @endphp --}}
                                                            <a
                                                                href="{{ $cityData->url }}">{{ $cityData->city_breadcrumb }}</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>

                    <div class="col-lg-5 pe-lg-0">
                        {{-- <div class="lisiting-map-wrapper">
                        <div id="map"></div>
                    </div> --}}

                        <div class="lisiting-map-wrapper">
                            <div id="map"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!--  <section class="after-listing-content">
                                                        <div class="container-fluid">


                                                        </div>
                                                    </section> -->


    </section>


    <!-- Search Result -- End's Here -->



    <!--begin::Modal - New Product/Service-->
    <div class="modal fade" id="kk_modal_new_category" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-end">
                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal"
                        onclick="request_for_partner_cancel()">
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

                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <!--begin:Form-->
                    <form id="kk_modal_new_category_form" class="form" enctype="multipart/form-data">
                        <div class="messages"></div>
                        @csrf
                        <input type="hidden" name="user_id" value={{ Auth::user()->id ?? '' }}>
                        <!--begin::Heading-->
                        <div class="mb-13 text-center">
                            <!--begin::Title-->
                            <p class="mb-3">@lang('Enter email or name')</p>
                        </div>

                        <div class="d-flex flex-column mb-8 fv-row">
                            <input type="text" class="form-control form-control-solid" placeholder=""
                                name="email" />
                            <div class="help-block with-errors email-error"></div>
                        </div>

                        <div class="text-center">
                            <button type="reset" onclick="request_for_partner_cancel()"
                                id="kk_modal_new_service_cancel" class="btn btn-light me-3">@lang('Cancel')</button>
                            <button type="submit" id="kk_modal_new_service_submit" class="btn btn-primary">
                                <span class="indicator-label">@lang('Submit')</span>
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
    <!--end::Modal - New Product/Service-->

    <!-- Modal -->
    <div class="modal fade " id="searchFilterModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Filters Partners</h5>
                    <button type="button" class="close btn btn-primary" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <button id="filterBtn" class="col-11 mx-auto btn btn-primary d-lg-none d-md-block mb-3">
                            <span class="text-uppercase fa-filter"> @lang('Filter')</span>
                        </button>
                        <div class="col-lg-12 sidebar d-lg-block" id="filter_menu" style="display: none">
                            <div class="m-1 p-3 border">
                                <div class=" mt-4">

                                </div>
                                <div class="mt-4">
                                    <h5 class="fs-6 font-w-7">@lang('Your desired date'):</h5>

                                    <input class="form-control bg-white flatpickr-input" name="booking_date_time"
                                        placeholder="@lang('Pick a date & time')" type="text" readonly="readonly"
                                        value="">

                                </div>
                                <div class="d-flex mt-4">
                                    <h5 class="fs-6 font-w-7">@lang('Open Now:') </h5>
                                    <div class="on_off_btn ml-auto">
                                        <label class="tgl">
                                            <input type="checkbox" name="open_now" value="1" />
                                            <span class="tgl_body">
                                                <span class="tgl_switch"></span>
                                                <span class="tgl_track">
                                                    <span class=""></span>
                                                    <span class="tgl_bgd tgl_bgd-negative"></span>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex mt-4">
                                    <div class="sort-by form-inline w-100">
                                        <select id="filter_cat_id" class="form-control form-select category"
                                            aria-label="Sort by" aria-invalid="false" data-qa="sort-select-element">
                                            <option value="all" selected data-qa="sort-select-option">All</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    @if (isset($cat_id)) {{ $cat_id == $category->id ? 'selected' : '' }} @endif
                                                    data-qa="sort-select-option">{{ __($category->name) }}</option>
                                            @endforeach
                                        </select>

                                    </div>

                                </div>

                                <div class="mt-4">
                                    <h5 class="fs-6 font-w-7">@lang('Service for:')</h5>
                                    <div class="form-check form-check-inline mr-6">
                                        <input class="form-check-input customstyle" type="radio" id="inlineCheckbox1"
                                            value="1" name="gender_id">
                                        <label class="form-check-label" for="inlineCheckbox1">@lang('Herren')</label>
                                    </div>
                                    <div class="form-check form-check-inline mr-6">
                                        <input class="form-check-input customstyle" type="radio" id="inlineCheckbox2"
                                            value="2" name="gender_id">
                                        <label class="form-check-label" for="inlineCheckbox2">@lang('Damen')</label>
                                    </div>
                                    {{-- <div class="form-check form-check-inline">
                                        <input class="form-check-input customstyle" type="radio" id="inlineCheckbox3" value="3"
                                               name="gender_id">
                                        <label class="form-check-label" for="inlineCheckbox3">@lang('Tiere')</label>
                                    </div> --}}
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input customstyle" type="radio" id="inlineCheckbox4"
                                            value="4" name="gender_id">
                                        <label class="form-check-label" for="inlineCheckbox4">@lang('Alle')</label>
                                    </div>
                                </div>
                                <div class="position-relative mt-4 p-0" style="height: 70px">
                                    <h5 class="fs-6 font-w-7">@lang('Salon Rating'):</h5>
                                    <div class="rate p-0">
                                        <input type="radio" id="star5" name="rate" value="5" />
                                        <label for="star5" title="text">5 @lang('stars')</label>
                                        <input type="radio" id="star4" name="rate" value="4" />
                                        <label for="star4" title="text">4 @lang('stars')</label>
                                        <input type="radio" id="star3" name="rate" value="3" />
                                        <label for="star3" title="text">3 @lang('stars')</label>
                                        <input type="radio" id="star2" name="rate" value="2" />
                                        <label for="star2" title="text">2 @lang('stars')</label>
                                        <input type="radio" id="star1" name="rate" value="1" />
                                        <label for="star1" title="text">1 @lang('star')</label>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <h5 class="fs-6 font-w-7">@lang('Distance')</h5>
                                    <div class="mr-4">
                                        <div id="slider-range"></div>
                                        <input type="text" id="distanceRadius" readonly style="border:0;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
                </div>
            </div>
        </div>
    </div>

@endsection




@push('script')
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        let latitude = $('input[name="latitude"]').val();
        let longitude = $('input[name="longitude"]').val();
        let category_id = $('input[name="category_id"]').val();
        // let category_id = $('#filter_cat_id :selected').val();
        // console.log("Category ID : " + category_id);
        let radius = $('input[name="distanceRadius"]').val();
        let cityname = $('input[name="city"]').val();
        let user_id = "{{ isset($_GET['user_id']) ? $_GET['user_id'] : '' }}";
        // alert("lat" + latitude + "long" + longitude + "cat_id" + category_id + " user " + user_id);
        let is_self_service_provider = 0;
        let open_now = 0;
        let service_name = "";
        let desired_date = "all";
        let service_type = null;
        let gender_id = null;

        let per_page = 10;
        let rate = 0;
        let total_page = 1;
        let distance = 50;
        let min_distance = 0;
        let page = 0;
        let sortBy = 'bestMatch';
        getAjaxPosts();

        $('.searchShorting').on('change', function() {
            sortBy = $(this).val()
            page = 0
            getAjaxPosts();
        })

        $('.category').on('change', function() {
            category_id = $(this).val();
            $('input[name="category_id"]').val(category_id);
            //filter_cat_id
            var selectedCategory = $('#filter_cat_id :selected').text().toLowerCase().replace(/\s/g, '-');
            selectedCategory = selectedCategory.replace(/ä/g, 'ae');
            selectedCategory = selectedCategory.replace(/ö/g, 'oe');
            selectedCategory = selectedCategory.replace(/ü/g, 'ue');
            if (selectedCategory === "mobiler-friseur") {
                selectedCategory = "mobiler-friseur";
            }

            // if(selectedCategory == "mobiler friseur") {
            //     selectedCategory = "mobiler-friseur";
            // }

            var url = new URL(window.location.href);
            var protocol = url.protocol;
            var hostname = url.hostname;
            var port = url.port;
            var pathname = url.pathname;

            var urlPathnameArr = pathname.split('/');
            if (urlPathnameArr.length >= 3) {
                var urlCatName = urlPathnameArr[1];
                var urlCityName = urlPathnameArr[2];

                var newUrl = protocol + "//" + hostname;
                if (port === "8000") {
                    newUrl += ":" + port;
                }
                newUrl += "/" + selectedCategory + "/" + urlCityName;

                history.pushState(null, null, newUrl);

                // window.location.href = newUrl;
                // window.location.assign(newUrl);
                //console.log(newUrl);
            }


            // var currentUrl = window.location.href;
            // var regex = /\/\/[^\/]+\/([^\/]+)\//; // Regular expression to capture the part after the domain
            // var match = currentUrl.match(regex); // Match the dynamic part
            // if (match && match.length > 1) {
            //     var dynamicValue = match[1]; // Get the dynamic value
            //     var newUrl = currentUrl.replace('/' + dynamicValue + '/', '/' + selectedCategory + '/');
            //     window.location.href = newUrl;
            // }


            page = 0
            getAjaxPosts();
        })

        $('#search_by_service_name').on('keyup', function() {
            page = 0
            //$('.loading').show();
        })

        //setup before functions
        var typingTimer; //timer identifier
        var doneTypingInterval = 1000; //time in ms, 5 seconds for example
        var $input = $('#search_by_service_name');

        //on keyup, start the countdown
        $input.on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(doneTyping, doneTypingInterval);
        });

        //on keydown, clear the countdown
        $input.on('keydown', function() {
            clearTimeout(typingTimer);
        });

        //user is "finished typing," do something
        function doneTyping() {
            //do something
            service_name = $input.val();
            page = 0;
            getAjaxPosts()
        }

        //if click view mobile worker
        $('input[name="is_self_service_provider"]').on('click', function() {
            if ($('input[name="is_self_service_provider"]').is(":checked")) {
                is_self_service_provider = 1
            } else {
                is_self_service_provider = 0
            }
            //call function
            page = 0
            getAjaxPosts()
        })


        //if click open now
        $('input[name="open_now"]').on('click', function() {
            if ($('input[name="open_now"]').is(":checked")) {
                open_now = 1
            } else {
                open_now = 0
            }
            //call filter function
            filter()
        })
        //if click rate
        $('input[name="rate"]').on('click', function() {
            if ($('input[name="rate"]').is(":checked")) {
                rate = $('input[name="rate"]:checked').val()
            } else {
                rate = 0
            }
            //call filter function
            filter()
        })

        //if click distance
        $("#slider-range").slider({
            range: true,
            min: 0,
            max: 50,
            values: [0, 50],
            slide: function(event, ui) {
                $("#distanceRadius").val(ui.values[0] + " - " + ui.values[1] + " " + "Km");
                radius = ui.values[1];
                distance = ui.values[1];
                min_distance = ui.values[0];
                page = 0
                getAjaxPosts()
            }
        });

        $("#distanceRadius").val($("#slider-range").slider("values", 0) +
            " - " + $("#slider-range").slider("values", 1) + " " + "Km");

        // $('input[name="service_type"]').on('click', function() {
        //     // $("input[name='service_type']").each(function(index, obj) {
        //     //     // loop all checked items
        //     //     if ($(this).is(":checked")) {
        //     //         if (service_type.indexOf($(this).val()) === -1) {
        //     //             service_type.push($(this).val())
        //     //         }
        //     //     } else {
        //     //         const n_index = service_type.indexOf($(this).val());
        //     //         if (n_index > -1) {
        //     //             service_type.splice(n_index, 1); // 2nd parameter means remove one item only
        //     //         }
        //     //     }
        //     // });

        //     getAjaxPosts()
        // })

        $('input[name="gender_id"]').on('click', function() {
            gender_id = $(this).val();
            page = 0
            getAjaxPosts();
        })

        // Want to use async/await? Add the `async` keyword to your outer function/method.
        async function getAjaxPosts(page = 1) {
            let mapData = "";
            //if (total_page > page) {
            $('.loading').show();
            // console.log("cityname : " + cityname + ", Category Name : " + service_name + ", CatId : "  +category_id);
            try {
                // page++
                const response = await axios.get("/filter-search-data", {
                    params: {
                        sortBy: sortBy,
                        latitude: latitude,
                        longitude: longitude,
                        category_id: category_id,
                        service_name: service_name,
                        user_id: user_id,
                        per_page: per_page,
                        desired_date: desired_date,
                        service_type: service_type,
                        gender_id: gender_id,
                        min_distance: min_distance,
                        max_distance: distance,
                        radius: radius,
                        is_self_service_provider: is_self_service_provider,
                        page: page,
                        city: cityname,
                    }
                });

                centerLatlng = {
                    lat: parseFloat(latitude),
                    lng: parseFloat(longitude)
                };

                if (response.data) {
                    console.log(response.data.total);
                    $('.totalItem').text(response.data.total)
                    total_page = response.data.total_page
                    $('.loading').hide();

                    if (response.data.total > 0) {
                        // console.log(response.data.html);
                        $('#noResultDiv').html('');
                        $('#resultDiv').html('');
                        $('#resultDiv').html(response.data.html)
                    } else {
                        $('#resultDiv').html('');
                        $('#noResultDiv').html('');
                        $('#noResultDiv').html(response.data.html);
                    }

                    // Map data Fetch
                    if (response.data.partnersdata) {
                        //console.log(response.data.partnersdata);
                        mapData = response.data.partnersdata
                    }

                    setMap(centerLatlng, mapData);
                    // setMapsetGoogleMap(centerLatlng, mapData);

                    //call filter
                    filter();

                    request_for_seo_data();

                }

            } catch (error) {
                console.error(error);
            }
            //}
        }
    </script>

    <script>
        $('.loadMoreText').click(function() {
            $(this).hide()
            getAjaxPosts()
        })

        //load more data when scroll down
        /* $(window).scroll(function() {
             // console.log("Total Page :" + total_page);
             // console.log("Page :" + page);
             //if (total_page > page) {
                 //console.log('scroll');
                 // if ($(window).scrollTop() + $(window).height() >= $(document).height() - 1080) {
                 //     getAjaxPosts();
                 // }
             //}
         });*/

        new Date().toLocaleString('de-DE');

        new flatpickr(document.querySelectorAll('.flatpickr-input'), {
            altInputClass: '',
            locale: "de", // locale for this instance only
            toLocalDateString: "de", // locale for this instance only
            altInput: true,
            altFormat: "Y-m-d H:i",
            enableTime: true,
            minDate: "today",
            maxDate: new Date().fp_incr(14), // 14 days from now
            dateFormat: "Y-m-d H:i",
            onChange: function(selectedDates, dateStr, instance) {
                //console.log(selectedDates);
                //console.log(dateStr);
                desired_date = selectedDates[0]
                page = 0
                getAjaxPosts();
            }
        });

        //filter data
        function filter() {
            $(".kk-product-item").hide();
            // console.log($(".kk-product-item"))
            var boxes = $(".kk-product-item").filter(function(index) {
                return (open_now == 0 || $(this).attr("data-open_now") == open_now) &&
                    (is_self_service_provider == 0 || parseInt($(this).attr("data-is_self_service_provider")) ==
                        is_self_service_provider) &&
                    (rate == 0 || $(this).attr("data-rate") >= rate) &&
                    (distance == 0 || ($(this).attr("data-distance") <= distance && $(this).attr("data-distance") >=
                        min_distance));
            });

            boxes.show();
            //adil remove p tag which is repeated
            $('.remove_p').remove();

            if (boxes.length == 0) {
                $('.totalItem').text(0)
                $('#noResultDiv').html(
                    "<p>{{ __('Excuse me, surely a partner will soon come to your city. We hope to see you again') }}!</p>"
                )
                $('#noResultDiv').append(
                    "<button onclick='request_for_partner()' class='btn btn-primary'>{{ __('Recommend service providers') }}</button>"
                );
            } else {
                $('#noResultDiv').html('');
                $('.totalItem').text(boxes.length) //update total
            }

        }

        function request_for_partner() {
            // ('#kk_modal_new_category_form')[0].reset();
            $('#kk_modal_new_category').modal('show');
        }

        function request_for_partner_cancel() {
            $('#kk_modal_new_category').modal('hide');
        }


        function request_for_seo_data() {
            //var category_id = $('#filter_cat_id :selected').val();
            var category_id = $('input[name="category_id"]').val();
            var cityname = $('input[name="city"]').val();
            $.ajax({
                type: "POST",
                url: "{{ url('request-for-seo-data') }}",
                data: {
                    '_token': '{{ csrf_token() }}',
                    'cityname': cityname,
                    'category_id': category_id
                },
                cache: false,
                success: function(response) {
                    if (response && response.success !== false && response.seodata) {
                        try {
                            $('#heading_h1').text('');
                            $('#introduction_id').text('');
                            $('#heading_h2').text('');
                            $('#long_text_h2').text('');

                            var json_res = JSON.parse(response.seodata);
                            // console.log("SEO Search Results : " + json_res);
                            $('#heading_h1').text(json_res.title_h1 || '');
                            $('#introduction_id').text(json_res.introduction || '');
                            $('#heading_h2').text(json_res.title_h2 || '');
                            $('#long_text_h2').text(json_res.end_long_text || '');

                            // set meta tags value after search seo data.
                            var title_h1 = json_res.title_h1;
                            var meta_keywords = "Willkommen bei " + strtofirstCapital(json_res.keyword) +
                                "✓Bewertungen✓Leistungen✓Preise✓Flexible Terminbuchung";
                            var meta_description = json_res.meta_description;
                            // Set meta title
                            $('meta[name=meta_title]').attr('content', title_h1);
                            // Set document title
                            $('title').text(title_h1);
                            // Set meta keywords
                            $('meta[name=meta_keywords]').attr('content', meta_keywords);
                            // Set meta description
                            $('meta[name=meta_description]').attr('content', meta_description);

                        } catch (error) {
                            console.error("Error parsing JSON:", error);
                            //clearSeoData(cityname); // Clear SEO data in case of parsing error
                        }
                    } else {
                        /* $('#heading_h1').text('');
                         $('#introduction_id').text('');
                         $('#heading_h2').text('');
                         $('#long_text_h2').text('');*/
                        //clearSeoData(cityname); // Clear SEO data if not found or success is false
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                    //clearSeoData(); // Clear SEO data in case of AJAX error
                }
            });
        }

        /*function clearSeoData(cityname="") {
            $('#heading_h1').text('');
            $('#introduction_id').text('');
            $('#heading_h2').text('');
            $('#long_text_h2').text('');
        }*/


        //new category save
        $('#kk_modal_new_category_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('#kk_modal_new_service_submit').attr('disabled', 'true')

            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('request-for-partner') }}",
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
                        $('#kk_modal_new_category_form').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_modal_new_category_form')[0].reset();
                        $("#kk_modal_new_category").modal('hide');
                        $('#kk_modal_new_service_submit').removeAttr('disabled')
                        $('.indicator-label').show()
                    }

                    $('.indicator-label').show()
                    $('#kk_modal_new_service_submit').removeAttr('disabled')

                }
            });

        })

        $("#filterBtn").click(function() {
            $("#filter_menu").slideToggle();
        });

        /*$(document).ready(function(e) {
            initAutocomplete();
        });*/
    </script>


    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ getOption('GOOGLE_MAP_API_KEY') }}&libraries=places&loading=async&callback=initMap&solution_channel=GMP_codelabs_simplestorelocator_v1_a"
        async defer></script>

    <script>
        function initMap() {

            initAutocomplete();

            if ((latitude == null || latitude == "") && (longitude == null || longitude == "")) {
                //alert("latitude = null   && longitude = null" );
                currentLocation();

            }
            updateFormUrl();
        }

        function initAutocomplete() {
            const center = {
                lat: 50.064192,
                lng: -130.605469
            };

            // Create a bounding box with sides ~10km away from the center point
            const defaultBounds = {
                north: center.lat + 0.1,
                south: center.lat - 0.1,
                east: center.lng + 0.1,
                west: center.lng - 0.1,
            };

            //alert("North Value " + defaultBounds.north);
            // Input IDs for both functions are different, so let's use a parameter to generalize

            function handlePlaces(inputId) {
                const input = document.getElementById(inputId);
                //alert("Input ID : " + inputId);
                const options = {
                    bounds: defaultBounds,
                    componentRestrictions: {
                        country: "de"
                    },
                    fields: ["address_components", "geometry"],
                    strictBounds: false,
                    types: ["establishment"],
                };
                const autocomplete = new google.maps.places.Autocomplete(input, options);

                // Create the search box and link it to the UI element.
                const searchBox = new google.maps.places.SearchBox(input);

                searchBox.addListener("places_changed", () => {
                    const places = searchBox.getPlaces();
                    if (places.length == 0) {
                        console.log("Search Place , return False" + places.length);
                        return;
                    }

                    places.forEach((place) => {
                        if (!place.geometry || !place.geometry.location) {
                            console.log("Returned place contains no geometry");
                            return;
                        }
                        // Common action for both functions
                        $('input[name="longitude"]').val(place.geometry.location.lng());
                        $('input[name="latitude"]').val(place.geometry.location.lat());

                        //if (inputId === "SearchGoogleLocation") {
                        // Perform other actions
                        latitude = place.geometry.location.lat();
                        longitude = place.geometry.location.lng();
                        page = 0;
                        //alert("Mudassar" + latitude);
                        getReverseGeocodingData(latitude, longitude);

                        getAjaxPosts();
                        //currentLocation();
                        // }
                    });
                });
            }

            // Call the handlePlaces function for each input
            handlePlaces("SearchGoogleLocation");

        }

        // Leaflet Open Source Map

        function setMap(centerLatlng, partners) {
            // Ensure radius has a default value if it's not already set
            if (radius == null || radius == "") {
                radius = 5000;
            }

            let mapZoom = 10;

            // Adjust zoom level based on radius or number of partners
            if (radius < 10) {
                mapZoom = 14;
            } else if (radius >= 10 && radius < 30) {
                mapZoom = 13;
            } else if (radius >= 30 && radius < 40) {
                mapZoom = 11;
            } else if (radius >= 40 && radius < 50) {
                mapZoom = 9;
            } else if (radius >= 50) {
                mapZoom = 8;
            }

            // Creating a map object
            var map = L.map('map').setView(centerLatlng, mapZoom);

            // Creating a Layer object
            var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');

            // Adding layer to the map
            map.addLayer(layer);

            // Validate partners parameter
            if (!partners || partners.type !== "FeatureCollection" || !Array.isArray(partners.features)) {
                console.error('Invalid or missing partners data');
                return;
            }

            // Array to store marker coordinates
            var markerCoords = [];

            // Adding custom markers and popups
            partners.features.forEach((feature) => {
                const partnerData = feature.properties; // Extract partner data from feature properties
                var coordinates = feature.geometry.coordinates;
                var latLng = {
                    lat: coordinates[1],
                    lng: coordinates[0]
                };

                // Add marker coordinates to the array
                markerCoords.push(latLng);

                var marker = L.marker(latLng, {
                    icon: L.icon({
                        iconUrl: '{{ asset('map-icon.png') }}', // URL to your custom marker image
                        iconSize: [60, 60],
                        iconAnchor: [15,
                            30
                        ], // Point of the icon which will correspond to marker's location
                        popupAnchor: [0, -
                            30
                        ] // Point from which the popup should open relative to the iconAnchor
                    })
                }).addTo(map);

                if (!partnerData.cover_photo || partnerData.cover_photo === "undefined" || partnerData
                    .cover_photo === "https://fineme.de/") {
                    var partner_cover_photo = "{{ asset('map-icon.png') }}";
                } else {
                    var partner_cover_photo = partnerData.cover_photo
                }
                //console.log(partner_cover_photo);
                const cover_photo = partner_cover_photo;

                // Create popup content dynamically
                var content = `<div class="map-card-wrapper">
                    <div class="map-card-img-wrapper">
                        <a href="${partnerData.profile_link}" class="d-block">
                            <img src="${cover_photo}">
                        </a>
                    </div>
                    <div class="map-card-info-wrapper">
                        <h4><a href="${partnerData.profile_link}">${partnerData.shop_name}</a></h4>
                        <label class="sub-srv">${partnerData.category}</label>
                        <ul class="mapCard-info-list mt-3">
                            <li>
                                <div class="mapCard-inner-single">
                                    <div class="mapCard-inner-icon">
                                        <span><i class="fas fa-map-marker-alt"></i></span>
                                    </div>
                                    <div class="mapCard-inner-info">
                                        <p>${partnerData.address}</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="mapCard-inner-single">
                                    <div class="mapCard-inner-icon">
                                        <span><i class="fas fa-location-arrow "></i></span>
                                    </div>
                                    <div class="mapCard-inner-info">
                                        <p>${partnerData.distance} km entfernt</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="mapCard-inner-single">
                                    <div class="mapCard-inner-icon">
                                        <span><i class="fas fa-clock"></i></span>
                                    </div>
                                    <div class="mapCard-inner-info">
                                        <p>Open: ${partnerData.open_time} - ${partnerData.close_time}</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>`;
                // Bind popup to marker
                marker.bindPopup(content);
            });

            // Fit map to bounds of all markers
            var bounds = new L.LatLngBounds(markerCoords);
            map.fitBounds(bounds);

            // Return the map object if needed
            return map;
        }

        /*

                                        // Leaflet Open Source Map
                                        function setMap2(centerLatlng, partners){
                                            // Ensure radius has a default value if it's not already set
                                            if(radius == null || radius == ""){
                                                radius = 5000;
                                            }
                                            let mapZoom = 10;
                                            if (radius < 10) {
                                                mapZoom = 14;
                                            } else if (radius >= 10 && radius < 30) {
                                                mapZoom = 13;
                                            } else if (radius >= 30 && radius < 40) {
                                                mapZoom = 11;
                                            } else if (radius >= 40 && radius < 50) {
                                                mapZoom = 9;
                                            } else if (radius >= 50) {
                                                mapZoom = 8;
                                            }

                                            // Creating a map object
                                            var map = L.map('map').setView(centerLatlng, mapZoom);
                                            console.log(mapZoom);
                                            // Creating a Layer object
                                            var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
                                            // Adding layer to the map
                                            map.addLayer(layer);

                                            // Validate partners parameter
                                            if (!partners || partners.type !== "FeatureCollection" || !Array.isArray(partners.features)) {
                                                console.error('Invalid or missing partners data');
                                                return;
                                            }

                                            // Adding custom markers and popups
                                            partners.features.forEach((feature) => {

                                                const partnerData = feature.properties; // Extract partner data from feature properties

                                                var coordinates = feature.geometry.coordinates;

                                                var latandlong = { "lat":coordinates[1],"lng":coordinates[0] };

                                                var marker = L.marker(latandlong, {
                                                    icon: L.icon({
                                                        iconUrl: '{{ asset('map-icon.png') }}', // URL to your custom marker image
                                                        iconSize: [60, 60],
                                                        iconAnchor: [15, 30], // Point of the icon which will correspond to marker's location
                                                        popupAnchor: [0, -30] // Point from which the popup should open relative to the iconAnchor
                                                    })
                                                }).addTo(map);

                                                // set marker
                                                marker.on("click", function() {
                                                    const category = partnerData.category;
                                                    const shop_name = partnerData.shop_name;
                                                    const address = partnerData.address;
                                                    if (!partnerData.cover_photo || partnerData.cover_photo === "undefined" || partnerData.cover_photo === "https://fineme.de/") {
                                                        var partner_cover_photo = "{{ asset('map-icon.png') }}";
                                                    }else{
                                                        var partner_cover_photo =  partnerData.cover_photo
                                                    }
                                                    //console.log(partner_cover_photo);
                                                    const cover_photo = partner_cover_photo;
                                                    const distance = partnerData.distance;
                                                    const average_ratings = partnerData.average_ratings;
                                                    const total_reviews = partnerData.total_reviews;
                                                    const profile_link = partnerData.profile_link;
                                                    const open_time = partnerData.open_time;
                                                    const close_time = partnerData.close_time;

                                                    const content = `<div class="map-card-wrapper">
        <div class="map-card-img-wrapper">
            <a href="${profile_link}" class="d-block">
                <img src="${cover_photo}">
            </a>
        </div>
        <div class="map-card-info-wrapper">
            <h4><a href="${profile_link}">${shop_name}</a></h4>
            <label class="sub-srv">${category}</label>
            <ul class="mapCard-info-list mt-3">
                <li>
                    <div class="mapCard-inner-single">
                        <div class="mapCard-inner-icon">
                            <span><i class="fas fa-map-marker-alt"></i></span>
                        </div>
                        <div class="mapCard-inner-info">
                            <p>${address}</p>
                        </div>
                    </div>
                </li>
                 <!-- <li>
                        <div class="mapCard-inner-single">
                            <div class="mapCard-inner-icon">
                                <span><i class="fas fa-star"></i></span>
                            </div>
                            <div class="mapCard-inner-info">
                                <p>${average_ratings} (${total_reviews} Bewertungen)</p>
                            </div>
                        </div>
                    </li>
                   -->
                <li>
                    <div class="mapCard-inner-single">
                        <div class="mapCard-inner-icon">
                            <span><i class="fas fa-location-arrow "></i></span>
                        </div>
                        <div class="mapCard-inner-info">
                            <p>${distance} km entfernt</p>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="mapCard-inner-single">
                        <div class="mapCard-inner-icon">
                            <span><i class="fas fa-clock"></i></span>
                        </div>
                        <div class="mapCard-inner-info">
                            <p>Open: ${open_time} - ${close_time}</p>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>`;

                                                    // Create a popup and set its content
                                                    L.popup()
                                                        .setLatLng(marker.getLatLng())
                                                        .setContent(content)
                                                        .openOn(map);
                                                });
                                            });
                                        }

                                */


        /* // Google map For Show Marker and lat long
                                             function setGoogleMap(centerLatlng, partners) {
                                                 //console.log(partners)
                                                 // Create the map.
                                                 //let radius = $('input[name="distanceRadius"]').val()
                                                 if(radius == null || radius == ""){
                                                     radius = 5000;
                                                 }
                                                 let mapZoom = 10;

                                                 if (radius < 10) {
                                                     mapZoom = 14;
                                                 } else if (radius >= 10 && radius < 30) {
                                                     mapZoom = 13;
                                                 } else if (radius >= 30 && radius < 40) {
                                                     mapZoom = 11;
                                                 } else if (radius >= 40 && radius < 50) {
                                                     mapZoom = 9;
                                                 } else if (radius >= 50) {
                                                     mapZoom = 8;
                                                 }

                                                 const map = new google.maps.Map(document.getElementById('map'), {
                                                     zoom: mapZoom,
                                                     center: centerLatlng,
                                                     styles: mapStyle,
                                                 });
                                                 // Marker Icons Implementation

                                                 //console.log('Mudassar here : ', centerLatlng.lat);

                                                 markers = new google.maps.Marker({
                                                     position: centerLatlng,
                                                     map: map,
                                                     title: 'Center of Map'
                                                 });

                                                 // Add click event listenecal
                                                 calcRadius(markers, map, centerLatlng, (radius * 1000));

                                                 // Load the stores GeoJSON onto the map.
                                                 map.data.addGeoJson(partners, {
                                                     idPropertyName: 'id'
                                                 });

                                                 map.data.setStyle((feature) => {
                                                     return {
                                                         icon: {
                                                             url: "{{ asset('map-icon.png') }}",
                                                             scaledSize: new google.maps.Size(60, 60),
                                                         },
                                                     };
                                                 });

                                                 const apiKey = "{{ getOption('GOOGLE_MAP_API_KEY') }}";
                                                 const infoWindow = new google.maps.InfoWindow();

                                                 // Show the information for a store when its marker is clicked.
                                                 map.data.addListener('click', (event) => {
                                                     const category = event.feature.getProperty('category');
                                                     const shop_name = event.feature.getProperty('shop_name');
                                                     const address = event.feature.getProperty('address');
                                                     const cover_photo = event.feature.getProperty('cover_photo');
                                                     if (!cover_photo || cover_photo === "undefined") {
                                                         cover_photo = "{{ asset('map-icon.png') }}";
                                                     }
                                                     const distance = event.feature.getProperty('distance');
                                                     const average_ratings = event.feature.getProperty('average_ratings');
                                                     const total_reviews = event.feature.getProperty('total_reviews');
                                                     const profile_link = event.feature.getProperty('profile_link');
                                                     const open_time = event.feature.getProperty('open_time');
                                                     const close_time = event.feature.getProperty('close_time');
                                                     const position = event.feature.getGeometry().get();

                                                     const content = `<div class="map-card-wrapper">
         <div class="map-card-img-wrapper">
             <a href="${profile_link}" class="d-block">
                 <img src="${cover_photo}">
             </a>
         </div>
         <div class="map-card-info-wrapper">
             <h4><a href="${profile_link}">${shop_name}</a></h4>
             <label class="sub-srv">${category}</label>
             <ul class="mapCard-info-list mt-3">
                 <li>
                     <div class="mapCard-inner-single">
                         <div class="mapCard-inner-icon">
                             <span><i class="fas fa-map-marker-alt"></i></span>
                         </div>
                         <div class="mapCard-inner-info">
                             <p>${address}</p>
                         </div>
                     </div>
                 </li>
                 <li>
                     <div class="mapCard-inner-single">
                         <div class="mapCard-inner-icon">
                             <span><i class="fas fa-star"></i></span>
                         </div>
                         <div class="mapCard-inner-info">
                             <p>${average_ratings} (${total_reviews} Bewertungen)</p>
                         </div>
                     </div>
                 </li>
                 <li>
                     <div class="mapCard-inner-single">
                         <div class="mapCard-inner-icon">
                             <span><i class="fas fa-location-arrow "></i></span>
                         </div>
                         <div class="mapCard-inner-info">
                             <p>${distance} km entfernt</p>
                         </div>
                     </div>
                 </li>
                 <li>
                     <div class="mapCard-inner-single">
                         <div class="mapCard-inner-icon">
                             <span><i class="fas fa-clock"></i></span>
                         </div>
                         <div class="mapCard-inner-info">
                             <p>@lang('Open') : ${open_time} -
                                         ${close_time}</p>
                         </div>
                     </div>
                 </li>
             </ul>
         </div>
     </div>`;

                                                     infoWindow.setContent(content);
                                                     infoWindow.setPosition(position);
                                                     infoWindow.setOptions({
                                                         pixelOffset: new google.maps.Size(0, -30)
                                                     });
                                                     infoWindow.open(map);
                                                 });
                                             }*/
    </script>



    <script>
        const mapStyle = [{
                "featureType": "administrative",
                "elementType": "all",
                "stylers": [{
                        "visibility": "on"
                    },
                    {
                        "lightness": 33
                    }
                ]
            },
            {
                "featureType": "landscape",
                "elementType": "all",
                "stylers": [{
                    "color": "#f2e5d4"
                }]
            },
            {
                "featureType": "poi.park",
                "elementType": "geometry",
                "stylers": [{
                    "color": "#c5dac6"
                }]
            },
            {
                "featureType": "poi.park",
                "elementType": "labels",
                "stylers": [{
                        "visibility": "on"
                    },
                    {
                        "lightness": 20
                    }
                ]
            },
            {
                "featureType": "road",
                "elementType": "all",
                "stylers": [{
                    "lightness": 20
                }]
            },
            {
                "featureType": "road.highway",
                "elementType": "geometry",
                "stylers": [{
                    "color": "#c5c6c6"
                }]
            },
            {
                "featureType": "road.arterial",
                "elementType": "geometry",
                "stylers": [{
                    "color": "#e4d7c6"
                }]
            },
            {
                "featureType": "road.local",
                "elementType": "geometry",
                "stylers": [{
                    "color": "#fbfaf7"
                }]
            },
            {
                "featureType": "water",
                "elementType": "all",
                "stylers": [{
                        "visibility": "on"
                    },
                    {
                        "color": "#acbcc9"
                    }
                ]
            }
        ];


        function currentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                console.log("Geolocation is not supported by this browser.");
            }
        }

        function showPosition(position) {
            //our action
            $('input[name="longitude"]').val(position.coords.longitude)
            $('input[name="latitude"]').val(position.coords.latitude)

            mapLatLng = {
                lat: parseFloat(position.coords.latitude),
                lng: parseFloat(position.coords.longitude)
            }

            getReverseGeocodingData(position.coords.latitude, position.coords.longitude)

            getAjaxPosts();
        }

        //for get address name as formated
        function getReverseGeocodingData(lat, lng) {
            var latlng = new google.maps.LatLng(parseFloat(lat), parseFloat(lng));
            // This is making the Geocode request
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                'latLng': latlng
            }, (results, status) => {
                // This is checking to see if the Geoeode Status is OK before proceeding
                //console.log("1615 " + results)
                if (status == google.maps.GeocoderStatus.OK) {
                    var city = "";
                    var address = (results[0].formatted_address);
                    for (var i = 0; i < results[0].address_components.length; i++) {
                        var addressType = results[0].address_components[i].types[0];
                        if (addressType == "locality") {
                            city = results[0].address_components[i].long_name;
                            break; // Once city is found, exit the loop
                        }
                    }

                    //console.log("New search City:"+ city +" new search address :"+ address);

                    $('#SearchGoogleLocation').val(address);
                    $('#cityid').val(city);
                    $('.cityval').text(city);
                    $('.cityLink').attr('data-city', city); // sets

                    var catName = "{{ strtolower($categoryname) }}";

                    updateFormUrl(catName, city);

                    $('#searchFormNew').submit();
                    // var address = (results[0].formatted_address);
                    // $('#SearchGoogleLocation').val(address);
                }
            });
        }


        function calcRadius(marker, map, centerLatlng, radiusVal) {
            circle = new google.maps.Circle({
                map: map,
                fillColor: '#ca9e3f',
                fillOpacity: 0.3,
                radius: radiusVal,
                strokeColor: '#ca9e3f',
                strokeOpacity: 0.9,
                center: centerLatlng,
                strokeWeight: 2
            });
            circle.bindTo('center', marker, 'position');
        }

        new flatpickr(document.querySelectorAll('.flatpickr-input'), {
            altInputClass: '',
            locale: "de", // locale for this instance only
            altInput: true,
            enableTime: true,
            minDate: "today",
            dateFormat: "Y-m-d H:i",
            onChange: function(selectedDates, dateStr, instance) {
                $('#booking_date_time').val(dateStr);
            }
        });

        /*

        $(".cityLink").click(function(e){
            e.preventDefault();
            //alert(cityName + catName);
            var lat             = parseFloat($('input[name="latitude"]').val());
            var long            = parseFloat($('input[name="longitude"]').val());
            var location_val    = $('#SearchGoogleLocation').val();

            var catName         = $(this).attr("data-catname");
            var city            = $(this).attr("data-city").toLowerCase();

            var city1 = $('#cityid').val().toLowerCase();
            if(city != city1){
                city = city1;
            }
            var url = '/search/';
            if (catName && city) {
                url += encodeURIComponent(catName) + '/' + encodeURIComponent(city);
            } else if (city) {
                url += 'all/' + encodeURIComponent(city);
            }
            var parems =  "?lat="+lat+"&long="+long+"&loc="+location_val;
            // Redirect to the constructed URL
            window.location.href = url+parems;

        });*/



        function doesFileExist(urlToFile) {
            var xhr = new XMLHttpRequest();
            xhr.open('HEAD', urlToFile, false);
            xhr.send();

            if (xhr.status == "404") {
                console.log("File doesn't exist");
                return false;
            } else {
                console.log("File exists");
                return true;
            }
        }


        $('#resultDiv').on('click', '.pagination a', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var page = url.split('page=')[1]; // Extract page number from URL
            //console.log("Call of next page : page no : " + page);
            // Add the 'active' class to the clicked pagination link
            $('li').removeClass('active');
            $(this).parent().addClass('active');
            //console.log("Call of next page: page no: " + page);
            getAjaxPosts(page);

            // Focus on First Record
            $('#showDataID').focus();

            /*
            var formData = $('#search').serializeArray();
            formData.push({name: 'page', value: page}); // Add page number to form data

            // Make AJAX request to fetch the paginated data
            $.ajax({
                type: 'GET',
                url: $('#search').attr('action'),
                data: formData, // Pass the form data including the page number
                success: function(response) {
                    // Update the HTML content of resultDiv with the received data
                    $('#resultDiv').html(response.html);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });

            */
        });


        $(".cityLink").click(function(e) {

            e.preventDefault();

            var catName = $(this).attr("data-catname");

            var city = $(this).attr("data-city").toLowerCase();

            var city2 = $('#cityid').val().toLowerCase();

            if (city != city2) {
                city = city2;
            }

            updateFormUrl(catName, city);

            $('#searchFormNew').submit();

        });

        // Construct SEO-friendly URL
        function updateFormUrl(catName, city) {

            {{-- //catName      =   {{strtolower($categoryname)}}; --}}
            if (catName == "" || catName == null || catName == "undefined") {
                @if (isset($categoryname))
                    catName = "{{ strtolower($categoryname) }}";
                @else
                    catName = "all";
                @endif
            }

            if (catName == "Mobiler Friseur" || catName == "mobiler friseur") {
                catName = "mobiler-friseur";
            }

            if (city == "" || city == null || city == "undefined") {
                city = $('#city').val();
                if (city == "" || city == null || city == "undefined") {
                    city = "{{ collect(request()->segments())->last() }}";
                }
            }

            catName = catName.toLowerCase();

            city = city.toLowerCase();

            var url = '/';

            url += encodeURIComponent(catName) + '/' + encodeURIComponent(city);

            var formUrl = '{{ url('/') }}' + url;
            //console.log(formUrl);
            $('#searchFormNew').attr('action', formUrl);

        }


        function strtofirstCapital(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    </script>
@endpush
