@forelse ($items as $item)
    <!--begin::Separator-->
    <div class="separator separator-dashed"></div>
    <!--end::Separator-->
    <div class="service-item addServiceItem" data-id="{{ $item->id }}" data-price="{{ $item->price }}"
        data-name="{{ $item->name }}" data-minutes="{{ $item->duration_minutes }}"
        data-hours="{{ $item->duration_hours }}" data-currency="{{ App\Models\Setting::getOption('currency') }}"
        data-duration="{{ durationFormat($item->duration_minutes, $item->duration_hours) }}">
        <div class="d-flex justify-content-between ">
            <h6 class="kk-service-card-title  font-w-6">{{ $item->name }}</h6>
            @if(isset($item->service_type) && $item->service_type == "on-demand") <p>({{__('Price On-Demand')}})</p>@endif
        </div>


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
                @if($item->price == 0)
                    <span
                        class="text-decoration-line-through font_size_12"> @lang("On-Request Service") </span>
                @else
                    <span
                        class="text-primary font-w-6">{{ App\Models\Setting::getOption('currency') }}{{ $item->price }}</span>
                    @if ($item->old_price && $item->old_price != $item->price)
                        <span
                            class="text-decoration-line-through font_size_12">{{ App\Models\Setting::getOption('currency') }}{{ $item->old_price }}</span>
                    @endif
                @endif
                <small class="border-start ml-1 pl-2 text-black-50">
                    {{ durationFormat($item->duration_minutes, $item->duration_hours) }}
                </small>
            </p>
        </div>
    </div>




@empty
    <p class="text-center">@lang('No Service Found')!</p>
@endforelse
