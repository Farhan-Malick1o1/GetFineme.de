@extends('layout.app')
@section('title', __('Check Out'))
@section('content')

    <section>

        <form action="{{ url('checkout/send') }}" id="checkOutFormSubmit" method="POST">
            @csrf
            {{-- hiden input --}}
            <input type="hidden" name="employee_id" value="{{ isset($employee->id) ? $employee->id : 0 }}">
            <input type="hidden" name="guest_user_id" value="{{isset($guest) ? $guest->id : ''}}">
            <input type="hidden" name="booking_date" value="{{ $booking_date }}">
            <input type="hidden" name="booking_start_time" value="{{ $booking_start_time }}">
            <input type="hidden" name="insurance"
                value="{{ isset($cart_request->insurance) ? $cart_request->insurance : '' }}">
            <input type="hidden" name="reason_for_visit"
                value="{{ isset($cart_request->reason_for_visit) ? $cart_request->reason_for_visit : '' }}">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-3">
                        <h6>@lang('Secure check-out') <i class="fas fa-lock ml-2 mb-2"></i></h6>
                        @if (!Auth::check())
                           {{-- <h6>@lang('Please login or create a new account before booking')</h6>
                            <a href="{{ url('/register') }}" class="btn btn-secondary">@lang('Create a new account')</a>
                            <a href="{{ url('/login') }}" class="btn btn-primary">@lang('Login')</a>--}}
                            <strong> Guest User</strong>

                        @endif
                    </div>
                    <div class="col-lg-7 col-md-12 ">
                        @include('includes.alerts')
                        @php
                            $email  = "";
                            $name   = "";
                            $mobile   = "";
                            if(Auth::check())
                            {
                                $name    =  Auth::user()->name;
                                $email   =  Auth::user()->email;
                                $mobile  =  Auth::user()->mobile;
                            } else if(isset($guest) && isset($guest->email)){
                                $email  =  $guest->email;
                                $name   =  $guest->name;
                                $mobile   =  $guest->mobile;
                            }

                        @endphp
                        <div class="border p-4">
                            <div class="checkout-form box-shadow white-bg">
                                <h5 class="mb-4 ">@lang('Billing Details')</h5>
                                <form class="row">
                                    <div class="">
                                        <div class="form-group">
                                            <label>@lang('Full Name') <span class="text-danger">*</span></label>
                                            <input type="text" id="lname" name="name"
                                                value="{{$name ?? ''}}"
                                                class="mt-1 form-control" placeholder="{{ __('Your full name') }}" required
                                               @if(isset($name)) readonly @endif
                                            >
                                        </div>
                                    </div>

                                    <div class="">
                                        <div class="form-group">
                                            <label>@lang('Email Address') <span class="text-danger">*</span></label>
                                            <input type="email" name="email"
                                                value="{{ $email ?? ""}}"
                                                class="mt-1 form-control" placeholder="{{ __('Your Email') }}" @if(isset($email)) readonly @endif
                                                required>
                                        </div>
                                    </div>

                                    <div class="">
                                        <div class="form-group">
                                            <label>@lang('Phone Number')</label>
                                            <input type="text" id="phone" class="mt-1 form-control"
                                                   placeholder="{{ __('Your phone number') }}" name="mobile"
                                                   value="{{ $mobile ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="">

                                        @if ($partner->partner_info->is_self_service_provider == 1)

                                            <div class="form-group">
                                                <label>@lang('Address')</label>
                                                <input type="hidden" name="latitude"
                                                    value="{{ isset(Auth::user()->address_id) ? Auth::user()->address->latitude : '' }}" />
                                                <input type="hidden" name="longitude"
                                                    value="{{ isset(Auth::user()->address_id) ? Auth::user()->address->longitude : '' }}" />

                                                <input type="text" class="mt-1 form-control" id="SearchGoogleLocation"
                                                    placeholder="{{ __('Address') }}" name="address"
                                                    value="{{ isset(Auth::user()->address_id) ? Auth::user()->address->name : '' }}"
                                                    required>
                                            </div>

                                        @endif


                                        <div class="form-group">
                                            <label>@lang('Any note for this appointment(Optional)')</label>

                                            <textarea class="form-control mt-1" name="note" placeholder="{{ __('Leave a comment here') }}"
                                                id="floatingTextarea2" style="height: 100px"></textarea>
                                        </div>
                                    </div>
                            </div>
                    </form>
        </div>
        <div class="cart-detail my-5 border p-4">
            <h5 class="mb-3">@lang('Payment Method') <span class="text-danger">*</span></h5>
            <div class="form-group">
            </div>
            <div class="payment_method">
                <ul class="payment_method">
                    @foreach ($payment_methods as $key => $payment_method)
                        @if($payment_method->slug == 'cash')
                        <li>
                            <input type="radio" id="f-option{{ $payment_method->slug }}" name="payment_method"
                                value="{{ $payment_method->slug }}" {{ $key == 0 ? 'checked' : '' }}>
                            <label class="d-flex justify-content-between" for="f-option{{ $payment_method->slug }}">
                                @if ($payment_method->slug == 'cash')
                                    <span>@lang('Barzahlung')</span>
                                @else
                                    @lang('Pay by') {{ __($payment_method->name) }}
                                @endif
                                <img src="{{ asset($payment_method->logo) }}" alt=""
                                    style="border: 1px solid #cfcfcf;height: 45px;width: auto; padding: 5px;margin-top: -10px;">
                            </label>

                            <div class="check"></div>
                        </li>
                        @endif
                    @endforeach

                </ul>
            </div>
        </div>


        </div>
        <div class="col-lg-5 col-md-12 possition-fixed right-0">
            <div class="p-3 p-lg-5 border">
                <h3 class="text-center mb-4 fs-4 fw-bold text-dark">{{ $partner->partner_info->shop_name }}</h3>
                <ul class="list-unstyled">
                    <li class="d-flex justify-content-evenly my-auto">

                        <div class="a_time">
                            <p class="border-2 border-end fs-1 pr-5">
                                {{ strftime('%H:%M', strtotime($booking_start_time)) }}
{{--                                {{ strftime('%H:%M %p', strtotime($booking_start_time)) }}--}}
                            </p>
                        </div>
                        {{-- <span class="border border-primary"></span> --}}
                        <div class="a_date">
                            <p>{{ strftime('%d %B %Y', strtotime($booking_date)) }} <br>
                                {{ $duration_hours > 0 ? $duration_hours . ' Stunde' : '' }}.
                                {{ $duration_minutes > 0 ? $duration_minutes . ' Minute' : '' }} <br> @lang('Total time')
                            </p>
                        </div>
                    </li>
                    <li class="mb-3 border-bottom pb-3">
                        <a href="{{ url('/cart') }}" class="d-flex justify-content-center">@lang('Want to choose a different time')?</a>
                    </li>
                    @if ($credit_discount_percentage > 0)
                        <li>
                            <div class="alert alert-warning">
                                @lang('Congratulations! You have')@if(isset(Auth::user()->credit)) {{ Auth::user()->credit }} @endif @lang('credits, so you are receiving')
                                {{ $credit_discount_percentage }}% @lang('discount for this booking!')
                            </div>
                        </li>
                    @endif

                    @foreach ($cart_items as $item)
                        @php
                            $item = (object) $item;
                            $product = App\Models\Product::find($item->product_id);
                        @endphp
                        <li class="mb-2 border-bottom">
                            <p class="fs-6 fw-bold m-0 text-dark">
                                {{ $product->name }}
                                <span
                                    class="text-primary float-end">{{ currencyFormat($item->price * $item->quantity) }}</span>
                            </p>

                            <p>
                                <span>{{ @$product->category->name }} × {{ $item->quantity }}</span>
                            </p>

                        </li>
                    @endforeach

                    @php
                        $vat = ($total_price * getOption('BOOKING_VAT_PERCENTAGE')) / 100;
                        $credit_discount = ($total_price * $credit_discount_percentage) / 100;
                    @endphp
                    <li class=" mb-2">
                        <span><strong class=" text-muted">@lang('Subtotal') :</strong></span>
                        <strong class=" text-muted float-end">{{ getOption('currency') }}<span>{{ $total_price }}</span>
                        </strong>
                    </li>


                    @if ($credit_discount > 0)
                        <li class=" mb-2">
                            <span class=" text-muted">@lang('Credit Discount') :</span>
                            <span class=" float-end">-{{ getOption('currency') }}<span>{{ $credit_discount }}</span>
                            </span>
                        </li>
                    @endif
                    <li class="d-none discountDiv mb-2">
                        <span class=" text-muted">@lang('Coupon Discount') :</span>
                        <span class=" float-end">-{{ getOption('currency') }}<span id="discountPrice">0</span> </span>
                    </li>
                    @if ($vat > 0)
                        <li class=" mb-2">
                            <span class=" text-muted">@lang('Vat') :</span>
                            <span class=" float-end text-muted">{{ getOption('currency') }}<span
                                    id="vatPrice">{{ round($vat, 2) }}</span> </span>
                        </li>
                    @endif
                    <li class="border-top py-2" style="font-size: 18px">
                        <span><strong class="cart-total ">@lang('Total') :</strong></span>
                        <strong class="cart-total float-end">{{ getOption('currency') }}<span
                                id="totalPrice">{{ $total_price + $vat - $credit_discount }}</span> </strong>
                    </li>

                </ul>
            </div>
            <div class=" p4 ">
                <div class="my-5">
                    <div class="p-3 p-lg-5 border">
                        <label class="text-black mb-3">@lang('Enter your coupon code if you have one')</label>
                        <div id="coupon_message"></div>

                        <div class="input-group">
                            <input class="form-control" placeholder="{{ __('Coupon Code') }}" id="coupon_code_input"
                                name="coupon" type="text">
                            <div class="input-group-append">
                                <button class="btn btn-primary btn-sm px-4 h-100" type="button"
                                    id="coupon-apply-button">@lang('Apply')</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <div class="form-group mb-0 mt-4">
            <div class="remember-checkbox clearfix">
                <div class="custom-control custom-checkbox">
                    <label class="custom-control-label" for="terms">

                        <input type="checkbox" class="custom-control-input" id="terms" name="terms"
                            value="1">
                        <span class="checkmark" for="terms"></span> @lang('Ich habe die ')<a href="{{ url('terms') }}"
                            target="_blank"> @lang('Nutzungsbedingungen')</a>&nbsp;@lang('und ')<a href="{{ url('agb') }}"
                            target="_blank"> @lang('Allgemeinen Geschäftsbedingungen (AGB)')</a> @lang(' gelesen und akzeptiere Sie')</label>
                </div>
                <div class="help-block with-errors terms-error"></div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block mt-4" id="kk-checkout-button"
            disabled>@lang('Proceed to Payment')</button>
        </div>
        </div>
        </div>
        </form>
    </section>

@endsection

@push('script')
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        //    coupon apply
        $('#coupon-apply-button').on('click', function() {
            $(this).prop('disabled', true);
            $('#coupon_code_input').prop('readonly', true);
            $(this).text("@lang('Sending..')")
            $('#coupon_message').html('')
            var coupon_code = $('#coupon_code_input').val()
            var total_price = $('#totalPrice').text()

            if (coupon_code.length > 1) {
                axios.post('/coupon-check', {
                        total_price: total_price,
                        coupon: coupon_code,
                    })
                    .then(function(response) {
                        var msg = '';
                        if (response.data.success) {
                            $('#coupon-apply-button').text("@lang('Applied')")
                            total_price = parseFloat(total_price) - parseFloat(response.data.discount_amount)
                            $('#totalPrice').text(total_price.toFixed(2))
                            $('#discountPrice').text(response.data.discount_amount)
                            $('.discountDiv').removeClass('d-none')
                            msg = `<div class="alert alert-success" role="alert">` + response.data.message +
                                `</div>`
                        } else {
                            msg = `<div class="alert alert-danger" role="alert">` + response.data.message +
                                `</div>`
                            $('#coupon-apply-button').removeAttr('disabled')
                            $('#coupon_code_input').removeAttr('readonly')
                            $('#coupon-apply-button').text("@lang('Apply')")
                        }

                        $('#coupon_message').html(msg)
                    })
                    .catch(function(error) {
                        console.log(error);
                    });
            }


        })

        //check terms
        $('#terms').on('click', function() {
            if ($(this).is(":checked")) {
                $('#kk-checkout-button').removeAttr('disabled')
            } else {

                $('#kk-checkout-button').prop('disabled', true);
            }
        })
    </script>

    //google maps
    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ getOption('GOOGLE_MAP_API_KEY') }}&callback=initAutocomplete&libraries=places"
        async></script>
    <script>
        function initAutocomplete() {
            const center = {
                lat: 50.064192,
                lng: -130.605469
            };
            // Create a bounding box with sides ~10km away from the center point
            const defaultBounds = {
                north: center.lat + 0.1,
                south: center.lat - 0.1,
                east: center.lng + 0.1,
                west: center.lng - 0.1,
            };
            const input = document.getElementById("SearchGoogleLocation");
            const options = {
                bounds: defaultBounds,
                componentRestrictions: {
                    country: "de"
                },
                fields: ["address_components", "geometry"],
                strictBounds: false,
                types: ["establishment"],
            };
            const autocomplete = new google.maps.places.Autocomplete(input, options);

            // // Create the search box and link it to the UI element.
            const searchBox = new google.maps.places.SearchBox(input);

            searchBox.addListener("places_changed", () => {
                const places = searchBox.getPlaces();
                if (places.length == 0) {
                    return;
                }

                places.forEach((place) => {
                    if (!place.geometry || !place.geometry.location) {
                        console.log("Returned place contains no geometry");
                        return;
                    }
                    //our action
                    $('input[name="longitude"]').val(place.geometry.location.lng())
                    $('input[name="latitude"]').val(place.geometry.location.lat())
                });
            });
        }
    </script>
@endpush
