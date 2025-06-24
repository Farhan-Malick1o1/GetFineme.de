@extends('layout/app')
@section('title', __('Fineme'))
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!--header content section start-->

    <!--header content section start-->
    @foreach ($hero_section as $hero_data)
        <style>
            .lottie {
                width: 250px;
                height: auto;
                position: absolute;
            }

            .lottie-item-1 {
                left: 10%;
                top: 100px;
            }

            .lottie-item-2 {
                right: 10%;
                top: 100px;
            }

            .lottie-item-3 {
                left: 15%;
                bottom: 0px;
            }

            .lottie-item-4 {
                right: 15%;
                bottom: 0px;
            }

            #headerContent .masking {
                top: 0;
                width: 100%;
                height: 100%;
                background: transparent url("{{ asset('frontend/header/masking.svg') }}") 0% 0% no-repeat padding-box;
                opacity: 0.5;
                position: absolute;
                background-position-x: center
            }

            #headerContent {
                position: relative;
                background-color: #f8f1e2 !important;
                padding: 6rem 0;
            }

            @media only screen and (max-width: 970px) {
                #headerContent .masking {
                    opacity: 0
                }

                .lottie-item-1 {
                    left: -10%;
                    top: 0;
                    width: 200px;
                }

                .lottie-item-2 {
                    right: -10%;
                    top: 0;
                    width: 200px;
                }

                .lottie-item-3 {
                    left: -50px;
                    bottom: 0;
                    width: 200px;
                }

                .lottie-item-4 {
                    right: -50px;
                    bottom: 0;
                    width: 200px;
                }
            }
        </style>
        <style>
            .grecaptcha-badge {
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 1000;
                visibility: visible;
                opacity: 1;
            }
        </style>
        <style>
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
        </style>

        @php
            $http = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
            $domain = $_SERVER['SERVER_NAME'];
            $url = "$http" . "$domain";
            //dd($url);
        @endphp


        <section id="headerContent">

            {{--            <div class="lottie lottie-item-1" data-animation-path="{{ asset('frontend/header/paws.json') }}" --}}
            {{--                 data-anim-loop="true" data-name="paws"></div> --}}
            <div class="lottie lottie-item-2" data-animation-path="{{ asset('frontend/header/Scissor.json') }}"
                data-anim-loop="true" data-name="Scissor"></div>
            <div class="lottie lottie-item-3" data-animation-path="{{ asset('frontend/header/Erassor.json') }}"
                data-anim-loop="true" data-name="Erassor"></div>
            <div class="lottie lottie-item-4" data-animation-path="{{ asset('frontend/header/Hair Dryer.json') }}"
                data-anim-loop="true" data-name="Hair"></div>
            <div class="masking"></div>
            @include('includes.alerts')
            <!-- <img src="./assets/images/headerContent/combs-scissors-copy-space.jpg" alt="" class="hd"> -->
            <div class="container">
                <div class="header_main_content text-center">

                    <h2 class="header_content_title fs-1 fw-bold text-dark">@lang($hero_data->title)</h2>
                    <p class="header_content_text  text-dark">@lang($hero_data->sub_title)</p>
                    
                    <form class="row justify-content-center" method="post" id="searchForm" action="#"
                        autocomplete="off">
                        @csrf
                        <div class="col-md-6 ">
                            <div style="">
                                <div class="mb-3 mt-3 position-relative">
                                    <input type="text" name="topic" id="searchTopic" class="form-control search_input"
                                        placeholder="{{ __('Topic: Hair Dresser') }}" value="">
                                    <input type="hidden" name="category_id" id="category_id">
                                    <div class="topic-list">
                                        <strong>@lang('Recent Search')</strong>
                                        <ul class="p-0">
                                            @php
                                                // dd($categories);
                                            @endphp
                                            @foreach ($categories as $category)
                                                <li data-id="{{ $category->id }}" data-name="{{ __($category->name) }}">
                                                    {{ __($category->name) }} <i class="far fa-circle float-end"></i>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <div class="input-group mb-3">
                                    <input type="hidden" name="latitude" id="lat" />
                                    <input type="hidden" name="longitude" id="long" />
                                    <input type="hidden" name="city" id="city" />
                                    <input type="text" name="location" class="form-control search_input"
                                        placeholder="{{ __('Adresse z.B. Oldenburg') }}" id="SearchGoogleLocation">
                                </div>

                             


                                <div class="input-group mb-3">
                                    <button type="submit"
                                        class="btn btn-outline-dark rounded-0 w-100 submitBtn">@lang('Find On Fineme')</button>
                                    {{-- <button type="button" class="btn btn-outline-dark rounded-0 w-100 disabled submitBtn">@lang('Find On Fineme')</button> --}}
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- / .row -->
            </div>
            <!-- / .container -->
        </section>
    @endforeach
    <!-- / .container -->


    <!--header content section end-->


    <!--temp section -->
    <div class="container-fluid opc-Container  gardient-red" style="position:relative;background: #ca9e3f;">
        <div style="position: relative;">
            <div class="container-fluid opc-Container " style="padding-top:30px; padding-bottom:15px; position:relative;">
                <div class="container-inner">
                    <div style="" class="">
                        <p style="text-align: center;color:white"><span style="font-size:18px;"><strong><span
                                        style="">
                                        <font style="vertical-align: inherit;">
                                            <font style="vertical-align: inherit;">Noch heute registrieren und kostenlos
                                            </font>
                                        </font>
                                    </span></strong>
                                <font style="vertical-align: inherit;"><a href="{{ url('partner/register') }}"
                                        style="text-decoration: underline;"><span style="color: #fff">
                                            <font style="vertical-align: inherit;">Partner werden</font>
                                        </span></a></font><strong> </strong><span style="color:#ffffff;">
                                    <font style="vertical-align: inherit;"></font>
                                </span><a href="/partner-werden" style="text-decoration: underline;"><span
                                        style="color:#ffffff;">
                                        <font style="vertical-align: inherit;"></font>
                                    </span></a>
                            </span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- temp section end!-->
    <!--body content start-->

    <div class="page-content">

        <!--feature start-->
        <section class="text-center p-0 mt-5">
            <div class="container">
                <div>
                    <h1 class="kk-section-title">@lang('Simply nicer to book')!</h1>
                </div>
                <div class="row align-items-center feature_carousel p-4">
                    @foreach ($booking_section as $key => $value)
                        <div class="col-xl-4 col-lg-4 mb-8 mb-lg-0">
                            <div class="px-4 py-7 rounded hover-translate kk-shadow">
                                <div>
                                    <img class="m-auto" style="width: 60px !important;" src="{{ asset($value->icon) }}"
                                        alt="">
                                </div>
                                <h5 class="mt-4 mb-3">@lang($value->title)</h5>
                                <p class="mb-0">@lang($value->description)</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!--feature end-->



        <!--services start-->

        <section id="service_section" class="d-none">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-12 col-md-12 col-lg-8 mb-8 mb-lg-0">
                        <div class="mb-8">
                            <h2 class="mt-3 font-w-5">@lang('Our Services')</h2>
                            <p class="lead mb-0 fs-6">@lang('All types of businesses need access to development resources, so we give you the option to decide how much you need to use.')</p>
                        </div>
                    </div>
                </div>
                <!-- / .row -->
                <div class="row align-items-center service_carousel p-4">
                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 p-2 ">
                        <div class="px-4 py-7 rounded hover-translate text-center bg-white">
                            <div>
                                <img class="img-fluid mx-auto w-25 mb-3"
                                    src="{{ asset('frontend/images/services_section/hairdresser.png') }}" alt="">
                            </div>
                            <h5 class="mb-4 fs-3 text-capitalize">@lang('hair dresser')</h5>
                            <p>@lang('Serspiciatis unde omnis iste natus error sit doloremque laudantium, totam rem aperiam.')</p>
                            <a class="btn btn-primary" href="#">@lang('Book an appoinment')</a>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 p-2">
                        <div class="px-4 py-7 rounded hover-translate text-center bg-white ">
                            <div>
                                <img class="img-fluid mx-auto w-25 mb-3"
                                    src="{{ asset('frontend/images/services_section/bridal.png') }}" alt="">
                            </div>
                            <h5 class="mb-4 fs-3 text-capitalize">@lang('bridal service')</h5>
                            <p>@lang('Serspiciatis unde omnis iste natus error sit doloremque laudantium, totam rem aperiam.')</p>
                            <a class="btn btn-primary" href="#">@lang('Book an appoinment')</a>

                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 p-2 ">
                        <div class="px-4 py-7 rounded hover-translate text-center bg-white">
                            <div>
                                <img class="img-fluid mx-auto w-25 mb-3"
                                    src="{{ asset('frontend/images/services_section/hairex.png') }}" alt="">
                            </div>
                            <h5 class="mb-4 fs-3 text-capitalize">@lang('hair extension')</h5>
                            <p>@lang('Serspiciatis unde omnis iste natus error sit doloremque laudantium, totam rem periam.')</p>
                            <a class="btn btn-primary" href="#">@lang('Book an appoinment')</a>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--services end-->
        {{-- mobile app section start --}}
        <section class="bg-primary mobile_app py-5" style="height: 450px; overflow: hidden;">
            <div class="container">
                @foreach ($app_section as $app_data)
                    <div class="row">
                        <div class="col-lg-8 col-md-6 col-sm-6 mb-lg-0 mb-md-0 mb-xl-0 mb-5 pt-sm-10">
                            <div>
                                <p><span
                                        class="fs-1 bg-black text-white px-lg-3 px-md-0 px-sm-0 py-lg-1 py-md-0 py-sm-0  ">@lang($app_data->title)</span>
                                </p>
                                <p><span
                                        class="fs-2 bg-black text-white px-lg-3 px-md-0 px-sm-0 py-lg-1 py-md-0 py-sm-0">@lang($app_data->sub_title)</span>
                                </p>

                                <div class="app_link_img">
                                    <a href="{{ $app_data->android_app_url }}" target="_blank">
                                        <img class=" mb-2" height="50px"
                                            src="{{ asset('/frontend/images/mobile_app/android.png') }}" alt="">
                                    </a>
                                    <a href="{{ $app_data->ios_app_url }}" target="_blank">
                                        <img class="mb-2" height="50px"
                                            src="{{ asset('/frontend/images/mobile_app/ios.png') }}" alt="">
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="overflow-hidden mbl_img" style="height: 420px;">
                                <img class="img-fluid w-75 ml-lg-11 ml-xl-11 m-md-0 ml-sm-0"
                                    src="{{ asset($app_data->bg_image) }}" alt="">
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        {{-- mobile app section end --}}


        <!--top salon start-->

        {{-- <section id="top_salon">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-12 col-md-12 col-lg-8 mb-8 mb-lg-0">
                        <div class="mb-8">
                            <h2 class="mt-3 font-w-5">Top Salons</h2>
                            <p class="lead mb-0 fs-6">All types of businesses need access to development resources, so we
                                give you the option to decide how much you need to use.</p>
                        </div>
                    </div>
                </div>
                <!-- / .row -->
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-3 col-sm-6 mt-6 mt-sm-0 p-3">
                        <div class="card border-0 shadow-primary">
                            <img src="{{ asset('/frontend/images/topSalon/s6.jpg') }}" class="card-img-top" alt="">
                            <div class="card-body text-start">
                                <h5 class="card-title ">Hair with Flair</h5>
                                <p class="card-text mb-2 text-primary">5.0 <span class="font_size_13">&#xf005 &#xf005
                                        &#xf005 &#xf005 &#xf005</span></p>
                                <small class="text-muted"><span>&#xf3c5</span> Germany</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-sm-6 mt-6 mt-sm-0 p-3">
                        <div class="card border-0 shadow-primary">
                            <img src="{{ asset('/frontend/images/topSalon/s7.jpg') }}" class="card-img-top" alt="">
                            <div class="card-body text-start">
                                <h5 class="card-title ">Hair with Flair</h5>
                                <p class="card-text mb-2 text-primary">5.0 <span class="font_size_13">&#xf005 &#xf005
                                        &#xf005 &#xf005 &#xf005</span></p>
                                <small class="text-muted"><span>&#xf3c5</span> Germany</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-sm-6 mt-6 mt-sm-0 p-3">
                        <div class="card border-0 shadow-primary">
                            <img src="{{ asset('/frontend/images/topSalon/s8.jpg') }}" class="card-img-top" alt="">
                            <div class="card-body text-start">
                                <h5 class="card-title ">Hair with Flair</h5>
                                <p class="card-text mb-2 text-primary">5.0 <span class="font_size_13">&#xf005 &#xf005
                                        &#xf005 &#xf005 &#xf005</span></p>
                                <small class="text-muted"><span>&#xf3c5</span> Germany</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-sm-6 mt-6 mt-sm-0 p-3">
                        <div class="card border-0 shadow-primary">
                            <img src="{{ asset('/frontend/images/topSalon/s9.jpg') }}" class="card-img-top" alt="">
                            <div class="card-body text-start">
                                <h5 class="card-title ">Hair with Flair</h5>
                                <p class="card-text mb-2 text-primary">5.0 <span class="font_size_13">&#xf005 &#xf005
                                        &#xf005 &#xf005 &#xf005</span></p>
                                <small class="text-muted"><span>&#xf3c5</span> Germany</small>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </section> --}}


        <!--top salon end-->



        <!--become a partner start-->

        <section class="bg-light">
            <div class="container">
                @foreach ($partner_section as $partner_data)
                    <div class="row align-items-center justify-content-between">
                        <div class="col-12 col-lg-6 mb-6 mb-lg-0">
                            <img src="{{ asset($partner_data->image) }}" alt="Image" class="img-fluid">
                        </div>
                        <div class="col-12 col-lg-6 col-xl-5">
                            <div>
                                <h2 class="mt-3 font-w-5">@lang($partner_data->title)</h2>
                                <p class="lead fs-6">@lang($partner_data->description)</p>
                            </div>
                            <a href="{{ url('partner/register') }}" class="btn btn-primary mt-5">@lang('Become a partner')</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        <!--become e partner end-->

        {{-- benifits section start --}}
        <section>
            <div class="container">
                <div class="text-center">
                    <h5>@lang('Fineme.de')</h5>
                    <h3 class="text-primary font-w-7 fs fs-sm-20">@lang('be proud of your beauty.')</h3>
                </div>
                <div class="row mt-5 benifit_carousel">
                    @foreach ($benifit_section as $benifit)
                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 p-3 benifits_card">
                            <!-- Card -->
                            <div class=" rounded hover-translate text-center bg-white">
                                <!-- Body -->
                                <div class="text-center p-o p-md-4">

                                    <div class="mb-5">
                                        <img class="img-fluid d-block m-auto w-25" src="{{ asset($benifit->image) }}"
                                            alt="">
                                    </div>
                                    <p class="fs-5 text-black text-center">@lang($benifit->title)</p>
                                    <!-- Features -->
                                    <div class="d-flex align-items-start ">
                                        <!-- Text -->
                                        <i class="fas fa-square-check text-primary font-weight-bold fs-4"></i>
                                        <p class="text-start ml-3">@lang($benifit->text_1)</p>

                                    </div>

                                    <div class="d-flex align-items-start ">
                                        <!-- Text -->
                                        <i class="fas fa-square-check text-primary font-weight-bold fs-4"></i>
                                        <p class="text-start ml-3">@lang($benifit->text_2)</p>

                                    </div>

                                    <div class="d-flex align-items-start ">
                                        <!-- Text -->
                                        <i class="fas fa-square-check text-primary font-weight-bold fs-4"></i>
                                        <p class="text-start ml-3">@lang($benifit->text_3)</p>

                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
        {{-- faq contact section end --}}
        </section>
        {{-- benifits section end --}}

        {{-- faq contact link section start --}}
        
        {{-- 
        <section class="bg-light">
            <div class="container">
                <div class="text-center">
                    <h3>@lang('FAQ & Contact')</h3>
                    <p>@lang("Do you have a question or need help? Read our FAQ's or simply contact us").</p>
                    <a href="{{ url('/faq-contact') }}" class="btn btn-primary">@lang('FAQ & Contact')</a>
                </div>
            </div>
        </section> 
        --}}
        {{-- faq contact section end --}}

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

            $meta_keywords =
                'Willkommen bei ' . ucfirst($keywords) . '✓Bewertungen✓Leistungen✓Preise✓Flexible Terminbuchung';
            $meta_description = '';
            if (isset($getSeoData->meta_description) && $getSeoData->meta_description != null) {
                $meta_description = $getSeoData->meta_description;
            }

            //dd($getSeoData,$getSeoCityData);
            //dd($title_h1,$title_h2,$city,$keywords,$meta_description);

        @endphp

        <div class="g-recaptcha" data-sitekey="{{ env('NOCAPTCHA_SITEKEY') }}" data-callback="onReCaptchaSuccess"
            data-size="invisible">
        </div>

    </div>

    <section class="listing-wrapper" style="padding: 30px 0px 0px 0px;">
        <div class="container-fluid pe-0">
            <div class="row gx-0">
                <div class="col-lg-12">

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
                        //dd($h1,$intro);
                    @endphp


                    @php
                        $h2 = '';
                        if (isset($title_h2) && $title_h2 != null) {
                            $h2 = $title_h2;
                        }
                        $long_text = '';
                        if (isset($end_long_text)) {
                            $long_text = $end_long_text;
                        }
                    @endphp

                    @if ((isset($h2) && isset($long_text)) || isset($getSeoCityData))
                        <div class="after-listing-content">
                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    @if (isset($h2) && $h2 != null && (isset($long_text) && $long_text != null))
                                        <div class="listing-after-content">
                                            <h2 class="pt-4"><span id="heading_h2">Finden Sie mobile Beauty
                                                    Dienstleister überall in Deutschland</span>
                                                {{-- <h2 class="pt-4"><span id="heading_h2"> {!! $h2 !!} </span> --}}
                                            </h2>
                                            {{-- <p><span id="long_text_h2"> {!! $long_text !!} </span> </p> --}}
                                        </div>
                                    @endif
                                    @if (isset($getSeoCityData) && $getSeoCityData != null)
                                        <div class="content-nav-wrapper">
                                            <ul class="mb-0">
                                                @foreach ($getSeoCityData as $cityData)
                                                    <li>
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


    <!--body content end-->
@endsection

@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp
@push('script')
    {{-- <script src='https://www.google.com/recaptcha/api.js'></script> --}}
    <script src="https://www.google.com/recaptcha/api.js?render={{ env('NOCAPTCHA_SITEKEY') }}" async defer></script>

    <script>
        function onReCaptchaSuccess(token) {
            // Handle successful reCAPTCHA here (optional)
        }

        grecaptcha.ready(function() {
            grecaptcha.execute('{{ env('NOCAPTCHA_SITEKEY') }}', {
                action: 'homepage'
            }).then(function(token) {
                onReCaptchaSuccess(token);
            });
        });
    </script>
    <script>
        $('#searchTopic').on('click', function() {
            $('.topic-list').show()
        })

        $('body').click(function(evt) {
            if (evt.target.id != "searchTopic") {
                $('.topic-list').hide()
            }
        });

        $('#searchTopic').on('keyup', function() {
            var value = $(this).val()
            $('.topic-list').show()
        })

        $('.topic-list ul li').on('click', function() {
            var name = $(this).data('name')
            var id = $(this).data('id')
            $('#searchTopic').val(name)
            $('input[name="category_id"]').val(id)
            $('.topic-list').hide()
            updateFormUrl();
        })

        $('#SearchGoogleLocation').on("keypress", function(e) {
            console.log($(this).val());
            if (e.keyCode == 13) {
                var searchValue = $(this).val(); // Get the value typed in the search box

                $('#searchTopic').val(searchValue);

                console.log(searchValue.length);

                if (searchValue.length > 0) {

                    var item = $('.topic-list ul li[data-name="' + searchValue +
                        '"]'); // Find the corresponding item in the topic list
                    //alert(item);
                    if (item.length > 0) { // Check if such an item exists
                        var name = item.data('name');
                        //console.log("First Value " + name);
                        var id = item.data('id');
                        //console.log("Second ID Value " + id);
                        $('#searchTopic').val(name);
                        $('input[name="category_id"]').val(id);
                    }
                    //updateFormUrl();
                    $('.topic-list').hide();
                    //initAutocomplete();
                    $('#searchForm').submit();
                    //updateFormUrl();
                    return false; // prevent the button click from happening
                }
            }

            /* if (e.keyCode == 13) {
                 // alert("inside if ");
                 var item = $('.topic-list ul li')[0];
                 // console.log("First Value " + item);
                 var name = $('.topic-list ul li')[0].data('name');
                 // console.log("Name Value " + name);
                 var id = $('.topic-list ul li')[0].data('id');
                 // console.log("ID Value" + id);
                 $('#searchTopic').val(name);
                 $('input[name="category_id"]').val(id);
                 $('.topic-list').hide();
                 $('#searchForm').submit();
                 return false; // prevent the button click from happening
             }*/

        });
    </script>
    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ getOption('GOOGLE_MAP_API_KEY') }}&region=DE&language=de&callback=initMap&v=weekly&libraries=places"
        async></script>

    {{--  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script> --}}

    <script>
        /*
                                        $('.submitBtn').on('click', function() {
                                        $('#searchForm').submit(); // Submit the form
                                        });

                                        */

        // $('.submitBtn').removeClass('disabled');
        function initMap() {
            currentLocation()
            //initAutocomplete()
            $(document).ready(function() {
                initAutocomplete();
                currentLocation();
                $('.submitBtn').removeClass('disabled');
            });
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

            const input = document.getElementById("SearchGoogleLocation");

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

            // // Create the search box and link it to the UI element.
            const searchBox = new google.maps.places.SearchBox(input);
            //console.log("586" + searchBox);
            searchBox.addListener("places_changed", () => {
                const places = searchBox.getPlaces();
                if (places.length == 0) {
                    return;
                }

                places.forEach((place) => {
                    if (!place.geometry || !place.geometry.location) {
                        console.log("Returned place contains no geometry");
                        return;
                    }
                    //our action
                    $('input[name="longitude"]').val(place.geometry.location.lng())
                    $('input[name="latitude"]').val(place.geometry.location.lat())

                    // Extract city from address components
                    let city = null;
                    place.address_components.forEach((component) => {
                        if (component.types.includes('locality')) {
                            city = component.long_name;
                        }
                    });

                    // Set city input value
                    if (city) {
                        $('input[name="city"]').val(city);
                    }
                    //alert(place.geometry.location.lng() + " Long : " + place.geometry.location.lat() + " City : " + city);

                    updateFormUrl();

                    $('.submitBtn').removeClass('disabled')
                });
            });
        }

        //get current location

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

            // mapLatLng = {
            //     lat: position.coords.latitude,
            //     lng: position.coords.longitude,
            // }

            // getReverseGeocodingData(position.coords.latitude, position.coords.longitude)

        }

        /*function showPositionOnSearch(position) {
            //our action
            $('input[name="longitude"]').val(position.coords.longitude)
            $('input[name="latitude"]').val(position.coords.latitude)

            mapLatLng = {
                lat: position.coords.latitude,
                lng: position.coords.longitude,
            }

            // getReverseGeocodingData(position.coords.latitude, position.coords.longitude)
        }*/


        function getReverseGeocodingData(lat, lng) {
            var latlng = new google.maps.LatLng(parseFloat(lat), parseFloat(lng));
            // This is making the Geocode request
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                'latLng': latlng
            }, (results, status) => {
                // This is checking to see if the Geoeode Status is OK before proceeding
                if (status == google.maps.GeocoderStatus.OK) {
                    //console.log(results[0]);
                    var address = (results[0].formatted_address);
                    var city = "";
                    for (var i = 0; i < results[0].address_components.length; i++) {
                        var addressType = results[0].address_components[i].types[0];
                        if (addressType == "locality") {
                            city = results[0].address_components[i].long_name;
                            break; // Once city is found, exit the loop
                        }
                    }
                    // Log the city name
                    $('#SearchGoogleLocation').val(address);

                    //console.log("City Before save " + city);
                    if (city != "" || city != null) {
                        $('input[name="city"]').val(city);
                        //$('#city').val(city);
                        city = city.toLowerCase();
                    } else {
                        city = "all";
                    }
                    //console.log("City After save " + city);
                    var categoryName = $('#searchTopic').val();
                    //var categoryName   =   $('input[name="topic"]').val();
                    if (categoryName) {
                        categoryName = categoryName.toLowerCase();
                    }

                    updateFormUrl();

                    $('.submitBtn').removeClass('disabled')
                }
            });
        }


        // Construct SEO-friendly URL
        function updateFormUrl() {
            var catName = $('input[name="topic"]').val();
            if (catName == "" || catName == null || catName == "undefined") {
                catName = $('#searchTopic').val().toLowerCase();
            }

            if (catName == "Mobiler Friseur" || catName == "mobiler friseur") {
                catName = "mobiler-friseur";
            }

            var city = $('input[name="city"]').val();
            if (city == "" || city == null || city == "undefined") {
                city = $('#city').val();
            }

            catName = catName.toLowerCase();
            if (catName == "" || catName == null || catName == "undefined") {
                catName = "all";
            }
            city = city.toLowerCase();
            if (city == "" || city == null || city == "undefined") {
                city = "all";
            }
            var url = '/';
            url += encodeURIComponent(catName) + '/' + encodeURIComponent(city);
            var formUrl = '{{ url('/') }}' + url;
            $('#searchForm').attr('action', formUrl);

        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.9.6/lottie.min.js" type="text/javascript"></script>
@endpush
