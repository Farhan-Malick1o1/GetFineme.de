<div class="row g-lg-4 g-2">

    @forelse ($partners as $index => $partner)
        @php
 
                $locale1 = app()->getLocale(); // or session('locale')
            
                switch ($locale1) {
                    case 'de': $locale = 'de-DE';
                    case 'at': $locale = 'de-AT';
                    case 'ch': $locale = 'de-CH';
                    case 'nl': $locale = 'nl-NL';
                    case 'fr': $locale = 'fr-CH';
                    case 'en': $locale = 'en';
                    default:   $locale = 'de-DE';
                }
   


            //dd($partner,$partner['user_id']);
            if (isset($partner['user_id'])) {
                $user_id = $partner['user_id'];
            } elseif (isset($partner->user_id)) {
                $user_id = $partner->user_id;
            }
            $seo_partner = '';
            if (isset($partner['seo_partner'])) {
                $seo_partner = $partner['seo_partner'];
            } elseif (isset($partner->seo_partner)) {
                $seo_partner = $partner->seo_partner;
            }

            $is_self_service_provider = '';
            if (isset($partner['is_self_service_provider'])) {
                $is_self_service_provider = $partner['is_self_service_provider'];
            } elseif (isset($partner->is_self_service_provider)) {
                $is_self_service_provider = $partner->is_self_service_provider;
            }

            $partner_distance = null;
                if (!empty($partner['distance'])) {
                    $partner_distance = $partner['distance'];
                } elseif (!empty($partner->distance)) {
                    $partner_distance = $partner->distance;
                }


            $total_reviews = '';
            if (isset($partner['total_reviews'])) {
                $total_reviews = $partner['total_reviews'];
            } elseif (isset($partner->total_reviews)) {
                $total_reviews = $partner->total_reviews;
            }

            $average_ratings = '';
            if (isset($partner['average_ratings'])) {
                $average_ratings = $partner['average_ratings'];
            } elseif (isset($partner->average_ratings)) {
                $average_ratings = $partner->average_ratings;
            }

            $address = '';
            if (isset($partner['address'])) {
                $address = $partner['address'];
            } elseif (isset($partner->address)) {
                $address = $partner->address;
            }
            $image_url = '';
            if (isset($partner['image_url'])) {
                $image_url = $partner['image_url'];
            } elseif (isset($partner->image_url)) {
                $image_url = $partner->image_url;
            }

            $username = '';
            if (isset($partner['username '])) {
                $username = $partner['username '];
            } elseif (isset($partner->username)) {
                $username = $partner->username;
            }

            $distance_km = 0;
            $service_name = __('Friseursalon');
            $city = '';
            $country = '';
            $slug = '';
            $google_ratings = '';
            $google_total_user_rate = '';
            $schedule_data = '';
            $sch_collection = '';
            $image = '';
            $open_now = 0;
            if (isset($partner['city'])) {
                $city = $partner['city'];
            } elseif (isset($partner->city)) {
                $city = $partner->city;
            }

            if (isset($partner['country'])) {
                $country = $partner['country'];
            } elseif (isset($partner->country)) {
                $country = $partner->country;
            }
            $image_path = asset('assets/logo/fineme_default_logo.png');
            $today = date('l', strtotime(Carbon\Carbon::today()));

            if (!isset($seo_partner) || (isset($seo_partner) && $seo_partner != 1)) {
                if (isset($user_id) && $user_id != null) {
                    $user = App\Models\User::find(intval($user_id));

                    if (!empty($user->partner_info->category) && $user->partner_info->category != null) {
                        $service_name = __($user->partner_info->category->name);
                    }

                    //check open or close the salon
                    $schedule_data = App\Models\Schedule::where('schedules.user_id', $user_id)->first();
                    if (isset($schedule_data->json_data) && $schedule_data->json_data != null) {
                        $schedule_data = json_decode($schedule_data->json_data);

                        $sch_collection = collect($schedule_data); //create new collection

                        $today_shop_schedule = $sch_collection->where('day', $today)->first();
                        if ($today_shop_schedule->closed == 0) {
                            $open_now = 1;
                        }
                    }

                    if (isset($user->partner_info->slug) && $user->partner_info->slug != null) {
                        $slug = $user->partner_info->slug;
                    } else {
                        $slug = strtolower($user->partner_info->shop_name);
                    }

                    if (isset($user->address->city) && $user->address->city != null) {
                        $city = $user->address->city;
                    }

                    if (isset($user->address->country) && $user->address->country != null) {
                        $country = $user->address->country;
                    }

                    if (isset($user->partner_info->google_ratings) && $user->partner_info->google_ratings != null) {
                        $google_ratings = intval($user->partner_info->google_ratings);
                    }

                    if (
                        isset($user->partner_info->google_total_user_rate) &&
                        $user->partner_info->google_total_user_rate != null
                    ) {
                        $google_total_user_rate = $user->partner_info->google_total_user_rate;
                    }
                }
                if (isset($partner_distance) && $partner_distance != null) {
                    $distance_m = $partner_distance;
                    $distance_km = round($distance_m / 1000, 2);
                }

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

        {{-- Testing --}}
        {{-- Partner  --}}
        @if (!isset($seo_partner) || (isset($seo_partner) && $seo_partner != 1))
            <div class="col-6 col-lg-4">
                <div class="barber-cardlist  bg-white  rounded shadow-sm">
                    <a href="{{ url($locale . '/salon/' . $slug) }}" class="track-visit"
                        data-user-id="{{ $partner['user_id'] ?? '' }}" style="text-decoration: none">
                        <img src="{{ $image_path }}" alt="{{ $image }}" class="card-img">
                    </a>
                    <div class="partners-content">
                        <div class="">
                            @if (isset($user->planSubscription->plan->plan_type) && $user->planSubscription->plan->plan_type == 'gold')
                                <span class="badge bg-warning badge-custom">Gold</span>
                            @elseif(isset($user->planSubscription->plan->plan_type) && $user->planSubscription->plan->plan_type == 'silver')
                                <span class="badge bg-secondary badge-custom">Silver</span>
                            @else
                                <span class="badge bg-success badge-custom">Beliebt</span>
                            @endif
                            @if (!is_null($distance_km) && $distance_km >= 0.1 && $distance_km <= 3.0)
                                <span class="badge btn-outline-light badgeCus badge-custom text-dark">
                                    In deiner Nähe
                                </span>
                            @endif
                            {{-- <span class="badge btn-outline-light badgeCus badge-custom text-dark">
                                In deiner Nähe
                            </span> --}}
                        </div>
                        <p class="fw-medium fs-sm text-dark textSeoSize">
                            {{ \Illuminate\Support\Str::limit($partner['shop_name'] ?? 'Shop Name', 22, '..') }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                        @php
                            $fullAddress = $partner['address'] ?? '';

                            // Extract only the part before comma (street part)
                            $streetPart = explode(',', $fullAddress)[0];

                            // Now split that by space and take first two words (street name + number)
                            $streetWords = explode(' ', trim($streetPart));

                            $streetNameAndNumber = implode(' ', array_slice($streetWords, 0, 2));
                        @endphp

                        <p class="text-muted small m-0 textSeoSizeAddress">
                            {{ \Illuminate\Support\Str::limit($streetNameAndNumber, 20, '.') }}
                        </p>

                            <div class="card-footersa">
                                <img src="{{ asset('/frontend/PartnersPage/icons/location.png') }}" alt="">
                                <span class="fs-xs  text-dark">
                                    @if (!is_null($distance_km) && $distance_km > 0)
                                        {{ number_format($distance_km, 1) }} km
                                    @else
                                        Location not available
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    
        {{-- non partners  --}}
        @if (isset($seo_partner) && $seo_partner == 1)
            <div class="col-6 col-lg-4">
                <a href="{{ url($locale.'/salon-non-partners/' . $slug) }}" class="text-decoration-none">
                    <div class="barber-cardlist bg-white rounded shadow-sm">
                        {{-- <img src="{{ $image_url ?: $image_path }}" data-image-url="{{ $image_url }}"
                            alt="{{ $image }}" class="mb-2 card-img "> --}}
                        @php
                            $googleBlockedImages = [
                                'https://lh5.googleusercontent.com/p/AF1QipODmbwfzHkubss8kSLAqYujLWNVQegxqrI8QTG4=w426-h240-k-no',
                                'https://lh5.googleusercontent.com/p/AF1QipOjPqmR-B9hD7O3HCaE2aI7R61K1ab0ycMN74yI=w425-h240-k-no',
                                'https://lh5.googleusercontent.com/p/AF1QipM_PnxiZ5NI_bF_QkJnXpuAzWveXdvdeX59QxE-=w408-h408-k-no',
                                    'https://lh5.googleusercontent.com/p/AF1QipPlf7HdMm6R9EqCMDjTeYaLTFapfSQV7jo7TbeQ=w408-h544-k-no',
                                    'https://lh5.googleusercontent.com/p/AF1QipMzuQd2_1mGYGsQtlT1-Q-N5WjE_4ueM_FWEZ0U=w408-h306-k-no',
                            ];

                            $isUsingImagePath = empty($image_url) || in_array($image_url, $googleBlockedImages);
                        @endphp

                        <img src="{{ $isUsingImagePath ? $image_path : $image_url }}"
                            data-image-url="{{ $image_url }}" alt="{{ $image }}"
                            class="mb-2 card-img {{ $isUsingImagePath ? 'custom-style-class' : '' }}"
                            style="{{ $isUsingImagePath ? 'object-fit: scale-down;' : '' }};
                            {{ $image_path ? 'object-fit: scale-down;' : '' }} ;
                            {{ !empty($image_url) ? 'object-fit: cover;' : '' }}">

                        <script>
                            $(document).ready(function() {
                                // Check if images fail to load
                                $('img.card-img').on('error', function() {
                                    // Set fallback image if the original image fails to load
                                    $(this).attr('src', '{{ asset('assets/logo/fineme_default_logo.png') }}');
                                });
                            });
                        </script>

                        <div class="partners-content p-3">
                            <div class="">
                            @if ($index < 6)
                                <span class="badge bg-success badge-custom">Beliebt</span>
                            @endif

                            @if (!is_null($distance_km) && $distance_km >= 0.1 && $distance_km <= 3.0)
                                <span class="badge btn-outline-light badgeCus badge-custom text-dark">
                                    In deiner Nähe
                                </span>
                            @endif

                        </div>
                            <p class="text-dark fw-5 fs-sm m-0 textSeoSize">
                                {{-- {{  $service_name ?? '' }}  --}}
                                {{ \Illuminate\Support\Str::limit($partner['username'] ?? 'Username not available', 20, '..') }}
                            </p>

                            <p class="text-muted fw-5 fs-sm ">{{ $username }}</p>

                            {{-- @if ($average_ratings > 0)
                                <p class="m-0">
                                    <i class="fas fa-star text-warning"></i> {{ $average_ratings }}
                                    <span class="text-muted">({{ $total_reviews }} @lang('Ratings'))</span>
                                </p>
                            @endif --}}
                            <div class="d-flex justify-content-between align-items-center">
                                <!-- Desktop -->
                               @php
                                    $fullAddress = $partner['address'] ?? '';
                                    $streetPart = explode(',', $fullAddress)[0]; // Pehle comma tak
                                    $streetWords = explode(' ', trim($streetPart)); // Space se split
                                    $streetNameAndNumber = implode(' ', array_slice($streetWords, 0, 2)); // Pehle 2 lafz
                                @endphp

                                <span class="textSeoAddress desktop text-muted fw-5 fs-xs textSeoSizeAddress">
                                    {{ \Illuminate\Support\Str::limit($streetNameAndNumber, 20, '.') }}
                                </span>


                                <!-- Mobile -->
                                <span class="textSeoAddress mobile  text-muted fw-5 fs-xs textSeoSizeAddress">
                                    {{ \Illuminate\Support\Str::limit($streetNameAndNumber, 15, '.') }}
                                </span>

                                <p class="card-footersa m-0">
                                    <img src="{{ asset('/frontend/PartnersPage/icons/location.png') }}" alt="">
                                    <span class="fs-xs  text-dark ">
                                        {{ $distance_km }} km
                                    </span>
                                </p>
                            </div>


                            {{-- <a href="{{ url('salon-non-partners/' . $slug) }}" class="btn btn-primary w-100">Termin
                                buchen</a> --}}
                        </div>
                    </div>
                </a>

            </div>
        @endif


    @empty
        <p id="adil teeeee" class="remove_p">@lang('Excuse us, surely a partner will soon come to your city. We hope to see you again')!</p>
    @endforelse
</div>

<style type="text/css">
    .search-pagination-wrapper .pagination {
        justify-content: center;
    }

    .defaultImg {
        object-fit: scale-down !important;
    }

    .search-pagination-wrapper .pagination .page-link {
        border: none;
        display: flex;
        width: 40px;
        height: 40px;
        color: #9B9B9B;
        justify-content: center;
        align-items: center;
        font-weight: 500;
    }

    .search-pagination-wrapper .page-item a.page-link:hover {
        background-color: transparent;
        border-color: transparent;
        color: #1D2939 !important;
    }

    .search-pagination-wrapper .page-item.active .page-link {
        background: none !important;
        color: #1D2939 !important;
    }

    .badge-custom {
        font-weight: 500 !important;
        margin-right: 0px !important;
    }

    .textSeoSize {
        font-weight: 500 !important;
    }

    @media (max-width: 576px) {
        .partners-listing-page .card-footersa img {
    height: 9px !important;
    width: 9px !important;
}
        .badge-custom {
            font-weight: 500 !important;
            margin-right: 0px !important;
        }

        .textSeoSize {
            font-weight: 500 !important;
            font-size: 10.12px !important;
        }

        .textSeoSizeAddress {
            font-size: 8.12px !important;
        }

        .card-footersa {
            gap: 3px !important;
            font-size: 8.12px !important;
        }
    }

    /* Desktop (≥768px) */
    @media (min-width: 768px) {
        .textSeoAddress.desktop {
            display: inline;
        }

        .textSeoAddress.mobile {
            display: none;
        }
    }

    /* Mobile (<768px) */
    @media (max-width: 767.98px) {
        .textSeoAddress.desktop {
            display: none;
        }

        .textSeoAddress.mobile {
            display: inline;
        }
    }
</style>

<script>
    $(document).ready(function() {
        $('.track-visit').on('click', function(e) {
            const userId = $(this).data('user-id');

            if (userId) {
                // fire and forget
                $.ajax({
                    url: '{{ route('track.visit') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        user_id: userId
                    }
                });
            }
        });
    });
</script>

<div class="search-pagination-wrapper mt-4">
    {!! $partners->links('pagination::bootstrap-4') !!}
</div>
