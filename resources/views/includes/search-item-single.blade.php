@forelse ($partners as $partner)
@php
$user = App\Models\User::find($partner->user_id);
//dd($user->partner_info->slug);
$distance_m = $partner->distance;
$distance_km = round($distance_m / 1000, 2);
//findout the category
if (!empty($user->partner_info->category)) {
$service_name = __($user->partner_info->category->name);
} else {
$service_name = 'Hair dressing';
}

//check open or close the salon
$schedule_data = App\Models\Schedule::where('schedules.user_id', $partner->user_id)->first();
$schedule_data = json_decode($schedule_data->json_data);

$today = date('l', strtotime(Carbon\Carbon::today()));
$sch_collection = collect($schedule_data); //create new collection
$today_shop_schedule = $sch_collection->where('day', $today)->first();

if ($today_shop_schedule->closed == 0) {
$open_now = 1;
} else {
$open_now = 0;
}

@endphp
<div class="product-item product-list mb-5 kk-product-item" data-id="{{ $partner->id }}"
    data-rate="{{ average_rating($user->id) }}" data-is_self_service_provider="{{ $partner->is_self_service_provider }}"
    data-open_now="{{ $open_now }}" data-distance="{{ $distance_km }}">
    <div class="row align-items-center">
        <div class="col-md-12">
<!--            <a href="{{ url('place/' . $user->username) }}" class="text-dark text-decoration-none fs-5 font-w-5">-->
            <a href="{{ url('salon/' . $user->partner_info->slug) }}" class="text-dark text-decoration-none fs-5 font-w-5">
                <div class="search_card d-md-flex border border-1">
                    <div class="user-image">
                        <a data-toggle="modal" data-target="#myModal_{{ $user->id }}" title="This is the 500x900">

                            <img src="{{ asset($user->avatar ? $user->avatar : App\Models\Setting::getOption('default_shop_logo')) }}"
                                alt="">
                        </a>
                    </div>

                    <div id="myModal_{{ $user->id }}" class="modal fade" role="dialog">
                        <div class="modal-dialog">

                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class=" d-flex justify-content-end border-0 pt-3 pe-3">
                                    <button type="button" class="close closebtn" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <img src="{{ asset($user->avatar ? $user->avatar : App\Models\Setting::getOption('default_shop_logo')) }}"
                                        class="img-view" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-desc p-2">
                        <div class="d-flex justify-content-between font_size_13 font-w-4">
                            <p class="font_size_13 pb-1 font-w-3 m-0 p-0"> <a href="{{ url('salon/' . $user->partner_info->slug) }}" class="text-dark text-decoration-none fs-5 font-w-5">{{ $service_name }}</a></p>
                            <p class="font_size_13 pb-1 font-w-3 m-0 p-0"> <a href="{{ url('salon/' . $user->partner_info->slug) }}" class="text-dark text-decoration-none fs-5 font-w-5">{{ $user->partner_info->experience }}
                                @lang('years experience')</a></p>
                        </div>
                        <strong class="text-dark text-decoration-none fs-5 font-w-75"> <a href="{{ url('salon/' . $user->partner_info->slug) }}" class="text-dark text-decoration-none fs-5 font-w-5">{{ $partner->shop_name }}</a></strong>
                         @if ($user->partner_info->is_self_service_provider)
                                <span class="badge badge-danger-soft" style="font-size:10px">@lang('Mobile Worker')</span>
                            @endif

                        <p class="m-0 p-0  pb-1 font_size_14"><i class="fas fa-map-marker-alt text-primary pr-1"></i>
                            <span class="font_size_11">{{ $user->address->city.', '. $user->address->country}}</span>
                        </p>
                        <div class="d-flex justify-content-between font_size_13 font-w-4">
                            <p><i class="fas fa-star text-primary pr-1"></i>{{ $star = average_rating($user->id) }}
                                <span>({{ $user->reviews()->count() }} @lang('Ratings'))</span>
                            </p>
                            <p><i class="fas fa-location-arrow text-primary pr-1"></i>{{ $distance_km }}
                                @lang('km away')</p>
                            @if ($user->partner_info->is_self_service_provider)
                            <p><i class="fas fa-shopping-bag text-primary pr-1"></i>@lang('Min'):
                                {{ getOption('currency') . $partner->minimum_booking_price }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@empty
<p id="adil teeeee" class="remove_p">@lang('Excuse me, surely a partner will soon come to your city. We hope to see you again')!</p>
@endforelse


<style>
.closebtn {
    background: transparent;
    border-radius: 50% !important;
    width: 30px;
    height: 30px;
}

.img-view {

    width: 100% !important;
    object-fit: cover !important;
}
</style>
