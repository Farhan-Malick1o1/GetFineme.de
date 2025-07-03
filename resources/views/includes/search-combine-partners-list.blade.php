<div class="row g-lg-4 g-2">

    @forelse ($partners as $partner)
        @php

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

            $partner_distance = '';
            if (isset($partner['distance'])) {
                $partner_distance = $partner['distance'];
            } elseif (isset($partner->distance)) {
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

            $distance_km = 1;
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
                    <a href="{{ url('salon/' . $slug) }}" class="track-visit"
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
                            <span class="badge btn-outline-light badgeCus badge-custom text-dark">
                                In deiner Nähe
                            </span>
                        </div>
                        <p class="fw-medium fs-sm text-primary">
                            {{ \Illuminate\Support\Str::limit($partner['shop_name'] ?? 'Shop Name', 22, '..') }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <p class="text-muted small m-0">
                                {{ \Illuminate\Support\Str::limit($partner['address'] ?? 'Address not available', 15) }}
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
                <a href="{{ url('salon-non-partners/' . $slug) }}" class="text-decoration-none">
                    <div class="barber-cardlist bg-white rounded shadow-sm">
                        {{-- <img src="{{ $image_path }}" alt="{{ $image }}" class="card-img"> --}}
                        {{-- <img src="{{   $image_path ?? $image_url  }}" alt="{{ $image }}" class="mb-2 card-img"> --}}
                        <img src="{{ $image_url ?: $image_path }}" data-image-url="{{ $image_url }}" alt="{{ $image }}" class="mb-2 card-img">
                        
                        {{-- <script>
                            $(document).ready(function() {
                                // Preload fallback image to ensure it's cached
                                var fallbackImage = '{{ asset('assets/logo/fineme_default_logo.png') }}';
                                var preloadFallback = new Image();
                                preloadFallback.src = fallbackImage;
                        
                                // Handle image loading and retry mechanism
                                $('img.card-img').each(function() {
                                    var $this = $(this);
                                    var imagePath = $this.attr('src'); // Initial image (image_path)
                                    var imageUrl = $this.data('image-url'); // Background image (image_url)
                                    var retryCount = 0; // Retry counter
                                    var maxRetries = 5; // Maximum retries allowed
                        
                                    // Set initial image (image_path)
                                    $this.attr('src', imagePath);
                        
                                    // Function to retry loading image_url
                                    function loadImageUrl() {
                                        var tempImage = new Image();
                                        tempImage.onload = function() {
                                            // Replace image_path with image_url when successfully loaded
                                            $this.attr('src', imageUrl);
                                        };
                                        tempImage.onerror = function() {
                                            retryCount++;
                                            if (retryCount < maxRetries) {
                                                // Retry loading image_url
                                                setTimeout(loadImageUrl, 1000); // Retry after 1 second
                                            } else {
                                                // If retries fail, keep fallback image
                                                $this.attr('src', fallbackImage);
                                            }
                                        };
                                        tempImage.src = imageUrl + '?retry=' + new Date().getTime(); // Force reload by appending a timestamp
                                    }
                        
                                    // Start loading image_url in the background
                                    if (imageUrl) {
                                        loadImageUrl();
                                    }
                                });
                            });
                        </script> --}}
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
                            <p class="text-primary fw-5 fs-sm m-0">{{  $service_name ?? '' }}</p>
                            <p class="fw-medium fs-sm text-primary">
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
                                <span class="text-muted fw-5 fs-xs">
                                    {{ \Illuminate\Support\Str::limit($partner['address'] ?? 'Address not available', 10) }}
                                </span>
                                <p class="card-footersa m-0">
                                    <img src="{{ asset('/frontend/PartnersPage/icons/location.png') }}" alt="">
                                    <span class="fs-xs  text-dark">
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
