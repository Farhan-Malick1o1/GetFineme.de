@extends('layout.app')
@section('title', __('Login As Guest User'))
@section('content')
    <!--login start-->
    @php
    $locale = App::getLocale();
        $partner_id = '';
        $employee_id = '';
        $booking_date = '';
        $booking_start_time = '';
        if (session()->has('booking_data')) {
            $booking_data = session()->get('booking_data');
            $booking_data = json_decode($booking_data); // Corrected from forget to get
            //dd($booking_data,$booking_data->employee_id);
            $employee_id = $booking_data->employee_id ?? ''; // Use null coalescing operator
            $booking_date = $booking_data->booking_date ?? ''; // Use null coalescing operator
            $booking_start_time = $booking_data->booking_start_time ?? '';
            $partner_id = $booking_data->partner_id ?? ''; // Use null coalescing operator
            $is_self_service_provider = $booking_data->is_self_service_provider ?? 0; // Use null coalescing operator
        }
        if (($partner_id == '' || $partner_id == null) && session()->has('partner_user_id')) {
            $partner_id = session()->get('partner_user_id') ?? '';
        }
        // echo " Booking Date : " . $booking_date . " Booking Time : " . $booking_start_time . " Employee_id " .$employee_id. " Partner_id " .$partner_id;
    @endphp

    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-xl-4 col-11 p-lg-4 p-xl-6 p-5  login_form ">
                    <div class="">
                        <h4 class="text-center mb-3">@lang('Anmeldung als Gastbenutzer')</h4>
                        <form id="login-as-guest-form" method="post" action="{{ url('/login-as-guest') }}">
                            @csrf
                            <div class="messages"></div>
                            <div class="form-group">
                                <label>@lang('Dein vollständiger Name')</label>
                                <input type="hidden" name="role_name" value="customer">
                                <input id="form_name" type="text" name="name" class="form-control"
                                    placeholder="@lang('Gib deinen vollständigen Namen ein')" required="required"
                                    data-error="@lang('Dein vollständiger Name') {{ __('is required') }}.">
                                <div class="help-block with-errors name-error"></div>
                            </div>
                            <div class="form-group">
                                <label>@lang('Deine E-Mail')</label>
                                <input id="form_email" type="email" name="email" class="form-control"
                                    placeholder="{{ __('E-mail') }}" required="required" data-error="@lang('Deine E-Mail')">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group">
                                <label>@lang('Deine Telefonnummer')</label>
                                <input id="form_mobile" type="text" name="mobile" class="form-control"
                                    placeholder="{{ __('Mobiltelefon') }}" required="required"
                                    data-error="@lang('Deine Telefonnummer')">
                                <div class="help-block with-errors"></div>
                            </div>
                            {{-- @if (isset($is_self_service_provider) && $is_self_service_provider)
                            <div class="form-group">
                                <label>@lang('Enter Your Address')</label>
                                <input id="form_address" type="text" name="address" class="form-control"
                                    placeholder="{{ __('Address') }}" required="required" data-error="@lang('Enter Your Address')">
                                <div class="help-block with-errors"></div>
                            </div>
                            @endif --}}
                            {{-- <input type="hidden" value="{{$employee_id}}" name="employee_id">
                            <input type="hidden" value="{{$partner_id}}" name="partner_id">
                            <input type="hidden" value="{{$booking_date}}" name="booking_date">
                            <input type="hidden" value="{{$booking_start_time}}" name="booking_start_time">
                            <input type="hidden" value="{{$is_self_service_provider ?? 0}}" name="is_self_service_provider"> --}}
                            <button type="submit" class="btn btn-primary btn-block w-100">@lang('Fortsetzen')</button>

                        </form>

                        <div class="d-flex align-items-center text-center justify-content-center mt-4">
                            <span class="text-muted mr-1">@lang('Falls du noch kein Konto hast, kannst du dich hier anmelden') ?</span>
                            <a href="{{ url(getUpdatedLocale($locale) . '/register') }}">@lang('Sign Up')</a>

                             <!--<a href="{{ url('login') }}">@lang('Login')</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--login end-->
@endsection
