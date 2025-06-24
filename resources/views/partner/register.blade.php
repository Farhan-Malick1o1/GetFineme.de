@extends('layout.app')
@section('title', __('Register'))
@section('content')

<section>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-xl-5 col-11 p-lg-5 p-xl-6 p-5  login_form ">
                <div class="">
                    <h2 class="text-center mb-3">@lang("Registration as a Partner!")</h2>
                    <p class="text-center text-small">@lang('Fill up the form and create a new partner account').</p>
                    <form id="login-register-form" method="post"
                        action="{{ url('register-submit') }}">
                        @csrf
                        <div class="messages"></div>
                        <div class="form-group">
                            <label>@lang('Full Name')</label>
                            <input type="hidden" name="role_name" value="partner">
                            <input id="form_name" type="text" name="name" class="form-control" placeholder="@lang("Enter your full name")" required="required"
                                data-error="@lang('Full Name') {{ __('is required') }}.">
                            <div class="help-block with-errors name-error"></div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Shop Name')</label>
                            <input id="form_shop_name" type="text" name="shop_name" class="form-control"
                                placeholder="@lang("Enter your shop name")" required="required"
                                data-error="@lang('Shop Name') {{ __('is required') }}.">
                            <div class="help-block with-errors shop_name-error"></div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Email')</label>
                            <input id="form_email" type="email" name="email" class="form-control" placeholder="@lang('Email')"
                                required="required"
                                data-error="@lang('Email') {{ __('is required') }}.">
                            <div class="help-block with-errors email-error"></div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Phone Number')</label>
                            <input id="form_mobile" type="text" name="mobile" class="form-control"
                                placeholder="@lang('Phone Number')" required="required"
                                data-error="@lang('Phone Number') {{ __('is required') }}.">
                            <div class="help-block with-errors mobile-error"></div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Create New Password')</label>
                            <input id="form_password" type="password" name="password" class="form-control"
                                placeholder="@lang('Create New Password')" required="required"
                                data-error="@lang('Password') {{ __('is required') }}">
                            <div class="help-block with-errors password-error"></div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Confirm Password')</label>
                            <input id="form_password1" type="password" name="password_confirmation" class="form-control"
                                placeholder="@lang('Confirm Password')" required="required"
                                data-error="Bitte bestätigen Sie ihr Passwort">
                            <div class="help-block with-errors password_confirmation-error"></div>
                        </div>

                        <div class="form-group mt-4 mb-5">
                            <div class="remember-checkbox clearfix mb-5">
                                <div class="custom-control custom-checkbox">
                                    <label class="custom-control-label" for="agree">

                                        <input type="checkbox" class="custom-control-input" id="agree" name="agree"
                                            value="1">
                                        <span class="checkmark" for="agree"></span> @lang('Ich habe die ')<a
                                            href="{{ url('terms') }}" target="_blank">
                                            @lang('Nutzungsbedingungen')</a> @lang('und ')<a
                                            href="{{ url('partner-agb') }}" target="_blank">
                                            @lang('Allgemeinen Geschäftsbedingungen (AGB)')</a> @lang(' gelesen und
                                        akzeptiere Sie')</label>
                                </div>
                                <div class="help-block with-errors agree-error"></div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block w-100">@lang('Register Now')</button>


                    </form>
                    <div class="d-flex align-items-center text-center justify-content-center mt-4">
                        <span class="text-muted mr-1">@lang('Already have an account')?</span>
                        <a href="{{ url('login') }}">@lang('Log In')</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--login start-->



@endsection

@push('script')
    <!--Start of Tawk.to Script-->

    <script>
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6408aaa331ebfa0fe7f1698b/1gr0tl4er';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    
        // hide before load
        window.Tawk_API.onLoad = function() {
            window.Tawk_API.addTags(['FineMe Partner'], function(error) {});
            // Optionally hide the widget initially
            // window.Tawk_API.hideWidget();
        };
    
        // tawk - toggle click
        document.querySelector('.tawk-toggle').addEventListener('click', function() {
            Tawk_API.setAttributes({
                name: '{{ @Auth::user()->name }}',
                email: '{{ @Auth::user()->email }}',
                phone: '{{ @Auth::user()->mobile }}',
                hash: '{{ @Auth::user()->email }}',
            }, function(error) {});
            window.Tawk_API.toggle();
        });
    </script>
    
    {{-- <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6259c1897b967b11798af080/1g0n9o0i6';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script> --}}
    <!--End of Tawk.to Script-->
@endpush
