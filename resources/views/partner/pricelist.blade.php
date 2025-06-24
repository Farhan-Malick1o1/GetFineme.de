@extends('user.layout')
@section('title', __('Price list'))
@section('content')
    <style>
        input.form-control.form-control-solid.flatpickr-input.flatpickr-mobile,
        input.form-control.form-control-solid.flatpickr-input {
            background: white;
            border: 1px solid #e5e5e5;
        }
    </style>

    <div class="content d-flex flex-column flex-column-fluid p-2" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Price list')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1 d-none">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Price list')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->
                <div class="d-flex align-items-center py-1">
                    <!--begin::Button-->
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-primary">@lang('Back')</a>
                    <!--end::Button-->
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->

    </div>


    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::card-->
            <div class="card">
                <!--begin::Card header-->
                <div class="card-header">
                    <!--begin::Card title-->
                    <div class="card-title fs-3 fw-bolder">@lang('Upload your price list')</div>
                    <!--end::Card title-->
                </div>
                <!--end::Card header-->

                <!--begin::Form-->
                <form action="{{ route('partner.pricelist-save') }}" method="POST" enctype="multipart/form-data"
                    class="form fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate">
                    @csrf


                    <!--begin::Card body-->
                    <div class="card-body p-2 p-sm-5">
                        <!--begin::Row-->

                        <div class="form-group">
                        <!--begin::Dropzone-->
                            <input type="file" name="price_list" id="priceList" class="form-control">
                            <!--begin::Hint-->
                            <span class="form-text pt-2  fs-6 text-muted">@lang("Upload your pricelist here and send it to us. We will review it and get back to you.")</span>
                        </div>
                        <div class="form-group mt-5">
                             <button type="submit" class="btn btn-flex btn-primary" >
                                 @lang('Save')
                             </button>
                        </div>
                    </div>


                </form>
                <!--end:Form-->
            </div>
            <!--end::card-->
        </div>
    </div>
    <!--end::Post-->

@endsection

@push('script')
    <script>

    </script>
@endpush
