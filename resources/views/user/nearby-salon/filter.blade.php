<!--begin::Form-->
<form action="#" class="p-0">

    <input type="hidden" name="latitude" />
    <input type="hidden" name="longitude" />

    <!--begin::Card-->
    <div class="card mb-7">
        <!--begin::Card body-->
        <div class="card-body p-2 p-sm-5">
            <!--begin::Compact form-->
            <div class="d-flex align-items-center">
                <div class="row">
                    <!--begin::Input group-->
                    <div class="position-relative w-md-400px me-md-2">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                        <span
                            class="svg-icon svg-icon-3 svg-icon-gray-500 position-absolute top-50 translate-middle ms-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                    rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                <path
                                    d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                    fill="currentColor" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <input type="text" class="form-control form-control-solid ps-10" name="search"
                            id="searchByLocation" value="" placeholder="@lang('Search by location')" />
                    </div>
                    <!--end::Input group-->
                    <!--begin::Input group-->
                    {{-- <div class="col-6 position-relative w-md-400px me-md-2">
                <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                <span class="svg-icon svg-icon-3 svg-icon-gray-500 position-absolute top-50 translate-middle ms-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                        <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                    </svg>
                </span>
                <!--end::Svg Icon-->
                <input type="text" class="form-control form-control-solid ps-10" name="search" id="searchBySalon" value="" placeholder="Looking for salon" />
            </div> --}}
                    <!--end::Input group-->
                </div>
                <!--begin:Action-->
                <div class="mx-2">
                    <a id="kt_horizontal_search_advanced_link" class="btn btn-primary" data-bs-toggle="collapse"
                        href="#kt_advanced_search_form">
                        <span class="svg-icon svg-icon-5 svg-icon-gray-500 me-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path
                                    d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                                    fill="currentColor"></path>
                            </svg>
                        </span>
                        @lang('Filter')</a>
                </div>
                <!--end:Action-->
            </div>
            <!--end::Compact form-->
            <!--begin::Advance form-->
            <div class="collapse" id="kt_advanced_search_form">
                <!--begin::Separator-->
                <div class="separator separator-dashed mt-9 mb-6"></div>
                <!--end::Separator-->
                <!--begin::Row-->
                <div class="row g-8 mb-8">

                    <!--begin::Row-->
                    <div class="row g-8">
                        <!--begin::Col-->
                        <div class="col-lg-6">
                            <label class="fs-6 form-label fw-bolder text-dark">@lang('When?'):</label>
                            <!--begin::Input-->
                            <select name="desired_date" class="form-select form-select-solid" data-control="select2"
                                data-placeholder="{{ __('When?') }}" data-hide-search="true">
                                <option value="today" selected>@lang('Today')</option>
                                <option value="tomorrow">@lang('Tomorrow')</option>
                            </select>
                            <!--end::Input-->
                        </div>
                        <!--end::Col-->

                        <!--begin::Col-->
                        <div class="col-lg-6">
                            <label class="fs-6 form-label fw-bolder text-dark">{{ __('Category') }}</label>
                            <!--begin::Select-->
                            <select name="category_id" class="form-select form-select-solid" data-control="select2"
                                data-placeholder="{{ __('Select Category') }}" data-hide-search="true">
                                <option value="">@lang('All')</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"> {{ __($category->name) }}</option>
                                @endforeach
                            </select>
                            <!--end::Select-->
                        </div>
                        <!--end::Col-->

                        <div class="col-lg-6">
                            <label
                                class="fs-6 form-label fw-bolder text-dark">@lang('Open')/@lang('closed')</label>
                            <!--begin::Switch-->
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="open_now" value="1"
                                    checked="checked" />
                                <span class="form-check-label fw-bold text-muted">@lang('Open Now')</span>
                            </label>
                            <!--end::Switch-->
                        </div>
                        {{-- <div class="col-lg-6">
                            <label class="fs-6 form-label fw-bolder text-dark">@lang('Mobile Worker')
                                <!--begin::Switch-->
                                <label class="form-check form-switch form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" name="is_self_service_provider"
                                        value="1" />
                                    <span class="form-check-label fw-bold text-muted">@lang('View Mobile Worker')</span>
                                </label>
                                <!--end::Switch-->
                        </div> --}}

                        <!--begin::Col-->
                        <div class="col-lg-6">
                            {{-- <label class="fs-6 form-label fw-bolder text-dark">@lang('Service for:')</label><br>
                            <div class="form-check mb-3 form-check-inline">
                                <input class="form-check-input " type="checkbox" id="inlineCheckbox1" value="men"
                                    name="service_type[]">
                                <label class="form-check-label" for="inlineCheckbox1">@lang('Men')</label>
                            </div>
                            <div class="form-check mb-3 form-check-inline">
                                <input class="form-check-input " type="checkbox" id="inlineCheckbox2" value="women"
                                    name="service_type[]">
                                <label class="form-check-label" for="inlineCheckbox2">@lang('Women')</label>
                            </div>
                            <div class="form-check mb-3 form-check-inline">
                                <input class="form-check-input " type="checkbox" id="inlineCheckbox3"
                                    value="toddlers" name="service_type[]">
                                <label class="form-check-label" for="inlineCheckbox3">@lang('Toddlers')</label>
                            </div> --}}
                            <h5 class="fs-6 font-w-7">@lang('Service for:')</h5>
                            <div class="form-check form-check-inline mr-6">
                                <input class="form-check-input customstyle" type="radio" id="inlineCheckbox1" value="1"
                                    name="gender_id">
                                <label class="form-check-label" for="inlineCheckbox1">@lang('Herren')</label>
                            </div>
                            <div class="form-check form-check-inline mr-6">
                                <input class="form-check-input customstyle" type="radio" id="inlineCheckbox2" value="2"
                                    name="gender_id">
                                <label class="form-check-label" for="inlineCheckbox2">@lang('Damen')</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input customstyle" type="radio" id="inlineCheckbox3" value="3"
                                    name="gender_id">
                                <label class="form-check-label" for="inlineCheckbox3">@lang('Tiere')</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input customstyle" type="radio" id="inlineCheckbox4" value="4"
                                    name="gender_id">
                                <label class="form-check-label" for="inlineCheckbox4">@lang('Alle')</label>
                            </div>
                        </div>
                        <!--end::Col-->

                        <!--begin::Col-->
                        <div class="col-lg-6">
                            <label class="fs-6 form-label fw-bolder text-dark">@lang('Distance')</label>
                            <!--begin::Dialer-->
                            <div class="position-relative" data-kt-dialer="true" data-kt-dialer-min="0"
                                data-kt-dialer-max="500" data-kt-dialer-step="5" data-kt-dialer-prefix=""
                                data-kt-dialer-decimals="0">
                                <!--begin::Decrease control-->
                                <button type="button"
                                    class="btn btn-icon btn-active-color-gray-700 position-absolute translate-middle-y top-50 start-0"
                                    data-kt-dialer-control="decrease">
                                    <!--begin::Svg Icon | path: icons/duotune/general/gen042.svg-->
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.3" x="2" y="2" width="20"
                                                height="20" rx="10" fill="currentColor" />
                                            <rect x="6.01041" y="10.9247" width="12" height="2"
                                                rx="1" fill="currentColor" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                </button>
                                <!--end::Decrease control-->
                                <!--begin::Input control-->
                                <input type="text" class="form-control form-control-solid border-0 ps-12"
                                    data-kt-dialer-control="input" placeholder="Distange" name="distanceRadius"
                                    readonly="readonly" value="50" />
                                <!--end::Input control-->
                                <!--begin::Increase control-->
                                <button type="button"
                                    class="btn btn-icon btn-active-color-gray-700 position-absolute translate-middle-y top-50 end-0"
                                    data-kt-dialer-control="increase">
                                    <!--begin::Svg Icon | path: icons/duotune/general/gen041.svg-->
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.3" x="2" y="2" width="20"
                                                height="20" rx="10" fill="currentColor" />
                                            <rect x="10.8891" y="17.8033" width="12" height="2"
                                                rx="1" transform="rotate(-90 10.8891 17.8033)"
                                                fill="currentColor" />
                                            <rect x="6.01041" y="10.9247" width="12" height="2"
                                                rx="1" fill="currentColor" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->
                                </button>
                                <!--end::Increase control-->
                            </div>
                            <!--end::Dialer-->
                        </div>
                        <!--end::Col-->

                    </div>
                    <!--end::Row-->
                    <!--end::Col-->



                </div>
                <!--end::Row-->
            </div>
            <!--end::Advance form-->
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Card-->
</form>
<!--end::Form-->
