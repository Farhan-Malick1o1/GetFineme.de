@extends('layout.app')
@php
    use Stichoza\GoogleTranslate\GoogleTranslate;

    $currentLocale = app()->getLocale();
    $tr = new GoogleTranslate($currentLocale);

    // dd($currentLocale);

@endphp
{{-- @php

    // Initialize mobile number and WhatsApp number variables
    $mobileNumber = $partnerData->mobile ?? null;
    $whatsappNumber = null;

    // Format the mobile number if it exists
    // if ($mobileNumber) {
    //     if (str_starts_with($mobileNumber, '0')) {
    //         $mobileNumber = '+49' . substr($mobileNumber, 1); // Replace 0 with +49
    //     } elseif (!str_starts_with($mobileNumber, '+49')) {
    //         $mobileNumber = '+49' . $mobileNumber; // Prepend +49
    //     }
    //     // Prepare the WhatsApp number by removing '+'
    //     $whatsappNumber = str_replace('+', '', $mobileNumber);
    // }

@endphp --}}
@php
    // Example: $partnerData->mobile = '0612345678', $partnerData->country_code = 'NL'
    $mobileNumber = $partnerData->mobile ?? null;
    $countryCode = $partnerData->country_code ?? 'DE'; // Default to Germany

    // Country code mapping (expand as needed)
    $countryDialCodes = [
        'DE' => '49',
        'AT' => '43',
        'CH' => '41',
        'NL' => '31', // Netherlands
        // Add more as needed
    ];

    // Format mobile number
    if ($mobileNumber) {
        // Remove spaces, dashes, etc.
        $mobileNumber = preg_replace('/\D/', '', $mobileNumber);

        // If number starts with 0, replace with country code
        if (substr($mobileNumber, 0, 1) === '0') {
            $dialCode = $countryDialCodes[$countryCode] ?? '49';
            $mobileNumber = $dialCode . substr($mobileNumber, 1);
        } elseif (substr($mobileNumber, 0, 2) === '00') {
            // Remove leading 00
            $mobileNumber = substr($mobileNumber, 2);
        } elseif (substr($mobileNumber, 0, 1) === '+') {
            // Remove leading +
            $mobileNumber = substr($mobileNumber, 1);
        }
        // Now $mobileNumber is in international format without +
    }
@endphp
@php
    $portfolioImages = $user->portfolio->take(3);
@endphp
@php

    $description = '';
    if (isset($user->partner_info->description) && $user->partner_info->description != null) {
        $description = $user->partner_info->description;
    }

    $partner_city = '';
    if (isset($user->address->city) && $user->address->city != null) {
        $partner_city = $user->address->city;
    }
    $partner_shop_name = '';
    if (isset($user->partner_info->shop_name) && $user->partner_info->shop_name != null) {
        $partner_shop_name = $user->partner_info->shop_name;
    }
    //dd($partner_shop_name);
    $title = $partner_shop_name . ' in ' . $partner_city . ' - FineMe';
    $meta_keywords =
        'Willkommen bei ' .
        $partner_shop_name .
        ' in ' .
        $partner_city .
        '✓ Bewertungen✓Leistungen✓Preise✓Flexible Terminbuchung';
    $meta_description =
        'Willkommen bei ' .
        $partner_shop_name .
        ' in ' .
        $partner_city .
        '  Bewertungen Leistungen Preise Flexible Terminbuchung ' .
        $description;

    $http = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
    $domain = $_SERVER['SERVER_NAME'];
    $url = "$http" . "$domain";

    if (
        $url == 'http://saloon.fineme.de' ||
        $url == 'https://saloon.fineme.de' ||
        $url == 'http://localhost:8000' ||
        $url == 'http://127.0.0.1'
    ) {
        $title;
        $meta_keywords;
    }

    // $part=rtrim($_SERVER['SCRIPT_NAME'],basename($_SERVER['SCRIPT_NAME']));
    // // return "$http"."$domain"."$part";

    // dd($description);
    // dd($partner_city);
    // dd($partner_shop_name);
    // dd($meta_keywords);

@endphp

{{-- @section('meta_title', $title) --}}
@section('meta_keywords', $meta_keywords)
@section('meta_description', $description)

@section('title', $title)

@section('content')

    <link rel="stylesheet" type="text/css" href="{{ asset('admin/fencybox/fancybox.css') }}">

    <div class="mt-md-2 mt-0 partners-shope-wrapper">
        <div class="row px-0 mx-0">
            <!-- customers section   -->
            {{-- <div class="col-12 mb-3 px-0 d-sm-none d-block">
                <div id="carouselExampleInterval" class="carousel slide custom-carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-target="#carouselExampleInterval" data-slide-to="0" class="active"
                            aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-target="#carouselExampleInterval" data-slide-to="1"
                            aria-label="Slide 2"></button>
                        <button type="button" data-target="#carouselExampleInterval" data-slide-to="2"
                            aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('frontend/PartnersPage/pimage1.png') }}" class="d-block w-100"
                                alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('frontend/PartnersPage/pimage2.png') }}" class="d-block w-100"
                                alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('frontend/PartnersPage/pimage3.png') }}" class="d-block w-100"
                                alt="...">
                        </div>
                    </div>
                    <!-- Controls -->
                    <button class="carousel-control-prev" type="button" data-target="#carouselExampleInterval"
                        data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-target="#carouselExampleInterval"
                        data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div> --}}
            <!-- Mobile Carousel -->
            <div class="col-12 mb-3 px-0 d-block d-sm-none">
                <div id="carouselExampleInterval" class="carousel slide custom-carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-target="#carouselExampleInterval" data-slide-to="0" class="active"
                            aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-target="#carouselExampleInterval" data-slide-to="1"
                            aria-label="Slide 2"></button>
                        <button type="button" data-target="#carouselExampleInterval" data-slide-to="2"
                            aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        @foreach ($portfolioImages as $index => $image)
                            <div class="carousel-item @if ($index == 0) active @endif">
                                <img src="{{ asset($image->image ?? getOption('DEFAULT_PORTFOLIO_IMAGE')) }}"
                                    class="d-block w-100" alt="{{ $image->name ?? '' }}" data-toggle="modal"
                                    data-target="#imageGalleryModal" data-index="{{ $index }}">
                            </div>
                        @endforeach
                    </div>
                    <!-- Controls -->
                    <button class="carousel-control-prev" type="button" data-target="#carouselExampleInterval"
                        data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-target="#carouselExampleInterval"
                        data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            <style>
                .custom-carousel .carousel-item img {
                    width: 100%;
                    height: auto;
                    object-fit: cover;
                    /* or 'contain' if you want full visibility */
                }
            </style>
            <!-- Modal -->
            <div class="modal fade" id="imageGalleryModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-fullscreen">
                    <div class="modal-content bg-black text-white text-center">
                        <div class="modal-header border-0">
                            <button type="button" class="btn-close btn-close-white ms-auto" data-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body d-flex align-items-center justify-content-center position-relative">
                            <img id="modalImage" src="" class="img-fluid" style="max-height: 80vh;">
                            <button class="btn btn-dark position-absolute top-50 start-0 translate-middle-y"
                                id="prevBtn">‹</button>
                            <button class="btn btn-dark position-absolute top-50 end-0 translate-middle-y"
                                id="nextBtn">›</button>
                        </div>
                    </div>
                </div>
            </div>




            <style>
                /* Target only the custom-carousel */
                .custom-carousel .carousel-item img {
                    height: 261px;
                }

                .custom-carousel .carousel-control-prev,
                .custom-carousel .carousel-control-next {
                    display: none !important;

                }

                /* .carousel-item.active {
                                                        transition: opacity 1s ease-in-out !important;
                                                    } */
                /* .custom-carousel .carousel-indicators button {
                                                width: 7px;
                                                height: 7px;
                                                border-radius: 50%;
                                                background-color: transparent;
                                                border: 1px solid white;
                                                opacity: 1;
                                                margin: 0 5px;
                                            }

                                            .custom-carousel .carousel-indicators .active {
                                                background-color: white;
                                            } */
                .custom-carousel .carousel-indicators {
                    bottom: 10px;
                    /* or adjust spacing from image bottom */
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 8px;
                    margin: 0;
                }

                .custom-carousel .carousel-indicators button {
                    width: 8px;
                    height: 8px;
                    border-radius: 50%;
                    background-color: transparent;
                    border: 1px solid white;
                    opacity: 1;
                    transition: background-color 0.3s ease;
                    padding: 0;
                    box-sizing: border-box;
                    flex: 0 0 auto;
                }

                .custom-carousel .carousel-indicators .active {
                    background-color: white;
                }
            </style>
            <script>
                // Manually initialize the carousel if needed
                $(document).ready(function() {
                    $('#carouselExampleInterval').carousel({
                        interval: false // Disable auto-slide
                    });
                });
            </script>
        </div>
        <div class="partner_container">
            <div class="row mx-0 px-0">
                <div class="col-12">
                    <div class="d-flex flex-column gap-1">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div>

                                @if ($today_shop_schedule->closed)
                                    <span class="badge badge-danger badge rounded-pill">@lang('Close Today')</span>
                                @else
                                    <span class="badge rounded-pill">Geöffnet</span>
                                    <img src="{{ asset('frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop">
                                    <span class="fs-sm fw-medium">
                                        {{ $today_shop_schedule->open_time }} - {{ $today_shop_schedule->close_time }}
                                    </span>
                                @endif
                            </div>
                            @if ($user->planSubscription != null)
                                <div class="icons d-sm-none d-block">
                                    @if ($user->partner_info->facebook)
                                        <a href="{{ starts_with($user->partner_info->facebook, ['http://', 'https://']) ? $user->partner_info->facebook : 'http://' . $user->partner_info->facebook }}"
                                            target="_blank">
                                            <img src="{{ asset('frontend/PartnersPage/icons/facebook.png') }}"
                                                alt="facebook">
                                        </a>
                                    @endif

                                    @if ($user->partner_info->instagram)
                                        <a href="{{ starts_with($user->partner_info->instagram, ['http://', 'https://']) ? $user->partner_info->instagram : 'http://' . $user->partner_info->instagram }}"
                                            target="_blank">
                                            <img src="{{ asset('frontend/PartnersPage/icons/instagram.png') }}"
                                                alt="instagram">
                                        </a>
                                    @endif

                                    @if ($user->partner_info->tiktok)
                                        <a href="{{ starts_with($user->partner_info->tiktok, ['http://', 'https://']) ? $user->partner_info->tiktok : 'http://' . $user->partner_info->tiktok }}"
                                            target="_blank">
                                            <img src="{{ asset('frontend/PartnersPage/icons/tiktok.png') }}"
                                                alt="tiktok">
                                        </a>
                                    @endif
                                </div>
                            @endif

                        </div>
                        <div class="d-flex gap-1">
                            <h1 class="partner-name m-0">{{ $user->partner_info->shop_name }}</h1>
                            <img src="{{ asset('frontend/PartnersPage/icons/verified.svg') }}" height="20px"
                                width="20px" alt="verified_icon">
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-md-2 gap-1 d-sm-none d-block">
                            <span class="fs-sm fw-medium">
                                @if ($user->partner_info->is_self_service_provider)
                                    <div class="">
                                        <i class="text-primary" style="line-height: 24px;"></i>
                                        <span class="badge badge-danger-soft"
                                            style="font-size:12px; font-weight: 500">@lang('Mobile Worker')</span>
                                    </div>
                                @endif
                            </span>
                            @if ($user->partner_info->is_self_service_provider == 1)
                                @if ($user->partner_info->extra_km_charge_type == 'flat_rate')
                                    <span class="fs-sm fw-medium content-color">
                                        {{-- <img src="{{ asset('frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop"> --}}

                                        {{ $user->partner_info->extra_amount_per_km ?? 0 }} € @lang('Anfahrtpauschale')
                                    </span>
                                @else
                                    <span class="fs-sm fw-medium content-color">
                                        {{ $user->partner_info->no_extra_charge_km ?? 0 }} km kostenfreie Anfahrt
                                    </span>
                                    {{-- <img src="{{ asset('frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop"> --}}
                                    <span class="fs-sm fw-medium content-color">
                                        {{ $user->partner_info->extra_amount_per_km ?? 0 }} € pro extra Km
                                    </span>
                                @endif
                            @endif

                        </div>
                    </div>
                </div>
            </div>
            <!-- Social media section  -->
            <div class="row mx-0 px-0 border-sm-bottom ">
                <div class="col-md-8 d-sm-block d-none">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <span class="fs-sm fw-medium">{{ $user->partner_info->name }}</span>

                            <span class="fs-sm fw-medium">
                                @if ($user->partner_info->is_self_service_provider)
                                    <div class="">
                                        <i class=" text-primary" style="line-height: 24px;"></i>
                                        <span class="badge badge-danger-soft"
                                            style="font-size:10px">@lang('Mobile Worker')</span>
                                    </div>
                                @endif
                            </span>
                            {{-- <img src="{{ asset('frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop"> --}}
                            @if ($user->partner_info->is_self_service_provider == 1)
                                @if ($user->partner_info->extra_km_charge_type == 'flat_rate')
                                    <span class="fs-sm fw-medium">
                                        {{ $user->partner_info->extra_amount_per_km ?? 0 }} € @lang('Anfahrtpauschale')
                                    </span>
                                @else
                                    <span class="fs-sm fw-medium">
                                        {{ $user->partner_info->no_extra_charge_km ?? 0 }} km kostenfreie Anfahrt
                                    </span>
                                    <img src="{{ asset('frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop">
                                    <span class="fs-sm fw-medium">
                                        {{ $user->partner_info->extra_amount_per_km ?? 0 }} € pro extra Km
                                    </span>
                                @endif
                            @endif

                        </div>
                        @if ($user->planSubscription != null)
                            <div class="icons d-sm-none d-block">
                                @if ($user->partner_info->facebook)
                                    <a href="{{ starts_with($user->partner_info->facebook, ['http://', 'https://']) ? $user->partner_info->facebook : 'http://' . $user->partner_info->facebook }}"
                                        target="_blank">
                                        <img src="{{ asset('frontend/PartnersPage/icons/facebook.png') }}"
                                            alt="facebook">
                                    </a>
                                @endif

                                @if ($user->partner_info->instagram)
                                    <a href="{{ starts_with($user->partner_info->instagram, ['http://', 'https://']) ? $user->partner_info->instagram : 'http://' . $user->partner_info->instagram }}"
                                        target="_blank">
                                        <img src="{{ asset('frontend/PartnersPage/icons/instagram.png') }}"
                                            alt="instagram">
                                    </a>
                                @endif

                                @if ($user->partner_info->tiktok)
                                    <a href="{{ starts_with($user->partner_info->tiktok, ['http://', 'https://']) ? $user->partner_info->tiktok : 'http://' . $user->partner_info->tiktok }}"
                                        target="_blank">
                                        <img src="{{ asset('frontend/PartnersPage/icons/tiktok.png') }}" alt="tiktok">
                                    </a>
                                @endif
                            </div>
                        @endif

                    </div>
                </div>
                @php
                    use Illuminate\Support\Str;

                    $whatsappLink = '';
                    $isMobile = false;
                    $mobileNumber = '';
                    $cleanPhone = '';
                    $rawPhone = $partner->phone_number ?? ($partner->user->mobile ?? null);

                    if (!empty($rawPhone)) {
                        // Step 1: Clean number (remove spaces, dashes, parentheses)
                        $cleanPhone = preg_replace('/[\s\-()]/', '', $rawPhone);

                        // Step 2: Normalize to international format
                        if (preg_match('/^0\d+$/', $cleanPhone)) {
                            // Starts with 0 => assume local German, replace with +49
                            $cleanPhone = '+49' . substr($cleanPhone, 1);
                        } elseif (preg_match('/^1\d{6,}$/', $cleanPhone)) {
                            // Starts with 1 (e.g. 152...), assume it's German mobile without prefix
        $cleanPhone = '+49' . $cleanPhone;
    } elseif (!Str::startsWith($cleanPhone, '+')) {
        // Everything else, just prefix +
        $cleanPhone = '+' . $cleanPhone;
    }

    // Step 3: JS-safe number
    $mobileNumber = ltrim($cleanPhone, '+');

    // Step 4: Create WhatsApp link
    $message = __('Hello, I come from FineMe and would like to make an appointment...');
    $whatsappLink =
        "https://web.whatsapp.com/send/?phone={$mobileNumber}&text=" . urlencode($message);

    // Step 5: Match German mobile formats
    $isMobile = preg_match('/^\+49(1[5-7]|16|17|71)\d{7,9}$/', $cleanPhone);
                    }
                @endphp

                <div class="col-md-4">
                    {{-- Desktop --}}
                    <div class="d-none d-sm-flex align-items-center justify-content-center justify-content-md-end gap-1">
                        @if ($mobileNumber && $isMobile)
                            <a href="javascript:void(0);" class="whatsapp-inline" onclick="openWhatsAppChatForPartner()">
                                <img src="{{ asset('frontend/PartnersPage/whats-app-btn.svg') }}" alt="whatsapp">
                            </a>
                        @endif

                        @if (!empty($cleanPhone))
                            <a href="tel:{{ str_replace('+', '', $cleanPhone) }}"
                                onclick="increaseCallCount('{{ $partner->user_id }}')">
                                <img src="{{ asset('frontend/PartnersPage/phone-btn.svg') }}" alt="phone">
                            </a>
                        @endif
                    </div>

                    {{-- Mobile --}}
                    <div class="d-flex d-sm-none align-items-center btnAlignment justify-content-center gap-1">
                        @if ($mobileNumber && $isMobile)
                            <a href="javascript:void(0);" class="whatsapp-inline"
                                onclick="openWhatsAppChatForPartnerMobile()">
                                <img src="{{ asset('frontend/PartnersPage/whats-app-mobile.svg') }}" alt="whatsapp">
                            </a>
                        @endif

                        @if (!empty($cleanPhone))
                            <a href="tel:{{ str_replace('+', '', $cleanPhone) }}"
                                onclick="increaseCallCount('{{ $partner->user_id }}')">
                                <img src="{{ asset('frontend/PartnersPage/phone-btn-mobile.svg') }}" alt="phone">
                            </a>
                        @endif
                    </div>
                    <hr class="d-sm-none mb-5">
                </div>

                <script>
                    function openWhatsAppChatForPartner() {
                        const phoneNumber = "+" + "{{ $mobileNumber }}";
                        const message = "{{ __('Hello, I come from FineMe and would like to make an appointment...') }}";
                        const encodedMessage = encodeURIComponent(message);
                        const isMobile = /iPhone|Android|iPad|iPod/i.test(navigator.userAgent);

                        const url = isMobile ?
                            `https://api.whatsapp.com/send/?phone=${phoneNumber}&text=${encodedMessage}` :
                            `https://web.whatsapp.com/send/?phone=${phoneNumber}&text=${encodedMessage}`;

                        fetch('/increase-whatsapp-count', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                partner_id: '{{ $partner->user_id }}'
                            })
                        });

                        window.open(url, '_blank');
                    }

                    function openWhatsAppChatForPartnerMobile() {
                        openWhatsAppChatForPartner();
                    }

                    function increaseCallCount(partnerId) {
                        fetch('/increase-call-count', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                partner_id: partnerId
                            })
                        });
                    }
                </script>








                {{-- <div class="col-md-8 mt-3 d-sm-block d-none">
                    <img src="{{ asset('frontend/PartnersPage/pimage1.svg') }}" alt="gal-1" width="100%"
                        height="376px" class="br-12 gal-img gallery-thumb" data-index="0">
                </div>
                <div class="col-md-4 px-1 mt-3 d-sm-block d-none">
                    <img src="{{ asset('frontend/PartnersPage/pimage2.svg') }}" alt="" width="100%"
                        height="180px" class="br-12 gal-img gallery-thumb" data-index="1">
                    <img src="{{ asset('frontend/PartnersPage/pimage3.svg') }}" alt="" width="100%"
                        height="180px" class="br-12 gal-img mt-3 gallery-thumb" data-index="2">
                </div> --}}


                <div class="col-md-8 mt-3 d-sm-block d-none">
                    @if (isset($portfolioImages[0]))
                        <img src="{{ asset($portfolioImages[0]->image ?? getOption('DEFAULT_PORTFOLIO_IMAGE')) }}"
                            alt="{{ $portfolioImages[0]->name ?? '' }}" width="100%" height="376px"
                            class="br-12 gal-img gallery-thumb" data-index="0">
                    @endif
                </div>
                <div class="col-md-4 px-1 mt-3 d-sm-block d-none">
                    @if (isset($portfolioImages[1]))
                        <img src="{{ asset($portfolioImages[1]->image ?? getOption('DEFAULT_PORTFOLIO_IMAGE')) }}"
                            alt="{{ $portfolioImages[1]->name ?? '' }}" width="100%" height="180px"
                            class="br-12 gal-img gallery-thumb" data-index="1">
                    @endif
                    @if (isset($portfolioImages[2]))
                        <img src="{{ asset($portfolioImages[2]->image ?? getOption('DEFAULT_PORTFOLIO_IMAGE')) }}"
                            alt="{{ $portfolioImages[2]->name ?? '' }}" width="100%" height="180px"
                            class="br-12 gal-img mt-3 gallery-thumb" data-index="2">
                    @endif
                </div>


                <!-- Thumbnails -->


                <!-- Modal -->
                <div class="modal fade" id="imageGalleryModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-fullscreen">
                        <div class="modal-content bg-black text-white text-center">
                            <div class="modal-header border-0">
                                <button type="button" class="btn-close btn-close-white ms-auto" data-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body d-flex align-items-center justify-content-center position-relative">
                                <img id="modalImage" src="" class="img-fluid" style="max-height: 80vh;">
                                <button class="btn btn-dark position-absolute top-50 start-0 translate-middle-y"
                                    id="prevBtn">‹</button>
                                <button class="btn btn-dark position-absolute top-50 end-0 translate-middle-y"
                                    id="nextBtn">›</button>
                            </div>
                        </div>
                    </div>
                </div>
                <style>
                    #modalImage {
                        width: 100%;
                        height: auto;
                        max-height: 90vh;
                        object-fit: contain;
                    }

                    .btnAlignment {
                        margin-top: 10px;
                        margin-bottom: 15px;
                    }
                </style>
                <script>
                    // Get all portfolio image paths from server
                    const images = @json($user->portfolio->map(fn($img) => asset($img->image ?? getOption('DEFAULT_PORTFOLIO_IMAGE'))));

                    let currentIndex = 0;

                    // Function to open modal with the selected image
                    function openModal(index) {
                        currentIndex = index;
                        document.getElementById('modalImage').src = images[currentIndex];
                        new bootstrap.Modal(document.getElementById('imageGalleryModal')).show();
                    }

                    // Mobile Carousel: Bind click event to carousel images
                    document.querySelectorAll('.carousel-item img').forEach((img, index) => {
                        img.addEventListener('click', function() {
                            openModal(index);
                        });
                    });

                    // Desktop Thumbnails: Bind click event to thumbnail images
                    document.querySelectorAll('.gallery-thumb').forEach((img, index) => {
                        img.addEventListener('click', function() {
                            openModal(index);
                        });
                    });

                    // Navigation buttons for the modal
                    document.getElementById('prevBtn').addEventListener('click', function() {
                        currentIndex = (currentIndex - 1 + images.length) % images.length;
                        document.getElementById('modalImage').src = images[currentIndex];
                    });

                    document.getElementById('nextBtn').addEventListener('click', function() {
                        currentIndex = (currentIndex + 1) % images.length;
                        document.getElementById('modalImage').src = images[currentIndex];
                    });
                </script>




                <style>
                    .modal-fullscreen {
                        width: 100% !important;
                    }

                    .gallery-thumb {
                        cursor: pointer;
                        object-fit: cover;
                        transition: transform 0.3s ease, filter 0.3s ease;
                    }

                    .gallery-thumb:hover {
                        /* transform: scale(1.05); */
                        filter: brightness(1.1);
                    }

                    .modal-body img {
                        max-width: 100%;
                        height: auto;
                    }

                    .btn-dark {
                        font-size: 2rem;
                        padding: 0.5rem 1rem;
                        opacity: 0.7;
                    }
                </style>

                <div class="col-md-12 mx-0 mt-sm-4 mt-0 border-bottom mobile_padding">
                    <h5 class="fw-semibold mb-3 main-heading">Services & Preise</h5>
                    <!-- Badges section  -->
                    {{-- <div class="d-flex overflow-scroll badge-scroll gap-2 mb-3">
                        <span class="badge rounded-filter" onclick="filterSubcategories('')">@lang('All')</span>
                        @foreach ($parent_categories as $cat)
                            <span class="badge rounded-filter"
                                onclick="filterSubcategories('{{ $cat->super_category }}')">{{ $cat->super_category }}</span>
                        @endforeach
                    </div> --}}
                    <div class="d-sm-flex align-items-center desktopView position-relative">
                        <!-- Left Scroll Arrow (Optional) -->
                        <div class="scroll-arrow left-arrow" onclick="scrollBadgeFilter('left')">
                            &#9664;
                        </div>

                        <!-- Scrollable Badge Container -->
                        <div class="d-flex overflow-scroll badge-scroll scroll_shop_view gap-2 my-1" id="badge-filter">
                            <span class="badge rounded-filter active AllServices" onclick="filterSubcategories('')">
                                @lang('All')
                            </span>
                            @foreach ($product_categories as $p_cat => $subcategories)
                                @if ($p_cat)
                                    <span class="badge rounded-filter position-relative progress-field"
                                        onclick="filterSubcategories('{{ $p_cat }}')">
                                        {{ $p_cat }}
                                    </span>
                                @endif
                            @endforeach

                            {{-- @foreach ($Cat as $cat)
                                <span class="badge rounded-filter new-category-badge"
                                    onclick="filterNewSubcategories('{{ $cat->category_name }}', '{{ $cat->id }}', this)"
                                    data-name="{{ $cat->category_name }}" data-id="{{ $cat->id }}"
                                    style="cursor: pointer;">
                                    {{ $cat->category_name }}
                                </span>
                            @endforeach
                            @foreach ($parent_categories as $cat)
                                <span class="badge rounded-filter position-relative progress-field"
                                    onclick="filterSubcategories('{{ $cat->super_category }}')">
                                    {{ $cat->super_category }}
                                </span>
                            @endforeach --}}
                        </div>

                        <!-- Right Scroll Arrow -->
                        <div class="scroll-arrow right-arrow" onclick="scrollBadgeFilter('right')">
                            &#9654;
                        </div>
                    </div>
                    <style>
                        .scroll-arrow {
                            position: absolute;
                            top: 50%;
                            transform: translateY(-50%);
                            background: rgba(255, 255, 255, 0.8);
                            border-radius: 50%;
                            padding: 5px 11px;
                            cursor: pointer;
                            z-index: 10;
                            font-size: 16px;
                            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
                        }

                        .left-arrow {
                            left: -10px;
                        }

                        .right-arrow {
                            right: -10px;
                        }

                        .scroll_shop_view {
                            margin-left: 50px;
                            margin-right: 50px
                        }

                        @media (max-width: 767.98px) {
                            .scroll-arrow {
                                display: none !important;
                            }

                            .scroll_shop_view {
                                margin-left: 0px;
                                margin-right: 0px
                            }
                        }
                    </style>
                    <script>
                        function scrollBadgeFilter(direction) {
                            const container = document.getElementById('badge-filter');
                            const scrollAmount = 100;
                            if (direction === 'right') {
                                container.scrollBy({
                                    left: scrollAmount,
                                    behavior: 'smooth'
                                });
                            } else {
                                container.scrollBy({
                                    left: -scrollAmount,
                                    behavior: 'smooth'
                                });
                            }
                        }
                    </script>
                </div>
            </div>
            <!-- Tabs section  -->
            <div class="row mobile_padding">
                <div class="col-12 d-none d-sm-block">

                    <div class="d-flex flex-column flex-sm-row border-bottom align-items-start my-3 pb-5">
                        <!-- Sidebar Tabs -->
                        {{-- <div class="sidebar-scroll-wrapper">
                            <div class="nav flex-column nav-pills me-3 sidebar-tabs" id="v-pills-tab" role="tablist"
                                aria-orientation="vertical">
                                @foreach ($sub_categories as $index => $cat)
                                    <button class="nav-link subcategory-item {{ $index === 0 ? 'active' : '' }} fs-sm"
                                        id="v-pills-{{ $cat->id }}-tab" data-toggle="pill"
                                        data-target="#v-pills-{{ $cat->id }}" type="button" role="tab"
                                        aria-controls="v-pills-{{ $cat->id }}"
                                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                        data-parent-super-category="{{ $cat->super_category }}"
                                        data-sub-cat-name="{{ $cat->name }}"> <!-- name here -->
                                        {{ $cat->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div> --}}
                        <div class="sidebar-scroll-wrapper d-none d-sm-block">
                            <!-- 🟡 Old Filter Section -->
                            <div id="old-filter-section">
                                <div class="nav flex-column flex-md-column flex-row flex-nowrap sidebar-tabs"
                                    id="v-pills-tab-old" role="tablist" aria-orientation="vertical">
                                    @foreach ($product_categories as $p_cat => $sub_cats)
                                        {{-- <h5>{{ $p_cat }}</h5> --}}
                                        @foreach ($sub_cats as $index => $sub_cat)
                                            <button class="progress-field fw-normal nav-link subcategory-item fs-sm"
                                                id="v-pills-{{ $loop->parent->index }}-{{ $index }}-tab"
                                                data-toggle="pill"
                                                data-target="#v-pills-{{ $loop->parent->index }}-{{ $index }}"
                                                type="button" role="tab"
                                                aria-controls="v-pills-{{ $loop->parent->index }}-{{ $index }}"
                                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                                data-parent-super-category="{{ $p_cat }}"
                                                data-sub-cat-name="{{ $sub_cat }}">
                                                {{ $sub_cat }}
                                            </button>
                                        @endforeach
                                    @endforeach

                                </div>
                            </div>

                            <!-- 🟢 New Filter Section -->
                            <div id="new-filter-section" style="display: none;">
                                <div class="nav flex-column flex-md-column flex-row flex-nowrap sidebar-tabs"
                                    id="v-pills-tab" role="tablist" aria-orientation="vertical">

                                    @foreach ($SubCat as $categorySubCats)
                                        @php $innerIndex = 0; @endphp
                                        @foreach ($categorySubCats as $sub_cat)
                                            <div class="subcategory-group"
                                                data-category-id="{{ $sub_cat->new_category_id }}"
                                                style="display: none;">
                                                <button
                                                    class="progress-field fw-normal nav-link new-subcategory-item fs-sm"
                                                    data-sub-cat-id="{{ $sub_cat->id }}"
                                                    id="v-pills-{{ $sub_cat->id }}-tab" data-toggle="pill"
                                                    data-target="#v-pills-{{ $sub_cat->id }}" type="button"
                                                    role="tab" aria-controls="v-pills-{{ $sub_cat->id }}"
                                                    aria-selected="{{ $innerIndex === 0 ? 'true' : 'false' }}"
                                                    data-parent-super-category="{{ $sub_cat->category_name }}"
                                                    data-sub-cat-name="{{ $sub_cat->sub_category }}">
                                                    {{ $sub_cat->sub_category }}
                                                </button>
                                            </div>
                                            @php $innerIndex++; @endphp
                                        @endforeach
                                    @endforeach

                                </div>
                            </div>
                        </div>

                        {{-- <div class="sidebar-scroll-wrapper d-none d-sm-block">
                            <!-- 🟡 Old Filter Section -->
                            <div id="old-filter-section">
                                <div class="nav flex-column flex-md-column flex-row flex-nowrap sidebar-tabs"
                                    id="v-pills-tab-old" role="tablist" aria-orientation="vertical">
                                    @foreach ($sub_categories as $index => $cat)
                                        <button
                                            class="progress-field fw-normal nav-link subcategory-item {{ $index === 0 ? 'active' : '' }} fs-sm"
                                            id="v-pills-{{ $cat->id }}-tab" data-toggle="pill"
                                            data-target="#v-pills-{{ $cat->id }}" type="button" role="tab"
                                            aria-controls="v-pills-{{ $cat->id }}"
                                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                            data-parent-super-category="{{ $cat->super_category }}"
                                            data-sub-cat-name="{{ $cat->name }}">
                                            {{ $cat->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <!-- 🟢 New Filter Section -->
                            <div id="new-filter-section" style="display: none;">
                                <div class="nav flex-column flex-md-column flex-row flex-nowrap sidebar-tabs"
                                    id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    @foreach ($SubCat as $categorySubCats)
                                        @foreach ($categorySubCats as $sub_cat)
                                            <div class="subcategory-group "
                                                data-category-id="{{ $sub_cat->new_category_id }}"
                                                style="display: none;">
                                                <button
                                                    class="progress-field fw-normal nav-link new-subcategory-item fs-sm"
                                                    data-sub-cat-id="{{ $sub_cat->id }}"
                                                    id="v-pills-{{ $sub_cat->id }}-tab" data-toggle="pill"
                                                    data-target="#v-pills-{{ $sub_cat->id }}" type="button"
                                                    role="tab" aria-controls="v-pills-{{ $sub_cat->id }}"
                                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                                    data-parent-super-category="{{ $sub_cat->category_name }}"
                                                    data-sub-cat-name="{{ $sub_cat->sub_category }}">
                                                    {{ $sub_cat->sub_category }}
                                                </button>
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        </div> --}}

                        <!-- Content Area -->
                        <div class="tab-content flex-grow-1" id="v-pills-tabContent">
                            <!-- Dynamic Content Will Be Loaded Here -->
                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                                aria-labelledby="v-pills-home-tab">

                                <!-- ✅ Add scroll wrapper here -->
                                <div id="resultDivWrapper" class="scrollable-service-list">
                                    <div id="resultDiv" class="service-items flex-wrap">
                                        <!-- Services will be loaded here dynamically -->
                                    </div>
                                </div>

                                <div class="loadMoreText row justify-content-center" style="display: none">
                                    <div class="col-12 col-md-12 text-center">
                                        <a href="javascript:;" class="btn btn-dark ">@lang('Load more')</a>
                                    </div>
                                </div>

                                <div id="review-tab-32" class="row justify-content-center loading" style="display: none">
                                    @for ($i = 0; $i < 4; $i++)
                                        <div class="col-12 col-md-12 mb-2">
                                            <div class="timeline-item">
                                                <div class="animated-background">
                                                    <div class="background-masker header-top"></div>
                                                    <div class="background-masker header-left"></div>
                                                    <div class="background-masker header-right"></div>
                                                    <div class="background-masker header-bottom"></div>
                                                    <div class="background-masker subheader-left"></div>
                                                    <div class="background-masker subheader-right"></div>
                                                    <div class="background-masker subheader-bottom"></div>
                                                    <div class="background-masker content-top"></div>
                                                    <div class="background-masker content-first-end"></div>
                                                    <div class="background-masker content-second-line"></div>
                                                    <div class="background-masker content-second-end"></div>
                                                    <div class="background-masker content-third-line"></div>
                                                    <div class="background-masker content-third-end"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        <style>
                            .rounded-filter.active {
                                background-color: #000;
                                color: #fff;
                            }

                            .sidebar-scroll-wrapper {
                                max-height: 250px;
                                /* Limit the height to 220px */
                                /* overflow-y: auto;          Enable vertical scrolling */
                                overflow-x: hidden;
                                /* Disable horizontal scrolling */
                                width: 35%;
                                /* Set width to auto to adjust dynamically */
                                -ms-overflow-style: none;
                                /* For IE/Edge to hide scrollbar */
                                scrollbar-width: none;
                                /* For Firefox to hide scrollbar */
                            }

                            .sidebar-scroll-wrapper::-webkit-scrollbar {
                                display: none;
                                /* For Chrome/Safari to hide scrollbar */
                            }

                            .sidebar-scroll-wrapper::-webkit-scrollbar {
                                display: none;
                                /* Chrome/Safari */
                            }


                            .scrollable-service-list {
                                max-height: 600px;
                                /* Adjust based on approx height of 4 items */
                                overflow-y: auto;
                                padding-right: 10px;
                            }

                            /* Optional scrollbar styling */
                            .scrollable-service-list::-webkit-scrollbar {
                                width: 6px;
                            }

                            .scrollable-service-list::-webkit-scrollbar-thumb {
                                background-color: rgba(0, 0, 0, 0.1);
                                border-radius: 3px;
                            }
                        </style>

                    </div>

                </div>

                <div class="col-12 d-block d-sm-none">
                    <div class="accordion   my-2" id="serviceAccordion">
                        {{-- new sub categories  --}}
                        <div id="new-filter-section" style="display: none;">
                            <div class="accordion" id="newAccordionSection">
                                @foreach ($SubCat as $categorySubCats)
                                    @foreach ($categorySubCats as $index => $sub_cat)
                                        <div class="accordion-item subcategory-group"
                                            data-category-id="{{ $sub_cat->new_category_id }}" style="display: none;">
                                            <h2 class="accordion-header" id="headingNew{{ $sub_cat->id }}">
                                                <button
                                                    class="accordion-button collapsed px-1 fs-sm fw-medium accordion-subcategory"
                                                    type="button" data-toggle="collapse"
                                                    data-target="#collapse-{{ Str::slug($p_cat) }}-{{ $index }}"
                                                    aria-expanded="false"
                                                    aria-controls="collapse-{{ Str::slug($p_cat) }}-{{ $index }}"
                                                    data-sub-cat-id="{{ $sub_cat }}"
                                                    data-parent-super-category="{{ $p_cat }}"
                                                    data-sub-cat-name="{{ $sub_cat }}">
                                                    {{ $sub_cat }}
                                                </button>

                                            </h2>
                                            <div id="collapseNew{{ $sub_cat->id }}" class="accordion-collapse collapse"
                                                aria-labelledby="headingNew{{ $sub_cat->id }}"
                                                data-parent="#newAccordionSection"
                                                data-sub-cat-id="{{ $sub_cat->sub_category }}"
                                                data-parent-super-category="{{ $sub_cat->category_name }}">
                                                <div id="resultDivAccordion-{{ $sub_cat->id }}"
                                                    class="service-item flex-wrap">
                                                    <!-- Services will be loaded here dynamically -->
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach

                            </div>
                        </div>

                        <style>
                            .accordion-button {
                                transition: transform 0.2s ease-in-out !important;
                                transform: rotate(0deg) !important;
                                /* default: down arrow */
                            }

                            .accordion-button:not(.collapsed)::after {
                                color: #000 !important;
                                /* when open: up arrow */
                                transform: rotate(-360deg) !important;
                                /* when open: up arrow */
                            }
                        </style>

                        {{-- Old sub categories --}}
                        {{-- Generated dynamically from $product_categories --}}
                        @foreach ($product_categories as $p_cat => $sub_cats)
                            @foreach ($sub_cats as $index => $sub_cat)
                                <div class="accordion-item">
                                    <h2 class="accordion-header"
                                        id="heading-{{ Str::slug($p_cat) }}-{{ $index }}">
                                        <button class="accordion-button px-1 fs-sm fw-medium accordion-subcategory"
                                            type="button" data-toggle="collapse"
                                            data-target="#collapse-{{ Str::slug($p_cat) }}-{{ $index }}"
                                            aria-expanded="false"
                                            aria-controls="collapse-{{ Str::slug($p_cat) }}-{{ $index }}"
                                            data-sub-cat-id="{{ $sub_cat }}"
                                            data-parent-super-category="{{ $p_cat }}"
                                            data-sub-cat-name="{{ $sub_cat }}">
                                            {{ $sub_cat }}
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ Str::slug($p_cat) }}-{{ $index }}"
                                        class="accordion-collapse collapse"
                                        aria-labelledby="heading-{{ Str::slug($p_cat) }}-{{ $index }}"
                                        data-parent="#serviceAccordion" data-sub-cat-id="{{ $sub_cat }}"
                                        data-parent-super-category="{{ $p_cat }}">
                                        <div id="resultDivAccordion-{{ Str::slug($p_cat) }}-{{ $index }}"
                                            class="service-item flex-wrap">
                                            <!-- Services will be loaded here dynamically -->
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach

                    </div>
                </div>

            </div>
            {{-- cart start --}}
            @php
                $total_price = 0;
                $productsUserId = 0;
                $cart_items = [];

                $logged_userid = Auth::check() && Auth::user()?->id ? Auth::user()->id : null;

                if ($logged_userid) {
                    if (App\Models\Cart::where('user_id', $logged_userid)->exists()) {
                        $cart = App\Models\Cart::where('user_id', $logged_userid)->first();
                        $partnerId = $cart->partner_id;
                        $cart_items = json_decode($cart->cart_items);

                        if (is_array($cart_items) && count($cart_items) > 0) {
                            foreach ($cart_items as $cart_item) {
                                $product = App\Models\Product::find($cart_item->product_id);
                                if ($product) {
                                    $productsUserId = $product->user_id;
                                    $total_price += (int) $cart_item->price;
                                }
                            }
                        }
                    }
                } else {
                    if (session()->has('cart_items')) {
                        $cart_items = json_decode(session()->get('cart_items'));
                        if (is_array($cart_items) && count($cart_items) > 0) {
                            foreach ($cart_items as $cart_item) {
                                $total_price += (float) $cart_item->price;
                            }
                        }
                    }
                }
            @endphp
            {{-- <div class="row mb-5 mt-5 justify-content-center align-items-center text-center">
                <div class="col-auto">
                    <h1 id="selected_service_name" class="whatsapptextStyle">
                        Ausgewählten : {{ isset($cart_items[0]->name) ? $cart_items[0]->name : 'No service selected' }}
                    </h1>


                </div>
                <div class="col-auto">
                    <a href="javascript:void(0);" class="whatsapp-inline whatsapp-btnImge">
                        <img src="{{ asset('frontend/PartnersPage/w-Button.svg') }}" alt="">
                    </a>
                </div>
            </div> --}}






            <style>
                .whatsapptextStyle {
                    font-weight: 600;
                    font-size: 22px;
                    padding-top: 8px;
                    text-align-last: end;
                    font-family: 'Poppins', sans-serif;
                }

                .whatsapp-inline {
                    float: left;
                    /* margin-left: 50px; */
                }

                .whatsapp-btnImge:hover {
                    filter: brightness(1.1);
                    transform: scale(1.05);
                }
            </style>
            <!-- Furthur Info section  -->
            <div class="row mobile_padding">
                <div class="col-12  border-bottom pb-3">
                    <h4 class="fw-semibold main-heading m-0">Weitere Informationen</h4>
                    <p class="pb-3 m-0 fs-sm content-color">
                        {{ $partner->description }}
                    </p>
                </div>

            </div>
            <!-- Map section starts here  -->
            <div class="row mobile_padding">
                <div class="col-12 mt-3">
                    <h4 class="main-heading m-0 fw-semibold">Standort & Öffnungszeiten</h4>
                    <div class="d-flex align-items-center gap-1">
                        <img src="{{ asset('frontend/PartnersPage/icons/location-dark.png') }}" alt="loc_icon">
                        <span class="fs-xs fw-medium text-muted">
                            {{ $user->partner_info->address }}
                        </span>
                    </div>
                </div>
                {{-- MAP --}}
                <div class="col-12 col-md-6 col-lg-8">
                    <div class="map-containers">
                        <div id="googleMap" data-latitude="{{ $user->partner_info->latitude }}"
                            data-longitude="{{ $user->partner_info->longitude }}">
                        </div>
                    </div>
                </div>
                {{-- OPENING HOURS --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <table class="table table_seo">
                        <tr>
                            <th>Tag</th>
                            <th class="tableData">Öffnungszeiten</th>
                        </tr>
                        @foreach ($schedule_data as $schedule)
                            <tr class="{{ $schedule->closed ? 'text-muted' : '' }}">
                                <td>{{ $tr->translate($schedule->day) }}</td>
                                <td class="tableData">
                                    @if ($schedule->closed)
                                        <span class=""> {{ $tr->translate('Geschlossen') }}</span>
                                    @else
                                        {{ $tr->translate(date('H:i', strtotime($schedule->open_time))) }} -
                                        {{ $tr->translate(date('H:i', strtotime($schedule->close_time))) }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>

            <!-- Imprint section  -->
            <div class="row mobile_padding imprint border-top border-bottom my-4">
                <div class="col-12 py-4">
                    <h4 class="fw-semibold main-heading m-0">Impressum</h4>
                    <p class="content-color fs-sm m-0">{{ $user->partner_info->shop_name }}</p>
                    <p class="content-color fs-sm m-0"> {{ $user->partner_info->address }}</p>
                </div>

            </div>
            <!-- Cards sections start here -->
            <div class="mobile_padding">
                <h4 class="fw-semibold main-heading m-0">Weitere {{ $categoryName ?? 'Dienstleister' }} in der Nähe</h4>
                <div class="barber-scroll-wrapper mt-3">
                    <div class="barber-scroll-container d-flex gap-2 overflow-auto pb-2">
                        @forelse($nearby_salons as $partner)
                            @php
                                if (isset($partner['user_id'])) {
                                    $user_id = $partner['user_id'];
                                } elseif (isset($partner->user_id)) {
                                    $user_id = $partner->user_id;
                                }

                                $image = '';

                                $image_path = asset('assets/logo/fineme_default_logo.png');
                                $today = date('l', strtotime(Carbon\Carbon::today()));
                                if (!isset($seo_partner) || (isset($seo_partner) && $seo_partner != 1)) {
                                    $cover_photo = '';
                                    if (isset($partner['cover_photo'])) {
                                        $cover_photo = $partner['cover_photo'];
                                    } elseif (isset($partner->cover_photo)) {
                                        $cover_photo = $partner->cover_photo;
                                    }

                                    //findout the category
                                    if (isset($cover_photo) && $cover_photo !== null) {
                                        $path = $cover_photo;
                                        $photo_path = base_path() . '/public/' . $path;
                                        //remove domain because of api added domain with path
                                        $photo_path = str_replace(url('/'), '', $photo_path);
                                        if (file_exists($photo_path)) {
                                            $image_path = asset($path);
                                        }
                                    } elseif (isset($user->avatar) && $user->avatar !== null) {
                                        $path = $user->avatar;
                                        $photo_path = base_path() . '/public/' . $path;
                                        //remove domain because of api added domain with path
                                        $photo_path = str_replace(url('/'), '', $photo_path);
                                        if (file_exists($photo_path)) {
                                            $image_path = asset($path);
                                        }
                                    }

                                    if ($image_path == 'https://fineme.de/' || $image_path == 'https://fineme.de') {
                                        $image_path = asset('assets/logo/fineme_default_logo.png');
                                    }
                                } else {
                                    $user = App\Models\SeoNonRegisterPartners::find($user_id);
                                    $distance_m = $partner_distance;
                                    //$distance_m = 1;
                                    if ($distance_m && $distance_m != null) {
                                        $distance_km = round($distance_m / 1000, 2);
                                    }
                                    if (isset($partner['slug'])) {
                                        $slug = $partner['slug'];
                                    } elseif (isset($partner->slug)) {
                                        $slug = $partner->slug;
                                    }
                                }

                            @endphp
                            <div class="barber-cardsa bg-white rounded shadow-sm ml-2">

                                <a href="{{ url('salon/' . $partner->slug) }}" class="text-decoration-none">
                                    <img src="{{ $partner->cover_photo ?? $image_path }}" alt="{{ $image }}"
                                        class="mb-2 card-img" style="">
                                </a>

                                <div class="p-2">
                                    <div class="mb-1">
                                        <span class="badge bg-success badge-custom">Beliebt</span>
                                        <span class="badge btn-outline-light badgeCus badge-custom text-dark">
                                            In deiner Nähe
                                        </span>
                                    </div>
                                    <h6 class="fw-medium fs-sm mt-2 mb-1">{{ $partner->username }}</h6>
                                    <p class="text-muted small mb-1">{{ $partner->address }}</p>
                                    <div class="card-footersa">
                                        <img src="{{ asset('/frontend/PartnersPage/icons/location.png') }}"
                                            alt="location">
                                        <span class="fs-xs fw-medium text-dark">
                                            {{ number_format($partner->distance / 1000, 2) }} km
                                        </span>

                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Keine Barbier-Dienstleister in der Nähe gefunden.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <style>
            .barber-scroll-wrapper {
                position: relative;
            }

            .barber-scroll-container {
                overflow-x: auto !important;
                overflow-y: hidden;
                white-space: nowrap;
                scrollbar-color: #bbb #f5f5f5;
                scrollbar-width: thin;
                padding-bottom: 8px;
                /* Space for scrollbar */
            }

            /* Always show scrollbar for Webkit browsers (Chrome, Safari, Edge) */
            .barber-scroll-container::-webkit-scrollbar {
                height: 8px;
                background: #f5f5f5;
                display: block;
            }

            .barber-scroll-container::-webkit-scrollbar-thumb {
                background: #bbb;
                border-radius: 4px;
            }

            /* Optional: Make sure cards don't wrap */
            .barber-cardsa {
                display: inline-block;
                vertical-align: top;
                min-width: 220px;
                max-width: 240px;
            }
        </style>
        {{-- CART BAR ON BOTTOM WHEN SERVICE IS SELECTED  --}}
        {{-- <div
            class="justify-content-center position-fixed bottom-0 book_btn_section w-100 z-index-1 {{ count($cart_items) > 0 && $logged_userid !== null && $productsUserId !== $logged_userid ? 'book_btn_section_show' : '' }}">
            <div class="col-12 d-flex justify-content-center text-center">
                <p class="border fs-5 m-0 text-muted text-start w-100"
                    style="padding: 15px 10px; background-color: #f4e1b6;">
                    <span id="cartTotalService">{{ count($cart_items) }}</span> @lang('Services')
                    <span class="text-dark font-w-7">
                        {{ App\Models\Setting::getOption('currency') }}
                        <span id="cartTotalPrice">{{ $total_price }}</span>
                    </span>
                </p>
                <a href="{{ url('/cart') }}" class="btn btn-primary fs-5 h-100 m-0 rounded-0 w-50"
                    style="padding: 25px 10px !important;">@lang('Book an appointment')</a>
            </div>
        </div> --}}
        <div
            class="position-fixed bottom-0 w-100 z-index-1 justify-content-center book_btn_section
                {{ count($cart_items) > 0 && $logged_userid !== null && $productsUserId !== $logged_userid ? 'book_btn_section_show' : '' }}">

            <div class="containerCart">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 d-flex flex-column flex-md-row justify-content-between align-items-center text-center gap-3"
                        style="padding: 15px 10px; background-color: #ffffff; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);">

                        <div class="w-100 w-md-50 text-center text-md-start">
                            <h6 id="selected_service_name" class="whatsapptextStyle mb-0">
                                {{ isset($cart_items[0]->name) ? $cart_items[0]->name : 'No service selected' }}
                            </h6>
                        </div>

                        <div class="w-100 w-md-50 text-center text-md-end">
                            <a href="javascript:void(0);" class="whatsapp-inline whatsapp-btnImge whatsapp-btn">
                                <img src="{{ asset('frontend/PartnersPage/w-Button.svg') }}" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <style>
                @media (max-width: 767.98px) {
                    .containerCart {
                        max-width: 100%;
                        padding: 0px 12px;
                        box-sizing: border-box;
                    }

                    .whatsapptextStyle {
                        font-weight: 500;
                        font-size: 18px;
                        padding-top: 8px;
                        text-align-last: center;
                        font-family: 'Poppins', sans-serif;
                    }
                }
            </style>
        </div>

        {{-- cart end --}}
        {{-- <script>
            document.addEventListener("DOMContentLoaded", function() {

                // Cart items from Laravel (make sure `name` and `price` are included in each item)
                const cartItems = @json($cart_items);
                console.log("Cart Items:", cartItems); // Log cartItems to inspect the structure

                // WhatsApp button click
                document.querySelectorAll('.whatsapp-btnImge').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const phoneNumber = "{{ $mobileNumber }}"; // E.g. 4917642277117
                        let message =
                            "Hallo, ich komme von FineMe und möchte folgende Services buchen:\n";

                        if (!cartItems || cartItems.length === 0) {
                            message += "Keine Services ausgewählt.";
                        } else {
                            cartItems.forEach(item => {
                                // Log each item to inspect
                                console.log("Item:", item);

                                // Check if name and price exist, otherwise use defaults
                                const itemName = item.name || 'Unbenannt';
                                const itemPrice = item.price || 0;
                                message += `- ${itemName} (${itemPrice}€)\n`;
                            });
                        }

                        // Properly encode the message
                        const encodedMessage = encodeURIComponent(message);
                        const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;

                        // Open WhatsApp in a new tab
                        window.open(whatsappUrl, "_blank");
                    });
                });

            });
        </script> --}}
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const cartItems = @json($cart_items);
                const phoneNumber = "+" + "{{ $mobileNumber }}".replace(/\D/g,
                    ''); // make sure the phone number contains only digits

                document.querySelectorAll('.whatsapp-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        let message =
                            "{{ __('Hello, I come from FineMe and would like to book the following services:') }}\n";

                        if (!cartItems || cartItems.length === 0) {
                            message += "{{ __('No services selected.') }}";
                        } else {
                            cartItems.forEach(item => {
                                const itemName = item.name || "{{ __('Untitled') }}";
                                const itemPrice = item.price || 0;
                                message += `- ${itemName} (${itemPrice}€)\n`;
                            });
                        }

                        const encodedMessage = encodeURIComponent(message);

                        // WhatsApp API URL (to work with both web and desktop apps)
                        // const whatsappUrl = `https://web.whatsapp.com/send/?phone=${phoneNumber}&text=${encodedMessage}&type=phone_number&app_absent=0`;


                        const isMobile = /iPhone|Android|iPad|iPod/i.test(navigator.userAgent);
                        const whatsappUrl = isMobile ?
                            `https://api.whatsapp.com/send?phone=${phoneNumber}&text=${encodedMessage}&type=phone_number&app_absent=0` :
                            `https://web.whatsapp.com/send?phone=${phoneNumber}&text=${encodedMessage}&type=phone_number&app_absent=0`;

                        // Open in new tab (works on both web and app)
                        window.open(whatsappUrl, "_blank");
                    });
                });
            });
        </script>


    </div>
    <div id="serviceItemModalContent"></div>
@endsection

@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp

@push('script')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $api_key }}&callback=initMap&v=weekly" async>
    </script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        //reviewsBtn
        function copyURL() {
            var dummyInput = document.createElement('input');
            dummyInput.setAttribute('value', window.location.href);
            document.body.appendChild(dummyInput);
            dummyInput.select();
            document.execCommand('copy');
            document.body.removeChild(dummyInput);
            // alert('URL copied to clipboard: ' + window.location.href);
            Toast.fire({
                icon: "success",
                title: "Url copied to clicpboard"
            });
        }

        $(document).on('click', '.reviewsBtn', function() {
            // $('#nav-tab3').click()
            getReviewByAjax()
        });

        $('.reviewLoadMoreBtn').click(function() {
            $(this).hide()
            getReviewByAjax()
        })

        $('#reviewbtnn').click(function() {
            $("qasimr").addClass("active");
            $("qasim").removeClass("active");
        })

        let user_id = "{{ $user->id }}";
        let per_page_review = 6;
        let total_review_page = 1;
        let review_page = 0;

        async function getReviewByAjax() {

            if (total_review_page > review_page) {
                $('.review_loading').show();
                try {
                    review_page++
                    const response = await axios.get("/get/review/ajax?user_id=" + user_id + "&per_page=" +
                        total_review_page +
                        "&page=" + review_page);
                    if (response.data) {
                        total_review_page = response.data.total_page
                        $('.review_loading').hide();
                        if (total_review_page == review_page) {
                            $('.reviewLoadMoreBtn').hide();
                        } else {
                            $('.reviewLoadMoreBtn').show();
                        }
                        if (review_page == 1) {
                            $('#reviewContent').html(response.data.html)

                        } else {
                            $('#reviewContent').append(response.data.html)

                        }
                    }

                } catch (error) {
                    console.error(error.response.data);
                }

            }
        }
    </script>

    <script>
        let map;
        let location_icon = "{{ asset('frontend/images/location.png') }}";
        var longitude = $('#googleMap').data('longitude')
        var latitude = $('#googleMap').data('latitude')
        var myLatlng = {
            lat: parseFloat(latitude),
            lng: parseFloat(longitude)
        }


        function initMap() {
            map = new google.maps.Map(document.getElementById("googleMap"), {
                center: myLatlng,
                zoom: 16,
            });

            const icon = {
                url: location_icon,
                size: new google.maps.Size(100, 80),
                origin: new google.maps.Point(0, 0),
                anchor: new google.maps.Point(17, 34),
                scaledSize: new google.maps.Size("auto", 34),
            };


            var marker = new google.maps.Marker({
                position: myLatlng,
                map: map,
                icon: icon
            });
        }
    </script>

    {{-- Filters based on parent & sub-categories for new partners are working  --}}
    <script>
        let per_page = 4;
        let p_cat = 'all';
        let sub_cat = 'all';
        let total_page = 1;
        let page = 0;

        getAjaxPosts();

        async function getAjaxPosts() {
            if (total_page > page) {
                $('.loading').show();
                try {
                    page++;
                    const response = await axios.get(
                        `/get-ajax/partner-services?user_id=${user_id}&sub_cat=${sub_cat}&p_cat=${p_cat}&per_page=${per_page}&page=${page}`
                    );

                    if (response.data) {
                        $('.totalItem').text(response.data.total);
                        total_page = response.data.total_page;
                        $('.loading').hide();
                        $('.loadMoreText').toggle(total_page > page);

                        if (page === 1) {
                            if (response.data.html.trim() === "") {
                                $('#resultDiv').html('<p class="text-center">Keine Services gefunden</p>');
                            } else {
                                $('#resultDiv').html(response.data.html);
                            }
                        } else {
                            $('#resultDiv').append(response.data.html);
                        }
                    }
                } catch (error) {
                    console.error(error.response?.data || error);
                }
            }
        }

        // Parent Category Click
        $('.service-parent-category').on('click', '.item', function() {
            $('.service-parent-category .item').removeClass('active');
            $(this).addClass('active');

            p_cat = $(this).data('id');
            sub_cat = 'all';
            page = 0;
            getAjaxPosts();

            if (p_cat !== 'all') {
                axios.get(`/category/get-subcategory/${p_cat}`)
                    .then(response => {
                        let html =
                            '<li class="item subcategory-item active border-end" data-sub-cat-name="all"><p class="m-0">@lang('All')</p></li>';
                        response.data.forEach(subCat => {
                            html += `<li class="item border-end subcategory-item" data-sub-cat-name="${subCat.name}" data-parent-super-category="${p_cat}">
                                        <p class="m-0">${subCat.name}</p>
                                     </li>`;
                        });
                        $('.service-sub-category').html(html);
                    })
                    .catch(console.error);
            } else {
                $('.service-sub-category').html('');
            }
        });
        $('#serviceAccordion').on('shown.bs.collapse', async function(e) {
            const collapseDiv = e.target;
            const subCat = collapseDiv.getAttribute('data-sub-cat-id');
            const targetDiv = collapseDiv.querySelector('.service-item');

            // Skip if already loaded
            if (targetDiv.dataset.loaded === "true") return;

            try {
                const response = await axios.get(
                    `/get-ajax/partner-services?user_id=${user_id}&sub_cat=${subCat}&p_cat=all&per_page=4&page=1`
                );

                if (response.data && response.data.html.trim() !== "") {
                    targetDiv.innerHTML = response.data.html;
                } else {
                    targetDiv.innerHTML = `<p class="text-center">Keine Services gefunden</p>`;
                }

                // Mark as loaded
                targetDiv.dataset.loaded = "true";
            } catch (err) {
                console.error(err);
                targetDiv.innerHTML = `<p class="text-danger text-center">Fehler beim Laden der Services</p>`;
            }
        });

        // Subcategory click
        $('.subcategory-item').on('click', function() {
            $('.subcategory-item').removeClass('active');
            $(this).addClass('active');

            sub_cat = $(this).data('sub-cat-name'); // This sends sub_cat name
            console.log(sub_cat);
            page = 0;
            getAjaxPosts();
        });

        // Subcategory filter from badges

        function filterSubcategories(superCategory) {
            document.querySelectorAll('.rounded-filter').forEach(el => el.classList.remove('active'));
            event.target.classList.add('active');

            // 🟢 Hide NEW subcategories (both desktop + mobile)
            document.querySelectorAll('#new-filter-section, #mobile-new-filter-section').forEach(el => {
                el.style.display = 'none';
            });

            // 🟡 Show OLD subcategories (both desktop + mobile)
            document.querySelectorAll('#old-filter-section, #mobile-old-filter-section').forEach(el => {
                el.style.display = 'block';
            });

            if (superCategory === '') {
                showAllSubcategories();
                showAllAccordionSubcategories();
            } else {
                showSubcategories(superCategory);
                showAccordionSubcategories(superCategory);
            }

            p_cat = superCategory;
            sub_cat = 'all';
            page = 0;
            getAjaxPosts();
        }

        function filterNewSubcategories(categoryName, categoryId, clickedElement) {
            p_cat = categoryName; // ✅ Use name instead of ID
            sub_cat = 'all';
            page = 0;
            document.querySelectorAll('.AllServices').forEach(el => el.classList.remove('active'));
            if (event) event.target.classList.add('active');
            // Toggle active class on badges
            document.querySelectorAll('.new-category-badge').forEach(el => el.classList.remove('active'));
            clickedElement.classList.add('active');

            // Hide old subcategories
            document.querySelectorAll('#old-filter-section, .rounded-filter-mobile').forEach(el => {
                el.style.display = 'none';
            });

            // Show new subcategories
            document.querySelectorAll('#new-filter-section, .rounded-filter-mobile').forEach(el => {
                el.style.display = 'block';
            });

            // Hide all new subcategories first
            document.querySelectorAll('.subcategory-group, .mobile-subcategory-group').forEach(el => {
                el.style.display = 'none';
            });

            // Show only selected category's subcategories (filtered by category ID)
            document.querySelectorAll('[data-category-id="' + categoryId + '"]').forEach(el => {
                el.style.display = 'block';
            });

            getAjaxPosts();
        }

        // When a new subcategory is clicked
        document.addEventListener('click', function(e) {
            const button = e.target.closest('.new-subcategory-item');
            if (button) {
                document.querySelectorAll('.new-subcategory-item').forEach(el => el.classList.remove('active'));
                button.classList.add('active');

                sub_cat = button.dataset.subCatName;
                page = 0;

                getAjaxPosts();
            }
        });

        function filterMobileSubcategory(subCategory, event) {
            document.querySelectorAll('.rounded-filter').forEach(el => el.classList.remove('active'));
            if (event) {
                event.target.classList.add('active');
            }
            // Set the subcategory variable instead of the parent category.
            sub_cat = subCategory;
            page = 0;
            getAjaxPosts();
        }

        function showAccordionSubcategories(superCategory) {
            document.querySelectorAll('.accordion-collapse').forEach(item => {
                item.closest('.accordion-item').style.display = 'none';
            });

            document.querySelectorAll(`.accordion-collapse[data-parent-super-category="${superCategory}"]`).forEach(
                item => {
                    item.closest('.accordion-item').style.display = 'block';
                });
        }

        function showAllAccordionSubcategories() {
            document.querySelectorAll('.accordion-collapse').forEach(item => {
                item.closest('.accordion-item').style.display = 'block';
            });
        }

        function showSubcategories(superCategory) {
            document.querySelectorAll('.subcategory-item').forEach(item => {
                item.style.display = 'none';
            });

            document.querySelectorAll(`.subcategory-item[data-parent-super-category="${superCategory}"]`).forEach(item => {
                item.style.display = 'block';
            });
        }

        function showAllSubcategories() {
            document.querySelectorAll('.subcategory-item').forEach(item => {
                item.style.display = 'block';
            });
        }

        // Load More
        $(window).scroll(function() {
            if (total_page > page && $(window).scrollTop() + $(window).height() >= $(document).height() - 1080) {
                getAjaxPosts();
            }
        });

        $('.loadMoreText').click(function() {
            $(this).hide();
            getAjaxPosts();
        });
    </script>



    {{-- cart js start --}}
    {{-- <script>
        $(document).ready(function() {
            let partner_id = "{{ $user->partner_info->id }}"
            let required_clear_cart = "{{ $required_clear_cart }}"

            $('body').on('click', '.add_cart_btn', function() {
                if (required_clear_cart) {
                    Swal.fire({
                        title: "{{ __('Cart Alert') }}",
                        text: "{{ __('You can not booking from two different salons in a single appoinment. Do you want to empty cart and add a new booking? or keep your current booking.') }}",
                        icon: "warning",
                        showCancelButton: !0,
                        buttonsStyling: !1,
                        confirmButtonText: "{{ __('Clear Cart') }}",
                        cancelButtonText: " {{ __('Keep Current') }}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-danger",
                            cancelButton: "btn fw-bold btn-active-light-primary"
                        }
                    }).then((function(o) {
                        if (o.value) { //if agree
                            $.ajax({
                                type: "GET",
                                url: "{{ url('cart/clear') }}",
                                data: {},
                                success: function(res) {
                                    if (res.success) {
                                        Swal.fire({
                                            text: res.message,
                                            icon: "success",
                                            buttonsStyling: !1,
                                            confirmButtonText: " {{ __('Ok, got it!') }}",
                                            customClass: {
                                                confirmButton: "btn fw-bold btn-primary"
                                            }
                                        }).then((function() {
                                            //success
                                            location.reload();
                                        }))
                                    }
                                }
                            });

                        }

                    })) //swal end
                } else { //add to cart

                    $(this).removeClass('btn-outline-primary')
                    $(this).addClass('badge-success-soft')
                    $(this).text('{{ __('Selected') }}')
                    $(this).removeClass('add_cart_btn')
                    $(this).addClass('remove_cart_item')

                    let product_id = $(this).data('id')
                    let price = $(this).data('price')

                    let total_products = $('#cartTotalService').text()
                    let total_price = $('#cartTotalPrice').text()

                    total_price = parseFloat(total_price) + parseFloat(price)
                    $('#cartTotalService').text(parseInt(total_products) + 1)
                    $('#cartTotalPrice').text(total_price)
                    $('.book_btn_section').addClass('book_btn_section_show')
                    //send backend save request
                    axios.post('/cart/save', {
                            product_id: product_id,
                            partner_id: partner_id,
                        })
                        .then(function(response) {
                            // console.log(response);
                            if (!response.data.success) {
                                Swal.fire({
                                    icon: 'error',
                                    title: "{{ __('Cart Alert') }}",
                                    text: response.data.message,
                                })
                            } //end if

                        })
                        .catch(function(error) {
                            console.log(error);
                        });

                    //send backend save request
                }

            })

            $('body').on('click', '.remove_cart_item', function() {

                $(this).addClass('btn-outline-primary')
                $(this).text('{{ __('Choose') }}')
                $(this).removeClass('badge-success-soft')
                $(this).removeClass('remove_cart_item')
                $(this).addClass('add_cart_btn')

                let product_id = $(this).data('id')
                let price = $(this).data('price')

                let total_products = $('#cartTotalService').text()
                let total_price = $('#cartTotalPrice').text()

                total_price = parseFloat(total_price) - parseFloat(price)
                total_products = parseInt(total_products) - 1;

                if (total_products == 0) {
                    $('.book_btn_section').removeClass('book_btn_section_show')
                } else {
                    $('.book_btn_section').addClass('book_btn_section_show')
                }

                $('#cartTotalService').text(total_products)
                $('#cartTotalPrice').text(total_price)


                //send backend save request
                axios.post('/cart/save', {
                        product_id: product_id,
                        remove_cart: true,
                    })
                    .then(function(response) {
                        console.log(response);
                    })
                    .catch(function(error) {
                        console.log(error);
                    });
                // location.reload();

                //send backend save request
            })
        })
    </script> --}}
    {{-- cart js end --}}

    <script>
        $(document).ready(function() {
            let partner_id = "{{ $user->partner_info->id }}";
            let required_clear_cart = "{{ $required_clear_cart }}";

            $('body').on('click', '.add_cart_btn', function() {
                let serviceName = $(this).data('name');

                if (required_clear_cart) {
                    Swal.fire({
                        title: "{{ __('Cart Alert') }}",
                        text: "{{ __('You can not booking from two different salons in a single appoinment. Do you want to empty cart and add a new booking? or keep your current booking.') }}",
                        icon: "warning",
                        showCancelButton: true,
                        buttonsStyling: false,
                        confirmButtonText: "{{ __('Clear Cart') }}",
                        cancelButtonText: "{{ __('Keep Current') }}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-danger",
                            cancelButton: "btn fw-bold btn-active-light-primary"
                        }
                    }).then((result) => {
                        if (result.value) {
                            $.ajax({
                                type: "GET",
                                url: "{{ url('cart/clear') }}",
                                success: function(res) {
                                    if (res.success) {
                                        Swal.fire({
                                            text: res.message,
                                            icon: "success",
                                            buttonsStyling: false,
                                            confirmButtonText: "{{ __('Ok, got it!') }}",
                                            customClass: {
                                                confirmButton: "btn fw-bold btn-primary"
                                            }
                                        }).then(() => {
                                            location.reload();
                                        });
                                    }
                                }
                            });
                        }
                    });
                } else {
                    // UI Update
                    $(this).removeClass('btn-outline-primary')
                        .addClass('badge-success-soft remove_cart_item')
                        .removeClass('add_cart_btn')
                        .text('{{ __('Selected') }}');

                    let product_id = $(this).data('id');
                    let price = $(this).data('price');

                    let total_products = $('#cartTotalService').text();
                    let total_price = $('#cartTotalPrice').text();

                    total_price = parseFloat(total_price) + parseFloat(price);
                    $('#cartTotalService').text(parseInt(total_products) + 1);
                    $('#cartTotalPrice').text(total_price);
                    $('.book_btn_section').addClass('book_btn_section_show');

                    // 🟢 Update Selected Service Name
                    $('#selected_service_name').text(serviceName);

                    // Backend call
                    axios.post('/cart/save', {
                            product_id: product_id,
                            partner_id: partner_id,
                        })
                        .then(function(response) {
                            if (!response.data.success) {
                                Swal.fire({
                                    icon: 'error',
                                    title: "{{ __('Cart Alert') }}",
                                    text: response.data.message,
                                });
                            }
                            // location.reload();

                        })
                        .catch(function(error) {
                            console.log(error);
                        });
                }
            });

            $('body').on('click', '.remove_cart_item', function() {
                let product_id = $(this).data('id');
                let price = $(this).data('price');

                // Reset button appearance
                $(this).addClass('btn-outline-primary')
                    .removeClass('badge-success-soft remove_cart_item')
                    .addClass('add_cart_btn')
                    .text('{{ __('auswählen') }}');

                let total_products = $('#cartTotalService').text();
                let total_price = $('#cartTotalPrice').text();

                total_price = parseFloat(total_price) - parseFloat(price);
                total_products = parseInt(total_products) - 1;

                $('#cartTotalService').text(total_products);
                $('#cartTotalPrice').text(total_price);

                // 🔁 Update selected service name
                if (total_products === 0) {
                    $('.book_btn_section').removeClass('book_btn_section_show');
                    $('#selected_service_name').text('Ausgewählten : No service selected');
                } else {
                    // Get the first remaining selected service's name
                    let remainingSelected = $('.remove_cart_item').first();
                    let newName = remainingSelected.data('name');

                    // If no name is found, set "No service selected"
                    if (!newName) {
                        newName = 'No service selected';
                    }

                    $('#selected_service_name').text('Ausgewählten : ' + newName);
                }

                // Backend call
                axios.post('/cart/save', {
                        product_id: product_id,
                        remove_cart: true,
                    })
                    .then(function(response) {
                        console.log(response);
                    })
                    .catch(function(error) {
                        console.log(error);
                    });
            });

        });
    </script>


    <script>
        $('#resultDiv').on('click', '.showServiceDetails', function() {
            var item_id = $(this).data('id')

            axios.get("{{ url('/get-ajax/partner-service-details') }}" + "/" + item_id)
                .then(function(response) {
                    $('#serviceItemModalContent').html(response.data.html)
                    $('#serviceItemModal').modal('show')

                })
                .catch(function(error) {
                    console.log(error);
                });
        })
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.shop_carousel').on('init', function(event, slick) {
                $('.hide-until-loaded').removeClass('hide-until-loaded').addClass('show-on-load');
            });
            $('.shop_carousel').slick({
                dots: true,
                infinite: false,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 1,
                responsive: [

                    {
                        breakpoint: 1025,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                            infinite: true,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 800,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                    },

                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                    // You can unslick at a given breakpoint now by adding:
                    // settings: "unslick"
                    // instead of a settings object
                ]
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.popup-gallery').magnificPopup({
                delegate: 'a',
                type: 'image',

                mainClass: 'mfp-with-zoom', // this class is for CSS animation below

                zoom: {
                    enabled: true, // By default it's false, so don't forget to enable it

                    duration: 300, // duration of the effect, in milliseconds
                    easing: 'ease-in-out', // CSS transition easing function

                    // The "opener" function should return the element from which popup will be zoomed in
                    // and to which popup will be scaled down
                    // By defailt it looks for an image tag:
                    opener: function(openerElement) {
                        // openerElement is the element on which popup was initialized, in this case its <a> tag
                        // you don't need to add "opener" option if this code matches your needs, it's defailt one.
                        return openerElement.is('img') ? openerElement : openerElement.find('img');
                    }
                }

            });


            $('#favouritee').on('click', function() {
                var user_id = $(this).attr("data-id");
                // var login_user_id = {{ Auth::check() ? auth()->user()->id : null }};
                var data = {
                    _token: '{{ csrf_token() }}', // Include the CSRF token
                    // liker_id: login_user_id,
                    partner_id: user_id
                };
                // Make the Ajax request using jQuery
                $.ajax({
                    url: "{{ route('save.is_favourite') }}", // Use the route name defined in the web.php file
                    type: 'POST',
                    data: data,
                    success: function(response) {

                        // Handle the successful response
                        console.log(response);

                        if (response) {
                            if ($("#favouritee").hasClass("btn-primary")) {
                                $("#favouritee").removeClass("btn-primary");
                                $("#favouritee").addClass("text-primary");
                            } else {
                                $("#favouritee").addClass("btn-primary");
                                $("#favouritee").removeClass("text-primary");
                            }
                        }
                    },
                    error: function(xhr) {
                        // Handle the error
                        window.location.href = '{{ route('user.login') }}';
                        // console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>

    <script src="{{ asset('admin/fencybox/fancybox.umd.js') }}"></script>
    <script type="text/javascript">
        Fancybox.bind("#shop_carousel_wrapper a", {});
    </script>
@endpush
