       <!--begin::Form-->
       <form action="{{ url('admin/theme/save-settings/booking') }}" method="POST" enctype="multipart/form-data" id="kt_project_settings_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate">
        @csrf

        <!--begin::Card body-->
        @foreach ($booking_section as $key => $value)
        {{-- @php
            dd($value->title_1)
        @endphp --}}
        <div class="card-body p-9">
            <!--begin::Card title-->
            <div class="card-title fs-3 fw-bolder">@lang('Step') {{ $key+1 }}</div>
            <!--end::Card title-->
            <!--begin::Row-->
            <div class="row mb-8">
                <!--begin::Col-->
                <div class="col-xl-3">
                    <div class="fs-6 fw-bold mt-2 mb-3 text-capitalize">@lang('Title')<span class="text-danger">*</span></div>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-xl-9 fv-row fv-plugins-icon-container">
                    <input type="text" class="form-control form-control-solid" name="title[{{$key}}]" value="{{ isset($value->title) ? $value->title: '' }}">
                <div class="fv-plugins-message-container invalid-feedback"></div></div>
            </div>
            <!--end::Row-->
            <!--begin::Row-->
            <div class="row mb-8">
                <!--begin::Col-->
                <div class="col-xl-3">
                    <div class="fs-6 fw-bold mt-2 mb-3 text-capitalize">@lang('Description')<span class="text-danger">*</span></div>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-xl-9 fv-row fv-plugins-icon-container">
                    <textarea name="description[{{$key}}]" class="form-control form-control-solid" rows="5" spellcheck="false">{{ @$value->description  }}</textarea>
                    <div class="fv-plugins-message-container invalid-feedback"></div>
                </div>
            </div>
            <!--end::Row-->
            <!--begin::Row-->
            <div class="row mb-5">
                <!--begin::Col-->
                <div class="col-xl-3">
                    <div class="fs-6 fw-bold mt-2 mb-3 text-capitalize">@lang('Icon')<span class="text-danger">*</span></div>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-lg-8">
                    <!--begin::Image input-->
                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{ asset($value->icon) }}')">
                        <!--begin::Preview existing avatar-->
                        <div class="image-input-wrapper w-125px h-125px bgi-position-center" style="background-size: 75%; background-image: url('{{ asset($value->icon) }}')"></div>
                        <!--end::Preview existing avatar-->
                        <!--begin::Label-->
                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="" data-bs-original-title="Change avatar">
                            <i class="fa fa-pencil-alt fs-7"></i>
                            <!--begin::Inputs-->
                            <input type="file" name="icon{{$key}}" accept=".png, .jpg, .jpeg">
                            <input type="hidden" name="remove_icon{{$key}}">
                            <input type="hidden" name="old_image_path[{{$key}}]" value="{{ isset($value->icon) ? $value->icon: '' }}">
                            <!--end::Inputs-->
                        </label>
                        <!--end::Label-->
                        <!--begin::Cancel-->
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="" data-bs-original-title="Cancel avatar">
                            <i class="fa fa-times fs-2"></i>
                        </span>
                        <!--end::Cancel-->
                        <!--begin::Remove-->
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="" data-bs-original-title="Remove avatar">
                            <i class="fa fa-times fs-2"></i>
                        </span>
                        <!--end::Remove-->
                    </div>
                    <!--end::Image input-->
                    <!--begin::Hint-->
                    <div class="form-text">@lang('Allowed file types'): png, jpg, jpeg.</div>
                    <!--end::Hint-->
                </div>
                    <!--end::Col-->
            </div>
            <!--end::Row-->

        </div>
        <!--end::Card body-->
        @endforeach
         <!--begin::Card footer-->
            <div class="card-footer d-flex justify-content-end py-6 px-9">
                <button type="reset" class="btn btn-light btn-active-light-primary me-2">@lang('Discard')</button>
                <button type="submit" class="btn btn-primary" id="kt_project_settings_submit">@lang('Discard')</button>
            </div>
            <!--end::Card footer-->
        <input type="hidden"><div></div>
    </form>
    <!--end:Form-->
