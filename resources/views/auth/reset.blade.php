@extends('layout.app')
@section('title', __('Reset Password'))
@section('content')
    <!--login start-->

    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-xl-4 col-11 p-lg-4 p-xl-6 p-5  login_form ">
                    <div class="">
                        <h4 class="text-center mb-3">@lang('Reset Password')</h4>
                        <form id="login-register-form" method="post" action="{{ url('/reset-password/submit')}}">
                            @csrf
                            <div class="messages"></div>
                            <div class="form-group">
                                <label>@lang('Enter New Password')</label>
                                <input type="hidden" name="token" value="{{$token}}">
                                <input id="form_name" type="password" name="password" class="form-control" placeholder="@lang('New password')"
                                    required="required" data-error="@lang('Enter New Password')">
                                <div class="help-block with-errors password-error"></div>
                            </div>
                            <div class="form-group">
                                <label>@lang('Confirm New Password')</label>
                                <input id="form_name" type="password" name="password_confirmation" class="form-control" placeholder="@lang('Confirm password')"
                                    required="required" data-error="@lang('Confirm your password')">
                                <div class="help-block with-errors password_confirmation-error"></div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block w-100">@lang('Save Changes')</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--login end-->
@endsection
