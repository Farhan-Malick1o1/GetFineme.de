@extends('user.layout')
@section('title', __('Services'))
@section('content')
    <style>
        .hide {
            display: none;
        }

        .show {
            display: block;
        }
    </style>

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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('AI Service')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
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
                        <li class="breadcrumb-item text-muted">@lang('Email Management')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Service')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Service List')</li>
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



        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                @include('includes.alerts')
                {{-- example card start   --}}
                {{-- <div class="card mb-3">
                    <div class=" ntice rounded border-primary border border-dashed text-center p-2">
                        <h3 class="m-auto text-right p-3">@lang('Check this example video')</h3>
                        <iframe width="auto" height="120" src="https://www.youtube.com/embed/wwmfIvit-J0"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>

                    </div>
                </div> --}}
                {{-- example card end   --}}
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <!--begin::Search-->
                            <div class="d-flex align-items-center position-relative my-1">
                                <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                {{-- <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                            rx="1" transform="rotate(45 17.0365 15.1223)" fill="black"></rect>
                                        <path
                                            d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                            fill="black"></path>
                                    </svg>
                                </span> --}}
                                <!--end::Svg Icon-->
                                {{-- <input type="text" data-kk-product-table-filter="search"
                                    class="form-control form-control-solid w-250px ps-14" placeholder="@lang('Search Salon')"> --}}
                            </div>
                            <!--end::Search-->
                        </div>
                        <!--begin::Card title-->

                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5"
                            data-select2-id="select2-data-123-0tix">

                            <!--begin::Add product-->
                            <a href="{{ url('partner/services/create') }}"
                                class="btn btn-primary me-3 serviceBtn">@lang('Upload Price List')</a>
                            <!--end::Add product-->
                        </div>

                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <!-- Categories Section with Heading -->
                        <div class="category-section">
                            <h3 class="category-heading">Wähle eine Kategorie</h3>
                            <div class="category-select-wrapper">
                                <!-- Static Categories (Box-style) -->
                                <div class="category-select" id="category_1" onclick="toggleSubcategories(1)">
                                    <span>Category 1</span>
                                </div>
                                <div class="category-select" id="category_2" onclick="toggleSubcategories(2)">
                                    <span>Category 2</span>
                                </div>
                                <div class="category-select" id="category_3" onclick="toggleSubcategories(3)">
                                    <span>Category 3</span>
                                </div>
                                <div class="category-select" id="category_4" onclick="toggleSubcategories(4)">
                                    <span>Category 4</span>
                                </div>
                                <!-- More categories can be added here -->
                            </div>
                        </div>
                    
                        <!-- Subcategories Section (Initially hidden) -->
                        <div class="subcategory-wrapper">
                            <div class="subcategory-select" id="subcategories_1" style="display: none;">
                                <h4 class="subcategory-heading">Unterkategorien für Category 1</h4>
                                <div class="subcategory-select-wrapper">
                                    <div class="subcategory-item" onclick="filterServices('Category 1')">
                                        <span>Subcategory 1</span>
                                    </div>
                                    <div class="subcategory-item" onclick="filterServices('Category 1')">
                                        <span>Subcategory 2</span>
                                    </div>
                                </div>
                            </div>
                    
                            <div class="subcategory-select" id="subcategories_2" style="display: none;">
                                <h4 class="subcategory-heading">Unterkategorien für Category 2</h4>
                                <div class="subcategory-select-wrapper">
                                    <div class="subcategory-item" onclick="filterServices('Category 2')">
                                        <span>Subcategory 1</span>
                                    </div>
                                    <div class="subcategory-item" onclick="filterServices('Category 2')">
                                        <span>Subcategory 2</span>
                                    </div>
                                </div>
                            </div>
                    
                            <!-- More subcategories for other categories... -->
                        </div>
                    
                        <!-- Services Section -->
                        <div class="service-wrapper">
                            <h3 class="service-heading">Salon Services</h3>
                            <div class="service-box">
                                <div class="service-item" data-categories="Category 1, Category 2">
                                    <h5>Haircut</h5>
                                    <p>Price: $20</p>
                                </div>
                                <div class="service-item" data-categories="Category 1, Category 3">
                                    <h5>Manicure</h5>
                                    <p>Price: $15</p>
                                </div>
                                <div class="service-item" data-categories="Category 2, Category 4">
                                    <h5>Pedicure</h5>
                                    <p>Price: $18</p>
                                </div>
                                <div class="service-item" data-categories="Category 3, Category 4">
                                    <h5>Facial</h5>
                                    <p>Price: $50</p>
                                </div>
                            </div>
                        </div>
                    
                        <!-- JavaScript -->
                        <script>
                            let selectedCategories = [];
                    
                            // Toggle Subcategories display
                            function toggleSubcategories(categoryId) {
                                const subcategorySections = document.querySelectorAll('.subcategory-select');
                                subcategorySections.forEach(section => {
                                    section.style.display = 'none';
                                });
                    
                                const subcategorySection = document.getElementById('subcategories_' + categoryId);
                                if (subcategorySection) {
                                    subcategorySection.style.display = 'block';
                                }
                            }
                    
                            // Filter services based on selected categories and subcategories
                            function filterServices(category) {
                                // Add or remove category from selected list
                                if (selectedCategories.includes(category)) {
                                    selectedCategories = selectedCategories.filter(item => item !== category);
                                } else {
                                    selectedCategories.push(category);
                                }
                    
                                // Filter salon services based on selected categories
                                const serviceItems = document.querySelectorAll('.service-item');
                                serviceItems.forEach(service => {
                                    const serviceCategories = service.getAttribute('data-categories').split(', ');
                                    const isCategorySelected = selectedCategories.some(category => serviceCategories.includes(category));
                    
                                    if (isCategorySelected) {
                                        service.style.display = 'block';
                                    } else {
                                        service.style.display = 'none';
                                    }
                                });
                            }
                        </script>
                    
                        <!-- Styles -->
                        <style>
                            .category-section {
                                margin-bottom: 40px;
                            }
                    
                            .category-heading {
                                font-size: 1.5rem;
                                margin-bottom: 20px;
                            }
                    
                            .category-select-wrapper {
                                display: flex;
                                gap: 10px;
                                flex-wrap: nowrap;
                                overflow-x: auto;
                                padding: 10px 0;
                            }
                    
                            .category-select {
                                background-color: #f1f1f1;
                                padding: 10px 15px;
                                border-radius: 8px;
                                cursor: pointer;
                                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                                transition: background-color 0.3s ease;
                                white-space: nowrap;
                            }
                    
                            .category-select:hover {
                                background-color: #f5f5f5;
                            }
                    
                            .category-select span {
                                display: block;
                                font-size: 1rem;
                                font-weight: bold;
                            }
                    
                            .subcategory-wrapper {
                                margin-top: 20px;
                            }
                    
                            .subcategory-heading {
                                font-size: 1.2rem;
                                margin-top: 20px;
                                font-weight: bold;
                            }
                    
                            .subcategory-select-wrapper {
                                display: flex;
                                gap: 15px;
                                flex-wrap: nowrap;
                                overflow-x: auto;
                                padding: 10px 0;
                            }
                    
                            .subcategory-item {
                                background-color: #e7f3fe;
                                padding: 10px 15px;
                                border-radius: 8px;
                                cursor: pointer;
                                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                                transition: background-color 0.3s ease;
                                white-space: nowrap;
                            }
                    
                            .subcategory-item:hover {
                                background-color: #d0e8fc;
                            }
                    
                            .service-wrapper {
                                margin-top: 40px;
                                padding: 20px;
                                border: 2px solid #e4e6ef;
                                border-radius: 8px;
                                background-color: #f9f9f9;
                            }
                    
                            .service-heading {
                                font-size: 1.5rem;
                                margin-bottom: 20px;
                            }
                    
                            .service-box {
                                display: flex;
                                flex-wrap: wrap;
                                gap: 20px;
                            }
                    
                            .service-item {
                                padding: 15px;
                                background-color: #fff;
                                border-radius: 8px;
                                border: 1px solid #ccc;
                                width: 45%;
                                box-sizing: border-box;
                                display: none; /* Initially hide all services */
                            }
                    
                            .service-item h5 {
                                margin-bottom: 10px;
                            }
                    
                            @media (max-width: 768px) {
                                .category-select-wrapper {
                                    display: flex;
                                    flex-wrap: nowrap;
                                    overflow-x: auto;
                                    padding: 10px 0;
                                }
                    
                                .category-select {
                                    flex: 0 0 auto;
                                    margin-right: 10px;
                                }
                    
                                .subcategory-wrapper {
                                    display: flex;
                                    flex-direction: column;
                                }
                    
                                .subcategory-heading {
                                    font-size: 1rem;
                                    margin-top: 10px;
                                }
                            }
                        </style>
                    </div>
                    
                    {{-- <div class="card-body pt-0">
                        <!--begin::Table-->
                        <div class="col-12">
                            <div class="d-flex flexWrapForCatAndSubcat">

                                <!-- Static Categories -->
                                <div class="category-select"
                                    style="--border-color: #f44336; padding: 5px; margin: 5px; border-radius: 5px;">
                                    <input type="checkbox" name="category_names[]" value="Category 1" id="category_id_1"
                                        class="modalCat" onchange="toggleSubcategories(1)">
                                    <label for="category_id_1">Category 1</label>
                                </div>
                                <div class="category-select"
                                    style="--border-color: #2196F3; padding: 5px; margin: 5px; border-radius: 5px;">
                                    <input type="checkbox" name="category_names[]" value="Category 2" id="category_id_2"
                                        class="modalCat" onchange="toggleSubcategories(2)">
                                    <label for="category_id_2">Category 2</label>
                                </div>
                                <div class="category-select"
                                    style="--border-color: #4CAF50; padding: 5px; margin: 5px; border-radius: 5px;">
                                    <input type="checkbox" name="category_names[]" value="Category 3" id="category_id_3"
                                        class="modalCat" onchange="toggleSubcategories(3)">
                                    <label for="category_id_3">Category 3</label>
                                </div>
                                <div class="category-select"
                                    style="--border-color: #FF9800; padding: 5px; margin: 5px; border-radius: 5px;">
                                    <input type="checkbox" name="category_names[]" value="Category 4" id="category_id_4"
                                        class="modalCat" onchange="toggleSubcategories(4)">
                                    <label for="category_id_4">Category 4</label>
                                </div>
                            </div>
                        </div>

                        <!-- Static Subcategory sections (Initially hidden) -->
                        <div class="subcategory-wrapper">
                            <div class="subcategory-select" id="subcategories_1" style="display: none;">
                                <h4 class="subcategory-heading">Category 1 Unterkategorien</h4>
                                <div class="d-flex flexWrapForCatAndSubcat">
                                    <div class="category-select subCat" style="--border-color: #f44336;">
                                        <input type="checkbox" name="subcategory_names[Category 1][]" value="Subcategory 1"
                                            id="subcategory_1_1">
                                        <label for="subcategory_1_1">Subcategory 1</label>
                                    </div>
                                    <div class="category-select subCat" style="--border-color: #f44336;">
                                        <input type="checkbox" name="subcategory_names[Category 1][]" value="Subcategory 2"
                                            id="subcategory_1_2">
                                        <label for="subcategory_1_2">Subcategory 2</label>
                                    </div>
                                </div>
                            </div>

                            <div class="subcategory-select" id="subcategories_2" style="display: none;">
                                <h4 class="subcategory-heading">Category 2 Unterkategorien</h4>
                                <div class="d-flex flexWrapForCatAndSubcat">
                                    <div class="category-select subCat" style="--border-color: #2196F3;">
                                        <input type="checkbox" name="subcategory_names[Category 2][]"
                                            value="Subcategory 1" id="subcategory_2_1">
                                        <label for="subcategory_2_1">Subcategory 1</label>
                                    </div>
                                    <div class="category-select subCat" style="--border-color: #2196F3;">
                                        <input type="checkbox" name="subcategory_names[Category 2][]"
                                            value="Subcategory 2" id="subcategory_2_2">
                                        <label for="subcategory_2_2">Subcategory 2</label>
                                    </div>
                                </div>
                            </div>

                            <div class="subcategory-select" id="subcategories_3" style="display: none;">
                                <h4 class="subcategory-heading">Category 3 Unterkategorien</h4>
                                <div class="d-flex flexWrapForCatAndSubcat">
                                    <div class="category-select subCat" style="--border-color: #4CAF50;">
                                        <input type="checkbox" name="subcategory_names[Category 3][]"
                                            value="Subcategory 1" id="subcategory_3_1">
                                        <label for="subcategory_3_1">Subcategory 1</label>
                                    </div>
                                    <div class="category-select subCat" style="--border-color: #4CAF50;">
                                        <input type="checkbox" name="subcategory_names[Category 3][]"
                                            value="Subcategory 2" id="subcategory_3_2">
                                        <label for="subcategory_3_2">Subcategory 2</label>
                                    </div>
                                </div>
                            </div>

                            <div class="subcategory-select" id="subcategories_4" style="display: none;">
                                <h4 class="subcategory-heading">Category 4 Unterkategorien</h4>
                                <div class="d-flex flexWrapForCatAndSubcat">
                                    <div class="category-select subCat" style="--border-color: #FF9800;">
                                        <input type="checkbox" name="subcategory_names[Category 4][]"
                                            value="Subcategory 1" id="subcategory_4_1">
                                        <label for="subcategory_4_1">Subcategory 1</label>
                                    </div>
                                    <div class="category-select subCat" style="--border-color: #FF9800;">
                                        <input type="checkbox" name="subcategory_names[Category 4][]"
                                            value="Subcategory 2" id="subcategory_4_2">
                                        <label for="subcategory_4_2">Subcategory 2</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Static Services Section -->
                        <div class="service-wrapper">
                            <h3 class="service-heading">Salon Services</h3>
                            <div class="service-box">
                                <div class="service-item">
                                    <h5>Haircut</h5>
                                    <p>Price: $20</p>
                                </div>
                                <div class="service-item">
                                    <h5>Manicure</h5>
                                    <p>Price: $15</p>
                                </div>
                                <div class="service-item">
                                    <h5>Pedicure</h5>
                                    <p>Price: $18</p>
                                </div>
                                <div class="service-item">
                                    <h5>Facial</h5>
                                    <p>Price: $50</p>
                                </div>
                            </div>
                        </div>

                        <!-- JavaScript to Toggle Subcategories -->
                        <script>
                            function toggleSubcategories(categoryId) {
                                // Hide all subcategory sections
                                const subcategorySections = document.querySelectorAll('.subcategory-select');
                                subcategorySections.forEach(section => {
                                    section.style.display = 'none';
                                });

                                // Show the selected category's subcategory section
                                const subcategorySection = document.getElementById('subcategories_' + categoryId);
                                if (subcategorySection) {
                                    subcategorySection.style.display = 'block';
                                }
                            }
                        </script>

                        <!-- Styles for Subcategory Wrapper -->
                        <style>
                            /* Services Section */
                            .service-wrapper {
                                margin-top: 40px;
                                padding: 20px;
                                border: 2px solid #e4e6ef;
                                border-radius: 8px;
                                background-color: #f9f9f9;
                            }

                            .service-heading {
                                font-size: 1.5rem;
                                margin-bottom: 20px;
                            }

                            .service-box {
                                display: flex;
                                flex-wrap: wrap;
                                gap: 20px;
                            }

                            .service-item {
                                padding: 15px;
                                background-color: #fff;
                                border-radius: 8px;
                                border: 1px solid #ccc;
                                width: 45%;
                                box-sizing: border-box;
                            }

                            .service-item h5 {
                                margin-bottom: 10px;
                            }

                            /* Enable vertical scrolling and hide the scrollbar */
                            .flexWrapForCatAndSubcat {
                                overflow-y: auto;
                            }

                            .flexWrapForCatAndSubcat::-webkit-scrollbar {
                                display: none;
                                /* Hide scrollbar on WebKit browsers (Chrome, Safari) */
                            }

                            .flexWrapForCatAndSubcat {
                                -ms-overflow-style: none;
                                /* For Internet Explorer */
                                scrollbar-width: none;
                                /* For Firefox */
                            }

                            /* General Styles */
                            .card {
                                padding: 15px;
                            }

                            .subcategory-wrapper {
                                margin-top: 20px;
                                overflow-y: auto;
                                /* Vertical scroll */
                                overflow-x: hidden;
                                /* Prevent horizontal scroll */
                            }

                            .subcategory-heading {
                                margin-top: 20px;
                            }

                            .subCat {
                                margin-left: 20px;
                            }

                            .modalCat {
                                margin-left: 0px;
                            }

                            .category-select input[type="checkbox"] {
                                /* Hide the default checkbox */
                                display: none;
                            }

                            /* Style the label as a custom checkbox */
                            .category-select label {
                                border: 2px solid #e4e6ef;
                                width: max-content;
                            }

                            /* When the checkbox is checked, add the color */
                            .category-select input[type="checkbox"]:checked+label {
                                border-color: var(--border-color, #000);
                            }

                            /* Mobile View */
                            @media (max-width: 768px) {

                                .ReqCat-SubCat {
                                    width: 100%;
                                    margin-bottom: 30px;
                                }

                                /* Adjust padding for mobile */
                                .card {
                                    padding: 30px;
                                }

                                /* Horizontal scroll for the category selection */
                                .category-select-wrapper {
                                    display: flex;
                                    flex-wrap: nowrap;
                                    /* Prevent wrapping */
                                    overflow-x: auto;
                                    /* Enable horizontal scrolling */
                                    padding: 10px 0;
                                    -webkit-overflow-scrolling: touch;
                                    /* Smooth scrolling on iOS */
                                }

                                .category-select {
                                    flex: 0 0 auto;
                                    /* Prevent shrinking */
                                    margin-right: 10px;
                                    /* Space between items */
                                }

                                .subcategory-wrapper {
                                    margin-top: 20px;
                                    display: flex;
                                    flex-direction: column;
                                    /* Ensure subcategories stack vertically */
                                }

                                .subcategory-select {
                                    margin-bottom: 15px;
                                    /* Space between subcategory blocks */
                                }

                                .subcategory-heading {
                                    font-size: 1rem;
                                    /* Adjust heading font size */
                                    margin-bottom: 10px;
                                }

                                .subcategory-select .category-select {
                                    margin-left: 15px;
                                    /* Space between checkboxes */
                                }

                            }
                        </style>



                        <!--end::Table-->
                    </div> --}}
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
