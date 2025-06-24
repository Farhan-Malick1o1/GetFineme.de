@extends('layout.app')
@section('title', __('Login'))
@section('content')
    <!--login start-->

    <section class="my-10">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-xl-4 col-11 p-lg-4 p-xl-6 p-5  login_form ">
                    <div class="">
                        {{-- include alert --}}
                        @include('includes.alerts')

                        <div class="align-items-center text-center justify-content-center mt-4">
                            <img src="https://cdn.dribbble.com/users/129972/screenshots/3964116/75_smile.gif" alt=""
                                style="height: 200px">
                            <p class="text-muted mr-1">{!! $message !!}</p>
                            <a href="{{ url('/') }}" class="btn btn-primary">@lang('Okay, dankeschön')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--login end-->
@endsection
