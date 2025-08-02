<div class="mb-3 ">
    <!-- Action Buttons -->
    <div class="d-sm-flex align-items-center desktopView">
        <div class="d-flex overflow-scroll badge-scroll gap-2 my-1" id="badge-filter">
            <span class="badge rounded-filter active AllServices"
                onclick="filterSubcategories('')">@lang('All')</span>
            @foreach ($Cat as $cat)
                <span class="badge rounded-filter new-category-badge"
                    onclick="filterNewSubcategories('{{ $cat->category_name }}', '{{ $cat->id }}', this)"
                    data-name="{{ $cat->category_name }}" data-id="{{ $cat->id }}" style="cursor: pointer;">
                    {{ $cat->category_name }}
                </span>
            @endforeach

            @foreach ($parent_categories as $cat)
                <form action="{{ route('delete-super-category', $cat->id) }}" method="POST"
                    id="delete-form-{{ $cat->id }}">
                    @csrf
                    @method('DELETE')
                    <span class="badge rounded-filter position-relative progress-field"
                        onmouseenter="showDeleteIcon({{ $cat->id }})"
                        onmouseleave="hideDeleteIcon({{ $cat->id }})"
                        onclick="filterSubcategories('{{ $cat->super_category }}')">
                        {{ $cat->super_category }}
                        <span class="delete-icon"
                            onclick="confirmDelete('{{ $cat->id }}', '{{ $cat->super_category }}')"
                            id="delete-icon-{{ $cat->id }}">
                            &times;
                        </span>
                    </span>
                </form>
            @endforeach
            <img id="iconSubcatgeory" src="{{ asset('frontend/PartnersPage/icons/plus.svg') }}" alt="add"
                data-bs-toggle="modal" data-bs-target="#myModal" style="cursor: pointer;">
        </div>
    </div>

    <!-- ðŸŸ¢ Mobile New Filter Section -->
    <div class="d-block d-sm-none mt-2" id="mobile-new-filter-section">
        <div class="d-flex overflow-scroll badge-scroll gap-2" id="mobile-sub-categories-new">
            @foreach ($SubCat as $categorySubCats)
                @foreach ($categorySubCats as $sub_cat)
                    <div class="subcategory-group" data-category-id="{{ $sub_cat->new_category_id }}"
                        style="display: none;">
                        <button
                            class="progress-field fw-normal nav-link rounded-filter-mobile new-subcategory-item fs-sm"
                            data-sub-cat-id="{{ $sub_cat->id }}" id="v-pills-{{ $sub_cat->id }}-tab"
                            data-toggle="pill" data-target="#v-pills-{{ $sub_cat->id }}" type="button" role="tab"
                            aria-controls="v-pills-{{ $sub_cat->id }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            data-parent-super-category="{{ $sub_cat->category_name }}"
                            data-sub-cat-name="{{ $sub_cat->sub_category }}">
                            {{ $sub_cat->sub_category }}
                        </button>
                    </div>
                @endforeach
            @endforeach

            <!-- Add Button -->
            <img id="iconSubcatgeory2" src="{{ asset('frontend/PartnersPage/icons/sub_plus.svg') }}" alt="add"
                data-bs-toggle="modal" data-bs-target="#subCategoryModal"
                style="cursor: pointer; width: 60px; margin-top:15px; margin-bottom:15px; border-radius: 10px;">
        </div>
    </div>

    <!-- ðŸŸ¡ Mobile Old Filter Section -->
    <div class="d-block d-sm-none mt-2" id="mobile-old-filter-section">
        <div class="d-flex overflow-scroll badge-scroll gap-2" id="mobile-sub-categories-old">
            @foreach ($sub_categories as $index => $cat)
                <button
                    class="progress-field fw-normal rounded-filter-mobile mobile-subcategory-group nav-link subcategory-item {{ $index === 0 ? 'active' : '' }} fs-sm"
                    id="v-pills-{{ $cat->id }}-tab" data-toggle="pill" data-target="#v-pills-{{ $cat->id }}"
                    type="button" role="tab" aria-controls="v-pills-{{ $cat->id }}"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                    data-parent-super-category="{{ $cat->super_category }}" data-sub-cat-name="{{ $cat->name }}">
                    {{ $cat->name }}
                </button>
            @endforeach

            <!-- Add Button -->
            <img id="iconSubcatgeory3" src="{{ asset('frontend/PartnersPage/icons/sub_plus.svg') }}" alt="add"
                data-bs-toggle="modal" data-bs-target="#subCategoryModal"
                style="cursor: pointer; width: 60px; margin-top:15px; margin-bottom:15px; border-radius: 10px;">
        </div>
    </div>

    <div class="d-flex flex-column flex-sm-row  align-items-start my-3  border-bottom pb-5">
        <!-- Desktop sub-category sidebar (hidden on mobile) -->
        <!-- ðŸŸ¦ Shared Wrapper (1 Column) -->
        <div class="sidebar-scroll-wrapper d-none d-sm-block">
            <!-- ðŸŸ¡ Old Filter Section -->
            <div id="old-filter-section">
                <div class="nav flex-column flex-md-column flex-row flex-nowrap sidebar-tabs" id="v-pills-tab-old"
                    role="tablist" aria-orientation="vertical">
                    @php
                        $validSubCategories = $sub_categories->filter(fn($cat) => $cat && !empty($cat->name));
                    @endphp

                    @forelse ($validSubCategories as $index => $cat)
                        {{-- <button
                            class="progress-field fw-normal nav-link subcategory-item {{ $index === 0 ? 'active' : '' }} fs-sm"
                            id="v-pills-{{ $cat->id }}-tab" data-toggle="pill"
                            data-target="#v-pills-{{ $cat->id }}" type="button" role="tab"
                            aria-controls="v-pills-{{ $cat->id }}"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                            data-parent-super-category="{{ $cat->super_category }}"
                            data-sub-cat-name="{{ $cat->name }}">
                            {{ $cat->name }}
                        </button> --}}
                        <form action="{{ route('delete-sub-category', $cat->id) }}" method="POST"
                            id="delete-form-sub-{{ $cat->id }}">
                            @csrf
                            @method('DELETE')
                            <span
                                class="badge rounded-filter position-relative progress-field
                       fw-normal nav-link subcategory-item {{ $index === 0 ? 'active' : '' }} fs-sm"
                                id="v-pills-{{ $cat->id }}-tab" data-toggle="pill"
                                data-target="#v-pills-{{ $cat->id }}" type="button" role="tab"
                                aria-controls="v-pills-{{ $cat->id }}"
                                aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                data-parent-super-category="{{ $cat->super_category }}"
                                data-sub-cat-name="{{ $cat->name }}"
                                onmouseenter="showDeleteIcon({{ $cat->id }})"
                                onmouseleave="hideDeleteIcon({{ $cat->id }})">
                                {{ $cat->name }}
                                <span class="delete-icon"
                                    onclick="confirmDeleteSub('{{ $cat->id }}', '{{ $cat->name }}')"
                                    id="delete-icon-{{ $cat->id }}">
                                    &times;
                                </span>
                            </span>
                        </form>

                    @empty
                        <p class="text-center">Unterkategorie</p>
                    @endforelse

                        @foreach ($SubCatAll as $index => $sub_cat)
                            <div  class="subcategory-group1 subMainCatgeory2" data-category-id="{{ $sub_cat->new_category_id }}"
                                style="display: block;">
                                <button class="progress-field fw-normal nav-link new-subcategory-item fs-sm"
                                    data-sub-cat-id="{{ $sub_cat->id }}" id="v-pills-{{ $sub_cat->id }}-tab"
                                    data-toggle="pill" data-target="#v-pills-{{ $sub_cat->id }}" type="button"
                                    role="tab" aria-controls="v-pills-{{ $sub_cat->id }}"
                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                    data-parent-super-category="{{ $sub_cat->category->category_name }}"
                                    data-sub-cat-name="{{ $sub_cat->sub_category }}">
                                    {{ $sub_cat->sub_category }}
                                </button>
                            </div>

                    @endforeach


                    <img id="iconSubcatgeory4" src="{{ asset('frontend/PartnersPage/icons/sub_plus.svg') }}"
                        alt="add" data-bs-toggle="modal" data-bs-target="#subCategoryModal"
                        style="cursor: pointer; width: 100%; margin-top:15px; margin-bottom:15px; border-radius:10px">
                </div>
            </div>
            <!-- ðŸŸ¢ New Filter Section -->
            <div id="new-filter-section" style="display: none;">
                <div class="nav flex-column flex-md-column flex-row flex-nowrap sidebar-tabs" id="v-pills-tab"
                    role="tablist" aria-orientation="vertical">
                    @foreach ($SubCat as $categorySubCats)
                        @foreach ($categorySubCats as $index => $sub_cat)
                            <div class="subcategory-group " data-category-id="{{ $sub_cat->new_category_id }}"
                                style="display: none;">
                                <button class="progress-field fw-normal nav-link new-subcategory-item fs-sm"
                                    data-sub-cat-id="{{ $sub_cat->id }}" id="v-pills-{{ $sub_cat->id }}-tab"
                                    data-toggle="pill" data-target="#v-pills-{{ $sub_cat->id }}" type="button"
                                    role="tab" aria-controls="v-pills-{{ $sub_cat->id }}"
                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                    data-parent-super-category="{{ $sub_cat->category_name }}"
                                    data-sub-cat-name="{{ $sub_cat->sub_category }}">
                                    {{ $sub_cat->sub_category }}
                                </button>
                            </div>
                        @endforeach
                    @endforeach
                    <img id="iconSubcatgeory5" src="{{ asset('frontend/PartnersPage/icons/sub_plus.svg') }}"
                        alt="add" data-bs-toggle="modal" data-bs-target="#subCategoryModal"
                        style="cursor: pointer; width: 100%; margin-top:15px; margin-bottom:15px; border-radius:10px">
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="tab-content flex-grow-1" id="v-pills-tabContent">
            <!-- Dynamic Content Will Be Loaded Here -->
            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                aria-labelledby="v-pills-home-tab">
                <div id="resultDivWrapper" class="scrollable-service-list">
                    <div id="resultDiv" class="service-items flex-wrap progress-field">
                        <!-- Services will be loaded here dynamically -->
                    </div>
                </div>
                <img id="iconSubcatgeory6" src="{{ asset('frontend/PartnersPage/icons/ServicesBtn.svg') }}"
                    alt="add" data-bs-toggle="modal" data-bs-target="#kk_modal_new_product"
                    style="cursor: pointer; width: 100%; margin-top:15px; margin-bottom:15px; border-radius:15px; margin-top:10px">

                <div class="loadMoreText row justify-content-center" style="display: none">
                    <div class="col-12 col-md-12 text-center">
                        <a href="javascript:;" class="btn btn-dark ">@lang('Load more')</a>
                    </div>
                </div>

                <div id="review-tab-32" class="row justify-content-center loading" style="display: none">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="col-12 col-md-12 mb-2">
                            <div class="timeline-item">
                                <div class="animated-background">
                                    <div class="background-masker header-top"></div>
                                    <div class="background-masker header-left"></div>
                                    <div class="background-masker header-right"></div>
                                    <div class="background-masker header-bottom"></div>
                                    <div class="background-masker subheader-left"></div>
                                    <div class="background-masker subheader-right"></div>
                                    <div class="background-masker subheader-bottom"></div>
                                    <div class="background-masker content-top"></div>
                                    <div class="background-masker content-first-end"></div>
                                    <div class="background-masker content-second-line"></div>
                                    <div class="background-masker content-second-end"></div>
                                    <div class="background-masker content-third-line"></div>
                                    <div class="background-masker content-third-end"></div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modals For categories and sub categories --}}
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Add Parent Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="kk_modal_new_category_form" class="form" enctype="multipart/form-data">
                    <div class="messages"></div>
                    @csrf
                    <input type="hidden" name="category_id">
                    <!--end::Heading-->
                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8 fv-row">
                        <!--begin::Label-->
                        <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                            <span class="required">@lang('Parent Category Name')</span>
                        </label>
                        <!--end::Label-->
                        <input type="text" class="form-control form-control-solid" placeholder="@lang('Parent Category Name')"
                            name="super_category" />
                        <div class="help-block with-errors name-error"></div>
                    </div>
                    <!--end::Input group-->

                    <div class="row g-9 mb-8">
                        <!--begin::Col-->
                        <div class="col-md-12 fv-row">
                            <label class="required fs-6 fw-bold mb-2">@lang('Status')</label>
                            <select class="form-select form-select-solid" data-control="select2"
                                data-hide-search="true" data-placeholder="@lang('Select status')" name="status">
                                <option value="1" selected>@lang('Active')</option>
                                <option value="0">@lang('Deactive')</option>
                            </select>
                            <div class="help-block with-errors status-error"></div>
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Input group-->

                    <!--begin::Actions-->
                    <div class="text-center">
                        <button type="reset" id="kk_modal_new_service_cancel" class="btn btn-light me-3"
                            data-bs-dismiss="modal">@lang('Abbrechen')</button>
                        <button type="submit" id="kk_modal_new_service_submit" class="btn btn-dark">
                            <span class="indicator-label">@lang('Absenden')</span>
                            <span class="indicator-progress">@lang('Please wait...')
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                    <!--end::Actions-->
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="subCategoryModal" tabindex="-1" aria-labelledby="subCategoryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title">Neue Sub-Kategorie hinzufÃ¼gen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="subCategoryForm">
                    @csrf

                    <div class="mb-3">
                        <label for="superCategory" class="form-label">Super Kategorie wÃ¤hlen</label>
                        <select name="super_category" id="superCategory" class="form-select" required>
                            <option id="superCategoryOption" value="">Bitte wÃ¤hlen</option>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="subCategoryName" class="form-label">Sub-Kategorie Name</label>
                        <input type="text" name="name" class="form-control" id="subCategoryName" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Speichern</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Add Services Modal --}}
<div class="modal fade" id="kk_modal_new_product" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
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
                <form id="kk_modal_new_product_form" class="form" enctype="multipart/form-data">
                    <div class="messages"></div>
                    {{-- csrf token  --}}
                    @csrf
                    <input type="hidden" name="product_id">

                    <!--begin::Heading-->
                    <div class="mb-13 text-center">
                        <!--begin::Title-->
                        <h1 class="mb-3">@lang('Add New Service')</h1>
                        <!--end::Title-->
                        <!--begin::Description-->
                        <div class="text-muted fw-bold fs-5">@lang('Fill up the form and submit')
                        </div>
                        <!--end::Description-->
                    </div>
                    <!--end::Heading-->
                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8 fv-row">
                        <!--begin::Label-->
                        <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                            <span class="required">@lang('Service Name')</span>
                        </label>
                        <!--end::Label-->
                        <input id="edit_service_name" type="text" class="form-control form-control-solid"
                            placeholder="@lang('Enter Service Name')" name="name" />
                        <div class="help-block with-errors name-error"></div>
                    </div>
                    <!--end::Input group-->
                    <!--begin::Input group-->


                    <div class="row g-9 mb-8">
                        <!--begin::Col-->
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-bold mb-2">@lang('Category')</label>
                            <select id="parent_cat_id_add" class="form-select form-select-solid"
                                data-placeholder="@lang('Select a category')" name="parent_cat_id">
                                <option id="add_category_option" value="">@lang('Select a category')...</option>

                            </select>
                            <div class="help-block with-errors parent_cat_id-error"></div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-bold mb-2">@lang('Sub-Category')</label>
                            <select id="sub_cat_id_add" class="form-select form-select-solid"
                                data-placeholder="@lang('Select a category')" name="category_id">
                                <option id="add_subcategory_option" value="">@lang('Select a category')...</option>

                            </select>
                            <div class="help-block with-errors category_id-error"></div>
                        </div>
                        <!--end::Col-->
                    </div>

                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="row g-9 mb-8">
                        <!--begin::Col-->
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-bold mb-2">@lang('Select Duration')</label>
                            <select class="form-select form-select-solid" data-control="select2"
                                data-hide-search="true" data-placeholder="@lang('Select hour')" name="duration_hours">
                                <option value="">@lang('Select hour')...</option>
                                @php
                                    $i = 0;
                                @endphp
                                @for ($i; $i <= 12; $i++)
                                    <option value="{{ $i }}">{{ $i }} @lang('Hour')
                                    </option>
                                @endfor
                            </select>
                            <div class="help-block with-errors duration_hours-error"></div>
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-md-6 fv-row">
                            <label class=" fs-6 fw-bold mb-2">&nbsp;</label>
                            <!--begin::Input-->
                            <select class="form-select form-select-solid" data-control="select2"
                                data-hide-search="true" data-placeholder="@lang('Select minutes')"
                                name="duration_minutes">
                                <option value="">@lang('Select minutes')...</option>
                                @php
                                    $i = 0;
                                @endphp
                                @for ($i; $i < 60; $i = $i + 5)
                                    <option value="{{ $i }}">{{ $i }} @lang('Minutes')
                                    </option>
                                @endfor
                            </select>
                            <div class="help-block with-errors duration_minuts-error"></div>
                            <!--end::Input-->
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Input group-->

                    <!--begin::Col-->
                    <div class="col-md-12 fv-row mb-8">
                        <label class="required fs-6 fw-bold mb-2">@lang('Service Type')</label>
                        <!--begin::Input-->
                        <div class="position-relative d-flex align-items-center">
                            <!--begin::Icon-->
                            <select class="form-select form-select-solid service_type_id" data-control="select2"
                                data-hide-search="true" data-placeholder="@lang('Service Type')" id="service_type_id"
                                name="service_type">
                                <option value="price-set" selected>@lang('Preis festlegen')</option>
                                <option value="on-demand">@lang('Preis Auf Anfrage')</option>
                            </select>
                            <div class="help-block with-errors name-service_type"></div>
                        </div>
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->


                    <!--begin::Col-->
                    <div class="col-md-12 fv-row mb-8 old_price_div">
                        <label class="required fs-6 fw-bold mb-2">@lang('Price')</label>
                        <!--begin::Input-->
                        <div class="position-relative d-flex align-items-center">
                            <!--begin::Icon-->
                            <!--begin::Svg Icon | path: icons/duotune/general/gen014.svg-->
                            <span class="svg-icon svg-icon-2 position-absolute mx-4"
                                style="font-weight: 700;
                            color: #a1a5b7;">
                                {{ App\Models\Setting::getOption('currency') }}
                            </span>
                            <!--end::Svg Icon-->
                            <!--end::Icon-->
                            <input class="form-control form-control-solid ps-12" placeholder="@lang('Price')"
                                name="old_price" />
                            <div class="help-block with-errors name-old_price"></div>
                        </div>
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-12 fv-row mb-8 price_div">
                        <label class=" fs-6 fw-bold mb-2">@lang('Discount Price')</label>
                        <!--begin::Input-->
                        <div class="position-relative d-flex align-items-center">
                            <!--begin::Icon-->
                            <!--begin::Svg Icon | path: icons/duotune/general/gen014.svg-->
                            <span class="svg-icon svg-icon-2 position-absolute mx-4"
                                style="font-weight: 700;
                            color: #a1a5b7;">
                                {{ App\Models\Setting::getOption('currency') }}
                            </span>
                            <!--end::Svg Icon-->
                            <!--end::Icon-->
                            <input class="form-control form-control-solid ps-12" placeholder="@lang('Discount Price')"
                                name="price" />
                            <div class="help-block with-errors name-price"></div>
                        </div>
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->

                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8">
                        <label class="fs-6 fw-bold mb-2">@lang('Employees')</label>
                        <select class="form-select form-select-solid employees_select2" data-control="select2"
                            name="employees[]" data-placeholder="@lang('Select Multiple Employee')" data-allow-clear="true"
                            multiple="multiple">
                            <option value="0" selected="selected">{{ Auth::user()->name }}</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->user_info->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!--end::Input group-->
                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8">
                        <label class="fs-6 fw-bold mb-2">@lang('Service Details') (freiwillig)
                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title=""
                                data-bs-original-title="Kunden lieben detailierte Angaben"
                                aria-label="Kunden lieben detailierte Angaben"></i>
                        </label>
                        <textarea class="form-control form-control-solid" rows="3" name="details" placeholder="@lang('Type Service Details')"></textarea>
                        <div class="help-block with-errors details-error"></div>
                    </div>
                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="row g-9 mb-8">
                        <!--begin::Col-->
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-bold mb-2">@lang('Status')</label>
                            <select class="form-select form-select-solid" data-control="select2"
                                data-hide-search="true" data-placeholder="@lang('Select status')" name="status">
                                <option value="active" selected>@lang('Active')</option>
                                <option value="deactive">@lang('Deactive')</option>
                            </select>
                            <div class="help-block with-errors status-error"></div>
                        </div>
                        <!--end::Col-->
                        {{-- gender dropdown --}}
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-bold mb-2">@lang('Gender')</label>
                            <select class="form-select form-select-solid" data-control="select2"
                                data-hide-search="true" data-placeholder="@lang('Select gender')" name="gender_id">
                                <option value="1" selected>MÃ¤nnlich</option>
                                <option value="2" selected>Weiblich</option>
                                <option value="3" selected>Andere</option>
                                <option value="4" selected>Alle</option>

                            </select>
                            <div class="help-block with-errors status-error"></div>
                        </div>
                    </div>
                    <!--end::Input group-->


                    <!--begin::Actions-->
                    <div class="text-center">
                        <button type="reset" data-bs-dismiss="modal"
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
{{--
<input type="hidden" id="selectedCategory" value="">
<input type="hidden" id="selectedSubCategory" value="">

<script>
    // Categories badge click
    document.querySelectorAll('.new-category-badge, .AllServices, .progress-field').forEach(el => {
      el.addEventListener('click', function(e) {
        // Try to get category name from data attribute or innerText
        let category = this.getAttribute('data-name') || this.textContent.trim();

        // Update hidden input with category
        document.getElementById('selectedCategory').value = category;

        // Reset subcategory selection on category change
        document.getElementById('selectedSubCategory').value = '';

        console.log('Selected Category:', category);
      });
    });

    // Subcategory buttons click (both mobile and desktop selectors)
    document.querySelectorAll('.new-subcategory-item, .subcategory-item, .progress-field.nav-link').forEach(el => {
      el.addEventListener('click', function(e) {
        // Get subcategory name from data attribute or text
        let subCategory = this.getAttribute('data-sub-cat-name') || this.getAttribute('data-subcategory') || this.textContent.trim();

        // Also get parent category of this subcategory (optional, helps sync)
        let parentCat = this.getAttribute('data-parent-super-category') || '';

        // Store selected subcategory
        document.getElementById('selectedSubCategory').value = subCategory;

        // Optionally update selected category as well (if you want sync)
        if(parentCat){
          document.getElementById('selectedCategory').value = parentCat;
        }

        console.log('Selected SubCategory:', subCategory);
      });
    });

    // Function to open modal and set selects values
    function openModalAndSetSelected() {
      // Get stored values from hidden inputs
      const selectedCat = document.getElementById('selectedCategory').value;
      const selectedSubCat = document.getElementById('selectedSubCategory').value;

      // Modal selects - adjust selectors as per your modal HTML structure
      const modalCategorySelect = document.querySelector('select[name="parent_cat_id"]');
      const modalSubCategorySelect = document.querySelector('select[name="category_id"]');

      if(modalCategorySelect && selectedCat){
        modalCategorySelect.value = selectedCat;
      } else if(modalCategorySelect) {
        modalCategorySelect.value = "";
      }

      if(modalSubCategorySelect && selectedSubCat){
        modalSubCategorySelect.value = selectedSubCat;
      } else if(modalSubCategorySelect) {
        modalSubCategorySelect.value = "";
      }
    }

    // Attach openModalAndSetSelected to modal show event using Bootstrap 5 example
    const myModal = document.getElementById('myModal');
    if(myModal){
      myModal.addEventListener('show.bs.modal', () => {
        openModalAndSetSelected();
      });
    }

    // Same for subCategoryModal if needed
    const subCategoryModal = document.getElementById('subCategoryModal');
    if(subCategoryModal){
      subCategoryModal.addEventListener('show.bs.modal', () => {
        openModalAndSetSelected();
      });
    }
</script>

 --}}

<script>
    ['iconSubcatgeory6', 'iconSubcatgeory5', 'iconSubcatgeory4', 'iconSubcatgeory3', 'iconSubcatgeory2'].forEach(
        function(id) {
            const el = document.getElementById(id);
            if (el) el.style.display = 'none';
        });
    document.getElementById('iconSubcatgeory4').addEventListener('click', function() {
        document.getElementById('subCategoryName').value = '';
    });
    document.getElementById('iconSubcatgeory6').addEventListener('click', function() {
        document.getElementById('edit_service_name').value = '';
        document.getElementById('kk_modal_new_product_form').reset();

    });
</script>
