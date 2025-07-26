@extends('layout.app')
@section('title', __('Forget Password'))
@section('content')
    <!--login start-->
<?php $locale = App::getLocale(); ?>
    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-xl-4 col-11 p-lg-4 p-xl-6 p-5  login_form ">
                    <div class="">
                        <h4 class="text-center mb-3">@lang('Forget Password')</h4>
                        <form id="login-register-form" method="post" action="{{ url('/forget/password/submit') }}">
                            @csrf
                            <div class="messages"></div>
                            <div class="form-group">
                                <label>@lang('Enter Your Email Address')</label>
                                <input id="form_name" type="text" name="email" class="form-control"
                                    placeholder="{{ __('Email') }}" required="required" data-error="@lang('Enter Your Email Address')">
                                <div class="help-block with-errors"></div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block w-100">@lang('Continue')</button>


                        </form>
                        <div class="d-flex align-items-center text-center justify-content-center mt-4">
                            <span class="text-muted mr-1">@lang("Don't have an account") ?</span>
                            <a href="{{ url(getUpdatedLocale($locale) . '/register') }}">@lang('Sign Up')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--login end-->
@endsection
