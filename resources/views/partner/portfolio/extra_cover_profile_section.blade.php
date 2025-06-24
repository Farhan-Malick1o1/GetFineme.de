<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.css"
    integrity="sha512-5ZQRy5L3cl4XTtZvjaJRucHRPKaKebtkvCWR/gbYdKH67km1e18C1huhdAc0wSnyMwZLiO7nEa534naJrH6R/Q=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    #imageCropper {
        max-width: 100%;
        /* This rule is very important, please do not ignore this! */
    }
    .btn-black {
    background-color: #000000;
    color: #fff;
    border: none;
    padding: 6px 16px;
    border-radius: 4px;
}

.btn-black:hover {
    color: #000000;
    background-color: #000000;
    border-color: #000000;
}
</style>

{{-- section start  --}}
<div class="card mb-3">
    {{-- <div>
        <a target="_blank"
            href="{{ url('search?user_id=' . Auth::user()->id . '&category_id=' . Auth::user()->partner_info->category_id . 'latitude=' . Auth::user()->partner_info->latitude . '&longitude=' . Auth::user()->partner_info->longitude . '') }}"
            class="btn btn-dark btn-sm end-0 me-3 mt-4 position-absolute right">@lang('Preview')</a>
    </div> --}}
    <!--begin::Input group-->
    <div class="row mb-6 p-5">
        <div class="col-md-6 col-sm-12">
            <label class="form-label fw-bold fs-6">@lang('Cover Photo')</label>

            <div>
                <!--begin::Image input-->
                <div class="image-input image-input-outline " data-kt-image-input="true">
                    <!--begin::Preview existing avatar-->
                    <div class="image-input-wrapper cover_photo_preview w-200px h-125px"
                        style="background-image: url({{ asset(Auth::user()->partner_info->cover_photo) }})">
                    </div>
                    <!--end::Preview existing avatar-->
                    <!--begin::Label-->
                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                        data-kt-image-input-action="change" data-bs-toggle="tooltip" title=""
                        data-bs-original-title="@lang('Change cover photo')">
                        <i class="fa fa-pencil-alt fs-7"></i>
                        <!--begin::Inputs-->
                        <input type="file" name="cover_photo" class="fileUpload" accept=".png, .jpg, .jpeg">
                        <input type="hidden" name="cover_remove">
                        <!--end::Inputs-->
                    </label>
                    <!--end::Label-->
                </div>
                <!--end::Image input-->
                <!--begin::Hint-->
                <div class="form-text">@lang('Allowed file types'): png, jpg, jpeg @lang('and recommendation image size is 160*200 px')</div>
                <!--end::Hint-->
            </div>

        </div>
        <!--begin::Label-->

        <div class="col-md-6 col-sm-12">
            <!--begin::Label-->
            <label class="form-label fw-bold fs-6">@lang('Profile Picture')</label>
            <!--end::Label-->
            <!--begin::Col-->
            <div class="">
                <!--begin::Image input-->
                <div class="image-input image-input-outline" data-kt-image-input="true">
                    <!--begin::Preview existing avatar-->
                    <div class="image-input-wrapper avatar_preview w-125px h-125px"
                        style="background-image: url({{ asset(Auth::user()->avatar) }})"></div>
                    <!--end::Preview existing avatar-->
                    <!--begin::Label-->
                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                        data-kt-image-input-action="change" data-bs-toggle="tooltip" title=""
                        data-bs-original-title="@lang('Change profile picture')">
                        <i class="fa fa-pencil-alt fs-7"></i>
                        <!--begin::Inputs-->
                        <input type="file" name="avatar" class="fileUpload" accept=".png, .jpg, .jpeg">
                        <input type="hidden" name="avatar_remove">
                        <!--end::Inputs-->
                    </label>
                </div>
                <!--end::Image input-->
                <!--begin::Hint-->
                <div class="form-text">@lang('Allowed file types'): png, jpg, jpeg and @lang('and recommendation image size is 160*160 px').</div>
                <!--end::Hint-->
            </div>
            <!--end::Col-->
        </div>
    </div>
    <!--end::Input group-->


</div>
{{-- section end  --}}


<!--begin::cropper Modals-->
<div class="modal fade" id="kk_image_cropper_modal" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <!--begin::Modal content-->
        <div class="modal-content rounded">
            <!--begin::Modal header-->
            <div class="modal-header pb-0 border-0 justify-content-end">
                <!--begin::Close-->
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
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
                <div class="img-container">
                    <img id="imageCropper" src="https://media3.giphy.com/media/3oEjI6SIIHBdRxXI40/200.gif">
                </div>


                <!--begin::Actions-->
                <div class="text-center mt-5">
                    <button type="reset" data-bs-dismiss="modal" class="btn btn-light me-3">@lang('Cancel')</button>
                    <button type="submit" id="cropImage" class="btn btn-dark">
                        <span class="indicator-label">@lang('Submit')</span>
                        <span class="indicator-progress">@lang('Please wait...')
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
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
<!--end::cropper Modals-->


@push('script')
    {{-- image upload by ajax and cropper js start  --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.min.js"
        integrity="sha512-IlZV3863HqEgMeFLVllRjbNOoh8uVj0kgx0aYxgt4rdBABTZCl/h5MfshHD9BrnVs6Rs9yNN7kUQpzhcLkNmHw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        var $modal = $('#kk_image_cropper_modal');
        var image = document.getElementById('imageCropper');
        var name;
        var cropper;

        $('.fileUpload').on('change', function(e) {
            var files = e.target.files;
            name = $(this).attr('name')
            var done = function(url) {
                image.src = url;
                $modal.modal('show');
            };
            var reader;
            var file;
            var url;

            if (files && files.length > 0) {
                file = files[0];

                if (URL) {
                    done(URL.createObjectURL(file));
                } else if (FileReader) {
                    reader = new FileReader();
                    reader.onload = function(e) {
                        done(reader.result);
                    };
                    reader.readAsDataURL(file);
                }
            }
        })


        $modal.on('shown.bs.modal', function() {
            if (name == "avatar") {
                cropper = new Cropper(image, {
                    aspectRatio: 1,
                    viewMode: 3,
                    dragMode: 'move',
                });
            } else if (name == "cover_photo") {
                cropper = new Cropper(image, {
                    aspectRatio: 15 / 10,
                    viewMode: 3,
                    minContainerHeight: 50,
                    dragMode: 'move',
                });
            }

        }).on('hidden.bs.modal', function() {
            cropper.destroy();
            cropper = null;
        });

        $("#cropImage").click(function() {
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#cropImage').attr('disabled', 'true')

            if (name == "avatar") {
                canvas = cropper.getCroppedCanvas({
                    width: 200,
                    height: 200,
                });
            } else if (name == "cover_photo") {
                canvas = cropper.getCroppedCanvas({
                    width: 600,
                    height: 320,
                });
            }

            canvas.toBlob(function(blob) {
                url = URL.createObjectURL(blob);
                var reader = new FileReader();
                reader.readAsDataURL(blob);
                reader.onloadend = function() {
                    var base64data = reader.result;

                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        url: "{{ url('account-settings/image-upload') }}",
                        data: {
                            '_token': "{{ csrf_token() }}",
                            'image': base64data,
                            name: name
                        },
                        success: function(data) {
                            $('.fileUpload').val('')
                            if (name == "avatar") {
                                $('.avatar_preview').css('background-image', 'url(' + data
                                    .src + ')')
                                $('.avatar_preview_src').attr('src', data.src)
                            } else if (name == "cover_photo") {
                                $('.cover_photo_preview').css('background-image', 'url(' +
                                    data.src + ')')
                            }

                            $('.indicator-label').show()
                            $('.indicator-progress').hide()
                            $('#cropImage').removeAttr('disabled')
                            $modal.modal('hide');

                            //show swal success message
                            Swal.fire({
                                text: "{{ __('Updated Successfully!') }}",
                                icon: "success",
                                buttonsStyling: false,
                                confirmButtonText: "@lang('Ok')",
                                customClass: {
                                    confirmButton: "btn btn-dark"
                                }
                            });
                        }
                    });
                }
            });
        })
    </script>
    {{-- image upload by ajax and cropper js end  --}}
@endpush
