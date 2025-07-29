@extends('layout.app')
@section('title', __('Login'))
@section('content')

<?php $locale = App::getLocale();  ?>
<link href="{{url('lib/slidercaptcha.css')}}" rel="stylesheet" />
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
</style>
    <!--login start-->

    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-xl-5 col-11 p-lg-4 p-xl-6 p-5  login_form ">
                    <div class="">
                        <h2 class="text-center mb-3">@lang('Sign In')</h2>
                        <form id="login-register-form" method="post" action="{{ url('login-submit') }}">
                            @csrf
                            <input type="hidden" name="fcm_token">
                            {{-- include alert --}}
                            @include('includes.alerts')
                            <div class="messages"></div>
                            <div class="form-group">
                                <label>@lang('User Email')</label>
                                <input id="form_name" type="email" name="email" class="form-control"
                                    placeholder="{{ __('Email') }}" required="required" data-error="@lang('Email is required.')">
                                <div class="help-block with-errors email-error"></div>
                            </div>
                            <div class="form-group">
                                <label>Gib dein Passwort ein</label>
                                <input id="form_password" type="password" name="password" class="form-control"
                                    placeholder="Gib dein Passwort ein" required="required" data-error="@lang('Enter your Password')">
                                <div class="help-block with-errors password-error"></div>
                            </div>
                            <input type="hidden" name="verified" value="">
                            <div class="form-group mt-4 mb-5">
                                <div class="remember-checkbox d-flex align-items-center justify-content-between">
                                    <div class="checkbox">
                                        <input type="checkbox" id="check2" name="remember" value="1">
                                        <label for="check2">@lang('Remember me')</label>
                                    </div>
                                    <a href="{{ url(getupdatedlocale($locale).'/forget/password') }}">@lang('Forgot Password')?</a>
                                </div>
                            </div>
                            @php
                                $http = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
                                $domain = $_SERVER['SERVER_NAME'];
                                //$url = "$http" . "$domain";
                                $url='aa';
                                //dd($url);
                            @endphp

                            {{-- @if ($url == 'http://localhost:8000' || $url == 'http://127.0.0.1' || $url == 'http://127.0.0.1:8000')

                                <div class="form-group">
                                    <div class="g-recaptcha"
                                        data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY', '6LfT5c0pAAAAAGPT1C3zYPkkL8iZhuwacCxQj19J') }}">
                                    </div>
                                    @if ($errors->has('g-recaptcha-response'))
                                        <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                    @endif
                                </div>
                            @endif
                             <div class="form-row my-2">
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
                            <button type="submit" class="btn btn-primary btn-block w-100">@lang('Login Now')</button>


                        </form>

                        {{-- <h6 class="mt-3 text-center">@lang('OR')</h6> --}}
                        @if (session()->has('partner_user_id') || session()->get('booking_data'))
                            <a href="{{ url('login-as-guest') }}"
                                class="btn btn-primary btn-block w-100 mt-3">@lang('Als Gastbenutzer zur fortfahren')?</a>
                        @endif
                        <div  class="align-items-center d-block d-sm-flex justify-content-center text-center" >


                            <a href="{{ url('auth/google?role_name=partner') }}"
                                style="background: #eb5042;
                            padding: 10px;
                            color: white;
                            text-decoration: none;
                            align-items: center;
                            text-align: center;
                            display: flex;
                            margin-right: 5px;
                            width: 100%;justify-content: center;margin-top:10px">
                                <img src="https://cdn-icons-png.flaticon.com/512/2991/2991148.png"
                                    style="margin-right: 5px;height:15px">
                                <span>@lang('Sign in with Google')</span>
                            </a>
                            {{-- <a href="{{ url('auth/facebook') }}"
                                style="background: #3b5998;
                            padding: 10px;
                            color: white;
                            text-decoration: none;
                            align-items: center;
                            text-align: center;
                            display: flex; width: 100%;justify-content: center;margin-top:10px">
                                <img src="https://cdn1.iconfinder.com/data/icons/logotypes/32/circle-facebook_-512.png"
                                    style="margin-right: 5px;height:15px">
                                <span>@lang('Sign in with Facebook')</span>
                            </a> --}}
                        </div>

                        <div class="d-flex align-items-center text-center justify-content-center mt-4">
                            <span class="text-muted mr-1">@lang("Don't have an account")?</span>
                            <a href="{{ url(getUpdatedLocale($locale) . '/partner/register') }}">@lang('Register')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--login end-->
@endsection
@push('script')
<script src="{{url('lib/longbow.slidercaptcha.js')}}"></script>
<script>
    var captcha = sliderCaptcha({
        id: 'captcha',

        onSuccess: function () {
           $('input[name="verified"]').val('verified');
        }
    });
</script>
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js"></script>
    <script>
        // Your web app's Firebase configuration
        const firebaseConfig = {
            apiKey: "AIzaSyDtaGXVJu6rl3mFoI5SuCrY6G63YtAXWC8",
            authDomain: "fineme-8d3b3.firebaseapp.com",
            projectId: "fineme-8d3b3",
            storageBucket: "fineme-8d3b3.appspot.com",
            messagingSenderId: "498695626157",
            appId: "1:498695626157:web:d8bd657554bf1d27f61524",
            measurementId: "G-KEJFWNN7L1"
        };
        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);

        const messaging = firebase.messaging();

        function initFirebaseMessagingRegistration() {
            messaging.requestPermission().then(function() {
                return messaging.getToken()
            }).then(function(token) {
                document.querySelector('input[name=fcm_token]').value = token;

            }).catch(function(err) {
                console.log(`Token Error :: ${err}`);
            });
        }

        initFirebaseMessagingRegistration();

        messaging.onMessage(function({
            data: {
                body,
                title
            }
        }) {
            new Notification(title, {
                body
            });
        });
    </script>
@endpush
