<style>
    #service_details_carousel {
        height: 450px;
        overflow: hidden;
    }

    @media only screen and (max-width: 700px) {
        #service_details_carousel {
            height: 200px;
            overflow: hidden;
        }
    }
</style>


@php
         $logged_userid = '';
@endphp
@forelse ($items as $item)
    <div class="col-12 col-lg-8">
        <div class="card mb-3 ">
            <div class="card-body">
                <div class="d-flex justify-content-between ">

                    <h6 class="kk-service-card-title  font-w-6">{{ $item->name }}</h6>

                    @if (in_array($item->id, $cart_item_ids))
                    @if ($logged_userid !== $item->user_id)
                        <a href="javascript:;" class="btn badge-success-soft border-2 remove_cart_item"
                            style="padding: 5px 10px !important;" data-id="{{ $item->id }}"
                            data-price="{{ $item->price }}">@lang('Selected')</a>
                            @endif
                    @else
                    @php

                    if (isset(auth()->user()->id) && auth()->user()->id != null) {
                        $logged_userid = auth()->user()->id;
                    }

                @endphp
                 @if ($logged_userid !== $item->user_id)
                        <a href="javascript:;" class="btn btn-outline-primary border-2 d-block add_cart_btn h-100  styleBtn"
                            style="padding: 5px 10px !important;" data-id="{{ $item->id }}"
                            data-price="{{ $item->price }}">@lang('Choose')</a>
                            @endif
                    @endif
                </div>
                <style>
                    @media only screen and (max-width: 600px) {
                        .styleBtn {
                            width: 40%;
                           
                        }
                    }
                </style>

                @if (strlen($item->details) > 100)
                    <p class="p-0 m-0">
                        {{ substr($item->details, 0, 100) . '...' }}
                    </p>
                @else
                    <p class="p-0 m-0">
                        {{ $item->details }}
                    </p>
                @endif



                <div class="d-flex justify-content-between mt-1">
                    <p class="card-text m-0">
                        @if($item->price > 0)
                            <span
                                class="text-primary font-w-6">{{ App\Models\Setting::getOption('currency') }}{{ $item->price }}</span>
                            @if ($item->old_price && $item->old_price != $item->price)
                                <span
                                    class="text-decoration-line-through font_size_12">{{ App\Models\Setting::getOption('currency') }}{{ $item->old_price }}</span>
                            @endif
                        @else
                            <span class="text-primary font-w-6">@lang("On-Request Service")</span>
                        @endif
                        <small class="border-start ml-1 pl-2 text-black-50">
                            {{ durationFormat($item->duration_minutes, $item->duration_hours) }}
                        </small>
                    </p>

                    <a href="javascript:;" class="showServiceDetails float-end text-decoration-none text-success"
                        style="font-size:12px" data-id="{{ $item->id }}">@lang('Show Details')</a>
                </div>
            </div>

        </div>
    </div>



@empty
    <p class="text-center">@lang('No Service Found')!</p>
@endforelse
