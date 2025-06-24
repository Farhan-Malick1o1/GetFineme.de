@php
    $currentLocale = app()->getLocale();

@endphp


@extends('layout/appLatest')
@section('title', __('FineMe'))
@section('content')
    {{-- HomePage Testimonial Animation --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const container = document.querySelector(".testiContainer");

            let scrollAmount = 0;
            const scrollStep = 3; // Scroll pixels at each interval
            const scrollSpeed = 30; // Speed of scrolling (lower is faster)

            function autoScroll() {
                // Scroll the container by a small amount
                container.scrollLeft += scrollStep;
                scrollAmount += scrollStep;

                // Reset to start of scroll when reaching the end
                if (scrollAmount >= container.scrollWidth - container.clientWidth) {
                    scrollAmount = 0;
                    container.scrollLeft = 0;
                }
            }

            // Set interval for the auto-scrolling effect
            setInterval(autoScroll, scrollSpeed);
        });
    </script>
    {{-- HomePage Categories Animation --}}
    {{-- <script>
        window.onload = function() {
            const container = document.querySelector('.category-container');
            let scrollAmount = 0;
            const scrollStep = 2; // Smaller step for mobile
            const scrollSpeed = 20; // Faster scroll for mobile

            function autoScroll() {
                // Scroll the container by a small amount
                container.scrollLeft += scrollStep;
                scrollAmount += scrollStep;

                // Reset to start of scroll when reaching the end
                if (scrollAmount >= container.scrollWidth - container.clientWidth) {
                    scrollAmount = 0;
                    container.scrollLeft = 0;
                }
            }

            // Set interval for the auto-scrolling effect
            setInterval(autoScroll, scrollSpeed);
        }
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get all category-box elements
            const categories = document.querySelectorAll('.category-box');

            categories.forEach(category => {
                category.addEventListener('click', function() {
                    // Get the category name from data-name attribute
                    const categoryName = this.getAttribute('data-name');

                    // Set the category name in the searchTopic input
                    document.getElementById('searchTopic').value = categoryName;

                    // Scroll smoothly to the form
                    document.getElementById('searchForm').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            });
        });

        // Auto-scrolling functionality
        window.onload = function() {
            const container = document.querySelector('.category-container');
            let scrollAmount = 0;
            const scrollStep = 2;
            const scrollSpeed = 20;

            function autoScroll() {
                container.scrollLeft += scrollStep;
                scrollAmount += scrollStep;

                // Reset to start of scroll when reaching the end
                if (scrollAmount >= container.scrollWidth - container.clientWidth) {
                    scrollAmount = 0;
                    container.scrollLeft = 0;
                }
            }

            // Set interval for the auto-scrolling effect
            setInterval(autoScroll, scrollSpeed);
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .withoutBGText {
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
        }

        .tag {
            display: flex;
            align-items: center;
            justify-content: center;
            color: grey !important;
        }

        .tag:hover {
            color: white !important;
        }

        /* Styling for the text with background image */
        .highlighted-text {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;
            padding: 1%;
            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }

        .highlighted-text::before {
            content: '';
            position: absolute;
            top: 27%;
            left: 28%;
            width: 42%;
            height: 46%;
            background-image: url("{{ asset('frontend/images/partnership/brushHighlight.svg') }}");
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        /* Styling for the text with background image */
        .highlighted-textBuchen {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;
            padding: 1%;
            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }

        .highlighted-textBuchen::before {
            content: '';
            position: absolute;
            top: 30%;
            left: 11%;
            width: 79%;
            height: 50%;
            background-image: url(frontend/images/partnership/brushHighlight.svg);
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        /* Styling for the text with background image */
        .highlighted-textUmweltfreundlichen {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;
            padding: 1%;
            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }

        .highlighted-textUmweltfreundlichen::before {
            content: '';
            position: absolute;
            top: 22%;
            left: 17%;
            width: 64%;
            height: 57%;
            background-image: url(frontend/images/partnership/Umweltfreundlichen.svg);
            background-size: cover;
            /* background-position: center; */
            z-index: -1;
        }

        .highlighted-textDeiner {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;
            padding: 1%;
            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }

        .highlighted-textDeiner::before {
            content: '';
            position: absolute;
            top: 22%;
            left: 0%;
            width: 100%;
            height: 57%;
            background-image: url(frontend/images/partnership/Umweltfreundlichen.svg);
            background-size: cover;
            /* background-position: center; */
            z-index: -1;
        }

        .highlighted-textUnsere {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;
            padding: 1%;
            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }

        .highlighted-textUnsere::before {
            content: '';
            position: absolute;
            top: 23%;
            left: 11%;
            width: 82%;
            height: 58%;
            background-image: url(frontend/images/partnership/Unsere.svg);
            background-size: cover;
            /* background-position: center; */
            z-index: -1;
        }

        .highlighted-textFragen {
            position: relative;
            font-family: poppins;
            font-size: 3rem;
            font-weight: 550;
            line-height: normal;
            text-align: left;
            color: #000;
            display: inline-block;
            padding: 1%;
            z-index: 1;
            /* Higher z-index to ensure text is above the background image */
        }

        .highlighted-textFragen::before {
            content: '';
            position: absolute;
            top: 22%;
            left: 0%;
            width: 100%;
            height: 57%;
            background-image: url(frontend/images/partnership/brushHighlight.svg);
            background-size: cover;
            /* background-position: center; */
            z-index: -1;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="{{ asset('/frontend/css/index.css') }}?v={{ getOption('version') }}" rel="stylesheet" />

    {{-- Banner Section --}}
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-lg-7">
                <h2 class="bannerText">
                    {{ __('Dein Beauty-Termin') }}<br>
                    <span class="dash">–</span> {{ __('Wann und wo es dir passt!') }}
                </h2>
                <h3 class="bannerText2">
                    {{ __('Im Salon oder bequem bei dir zu Hause.') }}


                    <br>



                    <form method="post" id="searchForm" action="#" autocomplete="off" class="">
                        @csrf
                        <div class="custom-input-group">
                            <!-- Topic Search Input -->
                            <input type="text" name="topic" id="searchTopic" class="form-control"
                                placeholder="Suche Kategorie: z.B. Friseure" aria-label="Search" value="">
                            <input type="hidden" name="category_id" id="category_id">

                            <!-- Location Input with Icon -->
                            <div class="second-input-group">
                                <span class="input-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                <input type="text" name="location" class="form-control"
                                    placeholder="{{ __('Adresse z.B. Oldenburg') }}" aria-label="Location"
                                    id="SearchGoogleLocation">
                                <input type="hidden" name="latitude" id="lat" />
                                <input type="hidden" name="longitude" id="long" />
                                <input type="hidden" name="city" id="city" />
                                <input type="hidden" name="country_code" id="country_code" />
                                <input type="hidden" name="country_name" id="country_name" />
                            </div>
                            <div class="third-input-group">
                                <span class="input-icon">
                                    <i class="fas fa-map-marker-alt langMark"></i>
                                </span>
                                {{-- <select id="langSelect" class="form-control">
                                    <option disabled {{ old('langSelect') ? '' : 'selected' }} value="">
                                        {{ __('Wähle') }}</option>
                                    @foreach ($language as $lang)
                                        <option value="{{ $lang->code }}" {{ $lang->code == 'de-DE' ? 'selected' : '' }}>
                                            {{ $lang->title }} ({{ $lang->code }})
                                        </option>
                                    @endforeach
                                </select> --}}
                            </div>
                            <style>
                                /* .custom-input-group {
                                                width: fit-content;
                                            } */

                                #langSelect {
                                    border: none;
                                    /* padding-bottom : 14px; */
                                }

                                .langMark {
                                    display: none;
                                }

                                @media (max-width: 768px) {
                                    .third-input-group {
                                        border: 1px solid #ccc;
                                    }

                                    .custom-input-group {
                                        width: 100%
                                    }

                                    .langMark {
                                        margin-top: 60px;
                                    }

                                    #langSelect {
                                        margin-left: 18px;
                                    }
                                }
                            </style>
                            <!-- Search Button -->
                            <div class="justify-content-end">
                                <button type="submit" class="btn custom-button submitBtn">Suchen</button>
                            </div>

                            <!-- Category List (if applicable) -->
                            <div class="topic-list" style="">
                                <strong>@lang('Recent Search')</strong>

                                <ul class="p-0">
                                    {{-- @foreach ($categories as $category[4])
                                            <li data-id="{{ $category[4]->id }}" data-name="{{ $category[4]->name }}">
                                                {{ $category[4]->name }} <i class="far fa-circle float-end"></i>
                                            </li>
                                        @endforeach --}}
                                    @php
                                        $allowedCategories = ['Barbier', 'Friseure', 'Mobiler Friseur'];
                                    @endphp

                                    @foreach ($categories as $category)
                                        @if (in_array($category->name, $allowedCategories))
                                            <li data-id="{{ $category->id }}" data-name="{{ $category->name }}">
                                                {{ $category->name }} <i class="far fa-circle float-end"></i>
                                            </li>
                                        @endif
                                    @endforeach

                                </ul>
                            </div>
                        </div>
                        <style>
                            @media (max-width: 576px) {
                                .bannerText {
                                    font-size: 32px !important;
                                }
                            }

                            .topic-list {
                                font-size: 15px;
                            }
                        </style>
                        <!-- Static Popular Categories -->
                        <br>
                        <div class="tag-container">
                            <div class="mt-1 pop">Popular</div>
                            @php
                                // Swap the first and second categories
                                $temp = $categories[0];
                                $categories[0] = $categories[5];
                                $categories[5] = $temp;
                            @endphp

                            {{-- @foreach ($categories as $category)
                                <div class="tag" data-id="{{ $category->id }}" data-name="{{ $category->name }}">
                                    {{ $category->name }}
                                </div>
                            @endforeach --}}
                            @php
                                $allowedCategories = ['Barbier', 'Friseure', 'Mobiler Friseur'];
                            @endphp

                            @foreach ($categories as $category)
                                @php
                                    $translated = $category->translations[$currentLocale] ?? null;
                                    $translatedName = $translated['name'] ?? $category->name;
                                    $translatedSlug = $translated['slug'] ?? $category->cat_slug;
                                @endphp

                                @if (in_array($translatedName, $allowedCategories))
                                    <div class="tag" data-id="{{ $category->id }}"
                                        data-name="{{ strtolower($translatedName) }}" data-slug="{{ $translatedSlug }}">
                                        {{ $translatedName }}
                                    </div>
                                @endif
                            @endforeach

                        </div>
                    </form>


                    <script>
                        const categoryTranslations = {!! json_encode(
                            $categories->mapWithKeys(function ($category) {
                                return [$category->id => $category->translations];
                            }),
                        ) !!};

                        const categoryNameToId = {!! json_encode(
                            $categories->mapWithKeys(function ($cat) {
                                return [strtolower($cat->name) => $cat->id];
                            }),
                        ) !!};
                    </script>

            </div>
            <div class="col-lg-5 ">
                {{-- <video width="320" height="240" controls class="video-styling"> --}}
                <video autoplay loop muted playsinline class="video-smooth-diagonal">
                    <source src="{{ asset('frontend/bannerVideo.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                {{-- <img src="{{ asset('frontend/header/Component.svg') }}" alt="banner" class="imageForMobile"> --}}
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9">
                <p class="bannerText2 ">Entwickelt in Europa, Deutschland<img
                        src="{{ asset('frontend/header/germany.png') }}" width="46px" alt="">
                    {{ __('und von Kunden
                                                            geliebt ❤️ Weltweit von über
                                                            10000 Beauty-Salons und mobilen Beauty Dienstleistern vertraut.') }}
                </p>
                <br>

            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="scrollable-container">
                    <img src="{{ asset('frontend/header/1.svg') }}" class="" alt="banner">
                    <img src="{{ asset('frontend/header/2.svg') }}" class="ml-5" alt="banner">
                    <img src="{{ asset('frontend/header/3.svg') }}" class="ml-5" alt="banner">
                    <img src="{{ asset('frontend/header/4.svg') }}" class="ml-5" alt="banner">
                    <img src="{{ asset('frontend/header/5.svg') }}" class="ml-5" alt="banner">
                    <img src="{{ asset('frontend/header/6.svg') }}" class="ml-5" alt="banner">
                    <img src="{{ asset('frontend/header/7.svg') }}" class="ml-5" alt="banner">
                    <img src="{{ asset('frontend/header/8.svg') }}" class="ml-5" alt="banner">
                    <img src="{{ asset('frontend/header/9.svg') }}" class="ml-5" alt="banner">
                    <img src="{{ asset('frontend/header/10.svg') }}" class="ml-5" alt="banner">
                </div>
            </div>
        </div>
    </div>
    {{-- Feature Section --}}
    <div class="container-fluid bg-white conFluid">
        <div class="container ">
            <div class="row">

                <div class="col-12 colHeading text-left">
                    <span class="highlighted-text">{{ __('So Funktioniert Es!') }}</span>
                </div>



            </div>
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon iconsOnHover">
                            <img src="{{ asset('frontend/header/section1.svg') }}" class="img1" alt="banner">

                        </div>
                        <div class="feature-title ">
                            {{ __('Wähle deinen Standort') }}

                        </div>
                        <div class="feature-description ">
                            {{ __('Gib deinen Standort ein und entdecke Beauty-Services in deiner Nähe.') }}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon iconsOnHover">
                            <img src="{{ asset('frontend/header/compo2.svg') }}" class="img1" alt="banner">

                        </div>
                        <div class="feature-title ">
                            {{ __('Wähle deinen mobilen Dienstleister oder Salon!') }}

                        </div>
                        <div class="feature-description ">
                            {{ __('Finde deinen Beauty-Profi – mobil oder im Salon – ganz nach deinen Wünschen.') }}


                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon iconsOnHover">
                            <img src="{{ asset('frontend/header/compo3.svg') }}" class="img1" alt="banner">
                        </div>
                        <div class="feature-title ">
                            {{ __('Erhalte deinen personalisierten Termin.') }}
                        </div>
                        <div class="feature-description ">
                            {{ __('Buche jetzt. Bezahle online oder vor Ort und genieße deinen persönlichen Beauty-Termin.') }}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Categories Section --}}
    <div class="container-fluid bg-white conFluid text-center">
        <div class="container conFluid">
            <div class="row">
                <div class="col-12 col-md-8 offset-md-2">

                    <span class="Cate-text ">{{ __('Welche Dienstleistungen möchtest du') }}<span
                            class="highlighted-textBuchen Cate-text ">{{ __('buchen') }}</span> ?
                    </span>
                </div>
            </div>
            <div class="row category-container mt-5">
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Nägel">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/Nagel.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Nägel</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Friseure">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/Friseure.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Friseure</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Massagen">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/Massagen.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Massagen</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Kosmetik">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/Kosmetik.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Kosmetik</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Fußpflege">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/flege.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Fußpflege</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Barbier">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/Barbier.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Barbier</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Stylist">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/Stylist.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Stylist</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Hundefriseur">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/Hundefriseur.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Hundefriseur</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-box" data-name="Mobiler Friseur">
                        <div class="category-icon">
                            <img src="{{ asset('frontend/header/MobilerFriseur.svg') }}" class="" alt="banner">
                        </div>
                        <div class="category-title">Mobiler Friseur</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get all category-box elements
            const categories = document.querySelectorAll('.category-box');

            categories.forEach(category => {
                category.addEventListener('click', function() {
                    // Get the category name from data-name attribute
                    const categoryName = this.getAttribute('data-name');

                    // Set the category name in the searchTopic input
                    document.getElementById('searchTopic').value = categoryName;

                    // Scroll smoothly to the form
                    document.getElementById('searchForm').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            });
        });
    </script> --}}

    {{-- Was Kunden über uns sagen  Section --}}
    <div class="container-fluid bg-white text-center py-5">
        <!-- Title Section (Static) -->
        <div class="container">
            <div class="icon-circle mb-2">
                <img src="{{ asset('frontend/header/uber.svg') }}" alt="banner" class="">
            </div>
            <div class="row justify-content-center mb-4">
                <div class="col-md-9">
                    <h2 class="section-title-uber">{{ __('Was Kunden Über Uns Sagen') }}</h2>
                </div>
            </div>
        </div>

        <!-- Testimonials Section (Scrolling) -->
        <div class="container testiContainer">
            <div class="row testiRow">
                <!-- Testimonial 1 -->
                <div class="col-md-4">
                    <div class="testimonial-box">
                        {{-- <div class="rating">⭐⭐⭐⭐⭐ 4.8</div> --}}
                        <br>
                        <p class="testimonial-text ">Dank FineMe habe ich endlich die
                            perfekte mobile Friseurin gefunden! Kein Stress mehr, einfach online buchen und sie kommt zu mir
                            nach Hause. So einfach und bequem – ich kann es nur jedem empfehlen!</p>
                        <div class="testimonial-footer">
                            <div class="row">
                                {{-- <div class="col-md-2 forMobileView">
                                    <img src="{{ asset('frontend/header/avatar.svg') }}" alt="Avatar"
                                        class="imgAvatar">
                                </div>
                                <div class="col-md-10 forMobileViewtext">
                                    <div class="row">
                                        <div class="col-12 testimonial-name">Lukas Schneider</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 testimonial-role">Barber</div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="col-md-4">
                    <img src="{{ asset('frontend/header/tes1.jpg') }}" alt="Avatar" class="image-Box">
                </div>
                <!-- Testimonial 3 -->
                <div class="col-md-4">
                    <div class="testimonial-box">
                        {{-- <div class="rating">⭐⭐⭐⭐⭐ 4.8</div> --}}
                        <br>
                        <p class="testimonial-text ">Mit FineMe spare ich so viel Zeit!
                            Wir können als Familie entspannt bleiben, denn unser mobiler Friseur kommt direkt zu uns nach
                            Hause. So haben wir mehr gemeinsame Momente und weniger Stress!</p>
                        <div class="testimonial-footer">
                            <div class="row">
                                {{-- <div class="col-md-2 forMobileView">
                                    <img src="{{ asset('frontend/header/avatar.svg') }}" alt="Avatar"
                                        class="imgAvatar">
                                </div>
                                <div class="col-md-10 forMobileViewtext">
                                    <div class="row">
                                        <div class="col-12 testimonial-name">Lukas Schneider</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 testimonial-role">Barber</div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 4 -->
                <div class="col-md-4">
                    <img src="{{ asset('frontend/header/test2.jpg') }}" alt="Avatar" class="image-Box">
                </div>

                <!-- Testimonial 5 -->
                <div class="col-md-4">
                    <div class="testimonial-box">
                        {{-- <div class="rating">⭐⭐⭐⭐⭐ 4.8</div> --}}
                        <br>
                        <p class="testimonial-text ">FineMe hat meinen Alltag
                            revolutioniert. Ich kann meinen Friseurtermin schnell und unkompliziert buchen – ganz nach
                            meinem Zeitplan. Ein professioneller Service, der perfekt zu meinem beruflichen Leben passt!</p>
                        <div class="testimonial-footer">
                            <div class="row">
                                {{-- <div class="col-md-2 forMobileView">
                                    <img src="{{ asset('frontend/header/avatar.svg') }}" alt="Avatar"
                                        class="imgAvatar">
                                </div>
                                <div class="col-md-10 forMobileViewtext">
                                    <div class="row">
                                        <div class="col-12 testimonial-name">Lukas Schneider</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 testimonial-role">Barber</div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 6 -->
                <div class="col-md-4">
                    <img src="{{ asset('frontend/header/tes3.jpg') }}" alt="Avatar" class="image-Box">
                </div>
                <!-- Testimonial 7 -->
                <div class="col-md-4">
                    <div class="testimonial-box">
                        {{-- <div class="rating">⭐⭐⭐⭐⭐ 4.8</div> --}}
                        <br>
                        <p class="testimonial-text ">Dank FineMe muss ich mir keine
                            Gedanken mehr über den Weg zum Friseur machen. Die mobile Buchung ist perfekt für mich, und der
                            Friseur kommt direkt zu mir – barrierefrei und ohne Stress. Ein echter Gewinn an Lebensqualität!
                        </p>
                        <div class="testimonial-footer">
                            <div class="row">
                                {{-- <div class="col-md-2 forMobileView">
                                    <img src="{{ asset('frontend/header/avatar.svg') }}" alt="Avatar"
                                        class="imgAvatar">
                                </div>
                                <div class="col-md-10 forMobileViewtext">
                                    <div class="row">
                                        <div class="col-12 testimonial-name">Lukas Schneider</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 testimonial-role">Barber</div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 8 -->
                <div class="col-md-4">
                    <img src="{{ asset('frontend/header/test4.jpg') }}" alt="Avatar" class="image-Box">
                </div>
            </div>
        </div>
    </div>
    {{-- Promo Section --}}
    <div class="container-fluid bg-white text-center py-5">
        <div class="container conFluid">
            <div class="row promo-section">
                <div class="col-md-4 promo-image-container">
                    <img src="{{ asset('frontend/header/promo.svg') }}" alt="Beauty Expert"
                        class="img-fluid promo-image">
                </div>
                <div class="col-md-8 promo-content">
                    <h2 class="">Sie Sind Beauty-Experte?<br>Entdecken Sie Die
                        Online-Terminbuchung!</h2>
                    <p class=" promoTextSize">Werde Teil von FineMe und gewinne neue
                        Kunden – alles über eine einfache App!</p>
                    <a href="{{ url('partner/register') }}" class="btn btn-light">Jetzt registrieren</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const promoImage = document.querySelector('.promo-image');
            const promoImageContainer = document.querySelector('.promo-image-container');

            promoImage.addEventListener('mouseover', function() {
                if (window.innerWidth >= 768) { // Only zoom on larger screens
                    promoImage.style.transform = 'scale(1.15)';
                    promoImageContainer.style.height = `${promoImage.offsetHeight * 0.6 }px`;
                }
            });

            promoImage.addEventListener('mouseout', function() {
                if (window.innerWidth >= 768) { // Only reset on larger screens
                    promoImage.style.transform = 'scale(1)';
                    promoImageContainer.style.height = 'auto';
                }
            });
        });
    </script>
    {{-- Wie Tragen Section --}}
    <div class="container-fluid bg-white conFluid text-center">
        <div class="container conFluid">
            <div class="icon-circle mb-2">
                <img src="{{ asset('frontend/header/Tragen.svg') }}" alt="banner" class="">
            </div>
            <div class="col-12 colHeading">
                <h1 class="section-title">Wie tragen wir zu einer </h1>
                <h1 class="section-title"><span
                        class="highlighted-textUmweltfreundlichen section-title ">umweltfreundlichen</span>Welt bei? </h1>
            </div>

            <div class="row">
                <div class="col-md-4 tragen-box">
                    <div class="tragen-icon iconsOnHover">
                        <img src="{{ asset('frontend/header/tragen1.svg') }}" alt="banner" class="img1">
                    </div>
                    <div class="tragen-title">Nachhaltigkeit leicht gemacht
                    </div>
                    <div class="tragen-text ">
                        Buche Anbieter, die umweltfreundliche Produkte nutzen und Chemikalien reduzieren.

                    </div>
                </div>
                <div class="col-md-4 tragen-box">
                    <div class="tragen-icon iconsOnHover">
                        <img src="{{ asset('frontend/header/tragen2.svg') }}" alt="banner" class="img1">
                    </div>
                    <div class="tragen-title">CO2-Fußabdruck minimieren
                    </div>
                    <div class="tragen-text ">
                        Optimierte Routen und Terminplanung sparen dir Zeit und schonen die Umwelt.
                    </div>
                </div>
                <div class="col-md-4 tragen-box">
                    <div class="tragen-icon iconsOnHover">
                        <img src="{{ asset('frontend/header/tragen3.svg') }}" alt="banner" class="img1">
                    </div>
                    <div class="tragen-title">Innovativ und umweltfreundlich</div>
                    <div class="tragen-text ">
                        FineMe arbeitet digital und papierlos – für dich und die Umwelt.

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Mobile Beauty Section --}}
    <div class="container-fluid bg-white text-center py-5">
        <div class="container conFluid">
            <div class="col-12 colHeading">
                <h1 class="mobileBeautyHeading">Buche Jetzt Mobile Beauty-Profis In </h1>
                <h1 class="mobileBeautyHeading"><span class="highlighted-textDeiner mobileBeautyHeading">Deiner
                        Nähe!</span> </h1>
            </div>
            <h1 class="mb-4 "><span class="highlight"></span></h1>
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-4 d-flex flex-column justify-content-center text-start order-md-1">
                    <ul class="list-unstyled">
                        <li class="mb-4 d-flex align-items-start">
                            <img src="{{ asset('frontend/header/mobileSci.svg') }}" alt="icon"
                                class="me-2 mobileIcon">
                            <div>
                                <span class="mobileSubHeadings">Bequem zu Hause</span><br>
                                <span class="mobileTextSize ">Gönn dir professionelle
                                    Beauty-Services, ohne das Haus zu verlassen.</span>
                            </div>
                        </li>
                        <li class="mb-4 d-flex align-items-start">
                            <img src="{{ asset('frontend/header/mobileSci.svg') }}" alt="icon"
                                class="me-2 mobileIcon">
                            <div>
                                <span class="mobileSubHeadings">Flexibel buchen</span><br>
                                <span class="mobileTextSize ">Ob im Salon oder mobil,
                                    finde deinen perfekten Termin.</span>
                            </div>
                        </li>
                        <li class="mb-4 d-flex align-items-start">
                            <img src="{{ asset('frontend/header/mobileSci.svg') }}" alt="icon"
                                class="me-2 mobileIcon">
                            <div>
                                <span class="mobileSubHeadings">Grün und schön</span><br>
                                <span class="mobileTextSize ">Wähle Anbieter, die auf
                                    umweltfreundliche Produkte setzen.</span>
                            </div>
                        </li>
                    </ul>
                </div>


                <!-- Center Column (Phone with Map) -->
                <div class="col-md-4 order-3 order-md-2">
                    <div class="mobile-map-container position-relative">
                        <img src="{{ asset('frontend/header/mobileSci2.svg') }}" alt="Mobile phone with map"
                            class="img-fluid mobile-image">

                        <!-- Icon Overlay with Hover Effect (1) -->
                        <div class="icon-overlay position-absolute" style="width: 12%; top: 40%; left: 45%;">
                            <img src="{{ asset('frontend/header/F-icon.svg') }}" alt="F Icon" class="icon-hover">
                            <div class="hover-image">
                                <img src="{{ asset('frontend/header/hover-image1.svg') }}" alt="Hover Image 1">
                            </div>
                        </div>

                        <!-- Icon Overlay with Hover Effect (2) -->
                        <div class="icon-overlay position-absolute" style="width: 12%; top: 19%; left: 50%;">
                            <img src="{{ asset('frontend/header/F-icon.svg') }}" alt="F Icon" class="icon-hover">
                            <div class="hover-image">
                                <img src="{{ asset('frontend/header/hover-image1.svg') }}" alt="Hover Image 2">
                            </div>
                        </div>

                        <!-- Icon Overlay with Hover Effect (3) -->
                        <div class="icon-overlay position-absolute" style="width: 12%; top: 27%; left: 16%;">
                            <img src="{{ asset('frontend/header/F-icon.svg') }}" alt="F Icon" class="icon-hover">
                            <div class="hover-image">
                                <img src="{{ asset('frontend/header/hover-image1.svg') }}" alt="Hover Image 3">
                            </div>
                        </div>

                        <!-- Icon Overlay with Hover Effect (4) -->
                        <div class="icon-overlay position-absolute" style="width: 12%; top: 32%; left: 70%;">
                            <img src="{{ asset('frontend/header/F-icon.svg') }}" alt="F Icon" class="icon-hover">
                            <div class="hover-image">
                                <img src="{{ asset('frontend/header/hover-image1.svg') }}" alt="Hover Image 4">
                            </div>
                        </div>

                        <!-- Icon Overlay with Hover Effect (5) -->
                        <div class="icon-overlay position-absolute" style="width: 12%; top: 42%; left: 21%;">
                            <img src="{{ asset('frontend/header/F-icon.svg') }}" alt="F Icon" class="icon-hover">
                            <div class="hover-image">
                                <img src="{{ asset('frontend/header/hover-image1.svg') }}" alt="Hover Image 5">
                            </div>
                        </div>

                        <!-- Icon Overlay with Hover Effect (6) -->
                        <div class="icon-overlay position-absolute" style="width: 12%; top: 60%; left: 20%;">
                            <img src="{{ asset('frontend/header/F-icon.svg') }}" alt="F Icon" class="icon-hover">
                            <div class="hover-image">
                                <img src="{{ asset('frontend/header/hover-image1.svg') }}" alt="Hover Image 6">
                            </div>
                        </div>

                        <!-- Icon Overlay with Hover Effect (7) -->
                        <div class="icon-overlay position-absolute" style="width: 12%; top: 64%; left: 66%;">
                            <img src="{{ asset('frontend/header/F-icon.svg') }}" alt="F Icon" class="icon-hover">
                            <div class="hover-image">
                                <img src="{{ asset('frontend/header/hover-image1.svg') }}" alt="Hover Image 7">
                            </div>
                        </div>

                        <!-- Icon Overlay with Hover Effect (8) -->
                        <div class="icon-overlay position-absolute" style="width: 12%; top: 49%; left: 75%;">
                            <img src="{{ asset('frontend/header/F-icon.svg') }}" alt="F Icon" class="icon-hover">
                            <div class="hover-image">
                                <img src="{{ asset('frontend/header/hover-image1.svg') }}" alt="Hover Image 8">
                            </div>
                        </div>

                        <!-- Book Now Button -->
                        <div class="button text-center">
                            <a id="dynamic-btn" href="" class="btn btn-primary mt-4">Jetzt buchen</a>
                        </div>
                    </div>

                    <!-- Add CSS for hover and positioning -->
                    <style>
                        .mobile-map-container {
                            position: relative;
                            display: inline-block;
                        }

                        .icon-overlay {
                            width: 30px;
                            height: 30px;
                            position: relative;
                        }

                        .icon-hover {
                            width: 100%;
                            transition: transform 0.3s;
                        }

                        .icon-hover:hover {
                            transform: scale(1.2);
                            /* Enlarge on hover */
                        }

                        .hover-image {
                            display: none;
                            /* Hidden by default */
                            position: absolute;
                            top: 150%;
                            /* Adjust to position the image directly on top of the icon */
                            left: 50%;
                            transform: translate(-50%, -100%);
                            width: 60px;
                            /* Adjust width if needed */
                            height: auto;
                        }

                        .icon-overlay:hover .hover-image {
                            display: block;
                            /* Show the hover image on icon hover */
                        }

                        .mobile-image {
                            display: block;
                            max-width: 100%;
                            height: auto;
                        }

                        #dynamic-btn:hover {
                            background-color: #8F702D;
                            border-radius: 8px;
                        }
                    </style>

                </div>


                <!-- Right Column -->
                <div class="col-md-4 d-flex flex-column justify-content-center text-start order-md-3">
                    <ul class="list-unstyled">
                        <li class="mb-4 d-flex align-items-start">
                            <img src="{{ asset('frontend/header/mobileSci.svg') }}" alt="icon"
                                class="me-2 mobileIcon">
                            <div>
                                <span class="mobileSubHeadings">Top-Profis</span><br>
                                <span class="mobileTextSize ">Buche die besten
                                    Stylisten in deiner Nähe und genieße erstklassigen Service.</span>
                            </div>
                        </li>
                        <li class="mb-4 d-flex align-items-start">
                            <img src="{{ asset('frontend/header/mobileSci.svg') }}" alt="icon"
                                class="me-2 mobileIcon">
                            <div>
                                <span class="mobileSubHeadings">Transparente Preise</span><br>
                                <span class="mobileTextSize ">Vergleiche einfach und
                                    schnell, um den besten Service zu finden.</span>
                            </div>
                        </li>
                        <li class="mb-4 d-flex align-items-start">
                            <img src="{{ asset('frontend/header/mobileSci.svg') }}" alt="icon"
                                class="me-2 mobileIcon">
                            <div>
                                <span class="mobileSubHeadings">Deine Beauty-Erfahrung</span><br>
                                <span class="mobileTextSize ">Gestalte deinen Service
                                    so, wie er perfekt zu dir passt.</span>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
    {{-- Holen App Section --}}
    <div class="container-fluid bg-white text-center py-5">
        <div class="container conFluid bg-primary AppHolen">
            <div class="row">
                <div class="col-md-6">
                    <div class="col-12 colHeading">
                        <span class="HolenText">Holen Sie Sich Noch Heute <span
                                class=" highlighted-textUnsere text-white">Unsere
                                App</span></span>
                    </div>
                    @foreach ($app_section as $app_data)
                        <div class="app_link_img">
                            <a href="{{ $app_data->android_app_url }}" target="_blank">
                                <img class=" mb-2" height="50px"
                                    src="{{ asset('/frontend/images/mobile_app/android.png') }}" alt="">
                            </a>
                            <a href="{{ $app_data->ios_app_url }}" target="_blank">
                                <img class="mb-2" height="50px"
                                    src="{{ asset('/frontend/images/mobile_app/ios.png') }}" alt="">
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="col-md-6 mobileImageInHolen">
                    <img src="{{ asset('frontend/header/holenapp.svg') }}" alt="" class="animate-image">
                </div>
            </div>
        </div>
    </div>
    {{-- Fragen Section --}}
    <div class="container-fluid bg-white text-center py-5">
        <div class="container conFluid bg-primary FragenBg py-4">
            <div class="col-12 colHeading">
                <span class="highlighted-textFragen">Fragen?</span>
                <h2 class="text-dark mb-4 fragen">Wir haben Antworten.</h2>
            </div>

            <!-- FAQ Accordion -->
            <div class="accordion bg-white" id="faqAccordion">
                @foreach ($faqs as $key => $faq)
                    @if ($faq->type == 'customer')
                        <!-- Question 1 -->
                        <div class="card cardsBox">
                            <div class="card-header bg-white" id="headingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                        data-target="#collapse{{ $key }}" aria-expanded="true"
                                        aria-controls="collapseOne">
                                        <span class="fragenFont">
                                            @lang($faq->question)
                                        </span>
                                    </button>
                                </h2>
                            </div>

                            <div id="collapse{{ $key }}" class="collapse" aria-labelledby="headingOne"
                                data-parent="#faqAccordion">
                                <div class="card-body cardBody text-start  ">
                                    <span class="ml-5 fragenFont">
                                        @lang($faq->answer)
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- Countries Section --}}
    <div class="container-fluid bg-white text-center py-5">
        <div class="container bg-white text-center py-5">
            <div class="custom-inner-container py-4">
                <h2 class="custom-heading text-dark mb-5">Finden Sie mobile Beauty Dienstleister überall in Deutschland
                </h2>

                <!-- Scrollable Section -->
                <div class="custom-scrollable-section">
                    <div class="custom-row mt-4 locations-grid" id="">
                        <!-- City Card Example -->
                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/aachen') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Aachen.svg') }}" class="custom-card-img-left"
                                    alt="Aachen">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Aachen</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/bergisch') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Bergisch.svg') }}"
                                    class="custom-card-img-left" alt="Bergisch">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Bergisch</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/berlin') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Berlin.svg') }}" class="custom-card-img-left"
                                    alt="Berlin">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Berlin</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/bielefeld') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Bielefeld.svg') }}"
                                    class="custom-card-img-left" alt="Bielefeld">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Bielefeld</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <!-- Add more cities as needed -->
                    </div>
                    <div class="custom-row mt-4 locations-grid" id="">
                        <!-- City Card Example -->
                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/bochum') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Bochum.svg') }}" class="custom-card-img-left"
                                    alt="Bochum">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Bochum</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/bonn') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Bonn.svg') }}" class="custom-card-img-left"
                                    alt="Bonn">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Bonn</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/braunschweig') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Braunschweig.svg') }}"
                                    class="custom-card-img-left" alt="Braunschweig">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Braunschweig</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/bremen') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Bremen.svg') }}"
                                    class="custom-card-img-left" alt="Bremen">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Bremen</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <!-- Add more cities as needed -->
                    </div>
                    <div class="custom-row mt-4 locations-grid" id="">
                        <!-- City Card Example -->
                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/chemnitz') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Chemnitz.svg') }}"
                                    class="custom-card-img-left" alt="Chemnitz">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Chemnitz</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/dortmund') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Dortmund.svg') }}"
                                    class="custom-card-img-left" alt="Dortmund">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Dortmund</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/dresden') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Dresden.svg') }}"
                                    class="custom-card-img-left" alt="Dresden">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Dresden</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/duesseldorf') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Dldorf.svg') }}"
                                    class="custom-card-img-left" alt="Düsseldorf">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Düsseldorf</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <!-- Add more cities as needed -->
                    </div>
                    <div class="custom-row mt-4 locations-grid" id="more-locations" style="display: none;">
                        <!-- City Card Example -->
                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/duisburg') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Duisburg.svg') }}"
                                    class="custom-card-img-left" alt="Duisburg">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Duisburg</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/erfurt') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Erfurt.svg') }}"
                                    class="custom-card-img-left" alt="Erfurt">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Erfurt</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/essen') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Essen2.svg') }}"
                                    class="custom-card-img-left" alt="Essen">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Essen</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <div class="custom-col mb-3">
                            <a href="{{ url('de-DE/mobiler-friseur/frankfurt') }}" style="text-decoration:none"
                                class=" text-dark custom-card d-flex flex-row">
                                <img src="{{ asset('frontend/header/country/Frankfurt.svg') }}"
                                    class="custom-card-img-left" alt="Frankfurt">
                                <div class="custom-card-body text-start">
                                    <h5 class="custom-card-title">Frankfurt</h5>
                                    {{-- <p class="custom-card-text">239 Dienstleister</p> --}}
                                </div>
                            </a>
                        </div>

                        <!-- Add more cities as needed -->
                    </div>

                </div>
                <!-- End Scrollable Section -->
                <div class="button-container">
                    <button id="load-more" class="custom-btn mt-4 p-3">Mehr laden</button>
                    {{-- <button id="hide-more" class="custom-btn btn btn-danger mt-4" style="display:none;">Verbergen</button> --}}
                </div>
                <style>
                    #load-more {
                        border-radius: 35px;
                        padding: 10px;
                    }

                    /* Container for buttons */
                    .button-container {
                        text-align: center;
                        margin-top: 20px;
                        /* Adjust margin as needed */
                    }

                    /* Button styling */
                    .custom-btn {
                        margin: 5px;
                        /* Adjust margin to space buttons if needed */
                    }
                </style>

            </div>
        </div>
    </div>



@endsection

@php
    $api_key = App\Models\Setting::getOption('GOOGLE_MAP_API_KEY');
@endphp
@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var baseUrl = "{{ url('mobiler-friseur') }}";
            var categoryName = "mobiler-friseur"; // Set the category name

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var lon = position.coords.longitude;

                    // Reverse geocoding to get city name from latitude and longitude
                    var geocodingUrl =
                        `https://maps.googleapis.com/maps/api/geocode/json?latlng=${lat},${lon}&key=YOUR_API_KEY`;

                    fetch(geocodingUrl)
                        .then(response => response.json())
                        .then(data => {
                            var city = "default-city"; // Default city name
                            var results = data.results;

                            if (results.length > 0) {
                                // Find the city in the address components
                                for (var i = 0; i < results[0].address_components.length; i++) {
                                    var component = results[0].address_components[i];
                                    if (component.types.includes("locality")) {
                                        city = component.long_name;
                                        break;
                                    }
                                }
                            }

                            // Construct the URL with category, current city, and user's location
                            var url =
                                `${baseUrl}/${categoryName}/${encodeURIComponent(city)}/${lat}/${lon}`;

                            // Update the button's href attribute
                            var btn = document.getElementById('dynamic-btn');
                            btn.href = url;
                            btn.addEventListener('click', function(e) {
                                e.preventDefault();
                                window.location.href = url;
                            });
                        })
                        .catch(error => console.error('Error getting city', error));

                }, function(error) {
                    console.error('Error getting location', error);
                });
            } else {
                console.error('Geolocation not supported by this browser.');
            }
        });
    </script>

    {{-- <script src='https://www.google.com/recaptcha/api.js'></script> --}}
    <script src="https://www.google.com/recaptcha/api.js?render={{ env('NOCAPTCHA_SITEKEY') }}" async defer></script>
    {{-- HomePage MobileImage Animation --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const image = document.querySelector(".animate-image");

            function animateOnScroll() {
                const imagePosition = image.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;

                if (imagePosition < screenPosition) {
                    image.classList.add("animate-image");
                }
            }

            window.addEventListener("scroll", animateOnScroll);
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var loadMoreBtn = document.getElementById('load-more');
            var hideMoreBtn = document.getElementById('hide-more');
            var moreLocations = document.getElementById('more-locations');

            loadMoreBtn.addEventListener('click', function() {
                moreLocations.style.display = 'flex'; // Show new content
                loadMoreBtn.style.display = 'none'; // Hide "Load More" button
                hideMoreBtn.style.display = 'block'; // Show "Hide" button
            });

            hideMoreBtn.addEventListener('click', function() {
                moreLocations.style.display = 'none'; // Hide new content
                hideMoreBtn.style.display = 'none'; // Hide "Hide" button
                loadMoreBtn.style.display = 'block'; // Show "Load More" button again
            });
        });
    </script>

    <script>
        function onReCaptchaSuccess(token) {
            // Handle successful reCAPTCHA here (optional)
        }

        grecaptcha.ready(function() {
            grecaptcha.execute('{{ env('NOCAPTCHA_SITEKEY') }}', {
                action: 'homepage'
            }).then(function(token) {
                onReCaptchaSuccess(token);
            });
        });
    </script>

    <script>
        $('#searchTopic').on('click', function() {
            $('.topic-list').show();
        });

        $('body').click(function(evt) {
            if (evt.target.id != "searchTopic") {
                $('.topic-list').hide();
            }
        });

        $('#searchTopic').on('keyup', function() {
            var value = $(this).val();
            $('.topic-list').show();
        });

        $('.topic-list ul li').on('click', function() {
            var name = $(this).data('name');
            var id = $(this).data('id');
            $('#searchTopic').val(name);
            $('input[name="category_id"]').val(id);
            $('.topic-list').hide();
            // Prevent form from submitting and reloading the page
            event.preventDefault();
            updateFormUrl();
        });

        // Handle clicks on static popular categories
        $('.tag').on('click', function(event) {
            var name = $(this).data('name');
            var id = $(this).data('id');
            $('#searchTopic').val(name);
            $('input[name="category_id"]').val(id);
            // Prevent form from submitting and reloading the page
            event.preventDefault();
            // Add any logic here to process the form submission via JavaScript
            console.log('Form will not submit');
        });

        $('#SearchGoogleLocation').on("keypress", function(e) {
            if (e.keyCode == 13) {
                var searchValue = $(this).val();
                $('#searchTopic').val(searchValue);
                if (searchValue.length > 0) {
                    var item = $('.topic-list ul li[data-name="' + searchValue + '"]');
                    if (item.length > 0) {
                        var name = item.data('name');
                        var id = item.data('id');
                        $('#searchTopic').val(name);
                        $('input[name="category_id"]').val(id);
                    }
                    $('.topic-list').hide();
                    // Prevent form from submitting and reloading the page
                    event.preventDefault();
                    console.log('Form submission prevented');
                    return false;
                }
            }
        });
    </script>

    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ getOption('GOOGLE_MAP_API_KEY') }}&region=DE&language=de&callback=initMap&v=weekly&libraries=places"
        async></script>

    <script>
        function initMap() {
            currentLocation()
            //initAutocomplete()
            $(document).ready(function() {
                initAutocomplete();
                currentLocation();
                $('.submitBtn').removeClass('disabled');
            });
        }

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
            //console.log("586" + searchBox);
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

                    // Extract city from address components
                    let city = null;
                    place.address_components.forEach((component) => {
                        if (component.types.includes('locality')) {
                            city = component.long_name;
                        }
                        if (component.types.includes('country')) {
                            countryCode = component.short_name;
                            countryName = component.long_name;
                            $('#country_code').val(countryCode);
                            $('#country_name').val(countryName);

                        }
                    });
                    if (city) {
                        $('input[name="city"]').val(city);
                    }
                    updateFormUrl();
                    $('.submitBtn').removeClass('disabled')
                });
            });
        }

        function currentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                console.log("Geolocation is not supported by this browser.");
            }
        }

        function showPosition(position) {
            //our action
            $('input[name="longitude"]').val(position.coords.longitude)
            $('input[name="latitude"]').val(position.coords.latitude)
        }

        function getReverseGeocodingData(lat, lng) {
            var latlng = new google.maps.LatLng(parseFloat(lat), parseFloat(lng));
            // This is making the Geocode request
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                'latLng': latlng
            }, (results, status) => {
                // This is checking to see if the Geoeode Status is OK before proceeding
                if (status == google.maps.GeocoderStatus.OK) {
                    //console.log(results[0]);
                    var address = (results[0].formatted_address);
                    var city = "";
                    for (var i = 0; i < results[0].address_components.length; i++) {
                        var addressType = results[0].address_components[i].types[0];
                        if (addressType == "locality") {
                            city = results[0].address_components[i].long_name;
                            break; // Once city is found, exit the loop
                        }
                    }
                    // Log the city name
                    $('#SearchGoogleLocation').val(address);

                    //console.log("City Before save " + city);
                    if (city != "" || city != null) {
                        $('input[name="city"]').val(city);
                        //$('#city').val(city);
                        city = city.toLowerCase();
                    } else {
                        city = "berlin";
                    }
                    //console.log("City After save " + city);
                    var categoryName = $('#searchTopic').val();
                    //var categoryName   =   $('input[name="topic"]').val();
                    if (categoryName) {
                        categoryName = categoryName.toLowerCase();
                    }

                    updateFormUrl();

                    $('.submitBtn').removeClass('disabled')
                }
            });
        }
        // Construct SEO-friendly URL
        // function updateFormUrl() {
        //     var catName = $('input[name="topic"]').val();
        //     if (catName == "" || catName == null || catName == "undefined") {
        //         catName = $('#searchTopic').val().toLowerCase();
        //     }

        //     if (catName == "Mobiler Friseur" || catName == "mobiler friseur") {
        //         catName = "mobiler-friseur";
        //     }

        //     var city = $('input[name="city"]').val();
        //     if (city == "" || city == null || city == "undefined") {
        //         city = $('#city').val();
        //     }

        //     catName = catName.toLowerCase();
        //     if (catName == "" || catName == null || catName == "undefined") {
        //         catName = "all";
        //     }
        //     city = city.toLowerCase();
        //     if (city == "" || city == null || city == "undefined") {
        //         city = "all";
        //     }
        //     var url = '/';
        //     url += encodeURIComponent(catName) + '/' + encodeURIComponent(city);
        //     var formUrl = '{{ url('/') }}' + url;
        //     $('#searchForm').attr('action', formUrl);

        // }
        function updateFormUrl() {
            const categoryInput = $('input[name="topic"]').val().trim().toLowerCase();
            const city = $('input[name="city"]').val().toLowerCase() || 'berlin';
            // const locale = $('#langSelect').val();
            const locale = $('#langSelect').val() || 'de-DE';

            let catSlug = 'all';

            $('.tag').each(function() {
                const tagName = $(this).data('name');
                if (tagName === categoryInput) {
                    catSlug = $(this).data('slug') || tagName;
                }
            });

            const url = `/${locale}/${encodeURIComponent(catSlug)}/${encodeURIComponent(city)}`;
            $('#searchForm').attr('action', url);
        }
    </script>
    {{-- <script>
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const catNameRaw = document.getElementById('searchTopic').value.trim().toLowerCase();
            const cityRaw = document.getElementById('city').value.trim().toLowerCase();
            const lang = document.getElementById('langSelect').value;

            if (!catNameRaw) {
                alert('Bitte wähle eine Kategorie.');
                return;
            }

            // Optional fallback for allowed static categories
            let catSlug = catNameRaw;
            if (catSlug === "friseure" || catSlug === "barbier") {
                // use as-is
            } else {
                // fallback: convert spaces to dash
                catSlug = catSlug.replace(/\s+/g, '-');
            }

            let city = cityRaw || 'all';

            const url = `/${lang}/${catSlug}/${encodeURIComponent(city)}`;

            window.location.href = url;
        });
    </script> --}}
    <script>
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const catInput = document.getElementById('searchTopic').value.trim().toLowerCase();
            const cityInput = document.getElementById('city').value.trim().toLowerCase() || 'berlin';
            // const selectedLocale = document.getElementById('langSelect').value;
            // const selectedLocale = document.getElementById('langSelect').value || 'de-DE';
            // const selectedLocale = document.getElementById('langSelect').value;
            const selectedCountryCode = document.getElementById('country_code').value.toLowerCase() || 'de-DE';

            switch (selectedCountryCode) {
                case 'de':
                    selectedLocale = 'de-DE';
                    break;
                case 'at':
                    selectedLocale = 'de-AT';
                    break;
                case 'ch':
                    selectedLocale = 'de-CH';
                    break;
                case 'nl':
                    selectedLocale = 'nl-NL';
                    break;
                case 'fr':
                    selectedLocale = 'fr-CH';
                    break;
                default:
                    selectedLocale = selectedCountryCode; // fallback
            }



            let catSlug = catInput;

            // Static manual translation for friseure and barbier
            if (catInput === 'friseure') {
                switch (selectedLocale) {
                    case 'de-DE':
                    case 'de-AT':
                        catSlug = 'friseur';
                        break;
                    case 'nl-NL':
                        catSlug = 'kapper';
                        break;
                    case 'de-CH':
                    case 'fr-CH':
                        catSlug = 'coiffeur';
                        break;
                    default:
                        catSlug = 'friseur';
                }
            } else if (catInput === 'barbier') {
                catSlug = 'barbier'; // same in all locales
            } else {
                // fallback: convert spaces to dash
                catSlug = catInput.replace(/\s+/g, '-');
            }

            const finalUrl =
                `/${selectedLocale}/${encodeURIComponent(catSlug)}/${encodeURIComponent(cityInput)}`;
            window.location.href =
                finalUrl;
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.9.6/lottie.min.js" type="text/javascript"></script>
@endpush
