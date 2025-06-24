{{-- @php
    $instruction = App\Models\UserInstruction::where('user_id', Auth::user()->id)
        ->orderBy('created_at', 'asc')
        ->first();
    
@endphp


@if (!empty($instruction))
    <div class="modal fade" id="kk_support_modal" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-end">
                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary instructionActionBtn" data-bs-dismiss="modal"
                        data-type="no" data-instruction_id="{{ $instruction->instruction_info->id }}">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2"
                                    rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                    transform="rotate(45 7.41422 6)" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </div>
                    <!--end::Close-->
                </div>
                <!--begin::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <!--begin:Form-->
                    <div class="text-center">
                        <img src="{{ $instruction->instruction_info->image }}" alt="" style="height: 200px">
                        <h1 class="mt-10">{{ __($instruction->instruction_info->name) }}</h1>

                        <p class="text-gray-600">{{ __($instruction->instruction_info->details) }}</p>
                        @if ($instruction->instruction_info->type == 'support')
                            <div class="mt-10">
                                <button type="button" class="btn btn-outline-primary instructionActionBtn"
                                    data-type="no" data-instruction_id="{{ $instruction->instruction_info->id }}">
                                    @lang('No, Thanks.')
                                </button>
                                <button type="button" class="btn btn-primary tawk-toggle instructionActionBtn"
                                    data-type="yes" data-instruction_id="{{ $instruction->instruction_info->id }}">
                                    @lang('Ok! Help Me.')
                                </button>
                            </div>
                        @else
                            <div class="mt-10">
                                <button type="button" class="btn btn-outline-primary instructionActionBtn"
                                    data-type="no" data-instruction_id="{{ $instruction->instruction_info->id }}">
                                    @lang('No, Thanks.')
                                </button>
                                <a type="button" class="btn btn-primary instructionActionBtn" data-type="yes"
                                    data-instruction_id="{{ $instruction->instruction_info->id }}">
                                    @lang("Let's go")
                                </a>
                            </div>
                        @endif
                    </div>
                    <!--end::Actions-->
                    <!--end:Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>
    <!--end::Modal - New Product/Service-->
    @push('script')
        <script type="text/javascript">
            $(window).on('load', function() {
                $('#kk_support_modal').modal('show');
            });

            $('body').on('click', '.instructionActionBtn', function() {
                var type = $(this).data('type');
                var instruction_id = $(this).data('instruction_id');
                //send ajax
                // $('#kk_support_modal').modal('hide');
                $.ajax({
                    url: "{{ route('user.instruction.update') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        type: type,
                        instruction_id: instruction_id
                    },
                    success: function(data) {
                        $('#kk_support_modal').modal('hide');
                        if (data.redirect_url && data.redirect_url.length > 2) {
                            if($('.instructionActionBtn').hasClass('tawk-toggle')){

                            }else{
                                window.location.href = data.redirect_url;
                            }
                           
                        }
                    }
                });
            });
        </script>
    @endpush
@endif --}}
