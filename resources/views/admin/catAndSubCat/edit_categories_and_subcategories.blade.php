@extends('admin.layout.app')
@section('title', __('Edit Category And Sub-Category'))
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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Edit Category')</h1>
                    <!--end::Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('admin/dashboard') }}"
                                class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">@lang('Category Management')</li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-dark">@lang('Edit Category')</li>
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <div class="d-flex align-items-center py-1">
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-primary">@lang('Back')</a>
                </div>
            </div>
        </div>

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Card-->
                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <h3>@lang('Edit Category and Subcategories')</h3>
                        </div>
                    </div>
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <!--begin::Form-->
                        <form action="{{ route('updateCategoriesAndSubCategories', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Category Name -->
                            <div class="form-group">
                                <label for="category_name">@lang('Category Name')</label>
                                <input type="text" name="category_name" id="category_name" class="form-control"
                                    value="{{ $category->category_name }}" required>
                            </div>

                            <!-- Subcategories -->
                            <div class="form-group mt-3">
                                <label for="subcategories">@lang('Subcategories')</label>
                                <div id="subcategory-container">
                                    @foreach ($category->subcategories as $subcategory)
                                        <input type="text" name="subcategories[]" class="form-control mb-2"
                                            value="{{ $subcategory['sub_category'] }}" placeholder="@lang('Enter subcategory')">
                                    @endforeach
                                </div>
                                <button type="button" id="add-subcategory"
                                    class="btn btn-sm btn-primary mt-2">@lang('Add Another Subcategory')</button>
                            </div>


                            <!-- Submit Button -->
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-success">@lang('Update Category')</button>
                            </div>
                        </form>
                        <!--end::Form-->
                    </div>

                    <!-- JavaScript to add more subcategory inputs -->
                    <script>
                        document.getElementById('add-subcategory').addEventListener('click', function() {
                            var container = document.getElementById('subcategory-container');
                            var input = document.createElement('input');
                            input.type = 'text';
                            input.name = 'subcategories[]';
                            input.className = 'form-control mb-2';
                            input.placeholder = '@lang('Enter subcategory')';
                            container.appendChild(input);
                        });
                    </script>
                    <!--end::Card body-->
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
@endpush
