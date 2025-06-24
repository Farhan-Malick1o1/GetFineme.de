@extends('admin.layout.app')
@section('title', __('All Registered Partners Numbers'))
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('All SEO Partners')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{url('admin/dashboard')}}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        {{-- <li class="breadcrumb-item text-muted">
                            <a href="{{url('admin/users/partners')}}" class="text-muted text-hover-primary">@lang('Partner Management')</a>
                        </li> --}}
                        <!--end::Item-->
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('All Registered Partners')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->

        
        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-fluid">
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">

                            <div class="count row">
                                <div class="col-12">
                                    <h1>Count of Numbers which are not Null: <span class="text-danger">{{ $count2whereNotNull }}</span></h1>
                                    <h1>Count of Missing Numbers: <span class="text-danger">{{ $count }}</span></h1>
                                    <h1>Count of Mobile Numbers: <span class="text-danger">{{ $mobileCount }}</span></h1>
                                    <h1>Count of Landline Numbers: <span class="text-danger">{{ $landlineCount }}</span></h1>
                                    <h1>Count of Numbers Without +49 Prefix: <span class="text-danger">{{ $countWithoutPlus49 }}</span></h1>
                                    {{-- <h1>Count of Other Numbers (Invalid Format or Other Prefixes): <span class="text-danger">{{ $otherInvalidNumbersCount }}</span></h1> --}}
                                    <h1>Count of Invalid Numbers or with different Prefixes: <span class="text-danger">{{ $otherInvalidAndMissingNumbersCount }}</span></h1> <!-- New count for invalid or missing numbers -->
                                </div>
                            </div>
                           
                        </div>
                    </div>

                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                   
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>
@endsection


@push('script')

@endpush





