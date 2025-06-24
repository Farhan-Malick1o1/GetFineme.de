<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.css"
    integrity="sha512-5ZQRy5L3cl4XTtZvjaJRucHRPKaKebtkvCWR/gbYdKH67km1e18C1huhdAc0wSnyMwZLiO7nEa534naJrH6R/Q=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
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

    #imageCropper {
        max-width: 50%;
        /* This rule is very important, please do not ignore this! */
    }
</style>

<div class="position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center">
    @if ($image_path)
        <img id="_avatar" class="avatar _avatar rounded-circle" height="87px" width="87px"
            style="padding:2px; object-fit: cover; object-position: center;" alt="avatar" src="{{ $image_path }}"
            alt="">
    @else
        @if (App\Models\Setting::getOption('default_avatar'))
            <img id="_avatar" class="avatar _avatar rounded-circle" height="90px" width="90px"
                src="{{ asset(App\Models\Setting::getOption('default_avatar')) }}" alt="">
        @else
            <img src="{{ asset('uploads/male-user-shadow.png') }}" id="_avatar" class="avatar _avatar rounded-circle"
                height="90px" width="90px" alt="image" style="object-fit: cover;">
        @endif
    @endif
</div>
<!-- Edit button -->
<input type="hidden" name="avatar_remove">

<label for="fileInput"
    class="edit-btn shadow-lg rounded-circle d-flex align-items-center justify-content-center position-absolute"
    style="bottom: 0; right: 0; width: 30px; height: 30px; background: white;">
    <img src="{{ asset('frontend/PartnersPage/icons/edit.svg') }}" alt="edit" style="width: 24px;" />
    {{-- <span class="online-badge rounded-circle"></span> --}}
</label>

<input type="file" id="fileInput" name="avatar" style="display: none;" class="fileUpload"
    accept=".png, .jpg, .jpeg">


<!-- Text for completion -->
<button class="border-0 avatar-btn fs-xs fw-medium mt-2 mt-md-0 completion-btn-profile ">
    0% Vollständig
</button>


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
                        <svg xmlns="http://www.w3.org/2000000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                transform="rotate(-45 6 17.3137)" fill="black" />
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

    {{-- image upload by ajax and cropper js end  --}}
@endpush
