  {{-- Update Booking Status modal start --}}
  <div class="modal fade" id="kk_update_status_modal" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header pb-0 border-0 justify-content-end">
                <!--begin::Close-->
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                        </svg>
                    </span>
                    <!--end::Svg Icon-->
                </div>
                <!--end::Close-->
            </div>
            <!--begin::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body scroll-y mx-5 mx-xl-18 pt-0 pb-15">
                <!--begin::Content-->
                <div class="text-center mb-13">
                    <h1 class="mb-3">@lang('Update Booking Status')</h1>
                    <div class="text-muted fw-bold fs-5">@lang('Update booking status')</div>
                </div>
                <!--end::Content-->
                <!--begin::Form-->
                @php
                    $statuses = App\Models\Status::orderBy('id','asc')->where('name','!=','pending')->get();
                @endphp
                <form id="kk_update_status_form" data-kt-search-element="form" class="w-100 position-relative mb-5" autocomplete="off">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{$booking->id}}">
                    <label class="required fs-6 fw-bold mb-2">@lang('Update Booking Status')</label>
                    <select class="form-select form-select-solid text-capitalize" data-control="select2" data-hide-search="true" data-placeholder="{{$booking->status}}" name="status">
                        @foreach ($statuses as $status)
                            <option value="{{$status->name}}" {{$status->name == $booking->status ? 'selected' : ''}}>
                                <span class="text-capitalize">{{$status->name}}</span></option>
                        @endforeach
               
                    </select>
                    <div class="help-block with-errors employee_id-error"></div>

                    <!--begin::Actions-->
                    <div class="text-center mt-10">
                        <button type="button"  class="btn btn-light me-3" data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit"  class="btn btn-primary" id="kk_update_status_submit_btn">
                            <span class="indicator-label">@lang('Submit')</span>
                            <span class="indicator-progress">@lang('Please wait...')
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                    <!--end::Actions-->
                            
                </form>
                <!--end::Form-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
{{-- Update Booking Status modal end --}}

@push('script')
    <script>
        $('body').on('click','#kk_update_status',function(){
            var status = $(this).data('status')
            var booking_id = $(this).data('booking_id')
            var alert_message= '';
            if( status == 'completed'){
                alert_message = "@lang('Please confirm that you received the payment before completing the booking.')";
            }else if( status == 'cancel'){
                alert_message = "@lang('Do you really want to cancel this booking?')";
            }else if( status == 'accepted'){
                alert_message = "@lang('Do you really want to accept this booking?')";
            }else {
                alert_message = "@lang('Do you really want to change this status? Please confirm.')";
                $('#kk_update_status_modal').modal('show')
            }

            // confirmation 
            Swal.fire({
                text: alert_message,
                icon: "info",
                showCancelButton: !0,
                buttonsStyling: !1,
                cancelButtonText: "{{ __('No, cancel') }}",
                confirmButtonText: "{{__('Confirm')}}",
                customClass: {
                    cancelButton: "btn fw-bold btn-active-light-primary",
                    confirmButton: "btn fw-bold btn-danger",
                }
            }).then((function (o) {
                if(o.value){ //if agree
                    var formData = new FormData();

                    formData.append('_token', "{{csrf_token()}}");
                    formData.append('status', status);
                    formData.append('booking_id', booking_id);

                        $.ajax({
                            type:"POST",
                            url: "{{ url('employee/booking/update-status')}}",
                            data:formData,
                            cache:false,
                            contentType: false,
                            processData: false,
                            success:function(data){
                                if(data.success){
                                    Swal.fire({
                                        text: data.message,
                                        icon: "success",
                                        buttonsStyling: !1,
                                        confirmButtonText: "{{__('Ok, verstanden!')}}",
                                        customClass: {
                                            confirmButton: "btn fw-bold btn-primary"
                                        }
                                    }).then((function () {
                                        //refresh page
                                        location.reload();
                                    }))
                                }else{
                                    Swal.fire({
                                        text: data.message,
                                        icon: "error",
                                        buttonsStyling: !1,
                                        confirmButtonText: "{{__('Ok, verstanden!')}}",
                                        customClass: {
                                            confirmButton: "btn fw-bold btn-primary"
                                        }
                                    }).then((function () {
                                        //refresh page
                                        location.reload();
                                    }))
                                }

                            }
                        }); //END AJAX
                }

            }))//EMD SWAL

            

        })



        $('#kk_update_status_form').on('submit',function(e){
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_update_status_submit_btn').attr('disabled','true')

            var alert_message = '';
            var status = $('select[name="status"]').val();
            if( status == 'completed'){
                alert_message = "@lang('Please confirm that you received the payment before completing the booking.')";
            }else {
                alert_message = "@lang('Do you really want to change this status? Please confirm.')";
            }
            // confirmation 
            Swal.fire({
                text: alert_message,
                icon: "info",
                showCancelButton: !0,
                buttonsStyling: !1,
                confirmButtonText: "{{__('Confirm')}}",
                cancelButtonText: "{{ __('No, cancel') }}",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then((function (o) {
                if(o.value){ //if agree
                    var formData = new FormData();

                    formData.append('_token', $('input[name="_token"]').val());
                    formData.append('status', $('select[name="status"]').val());
                    formData.append('booking_id', $('input[name="booking_id"]').val());

                        $.ajax({
                            type:"POST",
                            url: "{{ url('employee/booking/update-status')}}",
                            data:formData,
                            cache:false,
                            contentType: false,
                            processData: false,
                            success:function(data){
                                if(data.success ==  false || data.success ==  "false"){
                                    var arr = Object.keys(data.errors);
                                    var arr_val = Object.values(data.errors);
                                    for(var i= 0;i < arr.length;i++){
                                    $('.'+arr[i]+'-error').text(arr_val[i][0])
                                    }
                                }else if(data.error || data.error == 'true'){
                                    var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data.message + '</div>';
                                    $('#kk_update_status_form').find('.messages').html(alertBox).show();
                                }else{
                                    // empty the form
                                    $('#kk_update_status_form')[0].reset();
                                    $("#kk_update_status_modal").modal('hide');

                                    Swal.fire({
                                        text: data.message,
                                        icon: "success",
                                        buttonsStyling: !1,
                                        confirmButtonText: "{{__('Ok, verstanden!')}}",
                                        customClass: {
                                            confirmButton: "btn fw-bold btn-primary"
                                        }
                                    }).then((function () {
                                        //refresh page
                                        location.reload();
                                    }))
                                }

                            $('.indicator-label').show()
                            $('.indicator-progress').hide()
                            $('#kk_update_status_submit_btn').removeAttr('disabled')

                            }
                        }); //END AJAX
                }else{
                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_update_status_submit_btn').removeAttr('disabled')
                }

            }))//EMD SWAL



        })

    </script>
@endpush