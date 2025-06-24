@extends('user.layout')
@section('title', __('Earnings'))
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
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Earnings')</h1>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <span class="h-20px border-gray-200 border-start mx-4"></span>
                    <!--end::Separator-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url(Auth::user()->role_name.'/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">@lang('Balance Withdrawal')</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-200 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Withdrawal')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
                <!--begin::Actions-->
                <div class="d-flex align-items-center py-1">
                    <!--begin::Button-->
                    <a href="{{ url('partner/earnings') }}" class="btn btn-sm btn-primary">@lang('Back')</a>
                    <!--end::Button-->
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Toolbar-->

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid">
            <div class="container-xxl">
                <!--begin::Payment methods-->

                <div class="card pt-4 mb-6 mb-xl-9">
                    <!--begin::Card header-->
                    <div class="card-header border-0">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <h2 class="fw-bolder mb-0">@lang('Payment Methods')</h2>
                        </div>
                        <!--end::Card title-->
                        <!--begin::Card toolbar-->
                        <div class="card-toolbar">
                            <a href="#" class="btn btn-sm btn-flex btn-primary addNewBtn" >
                            <!--begin::Svg Icon | path: icons/duotune/general/gen035.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="5" fill="black" />
                                    <rect x="10.8891" y="17.8033" width="12" height="2" rx="1" transform="rotate(-90 10.8891 17.8033)" fill="black" />
                                    <rect x="6.01041" y="10.9247" width="12" height="2" rx="1" fill="black" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            @lang('Add new method')</a>
                        </div>
                        <!--end::Card toolbar-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div id="kt_customer_view_payment_method" class="card-body pt-0">
                        @forelse ($methods as $key=>$method)
                        <!--begin::Option-->
                        <div class="py-0" data-kt-customer-payment-method="row">
                            <!--begin::Header-->
                            <div class="py-3 d-flex flex-stack flex-wrap">
                                <!--begin::Toggle-->
                                <div class="d-flex align-items-center collapsible rotate" data-bs-toggle="collapse" href="#kt_customer_view_payment_method_{{$method->id}}" role="button" aria-expanded="false" aria-controls="kt_customer_view_payment_method_{{$method->id}}">
                                    <!--begin::Arrow-->
                                    <div class="me-3 rotate-90">
                                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr071.svg-->
                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M12.6343 12.5657L8.45001 16.75C8.0358 17.1642 8.0358 17.8358 8.45001 18.25C8.86423 18.6642 9.5358 18.6642 9.95001 18.25L15.4929 12.7071C15.8834 12.3166 15.8834 11.6834 15.4929 11.2929L9.95001 5.75C9.5358 5.33579 8.86423 5.33579 8.45001 5.75C8.0358 6.16421 8.0358 6.83579 8.45001 7.25L12.6343 11.4343C12.9467 11.7467 12.9467 12.2533 12.6343 12.5657Z" fill="black" />
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                    </div>
                                    <!--end::Arrow-->
                                    <!--begin::Logo-->
                                    <img src="assets/media/svg/card-logos/mastercard.svg" class="w-40px me-3" alt="" />
                                    <!--end::Logo-->
                                    <!--begin::Summary-->
                                    <div class="me-3">
                                        <div class="d-flex align-items-center">
                                            <div class="text-gray-800 fw-bolder">{{$method->bank_name}}</div>
                                            @if($method->isPrimary)
                                            <div class="badge badge-light-primary ms-5">@lang('Primary')</div>
                                            @endif
                                            @if($method->status == "pending")
                                            <div class="badge badge-light-warning ms-5">@lang('Pending')</div>
                                            @elseif($method->status == "active")
                                            <div class="badge badge-light-success ms-5">@lang('Active')</div>
                                            @elseif($method->status == "deactive")
                                            <div class="badge badge-light-danger ms-5">@lang('Deactive')</div>
                                            @endif
                                        </div>
                                        <div class="text-muted">@lang('Account'): {{$method->account_number}}</div>
                                    </div>
                                    <!--end::Summary-->
                                </div>
                                <!--end::Toggle-->
                                <!--begin::Toolbar-->
                                <div class="d-flex my-3 ms-9">
                                    <!--begin::Edit-->
                                    <a href="javascript:;" data-id="{{$method->id}}" class="editBtn btn btn-icon btn-active-light-primary w-30px h-30px me-3" >
                                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="Edit">
                                            <!--begin::Svg Icon | path: icons/duotune/art/art005.svg-->
                                            <span class="svg-icon svg-icon-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black" />
                                                    <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black" />
                                                </svg>
                                            </span>
                                            <!--end::Svg Icon-->
                                        </span>
                                    </a>
                                    <!--end::Edit-->
                                    <!--begin::Delete-->
                                    <a href="javascript:;" data-id="{{$method->id}}" class="deleteBtn btn btn-icon btn-active-light-primary w-30px h-30px me-3" data-bs-toggle="tooltip" title="Delete" data-kt-customer-payment-method="delete">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen027.svg-->
                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black" />
                                                <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black" />
                                                <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black" />
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                    </a>
                                    <!--end::Delete-->
                                    <!--begin::More-->
                                    <a href="javascript:;" class="btn btn-icon btn-active-light-primary w-30px h-30px" data-bs-toggle="tooltip" title="More Options" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen019.svg-->
                                        <span class="svg-icon svg-icon-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="black" />
                                                <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="black" />
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                    </a>
                                    <!--begin::Menu-->
                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold w-150px py-3" data-kt-menu="true">
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a  href="javascript:;" data-id="{{$method->id}}" class="set_as_primary_btn menu-link px-3">@lang('Set as Primary')</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu-->
                                    <!--end::More-->
                                </div>
                                <!--end::Toolbar-->
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div id="kt_customer_view_payment_method_{{$method->id}}" class="collapse {{$key == 0 ? 'show' : ''}} fs-6 ps-10" data-bs-parent="#kt_customer_view_payment_method">
                                <!--begin::Details-->
                                <div class="d-flex flex-wrap py-5">
                                    <!--begin::Col-->
                                    <div class="flex-equal me-5">
                                        <table class="table table-flush fw-bold gy-1">
                                            <tr>
                                                <td class="text-muted min-w-125px w-125px">@lang('Account Holder Name')</td>
                                                <td class="text-gray-800">{{$method->account_holder_name}}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted min-w-125px w-125px">@lang('Account Type')</td>
                                                <td class="text-gray-800">{{$method->account_type}}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted min-w-125px w-125px">@lang('Card Number')</td>
                                                <td class="text-gray-800">{{$method->account_number}}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted min-w-125px w-125px">@lang('Added At')</td>
                                                <td class="text-gray-800">{{$method->created_at->diffForHumans()}}</td>
                                            </tr>
                                            
                                        </table>
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="flex-equal">
                                        <table class="table table-flush fw-bold gy-1">
                                            <tr>
                                                <td class="text-muted min-w-125px w-125px">@lang('Bank Name')</td>
                                                <td class="text-gray-800">{{$method->bank_name}}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted min-w-125px w-125px">@lang('Bank Country')</td>
                                                <td class="text-gray-800">{{$method->bank_country}}</td>
                                            </tr>
                                            {{-- <tr>
                                                <td class="text-muted min-w-125px w-125px">@lang('Branch Name')</td>
                                                <td class="text-gray-800">{{$method->branch_name}}</td>
                                            </tr> --}}
                                            <tr>
                                                <td class="text-muted min-w-125px w-125px">@lang('IBAN')</td>
                                                <td class="text-gray-800">
                                                    {{$method->routing_number}}
                                                </td>
                                            </tr>
                                          
                                        </table>
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Details-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Option-->
                        <div class="separator separator-dashed"></div>
                        @empty
                        <div class="col-xl-6">
                            <!--begin::Notice-->
                            <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed h-lg-100 p-6">
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-stack flex-grow-1 flex-wrap flex-md-nowrap">
                                    <!--begin::Content-->
                                    <div class="mb-3 mb-md-0 fw-bold">
                                        <h4 class="text-gray-900 fw-bolder">@lang('No Method Found')!</h4>
                                        <div class="fs-6 text-gray-700 pe-7">@lang('You have no withdraw method. Add new withdraw method.')</div>
                                    </div>
                                    <!--end::Content-->
                                    <!--begin::Action-->
                                    <a href="#" class="btn btn-primary px-6 align-self-center text-nowrap addNewBtn" >@lang('Add new method')</a>
                                    <!--end::Action-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Notice-->
                        </div>
                        @endforelse
                    </div>
                    <!--end::Card body-->
                </div>

            </div>
        </div>
        <!--end::Post-->
    </div>

    <!--begin::Modal - New paymetn method-->
    <div class="modal fade" id="kk_modal_new_bank" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <!--begin::Modal title-->
                    <h2 class="title">@lang("Add New Bank")</h2>
                    <!--end::Modal title-->
                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </div>
                    <!--end::Close-->
                </div>
                <!--end::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <!--begin::Form-->
                    <form id="kk_bank_form" class="form" action="{{ url('withdrawal/add-bank/save')}}">
                        <div class="messages"></div>
                        @csrf
                        <input type="hidden" name="id" value="">
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                <span class="required">@lang('Account Type')</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="@lang('Account Type')"></i>
                            </label>
                            <!--end::Label-->
                            <select name="account_type" class="form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="@lang('Account Type')">
                                <option></option>
                                <option value="personal">@lang('Personal')</option>
                                <option value="business">@lang('Business')</option>
                            </select>
                            <div class="help-block with-errors account_type-error"></div>
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                <span class="required">@lang('Bank Country')</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="@lang('Bank Country')"></i>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid" placeholder="@lang('Bank Country')" name="bank_country" />
                            <div class="help-block with-errors bank_country-error"></div>
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                <span class="required">@lang('Name Of Bank')</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="@lang('Name Of Bank')"></i>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid" placeholder="@lang('Name Of Bank')" name="bank_name"/>
                            <div class="help-block with-errors bank_name-error"></div>
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        {{-- <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                <span class="required">@lang('Branch Name')</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="@lang('Branch Name')"></i>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid" placeholder="@lang('Branch Name')" name="branch_name" />
                            <div class="help-block with-errors branch_name-error"></div>
                        </div> --}}
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                <span class="required">@lang('IBAN')</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="@lang('IBAN')"></i>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid" placeholder="@lang('IBAN')" name="routing_number" />
                            <div class="help-block with-errors routing_number-error"></div>
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                <span class="required">@lang('Account Holder Name')</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="@lang('Account Holder Name')"></i>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid" placeholder="@lang('Account Holder Name')" name="account_holder_name"/>
                            <div class="help-block with-errors account_holder_name-error"></div>
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="d-flex flex-column mb-7 fv-row">
                            <!--begin::Label-->
                            <label class="d-flex align-items-center fs-6 fw-bold form-label mb-2">
                                <span class="required">@lang('Card Number')</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="@lang('Card Number')"></i>
                            </label>
                            <!--end::Label-->
                            <input type="text" class="form-control form-control-solid" placeholder="@lang('Card Number')" name="account_number" />
                            <div class="help-block with-errors account_number-error"></div>
                        </div>
                        <!--end::Input group-->
                    
                        
                        <!--begin::Actions-->
                        <div class="text-center pt-15">
                            <button type="reset" data-bs-dismiss="modal" class="btn btn-light me-3">@lang('Discard')</button>
                            <button type="submit" id="kk_bank_form_submit_btn" class="btn btn-primary">
                                <span class="indicator-label">@lang('Submit')</span>
                                <span class="indicator-progress">@lang('Please wait')...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>
    <!--end::Modal - New paymetn method-->
@endsection

@push('script')
<script>
    $('.addNewBtn').on('click',function(){
        $('#kk_modal_new_bank .title').text("{{__('Add New Bank')}}")
        $('input[name="id"]').val('')
        $('#kk_bank_form')[0].reset();
        $('.with-errors').text('')
        $("#kk_modal_new_bank").modal('show');
    })


    $('.editBtn').on('click',function(){
        $('#kk_modal_new_bank .title').text("{{__('Edit Bank')}}")
        var id = $(this).data('id')
        $('input[name="id"]').val(id)
        $('#kk_bank_form')[0].reset();
        $('.with-errors').text('')
        $('.with-errors').text('')
        $.ajax({
            type:"GET",
            url: "{{ url('partner/withdrawal/get-method')}}"+'/'+id,
            dataType: 'json',
            success:function(data){
                
                $('input[name="id"]').val(data.id)
                $('input[name="account_holder_name"]').val(data.account_holder_name)
                $('input[name="account_number"]').val(data.account_number)
                $('input[name="bank_country"]').val(data.bank_country)
                $('input[name="bank_name"]').val(data.bank_name)
                $('input[name="routing_number"]').val(data.routing_number)
                $('select[name="account_type"]').val(data.account_type).change()
                $("#kk_modal_new_bank").modal('show');
            }
        });
    })


    $('.deleteBtn').on('click',function(){
        var id = $(this).data('id')
           Swal.fire({
            text: "{{__('Are you sure you want delete this?')}}",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "{{__('Confirm')}}",
            cancelButtonText: " {{__('No, cancel')}}",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-active-light-primary"
            }
        }).then((function (o) {
            if(o.value){ //if agree
                $.ajax({
                    type: "DELETE",
                    url: "{{ url('partner/withdrawal/payment-method/delete') }}"+'/'+id,
                    data: {
                        _token : "{{csrf_token()}}"
                    },
                    success: function (res)
                    {
                        if(res.success){
                            Swal.fire({
                                text: res.message,
                                icon: "success",
                                buttonsStyling: !1,
                                confirmButtonText: " {{__('Ok, verstanden!')}}",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary"
                                }
                            }).then((function () {
                                //refresh datatable
                                location.reload()
                            }))
                        }
                    }
                });

            }else{ //if cancel
                Swal.fire({
                    text: "{{__('Item has not been deleted')}}",
                    icon: "error",
                    buttonsStyling: !1,
                    confirmButtonText: "{{__('Ok, verstanden!')}}",
                    customClass: {
                        confirmButton: "btn fw-bold btn-primary"
                    }
                })
            }

        }))
    })

    $('.set_as_primary_btn').on('click',function(){
        var id = $(this).data('id')
           Swal.fire({
            text: " {{__('Are you sure you want to make this primary?')}}",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "{{__('Confirm')}}",
            cancelButtonText: " {{__('No, cancel')}}",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-active-light-primary"
            }
        }).then((function (o) {
            if(o.value){ //if agree
                $.ajax({
                    type: "PUT",
                    url: "{{ url('partner/withdrawal/payment-method/make-primary') }}",
                    data: {
                        id : id,
                        _token : "{{csrf_token()}}"
                    },
                    success: function (res)
                    {
                        if(res.success){
                            Swal.fire({
                                text: res.message,
                                icon: "success",
                                buttonsStyling: !1,
                                confirmButtonText: " {{__('Ok, verstanden!')}}",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary"
                                }
                            }).then((function () {
                                //refresh datatable
                                location.reload()
                            }))
                        }
                    }
                });

            }else{ //if cancel
                Swal.fire({
                    text: "{{__('Cancel Action')}}",
                    icon: "error",
                    buttonsStyling: !1,
                    confirmButtonText: "{{__('Ok, verstanden! ')}}",
                    customClass: {
                        confirmButton: "btn fw-bold btn-primary"
                    }
                })
            }

        }))
    })




    $('#kk_bank_form').on('submit',function(e){
        e.preventDefault()
        $('.with-errors').text('')
        $('.indicator-label').hide()
        $('.indicator-progress').show()
        $('#kk_bank_form_submit_btn').attr('disabled','true')

        var formData = new FormData(this);

        $.ajax({
            type:"POST",
            url: "{{ url('partner/withdrawal/add-bank/save')}}",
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
                    $('#kk_bank_form').find('.messages').html(alertBox).show();
                }else{
                    // empty the form
                    $('#kk_bank_form')[0].reset();
                    $("#kk_modal_new_bank").modal('hide');

                    Swal.fire({
                        text: data.message,
                        icon: "success",
                        buttonsStyling: !1,
                        confirmButtonText: "{{__('Ok, verstanden!')}}",
                        customClass: {
                            confirmButton: "btn fw-bold btn-primary"
                        }
                    }).then((function () {
                        //refresh datatable
                        location.reload()
                    }))
                }

            $('.indicator-label').show()
            $('.indicator-progress').hide()
            $('#kk_bank_form_submit_btn').removeAttr('disabled')

            }
        });

    })

  
</script>
@endpush
