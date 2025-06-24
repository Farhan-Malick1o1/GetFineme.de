@extends('layout.app')
@section('title', __('search-page'))

@section('content')

    <style>
        .kk-serch-icon {
            height: 100%;
            background: transparent;
            border-radius: 0;
            border-right: 0px;
        }

        #search_by_service_name {
            border-left: 0;
            border-radius: 0;
            padding: 0;
        }

        select {
            border-radius: unset !important;
        }

        input.form-control:focus {
            border-color: #dee2e6 !important;
            box-shadow: none !important;
        }

        #SearchGoogleLocation {
            border-left: 0;
            border-radius: 0;
            padding: 0;
        }
    </style>

    <section class="pt-4 pt-lg-10">
        <div class="container">
            <div class="row">
                <button id="filterBtn" class="col-11 mx-auto btn btn-primary d-lg-none d-md-block mb-3">
                    <span class="text-uppercase fa-filter"> @lang('Filter')</span>
                </button>
                <div class="col-lg-3 col-md-12 mb-md-8 mb-4 mb-lg-0 mb-xl-0 sidebar d-lg-block" id="filter_menu"
                    style="display: none">
                    <div class="m-1 p-3 border">
                        <div class=" mt-4">
{{--                            <strong>@lang('Total') <span class="totalItem">0</span> @lang('Partners Found')</strong>--}}
                        </div>
                        <div class="mt-4">
                            <h5 class="fs-6 font-w-7">@lang('Your desired date'):</h5>
                            <!--begin::Input-->
                            <input class="form-control bg-white flatpickr-input" name="booking_date_time"
                                placeholder="@lang('Pick a date & time')" type="text" readonly="readonly" value="">
                            <!--end::Input-->
                        </div>
                        <div class="d-flex mt-4">
                            <h5 class="fs-6 font-w-7">@lang('Open Now:')</h5>
                            <div class="on_off_btn ml-auto">
                                <label class="tgl">
                                    <input type="checkbox" name="open_now" value="1" />
                                    <span class="tgl_body">
                                        <span class="tgl_switch"></span>
                                        <span class="tgl_track">
                                            <span class=""></span>
                                            <span class="tgl_bgd tgl_bgd-negative"></span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div>
                        {{-- add dropdown by referenc by awas bhai --}}
                        {{-- category add by waseem  --}}
                        <div class="d-flex mt-4">
                              <div class="sort-by form-inline w-100">
                                <select class="form-control form-select category" aria-label="Sort by"
                                    aria-invalid="false" data-qa="sort-select-element">
                                    <option value="all" selected data-qa="sort-select-option">All</option>
                                    @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{($request->category_id==$category->id)? 'selected':''}} data-qa="sort-select-option">{{ __($category->name) }}</option>

                                    @endforeach
                                </select>

                            </div>
                            {{-- new change by waseem /awas --}}
                            {{-- <div class="sort-by form-inline w-100">
                                <select class="form-control form-select searchShorting" aria-label="Sort by"
                                    aria-invalid="false" data-qa="sort-select-element">

                                    <option value="bestMatch" data-qa="sort-select-option">@lang('Best match')</option>
                                    <option value="review" data-qa="sort-select-option">@lang('Reviews')</option>
                                    <option value="distance" data-qa="sort-select-option">@lang('Distance')</option>

                                </select>

                            </div> --}}
                        </div>



                        {{--  comment this code by referenc by awas bhai  --}}
                        {{-- <div class="d-flex mt-4">
                            <h5 class="fs-6 font-w-7" style="line-height: 1.2;">@lang('View Mobile Worker:')</h5>
                            <div class="on_off_btn ml-auto">
                                <label class="tgl">
                                    <input type="checkbox" name="is_self_service_provider" value="1" />
                                    <span class="tgl_body">
                                        <span class="tgl_switch"></span>
                                        <span class="tgl_track">
                                            <span class=""></span>
                                            <span class="tgl_bgd tgl_bgd-negative"></span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div> --}}

                        {{-- commnet by awas and shoaib  --}}
                        {{-- <div class="mt-4">
                            <h5 class="fs-6 font-w-7">@lang('Service for:')</h5>
                            <div class="form-check form-check-inline mr-6">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="men"
                                    name="service_type[]">
                                <label class="form-check-label" for="inlineCheckbox1">@lang('Men')</label>
                            </div>
                            <div class="form-check form-check-inline mr-6">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="women"
                                    name="service_type[]">
                                <label class="form-check-label" for="inlineCheckbox2">@lang('Women')</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox3" value="toddlers"
                                    name="service_type[]">
                                <label class="form-check-label" for="inlineCheckbox3">@lang('Toddlers')</label>
                            </div>
                        </div> --}}
                        {{--  new code for gender select  --}}
                        <div class="mt-4">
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
                        <div class="position-relative mt-4 p-0" style="height: 70px">
                            <h5 class="fs-6 font-w-7">@lang('Salon Rating'):</h5>
                            <div class="rate p-0">
                                <input type="radio" id="star5" name="rate" value="5" />
                                <label for="star5" title="text">5 @lang('stars')</label>
                                <input type="radio" id="star4" name="rate" value="4" />
                                <label for="star4" title="text">4 @lang('stars')</label>
                                <input type="radio" id="star3" name="rate" value="3" />
                                <label for="star3" title="text">3 @lang('stars')</label>
                                <input type="radio" id="star2" name="rate" value="2" />
                                <label for="star2" title="text">2 @lang('stars')</label>
                                <input type="radio" id="star1" name="rate" value="1" />
                                <label for="star1" title="text">1 @lang('star')</label>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h5 class="fs-6 font-w-7">@lang('Distance')</h5>
                            <div class="mr-8">
                                <div id="slider-range"></div>
                                <input type="text" id="amount" readonly style="border:0;">
                            </div>
                        </div>


                    </div>
                </div>

                <div class="col-lg-9 col-md-12 order-lg-12 mt-1">
                    <div class="row">
                        <!--menu start-->
                        <div class="align-items-center col d-flex flex-column flex-sm-row gap-2 justify-content-between">

                            <div class="search-shop w-100">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text kk-serch-icon"><i
                                                class="fas fa-map-marker-alt"></i></span>
                                    </div>
                                    <input type="hidden" name="latitude" value="{{ $request->latitude }}" />
                                    <input type="hidden" name="longitude" value="{{ $request->longitude }}" />
                                    <input type="hidden" name="category_id" value="{{ $request->category_id }}" />
                                    <input type="text" autocomplete="off" class="form-control"
                                        value="{{ $request->location }}" placeholder="{{ __('Adresse z.B. Oldenburg') }}"
                                        id="SearchGoogleLocation">
                                </div>
                            </div>

                            <div class="search-shop w-100">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text kk-serch-icon" id="basic-addon1"><i
                                                class="fas fa-search"></i></span>
                                    </div>
                                    <input autocomplete="off" class="form-control" type="text"
                                        placeholder="@lang('Search Service')" aria-label="Search" id="search_by_service_name">
                                </div>

                            </div>
                            <div class="sort-by form-inline w-100">
                                <select class="form-control form-select searchShorting" aria-label="Sort by"
                                    aria-invalid="false" data-qa="sort-select-element">
                                    <option value="bestMatch" data-qa="sort-select-option">@lang('Best match')</option>
                                    <option value="review" data-qa="sort-select-option">@lang('Reviews')</option>
                                    <option value="distance" data-qa="sort-select-option">@lang('Distance')</option>

                                </select>

                            </div>
                            {{-- <div class="map-icon">
                                <button type="button" class="btn">
                                    <i class="fas fa-map-marker-alt"></i>
                                </button>
                            </div> --}}
                        </div>
                        <!--menu end-->
                    </div>

                    <div id="resultDiv" class="mt-2"></div>
                    <div id="noResultDiv" class="mt-2"></div>
                    <div class="loadMoreText" style="display: none">
                        <a href="javascript:;">@lang('Load more')</a>
                    </div>
                    <div class="loading" style="display: none">
                        @for ($i = 0; $i < 5; $i++)
                            <div class="timeline-item mb-2">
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
                        @endfor
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--begin::Modal - New Product/Service-->
    <div class="modal fade" id="kk_modal_new_category" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-end">
                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" onclick="request_for_partner_cancel()">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                      transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)"
                                      fill="black" />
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
                        {{-- csrf token  --}}
                        @csrf
                        <input type="hidden" name="user_id" value={{Auth::user()->id??''}}>

                        <!--begin::Heading-->
                        <div class="mb-13 text-center">
                            <!--begin::Title-->
                            <h1 class="mb-3">@lang('Enter email or name')</h1>
                            <!--end::Title-->
                            <!--begin::Description-->
{{--                            <div class="text-muted fw-bold fs-5">@lang('Fill up the form and submit')--}}
{{--                            </div>--}}
                            <!--end::Description-->
                        </div>
                        <!--end::Heading-->

                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-8 fv-row">
                            <!--begin::Label-->
{{--                            <label class="d-flex align-items-center fs-6 fw-bold mb-2">--}}
{{--                                <span class="required">@lang('Email')</span>--}}
{{--                            </label>--}}
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid" placeholder=""
                                   name="email" />
                            <div class="help-block with-errors email-error"></div>
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
{{--                        <div class="d-flex flex-column mb-8 fv-row">--}}
{{--                            <!--begin::Label-->--}}
{{--                            <label class="d-flex align-items-center fs-6 fw-bold mb-2">--}}
{{--                                <span class="required">@lang('Description')</span>--}}
{{--                            </label>--}}
{{--                            <!--end::Label-->--}}
{{--                            <textarea name="description" id="" cols="30" rows="10"></textarea>--}}
{{--                            <div class="help-block with-errors description-error"></div>--}}
{{--                        </div>--}}
                        <!--end::Input group-->

                        <!--begin::Actions-->
                        <div class="text-center">
                            <button type="reset" onclick="request_for_partner_cancel()" id="kk_modal_new_service_cancel" class="btn btn-light me-3">@lang('Cancel')</button>
                            <button type="submit" id="kk_modal_new_service_submit" class="btn btn-primary">
                                <span class="indicator-label">@lang('Submit')</span>
{{--                                <span class="indicator-progress">@lang('Please wait...')--}}
{{--                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>--}}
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
    <!--end::Modal - New Product/Service-->
@endsection

@push('script')
    <script>
        let latitude = $('input[name="latitude"]').val();
        let longitude = $('input[name="longitude"]').val();
        let category_id = $('input[name="category_id"]').val();
        let user_id = "{{ isset($_GET['user_id']) ? $_GET['user_id'] : '' }}";
        let is_self_service_provider = 0;
        let open_now = 0;
        let service_name = "";
        let desired_date = "all";
        let service_type = null;
        let gender_id = null;

        let per_page = 10;
        let rate = 0;
        let total_page = 1;
        let distance = 50;
        let min_distance = 0;
        let page = 0;
        let sortBy = 'bestMatch';
        getAjaxPosts()

        $('.searchShorting').on('change', function() {
            sortBy = $(this).val()
            page = 0
            getAjaxPosts()
        })
        $('.category').on('change', function() {
            category_id = $(this).val()
            page = 0
            getAjaxPosts()
        })

        $('#search_by_service_name').on('keyup', function() {
            page = 0
            $('.loading').show();
        })

        //setup before functions
        var typingTimer; //timer identifier
        var doneTypingInterval = 1000; //time in ms, 5 seconds for example
        var $input = $('#search_by_service_name');

        //on keyup, start the countdown
        $input.on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(doneTyping, doneTypingInterval);
        });

        //on keydown, clear the countdown
        $input.on('keydown', function() {
            clearTimeout(typingTimer);
        });

        //user is "finished typing," do something
        function doneTyping() {
            //do something
            service_name = $input.val()
            page = 0
            getAjaxPosts()
        }



        //if click view mobile worker
        $('input[name="is_self_service_provider"]').on('click', function() {
            if ($('input[name="is_self_service_provider"]').is(":checked")) {
                is_self_service_provider = 1
            } else {
                is_self_service_provider = 0
            }
            //call function
            page = 0
            getAjaxPosts()
        })

        //if click open now
        $('input[name="open_now"]').on('click', function() {
            if ($('input[name="open_now"]').is(":checked")) {
                open_now = 1
            } else {
                open_now = 0
            }
            //call filter function
            filter()
        })
        //if click rate
        $('input[name="rate"]').on('click', function() {
            if ($('input[name="rate"]').is(":checked")) {
                rate = $('input[name="rate"]:checked').val()
            } else {
                rate = 0
            }
            //call filter function
            filter()
        })

        //if click distance
        $("#slider-range").slider({
            range: true,
            min: 0,
            max: 50,
            values: [0, 50],
            slide: function(event, ui) {
                $("#amount").val(ui.values[0] + " - " + ui.values[1] + " " + "Km");
                distance = ui.values[1];
                min_distance = ui.values[0];
                page = 0
                getAjaxPosts()
            }
        });

        $("#amount").val($("#slider-range").slider("values", 0) +
            " - " + $("#slider-range").slider("values", 1) + " " + "Km");



        // $('input[name="service_type"]').on('click', function() {
        //     // $("input[name='service_type']").each(function(index, obj) {
        //     //     // loop all checked items
        //     //     if ($(this).is(":checked")) {
        //     //         if (service_type.indexOf($(this).val()) === -1) {
        //     //             service_type.push($(this).val())
        //     //         }
        //     //     } else {
        //     //         const n_index = service_type.indexOf($(this).val());
        //     //         if (n_index > -1) {
        //     //             service_type.splice(n_index, 1); // 2nd parameter means remove one item only
        //     //         }
        //     //     }
        //     // });

        //     getAjaxPosts()


        // })
        $('input[name="gender_id"]').on('click', function() {
            gender_id = $(this).val()
            page = 0
            getAjaxPosts()


        })


        // Want to use async/await? Add the `async` keyword to your outer function/method.
        async function getAjaxPosts() {

            if (total_page > page) {
                $('.loading').show();
                try {
                    page++
                    const response = await axios.get("/filter-search-data", {
                        params: {
                            sortBy: sortBy,
                            latitude: latitude,
                            longitude: longitude,
                            category_id: category_id,
                            service_name: service_name,
                            user_id: user_id,
                            per_page: per_page,
                            desired_date: desired_date,
                            service_type: service_type,
                            gender_id:gender_id,
                            min_distance: min_distance,
                            max_distance: distance,
                            is_self_service_provider: is_self_service_provider,
                            page: page,
                        }
                    });
                    if (response.data) {
                        $('.totalItem').text(response.data.total)
                        total_page = response.data.total_page
                        $('.loading').hide();
                        if (total_page == page) {
                            $('.loadMoreText').hide();
                        } else {
                            // $('.loadMoreText').show();
                        }
                        if (page == 1) {
                            if (response.data.total > 0) {
                                $('#noResultDiv').html('');
                                $('#resultDiv').html(response.data.html)
                            } else {
                                $('#resultDiv').html('')
                                $('#noResultDiv').html(response.data.html);
                            }

                        } else {
                            $('#resultDiv').append(response.data.html)

                        }

                        //call filter
                        filter();
                    }

                } catch (error) {
                    console.error(error);
                }

            }
        }

        // $('.loadMoreText').click(function(){
        //   $(this).hide()
        //   getAjaxPosts()
        // })

        //load more data when scroll down
        $(window).scroll(function() {
            console.log("Total Page :" + total_page);
            console.log("Page :" + page);
            if (total_page > page) {
                console.log('scroll');
                if ($(window).scrollTop() + $(window).height() >= $(document).height() - 1080) {
                    getAjaxPosts()
                }
            }
        });
        new Date().toLocaleString('de-DE')
        new flatpickr(document.querySelectorAll('.flatpickr-input'), {
            altInputClass: '',
            locale: "de", // locale for this instance only
            toLocalDateString: "de", // locale for this instance only
            altInput: true,
            altFormat: "Y-m-d H:i",
            enableTime: true,
            minDate: "today",
            maxDate: new Date().fp_incr(14), // 14 days from now
            dateFormat: "Y-m-d H:i",
            onChange: function(selectedDates, dateStr, instance) {
                console.log(selectedDates);
                console.log(dateStr);
                desired_date = selectedDates[0]
                page = 0
                getAjaxPosts()
            }
        });

        //filter data
        function filter() {
            $(".kk-product-item").hide();
            // console.log($(".kk-product-item"))
            var boxes = $(".kk-product-item").filter(function(index) {
                return (open_now == 0 || $(this).attr("data-open_now") == open_now) &&
                    (is_self_service_provider == 0 || parseInt($(this).attr("data-is_self_service_provider")) ==
                        is_self_service_provider) &&
                    (rate == 0 || $(this).attr("data-rate") >= rate) &&
                    (distance == 0 || ($(this).attr("data-distance") <= distance && $(this).attr("data-distance") >=
                        min_distance));
            });

            boxes.show();
            //adil remove p tag which is repeated
            $('.remove_p').remove();

            if (boxes.length == 0) {
                $('.totalItem').text(0)
                $('#noResultDiv').html("<p>{{ __('Excuse me, surely a partner will soon come to your city. We hope to see you again') }}!</p>")
                $('#noResultDiv').append("<button onclick='request_for_partner()' class='btn btn-primary'>{{__('Recommend service providers')}}</button>");
            } else {
                $('#noResultDiv').html('');
                $('.totalItem').text(boxes.length) //update total
            }

        }

        function request_for_partner(){
            // ('#kk_modal_new_category_form')[0].reset();
            $('#kk_modal_new_category').modal('show');
        }

        function request_for_partner_cancel() {
            $('#kk_modal_new_category').modal('hide');
        }
        //new category save
        $('#kk_modal_new_category_form').on('submit',function(e){
            e.preventDefault()
            $('.with-errors').text('')
            $('.indicator-label').hide()
            $('#kk_modal_new_service_submit').attr('disabled','true')

            var formData = new FormData(this);
            $.ajax({
                type:"POST",
                url: "{{ url('request-for-partner')}}",
                data:formData,
                cache:false,
                contentType: false,
                processData: false,
                success:function(data){
                    if(data.success ==  false || data.success ==  "false"){
                        var arr = Object.keys(data.errors);
                        var arr_val = Object.values(data.errors);
                        for(var i= 0;i < arr.length;i++){
                            $('.'+arr[i]+'-error').text(arr_val[i][0])
                        }
                    }else if(data.error || data.error == 'true'){
                        var alertBox = '<div class="alert alert-danger" alert-dismissable">' + data.message + '</div>';
                        $('#kk_modal_new_category_form').find('.messages').html(alertBox).show();
                    }else{
                        // empty the form
                        $('#kk_modal_new_category_form')[0].reset();
                        $("#kk_modal_new_category").modal('hide');
                        $('#kk_modal_new_service_submit').removeAttr('disabled')
                        $('.indicator-label').show()
                    }

                    $('.indicator-label').show()
                    $('#kk_modal_new_service_submit').removeAttr('disabled')

                }
            });

        })
    </script>

    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ getOption('GOOGLE_MAP_API_KEY') }}&callback=initAutocomplete&libraries=places"
        async></script>

    <script>
        function initAutocomplete() {
            const center = {
                lat: 50.064192,
                lng: -130.605469
            };
            // Create a bounding box with sides ~10km away from the center point
            const defaultBounds = {
                north: center.lat + 0.1,
                south: center.lat - 0.1,
                east: center.lng + 0.1,
                west: center.lng - 0.1,
            };
            const input = document.getElementById("SearchGoogleLocation");
            const options = {
                bounds: defaultBounds,
                componentRestrictions: {
                    country: "de"
                },
                fields: ["address_components", "geometry"],
                strictBounds: false,
                types: ["establishment"],
            };
            const autocomplete = new google.maps.places.Autocomplete(input, options);

            // // Create the search box and link it to the UI element.
            const searchBox = new google.maps.places.SearchBox(input);

            searchBox.addListener("places_changed", () => {
                const places = searchBox.getPlaces();
                if (places.length == 0) {
                    return;
                }

                places.forEach((place) => {
                    if (!place.geometry || !place.geometry.location) {
                        console.log("Returned place contains no geometry");
                        return;
                    }
                    //our action
                    $('input[name="longitude"]').val(place.geometry.location.lng())
                    $('input[name="latitude"]').val(place.geometry.location.lat())

                    latitude = place.geometry.location.lat()
                    longitude = place.geometry.location.lng()
                    page = 0
                    getAjaxPosts()
                });
            });
        }
        $("#filterBtn").click(function() {
            $("#filter_menu").slideToggle();
        });
    </script>
@endpush
