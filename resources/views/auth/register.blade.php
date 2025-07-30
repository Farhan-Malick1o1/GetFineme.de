@extends('layout.app')
@section('title', __('Register'))
@section('content')

<?php $locale = App::getLocale(); ?>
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
    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-xl-6 col-11 p-lg-5 p-xl-6 p-5  login_form ">
                    <div class="">
                        <h2 class="text-center mb-3">@lang("Registration as a Partner!")</h2>
                        <p class="text-center text-small">@lang("Fill up the form and create a new account.")</p>
                    <form id="login-register-form" method="post" action="{{ url('register-submit')}}">
                        @csrf
                            <div class="messages"></div>
                            <div class="form-group">
                                <label>@lang('Full Name')</label>
                                <input type="hidden" name="role_name" value="partner">
                                <input id="form_name" type="text" name="name" class="form-control" placeholder="@lang("Enter your full name")"
                                    required="required" data-error="@lang('Full Name') {{ __('is required')}}.">
                                <div class="help-block with-errors name-error"></div>
                            </div>
                            <div class="form-group">
                                <label>@lang('Email')</label>
                                <input id="form_email" type="email" name="email" class="form-control"
                                placeholder="Email" required="required" data-error="@lang('Email') {{ __('is required')}}.">
                                <div class="help-block with-errors email-error"></div>
                            </div>
                            <div class="form-group">
                                <label>@lang('Password')</label>
                                <input id="form_password" type="password" name="password" class="form-control"
                                placeholder="@lang('Password')" required="required" data-error="@lang('Password') {{ __('is required')}}">
                                 <div class="help-block with-errors password-error"></div>
                            </div>
                            <div class="form-group">
                                <label>@lang('Confirm Password')</label>
                                <input id="form_password1" type="password" name="password_confirmation" class="form-control"
                                placeholder="@lang('Conform Password')" required="required"
                                data-error="Bitte bestätigen Sie ihr Passwort">
                                <div class="help-block with-errors password_confirmation-error"></div>
                            </div>

                            <div class="form-group mt-4 mb-5">
                                <div class="remember-checkbox clearfix mb-5">
                                    <div class="custom-control custom-checkbox">
                                        <label class="custom-control-label" for="agree">
                                            <input type="hidden" name="verified" value="">
                                            <input type="checkbox" class="custom-control-input" id="agree" name="agree" value="1">
                                            <span class="checkmark" for="agree"></span>&nbsp;@lang('Ich habe die ')<a  href="{{ url('terms') }}" target="_blank"> @lang('Nutzungsbedingungen')</a>@lang('und ')<a  href="{{ url('agb') }}" target="_blank"> @lang('Allgemeinen Geschäftsbedingungen (AGB)')</a> @lang(' gelesen und akzeptiere Sie')</label>
                                    </div>
                                    <div class="help-block with-errors agree-error"></div>
                                </div>
                            </div>

                            @php
                                $http   = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
                                $domain = $_SERVER['SERVER_NAME'];
                              //  $url    =  "$http"."$domain";
                              $url='';
                                //dd($url);
                            @endphp

                            @if($url == "http://localhost:8000" || $url == "http://127.0.0.1" || $url == "http://127.0.0.1:8000")

                            <div class="form-group">
                                <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY','6LfT5c0pAAAAAGPT1C3zYPkkL8iZhuwacCxQj19J') }}"></div>
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                @endif
                            </div>
                            @endif
                            <div class="form-row my-2 mb-5">
                                <div class="col-12">
                                    <div cla    s="slidercaptcha card">
                                        <div class="card-header">
                                            <span>@lang('Verifiziere dich!') !</span>
                                        </div>
                                        <div class="card-body">
                                            <div id="captcha"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block w-100">@lang('Register Now') </button>


                        </form>
                        {{-- <h6 class="mt-3 text-center">@lang("OR")</h6> --}}
                        <div class="align-items-center d-block d-sm-flex justify-content-center text-center">

                           <a href="{{ url('auth/google?role_name=partner') }}" style="background: #eb5042;
                            padding: 10px;
                            color: white;
                            text-decoration: none;
                            align-items: center;
                            text-align: center;
                            display: flex;
                            margin-right: 5px;
                            width: 100%;justify-content: center;margin-top:10px">
                                <img src="https://cdn-icons-png.flaticon.com/512/2991/2991148.png" style="margin-right: 5px;height:15px">
                                <span>@lang("Sign up with Google")</span>
                            </a>
                          {{--    <a href="{{ url('auth/facebook') }}" style="background: #3b5998;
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

                        {{-- <div class="d-flex align-items-center text-center justify-content-center mt-4">
                            <span class="text-muted mr-1">@lang('Become a partner?')</span>
                            <a href="{{ url(getUpdatedLocale($locale) . '/partner/register')}}">@lang('Register Now')</a>
                        </div> --}}
                        <div class="d-flex align-items-center text-center justify-content-center mt-4">
                            <span class="text-muted mr-1">@lang('Already have an account?')</span>
                            <a href="{{ url('login')}}">@lang('Log In')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--login start-->



@endsection
@push('script')
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <script src="{{url('lib/longbow.slidercaptcha.js')}}"></script>
    <script>
        var captcha = sliderCaptcha({
            id: 'captcha',

            onSuccess: function () {
               $('input[name="verified"]').val('verified');
            }
        });
    </script>
@endpush
