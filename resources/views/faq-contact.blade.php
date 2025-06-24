@extends('layout.app')
@section('title', __('faq-contact'))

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

@section('content')
<section id="faq-contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-sm-12">
                <div class="faq_title mb-5">
                    <h1 class="font-w-5 fs-3">@lang('FAQ - Frequently Asked Questions')</h1>
                    <p>@lang('Please check our FAQs first before contacting us')</p>
                </div>
                <div class="faq_content col-11">
                    <div id="accordion" class="accordion">
                        @foreach ($faqs as $key => $faq)
                            <div class="card border-0 mb-5">
                                <div class="card-header border mb-0 bg-primary">
                                    <a href="#collapse{{ $key }}"
                                       class="text-light text-decoration-none"
                                       data-toggle="collapse"
                                       data-parent="#accordion"
                                       aria-expanded="true">
                                        <h6>@lang($faq->question)</h6>
                                    </a>
                                </div>
                                <div id="collapse{{ $key }}" class="collapse" data-parent="#accordion">
                                    <div class="card-body text-muted">@lang($faq->answer)</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="contact_us mb-5">
                    <h1 class="font-w-5 fs-3">@lang('Contact us')</h1>
                </div>
                <div class="contact_name_email col-11">
                    <div id="accordion" class="accordion">
                        <div class="card border-0 mb-5">
                            <div class="card-header border mb-0 bg-primary">
                                <a class="text-light text-decoration-none" data-toggle="collapse"
                                   data-parent="#accordion" href="#email_add">
                                    <h6>@lang('Our email address')</h6>
                                </a>
                            </div>
                            <div id="email_add" class="collapse" data-parent="#accordion">
                                <div class="card-body text-muted">
                                    @lang('You can also contact us at any time by email'): <br>
                                    <span class="font-w-7 fs-5 text-black">{{ getOption('contact_email') }}</span> <br>
                                    @lang('You will usually receive a response within 24 hours')
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 mb-5">
                            <div class="card-header border mb-0 bg-primary">
                                <a class="text-light text-decoration-none" data-toggle="collapse"
                                   data-parent="#accordion" href="#contact_add">
                                    <h6>@lang('Our contact address')</h6>
                                </a>
                            </div>
                            <div id="contact_add" class="collapse" data-parent="#accordion">
                                <div class="card-body text-muted">
                                    <span class="font-w-7 fs-5 text-black">{{ getOption('contact_address') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12">
                <div class="container">
                    <h1 class="font-w-5 fs-3">@lang('Contact Form')</h1>
                    <div class="row justify-content-center text-center">
                        <div class="">
                            {{-- @include('includes.alerts') --}}
                            @if ($errors->any())
                                <div class="bg-danger text-white kk-toast mb-3" data-animation="delay" data-autohide="true" role="alert"
                                    aria-live="assertive" aria-atomic="true">
                                    <div class="fs-6 fw-bolder toast-body relative">
                                        @foreach ($errors->all() as $error)
                                            <li class="m-0" style="color:#fff">
                                                {!! $error !!}
                                            </li>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            @if ($message = Session::get('success'))
                                {{-- {{ dd($message) }} --}}
                                <div class="bg-success text-white kk-toast  mb-3" data-animation="delay" data-autohide="true" role="alert"
                                    aria-live="assertive" aria-atomic="true">
                                    <div class="fs-6 fw-bolder toast-body relative">
                                        {{-- <img src="{{ asset(getOption('favicon')) }}" style="height: 20px;position: absolute;left: 15px;"> --}}
                                        <p class="m-0" style="color:#fff">{!! $message !!}</p>
                                    </div>
                                </div>
                            @endif


                            <form id="contact-form" class="row" method="post"
                                  action="{{ url('faq-contact/contact-form-save') }}">
                                @csrf
                                <div class="messages"></div>
                                <div class="form-group col-md-12">
                                    <input id="form_name" type="text" name="name" class="form-control"
                                           placeholder="{{ __('Full Name') }}" required="required"
                                           data-error="Name is required.">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="form-group col-md-12">
                                    <input id="form_email" type="email" name="email" class="form-control"
                                           placeholder="{{ __('Your Email') }}" required="required"
                                           data-error="Valid email is required.">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="form-group col-md-12">
                                    <input id="form_phone" type="tel" name="phone" class="form-control"
                                           placeholder="{{ __('Phone Number') }}" required="required"
                                           data-error="Phone is required">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="form-group col-md-6">
                                    <select class="form-control" name="service">
                                        <option>- @lang('Select Service')</option>
                                        @foreach ($services as $service)
                                            <option value="{{ $service->name }}">{{ __($service->name) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <input id="form_subject" type="text" name="subject" class="form-control"
                                           placeholder="{{ __('Subject') }}" required="required"
                                           data-error="Subject is required">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="form-group col-md-12">
                                    <textarea id="form_message" name="message" class="form-control"
                                              placeholder="{{ __('Message') }}" rows="4"
                                              required="required" data-error="Please, leave us a message."
                                              style="height: 221px;"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>

                                @php
                                    $http = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
                                    $domain = $_SERVER['SERVER_NAME'];
                                    //$url = "$http" . "$domain";
                                    $url='aa';
                                    //dd($url);
                                @endphp

                                @if ($url == 'http://localhost:8000' || $url == 'http://127.0.0.1' || $url == 'http://127.0.0.1:8000')
                                    <div class="form-group col-md-12">
                                        <div class="g-recaptcha"
                                             data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY','6LfT5c0pAAAAAGPT1C3zYPkkL8iZhuwacCxQj19J') }}"></div>
                                        @if ($errors->has('g-recaptcha-response'))
                                            <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="form-row my-2">
                                    <div class="col-12">
                                        <div class="slidercaptcha card">
                                            <div class="card-header">
                                                <span>@lang('Verify') !</span>
                                            </div>
                                            <div class="card-body">
                                                <div id="captcha"></div>
                                                <input type="hidden" name="slider_captcha_verified" id="slider_captcha_verified" value="0">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 text-center mt-4">
                                    <button class="btn btn-primary w-100" id="submit-button" disabled>
                                        <span>@lang('Send Message')</span>
                                    </button>
                                    {{-- <button class="btn btn-primary w-100" disabled>
                                        <span>@lang('Send Message')</span>
                                    </button> --}}
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('script')
<script src="{{ url('lib/longbow.slidercaptcha.js') }}"></script>
<script>
    var captcha = sliderCaptcha({
        id: 'captcha',
        onSuccess: function () {
            document.getElementById('slider_captcha_verified').value = '1';
            document.getElementById('submit-button').disabled = false;
        },
        onFail: function () {
            document.getElementById('slider_captcha_verified').value = '0';
            document.getElementById('submit-button').disabled = true;
        }
    });
</script>
<script src='https://www.google.com/recaptcha/api.js'></script>
@endpush
