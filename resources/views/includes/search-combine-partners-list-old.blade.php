
<!-- Partner Listing Wrapper -- Start Here  -->
<section class="post-listing-wrapper" style="padding: 0px 0px;">
    <ul class="list-unstyled mb-0">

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

            @if (!isset($seo_partner) || (isset($seo_partner) && $seo_partner != 1))
                <li>
                    <a href="{{ url('salon/' . $slug) }}" style="text-decoration: none">
                        <div class="product-item product-list kk-product-item"
                            @if ($user_id && $user_id != null) data-id="{{ $user_id ?? '' }}" @endif
                            @if ($user->id && $user->id != null) data-rate="{{ average_rating($user->id) }}" @endif
                            @if (isset($is_self_service_provider) && $is_self_service_provider != null) data-is_self_service_provider="{{ $is_self_service_provider ?? false }}" @endif
                            data-open_now="{{ $open_now }}" data-distance="{{ $distance_km }}">
                            
                            <div class="single-listing-wrapper">
                                <div class="single-listing-content">
                                    <div class="row gx-lg-0">
                                        <div class="col-lg-4">
                                            <div class="single-listing-img">
                                                <img class="" src="{{ $image_path }}" alt="{{ $image }}">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-8 mt-4">
                                            <div class="single-listing-Desc">
                                                <label class="d-block listing-type"><b>{{ $partner['service_name'] ?? '' }}</b> - {{ $service_name }}</label>
                                                <div class="listing-body-wrapper mt-1">
                                                    <div class="row w-100">
                                                        <div class="col-lg-7">
                                                            <div class="listing-title-wrapper">
                                                                <div class="listing-title">
                                                                    <div class="row">
                                                                        <div class="col-lg-12">
                                                                            <p><strong>{{$partner['shop_name'] ?? '' }}</strong></p>
                                                                        </div>
                                                                    </div>
                                                                    <h3 class="text-dark text-decoration-none fs-5 font-w-5">{{ $partner->shop_name ?? '' }}</h3>
                                                                </div>
                                                                <div class="listing-rating ms-lg-3">
                                                                    @if (isset($user->allow_google_ratings) &&
                                                                            $user->allow_google_ratings == 1 &&
                                                                            $google_ratings > 0 &&
                                                                            $google_total_user_rate > 0)
                                                                        <label>
                                                                            <i class="fas fa-star text-primary pr-1"></i>{{ $google_ratings }}
                                                                            <span>({{ $google_total_user_rate }} @lang('Ratings'))</span>
                                                                        </label>
                                                                    @endif
                                                                    @if ($user->allow_google_ratings == 0 && $user->reviews()->count() > 0 && average_rating($user->id) > 0)
                                                                        <label>
                                                                            <i class="fas fa-star text-primary pr-1"></i>{{ $star = average_rating($user->id) }}
                                                                            <span>({{ $user->reviews()->count() }} @lang('Ratings'))</span>
                                                                        </label>
                                                                    @endif
                                                                    @if (isset($user->planSubscription->plan->plan_type) && $user->planSubscription->plan->plan_type == 'gold')
                                                                        <i class="fas fa-crown fa-fw fa-2x fa-beat-fade"
                                                                            style="--fa-animation-duration:2s;"></i>
                                                                    @elseif(isset($user->planSubscription->plan->plan_type) && $user->planSubscription->plan->plan_type == 'silver')
                                                                        <span class="svg-icon svg-icon-1 svg-icon-success">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                                                <path d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z" fill="#00A3FF"></path>
                                                                                <path class="permanent" d="M14.8563 9.1903C15.0606 8.94984 15.3771 8.9385 15.6175 9.14289C15.858 9.34728 15.8229 9.66433 15.6185 9.9048L11.863 14.6558C11.6554 14.9001 11.2876 14.9258 11.048 14.7128L8.47656 12.4271C8.24068 12.2174 8.21944 11.8563 8.42911 11.6204C8.63877 11.3845 8.99996 11.3633 9.23583 11.5729L11.3706 13.4705L14.8563 9.1903Z" fill="white"></path>
                                                                            </svg>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-5 pe-lg-0">
                                                            <div class="listing-additional text-lg-end">
                                                                <label>
                                                                    {{ $user->partner_info->experience }} @lang('years experience')
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="listing-bottom-wrapper">
                                                    <div class="row align-items-center w-100">
                                                        <div class="col-lg-7 mb-3 mt-lg-0">
                                                            <div class="listing-location">
                                                                <div class="listing-location-placeholder">
                                                                    <div class="listing-locations ">
                                                                        <div class="group-text-wrapper">
                                                                            <div class="group-text-icons">
                                                                                <i class="fas fa-map-marker-alt text-primary pr-1"></i>
                                                                            </div>
                                                                            <div class="group-text-desc ">
                                                                                <p class="">
                                                                                    <span class="font_size_11">{{ $city . ',' . $country ?? '' }}</span>

                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="listing-distance ml-5">
                                                                        <div class="group-text-wrapper">
                                                                            <div class="group-text-icons">
                                                                                <i
                                                                                class="fas fa-location-arrow text-primary pr-1"></i>
                                                                            </div>
                                                                            <div class="group-text-desc">
                                                                                <p class="mb-0">
                                                                                    <span class="font_size_11">
                                                                                        @if (!is_null($distance_km) && $distance_km > 0) 
                                                                                            {{ number_format($distance_km, 1) }}
                                                                                            @lang('km away')
                                                                                        @endif
                                                                                    </span>
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-lg-5 text-lg-end">
                                                            <div class="listing-action">
                                                                <span class=" btn-primary" style="    display: block;
                                                                    width: 100%;
                                                                    padding: 12px 12px;
                                                                    background: #CA9E3F;
                                                                    border-radius: 6px;
                                                                    font-size: 14px;
                                                                    font-weight: bold;
                                                                    color: #fff;
                                                                    text-align: center;
                                                                    text-decoration: none;">
                                                                    Termin buchen
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>
            @endif            

            @if (isset($seo_partner) && $seo_partner == 1)
                <li>
                    <a href="{{ url('salon-non-partners/' . $slug) }}"style="text-decoration: none">
                        <div class="product-item product-list  kk-product-item" data-id="{{ $user_id }}"
                            data-rate="{{ $average_ratings ?? '' }}"
                            data-is_self_service_provider="{{ $is_self_service_provider }}"
                            data-open_now="{{ $open_now ?? '' }}" data-distance="{{ $distance_km ?? '' }}">

                            <div class="single-listing-wrapper">
                                <div class="single-listing-content">
                                    <div class="row gx-lg-0">

                                        {{-- <div class="col-lg-2">
                                    <div class="single-listing-img">
                                        <a href="{{ url('salon/' . $slug) }}"><img class="" src="{{$image_path}}" alt="{{$image}}"></a>
                                        --}}{{-- --}}{{-- <img src="FineMe/1.png" class="img-fluid w-100"> --}}{{-- --}}{{--
                                    </div>
                                </div> --}}

                                        <div class="col-lg-12">
                                            <div class="single-listing-Desc">
                                                <label class="d-block listing-type">{{ $service_name ?? '' }}</label>
                                                <div class="listing-body-wrapper mt-1">
                                                    <div class="row w-100">
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <p> <strong>{{ $partner['username'] }} </strong>
                                                                    {{-- {{ $city }}  --}}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-7">
                                                            <div class="listing-title-wrapper">
                                                                <div class="listing-title">
                                                                    <h3><a href="{{ url('salon-non-partners/' . $slug) }}"
                                                                            class="text-dark text-decoration-none fs-5 font-w-5">{{ $username }}</a>
                                                                    </h3>
                                                                </div>
                                                                <div class="listing-rating ms-lg-3">

                                                                    @if ($average_ratings > 0)
                                                                        <a href="{{ url('salon-non-partners/' . $slug) }}">
                                                                            <label>
                                                                                <i
                                                                                    class="fas fa-star text-primary pr-1"></i>{{ $average_ratings }}
                                                                                <span>({{ $total_reviews }}
                                                                                    @lang('Ratings'))</span>
                                                                            </label>
                                                                        </a>
                                                                    @endif

                                                                    {{-- @if ((isset($user->planSubscription->plan->plan_type) && $user->planSubscription->plan->plan_type == 'gold' && $user->is_verified_partner) || (isset($user->planSubscription->plan->plan_type) && $user->planSubscription->plan->plan_type == 'silver' && $user->is_verified_partner))
                                                                <a href="javascript:;"
                                                                    class="btn btn-sm btn-success disable ms-2 fs-8 py-1 px-3 partmer_verify_btn">@lang('Verified Partner')</a>
                                                            @endif --}}

                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="listing-bottom-wrapper">
                                                    <div class="row align-items-center w-100">
                                                        <div class="col-lg-9 mb-3 mt-lg-0">
                                                            <div class="listing-location">
                                                                <div class="listing-location-placeholder">
                                                                    <div class="listing-locations">
                                                                        <div class="group-text-wrapper">
                                                                            <div class="group-text-icons">
                                                                            
                                                                                <i
                                                                                    class="fas fa-map-marker-alt text-primary pr-1"></i>
                                                                            </div>
                                                                            <div class="group-text-desc">

                                                                                <p class="mb-0">
                                                                                    <a
                                                                                        href="{{ url('salon-non-partners/' . $slug) }}"><span
                                                                                            class="font_size_11">{{ $address ?? '' }}</span></a>
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="listing-distance">
                                                                        <div class="group-text-wrapper">
                                                                            <div class="group-text-icons">
                                                                                <i
                                                                                    class="fas fa-location-arrow text-primary pr-1"></i>
                                                                            </div>
                                                                            <div class="group-text-desc">
                                                                                <p class="mb-0">
                                                                                    <a
                                                                                        href="{{ url('salon-non-partners/' . $slug) }}">
                                                                                        {{ $distance_km ?? '' }}
                                                                                        @lang('km away')
                                                                                    </a>

                                                                                
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 pe-lg-0">
                                                            <div class="listing-action">
                                                                <a href="{{ url('salon-non-partners/' . $slug) }}">Termin
                                                                    buchen</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>
            @endif

        @empty
            <p id="adil teeeee" class="remove_p">@lang('Excuse me, surely a partner will soon come to your city. We hope to see you again')!</p>
        @endforelse

    </ul>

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

    <div class="search-pagination-wrapper mt-4">
        {!! $partners->links('pagination::bootstrap-4') !!}
    </div>

    <!-- Pagination -- Wrapper -- End's Wrapper -->
</section>
