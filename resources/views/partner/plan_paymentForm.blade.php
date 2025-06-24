@extends('user.layout')
@section('title', __('Plans'))
@section('style')



@endsection
@section('content')
<style>
    .hide {
        display: none;
    }
    </style>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Payment')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-300 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Payment')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Container-->
        </div>

        {{-- //start main section --}}
        <div id="kt_content_container" class="container-xxl">

            <div class="alert alert-danger text-center hide" id="alert-danger">


             </div>

            <div class="panel-body">
                {{-- @if (Session::has('success'))
                <div class="alert alert-success text-center">
                   <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                   <p>{{ Session::get('success') }}</p><br>
                </div>
                @endif --}}
                <br>
                <form role="form" action="{{ route('partnerPaymentSave') }}" method="post" class="require-validation" data-cc-on-file="false" data-stripe-publishable-key="{{ $stripe_key }}" id="payment-form">
                   @csrf
                   <input type="hidden" name="id" id="" value="{{ $id }}">
                   <div class='form-row row'>
                      <div class='col-xs-12 col-md-6 form-group required'>
                         <label class='control-label'>Name on Card</label>
                         <input class='form-control' size='4' type='text' required >
                      </div>
                      <div class='col-xs-12 col-md-6 form-group required'>
                         <label class='control-label'>Card Number</label>
                         <input autocomplete='off' class='form-control card-number' type='number' required>
                      </div>
                   </div>
                   <div class='form-row row'>
                      <div class='col-xs-12 col-md-4 form-group cvc required'>
                         <label class='control-label'>CVC</label>
                         <input autocomplete='off' class='form-control card-cvc' placeholder='ex. 311' size='4' type='text' required>
                      </div>
                      <div class='col-xs-12 col-md-4 form-group expiration required'>
                         <label class='control-label'>Expiration Month</label>
                         <input class='form-control card-expiry-month' placeholder='MM' size='2' type='text' required>
                      </div>
                      <div class='col-xs-12 col-md-4 form-group expiration required'>
                         <label class='control-label'>Expiration Year</label>
                         <input class='form-control card-expiry-year' placeholder='YYYY' size='4' type='text' required>
                      </div>
                   </div>
                   <div class="form-row row">
                      <div class="col-xs-12">
                         <button class="btn btn-primary btn-lg btn-block" type="submit">Pay Now</button>
                      </div>
                   </div>
                </form>
             </div>


            <!-- end package plan section -->




        </div>

    </div>
@endsection


@push('script')

<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<script type="text/javascript">
    $(function() {
        var apiKey = "{{ env('STRIPE_KEY') }}";
        Stripe.setPublishableKey(apiKey);
        var $form = $(".require-validation");
        $('form.require-validation').bind('submit', function (e)
        {
        var $form = $(".require-validation"),
            inputSelector = ['input[type=text]', 'input[type=email]', 'input[type=password]', 'textarea'].join(', '),
            $inputs = $form.find('.required').find(inputSelector),
            $errorMessage = $form.find('div.alert-danger'),
            valid = true;

        $errorMessage.addClass('hide');
        $('.has-error').removeClass('has-error');

            $inputs.each(function (i, el) {
                var $input = $(el);
                if ($input.val().trim() === '') {
                    $input.parent().addClass('has-error');
                    $errorMessage.removeClass('hide');
                    valid = false;
                }
            });

            if (!valid) {
                e.preventDefault();
                return;
            }

            if (!$form.data('cc-on-file')) {
                e.preventDefault();
                Stripe.setPublishableKey($form.data('stripe-publishable-key'));
                Stripe.createToken({
                    number: $('.card-number').val(),
                    cvc: $('.card-cvc').val(),
                    exp_month: $('.card-expiry-month').val(),
                    exp_year: $('.card-expiry-year').val()
                }, stripeResponseHandler);
            }
        });

        function stripeResponseHandler(status, response) {
            var $form = $(".require-validation");

            if (response.error) {
                var errorMessage = response.error.message;

                // $form.find('#alert-danger')
                //     .removeClass('hide')
                //     .html(errorMessage);
                document.getElementById('alert-danger').innerHTML = errorMessage;
                document.getElementById('alert-danger').classList.remove('hide');

                // Optionally, you can log the error to the console for debugging
                console.error("Stripe Error: ", errorMessage);
            } else {
                var token = response['id'];
                $form.find('input[type=text]').empty();
                $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");
                $form.get(0).submit();
            }
        }


        });
    </script>

@endpush












