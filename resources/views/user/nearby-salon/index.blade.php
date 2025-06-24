@extends('user.layout')
@section('title', __('Nearby Partners (Rader)'))
@section('content')
    <style>
        #map {
            height: 500px;
            font-family: 'Poppins';
        }

        img.post-img-fluid {
            height: 100px;
            width: 100%;
            object-fit: cover;
        }

        /* .search_card{
                        height: 150px
                    } */
    </style>
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Nearby Partners (Rader)')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url(Auth::user()->role_name . '/dashboard') }}"
                                class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Nearby Partners (Rader)')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->
                <div class="d-flex align-items-center py-1">
                    <!--begin::Button-->
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-primary">@lang('Back')</a>
                    <!--end::Button-->
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                <div class="row">
                    {{-- //inlucde filter  --}}
                    @include('user.nearby-salon.filter')
                    <!-- map section  -->
                    <div class="card mb-5 mb-xl-10 p-0">
                        <!--begin::Card body-->
                        <div class="card-body p-0">
                            <div id="map">

                            </div>
                        </div>
                        <!--end::Card body-->
                    </div>
                    {{-- map section end  --}}
                </div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>

@endsection

@push('script')
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ getOption('GOOGLE_MAP_API_KEY') }}&libraries=places&callback=currentLocation&solution_channel=GMP_codelabs_simplestorelocator_v1_a">
    </script>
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

        //global variable
        let service_type = [];

        $('input, textarea, select').on('change', function() {
            getNearbySalonByAjax();
            // how do I unbind this certain even after the first "hey" listing of the console?
        });

        $('button').on('click', function() {
            if ($(this).data('kt-dialer-control') == "increase" || $(this).data('kt-dialer-control') ==
                "decrease") {
                getNearbySalonByAjax();
            }
        })

        function currentLocation() {
            //call auto complete function
            initAutocomplete();

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                console.log("Geolocation is not supported by this browser.");
            }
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
            const input = document.getElementById("searchByLocation");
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
                        return;
                    }
                    //our action
                    $('input[name="longitude"]').val(place.geometry.location.lng())
                    $('input[name="latitude"]').val(place.geometry.location.lat())

                    //get updated data
                    getNearbySalonByAjax();
                });
            });
        }

        function showPosition(position) {
            // alert('adil heree');
            //set hidden input value
            $('input[name="longitude"]').val(position.coords.longitude)
            $('input[name="latitude"]').val(position.coords.latitude)

            centerLatlng = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };
            getReverseGeocodingData(position.coords.latitude, position.coords.longitude)
            //ajax
            getNearbySalonByAjax();

        }
        $('input[name="gender_id"]').on('click', function() {
            gender_id = $(this).val()
            // page = 0
            // getAjaxPosts()
        })
        let  gender_id=null;
        function getNearbySalonByAjax() {

            let lng = $('input[name="longitude"]').val()
            let lat = $('input[name="latitude"]').val()
            // alert(lng); alert(lat);
            let desired_date = $('select[name="desired_date"]').val()
            let category_id = $('select[name="category_id"]').val()
            let open_now = 0
            if ($('input[name="open_now"]').is(":checked")) {
                open_now = 1
            }
            let is_self_service_provider = 0
            if ($('input[name="is_self_service_provider"]').is(":checked")) {
                is_self_service_provider = 1
            }

            let radius = $('input[name="distanceRadius"]').val()
            centerLatlng = {
                lat: parseFloat(lat),
                lng: parseFloat(lng)
            };
            $.ajax({
                url: "{{ url('customer/nearby-salon/getByAjax') }}",
                type: "GET",
                data: {
                    latitude: lat,
                    longitude: lng,
                    desired_date: desired_date,
                    category_id: category_id,
                    gender_id:gender_id,
                    open_now: open_now ? open_now : 0,
                    is_self_service_provider: is_self_service_provider ? is_self_service_provider : 0,
                    service_type: service_type,
                    radius: radius,
                },
                success: function(response) {
                    if (response.success) {
                        setMap(centerLatlng, response.data)
                    }
                },
                error: function(error) {
                    console.log(error)
                }
            });
        }

        //for get address name as formated
        function getReverseGeocodingData(lat, lng) {
            var latlng = new google.maps.LatLng(lat, lng);
            // This is making the Geocode request
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                'latLng': latlng
            }, (results, status) => {
                // This is checking to see if the Geoeode Status is OK before proceeding
                console.log(results)


                if (status == google.maps.GeocoderStatus.OK) {
                    var address = (results[0].formatted_address);
                    $('#searchByLocation').val(address)
                }
            });
        }


        function setMap(centerLatlng, partners) {
            console.log(partners)
            // Create the map.
            let radius = $('input[name="distanceRadius"]').val()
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

            const map = new google.maps.Map(document.getElementById('map'), {
                zoom: mapZoom,
                center: centerLatlng,
                styles: mapStyle,
            });
            // Marker Icons Implementation

            console.log('Hafiz Adil', centerLatlng.lat);

            markers = new google.maps.Marker({
                position: centerLatlng,
                map: map,
                title: 'Center of Map'
            });

            // Add click event listenecal
            calcRadius(markers, map, centerLatlng, (radius * 1000));

            // Load the stores GeoJSON onto the map.
            map.data.addGeoJson(partners, {
                idPropertyName: 'id'
            });

            // Define the custom marker icons, using the store's "category".
            map.data.setStyle((feature) => {
                return {
                    icon: {
                        // url: 'https://finemedev.com/map-icon.png',
                        url: "{{asset('map-icon.png')}}",
                        scaledSize: new google.maps.Size(60, 60),
                    },
                };
            });

            const apiKey = "{{ getOption('GOOGLE_MAP_API_KEY') }}";
            const infoWindow = new google.maps.InfoWindow();

            // Show the information for a store when its marker is clicked.
            map.data.addListener('click', (event) => {
                const category = event.feature.getProperty('category');
                const shop_name = event.feature.getProperty('shop_name');
                const address = event.feature.getProperty('address');
                const cover_photo = event.feature.getProperty('cover_photo');
                const distance = event.feature.getProperty('distance');
                const average_ratings = event.feature.getProperty('average_ratings');
                const total_reviews = event.feature.getProperty('total_reviews');
                const profile_link = event.feature.getProperty('profile_link');
                const open_time = event.feature.getProperty('open_time');
                const close_time = event.feature.getProperty('close_time');
                const position = event.feature.getGeometry().get();
                const content = `<div class="product-item product-list mb-5 kk-product-item" data-id="1" data-rate="3.5"
    data-is_self_service_provider="1" data-open_now="0" data-distance="0" style="">
    <a href="${profile_link}" target="_blank" class="text-dark text-decoration-none fs-5 font-w-5">
        <div class="search_card d-md-flex border border-1">
            <div class="product-img position-relative">
                <img class="post-img-fluid" src="${cover_photo}" alt="" />
            </div>
            <div class="px-5 py-3">
                <strong class="text-dark text-decoration-none fs-5 font-w-75">${shop_name}</strong>
                <p class="font_size_13 pb-1 font-w-3 m-0 p-0 mb-1">${category}</p>
                <p>
                    <i class="fas fa-map-marker-alt text-primary pr-1"></i>
                    <span class="font_size_11">${address}</span>
                </p>

                <p>
                    <i class="fas fa-star text-primary pr-1"></i>${average_ratings}
                    <span>(${total_reviews} Bewertungen)</span>
                </p>
                <p>
                    <i class="fas fa-location-arrow text-primary pr-1"></i>${distance} km entfernt
                </p>
                <p class="badge badge-light-success">@lang('Open') : ${open_time} -
                    ${close_time}</p>
            </div>
        </div>
    </a>
</div>`;

                infoWindow.setContent(content);
                infoWindow.setPosition(position);
                infoWindow.setOptions({
                    pixelOffset: new google.maps.Size(0, -30)
                });
                infoWindow.open(map);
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
    </script>

    <script>
        // $('input[name="gender_id"]').on('click', function() {
        //     $("input[name='gender_id']").each(function(index, obj) {
        //         // loop all checked items
        //         if ($(this).is(":checked")) {
        //             if (service_type.indexOf($(this).val()) === -1) {
        //                 service_type.push($(this).val())
        //             }
        //         } else {
        //             const n_index = service_type.indexOf($(this).val());
        //             if (n_index > -1) {
        //                 service_type.splice(n_index, 1); // 2nd parameter means remove one item only
        //             }
        //         }
        //     });
        // })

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
    </script>
@endpush
