@extends('layout.empty_layout')
@section('title', __('Settings'))
@section('content')
    <div class="verification-page">
        <div class="fixed-header">
            <div class="logo">
                <img src="{{ asset(getOption('logo')) }}" alt="logo" height="40px">
            </div>
            <div class="right-menu">
                <button class="border border-primary btn btn-outline-primary rounded tawk-toggle">@lang('Questions')?</button>
                <a href="{{ url('partner/dashboard') }}" id="exitButton" class="border border-primary btn btn-outline-primary rounded">@lang('Exit')</a>
            </div>
        </div>

        {{-- content start --}}
        <div class="main-content container">
            {{-- welcome page start  --}}
            <div class="row" style="--bs-gutter-x: none;">
                <div class="col-md-6">
                    <h1 class="big-heading">@lang('It’s easy to get started on FineMe')</h1>
                </div>
                <div class="col-md-6 stepper stepper-pills stepper-column" id="kt_create_account_stepper">

                    <!--begin::Nav-->
                    <div class="stepper-nav">
                        <!--begin::Step 1-->
                        <div class="stepper-item {{ Auth::user()->is_verified_partner != 3 ? 'current' : '' }}"
                            data-kt-stepper-element="nav">
                            <!--begin::Line-->
                            <div class="stepper-line w-40px"></div>
                            <!--end::Line-->
                            <!--begin::Icon-->
                            <div class="stepper-icon w-40px h-40px">
                                <i class="stepper-check fas fa-check"></i>
                                <span class="stepper-number">1</span>
                            </div>
                            <!--end::Icon-->
                            <!--begin::Label-->
                            <div class="stepper-label">
                                <h3 class="stepper-title">@lang('Account Type')</h3>
                                <div class="stepper-desc fw-bold">@lang('Setup Your Account Details')</div>
                            </div>

                            <!--end::Label-->
                        </div>
                        <!--end::Step 1-->
                        <!--begin::Step 2-->
                        <div class="stepper-item" data-kt-stepper-element="nav">
                            <!--begin::Line-->
                            <div class="stepper-line w-40px"></div>
                            <!--end::Line-->
                            <!--begin::Icon-->
                            <div class="stepper-icon w-40px h-40px">
                                <i class="stepper-check fas fa-check"></i>
                                <span class="stepper-number">2</span>
                            </div>
                            <!--end::Icon-->
                            <!--begin::Label-->
                            <div class="stepper-label">
                                <h3 class="stepper-title">@lang('Account Settings')</h3>
                                <div class="stepper-desc fw-bold">@lang('Setup Your Account Settings')</div>
                            </div>
                            <!--end::Label-->
                        </div>
                        <!--end::Step 2-->
                        <!--begin::Step 3-->
                        <div class="stepper-item" data-kt-stepper-element="nav">
                            <!--begin::Line-->
                            <div class="stepper-line w-40px"></div>
                            <!--end::Line-->
                            <!--begin::Icon-->
                            <div class="stepper-icon w-40px h-40px">
                                <i class="stepper-check fas fa-check"></i>
                                <span class="stepper-number">3</span>
                            </div>
                            <!--end::Icon-->
                            <!--begin::Label-->
                            <div class="stepper-label">
                                <h3 class="stepper-title">@lang('Business Info')</h3>
                                <div class="stepper-desc fw-bold">@lang('Your Business Related Info')</div>
                            </div>
                            <!--end::Label-->
                        </div>
                        <!--end::Step 3-->
                        <!--begin::Step 4-->
                        <div class="stepper-item" data-kt-stepper-element="nav">
                            <!--begin::Line-->
                            <div class="stepper-line w-40px"></div>
                            <!--end::Line-->
                            <!--begin::Icon-->
                            <div class="stepper-icon w-40px h-40px">
                                <i class="stepper-check fas fa-check"></i>
                                <span class="stepper-number">4</span>
                            </div>
                            <!--end::Icon-->
                            <!--begin::Label-->
                            <div class="stepper-label">
                                <h3 class="stepper-title">@lang('Address')</h3>
                                <div class="stepper-desc fw-bold">@lang('Set Your Current Location')</div>
                            </div>
                            <!--end::Label-->
                        </div>
                        <!--end::Step 4-->
                        <!--begin::Step 5-->
                        <div class="stepper-item {{ Auth::user()->is_verified_partner == 3 ? 'current' : '' }}"
                            data-kt-stepper-element="nav">
                            <!--begin::Line-->
                            <div class="stepper-line w-40px"></div>
                            <!--end::Line-->
                            <!--begin::Icon-->
                            <div class="stepper-icon w-40px h-40px">
                                <i class="stepper-check fas fa-check"></i>
                                <span class="stepper-number">5</span>
                            </div>
                            <!--end::Icon-->
                            <!--begin::Label-->
                            <div class="stepper-label">
                                <h3 class="stepper-title">@lang('Completed')</h3>
                                <div class="stepper-desc fw-bold">@lang('Woah, we are here')</div>
                            </div>
                            <!--end::Label-->
                        </div>
                        <!--end::Step 5-->
                    </div>
                    <!--end::Nav-->

                </div>
            </div>
            {{-- welcome page end  --}}
        </div>
        {{-- content end --}}

        {{-- footer start --}}
        <div class="footer">
            <div class="progressbars">
                <div class="kk-progress">
                    <div class="progress-bar" role="progressbar" style="width: 12.5%;" aria-valuenow="25" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="kk-progress">
                    <div class="progress-bar" role="progressbar" style="width: 12.5%;" aria-valuenow="25" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="kk-progress">
                    <div class="progress-bar" role="progressbar" style="width: 12.5%;" aria-valuenow="25" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="kk-progress">
                    <div class="progress-bar" role="progressbar" style="width: 12.5%;" aria-valuenow="25" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="kk-progress">
                    <div class="progress-bar" role="progressbar" style="width: 12.5%;" aria-valuenow="25" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="kk-progress">
                    <div class="progress-bar" role="progressbar" style="width: 12.5%;" aria-valuenow="25" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="kk-progress">
                    <div class="progress-bar" role="progressbar" style="width: 12.5%;" aria-valuenow="25" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <div class="kk-progress">
                    <div class="progress-bar" role="progressbar" style="width: 12.5%;" aria-valuenow="25" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>

            </div>
            <div class="actions">
                <div></div>
                <a href="{{ url('partner/account-verification?step=form') }}" class="btn btn-primary">@lang('Get started')</a>
            </div>
        </div>
        {{-- footer  end --}}



    </div>
    <!--end::Container-->
@endsection


@push('script')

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

    window.Tawk_API = window.Tawk_API || {};
    window.Tawk_LoadStart = new Date();

    document.querySelector('.tawk-toggle').addEventListener('click', function() {
        Tawk_API.setAttributes({
            name: '{{ @Auth::user()->name }}',
            email: '{{ @Auth::user()->email }}',
            phone: '{{ @Auth::user()->mobile }}',
            hash: '{{ @Auth::user()->email }}',
        }, function(error) {});

        Tawk_API.maximize(); // Open the Tawk.to chat widget
    });

    // Wait until the Tawk.to widget is loaded, then hide it by default
    var Tawk_API = Tawk_API || {};
    Tawk_API.onLoad = function() {
        Tawk_API.hideWidget();
    };
</script>


<!-- CSS -->
<style>
    .actions {
        /* margin-right: 150px */
        /* position: fixed; */
        /* bottom: 20px;
        left: 20px; */
        /* z-index: 9999; */
    }
</style>
@endpush
