@php
    $logged_userid = auth()->check() ? auth()->user()->id : '';
@endphp

<div class="tab-content flex-grow-1" id="v-pills-tabContent">
    <!-- Promo Pakete -->
    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
        @forelse ($items as $item)
        
            <div class="service-item flex-wrap">
                <div>
                    <p class="fw-medium fs-sm m-0">{{ \Illuminate\Support\Str::limit($item->name ?? '..', 20) }}</p>
                    <span class="service-duration fs-xs">
                        {{ durationFormat($item->duration_minutes, $item->duration_hours) }}
                        <a href="javascript:;" class="text-dark fs-xs fw-medium showServiceDetails" data-id="{{ $item->id }}">@lang('Details anzeigen')</a>
                    </span>
                </div>
                <div>
                    <span class="service-price fs-sm fw-medium">
                        @if($item->price > 0)
                            {{ App\Models\Setting::getOption('currency') }}{{ $item->price }}
                            @if ($item->old_price && $item->old_price != $item->price)
                                <span class="text-decoration-line-through font_size_12">
                                    {{ App\Models\Setting::getOption('currency') }}{{ $item->old_price }}
                                </span>
                            @endif
                        @else
                            @lang('On-Request Service')
                        @endif
                    </span>

                    @if (in_array($item->id, $cart_item_ids))
                        @if ($logged_userid !== $item->user_id)
                            <button class="select-btn fs-xs fw-medium badge-success-soft remove_cart_item"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-price="{{ $item->price }}">@lang('Selected')</button>
                        @endif
                    @else
                        @if ($logged_userid !== $item->user_id)
                            <button class="select-btn fs-xs fw-medium add_cart_btn"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-price="{{ $item->price }}">@lang('auswählen')</button>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center">@lang('No Service Found')!</p>
        @endforelse
    </div>

    <!-- Herrenhaarschnitte -->
    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
        <!-- Repeat similar loop for another category if needed -->
    </div>
</div>


