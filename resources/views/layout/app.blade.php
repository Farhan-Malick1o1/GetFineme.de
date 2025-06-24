@php
    $local = \App::getLocale();
    $language = App\Models\Language::where('code', $local)->first();
    $language_id = $language ? $language->id : 1; // fallback to 1 or default

    $footer_section = App\Models\ThemeManagement::where('slug', 'footer-section')
        ->where('language', $language_id)
        ->first();

    $footer_section = json_decode($footer_section->data);
    $services = App\Models\PartnerCategory::where('status', 1)->get();
    // dd($services);
    $app_section = App\Models\ThemeManagement::where('slug', 'app-section')->where('language', $language_id)->first();
    $app_section = json_decode($app_section->data);

    $http = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
    $domain = $_SERVER['SERVER_NAME'];
    $url = "$http" . "$domain";
    $currentUrl = url()->current();

    if (
        $url == 'http://saloon.fineme.de' ||
        $url == 'https://saloon.fineme.de' ||
        $url == 'http://localhost:8000' ||
        $url == 'http://127.0.0.1'
    ) {
        $currentUrl = '';
    }

@endphp

<!DOCTYPE html>
<html lang="{{ $local }}">

<head>

    <meta charset="utf-8">
    <meta name="title" content="@yield('meta_title', getOption('meta_title', 'Fineme'))">
    <meta name="title" content="@yield('search_meta_title', getOption('search_meta_title', 'Fineme'))">
    <meta name="keywords" content="@yield('meta_keywords', getOption('meta_keywords', 'Fineme'))">
    <meta name="description" content="@yield('meta_description', getOption('meta_description', 'Fineme'))">
    <link rel="canonical" href="{{ $currentUrl }}" />
    <meta name="author" content="{{ getOption('site_name', 'Fineme') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="facebook-domain-verification" content="3tdi1rv4k0wcephcreas260bbbu11e" />
    <!-- Title -->
    <title>@yield('title', getOption('site_name', 'Fineme') . ' - ' . __('Mobiler Beauty Service'))</title>

    <!-- Favicon Icon -->
    <link rel="shortcut icon" href="{{ asset(App\Models\Setting::getOption('favicon')) }}" />

    <!-- inject css start -->

    <link href="{{ asset('/frontend/css/theme-plugin.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    <link href="{{ asset('/frontend/css/theme.min.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    <link href="{{ asset('/frontend/css/style.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    <link href="{{ asset('/frontend/css/common.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    <link href="{{ asset('/frontend/css/slick.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    <link href="{{ asset('/frontend/css/slick-theme.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css"
        integrity="sha512-+EoPw+Fiwh6eSeRK7zwIKG2MA8i3rV/DGa3tdttQGgWyatG/SkncT53KHQaS5Jh9MNOT3dmFL0FjTY08And/Cw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- inject css end -->

    {{-- font styles  --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">


    <!-- Responsive css  -->
    <link href="{{ asset('/frontend/css/responsive.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    <link href="{{ asset('/frontend/css/non-partner.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    @if (Route::currentRouteName() === 'shop_view')
        <link href="{{ asset('/frontend/css/seo_partner.css') }}?v={{ getOption('version') }}" rel="stylesheet" />
    @endif

    <link rel="stylesheet" href="{{ asset('frontend/css/placeholder.css') }}?v={{ getOption('version') }}">
    <!-- Include the jQuery library -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include the jQuery Validate script -->
    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/de.js"></script>


    <!-- font awesome css  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
        integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    {{--    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CGFZZ9XKRK"></script> --}}

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-NQ3R69X');
    </script>
</head>


<body>
    <!-- End Google Tag Manager -->
    <style>
        .navbar-light .navbar-toggler {
            border: none !important;
        }

        /* rabia css */
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 105px;
            right: 25px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
        }

        #whatsappModal .modal-dialog {
            position: fixed;
            bottom: -10px;
            right: 0;
            margin-right: 20px;
            margin-bottom: 20px;
        }

        #whatsappModal .close {
            height: 30px !important;
            width: 30px !important;
            border-radius: 50%;
            border: 0px !important;
            background: #000;
            opacity: 0.7;
        }

        #whatsappModal .modal-header {
            background-color: #25d366;
            border-radius: 30px 30px 0px 0px;
            color: #fff;


        }

        #whatsappModal .modal-content {
            border-radius: 30px;
            width: 400px !important;
            border: none !important;

        }

        .cross {
            color: #fff !important;
            font-size: 18px !important;
        }

        .open-btn {
            border-radius: 30px;
            background: #25d366;
            border: none;
            padding: 18px 40px 18px 40px !important;
            font-size: 16px !important;
        }

        .open-btn:hover {
            background: #25d366;
            border: none !important;
        }

        .chat-bubble {
            position: relative;
            background-color: #fff;
            border-radius: 20px;
            padding: 10px 20px;
            margin-left: 10px !important;
            width: 350px !important;
            text-align: left;
            font-family: 'Arial', sans-serif;
            color: #333;
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, .3));
            transform: translateZ(0);
        }

        .chat-bubble p {
            margin: 4px 0;
        }

        .chat-bubble::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 50%;
            width: 0;
            height: 0;
            border: 20px solid transparent;
            border-right-color: #FFFFFF;
            border-left: 0;
            margin-top: -20px;

        }

        .my-float {
            margin-top: 16px;
        }

        /* rabia css end */

        .footer-navbar-nav {
            display: block;
            padding-left: 0;
            margin-bottom: 0;
        }

        .footer-navbar-nav .footer-nav-item {
            display: list-item;
            list-style: none;
            margin-bottom: 10px;
        }

        .footer-navbar-nav .footer-nav-link {
            display: block;
            padding: 0;
            text-decoration: none;
            /* Remove underline */
            color: inherit;
            /* Maintain inherited text color */
        }
    </style>
    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }

        .container {
            max-width: 100%;
            padding: 10px 12px;
            box-sizing: border-box;
        }



        .header,
        .content,
        .footer {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        /* Ensure the navbar uses flexbox and adjusts items accordingly */
        .navbar-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        /* Adjust the navbar container for centering */
        #header-wrap {
            display: flex;
            margin-bottom: 32px;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        /* Center the search form inside the navbar */
        #searchFormNew {
            display: flex;
            justify-content: center;
            width: 100%;
            max-width: 800px;
            /* Max width for search bar */
        }

        /* Center the search-wrapper within the form */
        .search-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 70%;
            background-color: #fff;
            border-radius: 999px;
            padding: 3px 28px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        /* Make sure inputs align properly */
        .search-wrapper input {
            border: none;
            padding: 5px;
            border-radius: 5px;
        }

        .search-section {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .search-section label {
            font-size: 13px;
            color: #c18925;
            font-weight: 500;
            margin-bottom: -4px;
        }

        .search-section input {
            border: none;
            outline: none;
            font-size: 16px;
            /* font-weight: bold; */
            color: #222;
            background-color: transparent;
        }

        .divider {
            width: 1px;
            height: 40px;
            background-color: #e0e0e0;
            margin: 0px 3.5%;
        }

        /* Center the logo and other elements inside the navbar */
        .navbar-brand {
            margin-right: auto;
            font-size: 14px;
            cursor: pointer
        }

        .navbar-brand span {
            font-size: 14px;
        }

        .seller-btn {
            font-size: 14px;
            background-color: #f2f2f2;
            padding: 8px 12px !important;
            border-radius: 34px;
            color: #000 !important;
            text-decoration: none !important;
        }

        /* Optional: Adjust navbar elements if necessary */
        .navbar-nav {
            margin-left: auto;
        }

        /* .navbar-nav {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    } */

        .nav-item {
            width: 100%;
            text-align: center;
        }

        @media (min-width: 768px) {
            .navbar-nav {
                flex-direction: row;
                justify-content: space-around;
            }

            .nav-item {
                width: auto;
            }
        }

        .btn {
            width: 100%;
            margin: 5px 0;
        }

        @media (max-width: 768px) {

            /* .container {
        max-width: 100%;
        padding: 28px 12px;
        box-sizing: border-box;
    } */
            #header-wrap {
                display: flex;
                margin-bottom: 0px;
                justify-content: space-between;
                align-items: center;
                width: 100%;
            }

            .btn {
                width: auto;
                margin: 0 5px;
            }

            .separator {
                display: none;
            }

            .logo {
                display: none;
            }

            .navbar-toggler {
                display: none;
            }
        }

        @media (min-width: 768px) {
            .btn {
                width: auto;
                margin: 0 5px;
            }

            .logo {
                display: none;
            }

            .navbar-toggler {
                display: none;
            }

            .arrow {
                display: none;
            }
        }
    </style>
    <style>
        /* Preloader Styles */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #fff;
            /* Or any background color you prefer */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            /* Make sure it appears above everything else */
        }

        .loader {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dots {
            display: flex;
            justify-content: space-around;
            width: 100px;
            /* Adjust based on your preference */
        }

        .dots span {
            width: 15px;
            /* Adjust based on your preference */
            height: 15px;
            /* Adjust based on your preference */
            background: #ca9e3f;
            /* Adjust based on your preference */
            border-radius: 50%;
            animation: bounce 1.5s infinite ease-in-out;
        }

        .dots span:nth-child(1) {
            animation-delay: -0.45s;
        }

        .dots span:nth-child(2) {
            animation-delay: -0.3s;
        }

        .dots span:nth-child(3) {
            animation-delay: -0.15s;
        }

        .dots span:nth-child(4) {
            animation-delay: 0s;
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1);
            }
        }

        /* .search-wrapper {
        max-width: 600px;
        margin: 0 auto;
        background-color: #fff;
        border-radius: 999px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        padding: 3px 28px;
    } */



        @media (max-width: 990px) {
            .search-wrapper {
                display: none;
            }

            .logo {
                display: block;
            }

            .divider {
                display: none;
            }
        }
    </style>
    {{-- <div id="preloader" class="preloader">
    <div class="loader">
    <div class="dots">
        <span></span>
        <span></span>
        <span></span>
    </div>
    </div>
</div> --}}

    <!-- page wrapper start -->
    <!-- Preloader -->
    {{-- <div class="preloader">
    <div class="loader">
        @if (App::getLocale() == 'de')
            <img style="height: 100px" src="{{ asset('logo-animation-de.gif') }}" alt="">
        @else
            <img style="height: 100px" src="{{ asset(getOption('preloader_logo')) }}" alt="">
        @endif
    </div>
</div> --}}
    <!-- End Preloader -->
    <div class="page-wrapper">

        <!--header start-->
        <header class="site-header">
            <div id="header-wrap">
                <div class="container cons position-relative">
                    <div class="row m-0">
                        <div class="col d-flex align-items-center justify-content-between">
                            <div class="navbar-brand d-sm-none d-flex align-items-center"
                                style="text-decoration: none; color: #000; font-size: 18px; cursor: pointer;"
                                onclick="history.back()">

                                <img src="{{ asset('/frontend/Vector.png') }}" alt="Logo" height='10px'
                                    width='6px' class="me-2">
                                <span>Dienstleister</span>

                            </div>

                            <a class="navbar-brand d-none d-lg-block text-capitalize logo text-dark mb-0"
                                href="{{ url('/') }}">
                                <img src="{{ asset(App\Models\Setting::getOption('logo')) }}" style="height: 40px;"
                                    alt="{{ getOption('site_name') }}">
                            </a>

                            <form class="row justify-content-center" method="post" id="searchFormNew" action="#"
                                autocomplete="off">
                                @csrf

                                <div class="search-wrapper">
                                    <input type="hidden" name="latitude" value="{{ $lat ?? '' }}" />
                                    <input type="hidden" name="longitude" value="{{ $long ?? '' }}" />
                                    <input type="hidden" name="city" id="cityid" value="{{ $city ?? '' }}" />
                                    <input type="hidden" id="category_id" name="category_id"
                                        value="{{ $cat_id ?? '' }}" />
                                    <input type="hidden" id="langSelect" value="de-DE">
                                    <!-- Was? -->
                                    <div class="search-section">
                                        <label for="was">Was?</label>
                                        {{-- <div class="category-dropdown">
                                            <input type="text" id="categoryInput" autocomplete="off"
                                                placeholder="Barbier"
                                                value="{{ $categoryname ?? $normalized_cat_slug ?? '' }}">
                                            <ul id="categoryList" class="dropdown-menu">
                                                @foreach ($categories as $category)
                                                    <li data-id="{{ $category->id }}" style="font-weight: 300">
                                                        {{ $category->name }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div> --}}
                                        @php
                                            $allowedCategories = ['Barbier', 'Friseure', 'Mobiler Friseur'];
                                        @endphp

                                        <div class="category-dropdown">
                                            <input type="text" id="categoryInput" autocomplete="off"
                                                placeholder="Barbier"
                                                value="{{ $categoryname ?? ($normalized_cat_slug ?? '') }}">

                                            <ul id="categoryList" class="dropdown-menu">
                                                @foreach ($categories as $category)
                                                    @if (in_array($category->name, $allowedCategories))
                                                        <li data-id="{{ $category->id }}" style="font-weight: 300">
                                                            {{ $category->name }}
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>

                                        <style>
                                            .category-dropdown {
                                                position: relative;
                                            }

                                            .dropdown-menu {
                                                position: absolute;
                                                width: 100%;
                                                max-height: 200px;
                                                overflow-y: auto;
                                                display: none;
                                                /* Initially hidden */
                                                background: white;
                                                border: 1px solid #ccc;
                                                list-style: none;
                                                padding: 0;
                                                margin: 0;
                                                z-index: 10;
                                            }

                                            .dropdown-menu li {
                                                padding: 10px;
                                                cursor: pointer;
                                            }

                                            .dropdown-menu li:hover {
                                                background: #f0f0f0;
                                            }
                                        </style>
                                    </div>

                                    <!-- Divider -->
                                    <div class="divider"></div>

                                    <!-- Wo? -->
                                    <div class="search-section">
                                        <label for="wo">Wo?</label>
                                        <input type="text" id="SearchGoogleLocation"
                                            placeholder="26122, Oldenburg" name="location"
                                            value="{{ $loc ?? '' }}" />
                                    </div>
                                </div>
                            </form>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const form = document.getElementById('searchFormNew');
                                    const categoryInput = document.getElementById('categoryInput');
                                    const cityInputHidden = document.getElementById('cityid');
                                    const langSelect = document.getElementById('langSelect');
                                    const categoryList = document.getElementById('categoryList');
                                    const categoryIdField = document.getElementById('category_id');
                                    const locationInput = document.getElementById('SearchGoogleLocation');

                                    // === CATEGORY SLUG CONVERSION ===
                                    function generateCategorySlug(category, locale) {
                                        category = category.toLowerCase().trim();
                                        if (category === 'friseure') {
                                            switch (locale) {
                                                case 'de-DE':
                                                case 'de-AT':
                                                    return 'friseure';
                                                case 'nl-NL':
                                                    return 'kapper';
                                                case 'de-CH':
                                                case 'fr-CH':
                                                    return 'coiffeur';
                                                default:
                                                    return 'friseure';
                                            }
                                        } else if (category === 'barbier') {
                                            return 'barbier';
                                        } else if (category === 'mobiler friseur') {
                                            return 'mobiler-friseur';
                                        } else {
                                            return category.replace(/\s+/g, '-');
                                        }
                                    }

                                    // === URL REDIRECTION FUNCTION ===

                                    function redirectToSearch() {
                                        const rawCategory = categoryInput.value.trim().toLowerCase();
                                        const rawCity = cityInputHidden.value.trim().toLowerCase() || 'berlin';
                                        const locale = langSelect?.value || 'de-DE';

                                        if (!rawCategory) {
                                            alert("Bitte wählen Sie eine Kategorie aus.");
                                            return;
                                        }

                                        const catSlug = generateCategorySlug(rawCategory, locale);

                                        // Prevent 'all' from being used as a fallback
                                        if (!catSlug || catSlug === 'de-DE/barbier') {
                                            alert("Ungültige Kategorie. Bitte aus der Liste auswählen.");
                                            return;
                                        }

                                        const finalUrl = `/${locale}/${encodeURIComponent(catSlug)}/${encodeURIComponent(rawCity)}`;
                                        // const finalUrl = `/de-DE/barbier/${encodeURIComponent(rawCity)}`;
                                        window.location.href = finalUrl;
                                    }
                                    // === FORM SUBMIT HANDLER ===
                                    form.addEventListener('submit', function(e) {
                                        e.preventDefault();
                                        redirectToSearch();
                                    });

                                    // === CATEGORY DROPDOWN CLICK HANDLER ===
                                    document.querySelectorAll('#categoryList li').forEach(item => {
                                        item.addEventListener('click', function() {
                                            const categoryName = this.innerText.trim();
                                            const categoryId = this.getAttribute('data-id');
                                            categoryInput.value = categoryName;
                                            categoryIdField.value = categoryId;
                                            categoryList.style.display = 'none';
                                            redirectToSearch(); // Immediately redirect after selection
                                        });
                                    });

                                    // === CATEGORY DROPDOWN BEHAVIOR ===
                                    categoryInput.addEventListener('focus', () => {
                                        categoryList.style.display = 'block';
                                    });

                                    document.addEventListener('click', (e) => {
                                        if (!e.target.closest('.category-dropdown')) {
                                            categoryList.style.display = 'none';
                                        }
                                    });
                                    // === PREVENT ENTER KEY IN CITY INPUT FIELD ===
                                    locationInput.addEventListener('keydown', function(e) {
                                        if (e.key === 'Enter') {
                                            e.preventDefault();
                                        }
                                    });

                                    categoryInput.addEventListener('keyup', function() {
                                        const value = this.value.toLowerCase();
                                        if (value.length > 0) {
                                            categoryList.style.display = 'block';
                                            document.querySelectorAll('#categoryList li').forEach(li => {
                                                li.style.display = li.textContent.toLowerCase().includes(value) ? 'block' :
                                                    'none';
                                            });
                                        } else {
                                            categoryList.style.display = 'none';
                                        }
                                    });

                                    // === GOOGLE MAPS AUTOCOMPLETE INIT ===
                                    // function initAutocomplete() {
                                    //     const autocomplete = new google.maps.places.Autocomplete(locationInput);
                                    //     autocomplete.addListener('place_changed', function() {
                                    //         const place = autocomplete.getPlace();

                                    //         if (!place.geometry) {
                                    //             console.log("No geometry found — possible API limit?");
                                    //             return;
                                    //         }

                                    //         if (place.status === "OVER_QUERY_LIMIT") {
                                    //             console.log("Google Maps API limit full — city search disabled temporarily.");
                                    //             return;
                                    //         }

                                    //         if (place.address_components) {
                                    //             const cityComponent = place.address_components.find(component =>
                                    //                 component.types.includes("locality") ||
                                    //                 component.types.includes("administrative_area_level_1") ||
                                    //                 component.types.includes("postal_town")
                                    //             );
                                    //             if (cityComponent) {
                                    //                 const cityName = cityComponent.long_name.toLowerCase();
                                    //                 document.getElementById('cityid').value = cityName;
                                    //                 redirectToSearch();
                                    //             }
                                    //         }
                                    //     });

                                    //     // autocomplete.addListener('place_changed', function () {
                                    //     //     const place = autocomplete.getPlace();
                                    //     //     if (place.geometry && place.address_components) {
                                    //     //         const cityComponent = place.address_components.find(component =>
                                    //     //             component.types.includes("locality") ||
                                    //     //             component.types.includes("administrative_area_level_1") ||
                                    //     //             component.types.includes("postal_town")
                                    //     //         );
                                    //     //         if (cityComponent) {
                                    //     //             const cityName = cityComponent.long_name.toLowerCase();
                                    //     //             cityInputHidden.value = cityName;
                                    //     //             redirectToSearch();
                                    //     //         }
                                    //     //     }
                                    //     // });

                                    // }
                                    function initAutocomplete() {
                                        let apiLimitReached = false;

                                        const autocomplete = new google.maps.places.Autocomplete(locationInput);

                                        autocomplete.addListener('place_changed', function() {
                                            if (apiLimitReached) {
                                                console.warn("API limit hit — autocomplete disabled.");
                                                return;
                                            }

                                            const place = autocomplete.getPlace();

                                            // Check if API limit exceeded based on internal errors
                                            if (!place.geometry) {
                                                apiLimitReached = true;
                                                console.warn("No geometry found — assuming API limit exceeded.");
                                                // Optionally, disable the input
                                                locationInput.disabled = true;
                                                locationInput.placeholder = "Google Maps API limit reached";
                                                return;
                                            }

                                            if (place.status === "OVER_QUERY_LIMIT") {
                                                apiLimitReached = true;
                                                console.warn("Google Maps API limit full — disabling autocomplete.");
                                                locationInput.disabled = true;
                                                locationInput.placeholder = "API limit reached";
                                                return;
                                            }

                                            if (place.address_components) {
                                                const cityComponent = place.address_components.find(component =>
                                                    component.types.includes("locality") ||
                                                    component.types.includes("administrative_area_level_1") ||
                                                    component.types.includes("postal_town")
                                                );
                                                if (cityComponent) {
                                                    const cityName = cityComponent.long_name.toLowerCase();
                                                    document.getElementById('cityid').value = cityName;
                                                    redirectToSearch();
                                                }
                                            }
                                        });
                                    }

                                    // === CALL AUTOCOMPLETE INIT ===
                                    initAutocomplete();
                                });
                            </script>

                            <style>
                                .category-dropdown {
                                    position: relative;
                                }

                                .dropdown-menu {
                                    position: absolute;
                                    width: 100%;
                                    max-height: 200px;
                                    overflow-y: auto;
                                    display: none;
                                    background: white;
                                    border: 1px solid #ccc;
                                    list-style: none;
                                    padding: 0;
                                    margin: 0;
                                    z-index: 10;
                                }

                                .dropdown-menu li {
                                    padding: 10px;
                                    cursor: pointer;
                                }

                                .dropdown-menu li:hover {
                                    background: #f0f0f0;
                                }
                            </style>

                            <nav class="navbar navbar-expand-lg navbar-light ml-auto">
                                <button class="navbar-toggler z-index-1" type="button" data-toggle="collapse"
                                    data-target="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>
                                <div class="collapse navbar-collapse" id="navbarNav">
                                    <ul class="navbar-nav ml-auto align-items-center">
                                        @if (Request::is('*/partner_categories/*' || '*/all/*'))
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                                                    href="{{ url('/') }}">@lang('Home')</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->is('faq-contact') ? 'active' : '' }}"
                                                    href="{{ url('faq-contact') }}">@lang('Contact')</a>
                                            </li>
                                        @endif

                                        {{-- @if (Auth::check())
                                        <li
                                            class="nav-item {{ request()->is('/account-settings') ? 'active' : '' }}">
                                            <a href="{{ url(Auth::user()->role_name . '/account-settings') }}"
                                                class="nav-link">@lang('My Account')</a>
                                        </li>
                                    @endif --}}

                                        <li class="nav-item d-flex flex-column w-50 m-auto">
                                            @if (Auth::check())
                                                <a class="btn btn-primary d-sm-block d-lg-none text-capitalize"
                                                    href="{{ url(Auth::user()->role_name . '/dashboard') }}">@lang('My Profile')</a>
                                            @else
                                                <a class="btn btn-outline-primary rounded-pill mb-3 d-sm-block d-lg-none text-capitalize"
                                                    href="{{ url('/login') }}">@lang('Login')</a>
                                                <a class="btn btn-primary rounded-pill d-sm-block d-lg-none text-capitalize"
                                                    href="{{ url('/register') }}">@lang('Register')</a>
                                            @endif
                                        </li>
                                    </ul>
                                </div>
                            </nav>

                            @if (Auth::check())
                                <a class="btn btn-primary mr-3 ml-4 d-none d-lg-block text-capitalize"
                                    href="{{ url(Auth::user()->role_name . '/dashboard') }}">@lang('My Profile')</a>
                            @else
                                <a class="mr-3 ml-4 d-none d-lg-block text-capitalize"
                                    style="text-decoration: none; color: #000;" href="{{ url('/login') }}">Login</a>
                                <div class="separator"
                                    style="border-left: 1px solid #777777; height: 25px; margin: 0 10px;"></div>
                            @endif

                            @if (!Auth::check())
                                <a href="{{ url('partner/register') }}"
                                    class="nav-item seller-btn {{ request()->is('partner/register') ? 'active' : '' }}">
                                    @lang('Become a partner')
                                </a>
                            @else
                                <a class="btn btn-primary d-sm-block d-lg-none text-capitalize"
                                    href="{{ url(Auth::user()->role_name . '/dashboard') }}">@lang('My Profile')</a>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </header>


        <!--header end-->

        @yield('content')


        {{-- @if (!request()->is('partner/register'))
        <!--newsletter start-->
        <section class="">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-6">
                        <div class="text-center">
                            <h3 class="heading">@lang('Newsletter')</h3>
                            <p>@lang('You will be informed by email about exclusive offers and current beauty trends in your area').</p>
                            <div class="message pb-2" id="show-news-message"></div>

                            <!-- Custom form with button inside input field -->
                            <form id="newsletter-form" class="group position-relative">
                                @csrf
                                <input type="email" class="form-control" name="email" id="mc-email"
                                    placeholder="{{ __('Email Address') }}" required>
                                <button type="submit"
                                    class="btn btn-primary inside-btn">@lang('Subscribe')</button>
                            </form>

                            <div class="help-block with-errors email-error p-3" style="position: inherit;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--newsletter end-->
    @endif --}}
        <style>
            .group {
                position: relative;
                display: flex;
                align-items: center;
            }

            #mc-email {
                width: 100%;

                border-radius: 25px;
                padding-right: 100px;
                /* Space for the button, adjust as needed */
                box-sizing: border-box;
                /* Ensure padding is included in width */
            }

            .inside-btn {
                position: absolute;
                right: -10px;
                top: 0;
                height: 100%;
                border-radius: 25px;
                padding: 0 15px;
                /* Adjust padding to fit the button inside the input */
                border-top-left-radius: 0;
                border-bottom-left-radius: 0;
                white-space: nowrap;
                /* Prevent button text from breaking into multiple lines */
            }

            @media (max-width: 576px) {

                /* Adjust for mobile views */
                #mc-email {
                    padding-right: 90px;
                    /* Slightly smaller space for button */
                }

                .inside-btn {
                    width: 36%;
                    top: -4px;
                    padding: 0 10px;
                    /* Reduce padding for smaller buttons */
                    font-size: 14px;
                    /* Adjust font size for mobile */
                }
            }
        </style>
        <!--footer start-->

        <footer>
            <div class="container mt-5">
                <div class="row">
                    @foreach ($footer_section as $footer_data)
                        <div class="col-12 col-lg-5 col-xl-4">
                            <img src="{{ asset(getOption('logo')) }}" alt="" class="img-fluid"
                                style="height: 50px">
                            <p class="pt-3 pr-5">FineMe ist Ihr One-Stop-Shop fur alles, was mit Ihrer Pflege zu tun
                                hat </p>
                            {{-- <p class="pt-3 pr-5">{!! $footer_data->description !!}</p> --}}
                            @foreach ($app_section as $app_data)
                                <div>
                                    <a href="{{ $app_data->android_app_url }}" target="_blank">
                                        <img class=" mb-2" height="40"
                                            src="{{ asset('/frontend/images/mobile_app/android.png') }}"
                                            alt="">
                                    </a>
                                    <a href="{{ $app_data->ios_app_url }}" target="_blank">
                                        <img class="mb-2" height="40"
                                            src="{{ asset('/frontend/images/mobile_app/ios.png') }}" alt="">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                    <div class="col-12 col-lg-6 col-xl-7 ml-sm-5 ml-0">
                        <div class="row pt-0">
                            <div class="col-12 col-sm-4 navbar-light">
                                <h5 class="text-dark">@lang('Pages')</h5>
                                <ul class="footer-navbar-nav list-unstyled mb-0">
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link"
                                            href="{{ url('/partner-faq-contact') }}">@lang('Partner-FAQs')</a>
                                    </li>
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link"
                                            href="{{ url('/customer-faq-contact') }}">@lang('Kunden-FAQs')</a>
                                    </li>
                                    @if (!Auth::check())
                                        <li class="mb-3 footer-nav-item">
                                            <a class="footer-nav-link" style="text-transform: unset;"
                                                href="{{ url('/partner/register') }}">@lang('Become a partner')</a>
                                        </li>
                                    @endif
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" style="text-transform: unset;"
                                            href="{{ url('/faq-contact') }}">@lang('Contact us')</a>
                                    </li>
                                    {{-- <li class="footer-nav-item">
                                        <a class="footer-nav-link" style="text-transform: unset;"
                                            href="{{ url('/sitemap.xml') }}">@lang('Sitemap')</a>
                                    </li> --}}
                                </ul>
                            </div>

                            <div class="col-12 col-sm-4 navbar-light">
                                <h5 class="text-dark">@lang('Services')</h5>
                                <ul class="footer-navbar-nav list-unstyled mb-0">
                                    {{-- <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Nägel</a>
                                    </li> --}}
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Friseure</a>
                                    </li>
                                      <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Barbier</a>
                                    </li>
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Mobiler Friseur</a>
                                    </li>
                                    {{-- <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Massagen</a>
                                    </li>
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Kosmetik</a>
                                    </li>
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Fußpflege</a>
                                    </li> --}}
                                </ul>
                                {{-- <ul class="footer-navbar-nav list-unstyled mb-0"> --}}

                                    {{-- <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Barbier</a>
                                    </li> --}}
                                    {{-- <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Stylist</a>
                                    </li>
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Hundefriseur</a>
                                    </li> --}}
                                    {{-- <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link" href="#">Mobiler Friseur</a>
                                    </li> --}}
                                {{-- </ul> --}}

                                {{-- <ul class="footer-navbar-nav list-unstyled mb-0">
                                    @foreach ($services as $service)
                                        <li class="mb-3 footer-nav-item">
                                            <a class="footer-nav-link" href="#">{{ $service->name }}</a>
                                        </li>
                                    @endforeach
                                </ul> --}}
                            </div>

                            <div class="col-12 col-sm-4 navbar-light ">
                                <h5 class="text-dark">@lang('Legal')</h5>
                                <ul class="footer-navbar-nav list-unstyled mb-0">
                                    <li class="mb-3 footer-nav-item"><a class="footer-nav-link"
                                            href="{{ url('/terms') }}">@lang('Term Of Service')</a>
                                    </li>
                                    <li class="mb-3 footer-nav-item"><a class="footer-nav-link"
                                            href="{{ url('/privacy-policy') }}">@lang('Privacy Policy')</a>
                                    </li>
                                    <li class="mb-3 footer-nav-item">
                                        <a class="footer-nav-link"
                                            href="{{ url('/imprint') }}">@lang('Imprint')</a>
                                    </li>
                                    @if (Request::is('partner/register'))
                                        <li class="mb-3 footer-nav-item">
                                            <a class="footer-nav-link"
                                                href="{{ url('/partner-agb') }}">@lang('Partner AGB')</a>
                                        </li>
                                    @else
                                        <li class="mb-3 footer-nav-item">
                                            <a class="footer-nav-link"
                                                href="{{ url('/agb') }}">@lang('AGB')</a>
                                        </li>
                                    @endif
                                </ul>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <div class="row mt-5 text-dark text-center ">
                <div class="col-12 " style="background: #FCFCFC;
            padding: 20px;">
                    @lang('Copyright ') <?= date('Y') ?> | @lang('All Rights Reserved')
                </div>
            </div>
        </footer>

        <!-- WhatsApp Icon Rabia-->
        {{-- <a href="#" class="whatsapp-float" data-toggle="modal" data-target="#whatsappModal">
        <i class="fab fa-whatsapp my-float"></i>
    </a>

    <!-- WhatsApp Modal Rabia -->
    <div class="modal fade" id="whatsappModal" tabindex="-1" role="dialog"
        aria-labelledby="whatsappModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="whatsappModalLabel"><?php echo app('translator')->get('Write us a message'); ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" class="cross">&times;</span>
                    </button>
                </div>
                <div class="modal-body pt-5 pb-5">
                    <div class="chat-bubble ">
                        <p><?php echo app('translator')->get('Hallo'); ?> ðŸ‘‹</p>
                        <p> <?php echo app('translator')->get('Hello from Hamburg. How can we help you ?'); ?> </p>
                    </div>
                    <!-- WhatsApp Modal Rabia end-->

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary open-btn"
                        onclick="openWhatsAppChat()"><?php echo app('translator')->get('Open chat'); ?></button>
                </div>
            </div>
        </div>
    </div> --}}

        @include('includes.cookie-consent-banner')

        <!--footer end-->

    </div>

    <!-- page wrapper end -->
    <!-- Captcha popup content -->
    {{--
<div id="verifyCaptchaModal" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="verifyCaptchaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="verifyCaptchaModalLabel">Captcha Verification</h5>
            </div>
            <div class="modal-body">
                <!-- Include your captcha form here -->
                <form method="POST" id="recaptchaForm" action="{{ url('verify-captcha') }}">
                    @csrf
                    <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY', '6LfT5c0pAAAAAGPT1C3zYPkkL8iZhuwacCxQj19J') }}" data-callback="onRecaptchaSuccess"></div>
                    @if ($errors->has('g-recaptcha-response'))
                        <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                    @endif

                    <button type="submit" class="btn btn-primary">Verify</button>
                </form>

            </div>
        </div>
    </div>
</div>
--}}

    <!--back-to-top start-->

    {{-- <div class="scroll-top" style="z-index: 1;"><a class="smoothscroll" href="#top"><i class="fas fa-angle-up"></i></a></div> --}}

    <!--back-to-top end-->

    <script src="{{ asset('/frontend/js/theme-plugin.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('/frontend/js/theme-script.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('/frontend/js/slick.min.js') }}?v={{ getOption('version') }}"></script>
    <script src="{{ asset('/frontend/js/script.js') }}?v={{ getOption('version') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"
        integrity="sha512-IsNh5E3eYy3tr/JiX2Yx4vsCujtkhwl7SLqgnwLNgf04Hrt9BT9SXlLlZlWx+OK4ndzAoALhsMNcCmkggjZB1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    {{-- axios --}}
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    {{--    <script src='https://www.google.com/recaptcha/api.js'></script> --}}

    @stack('script')

    <script type="text/javascript">
        //newsletter

        $('#newsletter-form').on('submit', function(e) {
            e.preventDefault()
            $('#show-news-message').html('')
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ url('/newsletter') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success == false || data.success == "false") {
                        var arr = Object.keys(data.errors);
                        var arr_val = Object.values(data.errors);
                        for (var i = 0; i < arr.length; i++) {
                            $('.' + arr[i] + '-error').text(arr_val[i][0])
                        }
                    } else if (data.error || data.error == 'true') {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#show-news-message').html(alertBox);
                    } else {
                        var alertBox = '<div class="alert alert-success" alert-dismissable">' + data
                            .message + '</div>';
                        $('#show-news-message').html(alertBox);
                        $('#newsletter-form')[0].reset()
                    }

                }
            });

        })
    </script>

    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '387012469616698');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=387012469616698&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->
    @php
        $host = request()->getHost();

    @endphp

    {{-- @if (!request()->cookie('captcha_verified') && !auth()->check() && $host !== 'localhost' && $host !== '127.0.0.1')
    <script>
        // Call your jQuery modal here
        $(document).ready(function(){
            $('#verifyCaptchaModal').modal('show');
        });
        document.getElementById('recaptchaForm').addEventListener('submit', function(event) {
            var response = grecaptcha.getResponse();
            if (response.length === 0) {
                // reCAPTCHA not completed
                event.preventDefault();
                alert('Please complete the reCAPTCHA');
            }else{
                $('#verifyCaptchaModal').modal('hide')
            }
        });
</script>
@endif --}}


    <!-- WhatsApp Modal Rabia -->
    {{-- <script>
    $(document).ready(function() {

        $('.whatsapp-float').click(function() {
            $('#whatsappModal').modal('show');
        });
    });
</script> --}}

    <script>
        function openWhatsAppChat() {
            window.open('https://api.whatsapp.com/send?phone=4915906705359&text=Hello', '_blank');
        }
    </script>
    <!-- WhatsApp Modal Rabia end-->

    <script src="{{ asset('js/app.js') }}" defer></script>

    <!--Start of Tawk.to Script-->

    {{-- <script>
    var Tawk_API = Tawk_API || {},
        Tawk_LoadStart = new Date();

    // Create the Tawk.to script element with the new widget ID
    (function() {
        var s1 = document.createElement("script"),
            s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/6408aaa331ebfa0fe7f1698b/1gr0tl4er';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();

    // Initialize Tawk_API
    window.Tawk_API = window.Tawk_API || {};
    window.Tawk_LoadStart = new Date();

    // Function to show the widget and set attributes
    function showTawkWidget() {
        Tawk_API.setAttributes({
            name: '{{ @Auth::user()->name }}',
            email: '{{ @Auth::user()->email }}',
            phone: '{{ @Auth::user()->mobile }}',
            hash: '{{ @Auth::user()->email }}',
        }, function(error) {});

        Tawk_API.maximize(); // Open the Tawk.to chat widget
    }

    // Add click event listener to the button
    document.querySelector('.tawk-toggle').addEventListener('click', function() {
        showTawkWidget();
    });

    // Hide the widget on load
    var hideWidgetOnLoad = function() {
        if (Tawk_API.hideWidget) {
            Tawk_API.hideWidget(); // Hide the widget initially
        }
    };

    // Set the widget's position using xOffset and yOffset
    function setPosition(xOffset, yOffset) {
        if (Tawk_API.setPosition) {
            Tawk_API.setPosition({
                xOffset: xOffset, // Horizontal offset
                yOffset: yOffset // Vertical offset
            });
        }
    }

    // Ensure the widget is hidden initially and check its visibility
    var checkWidgetVisibility = function() {
        if (Tawk_API && typeof Tawk_API.hideWidget === 'function') {
            hideWidgetOnLoad();
        } else {
            setTimeout(checkWidgetVisibility, 100); // Check again after 100ms
        }
    };

    // Call to set the position after widget loads
    Tawk_API.onLoad = function() {
        setPosition(20, 50); // Set widget 20px from right and 50px from bottom
        console.log("Widget loaded and position set");
    };

    checkWidgetVisibility();
</script> --}}


</body>

</html>
