<!--@foreach ($reviews as $review)-->
<!--    <div class="media d-sm-flex d-block pb-3">-->
<!--        <img class="img-fluid mr-sm-3 mb-3 mb-sm-0" alt="image" src="{{ asset($review->user->avatar) }}">-->
<!--        <div class="media-body">-->
<!--            <h6>{{ $review->user->name }}</h6>-->
<!--            <p>{{ $review->feedback }}</p>-->
<!--            {!! average_rating_star($review->star) !!}-->
<!--        </div>-->
<!--    </div>-->
<!--    {{-- end --}}-->
<!--@endforeach-->

<!-- Container for reviews and partner data -->
<div class="container">
    <div class="row">
        <!-- Reviews Section -->
        <div class="col-md-6 ml-5 mb-3 mt-3">
            @foreach ($reviews as $review)
                <div class="media d-flex mb-4">
                    <img class="img-fluid mr-3" alt="image" src="{{ asset($review->user->avatar) }}" style="max-width: 100px;">
                    <div class="media-body">
                        <h6>{{ $review->user->name }}</h6>
                        <p>{{ $review->feedback }}</p>
                        {!! average_rating_star($review->star) !!}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Partner Data Section -->
        <div class="col-md-8 ml-5">
            @if($user->allow_google_ratings == 1 && $partner)
            <div class="partner-data bg-light p-3 border rounded">
                @if(!empty($partner->google_ratings))
                    <p class="salon_rating mb-2">
                        <b>Google-Bewertung:</b> 
                        <span class="text-primary">{{ $star = $partner->google_ratings }}</span>
                        {!! average_rating_star($star) !!}
                        {{-- <span>( @if (isset($partner->google_total_user_rate))
                                {{ $partner->google_total_user_rate }}
                            @else
                                {{ $partner->reviews()->count() }}
                            @endif
                            @lang('Bewertungen') )</span> --}}
                    </p>
                @endif
        
                @if(!empty($partner->google_total_user_rate))
                    <p><b>Gesamtanzahl der Bewertungen:</b> {{ $partner->google_total_user_rate }}</p>
                @endif
        
                @if(!empty($partner->google_company_name))
                    <p><b>Firmenname:</b> {{ $partner->google_company_name }}</p>
                @endif
        
                @if(!empty($partner->google_company_address))
                    <p><b>Firmenadresse:</b> {{ $partner->google_company_address }}</p>
                @endif
            </div>
            @endif
        </div>
        
    </div>
</div>
