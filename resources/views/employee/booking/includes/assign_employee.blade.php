  {{-- assign employee modal start --}}
  <div class="modal fade" id="kk_assign_employee_modal" tabindex="-1" aria-hidden="true">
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
                    <h1 class="mb-3">@lang('Assign Employee')</h1>
                    <div class="text-muted fw-bold fs-5">@lang('Change/assign a new employee for this appointment')</div>
                </div>
                <!--end::Content-->
                <!--begin::Form-->
        
                <form id="kk_assign_employee_form" data-kt-search-element="form" class="w-100 position-relative mb-5" autocomplete="off">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{$booking->id}}">
                    <label class="required fs-6 fw-bold mb-2">@lang('Assign Employee')</label>
                    <select class="form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="@lang('Select a employee')" name="employee_id">
                        <option value="">@lang('Select employee')...</option>
                        @foreach ($booking->partner->employees as $employee)
                            <option value="{{$employee->user_id}}" {{$booking->employee_id == $employee->user_id ? 'selected' : ''}}>{{$employee->user_info->name}}</option>
                        @endforeach
               
                    </select>
                    <div class="help-block with-errors employee_id-error"></div>

                    <!--begin::Actions-->
                    <div class="text-center mt-10">
                        <button type="button"  class="btn btn-light me-3" data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit"  class="btn btn-primary" id="kk_assign_employee_submit_btn">
                            <span class="indicator-label">@lang('Submit')</span>
                            <span class="indicator-progress">@lang('Please wait')...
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
{{-- assign employee modal end --}}

@push('script')
    <script>
        $('body').on('click','#kk_assign_employee',function(){
            $('#kk_assign_employee_modal').modal('show')
        })

        $('#kk_assign_employee_form').on('submit',function(e){
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_assign_employee_submit_btn').attr('disabled','true')

            var formData = new FormData(this);
            $.ajax({
                type:"POST",
                url: "{{ url('partner/booking/assign-employee')}}",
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
                        $('#kk_assign_employee_form').find('.messages').html(alertBox).show();
                    }else{
                        // empty the form
                        $('#kk_assign_employee_form')[0].reset();
                        $("#kk_assign_employee_modal").modal('hide');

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
                $('#kk_assign_employee_submit_btn').removeAttr('disabled')

                }
          });

        })

    </script>
@endpush