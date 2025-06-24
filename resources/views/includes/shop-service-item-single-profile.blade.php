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
                    <span class="ms-2">
                        <a href="javascript:;" class="text-primary editService" data-id="{{ $item->id }}">
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        </a>
                        <a href="javascript:;" class="text-danger deleteService" data-id="{{ $item->id }}">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                        
                    </span>

                    @if (in_array($item->id, $cart_item_ids))
                        @if ($logged_userid !== $item->user_id)
                            <button class="select-btn fs-xs fw-medium badge-success-soft remove_cart_item"
                                data-id="{{ $item->id }}"
                                data-price="{{ $item->price }}">@lang('Selected')</button>
                        @endif
                    @else
                        @if ($logged_userid !== $item->user_id)
                            <button class="select-btn fs-xs fw-medium add_cart_btn"
                                data-id="{{ $item->id }}"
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

<script>
    $(document).ready(function() {
    // Attach the click event to the edit button
    $('.editService').on('click', function() {
        var id = $(this).data('id'); // Get the ID from the data-id attribute
        edit(id); // Call the edit function and pass the ID
    });
});

function edit(id) {
    $.ajax({
        type: "GET",
        url: "{{ url('partner/service/get') }}" + '/' + id,
        dataType: 'json',
        success: function(data) {
            // Set the data from the response to the modal fields
            $('input[name="product_id"]').val(data.id);
            $('input[name="name"]').val(data.name);
            $('input[name="price"]').val(data.price);
            $('input[name="old_price"]').val(data.old_price);
            $('select[name="service_type"]').val(data.service_type).change();
            $('select[name="parent_cat_id"]').val(data.parent_cat_id).change();
            $('select[name="service_for"]').val(data.service_for).change();
            $('select[name="duration_minutes"]').val(data.duration_minutes).change();
            $('select[name="duration_hours"]').val(data.duration_hours).change();
            $('select[name="status"]').val(data.status).change();
            $('.employees_select2').val(data.employees).change();
            $('textarea[name="details"]').val(data.details);
            $('.image-input').css('background-image', 'url(' + data.image + ')');

            // Show the modal
            $("#kk_modal_new_product").modal('show');

            // Trigger the subcategory update based on the selected parent category
            updateSubcategories(data.parent_cat_id, data.category_id);
        }
    });
}

function updateSubcategories(parentCatId, selectedSubCatId) {
    $.ajax({
        type: "GET",
        url: "{{ url('partner/service/subcategories') }}" + '/' + parentCatId,  // Assuming you have an endpoint to get subcategories based on the parent category
        dataType: 'json',
        success: function(subcategories) {
            // Clear existing subcategory options
            $('select[name="category_id"]').empty();
            $('select[name="category_id"]').append('<option value="">@lang("Select a category")...</option>');

            // Append new subcategories
            $.each(subcategories, function(index, subcategory) {
                let selected = subcategory.sub_category === selectedSubCatId ? 'selected' : '';
                $('select[name="category_id"]').append(
                    '<option value="' + subcategory.sub_category + '" ' + selected + '>' + subcategory.sub_category + '</option>'
                );
            });
        }
    });
}

$(document).ready(function() {
    // Handle click on the delete button
    $('.deleteService').on('click', function() {
        var id = $(this).data('id'); // Get the ID from the data-id attribute
        deleteProduct(id); // Call the deleteProduct function with the ID
    });
});

function deleteProduct(id) {
    Swal.fire({
        text: "Are you sure you want delete this?",
        icon: "warning",
        showCancelButton: true,
        buttonsStyling: false,
        confirmButtonText: "{{ __('Confirm') }}",
        cancelButtonText: "{{ __('No, cancel!') }}",
        customClass: {
            confirmButton: "btn fw-bold btn-danger",
            cancelButton: "btn fw-bold btn-active-light-primary"
        }
    }).then(function(o) {
        if (o.value) { // if confirm
            $.ajax({
                type: "GET",
                url: "{{ url('partner/service/delete') }}" + '/' + id,
                data: {},
                success: function(res) {
                    if (res.success == false || res.success == "false") {
                        Swal.fire({
                            text: res.message,
                            icon: "error",
                            buttonsStyling: false,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        })
                    } else if (res.success) {
                        Swal.fire({
                            text: res.message,
                            icon: "success",
                            buttonsStyling: false,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then(function() {
                            // Refresh the data table after successful deletion
                            $('#dataTable').DataTable().ajax.reload();
                        })
                    }
                }
            });
        } else { // if cancel
            Swal.fire({
                text: "Item has not been deleted",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "{{ __('Ok, verstanden!') }}",
                customClass: {
                    confirmButton: "btn fw-bold btn-primary"
                }
            })
        }
    });
}


</script>