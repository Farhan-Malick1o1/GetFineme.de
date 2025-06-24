@extends('layout.app')
@section('title', __('Login As Guest User'))
@section('content')
    <!--login start-->
    @php
        $guest_user_id             = "";

        if (session()->has('guest_user')) {
            $guest_user_id = session()->get('guest_user');
        }

    @endphp

    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-xl-4 col-11 p-lg-4 p-xl-6 p-5  login_form ">
                    <div class="">
                        <h4 class="text-center mb-3">@lang('Login As Guest User')</h4>
                        <form id="login-as-guest-form" method="post" action="{{ url('/verify-guest-otp') }}">
                            @csrf
                            <div class="messages"></div>
                            <div class="form-group">
                                <label>@lang('Verify OTP')</label>
                                <input id="form_name" type="text" name="otp" class="form-control" placeholder="@lang('Enter OTP CODE')"
                                       required="required" data-error="@lang('OTP')">
                                <div class="help-block with-errors otp-error"></div>
                            </div>

                            <input type="hidden" value="{{$guest_user_id}}" name="guest_user_id">
                            <button type="submit" class="btn btn-primary btn-block w-100">@lang('Verify')</button>

                        </form>

                        <div class="d-flex align-items-center text-center justify-content-center mt-4">
                            <span class="text-muted mr-1">@lang("Don't received otp") ?</span>
                            <a href="{{ url('resend-guest-otp/'.$guest_user_id) }}">@lang('Resend OTP')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--login end-->
@endsection
