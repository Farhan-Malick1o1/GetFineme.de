<div class="content d-flex flex-column flex-column-fluid" id="kt_content">


    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            @include('partner.portfolio.extra_cover_profile_section')
            <div class="card">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                        </div>
                    </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5"
                        data-select2-id="select2-data-123-0tix">
                        <a href="{{ route('instagram.login') }}" class="btn btn-sm btn-dark me-3">
                            @lang('Import image from instagram')
                        </a>
                        <a href="javascript:;" class="btn btn-sm btn-dark me-3" onclick="addNew()">@lang('Add Portfolio')</a>
                    </div>
                </div>


                <style type="text/css">
                    .drag-card-wrapper {
                        background: #fff;
                        padding: 15px;
                        box-shadow: 0 .5rem 1.5rem .5rem rgba(0, 0, 0, .075) !important;
                        border-radius: 30px;
                        height: 100%;
                    }

                    .drag-card-wrapper img {
                        height: 100%;
                        object-fit: cover;
                        border-radius: 20px;
                        width: 100%;
                    }

                    .card-img-icon.action-icons {
                        position: absolute;
                        top: 20px;
                        right: 20px;
                    }

                    .card-img-icon.action-icons a {
                        display: flex;
                        height: 34px;
                        width: 34px;
                        justify-content: center;
                        align-items: center;
                        background: #fff;
                        border-radius: 50px;
                        box-shadow: 0 .5rem 1.5rem .5rem rgba(0, 0, 0, .075) !important;
                    }

                    .image-desc p {
                        font-size: 14px;
                    }
                </style>
              @if ($images->count())
        <table class="table table-striped">
            {{-- <thead>
                <tr>
                    <th>Caption</th>
                    <th>Media</th>
                    <th>Type</th>
                    <th>Posted At</th>
                </tr>
            </thead> --}}
            <tbody>
                @foreach ($images as $item)
                    <tr>
                        {{-- <td>{{ $item->caption ?? 'No Caption' }}</td> --}}
                        <td>
                            @if ($item->media_type === 'IMAGE' || $item->media_type === 'CAROUSEL_ALBUM')
                                <img src="{{ $item->image }}" alt="Instagram Image" width="120">
                            @elseif($item->media_type === 'VIDEO')
                                <video width="120" controls>
                                    <source src="{{ $item->image }}" type="video/mp4">
                                </video>
                            @endif
                        </td>
                        <td>{{ $item->media_type }}</td>
                        <td>{{ $item->posted_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No media imported yet.</p>
    @endif
                <div class="card-body pt-0" id="kt_table_users_card">
                    <div class="mt-3">
                        <div class="row" id="sortable">
                            @foreach ($portfolio_data as $portfolio)
                                <div class="col-lg-4 mb-3 ui-state-default"
                                    style="border: none !important; background: transparent !important;"
                                    id="{{ $portfolio->id }}">
                                    <div class="drag-card-wrapper position-relative">
                                        <img src="{{ asset($portfolio->image) }}" id="image_id{{ $portfolio->id }}"
                                            class="progress-field card-img-top img-fluid" alt="...">
                                        <div class="image-desc mt-4 mb-4">
                                            <p class="mb-0 progress-field">{{ $portfolio->description ?? '' }}</p>
                                        </div>
                                        <div class="card-img-icon action-icons">
                                            <a title="Edit" class="mb-2" href="javascript:;"
                                                onclick="edit({{ $portfolio->id }})">
                                                <span class="svg-icon svg-icon-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none">
                                                        <path opacity="0.3"
                                                            d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z"
                                                            fill="black"></path>
                                                        <path
                                                            d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z"
                                                            fill="black"></path>
                                                    </svg>
                                                </span>
                                            </a>
                                            <a href="javascript:;" onclick="deletePortfolio({{ $portfolio->id }})"
                                                title="Delete" class="deleteRecord">
                                                <span class="svg-icon svg-icon-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none">
                                                        <path
                                                            d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z"
                                                            fill="black"></path>
                                                        <path opacity="0.5"
                                                            d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z"
                                                            fill="black"></path>
                                                        <path opacity="0.5"
                                                            d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z"
                                                            fill="black"></path>
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            {{-- @foreach ($portfolio_data as $portfolio)
                                <div class="col-lg-4 mb-4 ui-state-default" id="{{ $portfolio->id }}" style="border: none !important; background: transparent !important;">

                                    <!-- Wrapper with flexbox layout -->
                                    <div class="portfolio-item">
                                        <div class="drag-card-wrapper position-relative">
                                            <img src="{{ asset($portfolio->image) }}"
                                                id="image_id{{ $portfolio->id }}"
                                                class="portfolio-img card-img-top img-fluid"
                                                alt="...">

                                            <!-- Action buttons -->
                                            <div class="card-img-icon action-icons position-absolute top-0 end-0 mt-2 me-2">
                                                <a href="javascript:;" onclick="deletePortfolio({{ $portfolio->id }})" title="Delete" class="deleteRecord">
                                                    <span class="svg-icon svg-icon-3">
                                                        <!-- SVG Delete Icon -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none">
                                                            <path
                                                                d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z"
                                                                fill="black"></path>
                                                            <path opacity="0.5"
                                                                d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z"
                                                                fill="black"></path>
                                                            <path opacity="0.5"
                                                                d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z"
                                                                fill="black"></path>
                                                        </svg>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Description below image -->
                                        <div class="image-desc">
                                            <p class="mb-0 progress-field">{{ $portfolio->description ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="kk_modal_new_category" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content rounded">
            <!--begin::Modal header-->
            <div class="modal-header pb-0 border-0 justify-content-end">

                {{-- <div class="mb-13 text-center">
                    <h1 class="mb-3">@lang('Add New Portfolio')</h1>
                </div> --}}
                <!--begin::Close-->
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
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
                <!--begin:Form-->
                <form id="kk_modal_new_category_form_gal" class="form" enctype="multipart/form-data">
                    <div class="messages"></div>
                    {{-- csrf token  --}}
                    @csrf
                    <input type="hidden" name="portfolio_id">

                    <!--begin::Heading-->
                    <div class="mb-13 text-center">
                        <!--begin::Title-->
                        <h1 class="mb-3">@lang('Add New Portfolio')</h1>
                        <!--end::Title-->
                        <div class="text-muted fw-bold fs-5">@lang('Fill up the form and submit')
                        </div>

                    </div>

                    <!--end::Heading-->
                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8 fv-row">
                        <!--begin::Label-->
                        <label class="col-12 col-form-label fw-bold fs-6">
                            <span class="">@lang('Portfolio Name')</span>
                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title=""
                                data-bs-original-title="Name wird nicht veröffentlicht. Lediglich zu Ihrer Orientierung"
                                aria-label="Name wird nicht veröffentlicht. Lediglich zu Ihrer Orientierung"></i>
                        </label>
                        <!--end::Label-->
                        <input type="text" class="form-control form-control-solid" placeholder=""
                            name="name" />
                        <div class="help-block with-errors name-error"></div>
                    </div>
                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8 fv-row">
                        <!--begin::Label-->
                        <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                            <span class="required">@lang('Photo')</span>
                        </label>
                        <!--end::Label-->
                        <div class="card-body text-center pt-0">
                            <!--begin::Image input-->
                            <div id="change_modal_image"
                                class="image-input image-input-empty image-input-outline mb-3"
                                data-kt-image-input="true"
                                style="background-image: url({{ asset('admin/media/blank-image.svg') }})">
                                <!--begin::Preview existing icon-->
                                <div class="image-input-wrapper w-150px h-150px"></div>
                                <!--end::Preview existing icon-->
                                <!--begin::Label-->
                                <label
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="change" data-bs-toggle="tooltip" title=""
                                    data-bs-original-title="@lang('Change icon')">
                                    <i class="fa fa-pencil-alt fs-7"></i>
                                    <!--begin::Inputs-->
                                    <input type="file" name="icon" accept=".png, .jpg, .jpeg">
                                    <input type="hidden" name="icon_remove">
                                    <!--end::Inputs-->
                                </label>
                                <!--end::Label-->
                                <!--begin::Cancel-->
                                <span
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title=""
                                    data-bs-original-title="Cancel icon">
                                    <i class="fa fa-times fs-2"></i>
                                </span>
                                <!--end::Cancel-->
                                <!--begin::Remove-->
                                <span
                                    class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-kt-image-input-action="remove" data-bs-toggle="tooltip" title=""
                                    data-bs-original-title="Remove icon">
                                    <i class="fa fa-times fs-2"></i>
                                </span>
                                <!--end::Remove-->
                            </div>
                            <!--end::Image input-->
                            <!--begin::Description-->
                            <div class="help-block with-errors icon-error"></div>
                            <div class="text-muted fs-7">@lang('Set the image of the service. Just') *.png, *.jpg and *.jpeg
                                @lang('image files are accepted')
                            </div>
                            <!--end::Description-->
                        </div>

                    </div>
                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8 fv-row">
                        <!--begin::Label-->
                        <label class="col-12 col-form-label fw-bold fs-6">
                            <span class="">@lang('Description')</span>
                        </label>
                        <!--end::Label-->
                        <textarea name="description" class="form-control form-control-solid"></textarea>

                        <div class="help-block with-errors description-error"></div>
                    </div>
                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8 fv-row">
                        <!--begin::Label-->
                        <label class="col-12 col-form-label fw-bold fs-6">
                            <span class="">@lang('Image Order')</span>
                        </label>
                        <!--end::Label-->
                        <input type="number" name="image_order" class="form-control form-control-solid"
                            value="{{ $new_image_order ?? 1 }}">

                        <div class="help-block with-errors image_order-error"></div>
                    </div>
                    <!--end::Input group-->


                    <!--begin::Actions-->
                    <div class="text-center">
                        <button type="reset" id="kk_modal_new_service_cancel"
                            class="btn btn-light me-3">@lang('Cancel')</button>
                        <button type="submit" id="kk_modal_new_service_submit" class="btn btn-dark">
                            <span class="indicator-label">@lang('Submit')</span>
                            <span class="indicator-progress">@lang('Please wait')...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                    <!--end::Actions-->
                </form>
                <!--end:Form-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
