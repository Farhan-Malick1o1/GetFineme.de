@extends('layout/appLatest')
@section('title', __('FineMe'))
@section('content')

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="{{ url('lib/slidercaptcha.css') }}" rel="stylesheet" />
@if (!Str::contains(request()->getHost(), 'getfineme.com'))
    <meta name="robots" content="noindex, nofollow">
@endif
    <link href="{{ asset('/frontend/css/partnerPage.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    <style>
        .brushHighFirstSec {
            position: absolute;
            margin-top: -17px;
            left: 32.3% !important;
            width: 4%;
            height: auto !important;
            z-index: 0 !important;
        }

        .brushHighVideo {
            position: absolute;
            margin-top: 20px;
            left: 32.3% !important;
            width: 4%;
            height: auto !important;
            z-index: 0 !important;
        }

        .highlighted-textGehst {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;
            padding: 1.5%;
            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }


        .highlighted-textGehst::before {
            content: '';
            position: absolute;
            top: 24%;
            left: 16%;
            width: 76%;
            height: 55%;
            background-image: url(/frontend/images/partnership/carl.svg);
            background-size: cover;
            background-position: center;
            z-index: -1;
        }


        .highlighted-textWorld::before {
            content: '';
            position: absolute;
            top: 4%;
            left: -1%;
            width: 103%;
            height: 90%;

            background-image: url(/frontend/images/partnership/brushHighlight.svg);
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        .highlighted-textWorld {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;

            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }

        .highlighted-textDienstleister::before {
            content: '';
            position: absolute;
            top: 7%;
            left: 7%;
            width: 83%;
            height: 90%;
            background-image: url(/frontend/images/partnership/brushHighlight.svg);
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        .highlighted-textDienstleister {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;

            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }

        .brushHighlightMB {
            position: absolute;
            margin-top: 0%;
            left: 52% !important;
            width: 21%;
            height: auto !important;
            z-index: 0 !important;
        }

        @media (max-width: 576px) {
            .faq {
                width: 40%;
                margin-top: -10%;
            }

            .highlighted-textDienstleister {
                position: relative;
                font-family: poppins;
                font-size: 2rem;
                font-weight: 550;
                line-height: normal;
                text-align: left;
                color: #000;
                display: inline-block;
                z-index: 1;
            }

            .hero-sectionPartner h1 span {
                font-size: 2rem;
                font-weight: bold;
                margin-bottom: 20px;
                /* line-height: 1.2; */
            }

            .brushHighFirstSec {
                position: absolute;
                margin-top: -10px;
                left: 17% !important;
                width: 8%;
                height: auto !important;
                z-index: 0 !important;
            }

            .brushHighVideo {
                position: absolute;
                margin-top: 21px;
                left: 17% !important;
                width: 8%;
                height: auto !important;
                z-index: 0 !important;
            }

            .highlighted-textGehst {
                position: relative;
                font-family: poppins;
                font-size: 2rem;
                font-weight: 550;
                line-height: normal;
                text-align: left;
                color: #000;
                display: inline-block;
                padding: 1.5%;
                z-index: 1;
            }

            .brushHighlightSalons {
                position: absolute;
                margin-top: 15%;
                left: 52% !important;
                width: 36%;
                height: auto !important;
                z-index: 0 !important;
            }

            .brushHighlightMB {
                position: absolute;
                margin-top: 9%;
                left: 30% !important;
                width: 42%;
                height: auto !important;
                z-index: 0 !important;
            }

        }
    </style>

  @php
use Stichoza\GoogleTranslate\GoogleTranslate;

    $currentLocale = app()->getLocale();
    $tr = new GoogleTranslate($currentLocale);

    // dd($currentLocale);
@endphp
    <section class="">
        <div class="container">
            <div class="row signupcontainer" id="signupSection">
                <div class="col-12 col-lg-6 col-xl-6 p-0" data-aos="" data-aos-duration="1000" data-aos-delay="50">
                    <div class="p-5"
                        style="box-shadow: 0px 0px 30px 0px #ca9e3f1c; background: #ffff; border-radius: 10px 0px 0px 10px;">

                        <!-- Heading -->
                        <h3 class=" heading2">
                            {{ __('Be a part of FineMe') }}
                        </h3>
                        <p class="">
                            {{ __('More revenue. Less cost.') }}
                        </p>

                        <div class="">
                            <a class="btn btn googleBtn" href="{{ url('auth/google?role_name=partner') }}">
                                <img src="https://cdn-icons-png.flaticon.com/512/2991/2991148.png"
                                    style="margin-right: 5px;height:15px">
                                <span>{{ __('Sign up with Google') }}</span>
                            </a>
                        </div>

                        <div class="or-container">
                            <div class="line"></div>
                            <span class="or-text"><strong>{{ __('OR') }}</strong></span>
                            <div class="line"></div>
                        </div>

                        <div id="loader">
                            <img src="{{ asset('frontend/sci.gif') }}" alt="Loading..."
                                style="width: 100px; height: 100px;">
                        </div>

                        <form id="login-register-form" method="post" action="{{ url('register-submit') }}">
                            @csrf
                            <div class="messages"></div>

                            <div class="form-group">
                                <label>{{ __('Full Name') }}</label>
                                <input type="hidden" name="role_name" value="partner">
                                <input id="form_name" type="text" name="name" class="form-control"
                                    placeholder="{{ __('Enter your name') }}" required="required">
                                <div class="help-block with-errors name-error" style="display: none; color: red;"></div>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Email') }}</label>
                                <input id="form_email" type="email" name="email" class="form-control"
                                    placeholder="{{ __('Enter your email') }}" required="required">
                                <div class="help-block with-errors email-error" style="display: none; color: red;"></div>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Enter Password') }}</label>
                                <div class="input-with-icon">
                                    <input id="form_password" type="password" name="password" class="form-control"
                                        placeholder="{{ __('Enter your password') }}" required="required">
                                    <i class="fas fa-eye toggle-password"
                                        onclick="togglePasswordVisibility('form_password')"></i>
                                </div>
                                <div class="help-block with-errors password-error" style="display: none; color: red;"></div>
                            </div>

                            <style>
                                .input-with-icon {
                                    position: relative;
                                }

                                .input-with-icon input {
                                    padding-right: 30px;
                                }

                                .input-with-icon i {
                                    position: absolute;
                                    right: 10px;
                                    top: 50%;
                                    transform: translateY(-50%);
                                    cursor: pointer;
                                    color: #aaa;
                                }
                            </style>

                            <script>
                                function togglePasswordVisibility(inputId) {
                                    const inputField = document.getElementById(inputId);
                                    const eyeIcon = inputField.nextElementSibling;

                                    if (inputField.type === "password") {
                                        inputField.type = "text";
                                        eyeIcon.classList.remove('fa-eye');
                                        eyeIcon.classList.add('fa-eye-slash');
                                    } else {
                                        inputField.type = "password";
                                        eyeIcon.classList.remove('fa-eye-slash');
                                        eyeIcon.classList.add('fa-eye');
                                    }
                                }
                            </script>

                            <div class="form-group">
                                <div class="remember-checkbox clearfix mb-5">
                                    <div class="custom-control custom-checkbox">
                                        <label class="custom-control-label" for="agree">
                                            {{ __('By signing up, you agree to our') }}
                                            <a href="{{ url('terms') }}" target="_blank"
                                                style="color: black">{{ __('Terms of Service') }}</a>
                                            {{ __('and') }}
                                            <a href="{{ url('partner-agb') }}" target="_blank"
                                                style="color: black">{{ __('Privacy Policy') }}</a>.
                                        </label>
                                    </div>
                                    <div class="help-block with-errors agree-error"></div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block w-100" id="submit-btn">
                                {{ __('Register for free now') }}
                            </button>

                            <div id="email-error" class="error-message" style="display: none;">
                                {{ __('The email has already been taken.') }}
                            </div>
                        </form>

                        <div class="d-block mt-4 text-center">
                            <span class="text-muted mr-1">{{ __('Already have an account?') }}</span>
                            <a href="{{ url('login') }}" style="text-decoration: none">{{ __('Log in') }}</a>
                        </div>
                    </div>

                </div>


                <div class="col-12 col-lg-6 col-xl-6 RightBoxSignup">
                    <div class="p-5">
                        <h3 class="pb-4 fs-4">
                            <span class="heading2 text-white">
                                {{ __('Use the power of artificial intelligence to achieve even more!') }}
                            </span>
                        </h3>
                        <hr class="bg-light">
                        <div class="col-12" style="padding: 0px !important; font-size:18px">
                            <h5 class="text-white">{{ __('Your benefits') }}</h5>

                            <div class="d-flex">
                                <i class="fa-crown fas fs-6 p-1 text-primary"></i>
                                <h6 class="pl-1 pb-2 text-light" style="font-size:18px">
                                    {{ __('More customer inquiries directly via WhatsApp') }}
                                </h6>
                            </div>

                            <div class="d-flex">
                                <i class="fa-crown fas fs-6 p-1 text-primary"></i>
                                <h6 class="pl-1 pb-2 text-light" style="font-size:18px">
                                    {{ __('Increase visibility through AI marketing') }}
                                </h6>
                            </div>

                            <div class="d-flex">
                                <i class="fa-crown fas fs-6 p-1 text-primary"></i>
                                <h6 class="pl-1 pb-2 text-light" style="font-size:18px">
                                    {{ __('Stay flexible – reply when it suits you') }}
                                </h6>
                            </div>

                            <div class="d-flex">
                                <i class="fa-crown fas fs-6 p-1 text-primary"></i>
                                <h6 class="pl-1 pb-2 text-light" style="font-size:18px">
                                    {{ __('Personal contact builds trust') }}
                                </h6>
                            </div>

                            <div class="d-flex">
                                <i class="fa-crown fas fs-6 p-1 text-primary"></i>
                                <h6 class="pl-1 pb-2 text-light" style="font-size:18px">
                                    {{ __('Automated WhatsApp reminders') }}
                                </h6>
                            </div>

                            <div class="d-flex">
                                <i class="fa-crown fas fs-6 p-1 text-primary"></i>
                                <h6 class="pl-1 pb-2 text-light" style="font-size:18px">
                                    {{ __('Less downtime & fewer no-shows') }}
                                </h6>
                            </div>

                            <div class="d-flex">
                                <i class="fa-crown fas fs-6 p-1 text-primary"></i>
                                <h6 class="pl-1 pb-2 text-light" style="font-size:18px">
                                    {{ __('Your profile at the top in your city') }}
                                </h6>
                            </div>
                        </div>

                        <hr class="bg-light">
                        <div class="row" style="margin-top: auto">
                            <div class="col-md-4">
                                <h2 class="tenPlus">50.000+</h2>
                            </div>
                            <div class="col-md-8">
                                <div class="row pl-3" style="margin-top: 15px;">
                                    <div class="col-12 text-white">
                                        {{ __('Hairdressers & barbers are already using FineMe.') }}
                                    </div>
                                </div>
                                <div class="row pl-3">
                                    {{-- <div class="col-12 text-white">
                                        {{ __('our platform!') }}
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

    </section>
    {{-- Feature Section --}}
    <div class="container conFluid mt-5 mb-5 ">
        <div class="row">
            <div class="col-12 text-center">
                <img src="{{ asset('frontend/images/partnership/union.svg') }}" class="brushHighFirstSec">
                <span class="highlighted-text">{{ __('Our Simple') }}</span><br>
                <span class="highlighted-text">{{ __('Registration Process') }}</span>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon iconsOnHover">
                        <img src="{{ asset('frontend/images/partnership/profile.svg') }}" class="img1" alt="banner">
                    </div>
                    <div class="feature-title">
                        {{ __('Create Profile') }}
                    </div>
                    <div class="feature-description">
                        {{ __('Register in 2 minutes and enter the most important information about yourself and your service.') }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon iconsOnHover">
                        <img src="{{ asset('frontend/images/partnership/call.svg') }}" class="img1" alt="banner">
                    </div>
                    <div class="feature-title">
                        {{ __('Confirm Contact') }}
                    </div>
                    <div class="feature-description">
                        {{ __('We check your information and optimize your profile to help you make a perfect impression on customers!') }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon iconsOnHover">
                        <img src="{{ asset('frontend/images/partnership/plane.svg') }}" class="img1" alt="banner">
                    </div>
                    <div class="feature-title">
                        {{ __('Get Started') }}
                    </div>
                    <div class="feature-description">
                        {{ __('Activate your profile and accept your first bookings – we make sure the right customers find you.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Video Section --}}
    <div class="container-fluid bg-white conFluid">
        <div class="container conFluid">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="col-12 text-center">
                        <img src="{{ asset('frontend/images/partnership/union.svg') }}" class="brushHighVideo">
                        <span class="highlighted-text mt-5">
                            {{ __('So simple, anyone can do it') }}
                        </span>
                    </div>

                    <p style="font-size: 15px;">
                        {{ __('Let us work for you while you focus on what really matters.') }}
                    </p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-12 mt-5">
                    <div class="video_container">
                        <div class="video_overlay">
                            <a href="https://www.youtube.com/watch?v=FqJ6l8VIH5o" target="_blank"
                                class="play_button">
                                <img src="{{ asset('frontend/images/partnership/arrow-up-left.png') }}"
                                    class="play_buttonArrow" alt="">
                                <span class="text-white">{{ __('Play video') }}</span>
                            </a>
                        </div>
                       <iframe height="315" src="https://www.youtube.com/embed/FqJ6l8VIH5o"
    class="video_iframe" title="YouTube video player" frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
    allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Quote Section --}}
    <div class="container-fluid bg-white conFluid">
        <div class="container containerQuote conFluid">
            <!-- Title Section -->
            <div class="quote-section">
                <h1 class="quote-title">
                    {{ __('Either you move with the times') }} <br>
                    – {{ __('Or you go with the') }}<span class="highlighted-textGehst">{{ __('times') }}</span>
                </h1>
                <p class="author">~ Carl Josef Neckermann</p>
            </div>

            <!-- Scrollable Statistics Section -->
            <div class="scroll-container" id="statistics">
                <div class="stats-grid">
                    <div class="stat-item">
                        <h2>5 {{ __('appointments') }}</h2>
                        <p>{{ __('Are booked on average per client, thanks to smart AI recommendations.') }}</p>
                    </div>
                    <div class="stat-item">
                        <h2>60 %</h2>
                        <p>{{ __('Bookings occur outside regular business hours – ideal for flexibility.') }}</p>
                    </div>
                    <div class="stat-item">
                        <h2>+ 70 %</h2>
                        <p>{{ __('More clients through targeted, AI-powered booking suggestions.') }}</p>
                    </div>
                    <div class="stat-item">
                        <h2>+ 10.000</h2>
                        <p>{{ __('Beauty experts already active on FineMe.') }}</p>
                    </div>
                    <div class="stat-item">
                        <h2>7x</h2>
                        <p>{{ __('Fewer missed appointments thanks to reminder calls.') }}</p>
                    </div>
                    <div class="stat-item">
                        <h2>&gt; 10M €</h2>
                        <p>{{ __('Revenue from booked beauty appointments on FineMe.') }}</p>
                    </div>
                </div>
            </div>

            <script>
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function(e) {
                        e.preventDefault();
                        document.querySelector(this.getAttribute('href')).scrollIntoView({
                            behavior: 'smooth'
                        });
                    });
                });
            </script>
        </div>
    </div>

    {{-- Pricing Table --}}
    <div class="container-fluid bg-white conFluid">
        <div class="container containerQuote conFluid">
            <div class="row ">
                <div class="col-12 text-center">
                    <span class="highlighted-text mt-5">{{ __('Plans & Prices') }}</span>
                </div>
            </div><br>
            <div class="row">
                <div class="row">
                    <div class="col-12">
                        <div class="scrollable-container">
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
                </div><br>
                <nav class="custom-nav bg-white">
                    <div class="nav-container">
                        <div class="nav-left-section">
                            <p style="color: #96989c">{{ __('Price in') }}</p>
                            <select class="currency-dropdown">
                                <option value="eur">EUR</option>
                                <option value="usd">USD</option>
                                <option value="gbp">GBP</option>
                            </select>
                        </div>
                        <div class="nav-right-section">
                            <button class="nav-btn nav-btn-monthly active">{{ __('Pay monthly') }}</button>
                            <button class="nav-btn nav-btn-yearly"><b>{{ __('Pay yearly') }}</b> <span
                                    class="yearly-discount">{{ __('Save 33%') }}</span></button>
                        </div>
                    </div>
                </nav>

                <div class="pricing-table">
                    <div class="pricing-options">
                        @foreach ($plans->take(2) as $plan)
                            @php
                                if (isset($plan->data)) {
                                    $description = json_decode($plan->data);
                                } else {
                                    $description = [];
                                }
                            @endphp
                            @php
                                $isPaid =
                                    isset($user_active_plan) &&
                                    $user_active_plan != null &&
                                    $user_active_plan->plan_id == $plan->id &&
                                    $user_active_plan->status == 'captured';
                            @endphp
                            <div id="pricingSection" class="pricing-option basic box"
                                data-monthly-price="{{ $plan->price }}" data-yearly-price="{{ $plan->yearly_price }}"
                                data-monthly-link="{{ $plan->monthly_links }}"
                                data-yearly-link="{{ $plan->yearly_links }}"
                                data-yearly-discount="{{ $plan->yearly_discount ?? 0 }}"
                                data-monthly-discount="{{ $plan->monthly_discount ?? 0 }}"> <!-- Ensure this is added -->

                                <h2 class="plan-title">{{ $plan->name }}</h2>
                                <input type="hidden" class="plan_id" value="{{ $plan->id }}">
                                <p class="plan-description ">
                                     @if ($plan->name == 'Free')
                                        {{ __('Perfect for newcomers and bargain hunters - start risk-free and receive your first customer inquiries for free.') }}
                                    @elseif ($plan->name == 'Premium')
                                        {{ __('For professionals who want more - more reach, more inquiries, more revenue.') }}
                                    @elseif ($plan->name == 'Enterprise')
                                        {{ __('Optimal for expanding studios and beauty chains needing custom solutions and maximum flexibility.') }}
                                    @endif
                                </p>
                                <div class="text-center">
                                    @if ($plan->price != 0 && $plan->monthly_discount > 0)
                                        <div class="text-dark"
                                            style="padding: 5px 15px; border-radius: 30px; background-color: #f0f0f0">
                                            <span>@lang('Discount')</span>
                                            <span class="change_discount">{{ $plan->monthly_discount }}%</span>
                                        </div>
                                    @elseif ($plan->name == 'Free')
                                        <div class="text-dark"
                                            style="padding: 5px 15px; border-radius: 30px; background-color: white">
                                            <span class="change_discount">&nbsp;</span>
                                            <span class="change_discount">&nbsp;</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="price">
                                    <span class="currency">€</span>
                                    <span class="amount">{{ $plan->price }}</span>

                                    @php
                                        // Monthly Discount Calculation
                                        $afterdiscount_percentage_monthly = 0;
                                        $discount_val_monthly = 0;
                                        if (isset($plan->monthly_discount) && $plan->monthly_discount > 0) {
                                            $afterdiscount_percentage_monthly = 100 - intval($plan->monthly_discount);
                                            $discount_val_monthly =
                                                ($plan->price * 100) / $afterdiscount_percentage_monthly;
                                        }

                                        // Yearly Discount Calculation
                                        $afterdiscount_percentage_yearly = 0;
                                        $discount_val_yearly = 0;
                                        if (isset($plan->yearly_discount) && $plan->yearly_discount > 0) {
                                            $afterdiscount_percentage_yearly = 100 - intval($plan->yearly_discount);
                                            $discount_val_yearly =
                                                ($plan->yearly_price * 100) / $afterdiscount_percentage_yearly;
                                        }
                                    @endphp

                                    <div class="discounts">
                                        <span class="monthly-discount" style="display: none;">
                                            @if ($plan->price > 0 && $discount_val_monthly > 0)
                                                <del class="per"
                                                    style="font-size: 10px;">€{{ round($discount_val_monthly) }}</del>
                                            @endif
                                        </span>

                                        <span class="yearly-discount" style="display: none;">
                                            @if ($plan->yearly_price > 0 && $discount_val_yearly > 0)
                                                <del class="per"
                                                    style="font-size: 10px;">€{{ round($discount_val_yearly) }}</del>
                                            @endif
                                        </span>
                                    </div>

                                    <span id="durationText" class="per duration-text">/{{ $tr->translate($plan->duration) }}</span>
                                    <!-- This will change based on selected plan -->
                                </div>

                                <style>
                                    .price {
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                    }

                                    .discounts {
                                        margin-right: 10px;
                                        display: flex;
                                        align-items: center;
                                    }
                                </style>

                                <p class="detail"></p>
                                <button class="cta-button">{{__('Register now')}}</button> <!-- Updated button -->
                                <hr>
                                <ul class="features">
                                    @if (count($description) > 0)
                                        @foreach ($description as $desc)
                                            <li style="list-style-type: none; text-align: left; font-size: 12px">
                                                <div class="price-table-wrapper d-flex w-100">
                                                    <div style="flex: 0 0 24px;">
                                                        <img src="https://i.postimg.cc/ht7g996V/check.png">
                                                    </div>
                                                    <div style="flex: 1;">
                                                        {{ $tr->translate($desc) }}
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>

                <script>
                    const monthlyButton = document.querySelector('.nav-btn-monthly');
                    const yearlyButton = document.querySelector('.nav-btn-yearly');
                    const pricingSections = document.querySelectorAll('#pricingSection');

                    // Function to toggle buttons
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


                    // Function to switch prices, links, discounts, and duration text
                    function switchPricesAndLinks(paymentType) {
                        pricingSections.forEach(section => {
                            const monthlyPrice = section.getAttribute('data-monthly-price');
                            const yearlyPrice = section.getAttribute('data-yearly-price');
                            const monthlyLink = section.getAttribute('data-monthly-link');
                            const yearlyLink = section.getAttribute('data-yearly-link');
                            const yearlyDiscount = section.getAttribute('data-yearly-discount');
                            const monthlyDiscount = section.getAttribute('data-monthly-discount');
                            const durationElement = section.querySelector('#durationText');
                            const monthlyDiscountElement = section.querySelector('.monthly-discount');
                            const yearlyDiscountElement = section.querySelector('.yearly-discount');
                            const changeDiscountElement = section.querySelector('.change_discount'); // Get the discount span

                            console.log("Switching to: ", paymentType); // Check which payment type is selected
                            console.log("Monthly Price: ", monthlyPrice, "Yearly Price: ", yearlyPrice); // Check prices
                            console.log("Monthly Discount: ", monthlyDiscount, "Yearly Discount: ",
                                yearlyDiscount); // Check discounts

                            // Switch based on selected payment type (monthly or yearly)
                            if (paymentType === 'monthly') {
                                section.querySelector('.amount').innerText = monthlyPrice;

                                // Show monthly discount if available, hide yearly discount
                                if (monthlyDiscount > 0) {
                                    monthlyDiscountElement.style.display = 'block';
                                    changeDiscountElement.innerText = monthlyDiscount +
                                        '%'; // Update discount to monthly discount
                                } else {
                                    monthlyDiscountElement.style.display = 'none';
                                   if (changeDiscountElement) changeDiscountElement.innerText = '';
                                }

                                yearlyDiscountElement.style.display = 'none'; // Ensure yearly discount is hidden

                                // Update duration text for monthly
                                durationElement.innerText = '/monatlich';

                                // Set redirection to monthly link
                                section.querySelector('.cta-button').onclick = () => {
                                    console.log("Redirecting to monthly link:", monthlyLink);
                                    window.location.href = monthlyLink;
                                };
                            } else if (paymentType === 'yearly') {
                                section.querySelector('.amount').innerText = yearlyPrice;

                                // Show yearly discount if available, hide monthly discount
                                if (yearlyDiscount > 0) {
                                    yearlyDiscountElement.style.display = 'block';
                                    changeDiscountElement.innerText = yearlyDiscount +
                                        '%'; // Update discount to yearly discount
                                } else {
                                    yearlyDiscountElement.style.display = 'none';
                                    if (changeDiscountElement) changeDiscountElement.innerText = '';
                                }

                                monthlyDiscountElement.style.display = 'none'; // Ensure monthly discount is hidden

                                // Update duration text for yearly
                                durationElement.innerText = '/Jahr';

                                // Set redirection to yearly link
                                section.querySelector('.cta-button').onclick = () => {
                                    console.log("Redirecting to yearly link:", yearlyLink);
                                    window.location.href = yearlyLink;
                                };
                            }
                        });
                    }


                    // Event listeners
                    monthlyButton.addEventListener('click', () => toggleButtons('monthly'));
                    yearlyButton.addEventListener('click', () => toggleButtons('yearly'));

                    // Initialize with monthly pricing
                    switchPricesAndLinks('monthly');
                </script>
            </div>
        </div>
    </div>


    {{-- Hero Sction --}}
    {{-- <div class="container-fluid bg-white conFluid">
        <div class="container conFluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="hero-section">
                        <!-- Top-left image -->
                        <img src="{{ asset('frontend/images/partnership/shower.svg') }}" alt="Spray"
                            class="hero-image image-top-left">

                        <img src="{{ asset('frontend/images/partnership/sci.svg') }}" alt="Scissors"
                            class="hero-image image-middle">

                        <!-- Bottom-left image -->
                        <img src="{{ asset('frontend/images/partnership/brush.svg') }}" alt="Brush"
                            class="hero-image image-bottom-left">

                        <!-- Hero text and button -->
                        <div class="hero-text">14 Tage Testen <br> Ohne Risiko.</div>
                        <div class="hero-subtext text-white">Erlebe unsere Software ohne Verpflichtungen. <br> Du
                            kannst jederzeit kündigen.</div>
                        <button class="button">Starten Sie Ihr Beauty-Geschäft</button>


                        <!-- Bottom-right image -->
                        <img src="{{ asset('frontend/images/partnership/drayer.svg') }}" alt="Hairdryer"
                            class="hero-image image-bottom-right">

                        <!-- Optional bottom-right comb -->
                        <img src="{{ asset('frontend/images/partnership/comb.svg') }}" alt="Comb"
                            class="hero-image image-bottom-right-brush" style="bottom: 60px;">
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    {{-- Comparison Section  --}}
    <div class="container-fluid bg-white conFluid">
        <section class="comparison-section container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 style="font-size: 57px; font-weight: bold; margin-bottom: 20px;">
                    {{ __('Its time for a change!') }}
                </h2>
            </div>
        </div>
        <div class="row">
            <!-- Ohne FineMe Column -->
            <div class="col-md-6 without-fineme">
                <div class="row">
                    <div class="col-12 mb-4">
                        <img src="{{ asset('frontend/images/partnership/cross.svg') }}" alt="">
                    </div>
                </div>
                <h4><i class="icon bi bi-x-circle-fill"></i> <b style="color: #8e8e8e;">{{ __('Without FineMe') }}</b></h4>
                <ul class="list-group">
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-exclamation-triangle"></i>
                                <b style="font-size: 21px;">{{ __('No growth') }}</b>
                                <p class="descriptionOhne">{{ __('Gaining and retaining new customers is a struggle.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-4.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-tools"></i>
                                <b style="font-size: 18px;">{{ __('Time-consuming manual processes') }}</b>
                                <p class="descriptionOhne">{{ __('Planning and communication take up valuable resources.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-1.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-link"></i>
                                <b style="font-size: 21px;">{{ __('Outdated systems') }}</b>
                                <p class="descriptionOhne">{{ __('Old-fashioned tools limit your potential.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-2.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-slash-circle"></i>
                                <b style="font-size: 21px;">{{ __('Everything is manual') }}</b>
                                <p class="descriptionOhne">{{ __('No automation, no relief.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-3.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-x-octagon"></i>
                                <b style="font-size: 21px;">{{ __('Poor utilization') }}</b>
                                <p class="descriptionOhne">{{ __('Too few inquiries, too much downtime.') }}</p>
                            </div>
                        </div>
                    </li>
                     <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-3.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-x-octagon"></i>
                                <b style="font-size: 21px;">{{ __('Low visibility') }}</b>
                                <p class="descriptionOhne">{{ __('You’re not being found online.') }}</p>
                            </div>
                        </div>
                    </li>
                      <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-3.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-x-octagon"></i>
                                <b style="font-size: 21px;">{{ __('Not eco-friendly') }}</b>
                                <p class="descriptionOhne">{{ __('Paper, travel, wasted time – not sustainable.') }}</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Mit FineMe Column -->
            <div class="col-md-6 with-fineme">
                <div class="row">
                    <div class="col-12 mb-4">
                        <img src="{{ asset('frontend/images/partnership/tick.svg') }}" alt="">
                    </div>
                </div>
                <h4 class="text-primary"><i class="icon bi bi-check-circle-fill"></i>
                    <b style="font-size: 21px;">{{ __('With FineMe') }}</b>
                </h4>
                <ul class="list-group">
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame5.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-people"></i>
                                <b style="font-size: 21px;">{{ __('More reach – directly via WhatsApp') }}</b>
                                <p class="descriptionOhne">{{ __('Customers contact you instantly – personal and without detours.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-7.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-arrow-repeat"></i>
                                <b style="font-size: 21px;">{{ __('Automation saves time') }}</b>
                                <p class="descriptionOhne">{{ __('Reminders, inquiries, and processes run on their own.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-6.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-tools"></i>
                                <b style="font-size: 21px;">{{ __('Modern tools instead of chaos') }}</b>
                                <p class="descriptionOhne">{{ __('AI, WhatsApp, and real-time communication – all in one place.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-9.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-arrows-expand"></i>
                                <b style="font-size: 21px;">{{ __('Full flexibility') }}</b>
                                <p class="descriptionOhne">{{ __('Respond when it suits you – no fixed calendar required.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-8.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-recycle"></i>
                                <b style="font-size: 21px;">{{ __('Maximum utilization') }}</b>
                                <p class="descriptionOhne">{{ __('Reach exactly the customers who need you right now.') }}</p>
                            </div>
                        </div>
                    </li>
                      <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-8.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-recycle"></i>
                                <b style="font-size: 21px;">{{ __('Strong online presence') }}</b>
                                <p class="descriptionOhne">{{ __('Your profile is visible, targeted, and shown locally.') }}</p>
                            </div>
                        </div>
                    </li>
                      <li class="list-group-item">
                        <div class="row">
                            <div class="col-2">
                                <img src="{{ asset('frontend/images/partnership/Frame-8.svg') }}" alt="">
                            </div>
                            <div class="col-10">
                                <i class="bi bi-recycle"></i>
                                <b style="font-size: 21px;">{{ __('Sustainable & digital') }}</b>
                                <p class="descriptionOhne">{{ __('No paperwork, no detours – good for you and the environment.') }}</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Button Section -->
        <div class="text-center mt-4">
            <a href="{{ url('partner/register') }}" class="cta-button2">{{ __('Register now') }}</a>
        </div>
    </section>
    </div>
    {{-- World Section --}}
    <div class="container-fluid bg-white text-center">
        <section class="hero-sectionPartner container">
            <div class="row">
                <div class="col-12 forPostion">
                    <h1 class="forPostion">
                        {{ __('FineMe: Sustainability') }}<br>
                        {{ __('For Salons') }} <span class="highlighted-textWorld">{{ __('And Mobile') }}</span><br>
                        {{ __('Beauty Experts') }}
                    </h1>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-6 image-wrapper">
                    <img src="{{ asset('frontend/images/partnership/worldcircle.svg') }}" alt="Earth" class="earth-image">
                    <img src="{{ asset('frontend/images/partnership/comworld.svg') }}" alt="ComWorld" class="comworld-image">
                </div>

                <div class="col-md-6">
                    <p class="description mt-5" style="margin-top: 60px; margin-left: 6%;">
                        {{ __('FineMe supports you and your salons or mobile beauty providers to work more sustainably and efficiently. With our sustainability dashboard, you can track all CO₂ savings and reduce your environmental footprint. We rely on eco-friendly products and paperless processes to conserve resources while boosting your efficiency.') }}
                    </p>
                    <p class="description" style="margin-left: 6%;">
                        {{ __('Thanks to intelligent route optimization for mobile experts, unnecessary trips are avoided. FineMe makes it easy to run your business sustainably – whether mobile or stationary.') }}
                    </p>
                </div>
            </div>
        </section>
    </div>

    {{-- Demand Section --}}
    <div class="container-fluid bg-white text-center">
        <section class="demand-section container">
            <div class="row">
                <div class="col-md-12 forPostion">
                    <h1 class="forPostion">Mobiler Beauty <span
                            class="highlighted-textDienstleister">Dienstleister:</span><br>Nachfrage Clever
                        Treffen</h1>
                </div>
            </div>
            <h1></h1>

            <!-- Demand in Region Bar -->
            <div class="row">
                <div class="col-md-8  offset-md-2">
                    <img src="{{ asset('frontend/images/partnership/chart.svg') }}" alt="" width="100%">
                </div>
            </div>
            <br>


            <!-- Description -->
            <div class="row">
                <div class="col-md-8  offset-md-2">
                    <p class="description">
                        Mit FineMe profitierst du als mobiler Beauty-Dienstleister von einer optimierten Terminplanung, die
                        deine Buchungen um bis zu 30 % steigert und Leerzeiten um 20 % reduziert.
                        Deine Kunden genießen den flexiblen Service, während deine Produktivität um 25 % erhöht wird.
                        FineMe verknüpft Angebot und Nachfrage optimal und macht es dir einfach, dein mobiles
                        Beauty-Geschäft an den Bedürfnissen deiner Kunden auszurichten.
                    </p>
                </div>
            </div>
        </section>
    </div>
    {{-- Warum mit FineMe  --}}
    <div class="container-fluid bg-white conFluid">
        <div class="container conFluid">
            <div class="row ">
                <div class="col-12 text-center">
                    <img src="{{ asset('frontend/images/partnership/bargraph.svg') }}" alt=""
                        class="mt-5 warumImage">
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="quote-title">
                        Warum mit FineMe <br> zusammenarbeiten?
                    </h1>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-4" style="border-radius:10px 0px 0px 10px; box-shadow: 0px 0px 1px 0px">
                    <div class="feature-box warum-item">
                        <div class="feature-icon iconsOnHover">
                            <img src="{{ asset('frontend/images/partnership/risegraph.svg') }}" class="mb-4"
                                alt="banner">
                        </div>
                        <div class="feature-title">
                            Umsatzsteigerung
                        </div>
                        <div class="feature-description  ">
                            Mit unserer KI-basierten intelligenten Preisgestaltung helfen wir dir, deinen
                            Umsatz zu steigern, indem wir deine Buchungen maximieren und deine Auslastung
                            optimieren.
                        </div>
                        <div class="feature-footer">
                            <button class="warum-btn">Registrieren</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" style="box-shadow: 0px 0px 1px 0px">
                    <div class="feature-box warum-item">
                        <div class="feature-icon iconsOnHover">
                            <img src="{{ asset('frontend/images/partnership/hands.svg') }}" class="mb-4"
                                alt="banner">
                        </div>
                        <div class="feature-title">Risikofrei</div>
                        <div class="feature-description ">
                            Keine versteckten Gebühren oder Risiken. Konzentriere dich auf dein Geschäft – wir kümmern uns
                            um den Rest.
                        </div>
                        <div class="feature-footer">
                            <button class="warum-btn">Registrieren</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" style="box-shadow: 0px 0px 1px 0px; border-radius:0px 10px 10px 0px;">
                    <div class="feature-box warum-item">
                        <div class="feature-icon iconsOnHover">
                            <img src="{{ asset('frontend/images/partnership/msg.svg') }}" class="mb-4"
                                alt="banner">
                        </div>
                        <div class="feature-title">
                            @lang('Get started easily')
                        </div>
                        <div class="feature-description ">
                            @lang("No technical knowledge, no hassle – you'll be ready to book in just a few minutes.")
                        </div>
                        <div class="feature-footer">
                            <button class="warum-btn">@lang('Register')</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-white">
        <br><br><br>
    </div>
    {{-- Mobile App --}}
    {{-- <div class="container-fluid" style="background: rgba(250, 245, 236, 1);">
        <div class="container" style="padding:4%">
            <div class="row align-items-center">
                <!-- Image Section (Show first on mobile) -->
                <div class="col-md-6 order-1 order-md-2 text-center mb-5 position-relative">
                    <div class="phone-frame d-flex flex-column align-items-center position-relative">
                        <!-- Arrows for Desktop View -->
                        <img src="{{ asset('frontend/images/partnership/leftArrow.svg') }}" alt=""
                            class="arrow-left d-none d-md-block">
                        <img src="{{ asset('frontend/images/partnership/rightArrow.svg') }}" alt=""
                            class="arrow-right d-none d-md-block">

                        <!-- Phone Image -->
                        <img src="{{ asset('frontend/images/partnership/partnerMobile.svg') }}" alt="Phone Image"
                            class="img-fluid my-3">

                        <!-- Arrows for Mobile View (Positioned below the phone image) -->
                        <div class="arrows-mobile d-flex w-100 d-block d-md-none mt-3 justify-content-center">
                            <img src="{{ asset('frontend/images/partnership/leftArrow.svg') }}" alt=""
                                class="mr-2" width="10%">
                            <img src="{{ asset('frontend/images/partnership/rightArrow.svg') }}" alt=""
                                class="ml-2" width="10%">
                        </div>
                    </div>
                </div>

                <!-- Text Section (Show second on mobile) -->
                <div class="col-md-6 order-2 order-md-1">
                    <h2 class="highlighted-text mb-5">Alles In Deiner Hand – Jederzeit Und Überall</h2>
                    <p class="feature-description mb-5"> Verwalte deine Termine, Buchungen und Kundendaten ganz einfach von
                        unterwegs.
                        Mit der FineMe-App hast du die volle Kontrolle über dein Geschäft, egal, wo du gerade bist.
                        Erhalte Benachrichtigungen, plane Termine und bleibe immer mit deinen Kunden in Kontakt – alles mit
                        einem Fingertipp.</p>
                    <button class="cta-button2 btn-lg text-white w-50 mb-5">jetzt registrieren</button>
                </div>
            </div>
        </div>
    </div> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <div class="container-fluid" style="background: rgba(250, 245, 236, 1);">
        <div class="container" style="padding:4%">
            <div class="row align-items-center">
                <!-- Image Section (Show first on mobile) -->
                <div class="col-md-6 order-1 order-md-2 text-center mb-5 position-relative">
                    <div class="phone-frame d-flex flex-column align-items-center position-relative">
                        <!-- Arrows for Desktop View -->
                        <img src="{{ asset('frontend/images/partnership/leftArrow.svg') }}" alt=""
                            class="arrow-left d-none d-md-block">
                        <img src="{{ asset('frontend/images/partnership/rightArrow.svg') }}" alt=""
                            class="arrow-right d-none d-md-block">

                        <div id="carouselExampleFade" class="carousel slide carousel-fade">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="{{ asset('frontend/images/partnership/partnerMobile.svg') }}"
                                        class=" " alt="...">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('frontend/images/partnership/mobile2.jpg') }}" class=" "
                                        alt="...">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset('frontend/images/partnership/mobile3.jpg') }}" class=" "
                                        alt="...">
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>

                        <style>
                            .arrows-mobile button {
                                background: none;
                                /* Removes default button background */
                                border: none;
                                /* Removes default border */
                                padding: 0;
                                /* Removes padding */
                                cursor: pointer;
                                /* Changes cursor to pointer */
                            }
                        </style>

                        <!-- Arrows for Mobile View (Positioned below the phone image) -->
                        <!-- Arrows for Mobile View (Positioned below the phone image) -->
                        <div class="arrows-mobile d-flex w-100 d-block d-md-none mt-3 justify-content-center">
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="prev">
                                <img src="{{ asset('frontend/images/partnership/leftArrow.svg') }}" alt="Previous"
                                    width="10%">
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="next">
                                <img src="{{ asset('frontend/images/partnership/rightArrow.svg') }}" alt="Next"
                                    width="10%">
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Text Section (Show second on mobile) -->
                <div class="col-md-6 order-2 order-md-1">
                    <h2 class="highlighted-text mb-5">Alles In Deiner Hand – Jederzeit Und Überall</h2>
                    <p class="feature-description mb-5"> Verwalte deine Termine, Buchungen und Kundendaten ganz einfach von
                        unterwegs.
                        Mit der FineMe-App hast du die volle Kontrolle über dein Geschäft, egal, wo du gerade bist.
                        Erhalte Benachrichtigungen, plane Termine und bleibe immer mit deinen Kunden in Kontakt – alles mit
                        einem Fingertipp.</p>
                    <button class="cta-button2 btn-lg text-white w-50 mb-5">jetzt registrieren</button>
                </div>
            </div>
        </div>
    </div>


    {{-- Was Kunden über uns sagen  Section --}}
    <div class="container-fluid bg-white text-center py-5">
        <!-- Title Section (Static) -->
        <div class="container">
            <div class="icon-circle mb-2">
                <img src="{{ asset('frontend/header/uber.svg') }}" alt="banner" class="">
            </div>
            <div class="row justify-content-center mb-4">
                <div class="col-md-9">
                    <h2 class="section-title-uber">Was Kunden Über Uns Sagen</h2>
                </div>
            </div>
        </div>

        <!-- Testimonials Section (Scrolling) -->
        <div class="container testiContainer">
            <div class="row testiRow">
                <!-- Testimonial 1 -->
                <div class="col-md-4">
                    <div class="testimonial-box">
                        {{-- <div class="rating">⭐⭐⭐⭐⭐ 4.8</div> --}}
                        <br>
                        <p class="testimonial-text :first-letter">Durch FineMe kann ich als mobiler
                            Friseur flexibel arbeiten und meine Kunden bequem zu Hause betreuen. Die Funktionen der
                            Plattform, unterstützt durch künstliche Intelligenz, sind super – sie erleichtern mir die
                            Terminplanung und helfen, meinen Service noch effizienter zu gestalten.</p>
                        <div class="testimonial-footer">
                            <div class="row">
                                {{-- <div class="col-md-2 forMobileView">
                                    <img src="{{ asset('frontend/header/avatar.svg') }}" alt="Avatar"
                                        class="imgAvatar">
                                </div>
                                <div class="col-md-10 forMobileViewtext">
                                    <div class="row">
                                        <div class="col-12 testimonial-name">Lukas Schneider</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 testimonial-role">Barber</div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="col-md-4">
                    <img src="{{ asset('frontend/images/testimonial3.jpeg') }}" alt="Avatar" class="image-Box">
                </div>
                <!-- Testimonial 3 -->
                <div class="col-md-4">
                    <div class="testimonial-box ">
                        {{-- <div class="rating">⭐⭐⭐⭐⭐ 4.8</div> --}}
                        <br>
                        <p class="testimonial-text :first-letter">Dank FineMe kann ich als mobiler
                            Friseur meinen Kundenstamm erweitern und effizienter arbeiten. Die Plattform macht es mir
                            leicht, neue Kunden zu erreichen und meine Termine optimal zu organisieren</p>
                        <div class="testimonial-footer">
                            <div class="row">
                                {{-- <div class="col-md-2 forMobileView">
                                    <img src="{{ asset('frontend/images/testimonial.sveg') }}" alt="Avatar"
                                        class="imgAvatar">
                                </div>
                                <div class="col-md-10 forMobileViewtext">
                                    <div class="row">
                                        <div class="col-12 testimonial-name">Lukas Schneider</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 testimonial-role">Barber</div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 4 -->
                <div class="col-md-4">
                    <img src="{{ asset('frontend/images/testimonial2.jpeg') }}" alt="Avatar" class="image-Box">
                </div>

                <!-- Testimonial 5 -->
                <div class="col-md-4">
                    <div class="testimonial-box">
                        {{-- <div class="rating">⭐⭐⭐⭐⭐ 4.8</div> --}}
                        <br>
                        <p class="testimonial-text :first-letter">Ich liebe FineMe! Du kannst einen
                            Friseur buchen, der direkt zu dir nach Hause kommt. Es ist so einfach, und du musst dich nicht
                            mehr mit stressigen Salonterminen herumschlagen.</p>
                        <div class="testimonial-footer">
                            <div class="row">
                                {{-- <div class="col-md-2 forMobileView">
                                    <img src="{{ asset('frontend/images/testimonial.sveg') }}" alt="Avatar"
                                        class="imgAvatar">
                                </div>
                                <div class="col-md-10 forMobileViewtext">
                                    <div class="row">
                                        <div class="col-12 testimonial-name">Lukas Schneider</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 testimonial-role">Barber</div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 6 -->
                <div class="col-md-4">
                    <img src="{{ asset('frontend/testio.jpg') }}" alt="Avatar" class="image-Box">
                </div>

            </div>
        </div>
    </div>
    {{-- Fragen Section --}}
    <div class="container-fluid bg-white text-center py-5">
        <div class="container conFluid bg-primary FragenBg py-4">
            <div class="row">
                <div class="col-12">
                    <img src="{{ asset('frontend/images/partnership/faq.svg') }}" class="faq" alt="">
                </div>
            </div>
            <h2 class="text-dark fragen mb-4">FAQ - Häufig gestellte Fragen</h2>

            <!-- FAQ Accordion -->
            <div class="accordion bg-white" id="faqAccordion">
                <!-- Question 0 -->
                @foreach ($faqs as $key => $faq)
                    <!-- Question 1 -->
                    <div class="card cardsBox">
                        <div class="card-header bg-white" id="headingOne">
                            <h2 class="mb-0">
                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapse{{ $key }}" aria-expanded="true"
                                    aria-controls="collapseOne">
                                    <span class="fragenFont">
                                        @lang($faq->question)
                                    </span>
                                </button>
                            </h2>
                        </div>

                        <div id="collapse{{ $key }}" class="collapse" aria-labelledby="headingOne"
                            data-parent="#faqAccordion">
                            <div class="card-body cardBody text-start  ">
                                <span class="ml-5 fragenFont">
                                    @lang($faq->answer)
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- <!-- Question 2 -->
                <div class="card">
                    <div class="card-header bg-white" id="headingTwo">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                <span class="fragenFont">
                                    Kann ich eine Buchung stornieren und in welchem Zeitrahmen?

                                </span>
                            </button>
                        </h2>
                    </div>

                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#faqAccordion">
                        <div class="card-body cardBody text-start">
                            <span class="ml-5 fragenFont">
                                Stornierungen sind bis zu 24 Stunden vor dem Termin möglich.

                            </span>
                        </div>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="card">
                    <div class="card-header bg-white" id="headingThree">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <span class="fragenFont">
                                    Muss ich ein Kundenkonto anlegen, um Termine buchen zu können?

                                </span>
                            </button>
                        </h2>
                    </div>

                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#faqAccordion">
                        <div class="card-body cardBody text-start">
                            <span class="ml-5 fragenFont">
                                Ja, ein Kundenkonto ist erforderlich, um Termine buchen zu können.

                            </span>
                        </div>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="card">
                    <div class="card-header bg-white" id="headingFour">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                <span class="fragenFont">
                                    Welche Kosten fallen an, gibt es versteckte Gebühren?

                                </span>
                            </button>
                        </h2>
                    </div>

                    <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#faqAccordion">
                        <div class="card-body cardBody text-start">
                            <span class="ml-5 fragenFont">
                                Es gibt keine versteckten Gebühren. Alle Kosten werden transparent angezeigt.
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Question 5 -->
                <div class="card">
                    <div class="card-header bg-white" id="headingFive">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                <span class="fragenFont"> Welche Zahlungsarten gibt es?</span>

                            </button>
                        </h2>
                    </div>

                    <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#faqAccordion">
                        <div class="card-body cardBody text-start">
                            <span class="ml-5 fragenFont">Akzeptierte Zahlungsarten sind Kreditkarte, PayPal und
                                Lastschrift.</span>

                        </div>
                    </div>
                </div>
                <!-- Question 6 -->
                <div class="card">
                    <div class="card-header bg-white" id="headingSix">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                <span class="fragenFont"> Wie kann ich bisherige Buchungen einsehen?</span>

                            </button>
                        </h2>
                    </div>

                    <div id="collapseSix" class="collapse" aria-labelledby="headingSix" data-parent="#faqAccordion">
                        <div class="card-body cardBody text-start">
                            <span class="ml-5 fragenFont">Wie kann ich bisherige Buchungen einsehen?</span>

                        </div>
                    </div>
                </div>
                <!-- Question 7 -->
                <div class="card">
                    <div class="card-header bg-white" id="headingSeven">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                <span class="fragenFont">Wie kann ich euch erreichen?</span>

                            </button>
                        </h2>
                    </div>

                    <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven" data-parent="#faqAccordion">
                        <div class="card-body cardBody text-start">
                            <span class="ml-5 fragenFont"> Wie kann ich euch erreichen?</span>

                        </div>
                    </div>
                </div>
                <!-- Question 8 -->
                <div class="card">
                    <div class="card-header bg-white" id="heading8">
                        <h2 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                <span class="fragenFont"> Wie kann ich mich registrieren?</span>

                            </button>
                        </h2>
                    </div>

                    <div id="collapse8" class="collapse" aria-labelledby="heading8" data-parent="#faqAccordion">
                        <div class="card-body cardBody text-start">
                            <span class="ml-5 fragenFont">Wie kann ich mich registrieren?</span>

                        </div>
                    </div>
                </div> --}}
            </div>
            <!-- End of FAQ Accordion -->

        </div>
    </div>
    {{-- Question Section --}}
    <div class="container-fluid bg-white text">
        <div class="container conFluid bg-primary FragenBg mb-5">
            <img src="{{ asset('frontend/images/partnership/questionMark.svg') }}" class="questionImage"
                alt="" />
            <b>
                <h1 class="question-text">Du hast andere Fragen? <br><a href="{{ url(getUpdatedLocale(app()->getLocale()) . '/faq-contact') }}" class="text-dark">
                        Kontaktiere uns</a>, wir helfen.</h1>
            </b>
        </div>
    </div>


@endsection

@push('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const container = document.querySelector(".testiContainer");

            let scrollAmount = 0;
            const scrollStep = 3; // Scroll pixels at each interval
            const scrollSpeed = 30; // Speed of scrolling (lower is faster)

            function autoScroll() {
                // Scroll the container by a small amount
                container.scrollLeft += scrollStep;
                scrollAmount += scrollStep;

                // Reset to start of scroll when reaching the end
                if (scrollAmount >= container.scrollWidth - container.clientWidth) {
                    scrollAmount = 0;
                    container.scrollLeft = 0;
                }
            }

            // Set interval for the auto-scrolling effect
            setInterval(autoScroll, scrollSpeed);
        });
    </script>
    <script src="{{ url('lib/longbow.slidercaptcha.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('login-register-form').addEventListener('submit', function(event) {
                event.preventDefault(); // Prevent default form submission

                var form = this;
                var submitBtn = document.getElementById('submit-btn');
                var loader = document.getElementById('loader');

                // Show the loader
                loader.style.display = 'block';

                // Clear previous error messages
                var errorFields = ['name', 'email', 'password', 'agree'];
                errorFields.forEach(function(field) {
                    document.querySelector('.' + field + '-error').style.display = 'none';
                });
                submitBtn.disabled = true;

                // Perform client-side validation
                var isValid = true;
                var fields = {
                    name: document.getElementById('form_name'),
                    email: document.getElementById('form_email'),
                    password: document.getElementById('form_password'),
                    // password_confirmation: document.getElementById('form_password1'),
                    agree: document.getElementById('agree')
                    // agree_comply: document.getElementById('agree_comply')
                };

                if (!fields.name.value) {
                    document.querySelector('.name-error').textContent = 'Name ist erforderlich';
                    document.querySelector('.name-error').style.display = 'block';
                    isValid = false;
                }

                if (!fields.email.value) {
                    document.querySelector('.email-error').textContent = 'E-Mail ist erforderlich';
                    document.querySelector('.email-error').style.display = 'block';
                    isValid = false;
                } else if (!validateEmail(fields.email.value)) {
                    document.querySelector('.email-error').textContent = 'Ungültiges E-Mail-Format';
                    document.querySelector('.email-error').style.display = 'block';
                    isValid = false;
                }

                if (!fields.password.value) {
                    document.querySelector('.password-error').textContent = 'Passwort ist erforderlich';
                    document.querySelector('.password-error').style.display = 'block';
                    isValid = false;
                } else if (fields.password.value.length < 8) {
                    document.querySelector('.password-error').textContent =
                        'Das Passwort muss mindestens 8 Zeichen lang sein';
                    document.querySelector('.password-error').style.display = 'block';
                    isValid = false;
                }

                // if (fields.password.value !== fields.password_confirmation.value) {
                //     document.querySelector('.password_confirmation-error').textContent =
                //         'Passwörter stimmen nicht überein';
                //     document.querySelector('.password_confirmation-error').style.display = 'block';
                //     isValid = false;
                // }

                // if (!fields.agree.checked) {
                //     document.querySelector('.agree-error').textContent =
                //         'Sie müssen die Bedingungen akzeptieren';
                //     document.querySelector('.agree-error').style.display = 'block';
                //     isValid = false;
                // }

                // if (!fields.agree_comply.checked) {
                //     document.querySelector('.agree_comply-error').textContent = 'Sie müssen den Vorschriften zustimmen';
                //     document.querySelector('.agree_comply-error').style.display = 'block';
                //     isValid = false;
                // }

                if (!isValid) {
                    // Hide loader and re-enable the submit button
                    loader.style.display = 'none';
                    submitBtn.disabled = false;
                    return; // Stop form submission
                }

                // Submit the form via JavaScript
                var formData = new FormData(form);
                fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Hide the loader
                        loader.style.display = 'none';

                        if (data.success) {
                            // Redirect to the URL provided in the response
                            window.location.href = data.redirect_page_url;
                        } else {
                            // Handle server-side validation errors
                            if (data.errors) {
                                for (var field in data.errors) {
                                    if (data.errors.hasOwnProperty(field)) {
                                        var errorField = document.querySelector('.' + field + '-error');
                                        if (errorField) {
                                            errorField.textContent = data.errors[field];
                                            errorField.style.display = 'block';
                                        }
                                    }
                                }
                            }
                            // Re-enable the submit button
                            submitBtn.disabled = false;
                        }
                    })
                    .catch(error => {
                        // Hide the loader and re-enable the submit button
                        loader.style.display = 'none';
                        submitBtn.disabled = false;
                        console.error('Fehler:', error);
                    });
            });


            function validateEmail(email) {
                // Simple email validation regex
                var re =
                    /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@(([^<>()\[\]\\.,;:\s@"]+\.)+[^<>()\[\]\\.,;:\s@"]{2,})$/i;
                return re.test(String(email).toLowerCase());
            }
        });
    </script>
    <script>
        var captcha = sliderCaptcha({
            id: 'captcha',

            onSuccess: function() {
                $('input[name="verified"]').val('verified');
            }
        });
    </script>
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <script>
        $(document).ready(function() {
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
                var planPrices = <?php echo json_encode($planPrices); ?>;
                var planDiscounts = <?php echo json_encode($planDiscounts); ?>;
                if (selectedDuration === 'Monthly') {
                    var discount = parseInt(planDiscounts[planId]['monthly']);
                    var price = parseInt(planPrices[planId]['monthly']);
                    var after_discount_percentage = 100 - discount;

                    //console.log('Discount : ', discount + " Price : "+ price + " After Discount : " + after_discount_percentage);

                    var total_amount = (price * 100) / after_discount_percentage;
                    //console.log('Total Amount Monthly : ', Math.ceil(total_amount));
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

                    //console.log('Total Amount Monthly : ', Math.round(total_amount));
                    //console.log('Print Discount Plan Name: ', planDiscounts);
                    discountElement.text(planDiscounts[planId]['yearly'] + '%');
                    amountElement.text('€' + planPrices[planId]['yearly']);
                    totalPriceElement.text('€' + Math.round(total_amount));
                    detailElement.text('jährlich');
                }
            });
        });
    </script>
@endpush
