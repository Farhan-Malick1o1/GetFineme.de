<!-- Modal -->
<style>
    .close {
      cursor: pointer;
      width: 70px;
    }
  </style>
  
  <div class="modal fade" id="serviceItemModal" tabindex="-1" aria-labelledby="serviceItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="serviceItemModalLabel">@lang('Service Details')</h5>
            <button type="button" class="close btn btn-outline-danger" data-bs-dismiss="modal" aria-label="Close">
              <span aria-hidden="true"><i class="fas fa-times fs-5"></i></span>
            </button>
        </div>
        <div class="modal-body p-0">
          <div class="p-3">
            <h6 class="mb-1">{{ $item->name }}</h6>
  
            {{-- Service Type --}}
            @if(isset($item->service_type) && $item->service_type == "on-demand") 
              <p class="text-muted small">({{ __('On-Request') }})</p>
            @endif
  
            {{-- Service Description --}}
            <small class="mb-0 text-muted d-block">{{ $item->details }}</small>
  
            {{-- Price Section --}}
            <div class="mt-3 mb-5">
              @if ($item->old_price && $item->old_price < $item->price)
                <h5 class="text-success mb-0">
                  {{ number_format($item->old_price, 2) }} €
                  <small class="text-muted ms-2" style="text-decoration: line-through;">
                    {{ number_format($item->price, 2) }} €
                  </small>
                </h5>
                <small class="text-muted">@lang('Discounted Price')</small>
              @else
              <small class="text-muted">@lang('Price')</small>

                <h5 class="mb-0">{{ number_format($item->price, 2) }} €</h5>
              @endif
            </div>
          </div>
  
          {{-- Reviews --}}
          {{-- <h5 class="mb-0 mt-3 p-3">@lang('Reviews')</h5>
          <div class="row p-3">
            <div class="media-holder review-list">
              @forelse(App\Models\Review::where('partner_id',$item->user->id)->where('type','customer')->orderBy('star','desc')->get() as $review)
                <div class="media d-sm-flex d-block pb-3">
                  <img class="img-fluid mr-sm-3 mb-3 mb-sm-0" alt="image" src="{{ asset($review->user->avatar) }}">
                  <div class="media-body">
                    <h6>{{ $review->user->name }}</h6>
                    <p>{{ $review->feedback }}</p>
                    {!! average_rating_star($review->star) !!}
                  </div>
                </div>
              @empty
                <p class="text-center">@lang('No Review Found')!</p>
              @endforelse
            </div>
          </div> --}}
        </div>
      </div>
    </div>
  </div>
  