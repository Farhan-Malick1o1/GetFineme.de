@extends('user.layout')
@section('title', __('Plans'))
@section('content')

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Account Settings')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-300 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Account Settings')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Container-->
        </div>

        <style type="text/css">
        .description ul li:before{
            content: none;
        }
    </style>

        {{-- //start main section --}}
        <div id="kt_content_container" class="container-xxl">
            <!-- package plan section -->
            <section class="package-plan">
                <form id="kk_modal_payment_form" novalidate>
                    @csrf
                    <div class="messages"></div>
                    <!-- aidl tesdddt -->
                    <div class="row">

                        @foreach($plans as $plan)
                            @php
                                if (isset($plan->data)) {
                                    $description = json_decode($plan->data);
                                } else {
                                   $description = array();
                                }
                            @endphp
                            <!--  -->
                            <div class="col-lg-4 mt-5">
                                <div class="basic box" style="height: 100%;">
                                    <div class="price-table-header" style="flex: 0 0 200px">
                                        <div>
                                            <h2 class="title">{{$plan->name}}</h2>
                                            <input type="hidden" class="plan_id" value="{{$plan->id}}">
                                        </div>

                                        <div class="view pt-5 pb-0 position-relative">
                                            <div class="discount p-0" style="position: absolute; top: 10px; right: 10px;">
                                                @if($plan->price != 0)
                                                <div class="discount_banner" style="padding: 5px 15px; border-radius: 30px">
                                                    <span>@lang('Discount')</span>
                                                    <span class="change_discount">{{$plan->monthly_discount }}%</span>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="icon" style="margin-top: 30px;">
                                                <img src="{{asset($plan->image)}}" alt="hot-air-balloon">
                                            </div>
                                            <div class="cost">
                                                <p class="amount">€{{$plan->price}}</p>
                                                @php
                                                $afterdiscount_percentage  = 100 - intval($plan->monthly_discount);
                                                $discount_val = ($plan->price * 100)/$afterdiscount_percentage;
                                                @endphp
                                                @if($plan->price > 0 && $discount_val > 0)
                                                    <del class="totalPrice" style="width:unset;">€{{round($discount_val)}}</del>
                                                @endif
                                                <p class="detail">{{ __($plan->duration)}}</p>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="description price-table-body px-4 mb-0"  style="overflow-y: unset; height: 100%; flex:1">
                                        <ul class="p-0">
                                            @if(count($description) > 0)
                                                @foreach($description as $desc)
                                                <li>
                                                    <div class="price-table-wrapper d-flex w-100">
                                                        <div style="flex: 0 0 24px;">
                                                            <img src="https://i.postimg.cc/ht7g996V/check.png">
                                                        </div>
                                                        <div style="flex: 1;">
                                                             {{$desc}}
                                                        </div>
                                                    </div>
                                               </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                    </div>

                                    <!-- duration -->
                                    <div class="price-table-footer" style="flex: 0 0 192px">
                                        <div class="px-2 mb-5 mt-4">
                                            @if($plan->price != 0)
                                            <div class="select-wrapper select-wrapper-p" style="margin:0 auto;">
                                                <select class="form-select py-1 plan_duration" name="plan_duration[{{$plan->name}}]" id="select_{{$plan->id}}" onchange="showPaymentModalF('exampleRadios{{$plan->id}}','select_{{$plan->id}}')">
                                                    <option value="" selected>@lang('Select Duration')</option>
                                                    <option value="Monthly">@lang('Monthly')</option>
                                                    <option value="Yearly">@lang('Yearly')</option>
                                                </select>
                                            </div>

                                            <div class="d-flex align-items-center justify-content-center mt-3">
                                                <div class="form-check " style="padding-left: 4.25rem;">
                                                    <input class="form-check-input" type="radio" name="plan" id="exampleRadios{{$plan->id}}" value="{{$plan->id}}" onchange="showPaymentModal(this, 'select_{{$plan->id}}')">
                                                    <label class="form-check-label" for="exampleRadios{{$plan->id}}">@lang('Select') {{$plan->name}} Plan</label>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        @if($plan->price > 0)
                                        <div class="px-2 mb-5">
                                            <p style="text-align:center; font-size:10px !important;">@lang('All prices stated already include the statutory VAT')</p>
                                        </div>
                                        @endif
                                        @if(isset(Auth::user()->planSubscription->plan) && Auth::user()->planSubscription->plan->id == $plan->id && Auth::user()->planSubscription->cancel_plan == 0)
                                        <div class="px-2 mb-5" id="active-plan">
                                            <div class="active-plan-wrapper" >
                                                <div class="active-label text-center" >
                                                    <label style="color:#50cd89;font-size:20px;   text-align:center; font-weight:900">@lang('Your plan')</label>
                                                </div>

                                                <div class="expirey-label text-center">
                                                    <label style="color:#000; font-size:13px;  text-align:center; font-weight:400">@lang('The next payment is on') : {{\Carbon\Carbon::parse(Auth::user()->planSubscription->expiry_time)->format('M-d-Y')}}</label>
                                                </div>

                                                {{--<div class="active-plan-cancel-btn" style="flex: 0 0 50%;"><button type="button" id="cancel_plan" class="btn btn-sm bg-warning w-100" data-plan-id="{{Auth::user()->planSubscription->plan->id}}">@lang('Cancel Plan')</button></div>--}}
                                            </div>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- end duration -->

                                </div>
                            </div>
                        @endforeach

                        <!-- payment form modal -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">@lang('Add Payment')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <!-- This script got from frontendfreecode.com -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-header w-100">
                                                        <!-- Credit card form content -->
                                                        <div class="w-100">
                                                            <!-- credit card info-->
                                                            <div id="credit-card" class="pt-3" style="display: none">
                                                                <div class="form-group mb-2">
                                                                    <label for="username">
                                                                        <h6>@lang('Card Owner')</h6>
                                                                    </label>
                                                                    <input type="text" name="cardOwnerName" placeholder="@lang('Card Owner Name')" required class="form-control" />
                                                                </div>
                                                                <div class="form-group mb-2">
                                                                    <label for="cardNumber">
                                                                        <h6>@lang('Card number')</h6>
                                                                    </label>
                                                                    <div class="input-group">
                                                                        <input type="text" name="cardNumber" placeholder="@lang('valid card number')" class="form-control" required oninput="javascript: if (this.value.length > 16) this.value = this.value.slice(0, 16);" />
                                                                        <div class="input-group-append">
                                                                            <span class="input-group-text text-muted" style="height: 100%; border-radius: 0 0.475rem 0.475rem 0;"> <i class="fab fa-cc-visa mx-1"></i> <i class="fab fa-cc-mastercard mx-1"></i> <i class="fab fa-cc-amex mx-1"></i> </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-sm-8">
                                                                        <div class="form-group">
                                                                            <label>
                                                                                <span class="hidden-xs">
                                                                                    <h6>@lang('Expiration Date')</h6>
                                                                                </span>
                                                                            </label>
                                                                            <div class="input-group">
                                                                                <input type="number" placeholder="MM" name="expiryMonth" class="form-control" required oninput="javascript: if (this.value.length > 2) this.value = this.value.slice(0, 2);" />
                                                                                <input type="number" placeholder="YY" name="expiryYear" class="form-control" required oninput="javascript: if (this.value.length > 4) this.value = this.value.slice(0, 4);" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-4">
                                                                        <div class="form-group mb-4">
                                                                            <label data-toggle="tooltip" title="Three digit CV code on the back of your card">
                                                                                <h6>CVV <i class="fa fa-question-circle d-inline"></i></h6>
                                                                            </label>
                                                                            <input type="text" name="cvcNumber" required class="form-control" oninput="javascript: if (this.value.length > 3) this.value = this.value.slice(0, 3);" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-4 mb-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input payment_check" type="radio" name="payment_channel" value="stripe" id="flexRadioDefault1">
                                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                                        @lang('Pay with stripe')
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-6">
                                                                <div class="form-check">
                                                                    <input class="form-check-input payment_check" type="radio" name="payment_channel" value="paypal" id="flexRadioDefault2">
                                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                                        @lang('Pay with paypal')
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <!-- End -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer d-flex">
                                        <button type="button" class="btn btn-secondary d-inline" data-bs-dismiss="modal">@lang('close')</button>
                                        <button type="submit" class="btn btn-primary d-inline" id="kk_modal_payment_submit">

                                            <span class="indicator-label">@lang('Confirm payment')
                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr064.svg-->
                                                <span class="svg-icon svg-icon-3 ms-2 me-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                         viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="18" y="13" width="13"
                                                              height="2" rx="1" transform="rotate(-180 18 13)"
                                                              fill="black" />
                                                        <path
                                                            d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z"
                                                            fill="black" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                            </span>
                                            <span class="indicator-progress">@lang('Please wait...')
                                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <!-- end payment form modal -->
                    </div>
                </form>
            </section>
            <!-- end package plan section -->
        </div>

    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function(){
            $('.plan_duration').change(function(){
                var $this = $(this);

                var parentBox = $this.closest('.basic');
                var amountElement = parentBox.find('.cost .amount');
                var discountElement = parentBox.find('.change_discount');
                var detailElement = parentBox.find('.cost .detail');
                var totalPriceElement = parentBox.find('.cost .totalPrice');
                var planName = parentBox.find('.title').text().trim();
                var planId = parentBox.find('.plan_id').val();
                var selectedDuration = $this.val();
                var planPrices = <?php echo json_encode($planPrices); ?>;
                var planDiscounts = <?php echo json_encode($planDiscounts); ?>;
                console.log(planPrices);
                // alert(selectedDuration);
                if (selectedDuration === 'Monthly') {

                    var discount = parseInt(planDiscounts[planId]['monthly']);
                    var price = parseInt(planPrices[planId]['monthly']);
                    var after_discount_percentage  = 100 - discount;

                    console.log('Discount : ', discount + " Price : "+ price + " After Discount : " + after_discount_percentage);

                    var total_amount = (price * 100)/after_discount_percentage;

                    discountElement.text(planDiscounts[planId]['monthly'] + '%');
                    amountElement.text('€' + planPrices[planId]['monthly']);
                    totalPriceElement.text('€' + Math.round(total_amount));
                    detailElement.text('monatlich');
                } else if (selectedDuration === 'Yearly') {
                    var discount = parseInt(planDiscounts[planId]['yearly']);

                    var price = parseInt(planPrices[planId]['yearly']);

                    var after_discount_percentage  = 100 - discount;

                    console.log('Discount : ', discount + " Price : "+ price + " After Discount : " + after_discount_percentage);

                    var total_amount = (price * 100)/after_discount_percentage;


                    discountElement.text(planDiscounts[planId]['yearly'] + '%');
                    amountElement.text('€' + planPrices[planId]['yearly']);
                    totalPriceElement.text('€' + Math.round(total_amount));
                    detailElement.text('jährlich');
                }
            });
        });
    </script>

   <!-- show payment modal -->

   <script>
    // Get all select inputs
    const selectElements = document.querySelectorAll('.plan_duration');
    const myModal = document.getElementById('exampleModal');

    function showPaymentModal(radio, selectId) {
        const selectedValue = document.getElementById(selectId).value;

        if (radio.checked && (selectId !== 'select_1')) {
            // Radio input is checked
            console.log("Radio input is checked");

            if (selectedValue === 'Monthly' || selectedValue === 'Yearly') {
                $('#exampleModal').modal('show');
                console.log('selected value :', selectedValue);
            }

        } else {
            console.log("Invalid selection");
        }
    }

    function showPaymentModalF(radioId, selectId) {
        const selectedValue = document.getElementById(selectId).value;
        const radio = document.getElementById(radioId); // Get the radio button element

        if (radio.checked && (selectId !== 'select_1')) {
            console.log("Radio input is checked");

            if (selectedValue === 'Monthly' || selectedValue === 'Yearly') {
                $('#exampleModal').modal('show');
                console.log('selected value :', selectedValue);
            }
        } else {
            console.log("Invalid Selection");
        }
    }

    // Function to reset select input and radio button
    function resetInputs() {

        const selectInputs = document.querySelectorAll('.plan_duration'); // Reset select input
        selectInputs.forEach(function(selectInput) {
            selectInput.selectedIndex = 0;
        });

        const radioButtons = document.querySelectorAll('input[name="plan"]'); // Get all radio buttons
        radioButtons.forEach(function(radioButton) {
            radioButton.checked = false; // Uncheck all radio buttons
        });
    }
    function resetInputsByName(inputNames) {
        inputNames.forEach(function(name) {
            $('input[name="' + name + '"]').val('');
        });
    }

    /*// Event listener for modal hide event
    $('#exampleModal').on('hidden.bs.modal', function (e) {
        var inputNames = ['cardOwnerName', 'cardNumber', 'expiryMonth', 'expiryYear', 'cvcNumber'];
        resetInputsByName(inputNames);
        resetInputs(); // Reset inputs when modal is hidden

    });*/

    $('.payment_check').click(function() {
        var selectedValue = $('input[name="payment_channel"]:checked').val();
        console.log("Selected value: " + selectedValue);
        if (selectedValue === 'stripe') {
            $('#credit-card').show();
        } else {
            $('#credit-card').hide();
        }
    });


</script>

    <script>
        $('#kk_modal_payment_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_modal_payment_submit').attr('disabled', 'true')
            // alert('poikkk');

            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('partnerPaymentSave') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success == false || data.success == "false") {
                        Swal.fire({
                            text: data.message,
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok!",
                            customClass: {
                                confirmButton: "btn btn-light",
                            },
                        }).then(function () {
                            KTUtil.scrollTop();
                            $("#exampleModal").modal('hide');
                        });
                    } else if (data.error || data.error == 'true') {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#kk_modal_payment_form').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_modal_payment_form')[0].reset();
                        $("#exampleModal").modal('hide');
                        if(data.redircet_url){
                            window.location.href = data.redircet_url;
                        }

                        Swal.fire({
                            text: data.message,
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then((function() {
                            //refresh page
                            location.reload();
                            //refresh datatable
                            // $('#dataTable').DataTable().ajax.reload();
                        }))
                    }

                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_modal_payment_submit').removeAttr('disabled')

                }
            });

        })
    </script>


    <script>

        $('#cancel_plan').click(function() {
            var plan_id = $(this).attr("data-plan-id");
            if (confirm("{{ __('Are you sure you want to cancel the plan?') }}")) {
                // Get the CSRF token from the meta tag
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                // Include the CSRF token in the headers of the AJAX request
                $.ajax({
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: "json",
                    contentType: 'application/json; charset=utf-8',
                    url: "{{ route('partner.cancel_active_plan') }}",
                    data: JSON.stringify({
                        'plan_id': plan_id
                    }), // Serialize the data as JSON
                    success: function(data) {
                        //alert(data.success);
                        // Handle different responses from the server
                        if (data.success == true || data.success == "success") {

                            $('#active-plan').hide();
                        }
                        else if (data.success == false || data.success == "false") {

                        }else{
                            $('#active-plan').hide();
                        }
                        // else if (data.error || data.error == 'true') {
                        //     // Handle error message display
                        // } else {
                        //     // Handle success message display and actions
                        // }
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        // Handle AJAX request error
                    }
                });
            }
        });


    </script>

@endpush
