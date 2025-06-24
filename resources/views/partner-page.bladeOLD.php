@extends('layout.app')
@section('title', __('Partner'))

@section('content')

    <link href="{{ url('lib/slidercaptcha.css') }}" rel="stylesheet" />
    <style>
        .slidercaptcha {
            margin: 0 auto;
            width: 314px;
            height: 286px;
            border-radius: 4px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.125);
            margin-top: 40px;
        }

        .slidercaptcha .card-body {
            padding: 1rem;
        }

        .slidercaptcha canvas:first-child {
            border-radius: 4px;
            border: 1px solid #e6e8eb;
        }

        .slidercaptcha.card .card-header {
            background-image: none;
            background-color: rgba(0, 0, 0, 0.03);
        }

        .refreshIcon {
            top: -54px;
        }

        .video_iframe iframe {
            width: 100%;
        }

        .package-plan .view {
            display: block;
            width: 100%;
            padding: 30px 0 20px;
        }

        .discount {
            padding: 15px;
            text-align: end;
            margin-bottom: 10px;
        }

        .discount_banner {
            background-color: #ca9e3f;
            padding: 5px 10px;
            border-radius: 10px;
            width: fit-content;
            margin-left: auto;
        }

        .discount span {
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            margin-right: 5px;
        }
    </style>
    {{-- <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" /> --}}
    <section class="p-0 py-sm-10">
        <div class="container">
            <!--<div class="row">-->
            <!--    <div class="col-lg-4">-->
            <!--        <a href="https://play.google.com/store/apps/details?id=com.clevpro.fineme&gl=DE" target="_blank">-->
            <!--            <img class=" mb-2" height="40" src="{{ asset('/frontend/images/mobile_app/android.png') }} " alt="">-->
            <!--        </a>-->
            <!--        <a href="https://apps.apple.com/de/app/fineme/id1665118110" target="_blank">-->
            <!--            <img class="mb-2" height="40"  src="{{ asset('/frontend/images/mobile_app/ios.png') }}" alt="">-->
            <!--        </a>-->
            <!--                            </div>-->
            <!--    </div>-->
            <!--</div>-->
            <div class="row ">
                <div class="col-12 col-lg-7 col-xl-6  p-0 p-sm-5" data-aos="" data-aos-duration="1000"
                    data-aos-delay="50">
                    <div class="p-5"
                        style="box-shadow: 0px 0px 30px 0px #ca9e3f1c; background: #ffff; border-radius: 10px;">
                        <!-- Heading -->
                        <h3 class="text-center heading2">
                            @lang('Be a part of the FineMe')
                        </h3>
                        <p class="text-center">@lang('For free and without any obligation')</p>
                        <!-- Text -->

                        <style>
                            #loader {
                                display: none;
                                position: fixed;
                                top: 50%;
                                left: 50%;
                                transform: translate(-50%, -50%);
                                z-index: 1000;
                                /* Ensure the loader is above other content */
                            }
                        </style>

                        <div id="loader">
                            <img src="{{ asset('frontend/sci.gif') }}" alt="Loading..."
                                style="width: 100px; height: 100px;">
                        </div>

                        <form id="login-register-form" method="post" action="{{ url('register-submit') }}">
                            @csrf
                            <div class="messages"></div>

                            <div class="form-group">
                                <label>@lang('Name')</label>
                                <input type="hidden" name="role_name" value="partner">
                                <input id="form_name" type="text" name="name" class="form-control"
                                    placeholder="@lang('Name')" required="required">
                                <div class="help-block with-errors name-error" style="display: none; color: red;"></div>
                            </div>

                            <div class="form-group">
                                <label>@lang('Email')</label>
                                <input id="form_email" type="email" name="email" class="form-control"
                                    placeholder="@lang('Email')" required="required">
                                <div class="help-block with-errors email-error" style="display: none; color: red;"></div>
                            </div>

                            <div class="form-group">
                                <label>@lang('Create New Password')</label>
                                <input id="form_password" type="password" name="password" class="form-control"
                                    placeholder="@lang('Create New Password')" required="required">
                                <div class="help-block with-errors password-error" style="display: none; color: red;"></div>
                            </div>

                            <div class="form-group">
                                <label>@lang('Confirm Password')</label>
                                <input id="form_password1" type="password" name="password_confirmation" class="form-control"
                                    placeholder="@lang('Confirm Password')" required="required">
                                <div class="help-block with-errors password_confirmation-error"
                                    style="display: none; color: red;"></div>
                            </div>

                            <div class="form-group">
                                <div class="remember-checkbox clearfix mb-5">
                                    <div class="custom-control custom-checkbox">
                                        <label class="custom-control-label" for="agree">

                                            <input type="checkbox" class="custom-control-input" id="agree"
                                                name="agree" value="1">
                                            <span class="checkmark" for="agree"></span> @lang('Ich habe die ')<a
                                                href="{{ url('terms') }}" target="_blank">
                                                @lang('Terms of Use')</a> @lang('and')<a href="{{ url('partner-agb') }}"
                                                target="_blank">
                                                @lang('General Terms and Conditions (GTC)')</a> @lang(' read and accept')</label>
                                    </div>
                                    <div class="help-block with-errors agree-error"></div>
                                </div>
                            </div>

                            {{-- <div class="form-group">
                            <div class="remember-checkbox clearfix mb-5">
                                <div class="custom-control custom-checkbox">
                                    <label class="custom-control-label" for="agree_comply">
                                        <input type="checkbox" class="custom-control-input" id="agree_comply" name="agree_comply" value="1">
                                        <span class="checkmark" for="agree_comply"></span>&nbsp;@lang('I hereby confirm that I as service providers comply with the legal regulations applicable to my industry know and will comply with. I am aware that violations of this provisions lead to the termination of my membership on the platform.')
                                    </label>
                                </div>
                                <div class="help-block with-errors agree_comply-error"></div>
                            </div>
                        </div> --}}

                            {{-- <div class="form-row my-2">
                            <div class="col-12">
                                <div class="slidercaptcha card">
                                    <div class="card-header">
                                        <span>@lang('Verifiziere dich!') !</span>
                                    </div>
                                    <div class="card-body">
                                        <div id="captcha"></div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                            <button type="submit" class="btn btn-primary btn-block w-100"
                                id="submit-btn">@lang('Register Now')</button>
                            <div id="email-error" class="error-message" style="display: none;">The email has already been
                                taken.</div>
                        </form>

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
                                    var errorFields = ['name', 'email', 'password', 'password_confirmation', 'agree'];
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
                                        password_confirmation: document.getElementById('form_password1'),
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

                                    if (fields.password.value !== fields.password_confirmation.value) {
                                        document.querySelector('.password_confirmation-error').textContent =
                                            'Passwörter stimmen nicht überein';
                                        document.querySelector('.password_confirmation-error').style.display = 'block';
                                        isValid = false;
                                    }

                                    if (!fields.agree.checked) {
                                        document.querySelector('.agree-error').textContent =
                                            'Sie müssen die Bedingungen akzeptieren';
                                        document.querySelector('.agree-error').style.display = 'block';
                                        isValid = false;
                                    }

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




                        {{-- <h6 class="mt-3 text-center">@lang("OR")</h6> --}}
                        <div class="align-items-center d-block d-sm-flex justify-content-center text-center">

                            <!--<a href="{{ url('auth/google?role_name=partner') }}" style="background: #eb5042;-->
                       <a class="btn btn-success" href="{{ url('auth/google?role_name=partner') }}" style="
                            padding: 10px;
                            color: white;
                            text-decoration: none;
                            align-items: center;
                            text-align: center;
                            display: flex;
                            margin-right: 5px;
                            width: 100%;justify-content: center;margin-top:10px">
                                <img src="https://cdn-icons-png.flaticon.com/512/2991/2991148.png" style="margin-right: 5px;height:15px">
                                <span>@lang('Sign up with Google')</span>
                            </a>
                       {{--       <a href="{{ url('auth/facebook?role_name=partner') }}" style="background: #3b5998;
                        padding: 10px;
                        color: white;
                        text-decoration: none;
                        align-items: center;
                        text-align: center;
                        display: flex; width: 100%;justify-content: center;margin-top:10px">
                            <img src="https://cdn1.iconfinder.com/data/icons/logotypes/32/circle-facebook_-512.png" style="margin-right: 5px;height:15px">
                            <span>@lang("Sign up with Facebook")</span>
                        </a> --}}

                        </div>
                        <div class="d-block  mt-4 text-center">
                            <span class="text-muted mr-1">@lang('Already have an account')?</span>
                            <a href="{{ url('login') }}">@lang('Log In')</a>
                        </div>
                    </div>
                </div>
                    <div class=" col-12 col-lg-5 col-xl-6  p-0 p-sm-5">

                        <div class="bg-light p-5" style="border-radius: 10px;">
                            <h3 class="text-center pb-4 fs-4">
                               <span class="heading2"> @lang('Are you a mobile service provider')?</span>
                                <br>@lang('Then register now!')
                            </h3>

                            <div class="col-12" style="padding: 0px !important;">
                                <h5>@lang('Your benefits'): </h5>

                                <div class="d-flex px-3">
                                    <i class="fas fa-exclamation fs-6 p-2 text-primary"></i>
                                    <h6 class="p-1">@lang('No registration fees') </h6>
                                </div>
                                <div class="d-flex px-3">
                                    <i class="fa-percent fas fs-6 p-2 text-primary"></i>
                                    <h6 class="p-1">@lang('more customers through the online booking system')</h6>
                                </div>
                                <div class="d-flex px-3">
                                    <i class="fas fa-handshake fs-6 p-2 text-primary"></i>

                                    <h6 class="p-1">@lang('Free marketing & more reach on social media')</h6>
                                </div>
                                <div class="d-flex px-3">
                                    <i class="fas fa-globe-europe fs-6 p-2 text-primary"></i>
                                    <h6 class="p-1">@lang('Mini-Webseite') </h6>
                                </div>

                                <div class="d-flex px-3">
                                    <i class="fas fa-headphones fs-6 p-2 text-primary"></i>
                                    <h6 class="p-1">@lang('24h customer support')</h6>
                                </div>

                                <div class="d-flex px-3">
                                    <i class="fas fa-globe-europe fs-6 p-2 text-primary"></i>
                                    <h6 class="p-1">@lang('Cancellations and travel time will be reimbursed') </h6>
                                </div>

                                <div class="d-flex px-3">
                                    <i class="fas fa-globe-europe fs-6 p-2 text-primary"></i>
                                    <h6 class="p-1">@lang('More quality-conscious customers')</h6>
                                </div>


                            </div>
                            {{--
                        <ul style="color: #8e9aa5;margin: 0;padding: 15px;">
                            <h5>Ihre Vorteile: </h5>
                            <li>20 % mehr Kunden über das Onlinebuchungssystem</li>
                            <li>keine Anmeldegebühren/ keine monatlichen Kosten </li>
                            <li><u>Ausschließlich</u> 9% Provision pro abgeschlossene Buchung eines Kunden über FineMe</li>
                            <li>mehr Popularität für Ihr Geschäft</li>
                            <li>kostenloses Marketing / mehr Reichweite in den sozialen Medien</li>
                        </ul> --}}

                            <div class="d-md-block d-none mt-4">
                                <span class="text-muted mr-1">@lang('Already have an account')?</span>
                                <a href="{{ url('login') }}">@lang('Log In')</a>
                            </div>
                        </div>


                    </div>

                </div>
                <!-- / .row -->
                        </div>
                        <!-- / .container -->

    </section>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="video_iframe">
                    <iframe height="315" src="https://www.youtube.com/embed/LN50gIQlpu8?si=IpXl0DvWGz0Q-l7u"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid text-center py-10 bg-light" style="position:relative">
        <div class="row justify-content-center text-center">
            <div class="col-12 col-md-12 col-lg-8 mb-8 mb-lg-0">
                <h4>@lang('Reach more customers and')</h4>
                <h2 class="heading">@lang('Increase your sales')</h2>
                <p class="lead mb-0">@lang('Wenn Sie sich mit uns zusammentun, erreichen Sie mehr Kunden als je zuvor und steigern Ihren Umsatz erheblich. Melden Sie sich noch heute an.')</p>
            </div>
        </div>
    </div>

    <style type="text/css">
        .description ul li:before {
            content: none;
        }
    </style>


    <!-- package plan section -->

    <section class="package-plan">
        <div class="container">

            <h3 class="text-center heading2">
                @lang('Preise')
            </h3>

            <div class="row">
                <!-- plan 1 -->
                @foreach ($plans as $key => $plan)
                    @php
                        if (isset($plan->data)) {
                            $description = json_decode($plan->data);
                        } else {
                            $description = [];
                        }
                    @endphp
                    <div class="col-lg-4 col-md-6 mt-5">
                        <div class="basic box">
                            <div class="price-table-header" style="flex: 0 0 200px">
                                <div>
                                    <h2 class="title">{{ $plan->name }}</h2>
                                    <input type="hidden" class="plan_id" value="{{ $plan->id }}">
                                </div>
                                <div class="view pt-5 pb-0 position-relative">
                                    <div class="discount" style="position: absolute; top: 0px; right: 0px;">
                                        @if ($plan->price != 0)
                                            <div class="discount_banner" style="padding: 5px 20px; border-radius: 30px">
                                                <span>@lang('Discount')</span>
                                                <span class="change_discount">{{ $plan->monthly_discount }}%</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="icon">
                                        <img src="{{ asset($plan->image) }}" alt="hot-air-balloon">
                                    </div>
                                    <div class="cost">
                                        <p class="amount">€{{ $plan->price }}</p>
                                        @php
                                            $afterdiscount_percentage = 100 - intval($plan->monthly_discount);

                                            $discount_val = ($plan->price * 100) / $afterdiscount_percentage;
                                        @endphp
                                        @if ($plan->price > 0 && $discount_val > 0)
                                            <del class="totalPrice"
                                                style="width:unset;">€{{ round($discount_val) }}</del>
                                        @endif
                                        <p class="detail">{{ __($plan->duration) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="description price-table-body px-4"
                                style="overflow-y: unset; height: 100%; flex: 1;">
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
                            <div class="price-table-footer" style="flex: 0 0 106px">
                                @if ($plan->price != 0)
                                    <div class="px-2 mb-4 mt-auto">
                                        <div class="select-wrapper select-wrapper-p">

                                            <select class="form-select py-1 plan_duration"
                                                name="plan_duration[{{ $plan->name }}]"
                                                id="select_{{ $plan->id }}">
                                                <option value="" selected>@lang('Select Duration')</option>
                                                <option value="Monthly">@lang('Monthly')</option>
                                                <option value="Yearly">@lang('Yearly')</option>
                                            </select>
                                        </div>
                                    </div>
                                @endif

                                @if ($plan->price > 0)
                                    <div class="px-2 mb-5 mt-auto">
                                        <p style="text-align:center; font-size:10px !important;">@lang('All prices stated already include the statutory VAT')</p>
                                    </div>
                                @endif
                            </div>

                        </div>

                    </div>
                @endforeach
                <!-- plan 2 -->

            </div>
        </div>
    </section>

    <!-- end package plan section -->


    <section class="">
        <div class="container">
            <div class="justify-content-center row">
                <div class="col-12 text-center">
                    <h2 class="kk-section-title">@lang('Would you like to increase your sales? Sign up today and become part of FineMe')</h2>
                </div>
                <div class="col-xl-4 col-lg-4 mb-8 mb-lg-0">
                    <div class="px-4 py-7 rounded hover-translate text-center bg-white shadow" style="min-height: 280px;">
                        <div class="btn-primary f-icon-shape-sm fs-5 mb-3 me-3 rounded-circle shadow-primary text-white"> 1
                        </div>
                        <h5>@lang('Register as a partner and enter your data')</h5>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 mb-8 mb-lg-0">
                    <div class="px-4 py-7 rounded hover-translate text-center bg-white shadow" style="min-height: 280px;">
                        <div class="btn-primary f-icon-shape-sm fs-5 mb-3 me-3 rounded-circle shadow-primary text-white">2
                        </div>
                        <h5>@lang('Leave your phone number so a member of staff can help you complete your profile')</h5>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 mb-8 mb-lg-0">
                    <div class="px-4 py-7 rounded hover-translate text-center bg-white shadow" style="min-height: 280px;">
                        <div class="btn-primary f-icon-shape-sm fs-5 mb-3 me-3 rounded-circle shadow-primary text-white">3
                        </div>
                        <h5>@lang('Publish your profile and accept the first appointments')</h5>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--feature start-->
    <section class="text-center p-0 mt-5 bg-light">
        <div class="container">
            <div>
                <h1 class="kk-section-title mt- p-0 pt-5">@lang('Why work with FineMe')?
            </div>
            <div class="row align-items-center feature_carousel p-4">
                <div class="col-xl-4 col-lg-4 mb-8 mb-lg-0">
                    <div class="px-4 py-5 m-1 rounded hover-translate kk-shadow">
                        <div>
                            <img class="m-auto" style="width: 60px !important;"
                                src="{{ asset('frontend/images/increase-sales.png') }}" alt="">
                        </div>
                        <h5 class="mt-4 mb-3 text-capitalize">@lang('Increase your sales')</h5>
                        <p class="mb-0">@lang('Reaching more customers means more bookings and more sales. Our marketing experts run new ads every day that drive booking numbers even higher.')</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 mb-8 mb-lg-0">
                    <div class="px-4 py-5 m-1 rounded hover-translate kk-shadow">
                        <div>
                            <img class="m-auto" style="width: 60px !important;"
                                src="{{ asset('frontend/images/no-risk.png') }}" alt="">
                        </div>
                        <h5 class="mt-4 mb-3 text-capitalize">@lang('Risikofrei')</h5>
                        <p class="mb-0">@lang("No contract. No registration fees. No risk. When you work with us, you're always in control.")</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 mb-8 mb-lg-0">
                    <div class="px-4 py-5 m-1 rounded hover-translate kk-shadow">
                        <div>
                            <img class="m-auto" style="width: 60px !important;"
                                src="{{ asset('frontend/images/clock.png') }}" alt="">
                        </div>
                        <h5 class="mt-4 mb-3 text-capitalize">@lang('We work for you')</h5>
                        <p class="mb-0">@lang('Increase your business revenue with minimal effort. Concentrate on what you are best at - beauty, cosmetics and personal care. We take care of the payment, customer service, appointments and everything else. If you need us, FineMe is there for you and supports you with successful support.')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--feature end-->

    {{-- details section start --}}
    <section class="bg-light d-none">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6 p-sm-4">
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fa-euro-sign fas fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('Partner Webshop: save on items for the basic needs of your salon')</h6>
                    </div>
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fas fa-chart-line fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('Über das Analytics Dashboard können Sie die Leistung Ihres Salons verfolgen und optimieren')</h6>
                    </div>
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fas fa-globe-europe fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('Mini website')</h6>
                    </div>
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fas fa-globe-europe fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('20% more customers through the online booking system')</h6>
                    </div>
                    {{-- item --}}
                </div>
                <div class="col-12 col-md-6 p-sm-4">
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fas fa-headphones fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('Own customer service and account management, 7 days a week')
                        </h6>
                    </div>
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fas fa-chart-line fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('no registration fees')</h6>
                    </div>
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fas fa-angle-double-right fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('no monthly costs')</h6>
                    </div>
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fas fa-angle-double-right fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('more popularity for your business')</h6>
                    </div>
                    {{-- item --}}
                    <div class="d-flex px-3">
                        <i class="fas fa-angle-double-right fs-6 p-2 text-primary"></i>
                        <h6 class="p-1">@lang('free marketing, more reach on social media')
                        </h6>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- details section end --}}



    <!--testimonial section-->


    <section class="">
        <div class="container">
            <div class="justify-content-center row">
                <div class="col-12 mb-8 mb-lg-0">
                    <h2 class="font-w-6 mb-8 mt-3 text-center"></h2>
                </div>

                <div class="col-md-6 mb-8 mb-lg-0">
                    <div class="px-4 py-7 rounded hover-translate text-center bg-white shadow">
                        <div class="">
                            <img alt="Image"
                                src="{{ asset('frontend/images/testimonial1.jpeg?v=' . getOption('version')) }}"
                                class="shadow-primary rounded-circle d-inline"
                                style="height: 200px;width: 200px; margin-bottom: 20px;">
                        </div>

                        <p>Ich spare mir sehr viel Zeit am Tag, weil alles automatisiert läuft. Durch FineMe haben wir
                            unseren Kundenstamm und Bekanntheitsgrad enorm vergrößern können.
                            Die übersichtliche und einfache Nutzung des Partner Portals gefallen uns besonders gut. Ich kann
                            ganz einfach sehen,
                            wie viel ich eingenommen habe. Es ist auch wie ein Buchhaltungssystem. Hätte ich nicht gedacht.
                        </p>
                        <div>
                            <h5 class="text-primary d-inline"> Steffen K. (Tierfriseur)</h5>
                            <small class="text-muted font-italic">- FineMe Partner</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-8 mb-lg-0">
                    <div class="px-4 py-7 rounded hover-translate text-center bg-white shadow">
                        <div class="">
                            <img alt="Image"
                                src="{{ asset('frontend/images/testimonial2.jpeg?v=' . getOption('version')) }}"
                                class="shadow-primary rounded-circle d-inline"
                                style="height: 200px;width: 200px; margin-bottom: 20px;">
                        </div>

                        <p>FineMe hat sich für meinen mobilen Barber-Service als echter Gamechanger erwiesen.
                            Ihre Unterstützung hat mir geholfen, meine Präsenz erheblich zu steigern und eine treue
                            Kundenbasis aufzubauen. </p>
                        <div>
                            <h5 class="text-primary d-inline">Robben H. (mobiler Barbier)</h5>
                            <small class="text-muted font-italic">- FineMe Partner</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-8 mb-lg-0">
                    <div class="px-4 py-7 rounded hover-translate text-center bg-white shadow">
                        <div class="">
                            <img alt="Image"
                                src="{{ asset('frontend/images/testimonial3.jpeg?v=' . getOption('version')) }}"
                                class="shadow-primary rounded-circle d-inline"
                                style="height: 200px;width: 200px; margin-bottom: 20px;">
                        </div>

                        <p>FineMe hat sich als äußerst vorteilhafte Partnerschaft für meine mobile Fußpflegepraxis erwiesen.
                            Durch ihre Zusammenarbeit konnte ich meine Präsenz deutlich stärken und meine Dienstleistungen
                            bei potenziellen Kunden bekannt machen. Was mir besonders an der Kooperation mit FineMe gefällt,
                            ist das Gefühl von Gemeinschaft und die wertvolle Unterstützung, die ich erfahre. Zusätzlich ist
                            die
                            Benutzeroberfläche ihres Partnerportals äußerst benutzerfreundlich gestaltet und erleichtert mir
                            die Verwaltung
                            meiner Geschäftsabläufe. Ich bin aufrichtig dankbar dafür,
                            dass FineMe die Bedürfnisse von mobilen Fußpflegern erkennt und uns bei unserem beruflichen
                            Erfolg unterstützt.</p>
                        <div>
                            <h5 class="text-primary d-inline">Elsa T. (mobile Fußpflege) </h5>
                            <small class="text-muted font-italic">- FineMe Partner</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-8 mb-lg-0">
                    <div class="px-4 py-7 rounded hover-translate text-center bg-white shadow">
                        <div class="">
                            <img alt="Image"
                                src="{{ asset('frontend/images/testimonial4.jpeg?v=' . getOption('version')) }}"
                                class="shadow-primary rounded-circle d-inline"
                                style="height: 200px;width: 200px; margin-bottom: 20px;">
                        </div>
                        <p>
                            FineMe hat meinen Salon in vielerlei Hinsicht bereichert. Dank ihrer Hilfe konnte ich meine
                            Kundenreichweite deutlich erweitern und eine starke Kundenbasis aufbauen.
                            Das Besondere an der Partnerschaft mit FineMe ist das Gefühl der Gemeinschaft und Unterstützung,
                            das sie schaffen.
                        </p>
                        <div>
                            <h5 class="text-primary d-inline">Vanessa C.(Friseurin)</h5>
                            <small class="text-muted font-italic">- FineMe Partner</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--testimonial section-->


    <section class="bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="faq_title mb-5 text-center">
                        <h1 class="heading">@lang('FAQ - Frequently Asked Questions')</h1>
                        <p>@lang('Please check our FAQs first before contacting us')</p>
                    </div>
                    <div class="faq_content ">
                        <div id="accordion" class="accordion">
                            @foreach ($faqs as $key => $faq)
                                <div class="card border-0  mb-3">
                                    <div class="card-header border mb-0 bg-primary">
                                        <a href="#collapse{{ $key }}"
                                            class="text-light text-decoration-none text-decoration-none"
                                            data-toggle="collapse" data-parent="#accordion" aria-expanded="true">
                                            <h6>@lang($faq->question)</h6>
                                        </a>
                                    </div>
                                    <div id="collapse{{ $key }}" class="collapse" data-parent="#accordion">
                                        <div class="card-body text-muted">@lang($faq->answer)</div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- faq contact link section start --}}
    {{-- <section class="bg-light">
        <div class="container">
            <div class="text-center">
                <h3>@lang('FAQ & Contact')</h3>
                <p>@lang("Do you have a question or need help? Read our FAQ's or simply contact us").</p>
                <a href="{{ url('/faq-contact') }}" class="btn btn-primary">@lang('FAQ & Contact')</a>
            </div>
        </div>
    </section> --}}
    {{-- faq contact section end --}}
    {{-- <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script> --}}
@endsection

@push('script')
    <script src="{{ url('lib/longbow.slidercaptcha.js') }}"></script>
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
