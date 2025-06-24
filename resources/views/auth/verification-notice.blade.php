@extends('layout.app')
@section('title', __('Login'))
@section('content')
    <!--login start-->

    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-xl-4 col-11 p-lg-4 p-xl-6 p-5  login_form ">
                    <div class="">
                        {{-- include alert --}}
                        @include('includes.alerts')

                        <div class="align-items-center text-center justify-content-center mt-4">
                            <p class="text-muted mr-1">@lang('Your account is not verified. please verify your account')!</p>
                            <a href="{{ url('verification/resend') }}" class="btn btn-primary">@lang('Resend Verification Email')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--login end-->
@endsection
