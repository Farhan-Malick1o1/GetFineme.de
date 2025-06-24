@extends('user.layout')
@section('title', __('All Category'))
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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('All Category')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('   partner/dashboard') }}"
                                class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Category Management')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Category')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Category List')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->
                <div class="d-flex align-items-center py-1">
                    <!--begin::Button-->


                    <button type="button" class="btn btn-primary"
                        onclick="document.getElementById('categoryForm').submit();">Speichern</button>





                    {{-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-primary">@lang('Back')</a> --}}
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
                {{-- example card start   --}}
                <!-- <div class="card mb-3">
                                                                                                                <div class=" ntice rounded border-primary border border-dashed text-center p-2">
                                                                                                                    <h3 class="m-auto text-right p-3">@lang('Check this example video')</h3>
                                                                                                                    <iframe width="auto" height="120" src="https://www.youtube.com/embed/3Slm4BP4AUs"
                                                                                                                        title="YouTube video player" frameborder="0"
                                                                                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                                                                                        allowfullscreen></iframe>

                                                                                                                </div>
                                                                                                            </div> -->
                {{-- example card end   --}}
                <style>
                    .modal {
                        display: none;
                        /* Hidden by default */
                        position: fixed;
                        /* Stay in place */
                        z-index: 1000;
                        /* Sit on top */
                        left: 0;
                        top: 0;
                        width: 100%;
                        /* Full width */
                        height: 100%;
                        /* Full height */
                        overflow: auto;
                        /* Enable scroll if needed */
                        background-color: rgb(0, 0, 0);
                        /* Fallback color */
                        background-color: rgba(0, 0, 0, 0.4);
                        /* Black w/ opacity */
                    }

                    .modal-content {
                        background-color: #fefefe;
                        margin: 15% auto;
                        /* 15% from the top and centered */
                        padding: 20px;
                        border: 1px solid #888;
                        width: 100%;
                        /* Could be more or less, depending on screen size */
                    }
                </style>
                <!--begin::Card-->
                <div class="card">
                    <div class="text-muted">
                        <!-- Include this CSS for the loader animation -->
                        <style>
                            .loader {
                                display: none;
                                /* Hidden by default */
                                border: 4px solid #f3f3f3;
                                border-top: 4px solid #cba01f;
                                border-radius: 50%;
                                width: 70px;
                                height: 70px;
                                animation: spin 1s linear infinite;
                                position: absolute;
                                top: 50%;
                                left: 50%;
                                transform: translate(-50%, -50%);
                            }

                            @keyframes spin {
                                0% {
                                    transform: rotate(0deg);
                                }

                                100% {
                                    transform: rotate(360deg);
                                }
                            }

                            .upload-container {
                                position: relative;
                            }
                        </style>

                        <div class="row">
                            <div class="col-md-6">
                                <!-- HTML form with the upload button and loader -->
                                <div class="upload-container">
                                    <form action="{{ route('upload-price-list') }}" method="POST"
                                        enctype="multipart/form-data" id="uploadForm" style="margin-bottom: 40px">
                                        @csrf
                                        <label for="price_list" class="upload-button" title="Need Help? Use our AI Helper">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="31"
                                                fill="none" viewBox="0 0 30 31" class="size-5 tablet:size-[30px]">
                                                <g fill="currentColor" fill-rule="evenodd" clip-path="url(#a)"
                                                    clip-rule="evenodd">
                                                    <path
                                                        d="M10.714 4.524c.479 0 .9.318 1.03.778l1.162 4.066a5.36 5.36 0 0 0 3.68 3.679l4.065 1.162a1.071 1.071 0 0 1 0 2.06l-4.065 1.162a5.36 5.36 0 0 0-3.68 3.679l-1.162 4.066a1.071 1.071 0 0 1-2.06 0L8.522 21.11a5.36 5.36 0 0 0-3.679-3.68L.777 16.27a1.071 1.071 0 0 1 0-2.06l4.066-1.162a5.36 5.36 0 0 0 3.68-3.68l1.161-4.065c.131-.46.552-.778 1.03-.778M23.571.238c.492 0 .92.335 1.04.812l.37 1.48a3.75 3.75 0 0 0 2.728 2.728l1.48.37a1.072 1.072 0 0 1 0 2.078l-1.48.37a3.75 3.75 0 0 0-2.729 2.729l-.37 1.479a1.072 1.072 0 0 1-2.078 0l-.37-1.48a3.75 3.75 0 0 0-2.729-2.728l-1.479-.37a1.071 1.071 0 0 1 0-2.079l1.48-.37a3.75 3.75 0 0 0 2.728-2.728l.37-1.48c.119-.476.547-.81 1.04-.81M21.429 19.524c.46 0 .87.296 1.016.733l.563 1.69c.213.64.716 1.142 1.355 1.355l1.69.563a1.071 1.071 0 0 1 0 2.033l-1.69.563a2.14 2.14 0 0 0-1.355 1.355l-.563 1.69a1.072 1.072 0 0 1-2.033 0l-.563-1.69a2.14 2.14 0 0 0-1.355-1.355l-1.69-.563a1.072 1.072 0 0 1 0-2.033l1.69-.563a2.14 2.14 0 0 0 1.355-1.355l.563-1.69a1.07 1.07 0 0 1 1.017-.733">
                                                    </path>
                                                </g>
                                                <defs>
                                                    <clipPath id="a">
                                                        <path fill="currentColor" d="M0 .238h30v30H0z"></path>
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <span>Brauchst du Hilfe?</span> <span>Nutze unseren KI-Helfer</span>
                                        </label>
                                        <input type="file" id="price_list" class="form-control" name="price_list"
                                            accept=".webp,.jpg,.jpeg,.png,.pdf" required style="display: none;"
                                            onchange="showLoader(); document.getElementById('uploadForm').submit();">
                                    </form>
                                    <div class="loader" id="loader"></div> <!-- Loader element -->
                                </div>

                            </div>
                            <div class="col-md-6 " style="text-align: end;">
                                <!-- Trigger Button -->
                                <a href="javascript:void(0);" style="" class="btn btn-primary ReqCat-SubCat"
                                    onclick="openModal()">Kategorie anfragen</a>
                            </div>
                        </div>

                        <!-- Modal Structure -->
                        <div id="requestCategoryModal" class="modal">
                            <div class="modal-content">
                                <span class="close" onclick="closeModal()">&times;</span>
                                <h4>Request Kategorie</h4>
                                <form id="requestCategoryForm">
                                    @csrf
                                    <div>
                                        <label>Kategorie:</label>
                                        <input type="text" name="category" class="form-control mb-2" required>
                                    </div>
                                    <div id="subcategoriesContainer">
                                        <label>Unterkategorien:</label>
                                        <div class="">
                                            <input type="text" name="subcategories[]" class="form-control mb-2" required>
                                            <div style="align-content: flex-end">
                                                <button type="button" class="btn btn-primary mb-5 "
                                                    onclick="addSubcategory()"> Unterkategorie hinzufugen</button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-success" onclick="submitForm()"> Anfrage
                                        senden</button>
                                </form>
                            </div>
                        </div>

                        <style>
                            /* Modal styles */
                            .modal {
                                display: none;
                                /* Hidden by default */
                                position: fixed;
                                top: 0;
                                left: 0;
                                width: 100%;
                                height: 100%;
                                background-color: rgba(0, 0, 0, 0.5);
                                justify-content: center;
                                align-items: center;
                            }

                            .modal-content {
                                background-color: #fff;
                                padding: 20px;
                                border-radius: 8px;
                                width: 90%;
                                max-width: 500px;
                                max-height: 80vh;
                                /* Sets a fixed maximum height */
                                overflow-y: auto;
                                /* Enables vertical scrolling if content overflows */
                                position: relative;
                            }


                            .close {
                                position: absolute;
                                top: 10px;
                                right: 15px;
                                font-size: 24px;
                                cursor: pointer;
                            }

                            .subcategory-item {
                                display: flex;
                                align-items: center;
                                margin-bottom: 10px;
                            }

                            .subcategory-item .form-control {
                                flex: 1;
                                /* Makes input take available space */
                            }

                            .subcategory-item .btn-danger {
                                margin-left: 10px;
                            }
                        </style>

                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                        <script>
                            function openModal() {
                                document.getElementById('requestCategoryModal').style.display = 'flex';
                            }

                            function closeModal() {
                                document.getElementById('requestCategoryModal').style.display = 'none';
                            }

                            function addSubcategory() {
                                const container = document.getElementById('subcategoriesContainer');
                                const newInput = document.createElement('div');
                                newInput.classList.add('subcategory-item'); // Added class for styling

                                newInput.innerHTML = `
                                    <input type="text" name="subcategories[]" class="form-control mb-2" required>
                                    <button type="button" class="btn btn-danger ml-2" onclick="removeSubcategory(this)">Entfernen</button>
                                `;
                                container.appendChild(newInput);
                            }

                            function removeSubcategory(button) {
                                button.parentElement.remove();
                            }

                            function submitForm() {
                                const form = document.getElementById('requestCategoryForm');
                                const formData = new FormData(form);

                                fetch('{{ route('requested-category.store') }}', {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                                        },
                                        body: formData,
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            // Show SweetAlert success message
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Category request submitted successfully!',
                                                showConfirmButton: false,
                                                timer: 2000, // Auto-close after 2 seconds
                                            }).then(() => {
                                                // Reload the page after SweetAlert closes
                                                window.location.reload(); // Reload the page
                                            });
                                        }
                                    })
                                    .catch(error => console.error('Error:', error));
                            }
                        </script>


                        <!-- JavaScript to show the loader on file selection -->
                        <script>
                            function showLoader() {
                                document.getElementById("loader").style.display = "block";
                            }
                        </script>




                        <style>
                            .upload-button {
                                display: inline-block;
                                padding: 10px 20px;
                                font-size: 16px;
                                font-weight: bold;
                                color: #ffffff;
                                text-align: center;
                                cursor: pointer;
                                background: linear-gradient(90deg, #cba01f, #b79531);
                                border-radius: 30px;
                                transition: background 0.3s ease;
                                text-decoration: none;
                            }

                            .upload-button:hover {
                                background: linear-gradient(90deg, #cba01f, #e68a35);
                            }

                            .upload-button span {
                                color: #ffffff;
                                /* Ensures the "Use our AI Helper" text is also white */
                            }

                            .ai-icon {
                                font-size: 18px;
                                /* Size of the AI icon */
                                color: #ffffff;
                            }
                        </style>


                    </div>
                    <div class="pb-10">
                        <h2 class="fw-bolder d-flex align-items-center text-dark">@lang('Choose your service area')</h2>
                        <div class="text-muted fw-bold fs-6">@lang('If you need more info, please check out')
                            <a href="{{ url('faq-contact') }}" class="link-primary fw-bolder">@lang('contact us')</a>
                        </div>


                    </div>

                    <form id="categoryForm" action="{{ route('save.categories') }}" method="POST">
                        @csrf

                        @php
                            $colors = $colors ?? [
                                '#FF6347',
                                '#335d80',
                                '#22b722',
                                '#de31ff',
                                '#0ecfe8',
                                '#ffc300',
                                '#01b7ad',
                            ];
                        @endphp

                        <div class="col-12">
                            <div class="d-flex flexWrapForCatAndSubcat">
                                <!-- Categories Loop -->
                                @foreach ($Cat as $index => $category)
                                    @php
                                        $color = $colors[$index % count($colors)] ?? '#000'; // Default to black if no color is available
                                    @endphp

                                    <div class="category-select"
                                        style="--border-color: {{ $color }}; padding: 5px; margin: 5px; border-radius: 5px;">
                                        <input type="checkbox" name="category_names[]"
                                            value="{{ $category->category_name }}" id="category_id_{{ $category->id }}"
                                            class="modalCat" onchange="toggleSubcategories({{ $category->id }}, false)"
                                            @if (in_array($category->category_name, $selectedCategories)) checked @endif>
                                        <label for="category_id_{{ $category->id }}">
                                            {{ $category->category_name }}
                                        </label>
                                    </div>
                                @endforeach

                                <!-- Requested Categories Loop -->
                                @foreach ($requestedCategories as $index => $requestedCategory)
                                    @php
                                        $color = $colors[$index % count($colors)] ?? '#000'; // Default to black if no color is available
                                    @endphp
                                    <div class="category-select"
                                        style="--border-color: {{ $color }}; padding: 5px; margin: 5px; border-radius: 5px;">
                                        <input type="checkbox" name="category_names[]"
                                            value="{{ $requestedCategory->category }}"
                                            id="requested_category_id_{{ $requestedCategory->id }}" class="modalCat"
                                            onchange="toggleSubcategories({{ $requestedCategory->id }}, true)"
                                            @if (in_array($requestedCategory->category, $selectedCategories)) checked @endif>
                                        <label for="requested_category_id_{{ $requestedCategory->id }}">
                                            {{ $requestedCategory->category }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Subcategory sections (shown if main category is selected) -->
                        <div class="subcategory-wrapper">
                            @foreach ($Cat as $index => $category)
                                @php
                                    $color = $colors[$index % count($colors)] ?? '#000'; // Re-use the same color for subcategories
                                @endphp

                                <div class="subcategory-select" id="subcategories_{{ $category->id }}"
                                    style="{{ in_array($category->category_name, $selectedCategories) ? '' : 'display: none;' }}">
                                    <h4 class="subcategory-heading">{{ $category->category_name }} Unterkategorien</h4>
                                    <div class="d-flex flexWrapForCatAndSubcat">
                                        @if (isset($SubCat[$category->id]))
                                            @foreach ($SubCat[$category->id] as $subCategory)
                                                <div class="category-select subCat"
                                                    style="--border-color: {{ $color }};">
                                                    <input type="checkbox"
                                                        name="subcategory_names[{{ $category->category_name }}][]"
                                                        value="{{ $subCategory->sub_category }}"
                                                        id="subcategory_{{ $category->id }}_{{ $subCategory->id }}"
                                                        @if (in_array($subCategory->sub_category, $selectedSubcategories)) checked @endif>
                                                    <label for="subcategory_{{ $category->id }}_{{ $subCategory->id }}">
                                                        {{ $subCategory->sub_category }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @foreach ($requestedCategories as $index => $requestedCategory)
                                @php
                                    $color = $colors[$index % count($colors)] ?? '#000';
                                @endphp

                                <div class="subcategory-select" id="requested_subcategories_{{ $requestedCategory->id }}"
                                    style="{{ in_array($requestedCategory->category, $selectedCategories) ? '' : 'display: none;' }}">
                                    <h4 class="subcategory-heading">{{ $requestedCategory->category }} Unterkategorien
                                    </h4>
                                    <div class="d-flex flex-wrap">
                                        <!-- Check if subcategories exist for the requested category -->
                                        @if (isset($RequestedSubCat[$requestedCategory->id]))
                                            @foreach ($RequestedSubCat[$requestedCategory->id] as $subCategory)
                                                <div class="category-select subCat"
                                                    style="--border-color: {{ $color }};">
                                                    <input type="checkbox"
                                                        name="subcategory_names[{{ $requestedCategory->category }}][]"
                                                        value="{{ $subCategory->subcategory }}"
                                                        id="requested_subcategory_{{ $requestedCategory->id }}_{{ $subCategory->id }}"
                                                        @if (in_array($subCategory->subcategory, $selectedSubcategories)) checked @endif>
                                                    <label
                                                        for="requested_subcategory_{{ $requestedCategory->id }}_{{ $subCategory->id }}">
                                                        {{ $subCategory->subcategory }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        @else
                                            <p>No subcategories available.</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <style>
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
                                padding: 60px;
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

                                /* Make sure labels have a defined width and appearance */
                                .category-select label {
                                    display: inline-block;
                                    /* Prevent label from taking full width */
                                    padding: 5px 10px;
                                    white-space: nowrap;
                                    /* Prevent wrapping of text inside the label */
                                }

                                /* Subcategory wrapper adjustments for mobile */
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

                                /* Handle Requested subcategories */
                                .Requested-subcategory-select {
                                    display: block;
                                    margin-bottom: 10px;
                                }

                                .Reqcategory-select-wrapper {
                                    overflow-x: auto;
                                    white-space: nowrap;
                                    padding: 10px 0;
                                }

                                /* Ensure proper display of the subcategories */
                                .subcategory-select,
                                .Requested-subcategory-select {
                                    display: block;
                                }
                            }
                        </style>
                        {{-- <script>
                            // Toggle subcategories based on the checkbox status
                            function toggleSubcategories(categoryId, isRequested) {
                                const categoryCheckbox = document.getElementById(isRequested ? `requested_category_id_${categoryId}` :
                                    `category_id_${categoryId}`);
                                const subcategoryDiv = document.getElementById(isRequested ? `requested_subcategories_${categoryId}` :
                                    `subcategories_${categoryId}`);

                                // Toggle the visibility of the subcategory section
                                if (categoryCheckbox.checked) {
                                    subcategoryDiv.style.display = "block";
                                } else {
                                    subcategoryDiv.style.display = "none";
                                    const subcategoryCheckboxes = subcategoryDiv.querySelectorAll('input[type="checkbox"]');
                                    subcategoryCheckboxes.forEach((checkbox) => {
                                        checkbox.checked = false;
                                    });
                                }
                            }

                            // Show subcategories for checked categories on page load
                            document.addEventListener("DOMContentLoaded", function() {
                                @foreach ($Cat as $category)
                                    @if (in_array($category->category_name, old('category_names', [])))
                                        toggleSubcategories({{ $category->id }}, false);
                                    @endif
                                @endforeach

                                @foreach ($requestedCategories as $requestedCategory)
                                    @if (in_array($requestedCategory->category, old('category_names', [])))
                                        toggleSubcategories({{ $requestedCategory->id }}, true);
                                    @endif
                                @endforeach
                            });
                        </script> --}}
                        <script>
                            // Toggle subcategories and scroll to them if shown
                            function toggleSubcategories(categoryId, isRequested) {
                                const categoryCheckbox = document.getElementById(isRequested ? `requested_category_id_${categoryId}` :
                                    `category_id_${categoryId}`);
                                const subcategoryDiv = document.getElementById(isRequested ? `requested_subcategories_${categoryId}` :
                                    `subcategories_${categoryId}`);

                                // Toggle the visibility of the subcategory section
                                if (categoryCheckbox.checked) {
                                    subcategoryDiv.style.display = "block";

                                    // Scroll to the subcategory section smoothly with center alignment
                                    subcategoryDiv.scrollIntoView({
                                        behavior: "smooth",
                                        block: "center",
                                        inline: "nearest"
                                    });

                                    // Highlight the subcategory by adding a border (for example: blue)
                                    subcategoryDiv.style.border = "1px solid #e4e6ef";
                                    subcategoryDiv.style.borderRadius = "10px";
                                    subcategoryDiv.style.padding = "10px";

                                    // Remove the highlight after a short duration (e.g., 3 seconds)
                                    setTimeout(() => {
                                        subcategoryDiv.style.border = ""; // Reset the border back to normal
                                    }, 1000); // 3 seconds delay
                                } else {
                                    subcategoryDiv.style.display = "none";

                                    // Uncheck all subcategory checkboxes when hiding
                                    const subcategoryCheckboxes = subcategoryDiv.querySelectorAll('input[type="checkbox"]');
                                    subcategoryCheckboxes.forEach((checkbox) => {
                                        checkbox.checked = false;
                                    });
                                }
                            }



                            // Show subcategories for checked categories on page load
                            document.addEventListener("DOMContentLoaded", function() {
                                @foreach ($Cat as $category)
                                    @if (in_array($category->category_name, old('category_names', [])))
                                        toggleSubcategories({{ $category->id }}, false);
                                    @endif
                                @endforeach

                                @foreach ($requestedCategories as $requestedCategory)
                                    @if (in_array($requestedCategory->category, old('category_names', [])))
                                        toggleSubcategories({{ $requestedCategory->id }}, true);
                                    @endif
                                @endforeach
                            });
                        </script>

                    </form>

                    <!-- Edit Modal -->
                    <!-- Edit Modal -->
                    {{-- <div id="editModal" class="modal" tabindex="-1" role="dialog" style="font-size: 10px">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Categories and Subcategories</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                        onclick="closeEditModal()">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-wrap">
                                        @foreach ($Cat as $category)
                                            <div class="category-select">
                                                <input type="checkbox" name="edit_category_names[]"
                                                    value="{{ $category->category_name }}"
                                                    id="edit_category_id_{{ $category->id }}"
                                                    class="category-checkbox modalCat"
                                                    onchange="toggleEditSubcategories({{ $category->id }})"
                                                    @if (in_array($category->category_name, $selectedCategories)) checked @endif>
                                                <label
                                                    for="edit_category_id_{{ $category->id }}">{{ $category->category_name }}</label>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Edit Subcategory sections (initially hidden) -->
                                    <div class="edit-subcategory-wrapper">
                                        @foreach ($Cat as $category)
                                            <div class="edit-subcategory-select"
                                                id="edit_subcategories_{{ $category->id }}"
                                                style="display: {{ in_array($category->category_name, $selectedCategories) ? 'block' : 'none' }};">
                                                <h4 class="subcategory-heading">{{ $category->category_name }}
                                                    Subcategories</h4>
                                                <div class="d-flex flex-wrap">
                                                    @foreach ($SubCat[$category->id] ?? [] as $subCategory)
                                                        <!-- Ensure subcategories belong to the current category -->
                                                        <div class="category-select subCat modalCat">
                                                            <input type="checkbox"
                                                                name="edit_subcategory_names[{{ $category->category_name }}][]"
                                                                value="{{ $subCategory->sub_category }}"
                                                                id="edit_subcategory_{{ $category->id }}_{{ $subCategory->id }}"
                                                                @if (in_array($subCategory->sub_category, $selectedSubcategories)) checked @endif>
                                                            <label
                                                                for="edit_subcategory_{{ $category->id }}_{{ $subCategory->id }}">{{ $subCategory->sub_category }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        onclick="closeEditModal()">Close</button>
                                    <button type="button" class="btn btn-primary" onclick="saveEditCategories()">Speichern
                                        Changes</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        function toggleEditSubcategories(categoryId) {
                            const categoryCheckbox = document.getElementById(`edit_category_id_${categoryId}`);
                            const subcategoryDiv = document.getElementById(`edit_subcategories_${categoryId}`);

                            // Toggle display of subcategory section based on category checkbox
                            if (categoryCheckbox.checked) {
                                subcategoryDiv.style.display = "block";
                            } else {
                                subcategoryDiv.style.display = "none";

                                // Uncheck all subcategory checkboxes when category is deselected
                                const subcategoryCheckboxes = subcategoryDiv.querySelectorAll('input[type="checkbox"]');
                                subcategoryCheckboxes.forEach((checkbox) => {
                                    checkbox.checked = false;
                                });
                            }
                        }
                    </script>

                    <script>
                        function openEditModal() {
                            document.getElementById('editModal').style.display = 'block';
                        }

                        function closeEditModal() {
                            document.getElementById('editModal').style.display = 'none';
                        }

                        function toggleEditSubcategories(categoryId) {
                            const categoryCheckbox = document.getElementById(`edit_category_id_${categoryId}`);
                            const subcategoryDiv = document.getElementById(`edit_subcategories_${categoryId}`);

                            // Toggle display of subcategory section based on category checkbox
                            if (categoryCheckbox.checked) {
                                subcategoryDiv.style.display = "block";
                            } else {
                                subcategoryDiv.style.display = "none";

                                // Uncheck all subcategory checkboxes when category is deselected
                                const subcategoryCheckboxes = subcategoryDiv.querySelectorAll('input[type="checkbox"]');
                                subcategoryCheckboxes.forEach((checkbox) => {
                                    checkbox.checked = false;
                                });
                            }
                        }

                        function saveEditCategories() {
                            const selectedCategories = Array.from(document.querySelectorAll('input[name="edit_category_names[]"]:checked'))
                                .map(cb => cb.value);
                            const selectedSubcategories = {};
                            selectedCategories.forEach(category => {
                                selectedSubcategories[category] = Array.from(document.querySelectorAll(
                                    `input[name="edit_subcategory_names[${category}][]"]:checked`)).map(cb => cb.value);
                            });

                            // Here you can handle the saving logic
                            // For now, just logging the values
                            console.log('Selected Categories:', selectedCategories);
                            console.log('Selected Subcategories:', selectedSubcategories);

                            closeEditModal(); // Close the modal after saving
                        }
                    </script> --}}

                </div>

                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>


    <!--begin::Modal - New Product/Service-->
    {{-- <div class="modal fade" id="kk_modal_new_sub_category" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-end">
                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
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
                    <!--begin:Form-->
                    <form id="kk_modal_new_sub_category_form" class="form" enctype="multipart/form-data">
                        <div class="messages"></div>
                        @csrf
                        <input type="hidden" name="category_id">

                        <!--begin::Heading-->
                        <div class="mb-13 text-center">
                            <!--begin::Title-->
                            <h1 class="mb-3">@lang('Add Sub Category')</h1>
                            <!--end::Title-->
                            <!--begin::Description-->
                            <div class="text-muted fw-bold fs-5">@lang('Fill up the form and submit')
                            </div>
                            <!--end::Description-->
                        </div>
                        <!--end::Heading-->

                        <!--begin::Input group-->
                        <div class="row g-9 mb-8">
                            <!--begin::Col-->
                            <div class="col-md-12 fv-row">
                                <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                    <span class="required">@lang('Parent Category')</span>
                                </label>
                                <select class="form-select form-select-solid" data-control="select2" required
                                    data-hide-search="true" data-placeholder="@lang('Select Parent Category')" name="parent_id">
                                    <option value="0" selected>@lang('Select Parent Category')</option>
                                    @foreach ($parent_cats as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                                <div class="help-block with-errors parent_id-error"></div>
                            </div>
                            <!--end::Col-->
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-8 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                <span class="required">@lang('Sub Category Name')</span>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid"
                                placeholder="@lang('Sub Category Name')" name="name" />
                            <div class="help-block with-errors name-error"></div>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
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
                            <button type="reset" id="kk_modal_new_sub_category_cancel" class="btn btn-light me-3"
                                data-bs-dismiss="modal">@lang('Cancel')</button>
                            <button type="submit" id="kk_modal_new_sub_category_submit" class="btn btn-primary">
                                <span class="indicator-label">@lang('Submit')</span>
                                <span class="indicator-progress">@lang('Please wait...')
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
    </div> --}}
    <!--end::Modal - New Product/Service-->

    <!--begin::Modal - New Product/Service-->
    {{-- <div class="modal fade" id="kk_modal_new_category" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-end">
                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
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
                    <!--begin:Form-->
                    <form id="kk_modal_new_category_form" class="form" enctype="multipart/form-data">
                        <div class="messages"></div>
                        @csrf
                        <input type="hidden" name="category_id">

                        <!--begin::Heading-->
                        <div class="mb-13 text-center">
                            <!--begin::Title-->
                            <h1 class="mb-3">@lang('Add Parent Category')</h1>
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
                                <span class="required">@lang('Parent Category Name')</span>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid"
                                placeholder="@lang('Parent Category Name')" name="name" />
                            <div class="help-block with-errors name-error"></div>
                        </div>
                        <!--end::Input group-->




                        <!--begin::Input group-->
                        <div class="row g-9 mb-8">
                            <!--begin::Col-->
                            <div class="col-md-12 fv-row">
                                <label class="required fs-6 fw-bold mb-2">@lang('Superkategorie ')</label>
                                <select class="form-select form-select-solid" data-control="select2"
                                    data-hide-search="true" data-placeholder="@lang('Select
                                    Superkategorie')" name="super_category">
                                    @foreach ($super_categories as $sup_cat)
                                    <option value="{{ $sup_cat->id }}" selected>{{ $sup_cat->name }}</option>
                                    @endforeach
                                </select>
                                <div class="help-block with-errors status-error"></div>
                            </div>
                            <!--end::Col-->
                        </div>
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
                            <button type="submit" id="kk_modal_new_service_submit" class="btn btn-primary">
                                <span class="indicator-label">@lang('Absenden')</span>
                                <span class="indicator-progress">@lang('Please wait...')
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
    </div> --}}
    <!--end::Modal - New Product/Service-->

@endsection


@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var locale = "{{ app()->getLocale() }}"
            var language_url = ""
            if (locale == "de") {
                language_url = "{{ asset('/datatable.de.json') }}"
            }
            var table = $('#dataTable').DataTable({
                language: {
                    url: language_url
                },
                locale: locale,
                processing: true,
                responsive: true,
                serverSide: true,
                ajax: "{{ url('partner/categories') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },

                    {
                        data: 'parent_id',
                        name: 'parent_id',
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },

                ],
                "order": [
                    [4, 'desc']
                ] //created at desc

            })

            document.querySelector('[data-kk-product-table-filter="search"]').addEventListener("keyup", (function(
                t) {
                table.search(t.target.value).draw()
            }))

            $('.kk-datatable-filter').on('change', function() {
                table.ajax.url("{{ url('partner/categories?status=') }}" + this.value).load();
            })
            $('.kk-datatable-type-filter').on('change', function() {
                table.ajax.url("{{ url('partner/categories?type=') }}" + this.value).load();
            })


        })

        // add new
        function addNew() {
            $('input[name="category_id"]').val('')
            $('.with-errors').text('')
            $('.image-input').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
            $('#kk_modal_new_category_form')[0].reset();
            $('#kk_modal_new_category').modal('show')
        }
        // add new sub category
        function addNewSub() {
            $('input[name="category_id"]').val('')
            $('.with-errors').text('')
            $('.image-input').css('background-image', 'url({{ asset('admin/media/blank-image.svg') }})')
            $('#kk_modal_new_sub_category_form')[0].reset();
            $('#kk_modal_new_sub_category').modal('show')
        }
        //edit modal
        function edit(id) {
            $.ajax({
                type: "GET",
                url: "{{ url('partner/categories/get') }}" + '/' + id,
                dataType: 'json',
                success: function(data) {
                    $('input[name="category_id"]').val(data.id)
                    $('input[name="name"]').val(data.name)
                    $('select[name="parent_id"]').val(data.parent_id).change()
                    $('select[name="status"]').val(data.status).change()
                    $('.image-input').css('background-image', 'url(' + data.image + ')')
                    if (data.parent_id == 0) {
                        $("#kk_modal_new_category").modal('show');
                    } else {
                        $("#kk_modal_new_sub_category").modal('show');
                    }

                }
            });
        }

        //new category save
        $('#kk_modal_new_category_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_modal_new_service_submit').attr('disabled', 'true')

            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('partner/categories/save') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success == false || data.success == "false") {
                        var arr = Object.keys(data.errors);
                        var arr_val = Object.values(data.errors);
                        for (var i = 0; i < arr.length; i++) {
                            $('.' + arr[i] + '-error').text(arr_val[i][0])
                        }
                    } else if (data.error || data.error == 'true') {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#kk_modal_new_category_form').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_modal_new_category_form')[0].reset();
                        $("#kk_modal_new_category").modal('hide');

                        Swal.fire({
                            text: data.message,
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then((function() {
                            //refresh datatable
                            // $('#dataTable').DataTable().ajax.reload();
                            location.reload();
                        }))
                    }

                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_modal_new_service_submit').removeAttr('disabled')

                }
            });

        })
        //new sub category save
        $('#kk_modal_new_sub_category_form').on('submit', function(e) {
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('.indicator-progress').show()
            $('#kk_modal_new_sub_category_submit').attr('disabled', 'true')

            var formData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ url('partner/categories/save') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.success == false || data.success == "false") {
                        var arr = Object.keys(data.errors);
                        var arr_val = Object.values(data.errors);
                        for (var i = 0; i < arr.length; i++) {
                            $('.' + arr[i] + '-error').text(arr_val[i][0])
                        }
                    } else if (data.error || data.error == 'true') {
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data
                            .message + '</div>';
                        $('#kk_modal_new_sub_category_form').find('.messages').html(alertBox).show();
                    } else {
                        // empty the form
                        $('#kk_modal_new_sub_category_form')[0].reset();
                        $("#kk_modal_new_sub_category").modal('hide');

                        Swal.fire({
                            text: data.message,
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "{{ __('Ok, verstanden!') }}",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        }).then((function() {
                            //refresh page
                            location.reload();
                            //refresh datatable
                            // $('#dataTable').DataTable().ajax.reload();
                        }))
                    }

                    $('.indicator-label').show()
                    $('.indicator-progress').hide()
                    $('#kk_modal_new_sub_category_submit').removeAttr('disabled')

                }
            });

        })

        //deleteCategory
        function deleteCategory(id) {
            Swal.fire({
                text: "{{ __('Are you sure you want delete this?') }}",
                icon: "warning",
                showCancelButton: !0,
                buttonsStyling: !1,
                confirmButtonText: "{{ __('Confirm') }}",
                cancelButtonText: "{{ __('No, cancel') }}",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then((function(o) {
                if (o.value) { //if agree
                    $.ajax({
                        type: "GET",
                        url: "{{ url('partner/categories/delete') }}" + '/' + id,
                        data: {},
                        success: function(res) {
                            if (res.success) {
                                Swal.fire({
                                    text: res.message,
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "{{ __('Ok, got it') }}!",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary"
                                    }
                                }).then((function() {
                                    //refresh datatable
                                    $('#dataTable').DataTable().ajax.reload();
                                }))
                            }
                        }
                    });

                } else { //if cancel
                    Swal.fire({
                        text: "{{ __('Item has not been deleted') }}",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "{{ __('Ok, got it') }}!",
                        customClass: {
                            confirmButton: "btn fw-bold btn-primary"
                        }
                    })
                }

            }))
        }
    </script>
@endpush
