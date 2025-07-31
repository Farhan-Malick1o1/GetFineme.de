 @php
     $segments = request()->segments(); // returns an array of URL segments
     $lastSegment = end($segments); // gets the last segment
 @endphp
 @extends('layout.app')

 @php

    //  dd($getSeoData);
     $introduction = '';
     if (isset($getSeoData->introduction) && $getSeoData->introduction != null) {
         $introduction = $getSeoData->introduction;
     }

     $keywords = '';
     if (isset($getSeoData->keyword) && $getSeoData->keyword != null) {
         $keywords = $getSeoData->keyword;
     }

     $title_h1 = '';
     if (isset($getSeoData->title_h1) && $getSeoData->title_h1 != null) {
         $title_h1 = $getSeoData->title_h1;
     }

     $title_h2 = '';
     if (isset($getSeoData->title_h2) && $getSeoData->title_h2 != null) {
         $title_h2 = $getSeoData->title_h2;
     }

     $end_long_text = '';
     if (isset($getSeoData->end_long_text) && $getSeoData->end_long_text != null) {
         $end_long_text = $getSeoData->end_long_text;
     }

     $city = '';
     if (isset($cityname) && $cityname != null) {
         $city = $cityname;
     } elseif (isset($getSeoData->city) && $getSeoData->city != null) {
         $city = $getSeoData->city;
     }

     $meta_keywords = 'Willkommen bei ' . ucfirst($keywords) . '✓Bewertungen✓Leistungen✓Preise✓Flexible Terminbuchung';
     $meta_description = '';
     if (isset($getSeoData->meta_description) && $getSeoData->meta_description != null) {
         $meta_description = $getSeoData->meta_description;
     }
    //  dd($getSeoData,$getSeoCityData);
    //  dd($title_h1,$title_h2,$city,$keywords,$meta_description);
 @endphp

 @section('search_meta_title', $title_h1)
 @section('meta_keywords', $meta_keywords)
 @section('meta_description', $meta_description)

 {{-- @section('title', getOption('site_name')) --}}
 @section('title', $title_h1)

 @section('content')
     <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

     <style type="text/css">
         #map {
             height: 100vh;
         }

         /* .badge-marker {
                                    background-color: white;
                                    width: 180px !important;
                                    color: #333;
                                    font-weight: 600;
                                    text-align: center;
                                    padding: 4px 10px;
                                    border-radius: 12px;
                                    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
                                    white-space: nowrap;
                                } */
     </style>


     <!-- Search Result -- Start Here -->
     <section class="searchResult-wrapper" style="padding: 0px 0px 0px 0px;">

         <div class="row px-0 mx-0 partners-listing-page">
             <input type="hidden" name="country_code" id="country_code" value="" />
             <input type="hidden" name="country_name" id="country_name" value="" />
             <!-- Mobile Search Box (Initial View) -->
             <div class="d-sm-none d-block p-3 search-bg">
                 <!-- Search Input Box -->
                 <div class="input-group shadow-sm border-0 animate-box" id="searchBox">
                     <span class="input-group-text bg-white border-0">
                         <img src="{{ asset('/frontend/PartnersPage/icons/search.png') }}" alt="Search" width="13">
                     </span>
                     <input type="text" class="form-control search-input border-0" placeholder="Barbier · Oldenburg"
                         id="searchTrigger"
                         value="{{ ucfirst($categoryname ?? ($normalized_cat_slug ?? '')) }} · {{ $city ?? '' }}"
                         readonly>
                 </div>
                 <form class="row" method="post" id="searchFormNew" action="#" autocomplete="off">
                     @csrf
                     <input type="hidden" name="latitude" value="{{ $lat ?? '' }}" />
                     <input type="hidden" name="longitude" value="{{ $long ?? '' }}" />
                     <input type="hidden" name="city" id="cityidMobile" value="{{ $city ?? '' }}" />
                     <input type="hidden" id="category_idMobile" name="category_idMobile" value="{{ $cat_id ?? '' }}" />

                     <!-- Expanded Search View -->
                     <div class="expanded-search p-3" id="expandedSearch">
                         <div class="d-flex justify-content-end margintop">
                             <span id="closeSearch" class="close-icon">&times;</span>
                         </div>
                         <div class="search-option position-relative">
                             <img src="{{ asset('/frontend/PartnersPage/icons/search.png') }}" alt="Search">
                             <input type="text" class="form-control search-input" id="categoryInputMobile"
                                 placeholder="Kategorie auswählen" autocomplete="off"
                                 value="{{ ucfirst($categoryname ?? ($normalized_cat_slug ?? '')) }}">
                            @php
                                        $allowedCategories = ['Barbier', 'Friseure', 'Mobiler Friseur'];
                                    @endphp

                             <ul id="categoryListMobile" class="dropdown-menu mt-1"
                                 style="display: none; margin: 0px 0px -188px -15px; max-height: 200px; overflow-y: auto; z-index: 1000; position: absolute; width: 100%;">
                                 @foreach ($categories as $category)
                                  @if (in_array($category->name, $allowedCategories))
                                     <li data-id-mobile="{{ $category->id }}"
                                         style="font-weight: 300; cursor: pointer; padding: 10px;">
                                         {{ $category->name }}
                                     </li>
                                        @endif
                                 @endforeach
                             </ul>
                         </div>
                         <style>
                             #categoryListMobile {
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

                             #categoryListMobile li {
                                 padding: 10px;
                                 cursor: pointer;
                             }

                             #categoryListMobile li:hover {
                                 background: #f0f0f0;
                             }
                         </style>
                         <script>
                             $(document).ready(function() {
                                 const $input = $('#categoryInputMobile');
                                 const $dropdown = $('#categoryListMobile');

                                 // Show dropdown on input focus or click
                                 $input.on('focus click', function() {
                                     $dropdown.fadeIn(200);
                                 });

                                 // Filter dropdown items while typing
                                 $input.on('input', function() {
                                     const value = $(this).val().toLowerCase();
                                     $dropdown.children('li').each(function() {
                                         const text = $(this).text().toLowerCase();
                                         $(this).toggle(text.includes(value));
                                     });
                                 });

                                 // Handle item selection
                                 $dropdown.on('click', 'li', function() {
                                     const text = $(this).text();
                                     const id = $(this).data('id-mobile');
                                     $input.val(text);
                                     $('#category_idMobile').val(id); // Hidden input for selected category
                                     $dropdown.fadeOut(150);
                                 });

                                 // Hide dropdown when clicking outside
                                 $(document).on('click', function(e) {
                                     if (!$(e.target).closest('.search-option').length) {
                                         $dropdown.fadeOut(150);
                                     }
                                 });
                             });
                         </script>

                         <div class="search-option">
                             <img src="{{ asset('/frontend/PartnersPage/icons/pin-location.png') }}" alt="Location">
                             <input type="text" class="form-control search-input" placeholder="26122, Oldenburg"
                                 id="SearchGoogleLocationMobile" value="{{ $loc ?? '' }}">
                         </div>
                         <input type="hidden" name="country_code_mobile" id="country_code_mobile" value="{{$locale = request()->segment(1)}}" />
                         <input type="hidden" name="country_name_mobile" id="country_name_mobile" value="" />
                     </div>
                 </form>
             </div>
             <script>
                 $(document).ready(function() {
                     const categoryInput = $('#categoryInputMobile');

                     const categoryList = $('#categoryListMobile');
                     const categoryIdField = $('#category_idMobile');
                     const cityInput = $('#cityidMobile');
                     const locationInput = $('#SearchGoogleLocationMobile');
                     const lang = '{{$locale = request()->segment(1)}}'; // Adjust dynamically if needed

                     // === CATEGORY SLUG CONVERSION ===
                     function generateCategorySlug(category, locale) {
                         category = category.toLowerCase().trim();
                         // alert(locale );
                         if (category === 'friseure' || category === 'Friseur') {
                             switch (locale) {
                                 case 'de':
                                 case 'de-DE':
                                 case 'de-AT':
                                     return 'friseure';
                                 case 'nl':
                                 case 'nl-NL':
                                     return 'kapper';
                                 case 'fr':
                                 case 'ch':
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

                     // === REDIRECT FUNCTION ===
                     function redirectToSearchMobile() {
                         const rawCategory = categoryInput.val().trim().toLowerCase();
                         const rawCity = cityInput.val().trim().toLowerCase() || 'all';
                         const countryCodeEl = document.getElementById('country_code_mobile');
                         let lang1 = (countryCodeEl && countryCodeEl.value) ? countryCodeEl.value.toLowerCase() : 'de-DE';

                         const catSlug = generateCategorySlug(rawCategory, lang1);
                         // alert(catSlug);
                         if (!catSlug || catSlug === 'de-DE/barbier') {
                             alert("Ungültige Kategorie. Bitte aus der Liste auswählen.");
                             return;
                         }
                         switch (lang1) {
                             case 'de':
                                 lang1 = 'de-DE';
                                 break;
                             case 'at':
                                 lang1 = 'de-AT';
                                 break;
                             case 'ch':
                                 lang1 = 'de-CH';
                                 break;
                             case 'nl':
                                 lang1 = 'nl-NL';
                                 break;
                             case 'fr':
                                 lang1 = 'fr-CH';
                                 break;

                         }
                         // alert( catSlug);
                         const finalUrl = `/${lang1}/${encodeURIComponent(catSlug)}/${encodeURIComponent(rawCity)}`;

                         window.location.href = finalUrl;
                     }

                     // === CATEGORY DROPDOWN ===
                     categoryInput.on('focus click', function() {
                         categoryList.fadeIn(200);
                     });

                     categoryInput.on('input', function() {
                         const value = $(this).val().toLowerCase();
                         categoryList.children('li').each(function() {
                             const text = $(this).text().toLowerCase();
                             $(this).toggle(text.includes(value));
                         });
                     });

                     categoryList.on('click', 'li', function() {
                         const text = $(this).text();
                         const id = $(this).data('id-mobile');
                         categoryInput.val(text);
                         categoryIdField.val(id);
                         categoryList.fadeOut(150);
                         if (cityInput.val()) {
                             redirectToSearchMobile();
                         }
                     });

                     // Hide dropdown if clicked outside input or list
                     $(document).on('click', function(e) {
                         if (!$(e.target).closest('#categoryInputMobile, #categoryListMobile').length) {
                             categoryList.fadeOut(150);
                         }
                     });

                     // === GOOGLE AUTOCOMPLETE ===
                     // function initAutocompleteMobile() {
                     //     const autocomplete = new google.maps.places.Autocomplete(locationInput[0]);
                     //     autocomplete.addListener('place_changed', function() {
                     //         const place = autocomplete.getPlace();
                     //         if (place.geometry && place.address_components) {
                     //             const cityComponent = place.address_components.find(component =>
                     //                 component.types.includes("locality") ||
                     //                 component.types.includes("administrative_area_level_1") ||
                     //                 component.types.includes("postal_town")
                     //             );
                     //             if (cityComponent) {
                     //                 const cityName = cityComponent.long_name.toLowerCase();
                     //                 cityInput.val(cityName);
                     //                 if (categoryInput.val()) {
                     //                     redirectToSearchMobile();
                     //                 }
                     //             }
                     //               if (component.types.includes('country')) {
                     //                 countryCode = component.short_name;
                     //                 countryName = component.long_name;
                     //                 $('#country_code_mobile').val(countryCode);
                     //                 $('#country_name_mobile').val(countryName);

                     //             }
                     //         }
                     //     });
                     // }
                     function initAutocompleteMobile() {
                         const autocomplete = new google.maps.places.Autocomplete(locationInput[0]);

                         autocomplete.addListener('place_changed', function() {
                             const place = autocomplete.getPlace();

                             if (place.geometry && place.address_components) {
                                 // Find city component
                                 const cityComponent = place.address_components.find(component =>
                                     component.types.includes("locality") ||
                                     component.types.includes("administrative_area_level_1") ||
                                     component.types.includes("postal_town")
                                 );

                                 // Find country component
                                 const countryComponent = place.address_components.find(component =>
                                     component.types.includes("country")
                                 );

                                 // Set city input
                                 if (cityComponent) {
                                     const cityName = cityComponent.long_name.toLowerCase();
                                     cityInput.val(cityName);
                                 }

                                 // Set country code and name
                                 if (countryComponent) {
                                     const countryCode = countryComponent.short_name;
                                     const countryName = countryComponent.long_name;
                                     $('#country_code_mobile').val(countryCode);
                                     $('#country_name_mobile').val(countryName);
                                 }

                                 // Call redirect only after both components are handled
                                 if (cityComponent && countryComponent && categoryInput.val()) {
                                     redirectToSearchMobile();
                                 }
                             }
                         });
                     }


                     locationInput.on('focus', function() {
                         initAutocompleteMobile();
                     });
                 });
             </script>

             <script>
                 const trigger = document.getElementById('searchTrigger');
                 const searchBox = document.getElementById('searchBox');
                 const expanded = document.getElementById('expandedSearch');
                 const closeBtn = document.getElementById('closeSearch');

                 trigger.addEventListener('click', () => {
                     // Animate search box out
                     searchBox.classList.add('box-hide');
                     setTimeout(() => {
                         searchBox.style.display = 'none';
                         expanded.style.display = 'block';
                         // Allow time for layout reflow before animating in
                         setTimeout(() => {
                             expanded.classList.add('expanded-show');
                         }, 10);
                     }, 300);
                 });

                 closeBtn.addEventListener('click', () => {
                     expanded.classList.remove('expanded-show');
                     setTimeout(() => {
                         expanded.style.display = 'none';
                         searchBox.style.display = 'flex'; // or 'block' if using block layout
                         setTimeout(() => {
                             searchBox.classList.remove('box-hide');
                         }, 10);
                     }, 300);
                 });
             </script>



             <!-- Left Side: Breadcrumb + Content (col-lg-6) -->
             <div class="col-lg-7 p-0 bg-position">
                 <div class="start-p px-md-5 p-3 py-md-3">
                     <!-- Badges section  -->
                     <div class="flex gap-2 mb-sm-3 mb-2">
                         <span
                             class="badge rounded-badge  text-base">{{ ucfirst($categoryname ?? ($normalized_cat_slug ?? '')) }}</span>
                         <span
                             class="badge rounded-badge  text-muted">{{ str_replace('+', ' ', ucfirst(strtolower(str_replace('-', ' ', $city ?? $lastSegment)))) }}</span>
                     </div>
                     <!-- Breadcrumb -->
                     <nav aria-label="breadcrumb">
                         <ol class="breadcrumb">
                             <li class="breadcrumb-item fs-sm fw-5"><a href="#">Home</a></li>
                             <li><i class="bi bi-chevron-right custom-chev-icon"></i></li>
                             <li class="breadcrumb-item fs-sm fw-5"><a
                                     href="#">{{ ucwords(strtolower(str_replace('-', ' ', $categoryname ?? ($normalized_cat_slug ?? '')))) }}</a>
                             </li>
                             <li><i class="bi bi-chevron-right custom-chev-icon"></i></li>
                             <li class="breadcrumb-item active" aria-current="page">
                                 {{ str_replace('+', ' ', ucfirst(strtolower(str_replace('-', ' ', $city ?? $lastSegment)))) }}
                             </li>
                         </ol>
                     </nav>
                     <!-- Title and Description -->


                     <div class="d-flex justify-content-between align-items-center flex-wrap">
                         <h1 class="fw-bold m-0 seoH1Mobile">
                             {{ ucwords(strtolower(str_replace('-', ' ', $categoryname ?? ($normalized_cat_slug ?? '')))) }}
                             in
                             {{ str_replace('+', ' ', ucfirst(strtolower(str_replace('-', ' ', $city ?? $lastSegment)))) }}
                         </h1>
                         <span class="text-muted mb-1 mb-lg-0 fs-sm fw-5">
                             {{-- @php
                            $displayCount = $totalCount > 0 ? $totalCount : rand(40, 300);
                        @endphp --}}

                             <a class="text-dark" href="#"><span id="totalCount"></span> Dienstleister gefunden</a>
                         </span>
                     </div>
                     @php
                         $h1 = '';
                         if (isset($title_h1) && $title_h1 != null) {
                             $h1 = $title_h1;
                         }

                         $intro = '';
                         if (isset($introduction) && $introduction != null) {
                             $intro = $introduction;
                         }
                         // dd($h1,$intro);
                     @endphp
                     {{-- <ul id="categoryListMobile" class="dropdown-menu">
                            @foreach ($categories as $category)

                                <li  style="font-weight: 100" >{{ $category->cat_slug }}</li>
                            @endforeach
                        </ul>
                         @php
                            // $categoryname = $category->cat_slug;
                            dd($categories);
                        @endphp --}}

                     <p class="text-secondary fs-sm fw-normal lh-18px">
                         {{ $intro ?? '' }}</p>

                     <style>
                         @media (max-width: 576px) {
                             .seoH1Mobile {
                                 padding: 12px 0px 5px 0px;
                                 line-height: 30px;
                                 font-size: 28px;
                             }
                         }
                     </style>
                 </div>
                 <div class="left-container">
                     <div class="row g-lg-4 g-2">
                         <!-- Barber Cards -->
                         <div id="showDataID">

                             <div id="resultDiv" class="mt-2"></div>

                             <div id="noResultDiv" class="mt-2"></div>
                             <!-- //ajax data load end -->
                         </div>
                     </div>
                   {{-- Desktop largest and nearby cities --}}
                     @php
                         // use Illuminate\Support\Str;

                         $locale = request()->segment(1);
                     @endphp

                     <div class="mobile-bg d-sm-block d-none">
                         <!-- Barbiere in den größten Städten -->
                         <div class="row listing-para">
                             <div class="col-12">
                                 <p class="fs-sm fw-bold">
                                     {{ ucwords(strtolower(str_replace('-', ' ', $categoryname ?? ($normalized_cat_slug ?? '')))) }}
                                     in
                                     den größten Städten</p>
                             </div>

                             @if ($largestCities->isEmpty())
                                 <p class="text-muted">Keine Städte gefunden.</p>
                             @else
                                 @foreach ($largestCities->chunk(8) as $chunk)
                                     <div class="col-4 content-list">
                                         <ul class="p-0">
                                             {{-- @foreach ($chunk as $largest_city)
                                                 <?php
                                                 $cleanUrl = str_replace(['https://getfineme.com', 'https://fineme.de'], '', $largest_city->url);

                                                 // Check and replace 'mobiler-friseure' with 'mobiler-friseur'
                                                 if (strpos($cleanUrl, 'mobiler-friseure') !== false) {
                                                     $cleanUrl = str_replace('mobiler-friseure', 'mobiler-friseur', $cleanUrl);
                                                 }
                                                 ?>
                                                 <li>
                                                     <a href="{{ url($cleanUrl) }}">
                                                         {{ $largest_city->city }}
                                                     </a>
                                                 </li>
                                             @endforeach --}}
                                             @foreach ($chunk as $largest_City)
                                                 @php
                                                     $categorySlug = Str::slug($largest_City->category_name);
                                                     $cityEncoded = rawurlencode($largest_City->city);
                                                 @endphp
                                                 <li>
                                                     <a href="{{ url("/{$locale}/{$categorySlug}/{$cityEncoded}") }}">
                                                         {{ ucfirst($largest_City->city) }}
                                                     </a>
                                                 </li>
                                             @endforeach
                                         </ul>
                                     </div>
                                 @endforeach
                             @endif
                         </div>

                         <!-- In der Umgebung -->
                         <div class="row">
                             <div class="col-12">
                                 <p class="fs-sm fw-bold">In der Umgebung</p>
                             </div>

                             @if ($nearbyCities->isEmpty())
                                 <p class="text-muted">Keine Städte gefunden.</p>
                             @else
                                 @foreach ($nearbyCities->chunk(8) as $chunk)
                                     <div class="col-4 content-list">
                                         <ul class="p-0">
                                             {{-- @foreach ($chunk as $Nearby_city)
                                                 <li>
                                                     <?php
                                                     $cleanUrl = str_replace(['https://getfineme.com', 'https://fineme.de'], '', $Nearby_city->url);

                                                     // Fix the spelling if 'mobiler-friseure' is found
                                                     if (strpos($cleanUrl, 'mobiler-friseure') !== false) {
                                                         $cleanUrl = str_replace('mobiler-friseure', 'mobiler-friseur', $cleanUrl);
                                                     }
                                                     ?>
                                                     <a href="{{ url($cleanUrl) }}">
                                                         {{ $Nearby_city->city }}
                                                     </a>
                                                 </li>
                                             @endforeach --}}
                                             @foreach ($chunk as $Nearby_city)
                                                 @php
                                                     $categorySlug = Str::slug($Nearby_city->category_name);
                                                     $cityEncoded = rawurlencode($Nearby_city->city);
                                                 @endphp
                                                 <li>
                                                     <a href="{{ url("/{$locale}/{$categorySlug}/{$cityEncoded}") }}">
                                                         {{ ucfirst($Nearby_city->city) }}
                                                     </a>
                                                 </li>
                                             @endforeach
                                         </ul>
                                     </div>
                                 @endforeach
                             @endif
                         </div>

                         <!-- Nach Dienstleistung -->
                         <div class="row">
                             <div class="col-12">
                                 <h2 class="fs-sm fw-bold">{{ $title_h2 ?? 'Default H2 Title' }}</h2>
                                 <p class="fs-sm text-grey lh-18px">
                                     {{ $end_long_text ?? 'Default long text content goes here.' }}
                                 </p>
                             </div>
                         </div>
                     </div>

                 </div>
                 {{-- Mobile Largest and Nearby Cities --}}
                 @php
                     // use Illuminate\Support\Str;

                     // Get locale from URL
                     $locale = request()->segment(1);
                 @endphp

                 <div class="mobile-bg d-sm-none d-block">
                     <!-- content: Barbiere in den größten Städten -->
                     <div class="row listing-para">
                         <div class="col-12">
                             <p class="fs-sm fw-bold">{{ ucfirst($categoryname ?? ($normalized_cat_slug ?? '')) }} in den
                                 größten
                                 Städten</p>
                         </div>

                         @if ($largestCities->isEmpty())
                             <p class="text-muted">Keine Städte gefunden.</p>
                         @else
                             @foreach ($largestCities->chunk(8) as $chunk)
                                 <div class="col-4 content-list">
                                     <ul class="p-0">
                                         @foreach ($chunk as $largest_City)
                                             @php
                                                 $categorySlug = Str::slug($largest_City->category_name);
                                                 $cityEncoded = rawurlencode($largest_City->city);
                                             @endphp
                                             <li>
                                                 <a href="{{ url("/{$locale}/{$categorySlug}/{$cityEncoded}") }}">
                                                    {{ ucfirst($largest_City->city) }}

                                                 </a>
                                             </li>
                                         @endforeach
                                     </ul>
                                 </div>
                             @endforeach
                         @endif
                     </div>

                     <!-- content: In der Umgebung -->
                     <div class="row">
                         <div class="col-12">
                             <p class="fs-sm fw-bold">In der Umgebung</p>
                         </div>

                         @if ($nearbyCities->isEmpty())
                             <p class="text-muted">Keine Städte gefunden.</p>
                         @else
                             @foreach ($nearbyCities->chunk(8) as $chunk)
                                 <div class="col-4 content-list">
                                     <ul class="p-0">
                                         @foreach ($chunk as $Nearby_city)
                                             @php
                                                 $categorySlug = Str::slug($Nearby_city->category_name);
                                                 $cityEncoded = rawurlencode($Nearby_city->city);
                                             @endphp
                                             <li>
                                                 <a href="{{ url("/{$locale}/{$categorySlug}/{$cityEncoded}") }}">
                                                     {{ ucfirst($Nearby_city->city) }}

                                                 </a>
                                             </li>
                                         @endforeach
                                     </ul>
                                 </div>
                             @endforeach
                         @endif
                     </div>

                     <!-- content: Nach Dienstleistung -->
                     <div class="row">
                         <div class="col-12">
                             <p class="fs-sm fw-bold">{{ $title_h2 ?? '' }}</p>
                             <p class="fs-sm text-grey lh-18px">
                                 {{ $end_long_text ?? 'Default long text content goes here.' }}
                             </p>
                         </div>
                     </div>
                 </div>

             </div>

             <!-- Right Side: Map (col-lg-6) -->
             <div class="col-lg-5 p-lg-0">
                 <div class="lisiting-map-wrapper">
                     <div id="map"></div>
                 </div>
             </div>

             <!-- Backdrop -->
             <div id="mapBackdrop" style="display: none;"></div>

             <!-- Mobile Map Container -->
             <div id="mobileMapContainer">
                 <div class="map-drag-indicator"></div>
                 <div class="map-close-btn-container">
                     <button id="closeMobileMap">X</button>
                 </div>
                 <div id="mobileMap"></div>
             </div>

             <!-- Floating Map Button -->
             <img src="{{ asset('/frontend/PartnersPage/icons/mobilemap.svg') }}" class="map-float-btn" id="mapBtn"
                 alt="Map">
             <style>
                 .map-float-btn {
                     position: fixed;
                     bottom: 8%;
                     left: 50%;
                     transform: translateX(-50%);
                     z-index: 9999;
                     width: 102px;
                     height: 43px;
                     cursor: pointer;
                 }

                 @media (min-width: 768px) {
                     .map-float-btn {
                         display: none;
                     }
                 }

                 #mapBackdrop {
                     position: fixed;
                     top: 0;
                     left: 0;
                     width: 100vw;
                     height: 100vh;
                     background: rgba(0, 0, 0, 0.3);
                     backdrop-filter: blur(5px);
                     z-index: 9998;
                     display: none;
                 }

                 #mobileMapContainer {
                     display: none;
                     position: fixed;
                     bottom: 0;
                     left: 0;
                     width: 100vw;
                     height: 50vh;
                     background: #fff;
                     z-index: 9999;
                     border-top-left-radius: 16px;
                     border-top-right-radius: 16px;
                     box-shadow: 0 -2px 12px rgba(0, 0, 0, 0.15);
                     transition: height 0.3s ease;
                     overflow: hidden;
                     touch-action: pan-y;
                 }

                 .map-close-btn-container {
                     position: absolute;
                     top: 10px;
                     right: 15px;
                     z-index: 100000;
                 }

                 #closeMobileMap {
                     background: #ff4d4d;
                     color: white;
                     border: none;
                     padding: 3px 10px;
                     border-radius: 50%;
                     font-size: 16px;
                     cursor: pointer;
                 }

                 #mobileMap {
                     width: 100%;
                     height: 100%;
                 }

                 .map-drag-indicator {
                     width: 50px;
                     height: 5px;
                     background: #ccc;
                     border-radius: 5px;
                     margin: 10px auto 0;
                 }
             </style>
             <script>
                 const mapBtn = document.getElementById('mapBtn');
                 const mapContainer = document.getElementById('mobileMapContainer');
                 const mapBackdrop = document.getElementById('mapBackdrop');
                 const closeMapBtn = document.getElementById('closeMobileMap');

                 let isDragging = false;
                 let startY = 0;
                 let currentHeight = 50; // starts at 50%

                 function openMap() {
                     mapBackdrop.style.display = 'block';
                     mapContainer.style.display = 'block';
                     mapContainer.style.height = '50vh';
                     currentHeight = 50;
                 }

                 function closeMap() {
                     mapBackdrop.style.display = 'none';
                     mapContainer.style.display = 'none';
                     currentHeight = 50;
                 }

                 mapBtn.addEventListener('click', openMap);
                 closeMapBtn.addEventListener('click', closeMap);
                 mapBackdrop.addEventListener('click', closeMap);

                 // Only allow swipe up to expand to full
                 mapContainer.addEventListener('touchstart', function(e) {
                     isDragging = true;
                     startY = e.touches[0].clientY;
                 });

                 mapContainer.addEventListener('touchmove', function(e) {
                     if (!isDragging) return;
                     let currentY = e.touches[0].clientY;
                     let diff = startY - currentY;

                     // Swipe Up: go fullscreen
                     if (diff > 50 && currentHeight === 50) {
                         mapContainer.style.height = '90vh';
                         currentHeight = 100;
                     }

                     // Swipe Down disabled intentionally
                 });

                 mapContainer.addEventListener('touchend', function() {
                     isDragging = false;
                 });
             </script>
         </div>


     </section>

 @endsection


 @push('script')
     <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

     {{-- Mobile map script  --}}
     <script>
         let mobileMap; // Store mobile map instance globally

         document.getElementById('mapBtn').addEventListener('click', function() {
             document.getElementById('mobileMapContainer').style.display = 'block';

             const partnersData = window.partnersDataForMap || [];
             const bounds = [];

             if (!mobileMap) {
                 mobileMap = L.map('mobileMap');
                 L.tileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mobileMap);

                 if (partnersData && partnersData.features) {
                     partnersData.features.forEach(feature => {
                         const coords = feature.geometry.coordinates;
                         const latLng = {
                             lat: coords[1],
                             lng: coords[0]
                         };
                         const partner = feature.properties;

                         let partner_cover_photo;
                         if (!partner.cover_photo || partner.cover_photo === "undefined" || partner
                             .cover_photo === "https://fineme.de/") {
                             partner_cover_photo = "{{ asset('map-icon.png') }}";
                         } else {
                             partner_cover_photo = partner.cover_photo;
                         }

                         // Marker with custom divIcon
                         // const marker = L.marker(latLng, {
                         //     icon: L.divIcon({
                         //         className: 'custom-badge-marker',
                         //         html: `<div class="badge-marker">${partner.shop_name}</div>`,
                         //        iconSize: [null, 30],
                         //         iconAnchor: [50, 15],
                         //         popupAnchor: [0, -15]
                         //     })
                         // }).addTo(mobileMap);
                         const marker = L.marker(latLng, {
                             icon: L.icon({
                                 iconUrl: 'https://maps.gstatic.com/mapfiles/api-3/images/spotlight-poi2.png', // URL for Google location icon
                                 iconAnchor: [12, 41], // Anchor point of the icon
                                 popupAnchor: [0, -
                                     41
                                 ] // Position of the popup relative to the icon
                             })
                         }).addTo(mobileMap);

                         // Popup content
                         const popupContent = `
                            <div class="map-card-wrapper">
                                <div class="map-card-img-wrapper">
                                    <a href="${partner.profile_link}" class="d-block">
                                        <img src="${partner_cover_photo}" alt="${partner.shop_name}" />
                                    </a>
                                </div>
                                <div class="map-card-info-wrapper">
                                    <h4><a href="${partner.profile_link}">${partner.shop_name}</a></h4>
                                    <label class="sub-srv">${partner.category}</label>
                                    <ul class="mapCard-info-list">
                                        <li>
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span>${partner.address}</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-location-arrow"></i>
                                            <span>${partner.distance} km entfernt</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-clock"></i>
                                            <span>Open: ${(partner.open_time ?? '9 AM')} - ${(partner.close_time ?? '5 PM')}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        `;

                         marker.bindPopup(popupContent);
                         bounds.push([latLng.lat, latLng.lng]);
                     });
                 }

                 if (bounds.length > 0) {
                     mobileMap.fitBounds(bounds, {
                         padding: [30, 30]
                     });
                 }

             } else {
                 mobileMap.invalidateSize();
             }
         });

         document.getElementById('closeMobileMap').addEventListener('click', function() {
             document.getElementById('mobileMapContainer').style.display = 'none';
         });
     </script>
     {{-- mobile map script end --}}

     <script>
         let latitude = $('input[name="latitude"]').val();
         let longitude = $('input[name="longitude"]').val();
         let category_id = $('input[name="category_id"]').val();
         // let category_id = $('#filter_cat_id :selected').val();
         // console.log("Category ID : " + category_id);
         let radius = $('input[name="distanceRadius"]').val();
         let cityname = $('input[name="city"]').val();
         let user_id = "{{ isset($_GET['user_id']) ? $_GET['user_id'] : '' }}";
         // alert("lat" + latitude + "long" + longitude + "cat_id" + category_id + " user " + user_id);
         let is_self_service_provider = 0;
         let open_now = 0;
         let service_name = "";
         let desired_date = "all";
         let service_type = null;
         let gender_id = null;

         let per_page = 10;
         let rate = 0;
         let total_page = 1;
         let distance = 50;
         let min_distance = 0;
         let page = 0;
         let sortBy = 'bestMatch';
         getAjaxPosts();

         $('.searchShorting').on('change', function() {
             sortBy = $(this).val()
             page = 0
             getAjaxPosts();
         })

         $('.category').on('change', function() {
             category_id = $(this).val();
             $('input[name="category_id"]').val(category_id);
             //filter_cat_id
             var selectedCategory = $('#filter_cat_id :selected').text().toLowerCase().replace(/\s/g, '-');
             selectedCategory = selectedCategory.replace(/ä/g, 'ae');
             selectedCategory = selectedCategory.replace(/ö/g, 'oe');
             selectedCategory = selectedCategory.replace(/ü/g, 'ue');
             if (selectedCategory === "mobiler-friseur") {
                 selectedCategory = "mobiler-friseur";
             }

             // if(selectedCategory == "mobiler friseur") {
             //     selectedCategory = "mobiler-friseur";
             // }

             var url = new URL(window.location.href);
             var protocol = url.protocol;
             var hostname = url.hostname;
             var port = url.port;
             var pathname = url.pathname;

             var urlPathnameArr = pathname.split('/');
             if (urlPathnameArr.length >= 3) {
                 var urlCatName = urlPathnameArr[1];
                 var urlCityName = urlPathnameArr[2];

                 var newUrl = protocol + "//" + hostname;
                 if (port === "8000") {
                     newUrl += ":" + port;
                 }
                 newUrl += "/" + selectedCategory + "/" + urlCityName;

                 history.pushState(null, null, newUrl);

                 // window.location.href = newUrl;
                 // window.location.assign(newUrl);
                 //console.log(newUrl);
             }


             page = 0
             getAjaxPosts();
         })

         $('#search_by_service_name').on('keyup', function() {
             page = 0
             //$('.loading').show();
         })

         //setup before functions
         var typingTimer; //timer identifier
         var doneTypingInterval = 1000; //time in ms, 5 seconds for example
         var $input = $('#search_by_service_name');

         //on keyup, start the countdown
         $input.on('keyup', function() {
             clearTimeout(typingTimer);
             typingTimer = setTimeout(doneTyping, doneTypingInterval);
         });

         //on keydown, clear the countdown
         $input.on('keydown', function() {
             clearTimeout(typingTimer);
         });

         //user is "finished typing," do something
         function doneTyping() {
             //do something
             service_name = $input.val();
             page = 0;
             getAjaxPosts()
         }

         //if click view mobile worker
         $('input[name="is_self_service_provider"]').on('click', function() {
             if ($('input[name="is_self_service_provider"]').is(":checked")) {
                 is_self_service_provider = 1
             } else {
                 is_self_service_provider = 0
             }
             //call function
             page = 0
             getAjaxPosts()
         })


         //if click open now
         $('input[name="open_now"]').on('click', function() {
             if ($('input[name="open_now"]').is(":checked")) {
                 open_now = 1
             } else {
                 open_now = 0
             }
             //call filter function
             filter()
         })
         //if click rate
         $('input[name="rate"]').on('click', function() {
             if ($('input[name="rate"]').is(":checked")) {
                 rate = $('input[name="rate"]:checked').val()
             } else {
                 rate = 0
             }
             //call filter function
             filter()
         })

         //if click distance
         $("#slider-range").slider({
             range: true,
             min: 0,
             max: 50,
             values: [0, 50],
             slide: function(event, ui) {
                 $("#distanceRadius").val(ui.values[0] + " - " + ui.values[1] + " " + "Km");
                 radius = ui.values[1];
                 distance = ui.values[1];
                 min_distance = ui.values[0];
                 page = 0
                 getAjaxPosts()
             }
         });

         $("#distanceRadius").val($("#slider-range").slider("values", 0) +
             " - " + $("#slider-range").slider("values", 1) + " " + "Km");


         $('input[name="gender_id"]').on('click', function() {
             gender_id = $(this).val();
             page = 0
             getAjaxPosts();
         })


         async function getAjaxPosts(page = 1) {
             $('.loading').show();
             try {
                 const response = await axios.get("/filter-search-data", {
                     params: {
                         sortBy: sortBy,
                         latitude: latitude,
                         longitude: longitude,
                         category_id: category_id,
                         service_name: service_name,
                         user_id: user_id,
                         per_page: per_page,
                         desired_date: desired_date,
                         service_type: service_type,
                         gender_id: gender_id,
                         min_distance: min_distance,
                         max_distance: distance,
                         radius: radius,
                         is_self_service_provider: is_self_service_provider,
                         page: page,
                         city: cityname,
                     }
                 });

                 centerLatlng = {
                     lat: parseFloat(latitude),
                     lng: parseFloat(longitude)
                 };

                 if (response.data) {
                     $('.totalItem').text(response.data.total);
                     $('#totalCount').text(response.data.total);
                     total_page = response.data.total_page;
                     $('.loading').hide();

                     if (response.data.total > 0) {
                         $('#noResultDiv').html('');
                         $('#resultDiv').html('');
                         $('#resultDiv').html(response.data.html);

                     } else {
                         $('#resultDiv').html('');
                         $('#noResultDiv').html('');
                         $('#noResultDiv').html(response.data.html);

                     }

                     // Pass paginated data to the map
                     if (response.data.partnersdata) {

                         window.partnersDataForMap = response.data.partnersdata; // Save globally for mobile map
                         //  setMap(centerLatlng, response.data.partnersdata);
                         setTimeout(() => {
                            //  console.log("Calling setMap for page:", page, response.data.partnersdata);
                             setMap(centerLatlng, response.data.partnersdata);
                         }, 100);
                        //  console.log("New partners for map:", response.data.partnersdata);

                     }

                     filter();
                     request_for_seo_data();
                 }
             } catch (error) {
                 console.error(error);
             }
         }
        //  $(document).on('click', '.pagination a', function(e) {
        //      e.preventDefault();
        //      var url = $(this).attr('href');
        //      var page = url.split('page=')[1];
        //      console.log("Pagination clicked. Page:", page); // ✅

        //      if (page) {
        //          getAjaxPosts(page);
        //      }
        //  });

     </script>

     <script>
         $('.loadMoreText').click(function() {
             $(this).hide()
             getAjaxPosts()
         })


         new Date().toLocaleString('de-DE');

         new flatpickr(document.querySelectorAll('.flatpickr-input'), {
             altInputClass: '',
             locale: "de", // locale for this instance only
             toLocalDateString: "de", // locale for this instance only
             altInput: true,
             altFormat: "Y-m-d H:i",
             enableTime: true,
             minDate: "today",
             maxDate: new Date().fp_incr(14), // 14 days from now
             dateFormat: "Y-m-d H:i",
             onChange: function(selectedDates, dateStr, instance) {
                 //console.log(selectedDates);
                 //console.log(dateStr);
                 desired_date = selectedDates[0]
                 page = 0
                 getAjaxPosts();
             }
         });

         //filter data
         function filter() {
             $(".kk-product-item").hide();
             // console.log($(".kk-product-item"))
             var boxes = $(".kk-product-item").filter(function(index) {
                 return (open_now == 0 || $(this).attr("data-open_now") == open_now) &&
                     (is_self_service_provider == 0 || parseInt($(this).attr("data-is_self_service_provider")) ==
                         is_self_service_provider) &&
                     (rate == 0 || $(this).attr("data-rate") >= rate) &&
                     (distance == 0 || ($(this).attr("data-distance") <= distance && $(this).attr("data-distance") >=
                         min_distance));
             });

             boxes.show();
             //Farhan has commented this line for new design
             $('.remove_p').remove();



         }

         function request_for_partner() {
             // ('#kk_modal_new_category_form')[0].reset();
             $('#kk_modal_new_category').modal('show');
         }

         function request_for_partner_cancel() {
             $('#kk_modal_new_category').modal('hide');
         }


         function request_for_seo_data() {
             //var category_id = $('#filter_cat_id :selected').val();
             var category_id = $('input[name="category_id"]').val();
             var cityname = $('input[name="city"]').val();
             $.ajax({
                 type: "POST",
                 url: "{{ url('request-for-seo-data') }}",
                 data: {
                     '_token': '{{ csrf_token() }}',
                     'cityname': cityname,
                     'category_id': category_id
                 },
                 cache: false,
                 success: function(response) {
                     if (response && response.success !== false && response.seodata) {
                         try {
                             $('#heading_h1').text('');
                             $('#introduction_id').text('');
                             $('#heading_h2').text('');
                             $('#long_text_h2').text('');

                             var json_res = JSON.parse(response.seodata);
                             // console.log("SEO Search Results : " + json_res);
                             $('#heading_h1').text(json_res.title_h1 || '');
                             $('#introduction_id').text(json_res.introduction || '');
                             $('#heading_h2').text(json_res.title_h2 || '');
                             $('#long_text_h2').text(json_res.end_long_text || '');

                             // set meta tags value after search seo data.
                             var title_h1 = json_res.title_h1;
                             var meta_keywords = "Willkommen bei " + strtofirstCapital(json_res.keyword) +
                                 "✓Bewertungen✓Leistungen✓Preise✓Flexible Terminbuchung";
                             var meta_description = json_res.meta_description;
                             // Set meta title
                             $('meta[name=meta_title]').attr('content', title_h1);
                             // Set document title
                             $('title').text(title_h1);
                             // Set meta keywords
                             $('meta[name=meta_keywords]').attr('content', meta_keywords);
                             // Set meta description
                             $('meta[name=meta_description]').attr('content', meta_description);

                         } catch (error) {
                             console.error("Error parsing JSON:", error);
                             //clearSeoData(cityname); // Clear SEO data in case of parsing error
                         }
                     } else {
                         /* $('#heading_h1').text('');
                          $('#introduction_id').text('');
                          $('#heading_h2').text('');
                          $('#long_text_h2').text('');*/
                         //clearSeoData(cityname); // Clear SEO data if not found or success is false
                     }
                 },
                 error: function(xhr, status, error) {
                     console.error("AJAX Error:", error);
                     //clearSeoData(); // Clear SEO data in case of AJAX error
                 }
             });
         }




         //new category save
         $('#kk_modal_new_category_form').on('submit', function(e) {
             e.preventDefault()
             $('.with-errors').text('')
             $('.indicator-label').hide()
             $('#kk_modal_new_service_submit').attr('disabled', 'true')

             var formData = new FormData(this);
             $.ajax({
                 type: "POST",
                 url: "{{ url('request-for-partner') }}",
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
                         $('#kk_modal_new_category_form').find('.messages').html(alertBox).show();
                     } else {
                         // empty the form
                         $('#kk_modal_new_category_form')[0].reset();
                         $("#kk_modal_new_category").modal('hide');
                         $('#kk_modal_new_service_submit').removeAttr('disabled')
                         $('.indicator-label').show()
                     }

                     $('.indicator-label').show()
                     $('#kk_modal_new_service_submit').removeAttr('disabled')

                 }
             });

         })

         $("#filterBtn").click(function() {
             $("#filter_menu").slideToggle();
         });

         /*$(document).ready(function(e) {
             initAutocomplete();
         });*/
     </script>

     <script
         src="https://maps.googleapis.com/maps/api/js?key={{ getOption('GOOGLE_MAP_API_KEY') }}&libraries=places&loading=async&callback=initMap&solution_channel=GMP_codelabs_simplestorelocator_v1_a"
         async defer></script>
     <script>
         function initMap() {

             initAutocomplete();

             if ((latitude == null || latitude == "") && (longitude == null || longitude == "")) {
                 //alert("latitude = null   && longitude = null" );
                 currentLocation();

             }
             updateFormUrl();
         }

         function initAutocomplete() {
             const center = {
                 lat: 50.064192,
                 lng: -130.605469
             };

             const defaultBounds = {
                 north: center.lat + 0.1,
                 south: center.lat - 0.1,
                 east: center.lng + 0.1,
                 west: center.lng - 0.1,
             };

             function handlePlaces(inputId) {
                 const input = document.getElementById(inputId);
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
                 const searchBox = new google.maps.places.SearchBox(input);

                 searchBox.addListener("places_changed", () => {
                     const places = searchBox.getPlaces();
                     if (places.length == 0) return;

                     places.forEach((place) => {
                         if (!place.geometry || !place.geometry.location) return;

                         const lat = place.geometry.location.lat();
                         const lng = place.geometry.location.lng();

                         $(`#${inputId}`).val(place.name); // Update visible field
                         if (inputId === 'SearchGoogleLocation') {

                             latitude = lat;
                             longitude = lng;
                             $('input[name="longitude"]').val(lng);
                             $('input[name="latitude"]').val(lat);
                             getReverseGeocodingData(lat, lng);
                             getAjaxPosts();
                         }

                         if (inputId === 'mobileLocationInput') {
                             $('#mobile_latitude').val(lat);
                             $('#mobile_longitude').val(lng);
                             latitude = lat;
                             longitude = lng;
                             updateMobileUrl(); // Call the function you already use for updating mobile form
                         }
                     });
                 });
             }

             handlePlaces("SearchGoogleLocation");
             handlePlaces("mobileLocationInput"); // ✅ Add this line for the modal input
         }

         // Leaflet Open Source Map
         //  function setMap(centerLatlng, partners) {

         //      // Ensure radius has a default value if it's not already set
         //      if (radius == null || radius == "") {
         //          radius = 5000;
         //      }

         //      let mapZoom = 10;

         //      // Adjust zoom level based on radius or number of partners
         //      if (radius < 10) {
         //          mapZoom = 14;
         //      } else if (radius >= 10 && radius < 30) {
         //          mapZoom = 13;
         //      } else if (radius >= 30 && radius < 40) {
         //          mapZoom = 11;
         //      } else if (radius >= 40 && radius < 50) {
         //          mapZoom = 9;
         //      } else if (radius >= 50) {
         //          mapZoom = 8;
         //      }

         //      // Creating a map object
         //      //  var map = L.map('map').setView(centerLatlng, mapZoom);
         //      // 🔁 Create fresh map instance
         //      const map = L.map('map').setView(centerLatlng, mapZoom);
         //      window.myLeafletMap = map; // Store it globally

         //      // Creating a Layer object
         //      var layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');

         //      // Adding layer to the map
         //      map.addLayer(layer);

         //      // Validate partners parameter
         //      if (!partners || partners.type !== "FeatureCollection" || !Array.isArray(partners.features)) {
         //          console.error('Invalid or missing partners data');
         //          return;
         //      }

         //      // Array to store marker coordinates
         //      var markerCoords = [];

         //      // Adding custom markers and popups
         //      partners.features.forEach((feature) => {
         //          const partnerData = feature.properties; // Extract partner data from feature properties
         //          var coordinates = feature.geometry.coordinates;
         //          var latLng = {
         //              lat: coordinates[1],
         //              lng: coordinates[0]
         //          };

         //          // Add marker coordinates to the array
         //          markerCoords.push(latLng);

         //          // var marker = L.marker(latLng, {
         //          //     icon: L.divIcon({
         //          //         className: 'custom-badge-marker',
         //          //         html: `<div class="badge-marker">${partnerData.shop_name}</div>`,
         //          //         iconSize: [null, 30],
         //          //         iconAnchor: [50, 15],
         //          //         popupAnchor: [0, -15]
         //          //     })
         //          // }).addTo(map);

         //          const marker = L.marker(latLng, {
         //              icon: L.icon({
         //                  iconUrl: 'https://maps.gstatic.com/mapfiles/api-3/images/spotlight-poi2.png', // URL for Google location icon
         //                  iconSize: [25, 41], // Size of the icon
         //                  iconAnchor: [12, 41], // Anchor point of the icon
         //                  popupAnchor: [0, -41] // Position of the popup relative to the icon
         //              })
         //          }).addTo(map);


         //          if (!partnerData.cover_photo || partnerData.cover_photo === "undefined" || partnerData
         //              .cover_photo === "https://fineme.de/") {
         //              var partner_cover_photo = "{{ asset('map-icon.png') }}";
         //          } else {
         //              var partner_cover_photo = partnerData.cover_photo
         //          }
         //          // console.log(partner_cover_photo);
         //          const cover_photo = partner_cover_photo;

         //          // Create popup content dynamically
         //          var content = `
    //                 <div class="map-card-wrapper">
    //                     <div class="map-card-img-wrapper">
    //                         <a href="${partnerData.profile_link}" class="d-block">
    //                             <img src="${cover_photo}" alt="${partnerData.shop_name}" />
    //                         </a>
    //                     </div>
    //                     <div class="map-card-info-wrapper">
    //                         <h4><a href="${partnerData.profile_link}">${partnerData.shop_name}</a></h4>
    //                         <label class="sub-srv">${partnerData.category}</label>
    //                         <ul class="mapCard-info-list">
    //                             <li>
    //                                 <i class="fas fa-map-marker-alt"></i>
    //                                 <span>${partnerData.address}</span>
    //                             </li>
    //                             <li>
    //                                 <i class="fas fa-location-arrow"></i>
    //                                 <span>${partnerData.distance} km entfernt</span>
    //                             </li>
    //                             <li>
    //                                 <i class="fas fa-clock"></i>
    //                                 <span>Open: ${(partnerData.open_time ?? '9 AM')} - ${(partnerData.close_time ?? '5 PM')}</span>
    //                             </li>
    //                         </ul>
    //                     </div>
    //                 </div>
    //     `;

         //          // Bind popup to marker
         //          marker.bindPopup(content);
         //      });

         //      // Fit map to bounds of all markers
         //      var bounds = new L.LatLngBounds(markerCoords);
         //      map.fitBounds(bounds);

         //      // Return the map object if needed
         //      return map;
         //  }
         function setMap(centerLatlng, partners) {
             // 💥 1. Destroy previous map instance if it exists
             if (window.myLeafletMap) {
                 window.myLeafletMap.off();
                 window.myLeafletMap.remove();
                 document.getElementById('map').innerHTML = "<div id='map' style='height: 100%; width: 100%'></div>";
             }

             let mapZoom = 10;

             if (radius < 10) {
                 mapZoom = 14;
             } else if (radius >= 10 && radius < 30) {
                 mapZoom = 13;
             } else if (radius >= 30 && radius < 40) {
                 mapZoom = 11;
             } else if (radius >= 40 && radius < 50) {
                 mapZoom = 9;
             } else if (radius >= 50) {
                 mapZoom = 8;
             }

             // ✅ 2. Create new map instance and save globally
             // const map = L.map('map').setView(centerLatlng, mapZoom);
             const map = L.map('map', {
                 scrollWheelZoom: true,
                 dragging: true,
                 tap: true,
                 touchZoom: true,
                 inertia: true, // smooth glide effect on drag
                 zoomControl: true
             }).setView(centerLatlng, mapZoom);

             window.myLeafletMap = map;

             const layer = new L.TileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
             map.addLayer(layer);

             // 🔁 3. Validate GeoJSON structure
             if (!partners || partners.type !== "FeatureCollection" || !Array.isArray(partners.features)) {
                 console.error('Invalid or missing partners data');
                 return;
             }

             let markerCoords = [];

             partners.features.forEach((feature) => {
                 const partnerData = feature.properties;
                 const coordinates = feature.geometry.coordinates;
                 const latLng = {
                     lat: coordinates[1],
                     lng: coordinates[0]
                 };

                 markerCoords.push(latLng);

                 const marker = L.marker(latLng, {
                     icon: L.icon({
                         iconUrl: 'https://maps.gstatic.com/mapfiles/api-3/images/spotlight-poi2.png',
                         iconSize: [25, 41],
                         iconAnchor: [12, 41],
                         popupAnchor: [0, -41]
                     })
                 }).addTo(map);

                 let partner_cover_photo = partnerData.cover_photo;

                 if (!partner_cover_photo || partner_cover_photo === "undefined" || partner_cover_photo ===
                     "https://fineme.de/") {
                     partner_cover_photo = "{{ asset('map-icon.png') }}";
                 }

                 const popupContent = `
            <div class="map-card-wrapper">
                <div class="map-card-img-wrapper">
                    <a href="${partnerData.profile_link}" class="d-block">
                        <img src="${partner_cover_photo}" alt="${partnerData.shop_name}" />
                    </a>
                </div>
                <div class="map-card-info-wrapper">
                    <h4><a href="${partnerData.profile_link}">${partnerData.shop_name}</a></h4>
                    <label class="sub-srv">${partnerData.category}</label>
                    <ul class="mapCard-info-list">
                        <li><i class="fas fa-map-marker-alt"></i><span>${partnerData.address}</span></li>
                        <li><i class="fas fa-location-arrow"></i><span>${partnerData.distance} km entfernt</span></li>
                        <li><i class="fas fa-clock"></i><span>Open: ${partnerData.open_time ?? '9 AM'} - ${partnerData.close_time ?? '5 PM'}</span></li>
                    </ul>
                </div>
            </div>
        `;

                 marker.bindPopup(popupContent);
             });

             if (markerCoords.length > 0) {
                 const bounds = new L.LatLngBounds(markerCoords);
                 map.fitBounds(bounds);
             } else {
                 // map.setView(centerLatlng, mapZoom); // fallback
                 map.flyTo(centerLatlng, mapZoom, {
                     animate: true,
                     duration: 1.5 // seconds
                 });
             }
         }
     </script>
     <style>
         .custom-badge-marker {
             background-color: #fff;
             color: black;
             padding: 5px 10px;
             border-radius: 6px;
             font-size: 12px;
             white-space: nowrap;
             /* Prevent overflow */
             overflow: hidden;
             text-overflow: ellipsis;
             /* Add "..." if too long */
             text-align: center;
             box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
         }

         @media (max-width: 576px) {
             .custom-badge-marker {
                 font-size: 11px;
                 /* max-width: 80px; */
             }
         }
     </style>
     <script>
         const mapStyle = [{
                 "featureType": "administrative",
                 "elementType": "all",
                 "stylers": [{
                         "visibility": "on"
                     },
                     {
                         "lightness": 33
                     }
                 ]
             },
             {
                 "featureType": "landscape",
                 "elementType": "all",
                 "stylers": [{
                     "color": "#f2e5d4"
                 }]
             },
             {
                 "featureType": "poi.park",
                 "elementType": "geometry",
                 "stylers": [{
                     "color": "#c5dac6"
                 }]
             },
             {
                 "featureType": "poi.park",
                 "elementType": "labels",
                 "stylers": [{
                         "visibility": "on"
                     },
                     {
                         "lightness": 20
                     }
                 ]
             },
             {
                 "featureType": "road",
                 "elementType": "all",
                 "stylers": [{
                     "lightness": 20
                 }]
             },
             {
                 "featureType": "road.highway",
                 "elementType": "geometry",
                 "stylers": [{
                     "color": "#c5c6c6"
                 }]
             },
             {
                 "featureType": "road.arterial",
                 "elementType": "geometry",
                 "stylers": [{
                     "color": "#e4d7c6"
                 }]
             },
             {
                 "featureType": "road.local",
                 "elementType": "geometry",
                 "stylers": [{
                     "color": "#fbfaf7"
                 }]
             },
             {
                 "featureType": "water",
                 "elementType": "all",
                 "stylers": [{
                         "visibility": "on"
                     },
                     {
                         "color": "#acbcc9"
                     }
                 ]
             }
         ];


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

             mapLatLng = {
                 lat: parseFloat(position.coords.latitude),
                 lng: parseFloat(position.coords.longitude)
             }

             getReverseGeocodingData(position.coords.latitude, position.coords.longitude)

             getAjaxPosts();
         }

         //for get address name as formated
         function getReverseGeocodingData(lat, lng) {
             var latlng = new google.maps.LatLng(parseFloat(lat), parseFloat(lng));
             // This is making the Geocode request
             var geocoder = new google.maps.Geocoder();
             geocoder.geocode({
                 'latLng': latlng
             }, (results, status) => {
                 // This is checking to see if the Geoeode Status is OK before proceeding
                 //console.log("1615 " + results)
                 if (status == google.maps.GeocoderStatus.OK) {
                     var city = "";
                     var address = (results[0].formatted_address);
                     // for (var i = 0; i < results[0].address_components.length; i++) {
                     //     var addressType = results[0].address_components[i].types[0];
                     //     if (addressType == "locality") {
                     //         city = results[0].address_components[i].long_name;
                     //         break; // Once city is found, exit the loop
                     //     }


                     // }

                     var countryCode = "";
                     var countryName = "";

                     var addressComponents = results[0].address_components;

                     for (var i = 0; i < addressComponents.length; i++) {
                         var component = addressComponents[i];
                         var types = component.types;

                         if (types.includes("locality") && !city) {
                             city = component.long_name;
                         }

                         if (types.includes("country") && !countryCode) {
                             countryCode = component.short_name;
                             countryName = component.long_name;

                             switch (countryCode.toLowerCase()) {
                                 case 'de':
                                     countryCode = 'de-DE';
                                     break;
                                 case 'at':
                                     countryCode = 'de-AT';
                                     break;
                                 case 'ch':
                                     countryCode = 'de-CH';
                                     break;
                                 case 'nl':
                                     countryCode = 'nl-NL';
                                     break;
                                 case 'fr':
                                     countryCode = 'fr-CH';
                                     break;
                                 default:
                                     countryCode = countryCode; // fallback
                             }


                             $('#country_code').val(countryCode);
                             $('#country_name').val(countryName);
                         }

                         // Optional: stop loop early if both are found
                         if (city && countryCode) break;
                     }





                     //console.log("New search City:"+ city +" new search address :"+ address);

                     $('#SearchGoogleLocation').val(address);
                     $('#cityid').val(city);
                     $('.cityval').text(city);
                     $('.cityLink').attr('data-city', city); // sets

                     var catName = "{{ strtolower($categoryname) }}";

                     updateFormUrl(catName, city);

                     $('#searchFormNew').submit();
                     // var address = (results[0].formatted_address);
                     // $('#SearchGoogleLocation').val(address);
                 }
             });
         }


         function calcRadius(marker, map, centerLatlng, radiusVal) {
             circle = new google.maps.Circle({
                 map: map,
                 fillColor: '#ca9e3f',
                 fillOpacity: 0.3,
                 radius: radiusVal,
                 strokeColor: '#ca9e3f',
                 strokeOpacity: 0.9,
                 center: centerLatlng,
                 strokeWeight: 2
             });
             circle.bindTo('center', marker, 'position');
         }

         new flatpickr(document.querySelectorAll('.flatpickr-input'), {
             altInputClass: '',
             locale: "de", // locale for this instance only
             altInput: true,
             enableTime: true,
             minDate: "today",
             dateFormat: "Y-m-d H:i",
             onChange: function(selectedDates, dateStr, instance) {
                 $('#booking_date_time').val(dateStr);
             }
         });



         function doesFileExist(urlToFile) {
             var xhr = new XMLHttpRequest();
             xhr.open('HEAD', urlToFile, false);
             xhr.send();

             if (xhr.status == "404") {
                 console.log("File doesn't exist");
                 return false;
             } else {
                 console.log("File exists");
                 return true;
             }
         }


         // $('#resultDiv').on('click', '.pagination a', function(e) {
         //     e.preventDefault();
         //     var url = $(this).attr('href');
         //     var page = url.split('page=')[1]; // Extract page number from URL
         //     //console.log("Call of next page : page no : " + page);
         //     // Add the 'active' class to the clicked pagination link
         //     $('li').removeClass('active');
         //     $(this).parent().addClass('active');
         //     //console.log("Call of next page: page no: " + page);
         //     getAjaxPosts(page);

         //     // Focus on First Record
         //     $('#showDataID').focus();


         // });
         $('#resultDiv').on('click', '.pagination a', function(e) {
             e.preventDefault();
             var url = $(this).attr('href'); // Get the URL for the next page
             var page = url.split('page=')[1]; // Extract page number from URL

             // Save scroll position in localStorage
             localStorage.setItem('scrollPosition', $(window).scrollTop());

             // Add the 'active' class to the clicked pagination link
             $('li').removeClass('active');
             $(this).parent().addClass('active');

             // Fetch data for the selected page
             getAjaxPosts(page);

             // Focus on First Record
             $('#showDataID').focus();
         });
         $(document).ready(function() {
             // Check if scroll position exists in localStorage
             var scrollPosition = localStorage.getItem('scrollPosition');
             if (scrollPosition) {
                 $(window).scrollTop(scrollPosition); // Restore scroll position
                 localStorage.removeItem('scrollPosition'); // Clear scroll position after restoring
             }
         });
         // $('#resultDiv').on('click', '.pagination a', function(e) {
         //     e.preventDefault();
         //     var url = $(this).attr('href');
         //     var page = url.split('page=')[1]; // Extract page number from URL

         //     // Add the 'active' class to the clicked pagination link
         //     $('li').removeClass('active');
         //     $(this).parent().addClass('active');

         //     // Fetch data for the selected page
         //     getAjaxPosts(page);

         //     // Focus on First Record
         //     $('#showDataID').focus();
         // });

         $(".cityLink").click(function(e) {

             e.preventDefault();

             var catName = $(this).attr("data-catname");

             var city = $(this).attr("data-city").toLowerCase();

             var city2 = $('#cityid').val().toLowerCase();

             if (city != city2) {
                 city = city2;
             }

             updateFormUrl(catName, city);

             $('#searchFormNew').submit();

         });

         // Construct SEO-friendly URL
         function updateFormUrl(catName, city) {


             if (catName == "" || catName == null || catName == "undefined") {
                 @if (isset($categoryname))
                     catName = "{{ strtolower($categoryname) }}";
                 @else
                     catName = $("#country_code").val();
                 @endif
             }

             if (catName == "Mobiler Friseur" || catName == "mobiler friseur") {
                 catName = "mobiler-friseur";
             }

             if (city == "" || city == null || city == "undefined") {
                 city = $('#city').val();
                 if (city == "" || city == null || city == "undefined") {
                     city = "{{ collect(request()->segments())->last() }}";
                 }
             }

             categoryInput = $("#categoryInput").val();
             city = city.toLowerCase();

             var url = '/';

            if (
  categoryInput === 'friseure' ||
  categoryInput === 'friseur'
) {
  switch (catName) {
    case 'de':
    case 'de-DE':
    case 'de-AT':
      categoryInput = 'friseure';
      break;
    case 'nl':
    case 'nl-NL':
      categoryInput = 'kapper';
      break;
    case 'fr':
    case 'ch':
    case 'de-CH':
    case 'fr-CH':
      categoryInput = 'coiffeur';
      break;
    default:
      // Do nothing; fall through
      break;
  }
} else if (categoryInput === 'barbier') {
  categoryInput = 'barbier';
} else if (categoryInput === 'mobiler friseur') {
  categoryInput = 'mobiler-friseur';
} else {
  // Replace spaces with hyphens
  categoryInput = categoryInput.replace(/\s+/g, '-');
}

             url += `${catName}/${encodeURIComponent(categoryInput)}/${encodeURIComponent(city)}`;

             var formUrl = '{{ url('/') }}' + url;
             //console.log(formUrl);
             $('#searchFormNew').attr('action', formUrl);

         }


         function strtofirstCapital(str) {
             return str.charAt(0).toUpperCase() + str.slice(1);
         }
     </script>
 @endpush
