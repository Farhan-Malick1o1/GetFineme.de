@extends('layout.app')
@php
    $title;
    $meta_description;
    // dd($title , $meta_description);
@endphp

@section('title', $title)
@section('meta_description', $meta_description)

{{-- @section('meta_title', $title) --}}

@php
    // dd($title);
@endphp

{{-- @section('title', $title) --}}

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    {{--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/tomickigrzegorz/autocomplete@1.8.6/dist/css/autocomplete.min.css"/> --}}

    <div class="containers mt-3">
        <!-- first section start here  -->
        <div class="row px-0 mx-0">
            <div class="col-12 border-bottom pb-3">
                <div class="d-none d-sm-flex flex-column align-items-center">
                    <span class="fw-medium fs-xs suggest-badge">
                        <button type="button" data-toggle="modal" data-target="#suggestionModal"
                            style="background: transparent;border: none;">Änderungen vorschlagen / löschen</button>
                    </span>

                    <h1 style="font-weight:600">{{ \Illuminate\Support\Str::title($partner->username ?? '') }}</h1>
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        {{-- <span class="fs-sm fw-medium">
                            Nicht übernommen
                        </span>
                        <img src="{{ asset('/frontend/PartnersPage/icons/info-icon.svg') }}" alt="info"> --}}
                        {{-- <img src="{{ asset('/frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop"> --}}
                        <span class="fs-sm fw-medium">{{ $partner->main_category_name ?? '' }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <span class="badge rounded-pill" style="font-weight: 500 !important">Geöffnet</span>
                        <img src="{{ asset('/frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop">
                        <span class="fs-sm fw-medium">
                            8:30-18:00
                        </span>
                    </div>
                </div>
                <div class="d-flex d-sm-none flex-column gap-1">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-pill" style="font-weight: 500 !important">Geöffnet</span>
                        <img src="{{ asset('/frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop">
                        <span class="fs-sm fw-medium">
                            8:30-18:00
                        </span>
                    </div>
                    <h3 style="font-weight: 500;">{{ \Illuminate\Support\Str::title($partner->username ?? '') }} <span
                            class="fs-sm fw-medium"
                            style="font-size: 17px !important">({{ $partner->main_category_name ?? '' }})</span></h3>
                    <span class="fw-medium fs-xs suggest-badge"> <button type="button" data-toggle="modal"
                            data-target="#suggestionModal" style="background: transparent;border: none;">Änderungen
                            vorschlagen / löschen</button></span>

                    <div class="d-flex align-items-center  gap-2 ml-1">
                        {{-- <span class="fs-sm fw-medium">{{ $partner->main_category_name ?? '' }}</span> --}}
                        {{-- <img src="{{ asset('/frontend/PartnersPage/icons/Ellipse.svg') }}" alt="stop"> --}}
                        {{-- <span class="fs-sm fw-medium">
                            Nicht übernommen
                        </span> --}}
                        {{-- <img src="{{ asset('/frontend/PartnersPage/icons/info-icon.svg') }}" alt="info"> --}}

                    </div>

                </div>
                @php
                    $whatsappLink = '';
                    $isGermanMobile = false;
                    $isLandline = false;

                    if ($partner && !empty($partner->phone_number)) {
                        // ✅ Step 1: Sanitize phone number (remove spaces, dashes, etc.)
                        $rawPhone = $partner->phone_number;
                        $phoneNumber = preg_replace('/[\s\-()]/', '', $rawPhone);

                        // ✅ Step 2: WhatsApp link
                        $message = __('Hello, I come from FineMe and would like to make an appointment...');
                        $whatsappLink =
                            'https://web.whatsapp.com/send/?phone=' .
                            str_replace('+', '', $phoneNumber) .
                            '&text=' .
                            urlencode($message);

                        // ✅ Step 3: Detect if it's a mobile number (Germany only in this check)
                        $isGermanMobile = preg_match('/^\+49(1[5-7]|71)\d{7,9}$/', $phoneNumber);

                        // ✅ Step 4: Landline detection for DE, AT, NL, FR
                        $isLandline =
                            // Germany landline (area codes 2–9)
                            preg_match('/^\+49(2|3|4|5|6|7|8|9)[0-9]{3,5}[0-9]{5,7}$/', $phoneNumber) ||
                            // Austria landline
                            preg_match(
                                '/^\+43(1|2[0-9]|3[0-9]|4[0-9]|5[0-9]|6[0-9]|7[0-9])[0-9]{5,8}$/',
                                $phoneNumber,
                            ) ||
                            // Netherlands landline (starts with 1–5 + 8 digits)
                            preg_match('/^\+31[1-5][0-9]{8}$/', $phoneNumber) ||
                            // France landline (starts with 1–5 + 8 digits)
                            preg_match('/^\+33[1-5][0-9]{8}$/', $phoneNumber);
                    }
                @endphp

                <style>
                    /* Default: Show desktop images and hide mobile images */
                    .desktop-img {
                        display: inline-block;
                        /* Show desktop images */
                    }

                    .mobile-img {
                        display: none;
                        /* Hide mobile images */
                    }

                    /* Media query for mobile view */
                    @media (max-width: 768px) {
                        .desktop-img {
                            display: none;
                            /* Hide desktop images */
                            width: 100%;
                        }

                        .mobile-img {
                            display: inline-block;
                            /* Show mobile images */
                            width: 100%;
                        }
                    }
                </style>
                @if (!empty($partner->phone_number))
                    <div class="d-flex align-items-center justify-content-center gap-2 mt-3">
                        @if (!$isLandline)
                            {{-- WhatsApp Button (only if not landline) --}}
                            <a style="text-decoration: none" href="javascript:void(0);"
                                onclick="openWhatsAppChatForNonPartner()" class="whatsapp-link">
                                <img src="{{ asset('frontend/PartnersPage/non-part-whtsapp-btn.svg') }}"
                                    class="btnSize desktop-img" alt="whatsapp">
                                <img src="{{ asset('frontend/PartnersPage/non-part-whtsapp-btn-mob.svg') }}"
                                    class="btnSize mobile-img" alt="whatsapp">
                            </a>
                        @endif

                        {{-- Phone Call Button (always shown if number exists) --}}
                        <a style="text-decoration: none" href="tel:{{ str_replace('+', '', $partner->phone_number) }}"
                            onclick="increaseCallCountforNonPartner('{{ $partner->id }}')">
                            <img src="{{ asset('frontend/PartnersPage/non-part-phone-btn.svg') }}"
                                class="btnSize desktop-img" alt="phone">
                            <img src="{{ asset('frontend/PartnersPage/non-part-phone-btn-mob.svg') }}"
                                class="btnSize mobile-img" alt="phone">
                        </a>
                    </div>
                @endif




                <script>
                    function openWhatsAppChatForNonPartner() {
                        const phoneNumber = "{{ $partner->phone_number ?? '' }}".replace(/\s+/g, '');
                        const message = "{{ __('Hello, I come from FineMe and would like to make an appointment...') }}";
                        const encodedMessage = encodeURIComponent(message);

                        const isMobile = /iPhone|Android|iPad|iPod/i.test(navigator.userAgent);
                        const whatsappUrl = isMobile ?
                            `https://api.whatsapp.com/send?phone=${phoneNumber}&text=${encodedMessage}` :
                            `https://web.whatsapp.com/send?phone=${phoneNumber}&text=${encodedMessage}`;

                        // Log WhatsApp click
                        fetch('/increase-whatsapp-count-non-partner', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                partner_id: '{{ $partner->id }}'
                            })
                        }).catch(error => console.error('WhatsApp count error:', error));

                        window.open(whatsappUrl, '_blank');
                    }

                    function increaseCallCountforNonPartner(partnerId) {
                        fetch('/increase-call-count-non-partner', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                partner_id: partnerId
                            })
                        }).catch(error => console.error('Call count error:', error));
                    }
                </script>

            </div>
            <!-- Mobile section  -->
            @if ($partner->description != null || $partner->description != '')
                <div class="d-block d-sm-none mt-3 border-bottom pb-3">
                    <p style="font-weight:600" class="text-dark fs-18 m-0 p-0">Weitere Informationen</p>
                    <span class="fs-sm sub-text">
                        {{ $partner->description ?? 'No Description found' }}
                    </span>
                </div>
            @endif
        </div>
        <!-- Map section starts here  -->
        <div class="row px-0 mx-0 map-media">
            <div class="col-12 mt-3 mb-3">
                <h4>Standort & Öffnungszeiten</h4>
                <div class="d-flex align-items-center gap-1">
                    <img src="{{ asset('/frontend/PartnersPage/icons/location-dark.png') }}" alt="location">
                    <span class="fs-xs fw-medium text-muted">
                        {{ $partner->address ?? '' }}
                    </span>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-8">
                <div class="map-wrapper">
                    @php
                        //dd($partner->latitude,$partner);
                    @endphp
                    @if (isset($partner->latitude) && isset($partner->longitude))
                        <div id="map"></div>
                    @else
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d42425.30742444458!2d16.29251111036089!3d48.34934477719785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x476d0e38b8256c3d%3A0xb249f35779cffbcf!2s2100%20Korneuburg%2C%20Austria!5e0!3m2!1sen!2s!4v1718002537173!5m2!1sen!2s"
                            height="600" style="border:0; border-radius: 15px; width: 100%;" allowfullscreen=""
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    @endif
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 timings">
                <table class="table">

                    <tbody>
                        <tr>
                            <th scope="col">Montag</th>
                            <th scope="col">Geschlossen</th>
                        </tr>
                        @php
                            // Parse the hours field into an array
                            $hours = $partner->hours ?? '';
                            $timings = explode('', $hours); // Split by the delimiter

                            $parsedTimings = [];
                            foreach ($timings as $timing) {
                                preg_match('/^(.*?)(\d{1,2}.*?–.*?|Closed)$/', $timing, $matches);
                                if (count($matches) === 3) {
                                    $parsedTimings[] = [
                                        'day' => trim($matches[1]),
                                        'hours' => trim($matches[2]),
                                    ];
                                }
                            }
                        @endphp
                        @if (!empty($parsedTimings))
                            @foreach ($parsedTimings as $timing)
                                <tr>
                                    <th scope="row">{{ $timing['day'] }}</th>
                                    <td>
                                        @if ($timing['hours'] === 'Closed')
                                            Geschlossen
                                        @else
                                            {{ $timing['hours'] }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            {{-- <tr>
                        <td colspan="2">Keine Öffnungszeiten verfügbar.</td>
                    </tr> --}}
                            {{-- <tr>
                        <th scope="row">Montag</th>
                        <td>08:00 - 18:00</td>
                    </tr> --}}
                            <tr>
                                <th scope="row">Dienstag</th>
                                <td>08:00 - 18:00</td>
                            </tr>
                            <tr>
                                <th scope="row">Mittwoch</th>
                                <td>08:00 - 18:00</td>
                            </tr>
                            <tr>
                                <th scope="row">Donnerstag</th>
                                <td>08:00 - 18:00</td>
                            </tr>
                            <tr>
                                <th scope="row">Freitag</th>
                                <td>08:00 - 18:00</td>
                            </tr>
                            <tr>
                                <th scope="row">Samstag</th>
                                <td>09:00 - 14:00</td>
                            </tr>
                            {{-- <tr>
                        <th scope="row">Sonntag</th>
                        <td>Geschlossen</td>
                    </tr> --}}
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <style>
            .timings {
                height: auto !important;
            }
        </style>
        <div class="row">
            <div class="col-12">
                <div class="verification-card">
                    <img src="{{ asset('/frontend/PartnersPage/icons/check-square.svg') }}" alt="checked">
                    <span class="fs-sm fw-semibold"> Unternehmen verifizieren</span>
                    <p class="fs-xs fw-medium text-grey text-center">Jeden Tag suchen Kunden auf FineMe nach dem passenden
                        Dienstleister.
                        <br>
                        Verifiziere diesen Eintrag und profitiere von mehr Sichtbarkeit
                    </p>
                    <a
                        href="{{ url('/partner/register') }}"class="btn btn-outline-secondary verify-btn fs-sm fw-medium w-100">
                        Kostenlos verifizieren
                    </a>
                    <a href="{{ url('/partner/register') }}" class="btn discover-btn fw-medium">
                        Alle Vorteile entdecken
                        <img src="{{ asset('/frontend/PartnersPage/icons/arrow-up-right.png') }}" alt="arrow">
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-3 p-2">
            <h4 class="fw-semibold fs-18 mb-3">{{__'More'}}  {{ $partner->main_category_name }} {{__'service providers nearby'}}</h4>
            <div class="barber-scroll-wrapper">
                <div class="barber-scroll-container d-flex gap-2 overflow-auto pb-2">
                    @forelse($nearbyPartners as $nearbyPartner)
                        <div class="barber-card bg-white rounded shadow-sm">
                            @php
                                $image_path = asset('assets/logo/fineme_default_logo.png');

                                // Array of possible random images
                                $images = ['image.png', 'pimage1.png', 'pimage2.png', 'pimage3.png'];
                                // Pick a random image from the array
                                $random_image = $images[array_rand($images)];
                                $locale = app()->getLocale();
                            @endphp

                            <a href="{{ url(getUpdatedLocale($locale) . '/salon-non-partners/' . $nearbyPartner->slug) }}"
                                class="text-decoration-none">
                                <!-- If cover_photo exists, use that, otherwise use the random image -->
                                {{-- <img src="{{ $nearbyPartner->image_url ?? asset('/frontend/PartnersPage/' . $random_image) }}" --}}
                                <img src="{{ $nearbyPartner->image_url ?? $image_path }}"
                                    style="object-fit: {{ !empty($nearbyPartner->image_url) ? 'cover' : 'scale-down' }};"
                                    alt="{{ $nearbyPartner->username }}" class="mb-2 card-img">
                            </a>

                            <div class="p-2">
                                <div class="mb-1">
                                    <span class="badge bg-success badge-custom">Beliebt</span>
                                    <span class="badge btn-outline-light badgeCus badge-custom text-dark">
                                        In deiner Nähe
                                    </span>
                                </div>

                                @php
                                    $fullAddress = $nearbyPartner->address ?? '';
                                    $streetPart = explode(',', $fullAddress)[0]; // Pehle comma tak
                                    $streetWords = explode(' ', trim($streetPart)); // Space se split
                                    $fullAddr = implode(' ', array_slice($streetWords, 0, 2)); // Pehle 2 lafz
                                @endphp


                                <h6 class="fw-medium fs-sm mt-2 mb-1">
                                    {{ \Illuminate\Support\str::limit($nearbyPartner->username, 20) }} </h6>
                                <p class="text-muted small mb-1">{{ $fullAddr }}</p>
                                <div class="card-footersa">
                                    <img src="{{ asset('/frontend/PartnersPage/icons/location.png') }}" alt="location">
                                    <span
                                        class="fs-xs fw-medium text-dark">{{ number_format($nearbyPartner->distance, 2) }}
                                        km</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Keine Barbier-Dienstleister in der Nähe gefunden.</p>
                    @endforelse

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
                /* Scrollbar ke liye space */
            }

            .barber-scroll-container::-webkit-scrollbar {
                height: 8px;
                background: #f5f5f5;
                display: block;
            }

            .barber-scroll-container::-webkit-scrollbar-thumb {
                background: #bbb;
                border-radius: 4px;
            }

            .barber-card {
                display: inline-block;
                vertical-align: top;
                min-width: 220px;
                max-width: 240px;
            }
        </style>
        <div class="row mt-5 p-2">
            <div class="col-12">
                <h4 class="fw-semibold">Rechtlicher Hinweis</h4>
                <p class="fs-xs fw-medium text-grey">
                    Die auf der Plattform FineMe dargestellten Informationen zu Friseursalons und anderen Dienstleistern
                    werden durch die jeweiligen Unternehmen selbst über ein bereitgestelltes Kontaktformular eingetragen.
                    Mit dem Absenden der Angaben und dem Auslösen der Funktion „Online stellen“ erklären die jeweiligen
                    Unternehmen, dass sie zur Veröffentlichung der übermittelten Informationen berechtigt sind und die
                    Angaben nach bestem Wissen und Gewissen korrekt und aktuell sind.

                </p>
                <p class="fs-xs fw-medium text-grey">
                    FineMe stellt als unabhängige Informationsplattform die bereitgestellten Inhalte zur Verfügung, ohne
                    eine eigene inhaltliche Prüfung vorzunehmen. Eine direkte Geschäftsbeziehung zwischen FineMe und den
                    gelisteten Unternehmen besteht nicht.

                </p>
                <p class="fs-xs fw-medium text-grey">
                    FineMe übernimmt keine Gewähr für die Richtigkeit, Vollständigkeit und Aktualität der veröffentlichten
                    Informationen. Dies betrifft insbesondere Angaben zu Preisen, Öffnungszeiten, Kontaktinformationen oder
                    sonstigen betrieblichen Details. Abweichungen von den tatsächlichen Gegebenheiten können nicht
                    ausgeschlossen werden.

                </p>
                <p class="fs-xs fw-medium text-grey"> Für verbindliche Informationen oder bei Rückfragen wenden Sie sich
                    bitte direkt an das jeweilige gelistete Unternehmen. FineMe übernimmt keine Haftung für etwaige Schäden,
                    die durch die Nutzung der veröffentlichten Informationen entstehen könnten.

                </p>
                <p class="fs-xs fw-medium text-grey">
                    Alle auf der Plattform genannten Marken, Firmennamen und Bezeichnungen sind Eigentum der jeweiligen
                    Rechteinhaber und werden ausschließlich zu Informationszwecken verwendet.
                </p>
            </div>
        </div>
        <!-- Suggestion Modal -->

        <div class="modal fade" id="suggestionModal" tabindex="-1" aria-labelledby="suggestionModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-width">
                <div class="modal-content modal-style">
                    <div class="modal-header">
                        <div class="custom-modal-header">
                            <h6 class="modal-title fs-18 fw-semibold" id="suggestionModalLabel">
                                Wie ist Ihre Beziehung zu diesem Unternehmen?
                            </h6>
                        </div>
                        <button type="button" class="btn-close p-0 m-0" data-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 m-0">
                        <form action="">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault1">
                                <label class="form-check-label" for="flexRadioDefault1">
                                    Inhaber
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault2">
                                <label class="form-check-label" for="flexRadioDefault2">
                                    Mitarbeiter
                                </label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault3">
                                <label class="form-check-label" for="flexRadioDefault3">
                                    Kunde
                                </label>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer modal-footer-bg border-0">
                        <button type="submit" class="suggest-btn rounded border-0" data-dismiss="modal"
                            data-toggle="modal" data-target="#inquiryModal">
                            <span class="fs-sm fw-medium px-2">Weiter</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Inquiry Modal  -->
        <div class="modal fade" id="inquiryModal" tabindex="-1" aria-labelledby="inquiryModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-width">
                <div class="modal-content modal-style">
                    <div class="modal-header">
                        <h6 class="modal-title fs-18 fw-semibold" id="inquiryModalLabel">
                            Anfrage
                        </h6>
                        <button type="button" class="btn-close p-0 m-0" data-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form>
                        <div class="modal-body p-4 m-0">
                            <div class="mb-3">
                                <label for="name" class="form-label fs-xs fw-medium label-color">Name</label>
                                <input type="text" placeholder="Max Mustermann" class="form-control" id="name">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fs-xs fw-medium label-color">E-Mail</label>
                                <input type="email" class="form-control" id="email"
                                    placeholder="office@royal-barber.de" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3 form-check">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault1">
                                <label class="form-check-label fs-sm fw-medium  label-color" for="flexRadioDefault1">
                                    Änderung der Daten
                                </label>
                            </div>
                            <div class="mb-3 form-check">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault2">
                                <label class="form-check-label fs-sm fw-medium label-color" for="flexRadioDefault2">
                                    Löschung vom Eintrag
                                </label>
                            </div>
                            <div class="mb-3">
                                <label for="textArea" class="form-label fs-xs fw-medium label-color">Nachricht</label>
                                <textarea class="form-control" placeholder="Hier ist Platz für Ihre Nachricht" id="textArea" rows="5"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer modal-footer-bg border-0">
                            <button type="submit" class="suggest-btn rounded border-0">
                                <span class="fs-sm fw-medium px-2">
                                    Anfrage absenden
                                </span>
                            </button>
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp

@push('script')
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/tomickigrzegorz/autocomplete@1.8.6/dist/js/autocomplete.min.js"></script>
    <script>
        $(document).ready(function() {
            var selectedDate = '';
            var selectedTime = '';

            // Set the language (default is German)
            var lang = "{{ app()->getLocale() }}";
            if (typeof lang === "undefined" || lang === "") {
                lang = "de";
            }

            // Load the jQuery UI datepicker German localization
            $.datepicker.setDefaults($.datepicker.regional[lang]);

            $('#calendar').datepicker({
                inline: true,
                dateFormat: "yy-mm-dd",
                // No need to specify 'language' option as it is handled by the localization
                startDate: '+0d',
                showOtherMonths: true,
                dayNamesMin: ['So', 'Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa'],
                monthNamesShort: ["Jan", "Feb", "Mär", "Apr", "Mai", "Jun", "Jul", "Aug", "Sep", "Okt",
                    "Nov", "Dez"
                ],
                monthNames: ["Januar", "Februar", "März", "April", "Mai", "Juni", "Juli", "August",
                    "September", "Oktober", "November", "Dezember"
                ]
            });

            $("#calendar").on("change", function() {
                var selectedDate = $(this).val();
                $('#form-container input[name="date"]').val(selectedDate);
                $('#selected-date').text(selectedDate);
                console.log(selectedDate);
                $('#date-btn').prop('disabled', false);
            });

            // Show time slots when date is selected
            $('#date-btn').click(function() {
                $('#calendar-container').hide();
                $('#time-slot-container').show();
                $('html, body').animate({
                    scrollTop: $("#time-slot-container").offset().top
                }, 1000);
            });

            // Enable the time button when a time slot is selected
            $('.time-slots input').change(function() {
                selectedTime = $('input[name="time-slot"]:checked').next('label').text();
                $('#time-btn').prop('disabled', false);
            });

            // Proceed to form and set selected date and time
            $('#time-btn').click(function() {
                if (selectedTime) {
                    $('#selected-time').text(selectedTime);
                    $('#form-container input[name="time"]').val(selectedTime);
                    $('#time-slot-container').hide();
                    $('#form-container').show();
                    $('html, body').animate({
                        scrollTop: $("#form-container").offset().top
                    }, 1000);
                } else {
                    alert('Bitte wählen Sie eine Uhrzeit.');
                }
            });

        });
    </script>

    <!-- Include SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Erfolgreich!',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ca9e3f'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Übersetze den Fehler.',
                text: '{{ session('error') }}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ca9e3f'
            });
        @endif
    </script>

    <script>
        // Creating map options
        var lat = parseFloat({{ $partner->latitude ?? '' }});
        var long = parseFloat({{ $partner->longitude ?? '' }});
        var mapOptions = {
            center: [lat, long],
            zoom: 16
        }

        // Creating a map object
        var map = L.map('map', mapOptions);

        // Creating a Layer object
        var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');

        // Adding layer to the map
        map.addLayer(layer);

        // Adding marker to the map
        var marker = L.marker([lat, long]).addTo(map);
    </script>
@endpush
